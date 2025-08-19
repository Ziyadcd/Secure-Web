SPACE WEB – PHP & MySQL PROJECT

By Ziyad Mouzoun

Project Overview:
-----------------
Space Web is a web-based application built with PHP, MySQL, HTML, CSS, and JavaScript. 
It includes user registration, login, a simple game, and an admin panel. 
The project focuses on secure coding practices and demonstrates protection against common web attacks.

Features:
---------
1. User Registration:
   - Password must be more than 4 characters and include lowercase, uppercase, and numbers.
   - Special characters like < or ' are not allowed; registration will fail if used.
   - Username must be between 4 and 8 characters.
   - Uses htmlspecialchars() for XSS protection.
   - SQL queries use prepared statements to prevent SQL injection.

2. User Sign-In:
   - Tracks login attempts using sessions.
   - After 3 failed attempts, the user is temporarily banned.
   - On successful login, a secure token is generated and sent to UserN.php.
   - Pages require a valid token; unauthorized access is blocked.

3. Game:
   - A simple JavaScript-based game for learning purposes.
   - Scores are saved in MySQL.
   - Displays the top 3 scores dynamically.

4. Admin Panel:
   - Admin user ('admine') can ban users and monitor security issues.
   - Admin access protected by tokens; only valid tokens allow entry.

Security Measures:
------------------
- htmlspecialchars() for XSS protection.
- Prepared statements for SQL injection protection.
- Session-based login attempt tracking to mitigate brute-force attacks.
- Token-based access control for admin and protected pages.
- Custom headers for extra security (e.g., X-Content-Type-Options: nosniff).
- **Clickjacking protection with headers:**
  - `X-Frame-Options: DENY`
  - `Content-Security-Policy: frame-ancestors 'none'`
  These prevent the site from being embedded in iframes.

Security Testing:
-----------------
- The site has been tested against common web attacks, including:
  - SQL Injection (error-based and blind testing)
  - Session manipulation attempts
  - Unauthorized access to admin pages
  - Brute-force login attempts (simulated with Hydra)
  - Clickjacking (iframe embedding tests)
- Protections successfully prevented:
  - SQL injection
  - Cross-site scripting (XSS)
  - Brute-force attacks via session tracking
  - Unauthorized access using token verification
  - Clickjacking via iframe embedding

Setup Instructions:
-------------------
1. Copy the project folder to a local server (XAMPP, WAMP, Laragon).
2. Create a MySQL database and update credentials in PHP files:
   $conn = new mysqli("DB_HOST", "DB_USERNAME", "DB_PASSWORD", "DB_NAME");
3. Open SignIn.php or registration.php in a browser to test.
4. Admin account username: 'admine'.
5. (Optional but recommended) Install Redis for login attempt tracking:
   - Ensure Redis server runs on 127.0.0.1:6379.
   - PHP Redis extension must be enabled.

Notes:
------
- Designed for learning secure PHP and MySQL practices.
- Admin account has full management access.
- Game feature demonstrates JavaScript and score tracking.
- Users cannot bypass login system due to session and token verification.
- Security testing performed in a controlled environment for educational purposes.
