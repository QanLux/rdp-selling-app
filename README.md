<div align="center">

# 🚀 RDP Selling Web Application

[![PHP Version](https://img.shields.io/badge/PHP-7.4+-purple.svg)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-5.7+-blue.svg)](https://mysql.com)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)
[![PRs Welcome](https://img.shields.io/badge/PRs-welcome-brightgreen.svg)](CONTRIBUTING.md)

*A modern, secure, and feature-rich RDP selling platform built with pure PHP*

[📖 Live Demo](#) • [📋 Features](#-features) • [🚀 Quick Start](#-quick-start) • [📸 Screenshots](#-screenshots)

---

</div>

## ✨ Overview

Welcome to the **RDP Selling Web Application** - a complete, production-ready solution for selling Remote Desktop Protocol (RDP) services. Built with modern web technologies and following security best practices, this application provides a seamless experience for both administrators and customers.

### 🎯 Key Highlights

- **🔒 Enterprise-Grade Security** - Password hashing, prepared statements, and role-based access
- **🎨 Modern UI/UX** - Dark theme with smooth animations and responsive design
- **⚡ High Performance** - Optimized MySQL queries with proper indexing
- **📱 Mobile-First** - Fully responsive across all devices
- **🛠️ Easy Deployment** - Simple setup with cPanel/MySQL hosting

---

## 📋 Features

### 👤 User Features
- 🔐 **Secure Authentication** - Registration and login with validation
- 🛒 **Easy Ordering** - Multiple duration options (1h to 24h)
- 📊 **Order Tracking** - Real-time status updates and history
- 🔑 **Instant Access** - RDP credentials delivered upon completion
- 📱 **Mobile Friendly** - Optimized for all screen sizes

### 👨‍💼 Admin Features
- 🎛️ **Complete RDP Management** - Add, edit, and manage RDP packages
- 📈 **Order Processing** - Status management from pending to completed
- 🔗 **RDP Assignment** - Assign RDP servers to customer orders
- 👥 **User Management** - Ban/unban users with activity logging
- 📊 **Admin Dashboard** - Animated sidebar with comprehensive controls
- 📝 **Activity Logs** - Complete audit trail of admin actions

### 🛡️ Security Features
- 🔒 **Password Hashing** - bcrypt encryption for all passwords
- 🛡️ **SQL Injection Protection** - Prepared statements throughout
- ✅ **Input Validation** - Comprehensive sanitization and validation
- 🎭 **Session Security** - Secure session management
- 👥 **Role-Based Access** - Admin/User permission system

---

## 🛠️ Technology Stack

<div align="center">

| Component | Technology | Version |
|-----------|------------|---------|
| **Backend** | Pure PHP | 7.4+ |
| **Database** | MySQL | 5.7+ |
| **Frontend** | HTML5 + CSS3 + JavaScript | ES6+ |
| **Styling** | Custom CSS | Grid/Flexbox |
| **Security** | PDO + bcrypt | Latest |
| **Server** | Apache/Nginx | Any |

</div>

---

## 🚀 Quick Start

### 📋 Prerequisites

- ✅ PHP 7.4 or higher
- ✅ MySQL 5.7 or higher
- ✅ Web server (Apache/Nginx) or PHP built-in server
- ✅ PDO and PDO MySQL extensions enabled

### ⚡ Installation (3 Steps)

#### 1. 📦 Clone & Upload
```bash
git clone https://github.com/yourusername/rdp-selling-app.git
cd rdp-selling-app
# Upload all files to your web hosting
```

#### 2. 🗄️ Database Setup
```sql
-- Create database via cPanel/phpMyAdmin
-- Import the rdp.sql file
-- Update credentials in includes/db.php
```

#### 3. ⚙️ Configuration
```php
// Edit includes/db.php
define('DB_HOST', 'localhost');
define('DB_NAME', 'your_database_name');
define('DB_USER', 'your_db_username');
define('DB_PASS', 'your_db_password');
```

### 🎯 Default Admin Access
```
Email: admin@rdpapp.com
Password: admin123
```
> ⚠️ **Important**: Change the default password immediately after first login!

---

## 📸 Screenshots

<div align="center">

### 🏠 Landing Page
![Landing Page](https://via.placeholder.com/800x400/1a1a2e/8a2be2?text=RDP+App+Landing+Page)
*Modern dark theme with smooth animations*

### 👨‍💼 Admin Dashboard
![Admin Dashboard](https://via.placeholder.com/800x400/1a1a2e/8a2be2?text=Admin+Dashboard)
*Complete admin control panel with sidebar navigation*

### 📊 Order Management
![Order Management](https://via.placeholder.com/800x400/1a1a2e/8a2be2?text=Order+Management)
*Real-time order status updates and RDP assignment*

### 📱 Mobile Responsive
![Mobile View](https://via.placeholder.com/400x600/1a1a2e/8a2be2?text=Mobile+View)
*Optimized for mobile devices*

</div>

---

## 📁 Project Structure

```
rdp-selling-app/
├── 📁 includes/
│   ├── 🔧 db.php              # Database connection & config
│   └── ⚙️ functions.php       # Core functions & utilities
├── 🗄️ rdp.sql                 # MySQL schema & sample data
├── 🏠 index.php               # Landing page
├── 🔐 login.php               # User authentication
├── 📝 register.php            # User registration
├── 👤 user_dashboard.php      # Customer dashboard
├── 👨‍💼 admin_dashboard.php   # Admin control panel
├── 🚪 logout.php              # Session termination
├── 📖 README.md               # Project documentation
└── 📋 TODO.md                 # Development notes
```

---

## 🎮 Usage Guide

### 👤 For Customers
1. **📝 Register** - Create account with email verification
2. **🛒 Browse** - View available RDP packages
3. **⏰ Select Duration** - Choose from 1h to 24h options
4. **💳 Place Order** - Secure payment processing
5. **📊 Track Status** - Monitor order progress
6. **🔑 Access RDP** - Get credentials when completed

### 👨‍💼 For Administrators
1. **🔐 Admin Login** - Access admin panel
2. **🎛️ RDP Management** - Add/edit RDP packages
3. **📈 Order Processing** - Update statuses and assign RDP
4. **👥 User Management** - Monitor and manage users
5. **📊 Activity Logs** - Review admin actions

---

## 🔧 Configuration

### 🗄️ Database Configuration
```php
// includes/db.php
define('DB_HOST', 'localhost');          // Usually 'localhost'
define('DB_NAME', 'your_db_name');       // Your database name
define('DB_USER', 'your_username');      // Database username
define('DB_PASS', 'your_password');      // Database password
```

### 💰 Pricing Configuration
```php
// Edit user_dashboard.php - calculatePrice() function
function calculatePrice($duration) {
    $rates = [
        '1h' => 2.50,
        '3h' => 6.00,
        '5h' => 10.00,
        // Add your pricing
    ];
    return $rates[$duration] ?? 0;
}
```

### 🎨 Customization
- **Colors**: Modify CSS custom properties
- **Layout**: Adjust CSS Grid/Flexbox
- **Animations**: Change transition durations
- **Branding**: Update logos and text

---

## 🔒 Security Best Practices

- ✅ **Change Default Password** - Immediately after setup
- 🔐 **Use HTTPS** - SSL certificate required for production
- 💾 **Regular Backups** - Database and file backups
- 👁️ **Monitor Logs** - Review admin activity regularly
- 🔄 **Keep Updated** - PHP, MySQL, and dependencies
- 🛡️ **Firewall** - Configure server firewall rules
- 🔍 **Input Validation** - All user inputs sanitized

---

## 🌐 Browser Support

| Browser | Version | Status |
|---------|---------|--------|
| Chrome | 70+ | ✅ Full Support |
| Firefox | 65+ | ✅ Full Support |
| Safari | 12+ | ✅ Full Support |
| Edge | 79+ | ✅ Full Support |
| Mobile Safari | iOS 12+ | ✅ Full Support |
| Chrome Mobile | Android 7+ | ✅ Full Support |

---

## 📱 Responsive Design

- 📺 **Desktop**: Full feature set with sidebar navigation
- 💻 **Tablet**: Optimized layout with touch-friendly controls
- 📱 **Mobile**: Single-column layout with hamburger menu
- 🎯 **Accessibility**: WCAG 2.1 AA compliant

---

## 🐛 Troubleshooting

### 🚨 Common Issues & Solutions

#### Database Connection Error
```bash
# Check credentials in includes/db.php
# Verify database exists
# Ensure user has proper permissions
# Check PDO MySQL extension is enabled
```

#### Login Issues
- Clear browser cookies and cache
- Check if account is banned (admin panel)
- Verify password meets requirements (6+ chars)
- Check PHP session configuration

#### Permission Errors
- Ensure web server can write session files
- Check file permissions (755 for directories, 644 for files)
- Verify upload directories exist and are writable

#### Styling Issues
- Clear browser cache (Ctrl+F5)
- Check for CSS conflicts
- Verify all assets are loading (DevTools → Network)
- Test in incognito mode

---

## 🤝 Contributing

We welcome contributions! Please see our [Contributing Guide](CONTRIBUTING.md) for details.

### 🚀 How to Contribute
1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

### 📝 Development Setup
```bash
# Clone repository
git clone https://github.com/yourusername/rdp-selling-app.git

# Install dependencies (if any)
composer install  # For future PHP dependencies

# Set up local development server
php -S localhost:8000

# Import database
mysql -u root -p < rdp.sql
```

---

## 📄 License

This project is licensed under the **MIT License** - see the [LICENSE](LICENSE) file for details.

```
MIT License - feel free to use this project for personal or commercial purposes.
Attribution is appreciated but not required.
```

---

## 🙏 Acknowledgments

- **Icons**: Heroicons & Feather Icons
- **Fonts**: System font stack for optimal performance
- **Colors**: Carefully chosen for accessibility
- **Inspiration**: Modern web design trends

---

## 📞 Support & Contact

### 🆘 Need Help?
- 📧 **Email**: support@rdpapp.com
- 💬 **Issues**: [GitHub Issues](https://github.com/yourusername/rdp-selling-app/issues)
- 📖 **Documentation**: [Wiki](https://github.com/yourusername/rdp-selling-app/wiki)
- 💡 **Discussions**: [GitHub Discussions](https://github.com/yourusername/rdp-selling-app/discussions)

### 🌟 Show Your Support
- ⭐ **Star** this repository
- 🍴 **Fork** for your own use
- 📢 **Share** with others
- 💝 **Contribute** back to the project

---

<div align="center">

**Made with ❤️ by [Your Name]**

[⬆️ Back to Top](#-rdp-selling-web-application)

---

*If you find this project helpful, please give it a ⭐ star!*

</div>
