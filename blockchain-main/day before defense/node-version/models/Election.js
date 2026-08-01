const db = require('../config/db');

class Election {
    static async getAll() {
        const [rows] = await db.execute('SELECT * FROM elections ORDER BY created_at DESC');
        return rows;
    }

    static async getActive() {
        const [rows] = await db.execute('SELECT * FROM elections WHERE status = "active" ORDER BY created_at DESC');
        return rows;
    }

    static async findById(id) {
        const [rows] = await db.execute('SELECT * FROM elections WHERE id = ?', [id]);
        return rows[0];
    }

    static async create(data) {
        const { title, description, status = 'draft', created_by } = data;
        const [result] = await db.execute(
            'INSERT INTO elections (title, description, status, created_by, created_at, updated_at) VALUES (?, ?, ?, ?, NOW(), NOW())',
            [title, description, status, created_by]
        );
        return result.insertId;
    }

    static async update(id, data) {
        const { title, description, status } = data;
        await db.execute(
            'UPDATE elections SET title = ?, description = ?, status = ?, updated_at = NOW() WHERE id = ?',
            [title, description, status, id]
        );
    }

    static async destroy(id) {
        await db.execute('DELETE FROM elections WHERE id = ?', [id]);
    }

    static async getStats(id) {
        const [rows] = await db.execute(
            'SELECT COUNT(*) as total_votes FROM votes WHERE election_id = ?',
            [id]
        );
        return rows[0];
    }
}

module.exports = Election;
