const db = require('../config/db');

class AdminController {
    static async dashboard(req, res) {
        try {
            const [[{ count: totalVoters }]] = await db.execute('SELECT COUNT(*) as count FROM users WHERE role = "voter"');
            const [[{ count: activeElectionsCount }]] = await db.execute('SELECT COUNT(*) as count FROM elections WHERE status = "active"');
            const [logs] = await db.execute('SELECT * FROM system_logs WHERE severity IN ("info", "warning") ORDER BY created_at DESC LIMIT 8');
            
            res.render('admin/dashboard', { 
                title: 'Administrative Hub',
                stats: {
                    totalUsers: totalVoters,
                    totalVotes: activeElectionsCount
                },
                totalVoters,
                activeElectionsCount,
                logs
            });
        } catch (error) {
            console.error(error);
            res.status(500).render('errors/500', { title: 'Server Error', layout: false });
        }
    }

    static async usersIndex(req, res) {
        try {
            const search = req.query.search || '';
            const role = req.query.role || '';
            
            let query = 'SELECT * FROM users WHERE 1=1';
            const params = [];

            if (search) {
                query += ' AND (name LIKE ? OR email LIKE ?)';
                params.push(`%${search}%`, `%${search}%`);
            }

            if (role) {
                query += ' AND role = ?';
                params.push(role);
            }

            query += ' ORDER BY created_at DESC';

            const [users] = await db.execute(query, params);
            res.render('admin/users/index', { 
                title: 'User Management', 
                users,
                search,
                role
            });
        } catch (error) {
            console.error(error);
            res.status(500).render('errors/500', { title: 'Server Error', layout: false });
        }
    }

    static async updateUserRole(req, res) {
        const { id } = req.params;
        const { role } = req.body;
        try {
            const [users] = await db.execute('SELECT * FROM users WHERE id = ?', [id]);
            if (users.length === 0) return res.redirect('/admin/users');
            const user = users[0];

            await db.execute('UPDATE users SET role = ? WHERE id = ?', [role, id]);
            
            await db.execute(
                'INSERT INTO system_logs (action, details, severity, user_id, created_at) VALUES (?, ?, ?, ?, NOW())',
                ['ROLE_ASSIGNMENT', `User ${user.email} role changed to ${role} by Admin ID: ${req.session.user.id}`, 'warning', req.session.user.id]
            );

            req.session.success = "User role updated successfully.";
            res.redirect('/admin/users');
        } catch (error) {
            console.error(error);
            req.session.error = "Error updating role.";
            res.redirect('/admin/users');
        }
    }

    static async errorMonitor(req, res) {
        try {
            const severity = req.query.severity || 'all';
            let query = `
                SELECT s.*, u.name as user_name, u.role as user_role 
                FROM system_logs s
                LEFT JOIN users u ON s.user_id = u.id
            `;
            const params = [];

            if (severity === 'warning') {
                query += ' WHERE s.severity = "warning"';
            } else if (severity === 'error') {
                query += ' WHERE s.severity IN ("error", "critical")';
            } else {
                query += ' WHERE s.severity IN ("error", "critical", "warning")';
            }

            query += ' ORDER BY s.created_at DESC LIMIT 100';

            const [errors] = await db.execute(query, params);
            
            const criticalCount = errors.filter(e => e.severity === 'critical').length;
            const warningCount = errors.filter(e => e.severity === 'warning').length;

            res.render('admin/errors', { 
                title: 'System Health', 
                errors, 
                severity,
                stats: {
                    critical: criticalCount,
                    warning: warningCount,
                    total: errors.length
                },
                currentPage: 'admin.errors'
            });
        } catch (error) {
            console.error(error);
            res.status(500).render('errors/500', { title: 'Server Error', layout: false });
        }
    }

    static async transparencyPortal(req, res) {
        try {
            const [votingLogs] = await db.execute(`
                SELECT b.*, e.title as election_title 
                FROM blockchain_blocks b
                LEFT JOIN elections e ON b.election_id = e.id
                ORDER BY b.created_at DESC LIMIT 50
            `);

            const [adminLogs] = await db.execute(`
                SELECT s.*, u.name as user_name 
                FROM system_logs s
                LEFT JOIN users u ON s.user_id = u.id
                ORDER BY s.created_at DESC LIMIT 50
            `);

            const [[{ count: totalElections }]] = await db.execute('SELECT COUNT(*) as count FROM elections');

            res.render('transparency', { 
                title: 'Transparency Portal', 
                votingLogs, 
                adminLogs,
                totalElections,
                currentPage: 'transparency'
            });
        } catch (error) {
            console.error(error);
            res.status(500).render('errors/500', { title: 'Server Error', layout: false });
        }
    }

    static async blockchainAudit(req, res) {
        try {
            const [blocks] = await db.execute(`
                SELECT b.*, e.title as election_title 
                FROM blockchain_blocks b
                LEFT JOIN elections e ON b.election_id = e.id
                ORDER BY b.created_at DESC LIMIT 50
            `);

            const [[{ count: totalBlocks }]] = await db.execute('SELECT COUNT(*) as count FROM blockchain_blocks');
            const polygonTransactions = blocks.filter(b => b.polygon_tx_hash);

            res.render('comelec/blockchain', { 
                title: 'Network Infrastructure', 
                blocks,
                totalBlocks,
                polygonTransactions,
                polygonStatus: {
                    network: 'Polygon Amoy',
                    block_number: '5,821,092'
                },
                currentPage: 'blockchain'
            });
        } catch (error) {
            console.error(error);
            res.status(500).render('errors/500', { title: 'Server Error', layout: false });
        }
    }
}

module.exports = AdminController;
