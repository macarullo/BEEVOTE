module.exports = {
    isAuthenticated: (req, res, next) => {
        if (req.session.user) {
            return next();
        }
        req.session.error = "Please login to access this page.";
        res.redirect('/auth/login');
    },

    isGuest: (req, res, next) => {
        if (!req.session.user) {
            return next();
        }
        res.redirect('/');
    },

    hasRole: (roles) => {
        return (req, res, next) => {
            if (!req.session.user) {
                return res.redirect('/auth/login');
            }
            if (roles.includes(req.session.user.role)) {
                return next();
            }
            res.status(403).render('errors/403', { title: '403 - Forbidden', layout: false });
        };
    },

    isActive: (req, res, next) => {
        if (req.session.user && req.session.user.status === 'active') {
            return next();
        }
        req.session.error = "Your account is not active.";
        res.redirect('/auth/login');
    }
};
