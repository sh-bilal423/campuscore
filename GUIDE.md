# 🎓 CampusCore — Complete Setup Guide
## Advanced University Management System

---

## 📁 Full File Structure

```
C:\xampp\htdocs\campuscore\
│
├── db.php                    ← Shared config & GPA functions
├── index.php                 ← Student Home (Login + Register + Contact)
├── actions.php               ← Student AJAX handler
├── student_dashboard.php     ← Student Dashboard
├── setup.php                 ← Run ONCE to set passwords
├── database.sql              ← Full DB schema + demo data
│
├── admin\
│   ├── login.php             ← Admin login (red themed)
│   ├── actions.php           ← Admin AJAX handler
│   └── dashboard.php         ← Full admin control panel
│
└── teacher\
    ├── login.php             ← Teacher login (green themed)
    ├── actions.php           ← Teacher AJAX handler
    └── dashboard.php         ← Teacher portal
```

---

## 🔧 STEP 1 — Start XAMPP

1. Open **XAMPP Control Panel**
2. Click **Start** next to **Apache** → turns GREEN
3. Click **Start** next to **MySQL** → turns GREEN
4. Both MUST be green before you continue

---

## 📂 STEP 2 — Copy Files

1. Go to: `C:\xampp\htdocs\`
2. Create folder: **`campuscore`**
3. Inside it, create two folders: **`admin`** and **`teacher`**
4. Copy files:

```
campuscore\db.php                  ✅
campuscore\index.php               ✅
campuscore\actions.php             ✅
campuscore\student_dashboard.php   ✅
campuscore\setup.php               ✅
campuscore\database.sql            ✅

campuscore\admin\login.php         ✅
campuscore\admin\actions.php       ✅
campuscore\admin\dashboard.php     ✅

campuscore\teacher\login.php       ✅
campuscore\teacher\actions.php     ✅
campuscore\teacher\dashboard.php   ✅
```

---

## 🗄️ STEP 3 — Set Up Database

1. Open browser → go to: `http://localhost/phpmyadmin`
2. If `campuscore_db` already exists → click it → click **Drop** → confirm
3. Click **"New"** in left sidebar
4. Database name: **`campuscore_db`** → click **Create**
5. Click **`campuscore_db`** in the sidebar
6. Click the **SQL** tab at top
7. Open `database.sql` in Notepad → **Ctrl+A** → **Ctrl+C**
8. Click in the SQL box → **Ctrl+A** → **Ctrl+V** to paste
9. Click **Go** (bottom right)
10. You should see many green success rows ✅

---

## 🔑 STEP 4 — Fix Passwords (REQUIRED!)

1. Open browser → go to: **`http://localhost/campuscore/setup.php`**
2. You will see a green page: **"CampusCore Setup Complete!"**
3. Note down the credentials shown
4. **Delete `setup.php` from your folder after this step**

---

## 🚀 STEP 5 — Open the Portals

| Portal | URL | Role |
|--------|-----|------|
| Student | `http://localhost/campuscore/` | Student |
| Admin | `http://localhost/campuscore/admin/login.php` | Admin |
| Teacher | `http://localhost/campuscore/teacher/login.php` | Teacher |

---

## 🔑 Login Credentials

### Students
| Email | Password |
|-------|----------|
| ali@campuscore.com | student123 |
| sara2@campuscore.com | student123 |
| omar@campuscore.com | student123 |
| fatima@campuscore.com | student123 |

### Admin
| Email | Password |
|-------|----------|
| admin@campuscore.com | admin123 |

### Teachers
| Email | Password |
|-------|----------|
| ahmed@campuscore.com | teacher123 |
| sara@campuscore.com | teacher123 |
| bilal@campuscore.com | teacher123 |
| (all teachers) | teacher123 |

---

## ✅ New Features Added

### 🎓 Student Dashboard
- **Auto GPA Calculator** — grades automatically convert to 4.0 scale
- **GPA Card** — shows CGPA, standing (Distinction / Good / Satisfactory), bar chart
- **Grade Table** — shows grade, credit, points, weighted score per course
- **GPA Scale info** — A+=4.0, A=4.0, A-=3.67, B+=3.33 ... etc
- **Attendance per Course** — shows % per course with color bar (red/yellow/green)
- **Fee Vouchers** — shows all issued vouchers with amount, due date and status
- **Notifications** — live notification bell with unread badge and click-to-read

### 🔴 Admin Panel (New Sections)
- **Attendance Panel** — select course + date, mark all students present/absent/late
- **Fee Vouchers Panel** — issue fee vouchers to specific students; auto-sends notification
- **Notifications Panel** — send notifications to ALL students or specific student
  - Types: General, Festival 🎉, Fee 💳, Urgent ⚠️
- **Student GPA** — shown in student list table, color-coded

### 🟢 Teacher Portal (Enhanced)
- **Attendance Marking** — teacher selects their course + date, marks each student
- **Grade Management** — update grades per student, only for their own courses
- **View Course Students** — popup modal per course
- **My Students table** — search by name/roll, filter by course

---

## 🔐 Security

| Feature | How |
|---------|-----|
| Passwords | bcrypt `password_hash()` |
| SQL Injection | Prepared statements throughout |
| XSS | `htmlspecialchars()` everywhere |
| Auth Guards | `need_student()`, `need_admin()`, `need_teacher()` |
| Teacher scope | Teachers can only update grades for their own courses |

---

## 🛠️ Troubleshooting

| Problem | Fix |
|---------|-----|
| Blank white page | Check Apache is green in XAMPP |
| DB Error box | Check MySQL is green. Import database.sql first |
| Login says incorrect password | Run setup.php again |
| 404 Not Found | Check files are in C:\xampp\htdocs\campuscore\ |
| AJAX not working | Press F12 in browser → check Console tab for errors |

---

## 📦 Technologies

HTML5 · CSS3 · JavaScript · jQuery 3.7 · PHP 8 · MySQL · Font Awesome 6.5 · Google Fonts · XAMPP (Apache + MySQL)

---
*CampusCore v1.0 — Advanced University Web Development Project*
