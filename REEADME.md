# 🛒 Dynamic Shopping Cart System (PHP + MySQL + JS)

A fully functional shopping cart web application using PHP, MySQL, and JavaScript with real-time cart updates.

---

## 📦 Features

- Browse products dynamically from the database
- Add/remove/update items in cart (session-based)
- Real-time cart updates (AJAX)
- Secure checkout with order and order_items tables
- User registration & login with password encryption (hashing)
- Order history per user
- Admin panel to manage products (Add, Edit, Delete)

---

## 🗂 Folder Structure



├── assets/
│   └── images/
├── css/
│   ├── style.css
│   └── bootstrap.min.css
├── js/
│   └── cart.js
├── php/
│   ├── db.php
│   ├── checkout.php
│   ├── order_confirmation.php
│   └── seed_products.php (optional)
├── sql/
│   └── db.sql
├── index.php
├── login.php
├── signup.php
├── logout.php
├── README.md



## 🛠 Setup Instructions

1. **Import Database**
   - Open `phpMyAdmin`
   - Create a new DB (e.g., `shop`)
   - Import `sql/db.sql`

2. **Configure DB Connection**
   - Open `/php/db.php`
   - Update:
     ```php
     $mysqli = new mysqli("localhost", "root", "", "shop");
     ```

3. **Run Project**
   - Place folder in `htdocs` (XAMPP)
   - Start Apache & MySQL
   - Visit: `http://localhost/shop/`

---

## ✅ Admin Panel (Optional)

- Add/Edit/Delete products
- URL: `/admin/`
- Extend `products` table
- No login protection yet (add if needed)

---

## 🧪 Sample Test Users

- **User:**
  - Email: `user@example.com`
  - Pass: `123456`
- **Admin:**
  - (if implemented manually)

---

## 📌 Technologies Used

- PHP (Core + Sessions)
- MySQL (3 Tables)
- JavaScript (AJAX, DOM)
- HTML5 + CSS3 + Bootstrap 5

---

## 🙋 Contact

For help or suggestions, feel free to reach out.
