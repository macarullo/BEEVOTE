const db = require('../config/db');

class ProfileController {
    static async show(req, res) {
        try {
            const [users] = await db.execute('SELECT * FROM users WHERE id = ?', [req.session.user.id]);
            const user = users[0];
            
            res.render('profile', { 
                title: 'My Profile', 
                user,
                currentPage: 'profile'
            });
        } catch (error) {
            console.error(error);
            res.status(500).render('errors/500', { title: 'Server Error', layout: false });
        }
    }
}

module.exports = ProfileController;
