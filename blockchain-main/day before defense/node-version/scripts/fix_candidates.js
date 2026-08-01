const mysql = require('mysql2/promise');
require('dotenv').config({ path: __dirname + '/../.env' });

async function fixDb() {
    try {
        const connection = await mysql.createConnection({
            host: process.env.DB_HOST || '127.0.0.1',
            user: process.env.DB_USER || 'root',
            password: process.env.DB_PASS || '',
            database: process.env.DB_NAME || 'beevote_node'
        });

        console.log("Adding college column...");
        try {
            await connection.query('ALTER TABLE candidates ADD COLUMN college VARCHAR(255) NULL AFTER course');
            console.log("college added.");
        } catch (e) { console.log(e.message); }

        console.log("Adding platform column...");
        try {
            await connection.query('ALTER TABLE candidates ADD COLUMN platform TEXT NULL AFTER partylist');
            console.log("platform added.");
        } catch (e) { console.log(e.message); }

        console.log("Done!");
        process.exit();
    } catch (error) {
        console.error(error);
        process.exit(1);
    }
}

fixDb();
