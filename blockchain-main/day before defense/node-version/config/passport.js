const passport = require('passport');
const GoogleStrategy = require('passport-google-oauth20').Strategy;
const User = require('../models/User');

if (process.env.GOOGLE_CLIENT_ID && process.env.GOOGLE_CLIENT_SECRET) {
    passport.use(new GoogleStrategy({
        clientID: process.env.GOOGLE_CLIENT_ID,
        clientSecret: process.env.GOOGLE_CLIENT_SECRET,
        callbackURL: "/auth/google/callback"
      },
      async (accessToken, refreshToken, profile, done) => {
        try {
            const googleId = profile.id;
            const email = profile.emails[0].value;
            const name = profile.displayName;
    
            let user = await User.findByGoogleId(googleId);
            
            if (!user) {
                // Check if user exists with same email but no google_id
                user = await User.findByEmail(email);
                if (user) {
                    // Link account
                    await User.updateGoogleId(user.id, googleId);
                    user.google_id = googleId;
                } else {
                    // Create new user
                    const userId = await User.createFromGoogle({
                        google_id: googleId,
                        email: email,
                        name: name
                    });
                    user = await User.findById(userId);
                }
            }
    
            return done(null, user);
        } catch (error) {
            return done(error, null);
        }
      }
    ));
} else {
    console.warn("Google OAuth keys missing in .env. Social login will be disabled.");
}

passport.serializeUser((user, done) => {
    done(null, user.id);
});

passport.deserializeUser(async (id, done) => {
    try {
        const user = await User.findById(id);
        done(null, user);
    } catch (error) {
        done(error, null);
    }
});

module.exports = passport;
