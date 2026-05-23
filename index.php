<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mediflow — Modern Healthcare Management</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css?v=1.1">
<script src="js/app_v2.js?v=2.1" defer></script>
<link rel="icon" type="image/x-icon" href="favicon.ico">
</head>
<body>

<!-- ══════════════════════════════════════
     LOGIN PAGE
══════════════════════════════════════ -->
<div id="login-page" class="page active">
  <div class="bg-grid"></div>
  <div class="bg-orbs"><div class="orb orb-1"></div><div class="orb orb-2"></div></div>

  <div class="login-left">
    <div class="brand-logo">
      <div class="brand-icon">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <path d="M12 5v14m-7-7h14"/>
          <path d="M3 13h2l2-5 4 10 2-5h2"/>
        </svg>
      </div>
      <div class="brand-name">Medi<span>flow</span></div>
    </div>
    <h1 class="login-headline">Streamlined care,<br><em>connected</em> workflows.</h1>
    <p class="login-sub">A secure, role-based hospital management platform built for modern healthcare — from patient records to medication scheduling and staff oversight.</p>
    <div class="feature-pills">
      <div class="pill">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        Role-Based Access
      </div>
      <div class="pill">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        Medication Scheduling
      </div>
      <div class="pill">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/></svg>
        Audit Trails
      </div>
      <div class="pill">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
        Staff Management
      </div>
    </div>
  </div>

  <div class="login-right">
    <div class="form-title">Welcome back</div>
    <div class="form-sub">Sign in to access your dashboard</div>
    <div id="login-alert" class="alert-msg">Invalid credentials. Please try again.</div>
    <div class="form-group">
      <label class="form-label">Email</label>
      <input type="email" class="form-control" id="login-user" placeholder="Enter your email" value="">
    </div>
    <div class="form-group">
      <label class="form-label">Password</label>
      <input type="password" class="form-control" id="login-pass" placeholder="Enter your password" value="">
    </div>
    <div class="form-group" style="margin-top:-10px; text-align:right;">
      <a href="#" class="forgot-link" onclick="alert('Please contact your IT administrator to reset your password.')">Forgot password?</a>
    </div>
    <button class="btn-login" onclick="doLogin()">Sign In →</button>

  </div>
</div>

<!-- ══════════════════════════════════════
     MAIN APP
