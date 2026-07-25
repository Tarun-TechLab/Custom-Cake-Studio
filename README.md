# 🎂 Custom Cake Studio

A responsive **PHP & MySQL** based cake ordering website developed as a college project. The application includes customer authentication, shopping cart functionality, an admin panel for product management, and a MySQL database integrated using **XAMPP**.

🌐 **Live Demo:**  
https://customcakestudio.infinityfreeapp.com

---

## ✨ Features

- 👤 User Registration & Login
- 🎂 Browse Cake Products
- 🛒 Shopping Cart
- 📦 Place Orders
- 🔐 Admin Dashboard
- ➕ Add, Edit & Delete Products
- 🖼️ Product Image Upload
- 📱 Responsive Design
- 🗄️ MySQL Database Integration

---

## 🛠️ Tech Stack

| Technology | Used |
|------------|------|
| HTML5 | ✅ |
| CSS3 | ✅ |
| JavaScript | ✅ |
| PHP | ✅ |
| MySQL | ✅ |
| XAMPP | ✅ |

---

# 📸 Screenshots

## 🏠 Home Page

![Home Page](screenshots/home.php.png)

---

## 🔐 Login Page

![Login Page](screenshots/login.php.png)

---

## 🍰 Products Page

![Products Page](screenshots/product.php.png)

---

## 👨‍💼 Admin Dashboard

![Admin Dashboard](screenshots/admin.php.png)

---

# ⚙️ Installation

### 1. Clone the repository

```bash
git clone https://github.com/Tarun-TechLab/Custom-Cake-Studio.git
```

### 2. Move the project

Copy the project folder into:

```
xampp/htdocs/
```

### 3. Import the database

Open **phpMyAdmin**

Create a database named

```
custom_cake_studio
```

Import

```
db/custom_cake_studio.sql
```

### 4. Configure Database

Open

```
db/config.php
```

Use the default XAMPP configuration.

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'custom_cake_studio');
```

### 5. Run the project

```
http://localhost/Custom-Cake-Studio/
```

---

# 📂 Project Structure

```
Custom-Cake-Studio
│
├── admin/
├── db/
├── gallery/
├── home/
├── screenshots/
├── uploads/
│
├── index.php
├── home.php
├── products.php
├── cart.php
├── login page.php
├── registration page.php
└── README.md
```

---

# 🚀 Future Improvements

- Online Payment Gateway
- Order Tracking
- Email Notifications
- Customer Reviews
- Wishlist
- Coupon System
- Dark Mode

---

# 👨‍💻 Author

**Tarun Sinha**

GitHub:
https://github.com/Tarun-TechLab

LinkedIn:
https://www.linkedin.com/in/sinhatarun2006/

Instagram:
https://www.instagram.com/_tarunsinha_

---

## ⭐ If you found this project useful, consider giving it a Star!
