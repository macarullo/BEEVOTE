const db = require('../config/db');

class Candidate {
    static async getByElection(electionId) {
        const [rows] = await db.execute(
            'SELECT * FROM candidates WHERE election_id = ? ORDER BY display_order ASC',
            [electionId]
        );
        return rows;
    }

    static async findById(id) {
        const [rows] = await db.execute('SELECT * FROM candidates WHERE id = ?', [id]);
        return rows[0];
    }
}

module.exports = Candidate;
