# 🏥 Mediflow — Modern Healthcare Management System

Mediflow is a secure, role-based hospital management platform built for modern healthcare operations. It streamlines patient records, medication scheduling, staff oversight, and audit tracking — all in one system.

🔗 **Live Demo:** [mediflow.eghedev.com](https://mediflow.eghedev.com)

---

## 🚀 Features

- 🔐 **Role-Based Access Control** — Admin, Doctor, and Nurse roles with separate dashboards
- 👨‍⚕️ **Patient Management** — Add, edit, and track patient records and admission history
- 💊 **Medication Scheduling** — Schedule and administer medications with time-based reminders
- 🩺 **Doctor & Nurse Management** — Staff profiles, departments, qualifications and employment status
- 📋 **MAR (Medication Administration Records)** — Full drug tracking per patient
- 📊 **Audit & Activity Logs** — Track every action performed in the system
- 🔔 **Notifications** — Real-time alerts for staff

---

## 🛠️ Tech Stack

| Layer | Technology |
|-------|-----------|
| Frontend | HTML5, CSS3, JavaScript |
| Backend | PHP |
| Database | MySQL |
| Server | Apache (XAMPP) |

---

## 🗄️ Database Setup

1. Import `mediflow.sql` into your MySQL database via phpMyAdmin
2. Update your DB credentials in `php/config.php`

```php
$host = 'localhost';
$dbname = 'mediflow';
$username = 'root';
$password = '';
```

---

## ⚙️ Installation

```bash
# Clone the repository
git clone https://github.com/El-Nation/mediflow.git

# Move to your htdocs folder
cp -r mediflow /xampp/htdocs/

# Import the database
# Open phpMyAdmin → Create DB → Import mediflow.sql

# Visit in browser
http://localhost/mediflow
```

---

## 👤 Default Login

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@mediflow.com | admin123 |

---

## 📸 Screenshots

> Dashboard showing patient records, staff management and medication scheduling.

---

## 👨‍💻 Developer

Built by **El-Nation** — [github.com/El-Nation](https://github.com/El-Nation)
