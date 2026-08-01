const mysql = require('mysql2/promise');
require('dotenv').config();

const newDbName = 'beevote_node';

async function setup() {
    const connection = await mysql.createConnection({
        host: process.env.DB_HOST || '127.0.0.1',
        user: process.env.DB_USER || 'root',
        password: process.env.DB_PASS || ''
    });

    console.log(`--- BeeVote Database Setup ---`);
    console.log(`Step 1: Creating database "${newDbName}"...`);
    await connection.query(`DROP DATABASE IF EXISTS ${newDbName}`); // Re-create to ensure clean state
    await connection.query(`CREATE DATABASE ${newDbName}`);
    await connection.query(`USE ${newDbName}`);

    console.log(`Step 2: Creating tables...`);

    const tables = [
        `CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            email VARCHAR(255) UNIQUE NOT NULL,
            password VARCHAR(255) NULL,
            role ENUM('voter', 'comelec', 'admin', 'judge') DEFAULT 'voter',
            status ENUM('pending', 'active', 'suspended') DEFAULT 'active',
            auth_method ENUM('email', 'google', 'both') DEFAULT 'email',
            google_id VARCHAR(255) UNIQUE NULL,
            voter_hash VARCHAR(64) UNIQUE NULL,
            college VARCHAR(255) NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )`,
        `CREATE TABLE IF NOT EXISTS elections (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            description TEXT,
            status ENUM('draft', 'active', 'completed', 'archived') DEFAULT 'draft',
            type ENUM('regular', 'pageant') DEFAULT 'regular',
            college VARCHAR(255) NULL,
            created_by INT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
        )`,
        `CREATE TABLE IF NOT EXISTS candidates (
            id INT AUTO_INCREMENT PRIMARY KEY,
            election_id INT,
            name VARCHAR(255) NOT NULL,
            position VARCHAR(255) NOT NULL,
            partylist VARCHAR(255) NULL,
            platform TEXT NULL,
            course VARCHAR(255) NULL,
            college VARCHAR(255) NULL,
            photo_path VARCHAR(255) NULL,
            display_order INT DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (election_id) REFERENCES elections(id) ON DELETE CASCADE
        )`,
        `CREATE TABLE IF NOT EXISTS votes (
            id INT AUTO_INCREMENT PRIMARY KEY,
            election_id INT,
            voter_id INT,
            candidate_id INT,
            voter_hash VARCHAR(64) NOT NULL,
            candidate_position VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (election_id) REFERENCES elections(id) ON DELETE CASCADE,
            FOREIGN KEY (voter_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (candidate_id) REFERENCES candidates(id) ON DELETE CASCADE
        )`,
        `CREATE TABLE IF NOT EXISTS blockchain_blocks (
            id INT AUTO_INCREMENT PRIMARY KEY,
            prev_hash VARCHAR(64) NOT NULL,
            block_hash VARCHAR(64) NOT NULL,
            voter_hash VARCHAR(64) NOT NULL,
            election_id INT,
            data JSON,
            consensus_count INT DEFAULT 0,
            is_verified BOOLEAN DEFAULT FALSE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (election_id) REFERENCES elections(id) ON DELETE CASCADE
        )`,
        `CREATE TABLE IF NOT EXISTS system_logs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NULL,
            action VARCHAR(255) NOT NULL,
            details TEXT,
            severity ENUM('info', 'warning', 'error', 'critical') DEFAULT 'info',
            ip_address VARCHAR(45),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
        )`,
        `CREATE TABLE IF NOT EXISTS pageant_segments (
            id INT AUTO_INCREMENT PRIMARY KEY,
            election_id INT,
            name VARCHAR(255) NOT NULL,
            weight DECIMAL(5,2) DEFAULT 0,
            sort_order INT DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (election_id) REFERENCES elections(id) ON DELETE CASCADE
        )`,
        `CREATE TABLE IF NOT EXISTS pageant_criteria (
            id INT AUTO_INCREMENT PRIMARY KEY,
            election_id INT,
            segment_id INT NULL,
            name VARCHAR(255) NOT NULL,
            weight INT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (election_id) REFERENCES elections(id) ON DELETE CASCADE,
            FOREIGN KEY (segment_id) REFERENCES pageant_segments(id) ON DELETE CASCADE
        )`,
        `CREATE TABLE IF NOT EXISTS pageant_scores (
            id INT AUTO_INCREMENT PRIMARY KEY,
            election_id INT,
            candidate_id INT,
            judge_id INT,
            criteria_id INT,
            score DECIMAL(5,2) NOT NULL,
            is_locked BOOLEAN DEFAULT FALSE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY unique_score (candidate_id, judge_id, criteria_id),
            FOREIGN KEY (election_id) REFERENCES elections(id) ON DELETE CASCADE,
            FOREIGN KEY (candidate_id) REFERENCES candidates(id) ON DELETE CASCADE,
            FOREIGN KEY (judge_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (criteria_id) REFERENCES pageant_criteria(id) ON DELETE CASCADE
        )`
    ];

    for (const sql of tables) {
        await connection.query(sql);
    }

    console.log(`Step 3: Tables created successfully.`);
    
    console.log(`Step 4: Updating .env file...`);
    const fs = require('fs');
    const path = require('path');
    const envPath = path.join(__dirname, '../.env');
    let envContent = fs.readFileSync(envPath, 'utf8');
    envContent = envContent.replace(/DB_NAME=.*/, `DB_NAME=${newDbName}`);
    fs.writeFileSync(envPath, envContent);

    console.log(`Database setup complete! New database: ${newDbName}`);
    process.exit();
}

setup().catch(err => {
    console.error(err);
    process.exit(1);
});
