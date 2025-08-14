# 🛒 PHP eCommerce Platform

A fully functional eCommerce website built with **pure PHP**, **MySQL**, and **Bootstrap**.  
Includes both a **customer-facing store** and a complete **admin dashboard** for managing products, categories, users, and comments.

---

## 🚀 Features

### **Customer Side**

- Browse products by category
- View product details with images, price, and description
- Search and filter items
- Responsive design for all devices
- User registration & login

### **Admin Dashboard**

- **User Management**: Add, edit, delete, approve members
- **Category Management**: Add, edit, delete categories with ordering and visibility settings
- **Product Management**: Add, edit, delete products with image uploads
- **Comment Management**: Approve, delete, and manage product reviews
- Dashboard statistics and latest activity

### **Security**

- Secure password hashing (SHA1)
- SQL injection prevention using prepared statements
- Session-based authentication
- Image upload validation

---

## 🛠️ Technologies Used

- **Backend**: PHP (Procedural)
- **Frontend**: HTML5, CSS3, Bootstrap 5, JavaScript, jQuery
- **Database**: MySQL
- **Icons**: Font Awesome

---

## 📂 Project Structure

eCommerce/
│── admin/ # Admin dashboard pages
│── uploads/ # Uploaded images (products, profiles)
│── includes/ # Helper functions & database connection
│── templates/ # Header, footer, navigation
│── init.php # Initialization file
│── index.php # Home page
│── categories.php # Products by category
│── items.php # Single product view
│── login.php # User authentication
│── members.php # User profile management
└── README.md

---

## 🖼️ Screenshots

### **Home Page**

![Home Page](screenshots/home.png)

### **Product Page**

![Product Page](screenshots/product.png)

### **Admin Dashboard**

![Admin Dashboard](screenshots/admin.png)

---

## 📦 Database Setup

1. Import the `database.sql` file into your MySQL server.
2. Update the database credentials in `connect.php`.

---

## ▶️ Installation

1. Clone the repository: git clone https://github.com/EL-RAS/ecommerce-platform.git

2. Move the project to your local server directory (e.g., htdocs for XAMPP).

3. Create a database and import the provided SQL file.

4. Update the DB credentials in connect.php.

5. Open http://localhost/ecommerce-platform in your browser.

---

## 👨‍💻 Admin Credentials

Username: admin
Password: admin

---
