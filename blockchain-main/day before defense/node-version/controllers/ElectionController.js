const db = require('../config/db');

class ElectionController {
    static async dashboard(req, res) {
        try {
            const [[{ count: totalElections }]] = await db.execute('SELECT COUNT(*) as count FROM elections');
            const [[{ count: activeElections }]] = await db.execute('SELECT COUNT(*) as count FROM elections WHERE status = "active"');
            const [[{ count: totalCandidatesCount }]] = await db.execute('SELECT COUNT(*) as count FROM candidates');
            const [logs] = await db.execute('SELECT * FROM system_logs WHERE severity IN ("info", "warning") ORDER BY created_at DESC LIMIT 8');
            
            res.render('comelec/dashboard', { 
                title: 'Electoral Management', 
                stats: { totalElections, activeElections, totalCandidatesCount },
                logs
            });
        } catch (error) {
            console.error(error);
            res.status(500).render('errors/500', { title: 'Server Error', layout: false });
        }
    }

    static async index(req, res) {
        try {
            const [elections] = await db.execute('SELECT * FROM elections ORDER BY created_at DESC');
            res.render('comelec/elections/index', { title: 'Manage Elections', elections });
        } catch (error) {
            console.error(error);
            res.status(500).render('errors/500', { title: 'Server Error', layout: false });
        }
    }

    static async create(req, res) {
        res.render('comelec/elections/create', { title: 'Create Election' });
    }

    static async store(req, res) {
        const { title, description, type } = req.body;
        try {
            await db.execute(
                'INSERT INTO elections (title, description, type, status, created_by, created_at, updated_at) VALUES (?, ?, ?, ?, ?, NOW(), NOW())',
                [title, description, type || 'standard', 'draft', req.session.user.id]
            );
            req.session.success = "Election created successfully.";
            res.redirect('/comelec/elections');
        } catch (error) {
            console.error(error);
            req.session.error = "Error creating election.";
            res.redirect('/comelec/elections/create');
        }
    }

    static async activate(req, res) {
        const { id } = req.params;
        try {
            await db.execute('UPDATE elections SET status = "active", updated_at = NOW() WHERE id = ?', [id]);
            req.session.success = "Election activated successfully. Voting is now open.";
            res.redirect('/comelec/elections');
        } catch (error) {
            console.error(error);
            req.session.error = "Error activating election.";
            res.redirect('/comelec/elections');
        }
    }

    static async complete(req, res) {
        const { id } = req.params;
        try {
            await db.execute('UPDATE elections SET status = "completed", updated_at = NOW() WHERE id = ?', [id]);
            req.session.success = "Election completed. Voting is now closed.";
            res.redirect('/comelec/elections');
        } catch (error) {
            console.error(error);
            req.session.error = "Error completing election.";
            res.redirect('/comelec/elections');
        }
    }

    static async showCandidates(req, res) {
        const { id } = req.params;
        try {
            const [[election]] = await db.execute('SELECT * FROM elections WHERE id = ?', [id]);
            const [candidates] = await db.execute('SELECT * FROM candidates WHERE election_id = ? ORDER BY display_order ASC, name ASC', [id]);
            res.render('comelec/elections/candidates', { title: 'Manage Candidates', election, candidates, currentPage: 'candidates' });
        } catch (error) {
            console.error(error);
            res.status(500).render('errors/500', { title: 'Server Error', layout: false });
        }
    }

    static async storeCandidate(req, res) {
        const { id } = req.params;
        const { name, position, course, college, partylist, platform, display_order } = req.body;
        try {
            await db.execute(
                'INSERT INTO candidates (election_id, name, position, course, college, partylist, platform, display_order, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())',
                [id, name, position, course, college, partylist, platform, display_order || null]
            );
            req.session.success = "Candidate added successfully.";
            res.redirect(`/comelec/elections/${id}/candidates`);
        } catch (error) {
            console.error(error);
            req.session.error = "Error adding candidate.";
            res.redirect(`/comelec/elections/${id}/candidates`);
        }
    }

    static async deleteCandidate(req, res) {
        const { id, candidateId } = req.params;
        let redirectUrl = req.query.redirect || `/comelec/elections/${id}/candidates`;
        
        // Security: Prevent Open Redirect
        if (!redirectUrl.startsWith('/') || redirectUrl.startsWith('//')) {
            redirectUrl = `/comelec/elections/${id}/candidates`;
        }

        try {
            await db.execute('DELETE FROM candidates WHERE id = ? AND election_id = ?', [candidateId, id]);
            req.session.success = "Candidate deleted successfully.";
            res.redirect(redirectUrl);
        } catch (error) {
            console.error(error);
            req.session.error = "Error deleting candidate.";
            res.redirect(redirectUrl);
        }
    }

