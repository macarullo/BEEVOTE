const db = require('../config/db');
const bcrypt = require('bcrypt');

class User {
    static async findByEmail(email) {
        const [rows] = await db.execute('SELECT * FROM users WHERE email = ?', [email]);
        return rows[0];
    }

    static async findById(id) {
        const [rows] = await db.execute('SELECT * FROM users WHERE id = ?', [id]);
        return rows[0];
    }

    static async findByGoogleId(googleId) {
        const [rows] = await db.execute('SELECT * FROM users WHERE google_id = ?', [googleId]);
        return rows[0];
    }

    static async updateGoogleId(id, googleId) {
        await db.execute('UPDATE users SET google_id = ?, auth_method = "both" WHERE id = ?', [googleId, id]);
    }

    static async create(userData) {
        const { name, email, password, role = 'voter', status = 'active' } = userData;
        const hashedPassword = await bcrypt.hash(password, 12);
        
        // Generate voter hash (simulating Laravel's logic)
        const crypto = require('crypto');
        const voterHash = crypto.createHash('sha256')
            .update(email + process.env.VOTER_SECRET)
            .digest('hex');

        const [result] = await db.execute(
            'INSERT INTO users (name, email, password, role, status, voter_hash, auth_method, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), NOW())',
            [name, email, hashedPassword, role, status, voterHash, 'email']
        );
        return result.insertId;
    }

    static async createFromGoogle(userData) {
        const { name, email, google_id, role = 'voter', status = 'active' } = userData;
        
        const crypto = require('crypto');
        const voterHash = crypto.createHash('sha256')
            .update(email + process.env.VOTER_SECRET)
            .digest('hex');

        const [result] = await db.execute(
            'INSERT INTO users (name, email, google_id, role, status, voter_hash, auth_method, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, "google", NOW(), NOW())',
            [name, email, google_id, role, status, voterHash]
        );
        return result.insertId;
    }

    static async verifyPassword(plainPassword, hashedPassword) {
        return await bcrypt.compare(plainPassword, hashedPassword);
    }
}

module.exports = User;