══════════════════════════════════════ -->
<div id="app-page" class="page">
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
      <div class="brand-icon" style="width:38px; height:38px;">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="width:20px; height:20px;">
          <path d="M12 5v14m-7-7h14"/>
          <path d="M3 13h2l2-5 4 10 2-5h2"/>
        </svg>
      </div>
      <div class="brand-name" style="font-size:20px; text-transform:none; letter-spacing:0;">Medi<span>flow</span></div>
    </div>
    <nav class="sidebar-nav" id="sidebar-nav"></nav>
    <div class="sidebar-user">
      <div class="user-card">
        <div class="user-avatar" id="user-avatar-sidebar">AD</div>
        <div>
          <div class="user-name" id="user-name-sidebar">Admin User</div>
          <div class="user-role" id="user-role-sidebar">Super Admin</div>
        </div>
        <button class="logout-btn" onclick="doLogout()" title="Logout">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16">
            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
            <polyline points="16 17 21 12 16 7"/>
            <line x1="21" y1="12" x2="9" y2="12"/>
          </svg>
        </button>
      </div>
    </div>
  </aside>

  <div class="main-content">
    <header class="topbar">
      <div class="hamburger" id="hamburger" onclick="toggleSidebar()">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="20" height="20">
          <line x1="3" y1="12" x2="21" y2="12"></line>
          <line x1="3" y1="6" x2="21" y2="6"></line>
          <line x1="3" y1="18" x2="21" y2="18"></line>
        </svg>
      </div>
      <div class="topbar-title" id="topbar-title">Dashboard</div>
      <div class="topbar-search">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="text" id="top-search" placeholder="Search patients, staff…" oninput="doGlobalSearch(this.value)" onfocus="this.value && doGlobalSearch(this.value)">
        <div id="search-overlay" class="search-results-overlay"></div>
      </div>
      <div class="topbar-actions">
        <div class="icon-btn" title="Notifications" onclick="toggleNotifications()">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
          <span id="notif-dot" class="notif-dot" style="display:none"></span>
        </div>
        <div class="icon-btn" title="Settings" onclick="openSettings()">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.07 4.93A10 10 0 0 1 21 12a10 10 0 0 1-1.93 7.07M4.93 19.07A10 10 0 0 1 3 12a10 10 0 0 1 1.93-7-7"/></svg>
        </div>
      </div>
    </header>

    <div class="content-area">

      <!-- DASHBOARD -->
      <div class="panel active" id="panel-dashboard">
        <div class="stats-grid" id="stats-grid"></div>
        <div class="grid-2" style="gap:20px;margin-bottom:20px;">
          <div>
            <div class="section-header">
              <div class="section-title">Recent Patients</div>
              <button class="btn btn-outline btn-sm" onclick="showPanel('panel-patients')">View All</button>
            </div>
            <div class="table-card">
              <table><thead><tr><th>Patient</th><th>Condition</th><th>Status</th></tr></thead>
              <tbody id="recent-patients-tbody"></tbody></table>
            </div>
          </div>
          <div id="dashboard-right-col"></div>
        </div>
        <div>
          <div class="section-header"><div class="section-title">Recent Activity</div></div>
          <div class="table-card"><div class="audit-list" id="dashboard-audit"></div></div>
        </div>
      </div>

      <!-- PATIENTS -->
      <div class="panel" id="panel-patients">
        <div class="section-header">
          <div class="section-title">Patient Records</div>
          <div class="section-actions">
            <button class="btn btn-outline btn-sm">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg> Filter
            </button>
            <button class="btn btn-primary btn-sm" id="add-patient-btn" onclick="openPatientModal()">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg> Add Patient
            </button>
          </div>
        </div>
        <div class="table-card">
          <table>
            <thead><tr><th>Patient</th><th>Age</th><th>Reason</th><th>Current Medication</th><th>Created By</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody id="patients-tbody"></tbody>
          </table>
        </div>
      </div>

      <!-- MEDICATION -->
      <div class="panel" id="panel-medication">
        <div class="section-header">
          <div class="section-title">Medication Schedule</div>
          <div class="section-actions"><span id="current-time-display" style="font-size:13px;color:var(--teal);font-weight:600;"></span></div>
        </div>
        <div class="schedule-grid" id="schedule-grid"></div>
      </div>

      <!-- NURSES -->
      <div class="panel" id="panel-nurses">
        <div class="section-header">
          <div class="section-title">Nurse Management</div>
          <div class="section-actions">
            <button class="btn btn-primary btn-sm" id="add-nurse-btn" onclick="openNurseModal()">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg> Add Nurse
            </button>
          </div>
        </div>
        <div class="table-card">
          <table>
            <thead><tr><th>Nurse</th><th>Staff ID</th><th>Department</th><th>Qualification</th><th>Experience</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody id="nurses-tbody"></tbody>
          </table>
        </div>
      </div>

      <!-- DOCTORS -->
      <div class="panel" id="panel-doctors">
        <div class="section-header">
          <div class="section-title">Doctor Management</div>
          <div class="section-actions">
            <button class="btn btn-primary btn-sm" onclick="openDoctorModal()">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg> Add Doctor
            </button>
          </div>
        </div>
        <div class="table-card">
          <table>
            <thead><tr><th>Doctor</th><th>Staff ID</th><th>Specialty</th><th>License No.</th><th>Experience</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody id="doctors-tbody"></tbody>
          </table>
        </div>
      </div>

      <div class="panel" id="panel-mar">
        <div class="section-header">
          <div class="section-title">Medication Administration Records</div>
          <button class="btn btn-primary btn-sm" onclick="openMARModal()">+ Add Record</button>
        </div>
        <div class="table-card">
          <table>
            <thead><tr><th>Patient</th><th>Drug</th><th>Dosage</th><th>Schedule & Date</th><th>Prescribed By</th><th>Administered By / Reason</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody id="mar-tbody"></tbody>
          </table>
        </div>
      </div>

      <!-- AUDIT -->
      <div class="panel" id="panel-audit">
        <div class="section-header"><div class="section-title">Audit & Activity Logs</div></div>
        <div class="table-card"><div class="audit-list" id="audit-list"></div></div>
      </div>

    </div>
  </div>
</div>