    static async globalCandidates(req, res) {
        try {
            const [candidates] = await db.execute(`
                SELECT c.*, e.title as election_title, e.status as election_status 
                FROM candidates c 
                LEFT JOIN elections e ON c.election_id = e.id 
                ORDER BY e.created_at DESC, c.display_order ASC, c.name ASC
            `);
            const [elections] = await db.execute('SELECT * FROM elections WHERE status IN ("draft", "active")');
            
            res.render('comelec/candidates', { 
                title: 'Global Candidates', 
                candidates,
                elections,
                currentPage: 'candidates' 
            });
        } catch (error) {
            console.error(error);
            res.status(500).render('errors/500', { title: 'Server Error', layout: false });
        }
    }

    static async globalStoreCandidate(req, res) {
        const { election_id, name, position, course, college, partylist, platform, display_order } = req.body;
        try {
            await db.execute(
                'INSERT INTO candidates (election_id, name, position, course, college, partylist, platform, display_order, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())',
                [election_id, name, position, course, college, partylist, platform, display_order || null]
            );
            req.session.success = "Candidate added successfully.";
            res.redirect('/comelec/candidates');
        } catch (error) {
            console.error(error);
            req.session.error = "Error adding candidate.";
            res.redirect('/comelec/candidates');
        }
    }
    static async results(req, res) {
        const { election_id } = req.query;
        try {
            const [elections] = await db.execute('SELECT * FROM elections ORDER BY created_at DESC');
            let election = null;
            let candidates = [];

            if (election_id) {
                const [electionRows] = await db.execute('SELECT * FROM elections WHERE id = ?', [election_id]);
                if (electionRows.length > 0) {
                    election = electionRows[0];
                    // Fetch candidates and their vote counts
                    const [candidateRows] = await db.execute(`
                        SELECT c.*, 
                               (SELECT COUNT(*) FROM votes v WHERE v.candidate_id = c.id) as vote_count
                        FROM candidates c
                        WHERE c.election_id = ?
                        ORDER BY vote_count DESC
                    `, [election_id]);
                    candidates = candidateRows;
                }
            }

            res.render('comelec/results', { 
                title: 'Election Results', 
                elections, 
                selectedElectionId: election_id, 
                election, 
                candidates 
            });
        } catch (error) {
            console.error(error);
            res.status(500).render('errors/500', { title: 'Server Error', layout: false });
        }
    }
    static async tabulation(req, res) {
        const { id } = req.params;
        try {
            const [[election]] = await db.execute('SELECT * FROM elections WHERE id = ?', [id]);
            if (!election || election.type !== 'pageant') return res.redirect('/comelec/results');

            const [candidates] = await db.execute('SELECT * FROM candidates WHERE election_id = ?', [id]);
            const [segments] = await db.execute('SELECT * FROM pageant_segments WHERE election_id = ? ORDER BY sort_order', [id]);
            const [criteria] = await db.execute('SELECT * FROM pageant_criteria WHERE election_id = ?', [id]);
            
            const criteriaMap = criteria.reduce((acc, c) => {
                acc[c.id] = c;
                return acc;
            }, {});

            const [rawScores] = await db.execute('SELECT * FROM pageant_scores WHERE election_id = ?', [id]);
            
            // Organize scores: segment_id -> candidate_id -> criteria_id -> { total, count }
            const scores = {};
            rawScores.forEach(score => {
                const criterion = criteriaMap[score.criteria_id];
                if (!criterion) return;
                
                const segmentId = criterion.segment_id;
                
                if (!scores[segmentId]) scores[segmentId] = {};
                if (!scores[segmentId][score.candidate_id]) scores[segmentId][score.candidate_id] = {};
                
                if (!scores[segmentId][score.candidate_id][score.criteria_id]) {
                    scores[segmentId][score.candidate_id][score.criteria_id] = { total: 0, count: 0 };
                }
                
                scores[segmentId][score.candidate_id][score.criteria_id].total += score.score;
                scores[segmentId][score.candidate_id][score.criteria_id].count += 1;
            });

            res.render('comelec/elections/tabulation', {
                title: 'Full Tabulation',
                election,
                candidates,
                segments,
                criteriaMap,
                scores
            });
        } catch (error) {
            console.error(error);
            res.status(500).render('errors/500', { title: 'Server Error', layout: false });
        }
    }
}

module.exports = ElectionController;
