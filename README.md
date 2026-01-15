# 🕉️ Pandit Guru Booking System

<div align="center">

![Pandit Guru](https://img.shields.io/badge/Pandit-Guru-orange?style=for-the-badge)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)

**A Professional Web-Based Platform for Seamless Pandit Booking Services**

[Features](#-features) • [Installation](#-installation) • [Usage](#-usage) • [Screenshots](#-screenshots) • [License](#-license)

</div>

---

## 📖 Overview

**Pandit Guru Booking System** is a comprehensive web application designed to streamline the process of booking pandits (Hindu priests) for various religious ceremonies and rituals. This platform connects users with qualified pandits, making it easier to arrange religious services with just a few clicks.

### ✨ Why Pandit Guru?

- **Simplified Booking Process**: Book pandits for pujas, weddings, and ceremonies effortlessly
- **Professional Management**: Complete admin dashboard for managing bookings, pandits, and services
- **Real-Time Updates**: Track booking status and receive instant notifications
- **User-Friendly Interface**: Clean, modern design for seamless user experience
- **Secure & Reliable**: Built with security best practices and reliable technology stack

---

## 🚀 Features

### 👤 User Features
- ✅ **Easy Booking Interface** - Multi-step booking form with validation
- ✅ **Service Selection** - Browse and select from various religious services
- ✅ **Pandit Selection** - Choose from a list of qualified and experienced pandits
- ✅ **Booking Tracking** - Track your booking status in real-time
- ✅ **Responsive Design** - Works seamlessly on desktop, tablet, and mobile devices

### 🛠️ Admin Features
- ✅ **Dashboard** - Comprehensive overview of all bookings and statistics
- ✅ **Booking Management** - View, update, and manage all booking requests
- ✅ **Pandit Management** - Add, edit, and remove pandit profiles
- ✅ **Service Management** - Configure available religious services and pricing
- ✅ **Database Operations** - Backup and optimize database functionality
- ✅ **Secure Authentication** - Protected admin area with login system

---

## 🛠️ Technology Stack

| Technology | Purpose |
|------------|---------|
| **PHP** | Backend logic and server-side processing |
| **MySQL** | Database management and data storage |
| **JavaScript** | Frontend interactivity and dynamic content |
| **HTML5/CSS3** | Modern, responsive user interface |
| **AJAX** | Asynchronous data operations |
| **Font Awesome** | Professional icons and UI elements |

---

## 📋 Prerequisites

Before installation, ensure you have:

- **PHP 7.4+** or higher
- **MySQL 5.7+** or higher
- **Apache/Nginx** web server
- **phpMyAdmin** (recommended for database management)
- **Modern web browser** (Chrome, Firefox, Safari, Edge)

---

## 🔧 Installation

### Step 1: Clone the Repository

```bash
git clone https://github.com/kaushalsah606/Pandit-Guru-Booking-System.git
cd Pandit-Guru-Booking-System
```

### Step 2: Configure Database

1. Create a new MySQL database:
```sql
CREATE DATABASE pandit_booking;
```

2. Import the database schema:
```bash
mysql -u your_username -p pandit_booking < database/schema.sql
```

3. Update database credentials in `config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');
define('DB_NAME', 'pandit_booking');
```

### Step 3: Configure Web Server

**For Apache:**
- Copy the project to your web server directory (e.g., `htdocs`, `www`)
- Ensure `.htaccess` file is present (if using URL rewriting)
- Restart Apache server

**For Nginx:**
- Configure your server block to point to the project directory
- Set appropriate PHP-FPM settings
- Restart Nginx server

### Step 4: Set Permissions

```bash
chmod -R 755 .
chmod -R 777 uploads/  # If uploads directory exists
```

### Step 5: Access the Application

- **User Interface**: `http://localhost/pandit/` or `http://yourdomain.com/`
- **Admin Panel**: `http://localhost/pandit/admin/` or `http://yourdomain.com/admin/`

**Default Admin Credentials:**
```
Username: admin
Password: admin123
```
⚠️ **Important**: Change the default password immediately after first login!

---

## 💻 Usage

### For Users:

1. **Browse Services** - Navigate to the homepage and explore available religious services
2. **Select Service** - Click on "Book Now" and select your desired service
3. **Choose Pandit** - Select a pandit from the available options
4. **Provide Details** - Fill in the booking form with date, time, and contact information
5. **Submit Booking** - Review and submit your booking request
6. **Track Status** - Use the booking reference to track your request status

### For Administrators:

1. **Login** - Access the admin panel using your credentials
2. **Dashboard** - View overview of bookings, statistics, and recent activities
3. **Manage Bookings** - Review, approve, or reject booking requests
4. **Manage Pandits** - Add new pandits or update existing profiles
5. **Manage Services** - Configure services, pricing, and descriptions
6. **Database Maintenance** - Perform backups and optimizations

---

## 📁 Project Structure

```
pandit/
├── admin/                  # Admin panel files
│   ├── authenticate.php    # Authentication handler
│   ├── bookings.php        # Bookings management
│   ├── dashboard.php       # Admin dashboard
│   ├── login.php           # Admin login page
│   ├── pandits.php         # Pandit management
│   ├── services.php        # Service management
│   └── settings.php        # System settings
├── api/                    # API endpoints
│   ├── create_booking.php  # Create new booking
│   ├── get_bookings.php    # Fetch bookings
│   ├── save_pandit.php     # Save pandit data
│   └── ...                 # Other API files
├── assets/                 # Static assets
│   ├── css/                # Stylesheets
│   └── js/                 # JavaScript files
├── config/                 # Configuration files
│   └── database.php        # Database configuration
├── database/               # Database files
│   └── schema.sql          # Database schema
├── index.php               # Homepage
├── booking.php             # Booking page
└── README.md               # This file
```

---

## 🔒 Security Features

- ✅ **SQL Injection Protection** - Prepared statements and parameterized queries
- ✅ **XSS Prevention** - Input sanitization and output encoding
- ✅ **Session Management** - Secure session handling for admin authentication
- ✅ **Password Protection** - Encrypted password storage
- ✅ **CSRF Protection** - Token-based request validation (recommended to implement)

---

### ⚠️ **IMPORTANT NOTICE**

**This project is protected by copyright. Please adhere to the following:**

- ✅ You may **use** this project for personal or educational purposes with proper credit
- ❌ You may **NOT copy** this project without giving proper credit
- ❌ You may **NOT sell** or commercialize this project
- ❌ You may **NOT claim** this work as your own
- ❌ **Contributions are NOT accepted** - This is a personal project

---

## 📝 License & Copyright

```
Copyright (c) 2026 Kaushal Sah

This project is provided for educational and non-commercial use only.

Terms and Conditions:
1. You must give appropriate credit to the original author
2. You may not use this project for commercial purposes without permission
3. You may not sell, sublicense, or distribute this project
4. Any derivative work must include this copyright notice
5. This project is provided "as is" without warranty of any kind

For commercial licensing inquiries, please contact the author.
```

### ⚖️ Attribution Requirements

If you use or modify this project, you **MUST**:
- Keep all copyright notices intact
- Credit the original author (Kaushal Sah)
- Link back to this repository
- Clearly state any modifications made

### 🚫 Prohibited Uses

- ❌ Selling or commercializing without permission
- ❌ Removing copyright notices or attribution
- ❌ Claiming authorship or ownership
- ❌ Using for fraudulent or illegal purposes

---

## 📞 Support & Contact

If you encounter any issues or have questions:

- **GitHub Issues**: [Create an issue](https://github.com/kaushalsah606/Pandit-Guru-Booking-System/issues)
- **Email**: Contact through GitHub profile
- **Documentation**: Refer to code comments and this README

---

## ⭐ Show Your Support

If you find this project helpful, please consider:
- ⭐ **Starring** this repository
- 🐛 **Reporting** bugs and issues
- 💡 **Suggesting** new features
- 🤝 **Contributing** to the codebase

---

<div align="center">

**Made with ❤️ by [Kaushal Sah](https://github.com/kaushalsah606)**

**© 2026 Kaushal Sah - All Rights Reserved**

**Do Not Copy Without Credit | Do Not Sell**

[![GitHub](https://img.shields.io/badge/GitHub-kaushalsah606-181717?style=for-the-badge&logo=github)](https://github.com/kaushalsah606)

</div>