<!-- ══════════════ MODALS ══════════════ -->
<div class="modal-overlay" id="patient-modal">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title">Add / Edit Patient</div>
      <button class="modal-close" onclick="closeModal('patient-modal')">✕</button>
    </div>
    <div class="modal-body">
      <div class="form-grid">
        <div class="form-group"><label class="form-label">Full Name</label><input type="text" class="form-control" id="p-name" placeholder="Patient full name"></div>
        <div class="form-group"><label class="form-label">Date of Birth</label><input type="date" class="form-control" id="p-dob"></div>
        <div class="form-group full"><label class="form-label">Residential Address</label><input type="text" class="form-control" id="p-address" placeholder="Full address"></div>
        <div class="form-group"><label class="form-label">Email Address</label><input type="email" class="form-control" id="p-email" placeholder="patient@email.com"></div>
        <div class="form-group"><label class="form-label">Reason for Admission</label><input type="text" class="form-control" id="p-reason" placeholder="Chief complaint"></div>
        <div class="form-group full"><label class="form-label">Medical History</label><input type="text" class="form-control" id="p-history" placeholder="Past & present illnesses"></div>
        <div class="form-group full"><label class="form-label">Allergies</label><input type="text" class="form-control" id="p-allergies" placeholder="e.g. Penicillin, Peanuts, Latex, etc."></div>
        <div class="form-group"><label class="form-label">Current Medication</label><input type="text" class="form-control" id="p-meds" placeholder="Drug name, dosage"></div>
        <div class="form-group"><label class="form-label">Medication Times</label>
          <select class="form-control" id="p-times" multiple style="height:90px;">
            <option>8:00 AM</option><option>12:00 PM</option><option>4:00 PM</option><option>8:00 PM</option><option>12:00 AM</option>
          </select>
        </div>
        <div class="form-group"><label class="form-label">Next of Kin Name</label><input type="text" class="form-control" id="p-kin-name" placeholder="Full name"></div>
        <div class="form-group"><label class="form-label">Kin Phone / Relationship</label><input type="text" class="form-control" id="p-kin-info" placeholder="08012345678 · Spouse"></div>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeModal('patient-modal')">Cancel</button>
      <button class="btn btn-primary" onclick="savePatient()">Save Patient</button>
    </div>
  </div>
</div>

<div class="modal-overlay" id="nurse-modal">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title">Add Nurse Profile</div>
      <button class="modal-close" onclick="closeModal('nurse-modal')">✕</button>
    </div>
    <div class="modal-body">
      <div class="form-grid">
        <div class="form-group"><label class="form-label">Full Name</label><input type="text" class="form-control" id="n-name" placeholder="Nurse full name"></div>
        <div class="form-group"><label class="form-label">Staff ID</label><input type="text" class="form-control" id="n-id" placeholder="NS-00001"></div>
        <div class="form-group"><label class="form-label">Email Address</label><input type="email" class="form-control" id="n-email" placeholder="nurse@hospital.com"></div>
        <div class="form-group"><label class="form-label">Phone Number</label><input type="text" class="form-control" id="n-phone" placeholder="080xxxxxxxx"></div>
        <div class="form-group">
          <label class="form-label">Department / Unit</label>
          <select class="form-control" id="n-dept">
            <option value="Accident & Emergency">Accident & Emergency</option>
            <option value="Intensive Care Unit (ICU)">Intensive Care Unit (ICU)</option>
            <option value="Pediatrics">Pediatrics</option>
            <option value="Maternity Ward">Maternity Ward</option>
            <option value="General Ward">General Ward</option>
            <option value="Surgery">Surgery</option>
            <option value="Cardiology">Cardiology</option>
          </select>
        </div>
        <div class="form-group"><label class="form-label">Qualification</label><input type="text" class="form-control" id="n-qual" placeholder="RN, BSN…"></div>
        <div class="form-group"><label class="form-label">Years of Experience</label><input type="number" class="form-control" id="n-exp" placeholder="5"></div>
        <div class="form-group">
          <label class="form-label">Employment Status</label>
          <select class="form-control" id="n-status">
            <option value="On Duty">On Duty (Active)</option>
            <option value="Off Duty">Off Duty</option>
            <option value="On Leave">On Leave</option>
            <option value="Under Query">Under Query</option>
          </select>
        </div>
        <div class="form-group"><label class="form-label">Username</label><input type="text" class="form-control" id="n-user" placeholder="nurse.username"></div>
        <div class="form-group"><label class="form-label">Password</label><input type="password" class="form-control" id="n-pass" placeholder="Set initial password"></div>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeModal('nurse-modal')">Cancel</button>
      <button class="btn btn-primary" onclick="saveNurse()">Create Nurse Profile</button>
    </div>
  </div>
</div>

