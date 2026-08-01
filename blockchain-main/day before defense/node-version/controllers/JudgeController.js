const db = require('../config/db');

class JudgeController {
    static async dashboard(req, res) {
        try {
            const [elections] = await db.execute(`
                SELECT e.*, 
                (SELECT COUNT(*) FROM candidates WHERE election_id = e.id) as candidatesCount,
                (SELECT COUNT(*) FROM pageant_criteria WHERE election_id = e.id) as criteriaCount
                FROM elections e 
                WHERE e.type = "pageant" AND e.status = "active" 
                ORDER BY e.created_at DESC
            `);

            res.render('judge/dashboard', { 
                title: 'Judging Portal', 
                elections 
            });
        } catch (error) {
            console.error(error);
            res.status(500).render('errors/500', { title: 'Server Error', layout: false });
        }
    }

    static async showJudgeSheet(req, res) {
        const { id } = req.params;
        const segmentId = req.query.segment_id;

        try {
            const [[election]] = await db.execute('SELECT * FROM elections WHERE id = ?', [id]);
            if (!election || election.status !== 'active') {
                return res.redirect('/judge/dashboard');
            }

            const [candidates] = await db.execute('SELECT * FROM candidates WHERE election_id = ?', [id]);
            const [segments] = await db.execute('SELECT * FROM pageant_segments WHERE election_id = ? ORDER BY sort_order', [id]);
            
            if (segments.length === 0) {
                req.session.error = "No segments defined for this pageant.";
                return res.redirect('/judge/dashboard');
            }

            const activeSegment = segmentId ? segments.find(s => s.id == segmentId) : segments[0];
            const [criteria] = await db.execute('SELECT * FROM pageant_criteria WHERE segment_id = ?', [activeSegment.id]);

            // Existing scores
            const [scores] = await db.execute(`
                SELECT * FROM pageant_scores 
                WHERE election_id = ? AND judge_id = ? AND criteria_id IN (?)
            `, [id, req.session.user.id, criteria.map(c => c.id).concat([0])]);

            const existingScores = scores.reduce((acc, s) => {
                if (!acc[s.candidate_id]) acc[s.candidate_id] = {};
                acc[s.candidate_id][s.criteria_id] = s.score;
                return acc;
            }, {});

            const lockedCandidates = scores.reduce((acc, s) => {
                if (s.is_locked) acc[s.candidate_id] = true;
                return acc;
            }, {});

            res.render('judge/score-sheet', { 
                title: 'Scoring Sheet', 
                election, 
                segments, 
                activeSegment, 
                criteria, 
                candidates, 
                existingScores, 
                lockedCandidates 
            });
        } catch (error) {
            console.error(error);
            res.status(500).render('errors/500', { title: 'Server Error', layout: false });
        }
    }

    static async submitScore(req, res) {
        const { id } = req.params;
        const { candidate_id, scores } = req.body; // scores is a map of criteriaId => value
        
        try {
            for (const [criteriaId, scoreValue] of Object.entries(scores)) {
                // In a real app, we'd validate criteriaId belongs to the election
                await db.execute(`
                    INSERT INTO pageant_scores (election_id, candidate_id, judge_id, criteria_id, score, created_at, updated_at)
                    VALUES (?, ?, ?, ?, ?, NOW(), NOW())
                    ON DUPLICATE KEY UPDATE score = VALUES(score), updated_at = NOW()
                `, [id, candidate_id, req.session.user.id, criteriaId, scoreValue]);
            }
            
            res.json({ status: 'success', message: 'Scores recorded successfully.' });
        } catch (error) {
            console.error(error);
            res.status(500).json({ status: 'error', message: 'Error recording scores.' });
        }
    }

    static async lockScore(req, res) {
        const { id } = req.params;
        const { candidate_id, segment_id } = req.body;
        
        try {
            const [criteria] = await db.execute('SELECT id FROM pageant_criteria WHERE segment_id = ?', [segment_id]);
            const criteriaIds = criteria.map(c => c.id);

            if (criteriaIds.length > 0) {
                await db.execute(`
                    UPDATE pageant_scores SET is_locked = 1 
                    WHERE election_id = ? AND candidate_id = ? AND judge_id = ? AND criteria_id IN (?)
                `, [id, candidate_id, req.session.user.id, criteriaIds]);
            }
            
            res.json({ status: 'success', message: 'Scores locked successfully.' });
        } catch (error) {
            console.error(error);
            res.status(500).json({ status: 'error', message: 'Error locking scores.' });
        }
    }
}

module.exports = JudgeController;
