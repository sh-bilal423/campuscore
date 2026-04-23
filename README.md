# 🎓 CampusCore — Advanced University Management System

A full-featured university portal built with **PHP, MySQL, jQuery, and Bootstrap-free CSS**.  
Includes separate portals for **Students**, **Teachers**, and **Admins**.

---

## ✨ Features

- 🎓 **Student Portal** — GPA calculator, attendance tracking, fee vouchers, notifications
- 🔴 **Admin Panel** — Manage students, courses, grades, fees, and send notifications
- 🟢 **Teacher Portal** — Mark attendance, update grades, view enrolled students
- 🔐 **Secure Auth** — bcrypt passwords, prepared statements, XSS protection

## 📦 Tech Stack

`PHP 8` · `MySQL` · `jQuery 3.7` · `Font Awesome 6.5` · `Google Fonts` · `XAMPP`

---

## 🚀 Quick Setup

1. Install [XAMPP](https://www.apachefriends.org/) and start **Apache** + **MySQL**
2. Copy project to `C:\xampp\htdocs\campuscore\`
3. Import `database.sql` in **phpMyAdmin**
4. Visit `http://localhost/campuscore/setup.php` to set passwords
5. Delete `setup.php` after setup ⚠️

See **[GUIDE.md](GUIDE.md)** for full step-by-step instructions.

---

## 🔑 Demo Credentials

| Role    | Email                    | Password    |
|---------|--------------------------|-------------|
| Student | ali@campuscore.com       | student123  |
| Admin   | admin@campuscore.com     | admin123    |
| Teacher | ahmed@campuscore.com     | teacher123  |

---

## 📁 Project Structure

```
campuscore/
├── db.php                  ← Shared config & helper functions
├── index.php               ← Student home (login + register)
├── actions.php             ← Student AJAX handler
├── student_dashboard.php   ← Student dashboard
├── setup.php               ← One-time password setup
├── database.sql            ← Full DB schema + demo data
├── admin/                  ← Admin panel
└── teacher/                ← Teacher portal
```

---

## 📄 License

This project is licensed under the **MIT License** — see the [LICENSE](LICENSE) file for details.
