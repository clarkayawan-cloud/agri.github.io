# Google OAuth Setup Instructions for AgriGrant

## Step 1: Set up Google Cloud Project

1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Create a new project or select an existing one
3. Enable the following APIs:
   - Google+ API (or Google People API)
   - Google OAuth2 API

## Step 2: Create OAuth 2.0 Credentials

1. In Google Cloud Console, go to **APIs & Services** > **Credentials**
2. Click **Create Credentials** > **OAuth 2.0 Client ID**
3. Choose **Web application**
4. Set the following:
   - **Authorized JavaScript origins**: `http://localhost`
   - **Authorized redirect URIs**: `http://localhost/Capstone/google_callback.php`
5. Save and copy your **Client ID** and **Client Secret**

## Step 3: Configure the Application

1. Open `config/google_config.php`
2. Replace the placeholder values:
   ```php
   'client_id' => 'YOUR_ACTUAL_GOOGLE_CLIENT_ID_HERE',
   'client_secret' => 'YOUR_ACTUAL_GOOGLE_CLIENT_SECRET_HERE',
   ```

## Step 4: Set up Database

1. Start XAMPP and ensure MySQL is running
2. Open your browser and go to: `http://localhost/Capstone/setup_database.php`
3. This will create the necessary database and tables

## Step 5: Test the Setup

1. Go to `http://localhost/Capstone/login.php`
2. Try logging in with Google using any of the program buttons
3. Your profile should appear in the dashboard header

## Features Implemented

### Login Page
- ✅ Traditional login form (existing functionality preserved)
- ✅ Google Sign-In buttons for each agricultural program
- ✅ Beautiful split-screen design with AgriGrant branding

### Authentication
- ✅ Google OAuth 2.0 integration
- ✅ User profile storage in database
- ✅ Persistent login with secure session tokens
- ✅ Automatic role assignment based on program selection

### Dashboard Integration
- ✅ User's Gmail profile picture in header (top-right)
- ✅ Display of full name from Google account
- ✅ Gmail address shown below name
- ✅ Program role indicator
- ✅ Secure logout with session cleanup

### Security Features
- ✅ Secure session token management
- ✅ Database token validation
- ✅ Automatic session cleanup on logout
- ✅ Cookie-based persistent login (30 days)

## Database Tables Created

### users
- `id` - Primary key
- `google_id` - Google account ID
- `email` - User's email address
- `name` - Full name from Google
- `picture` - Profile picture URL
- `role` - Agricultural program role
- `created_at` / `updated_at` - Timestamps

### user_sessions
- `id` - Primary key
- `user_id` - Foreign key to users table
- `session_token` - Secure session token
- `expires_at` - Token expiration
- `created_at` - Creation timestamp

## Troubleshooting

### Common Issues:

1. **"Connection failed" error**
   - Make sure XAMPP MySQL is running
   - Check database credentials in `include/db.php`

2. **Google OAuth errors**
   - Verify your Client ID and Secret in `config/google_config.php`
   - Check that redirect URI matches exactly in Google Cloud Console

3. **Profile picture not showing**
   - This is normal for newly created Google accounts
   - The system will show the user's initial instead

4. **Session issues**
   - Clear browser cookies and try again
   - Check that sessions are enabled in PHP

## Security Notes

- Session tokens expire after 30 days
- All database queries use prepared statements
- User input is properly sanitized
- HTTPS is recommended for production use

## Next Steps

After setup, you can:
- Customize the agricultural program roles
- Add more user profile fields
- Implement role-based access control
- Add user management features

---

**Note**: For production use, make sure to:
1. Use HTTPS
2. Set up proper error logging
3. Implement rate limiting
4. Use environment variables for sensitive data