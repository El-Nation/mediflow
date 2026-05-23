# Mediflow — Hospital Management System

A professional, role-based Hospital Patient Management and Medication Scheduling System built with HTML, CSS, JavaScript, and PHP.

---

## 📁 Project Structure

```
medicore/
├── index.html          ← Main entry point (open this in a browser)
├── css/
│   └── style.css       ← All styles and design tokens
├── js/
│   └── app.js          ← All frontend logic (state, rendering, auth)
├── php/
│   ├── auth.php        ← Login / logout / session management
│   ├── patients.php    ← Patient CRUD API
│   ├── staff.php       ← Nurse & Doctor management API
│   └── mar.php         ← MAR records & Audit log API
└── README.md           ← This file
```

---

## 🚀 Quick Start (Frontend Only)

Just open `index.html` in any modern browser — no server needed.

### Demo Accounts

| Username | Password  | Role              |
|----------|-----------|-------------------|
| admin    | admin123  | Super Administrator |
| doctor   | doc123    | Doctor            |
| nurse    | nurse123  | Nurse             |

---

## 🛠️ Full Stack Setup (with PHP Backend)

### Requirements
- PHP 7.4+ or 8.x
- A web server: Apache (XAMPP/WAMP) or Nginx
- MySQL/MariaDB (for production DB)

### Steps

1. **Copy the project** to your web server's root:
   - XAMPP: `C:/xampp/htdocs/medicore/`
   - Linux: `/var/www/html/medicore/`

2. **Start Apache** (and MySQL if using a database).

3. **Open in browser**: `http://localhost/medicore/`

4. **Connect the JS to PHP** — in `js/app.js`, replace the demo login function with a `fetch()` call to `php/auth.php`:

```javascript
async function doLogin() {
  const res = await fetch('php/auth.php?action=login', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
      username: document.getElementById('login-user').value,
      password: document.getElementById('login-pass').value,
    })
  });
  const data = await res.json();
  if (data.success) {
    state.role = data.role;
    state.user = { name: data.name, initials: data.initials };
    showApp();
  } else {
    document.getElementById('login-alert').style.display = 'block';
  }
}
```

5. **Database** — Create a MySQL database and replace the demo `$patients`, `$nurses`, `$doctors` arrays in the PHP files with real PDO queries. Example schema:

```sql
CREATE TABLE patients (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(100) NOT NULL,
  dob         DATE,
  address     TEXT,
  email       VARCHAR(150),
  reason      TEXT,
  history     TEXT,
  meds        TEXT,
  times       JSON,
  kin_name    VARCHAR(100),
  kin_info    VARCHAR(200),
  created_by  VARCHAR(100),
  status      ENUM('Admitted','Critical','Recovering','Stable') DEFAULT 'Admitted',
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

---

## 🔐 Role Permissions

| Feature                  | Super Admin | Doctor | Nurse |
|--------------------------|:-----------:|:------:|:-----:|
| View Dashboard           | ✅          | ✅     | ✅    |
| Create Patient Profile   | ✅          | ✅     | ✅    |
| Edit Patient Profile     | ✅          | ✅     | ❌    |
| Delete Patient Profile   | ✅          | ✅     | ❌    |
| View Medication Schedule | ✅          | ✅     | ✅    |
| Update MAR Records       | ✅          | ✅     | ✅    |
| Create Nurse Profile     | ✅          | ✅     | ❌    |
| Delete Nurse Profile     | ✅          | ❌     | ❌    |
| Create Doctor Profile    | ✅          | ❌     | ❌    |
| Delete Doctor Profile    | ✅          | ❌     | ❌    |
| View Audit Logs          | ✅          | ❌     | ❌    |

---

## 💊 Medication Schedule Time Blocks

| Block         | Time Range       |
|---------------|-----------------|
| Morning       | 8:00 AM – 12:00 PM |
| Afternoon     | 12:00 PM – 4:00 PM |
| Evening       | 4:00 PM – 8:00 PM  |
| Night         | 8:00 PM – 12:00 AM |
| Overnight     | 12:00 AM – 7:59 AM |

The active shift is automatically highlighted when a nurse logs in.

---

## 📝 Notes

- This is a **demo system** with in-memory data. Refreshing the page resets the data.
- For production, all PHP endpoints include proper session guards, role checks, and input sanitization.
- Passwords are hashed with `password_hash()` in `php/auth.php`.
- Replace demo arrays with real PDO/MySQL queries for a fully persistent system.

---

© 2025 MediCore HMS. All rights reserved.
