A simple web-based Library Management System developed using PHP and MySQL. This project helps manage books, users, issuing/returning books, and administrative tasks efficiently.

🚀 Features
👤 User Panel
User registration & login
Search available books
Issue books
View issued books history
Return books
🔐 Admin Panel
Admin dashboard
Add / manage books
Manage categories & authors
Issue and return books
View registered users
Reports and records
🛠️ Technology Stack
Frontend: HTML, CSS, JavaScript
Backend: PHP
Database: MySQL
Server: Apache (XAMPP / WAMP / LAMP)
📦 Installation Guide
Step 1: Download Project
Download and unzip the project file.
Copy the library folder.
Step 2: Move to Server Directory

Paste the folder into your server root directory:

For XAMPP → htdocs
For WAMP → www
For LAMP → /var/www/html
🗄️ Database Configuration
Open phpMyAdmin

Create a new database:

library
Import the SQL file:
Go to Import tab
Select library.sql (inside project folder)
Click Go
🌐 Run the Project
User Panel

Open browser and go to:

http://localhost/library

User Login Details

Username: test@gmail.com
Password: Test@123
Admin Panel

Open browser and go to:

http://localhost/library/admin

Admin Login Details

Username: admin
Password: Test@123
⚙️ Requirements
PHP >= 5.6 (Recommended: PHP 7+)
MySQL / MariaDB
Apache Server
Web Browser (Chrome, Edge, etc.)
XAMPP / WAMP / LAMP
📁 Project Structure
library/
│── admin/          # Admin panel files
│── css/            # Stylesheets
│── js/             # JavaScript files
│── includes/       # Database and config files
│── images/         # Images and assets
│── index.php       # Main entry point
│── library.sql     # Database file
⚠️ Troubleshooting
Database not connecting
Check includes/config.php
Verify DB username/password
Page not loading
Ensure Apache & MySQL are running
Login not working
Re-import database
Check credentials
🔒 Security Notes
Change default login credentials after setup
Use strong passwords
Restrict admin access in production
📌 Future Improvements
Email notifications
Book reservation system
Fine calculation automation
API integration
Mobile responsiveness improvements
📖 More Information

For detailed explanation and source:
👉 https://phpgurukul.com/online-library-management-system/