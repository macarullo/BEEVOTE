const express = require('express');
const router = express.Router();
const { isAuthenticated, hasRole, isActive } = require('../middleware/auth');

const ElectionController = require('../controllers/ElectionController');
const VoterController = require('../controllers/VoterController');
const AdminController = require('../controllers/AdminController');
const JudgeController = require('../controllers/JudgeController');
const ProfileController = require('../controllers/ProfileController');

// Landing page redirection
router.get('/', (req, res) => {
    if (req.session.user) {
        const role = req.session.user.role;
        switch (role) {
            case 'admin': return res.redirect('/admin/dashboard');
            case 'comelec': return res.redirect('/comelec/dashboard');
            case 'judge': return res.redirect('/judge/dashboard');
            default: return res.redirect('/voter/dashboard');
        }
    }
    res.redirect('/auth/login');
});

// Profile / Settings
router.get('/profile', isAuthenticated, isActive, ProfileController.show);

// Transparency Portal / Hash Lookup
router.get('/hash-lookup', (req, res) => {
    res.render('hash-lookup', { title: 'Transparency Portal' });
});

router.get('/transparency', isAuthenticated, isActive, AdminController.transparencyPortal);

// Admin Routes
router.get('/admin/dashboard', isAuthenticated, isActive, hasRole(['admin']), AdminController.dashboard);
router.get('/admin/users', isAuthenticated, isActive, hasRole(['admin']), AdminController.usersIndex);
router.post('/admin/users/:id/role', isAuthenticated, isActive, hasRole(['admin']), AdminController.updateUserRole);
router.get('/admin/errors', isAuthenticated, isActive, hasRole(['admin']), AdminController.errorMonitor);

// COMELEC Routes
router.get('/comelec/dashboard', isAuthenticated, isActive, hasRole(['comelec']), ElectionController.dashboard);
router.get('/comelec/elections', isAuthenticated, isActive, hasRole(['comelec']), ElectionController.index);
router.get('/comelec/elections/create', isAuthenticated, isActive, hasRole(['comelec']), ElectionController.create);
router.post('/comelec/elections', isAuthenticated, isActive, hasRole(['comelec']), ElectionController.store);
router.post('/comelec/elections/:id/activate', isAuthenticated, isActive, hasRole(['comelec']), ElectionController.activate);
router.post('/comelec/elections/:id/complete', isAuthenticated, isActive, hasRole(['comelec']), ElectionController.complete);
router.get('/comelec/candidates', isAuthenticated, isActive, hasRole(['comelec']), ElectionController.globalCandidates);
router.post('/comelec/candidates', isAuthenticated, isActive, hasRole(['comelec']), ElectionController.globalStoreCandidate);
router.get('/comelec/elections/:id/candidates', isAuthenticated, isActive, hasRole(['comelec']), ElectionController.showCandidates);
router.get('/comelec/elections/:id/tabulation', isAuthenticated, isActive, hasRole(['comelec', 'admin']), ElectionController.tabulation);
router.post('/comelec/elections/:id/candidates', isAuthenticated, isActive, hasRole(['comelec']), ElectionController.storeCandidate);
router.post('/comelec/elections/:id/candidates/:candidateId/delete', isAuthenticated, isActive, hasRole(['comelec']), ElectionController.deleteCandidate);
router.get('/comelec/blockchain', isAuthenticated, isActive, hasRole(['comelec', 'admin']), AdminController.blockchainAudit);
router.get('/comelec/results', isAuthenticated, isActive, hasRole(['comelec', 'admin']), ElectionController.results);

// Voter Routes
router.get('/voter/dashboard', isAuthenticated, isActive, hasRole(['voter']), VoterController.dashboard);
router.get('/voter/elections', isAuthenticated, isActive, hasRole(['voter']), VoterController.elections);
router.get('/voter/elections/:id', isAuthenticated, isActive, hasRole(['voter']), VoterController.showCandidates);
router.post('/voter/elections/:id/vote', isAuthenticated, isActive, hasRole(['voter']), VoterController.castVote);
router.get('/voter/receipt', isAuthenticated, isActive, hasRole(['voter']), VoterController.receipt);

// Judge Routes
router.get('/judge/dashboard', isAuthenticated, isActive, hasRole(['judge']), JudgeController.dashboard);
router.get('/judge/elections/:id/score', isAuthenticated, isActive, hasRole(['judge']), JudgeController.showJudgeSheet);
router.post('/judge/elections/:id/score', isAuthenticated, isActive, hasRole(['judge']), JudgeController.submitScore);
router.post('/judge/elections/:id/score/lock', isAuthenticated, isActive, hasRole(['judge']), JudgeController.lockScore);

module.exports = router;
