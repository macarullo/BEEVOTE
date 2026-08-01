const express = require('express');
const path = require('path');
const session = require('express-session');
const expressLayouts = require('express-ejs-layouts');
const cookieParser = require('cookie-parser');
const morgan = require('morgan');
require('dotenv').config();

const app = express();
const PORT = process.env.PORT || 3000;

// Middleware
app.use(morgan('dev'));
app.use(express.json());
app.use(express.urlencoded({ extended: true }));
app.use(cookieParser());
app.use(express.static(path.join(__dirname, 'public')));

// Session configuration
app.use(session({
    secret: process.env.SESSION_SECRET,
    resave: false,
    saveUninitialized: false,
    cookie: {
        secure: process.env.NODE_ENV === 'production',
        maxAge: 1000 * 60 * 60 * 2 // 2 hours
    }
}));

// Passport initialization
const passport = require('./config/passport');
app.use(passport.initialize());
app.use(passport.session());

// View Engine
app.use(expressLayouts);
app.set('view engine', 'ejs');
app.set('views', path.join(__dirname, 'views'));
app.set('layout', 'layouts/main');

// Global Variables (similar to Laravel's Share)
app.use((req, res, next) => {
    res.locals.user = req.session.user || null;
    res.locals.error = req.session.error || null;
    res.locals.success = req.session.success || null;
    res.locals.currentPage = '';
    delete req.session.error;
    delete req.session.success;
    next();
});

// Routes
const webRoutes = require('./routes/web');
const authRoutes = require('./routes/auth');

app.use('/', webRoutes);
app.use('/auth', authRoutes);

// 404 Handler
app.use((req, res) => {
    res.status(404).render('errors/404', { title: '404 - Page Not Found', layout: false });
});

// Error Handler
app.use((err, req, res, next) => {
    console.error(err.stack);
    res.status(500).render('errors/500', { title: '500 - Server Error', layout: false });
});

app.listen(PORT, () => {
    console.log(`Server is running on http://localhost:${PORT}`);
});
