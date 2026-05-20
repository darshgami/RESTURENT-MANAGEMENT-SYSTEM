# Restaurant Management System (Foodies Hotel)

![Project Banner](FOODIES_HOTEL/images/logo.png)

A comprehensive **Restaurant Management System** developed using PHP, MySQL, HTML, CSS, and JavaScript. This system allows restaurants to manage their daily operations, including menu management, order processing, and user administration, efficiently.

## 🌟 Features

### 🧑‍💻 User Panel
- **User Registration & Authentication**: Secure sign-up and login functionality.
- **Browse Restaurants & Menus**: Users can explore available restaurants, categories, and specific menu items.
- **Order Management**: Add items to the cart, place orders, and make payments.
- **Feedback System**: Customers can submit feedback about their dining experience.
- **Responsive UI**: Accessible on multiple devices.

### 🛡️ Admin Panel
- **Admin Dashboard**: Centralized view of all activities.
- **Manage Restaurants**: Add, edit, or remove restaurants from the platform.
- **Manage Categories & Menus**: Complete control over food categories and menu items.
- **Product Management**: Track and manage available food products.
- **Delivery Partner Management**: Add and manage delivery personnel.
- **Order Tracking**: View and manage customer orders.

## 🛠️ Technologies Used

- **Frontend**: HTML5, CSS3, JavaScript, Bootstrap
- **Backend**: PHP (Core)
- **Database**: MySQL
- **Architecture**: Monolithic

## 🚀 Installation & Setup

Follow these steps to run the project locally on your machine:

1. **Prerequisites**: 
   - Install [XAMPP](https://www.apachefriends.org/index.html) (or WAMP/MAMP).
   - Ensure your system meets basic web server requirements.

2. **Clone/Copy Project**:
   - Copy the project folder into your local server's document root. 
     - For XAMPP: `C:\xampp\htdocs\RESTURENT-MANAGEMENT-SYSTEM`

3. **Database Configuration**:
   - Start **Apache** and **MySQL** from the XAMPP Control Panel.
   - Open your browser and go to `http://localhost/phpmyadmin/`.
   - Create a new database named `foodies`.
   - Import the `foodies.sql` database file (usually located in the project's database folder) into the newly created `foodies` database.

4. **Access the Application**:
   - **User Side**: `http://localhost/RESTURENT-MANAGEMENT-SYSTEM/FOODIES_HOTEL/index.php`
     - Test User: Username: `Dolly`, Password: `dolly123`
   - **Admin Side**: `http://localhost/RESTURENT-MANAGEMENT-SYSTEM/FOODIES_HOTEL/admin/index.php`
     - Test Admin: Username: `madhuri`, Password: `admin`

## 📁 Directory Structure

```text
RESTURENT-MANAGEMENT-SYSTEM/
│
├── FOODIES_HOTEL/         # Main Application Directory
│   ├── admin/             # Admin Panel source code
│   ├── css/               # Stylesheets
│   ├── js/                # JavaScript files
│   ├── images/            # Static assets and product images
│   ├── fonts/             # Font files
│   ├── database/          # SQL database backup files
│   ├── index.php          # Main Landing Page
│   ├── connection.php     # Database Connection
│   └── ...                # Other PHP files (login, register, etc.)
│
└── Running_instructions.txt # Setup instructions
```

## 🐛 Bug Fixes & Improvements

Recent updates have addressed several critical areas:
- **Security**: Mitigated SQL Injection vulnerabilities by improving database query handling.
- **Backend Stability**: Resolved session management issues and fixed deprecated PHP functions.
- **Frontend Refinements**: Improved layout responsiveness and fixed broken image links/placeholders.

## 📜 License
This project is open-source and available for educational purposes.
