const express = require('express');
const router = express.Router();
const AuthController = require('../controllers/AuthController');
const { isGuest, isAuthenticated } = require('../middleware/auth');

router.get('/login', isGuest, AuthController.showLogin);
router.post('/login', isGuest, AuthController.login);
router.get('/register', isGuest, AuthController.showRegister);
router.post('/register', isGuest, AuthController.register);
router.post('/logout', isAuthenticated, AuthController.logout);

// Google OAuth
const passport = require('passport');

router.get('/google', isGuest, (req, res, next) => {
    if (!passport._strategy('google')) {
        req.session.error = "Google Login is not configured.";
        return res.redirect('/auth/login');
    }
    passport.authenticate('google', { scope: ['profile', 'email'] })(req, res, next);
});

router.get('/google/callback', isGuest, (req, res, next) => {
    if (!passport._strategy('google')) {
        return res.redirect('/auth/login');
    }
    passport.authenticate('google', { 
        failureRedirect: '/auth/login',
        failureFlash: true 
    })(req, res, next);
}, AuthController.googleCallback);

module.exports = router;
