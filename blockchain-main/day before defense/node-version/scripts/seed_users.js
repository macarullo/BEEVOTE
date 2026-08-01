const User = require('../models/User');
require('dotenv').config();

async function seed() {
    const users = [
        { name: 'System Admin', email: 'admin@my.cspc.edu.ph', password: 'password', role: 'admin' },
        { name: 'COMELEC Official', email: 'comelec@my.cspc.edu.ph', password: 'password', role: 'comelec' },
        { name: 'Test Voter', email: 'voter@my.cspc.edu.ph', password: 'password', role: 'voter' }
    ];

    console.log('--- BeeVote User Seeding ---');

    for (const u of users) {
        const existing = await User.findByEmail(u.email);
        if (existing) {
            console.log(`[EXISTING] ${u.email} (Role: ${existing.role})`);
        } else {
            const id = await User.create(u);
            console.log(`[CREATED] ${u.email} (ID: ${id}, Role: ${u.role})`);
        }
    }

    console.log('Seeding completed. Password for all: password');
    process.exit();
}

seed().catch(err => {
    console.error(err);
    process.exit(1);
});