<div class="modal-overlay" id="doctor-modal">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title">Add Doctor Profile</div>
      <button class="modal-close" onclick="closeModal('doctor-modal')">✕</button>
    </div>
    <div class="modal-body">
      <div class="form-grid">
        <div class="form-group"><label class="form-label">Full Name</label><input type="text" class="form-control" id="d-name" placeholder="Doctor full name"></div>
        <div class="form-group"><label class="form-label">Staff ID</label><input type="text" class="form-control" id="d-id" placeholder="DR-00001"></div>
        <div class="form-group"><label class="form-label">Email Address</label><input type="email" class="form-control" id="d-email" placeholder="doctor@hospital.com"></div>
        <div class="form-group"><label class="form-label">Phone Number</label><input type="text" class="form-control" id="d-phone" placeholder="080xxxxxxxx"></div>
        <div class="form-group"><label class="form-label">Medical Specialty</label><input type="text" class="form-control" id="d-spec" placeholder="Cardiology, Neurology…"></div>
        <div class="form-group"><label class="form-label">License Number</label><input type="text" class="form-control" id="d-lic" placeholder="MDCN-000000"></div>
        <div class="form-group"><label class="form-label">Years of Experience</label><input type="number" class="form-control" id="d-exp" placeholder="10"></div>
        <div class="form-group">
          <label class="form-label">Employment Status</label>
          <select class="form-control" id="d-status">
            <option value="Active">Active (On Duty)</option>
            <option value="Off Duty">Off Duty</option>
            <option value="On Leave">On Leave</option>
            <option value="Transferred">Transferred</option>
          </select>
        </div>
        <div class="form-group"><label class="form-label">Username</label><input type="text" class="form-control" id="d-user" placeholder="dr.username"></div>
        <div class="form-group"><label class="form-label">Password</label><input type="password" class="form-control" id="d-pass" placeholder="Set initial password"></div>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeModal('doctor-modal')">Cancel</button>
      <button class="btn btn-primary" onclick="saveDoctor()">Create Doctor Profile</button>
    </div>
  </div>
</div>

  <!-- MODAL: MANUAL MAR ENTRY -->
  <div class="modal-overlay" id="mar-modal">
    <div class="modal">
      <div class="modal-header">
        <div class="modal-title">Manual MAR Entry</div>
        <button class="modal-close" onclick="closeModal('mar-modal')">&times;</button>
      </div>
      <div class="modal-body">
        <div class="form-grid">
          <div class="form-group">
            <label>Patient</label>
            <div style="display:flex;gap:6px">
              <select id="mar-p-name" class="form-control" style="flex:1"></select>
              <button class="btn btn-outline btn-sm" onclick="triggerNewPatientFromMAR()" style="padding:0 12px">+ New</button>
            </div>
          </div>
          <div class="form-group"></div>
          <div class="form-group">
            <label>Medication / Drug</label>
            <input type="text" id="mar-drug" class="form-control" placeholder="e.g., Paracetamol">
          </div>
          <div class="form-group">
            <label>Dosage</label>
            <input type="text" id="mar-dosage" class="form-control" placeholder="e.g., 500mg">
          </div>
          <div class="form-group">
            <label>Scheduled Date</label>
            <input type="date" id="mar-date" class="form-control">
          </div>
          <div class="form-group">
            <label>Scheduled Time</label>
            <input type="time" id="mar-time" class="form-control" value="08:00">
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-outline" onclick="closeModal('mar-modal')">Cancel</button>
        <button class="btn btn-primary" onclick="saveMARRecord()">Schedule Medication</button>
      </div>
    </div>
  </div>

  <div class="panel-overlay" id="panel-overlay" onclick="closeAllSidePanels()"></div>

  <aside class="notif-panel" id="notif-panel">
    <div class="notif-header">
      <div class="section-title" style="font-size:18px">Notifications</div>
      <button class="modal-close" onclick="toggleNotifications()">✕</button>
    </div>
    <div class="notif-list" id="notif-list"></div>
  </aside>

  <!-- MODAL: SETTINGS -->
  <div class="modal-overlay" id="settings-modal">
    <div class="modal" style="width:450px">
      <div class="modal-header">
        <div class="modal-title">Account Settings</div>
        <button class="modal-close" onclick="closeModal('settings-modal')">✕</button>
      </div>
      <div class="modal-body">
        <div class="form-group"><label class="form-label">Full Name</label><input type="text" class="form-control" id="s-name"></div>
        <div class="form-group"><label class="form-label">Email Address</label><input type="email" class="form-control" id="s-email"></div>
        <div class="form-group"><label class="form-label">Phone Number</label><input type="text" class="form-control" id="s-phone"></div>
        <div class="form-group" style="margin-top:24px"><label class="form-label">New Password (leave blank to keep current)</label><input type="password" class="form-control" id="s-pass"></div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-outline" onclick="closeModal('settings-modal')">Cancel</button>
        <button class="btn btn-primary" onclick="saveSettings()">Update Profile</button>
      </div>
    </div>
  </div>

  <div class="modal-overlay" id="profile-view-modal">
    <div class="modal" style="width:480px">
      <div class="modal-header">
        <div class="modal-title" id="profile-view-title">Profile Details</div>
        <button class="modal-close" onclick="closeModal('profile-view-modal')">✕</button>
      </div>
      <div class="modal-body" id="profile-view-body">
        <!-- Dynamically populated -->
      </div>
      <div class="modal-footer">
        <button class="btn btn-primary" onclick="closeModal('profile-view-modal')">Close</button>
      </div>
    </div>
  </div>

  <div id="toast-container" class="toast-container"></div>

</body>
</html>
