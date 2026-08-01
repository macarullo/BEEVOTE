const User = require('../models/User');

class AuthController {
    static async showLogin(req, res) {
        res.render('auth/login', { 
            title: 'Login', 
            layout: 'layouts/auth',
            googleEnabled: !!(process.env.GOOGLE_CLIENT_ID && process.env.GOOGLE_CLIENT_SECRET)
        });
    }

    static async login(req, res) {
        const { email, password } = req.body;
        try {
            const user = await User.findByEmail(email);
            if (!user) {
                req.session.error = "Invalid credentials.";
                return res.redirect('/auth/login');
            }

            const isMatch = await User.verifyPassword(password, user.password);
            if (!isMatch) {
                req.session.error = "Invalid credentials.";
                return res.redirect('/auth/login');
            }

            if (user.status !== 'active') {
                req.session.error = "Your account is not active.";
                return res.redirect('/auth/login');
            }

            // Set session
            req.session.user = {
                id: user.id,
                name: user.name,
                email: user.email,
                role: user.role,
                status: user.status
            };

            res.redirect('/');
        } catch (error) {
            console.error(error);
            req.session.error = "An error occurred during login.";
            res.redirect('/auth/login');
        }
    }

    static async showRegister(req, res) {
        res.render('auth/register', { 
            title: 'Register', 
            layout: 'layouts/auth',
            googleEnabled: !!(process.env.GOOGLE_CLIENT_ID && process.env.GOOGLE_CLIENT_SECRET)
        });
    }

    static async register(req, res) {
        const { name, email, password, password_confirmation } = req.body;
        
        if (password !== password_confirmation) {
            req.session.error = "Passwords do not match.";
            return res.redirect('/auth/register');
        }

        try {
            const existingUser = await User.findByEmail(email);
            if (existingUser) {
                req.session.error = "Email already registered.";
                return res.redirect('/auth/register');
            }

            await User.create({ name, email, password });
            req.session.success = "Registration successful. Please login.";
            res.redirect('/auth/login');
        } catch (error) {
            console.error(error);
            req.session.error = "An error occurred during registration.";
            res.redirect('/auth/register');
        }
    }

    static async logout(req, res) {
        req.session.destroy();
        res.redirect('/auth/login');
    }

    static async googleCallback(req, res) {
        // Passport sets req.user. We need to sync it with our session logic.
        const user = req.user;
        
        req.session.user = {
            id: user.id,
            name: user.name,
            email: user.email,
            role: user.role,
            status: user.status
        };

        req.session.success = `Welcome back, ${user.name}!`;
        res.redirect('/');
    }
}

module.exports = AuthController;
