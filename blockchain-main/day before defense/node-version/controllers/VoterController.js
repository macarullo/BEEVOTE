const db = require('../config/db');

class VoterController {
    static async dashboard(req, res) {
        try {
            const user = req.session.user;
            
            // Get user's voter_hash (need to fetch from DB because it's not in session by default in current setup)
            const [[dbUser]] = await db.execute('SELECT voter_hash FROM users WHERE id = ?', [user.id]);
            const voterHash = dbUser.voter_hash;

            // Active elections
            const [elections] = await db.execute('SELECT * FROM elections WHERE status = "active" ORDER BY created_at DESC');
            
            // Voted election IDs
            const [votes] = await db.execute('SELECT election_id FROM votes WHERE voter_hash = ?', [voterHash]);
            const votedElectionIds = votes.map(v => v.election_id);

            // Recent activity
            const [logs] = await db.execute('SELECT * FROM system_logs WHERE user_id = ? ORDER BY created_at DESC LIMIT 5', [user.id]);

            res.render('voter/dashboard', { 
                title: 'Electoral Portal',
                elections,
                votedElectionIds,
                logs
            });
        } catch (error) {
            console.error(error);
            res.status(500).render('errors/500', { title: 'Server Error', layout: false });
        }
    }

    static async elections(req, res) {
        try {
            const user = req.session.user;
            const [[dbUser]] = await db.execute('SELECT voter_hash FROM users WHERE id = ?', [user.id]);
            const voterHash = dbUser.voter_hash;

            const [elections] = await db.execute('SELECT * FROM elections WHERE status IN ("active", "ended") ORDER BY created_at DESC');
            const [votes] = await db.execute('SELECT election_id FROM votes WHERE voter_hash = ?', [voterHash]);
            const votedElectionIds = votes.map(v => v.election_id);

            res.render('voter/elections', { 
                title: 'Institutional Elections', 
                elections, 
                votedElectionIds 
            });
        } catch (error) {
            console.error(error);
            res.status(500).render('errors/500', { title: 'Server Error', layout: false });
        }
    }

    static async showCandidates(req, res) {
        const { id } = req.params;
        try {
            const user = req.session.user;
            const [[dbUser]] = await db.execute('SELECT voter_hash, college FROM users WHERE id = ?', [user.id]);
            const { voter_hash: voterHash, college } = dbUser;

            const [[election]] = await db.execute('SELECT * FROM elections WHERE id = ?', [id]);
            if (!election) return res.redirect('/voter/dashboard');

            const [votes] = await db.execute('SELECT id FROM votes WHERE voter_hash = ? AND election_id = ?', [voterHash, id]);
            const hasVoted = votes.length > 0;

            // Candidates grouped by position
            let query = 'SELECT * FROM candidates WHERE election_id = ?';
            const params = [id];

            // If not pageant, filter by college
            if (election.type !== 'pageant') {
                query += ' AND (college IS NULL OR college = "" OR college = "Universal"';
                if (college) {
                    query += ' OR college = ?';
                    params.push(college);
                }
                query += ')';
            }

            const [candidates] = await db.execute(query, params);
            
            // Group by position
            const candidatesByPosition = candidates.reduce((acc, c) => {
                if (!acc[c.position]) acc[c.position] = [];
                acc[c.position].push(c);
                return acc;
            }, {});

            res.render('voter/candidates', { 
                title: 'Digital Ballot', 
                election, 
                hasVoted, 
                candidatesByPosition 
            });
        } catch (error) {
            console.error(error);
            res.status(500).render('errors/500', { title: 'Server Error', layout: false });
        }
    }

    static async castVote(req, res) {
        const { id } = req.params;
        const { candidates } = req.body; // Map of position => candidate_id or array of candidate_ids
        
        try {
            const user = req.session.user;
            const [[dbUser]] = await db.execute('SELECT voter_hash FROM users WHERE id = ?', [user.id]);
            const voterHash = dbUser.voter_hash;

            const [[election]] = await db.execute('SELECT * FROM elections WHERE id = ?', [id]);
            
            if (!election || election.status !== 'active') {
                req.session.error = "This election is not currently accepting votes.";
                return res.redirect('/voter/dashboard');
            }

            const [existingVotes] = await db.execute('SELECT id FROM votes WHERE voter_hash = ? AND election_id = ?', [voterHash, id]);
            if (existingVotes.length > 0) {
                req.session.error = "You have already voted in this election.";
                return res.redirect('/voter/dashboard');
            }

            // Extract candidate IDs and Positions
            const candidateIds = [];
            if (candidates) {
                for (const [position, ids] of Object.entries(candidates)) {
                    const idArray = Array.isArray(ids) ? ids : [ids];
                    for (const candidateId of idArray) {
                        candidateIds.push({ id: candidateId, position });
                    }
                }
            }

            if (candidateIds.length === 0) {
                req.session.error = "No candidates were selected.";
                return res.redirect(`/voter/elections/${id}`);
            }

            // Security Validation: Ensure all submitted candidates belong to this election
            const submittedIds = candidateIds.map(c => c.id);
            const placeholders = submittedIds.map(() => '?').join(',');
            const [validCandidates] = await db.execute(
                `SELECT id FROM candidates WHERE id IN (${placeholders}) AND election_id = ?`,
                [...submittedIds, id]
            );

            if (validCandidates.length !== submittedIds.length) {
                req.session.error = "Invalid candidate selection detected.";
                return res.redirect(`/voter/elections/${id}`);
            }

            // Simple "Blockchain" simulation hash
            const crypto = require('crypto');
            const sortedIds = candidateIds.map(c => c.id).sort();
            const payload = sortedIds.join(',');
            const timestamp = Date.now();
            const voteHash = crypto.createHash('sha256')
                .update(`${voterHash}|${payload}|${id}|${timestamp}|${process.env.VOTER_SECRET}`)
                .digest('hex');

            // Save individual votes to match the schema
            for (const candidate of candidateIds) {
                await db.execute(
                    'INSERT INTO votes (election_id, voter_id, candidate_id, voter_hash, candidate_position, created_at) VALUES (?, ?, ?, ?, ?, NOW())',
                    [id, user.id, candidate.id, voterHash, candidate.position]
                );
            }

            // Record Log
            await db.execute(
                'INSERT INTO system_logs (action, details, severity, user_id, created_at) VALUES (?, ?, ?, ?, NOW())',
                ['vote_cast', `Vote cast in election #${id}`, 'info', user.id]
            );

            req.session.vote_receipt = {
                vote_hash: voteHash,
                election: election.title,
                voted_at: new Date().toLocaleString()
            };

            res.redirect('/voter/receipt');
        } catch (error) {
            console.error(error);
            req.session.error = "An error occurred while casting your vote.";
            res.redirect('/voter/dashboard');
        }
    }

    static async receipt(req, res) {
        const receipt = req.session.vote_receipt;
        if (!receipt) return res.redirect('/voter/dashboard');
        res.render('voter/receipt', { title: 'Vote Receipt', receipt });
    }
}

module.exports = VoterController;
