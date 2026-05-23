/* ══════════════════════════════════════
   Mediflow — MAIN JAVASCRIPT
   js/app.js
══════════════════════════════════════ */

// ── HELPERS ──
const COLORS = ['#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#06b6d4', '#475569'];
const getColor  = (str) => COLORS[str.charCodeAt(0) % COLORS.length];
const initials  = (name) => name.split(' ').map(w => w[0]).join('').toUpperCase().slice(0,2);
const calcAge   = (dob)  => dob ? new Date().getFullYear() - new Date(dob).getFullYear() : 'N/A';
const statusBadge = (s) => ({Admitted:'info', Critical:'danger', Recovering:'warning', Stable:'success'}[s] || 'muted');
const marStatusBadge = (s) => ({
  'Scheduled'   : 'muted',
  'Administered': 'success',
  'Gap'         : 'danger',
  'Not Administered': 'warning',
  'Self Administered': 'info'
}[s] || 'muted');

const nurseStatusBadge = (s) => ({
  'On Duty'    : 'success',
  'Off Duty'   : 'muted',
  'On Leave'   : 'warning',
  'Under Query': 'danger'
}[s] || 'muted');

const doctorStatusBadge = (s) => ({
  'Active'     : 'success',
  'Off Duty'   : 'muted',
  'On Leave'   : 'warning',
  'Transferred': 'danger'
}[s] || 'muted');

// ── DATA STORE ──
let state = {
  role: null,
  user: null,
  patients: [],
  nurses: [],
  doctors: [],
  marRecords: [],
  auditLog: [],
  marContext: false
};

// ── API CALLER ──
async function api(url, action, body = {}) {
  const sid = sessionStorage.getItem('mediflow_sid');
  try {
    const response = await fetch(url + (url.includes('?') ? '&' : '?') + 'action=' + action, {
      method: body ? 'POST' : 'GET',
      headers: { 
        'Content-Type': 'application/json',
        'X-Session-ID': sid || ''
      },
      body: body ? JSON.stringify(body) : null
    });
    const data = await response.json();
    if (!response.ok || data.success === false) throw new Error(data.message || 'API Error');
    return data;
  } catch (err) {
    console.error('API Error:', err);
    // Only alert on non-login/check actions to keep it smooth
    if (action !== 'check') showToast(err.message, 'error');
    throw err;
  }
}

function showToast(msg, type = 'info') {
  const container = document.getElementById('toast-container');
  if (!container) return;
  const toast = document.createElement('div');
  toast.className = `toast ${type}`;
  toast.innerHTML = `<span>${msg}</span>`;
  container.appendChild(toast);
  setTimeout(() => {
    toast.style.animation = 'toastOut 0.3s ease forwards';
    setTimeout(() => toast.remove(), 300);
  }, 4000);
}

// ══════════════════════════════════════
// AUTH
// ══════════════════════════════════════
async function doLogin() {
  const user  = document.getElementById('login-user').value.trim();
  const pass  = document.getElementById('login-pass').value;
  const alertMsg = document.getElementById('login-alert');

  try {
    const res = await api('php/auth.php', 'login', { username: user, password: pass });
    
    // Store session ID in sessionStorage (per-tab)
    if (res.sid) sessionStorage.setItem('mediflow_sid', res.sid);
    
    state.role = res.role;
    state.user = res;
    await addAudit('login', `<strong>${res.name}</strong> logged into the system`);
    showApp();
  } catch (err) {
    alertMsg.style.display = 'block';
  }
}

async function doLogout() {
  await api('php/auth.php', 'logout');
  sessionStorage.removeItem('mediflow_sid');
  document.getElementById('login-page').classList.add('active');
  document.getElementById('app-page').classList.remove('active');
  state.role = null;
  state.user = null;
}

async function checkSession() {
  const sid = sessionStorage.getItem('mediflow_sid');
  if (!sid) return; // No session in this tab

  try {
    const res = await api('php/auth.php', 'check');
    if (res.loggedIn) {
      state.role = res.role;
      state.user = res;
      showApp();
    }
  } catch (err) {
    // Not logged in or expired
    sessionStorage.removeItem('mediflow_sid');
  }
}

// ══════════════════════════════════════
// APP INIT
// ══════════════════════════════════════
async function showApp() {
  document.getElementById('login-page').classList.remove('active');
  document.getElementById('app-page').classList.add('active');
  
  await refreshData();
  
  buildSidebar();
  renderDashboard();
  renderPatients();
  renderNurses();
  renderDoctors();
  renderMAR();
  renderAudit();
  renderMedication();
  updateTimeDisplay();
  setInterval(updateTimeDisplay, 60000);
}

async function refreshData() {
  const [p, n, d, m, a] = await Promise.all([
    api('php/patients.php', 'list'),
    api('php/staff.php', 'list_nurses'),
    api('php/staff.php', 'list_doctors'),
    api('php/mar.php', 'list_mar'),
    state.role === 'admin' ? api('php/mar.php', 'list_audit') : { data: [] }
  ]);
  
  state.patients   = p.data;
  state.nurses     = n.data;
  state.doctors    = d.data;
  state.marRecords = m.data;
  const oldAuditCount = state.auditLog.length;
  state.auditLog   = a.data || [];
  
  if (state.auditLog.length > oldAuditCount && oldAuditCount > 0) {
    document.getElementById('notif-dot').style.display = 'block';
  }
}

// ══════════════════════════════════════
// SIDEBAR
// ══════════════════════════════════════
function buildSidebar() {
  const u = state.user;
  if (!u) return;
  document.getElementById('user-avatar-sidebar').textContent = u.initials || initials(u.name);
  document.getElementById('user-avatar-sidebar').style.background = `linear-gradient(135deg, ${getColor(u.name)}, #3b82f6)`;
  document.getElementById('user-avatar-sidebar').style.color = '#fff';
  document.getElementById('user-name-sidebar').textContent  = u.name;
  document.getElementById('user-role-sidebar').textContent  =
    state.role === 'admin' ? 'Super Administrator' : state.role === 'doctor' ? 'Doctor' : 'Nurse';

  const navMap = {
    admin: [
      { section:'Overview',    items:[ {id:'dashboard',  label:'Dashboard',            icon:homeIcon()},   {id:'audit', label:'Audit Logs', icon:auditIcon()} ] },
      { section:'Patient Care',items:[ {id:'patients',   label:'Patients',             icon:patientIcon(), badge:state.patients.length}, {id:'medication', label:'Medication Schedule', icon:pillIcon()}, {id:'mar', label:'MAR Records', icon:marIcon()} ] },
      { section:'Staff',       items:[ {id:'doctors',    label:'Doctors',              icon:doctorIcon(),  badge:state.doctors.length},  {id:'nurses',  label:'Nurses',  icon:nurseIcon(), badge:state.nurses.length} ] },
    ],
    doctor: [
      { section:'Overview',    items:[ {id:'dashboard',  label:'Dashboard',            icon:homeIcon()} ] },
      { section:'Patient Care',items:[ {id:'patients',   label:'Patients',             icon:patientIcon(), badge:state.patients.length}, {id:'medication', label:'Medication Schedule', icon:pillIcon()}, {id:'mar', label:'MAR Records', icon:marIcon()} ] },
      { section:'Staff',       items:[ {id:'nurses',     label:'Nurses',               icon:nurseIcon(),   badge:state.nurses.length} ] },
    ],
    nurse: [
      { section:'Overview',    items:[ {id:'dashboard',  label:'Dashboard',            icon:homeIcon()} ] },
      { section:'My Work',     items:[ {id:'patients',   label:'My Patients',          icon:patientIcon(), badge:state.patients.length}, {id:'medication', label:'Medication Schedule', icon:pillIcon()}, {id:'mar', label:'MAR Records', icon:marIcon()} ] },
    ],
  };

  let html = '';
  navMap[state.role].forEach(section => {
    html += `<div class="nav-section-label">${section.section}</div>`;
    section.items.forEach(item => {
      const badge = item.badge ? `<span class="nav-badge">${item.badge}</span>` : '';
      html += `<div class="nav-item ${item.id==='dashboard'?'active':''}" data-panel="panel-${item.id}" onclick="showPanel('panel-${item.id}', this)">
        ${item.icon} ${item.label} ${badge}
      </div>`;
    });
  });
  document.getElementById('sidebar-nav').innerHTML = html;

  const addNurseBtn = document.getElementById('add-nurse-btn');
  if (addNurseBtn && state.role === 'nurse') addNurseBtn.style.display = 'none';
}

function showPanel(panelId, navEl) {
  document.querySelectorAll('.panel').forEach(p => p.classList.remove('active'));
  document.getElementById(panelId).classList.add('active');
  document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
  if (navEl) navEl.classList.add('active');
  const titles = {
    'panel-dashboard' :'Dashboard',
    'panel-patients'  :'Patient Records',
    'panel-medication':'Medication Schedule',
    'panel-nurses'    :'Nurse Management',
    'panel-doctors'   :'Doctor Management',
    'panel-mar'       :'MAR Records',
    'panel-audit'     :'Audit Logs',
  };
  document.getElementById('topbar-title').textContent = titles[panelId] || 'Dashboard';
}

// ══════════════════════════════════════
// DASHBOARD
// ══════════════════════════════════════
function renderDashboard() {
  const criticalCount = state.patients.filter(p => p.status === 'Critical').length;
  const onDuty        = state.nurses.filter(n => n.status === 'On Duty').length;
  const pending       = state.marRecords.filter(m => m.status === 'Pending').length;
  const administered  = state.marRecords.filter(m => m.status === 'Administered').length;

  const adminStats  = [
    { label:'Total Patients',    value:state.patients.length, icon:'<img src="assets/icons/patient.png" class="stat-img">', cls:'teal',   change:'↑ 2 this week',      dir:'up'   },
    { label:'Active Doctors',    value:state.doctors.length,  icon:'<img src="assets/icons/doctor.png" class="stat-img">', cls:'gold',   change:'All active',          dir:'up'   },
    { label:'Nurses On Duty',    value:onDuty,                icon:'<img src="assets/icons/nurse.png" class="stat-img">',  cls:'purple', change:`${state.nurses.length-onDuty} off duty`, dir:'up' },
    { label:'Critical Patients', value:criticalCount,         icon:'<img src="assets/icons/critical.png" class="stat-img">',  cls:'danger', change:'Requires attention',  dir:'down' },
  ];
  const doctorStats = [
    { label:'My Patients',       value:state.patients.length, icon:'<img src="assets/icons/patient.png" class="stat-img">', cls:'teal',   change:'↑ 1 today',          dir:'up'   },
    { label:'Nurses On Duty',    value:onDuty,                icon:'<img src="assets/icons/nurse.png" class="stat-img">',  cls:'gold',   change:'Available',           dir:'up'   },
    { label:'MAR Pending',       value:pending,               icon:'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>',  cls:'danger', change:'Need attention',       dir:'down' },
    { label:'Meds Administered', value:administered,          icon:'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>',          cls:'purple', change:'Today',               dir:'up'   },
  ];
  const nurseStats  = [
    { label:'My Patients',       value:state.patients.length, icon:'<img src="assets/icons/patient.png" class="stat-img">', cls:'teal',   change:'Current shift',       dir:'up'   },
    { label:'Meds Due',          value:pending,               icon:'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>',  cls:'danger', change:'This shift',           dir:'down' },
    { label:'Meds Done',         value:administered,          icon:'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>',          cls:'gold',   change:'Today',               dir:'up'   },
    { label:'Next Round',        value:'4 PM',                icon:'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>', cls:'purple', change:'In 2 hours',           dir:'up'   },
  ];

  const stats = state.role === 'admin' ? adminStats : state.role === 'doctor' ? doctorStats : nurseStats;
  document.getElementById('stats-grid').innerHTML = stats.map(s => `
    <div class="stat-card ${s.cls}">
      <div class="stat-icon">${s.icon}</div>
      <div class="stat-value">${s.value}</div>
      <div class="stat-label">${s.label}</div>
      <div class="stat-change ${s.dir}">${s.change}</div>
    </div>
  `).join('');

  document.getElementById('recent-patients-tbody').innerHTML = state.patients.slice(0,4).map(p => `
    <tr>
      <td><div class="avatar-cell">
        <div class="mini-avatar" style="background:${getColor(p.name)}">${initials(p.name)}</div>
        <div>
          <div style="font-weight:500">
            ${p.name}
            ${p.allergies && p.allergies.toLowerCase() !== 'none' ? '<span style="color:var(--danger);font-size:10px;margin-left:4px" title="Has Allergies">⚠️</span>' : ''}
          </div>
          <div style="font-size:11px;color:var(--muted)">${p.email}</div>
        </div>
      </div></td>
      <td>${p.reason}</td>
      <td><span class="badge badge-${statusBadge(p.status)}">${p.status}</span></td>
    </tr>
  `).join('');

  const rc = document.getElementById('dashboard-right-col');
  if (state.role === 'nurse') {
    const pendingList = state.marRecords.filter(m => m.status === 'Pending');
    rc.innerHTML = `
      <div class="section-header"><div class="section-title">Pending Medications</div></div>
      <div class="info-card">
        ${pendingList.length ? pendingList.map(m => `
          <div class="shift-patient" style="margin-bottom:10px">
            <div>
              <div class="shift-patient-name">${m.patient}</div>
              <div class="shift-patient-drug">${m.drug} · ${m.time}</div>
            </div>
            <span class="badge badge-warning">Pending</span>
          </div>
        `).join('') : '<div style="color:var(--muted);font-size:13px;padding:8px 0">No pending medications.</div>'}
      </div>`;
  } else {
    rc.innerHTML = `
      <div class="section-header"><div class="section-title">Nurse Status</div></div>
      <div class="info-card">
        <div class="nurse-status-list">
          ${state.nurses.map(n => `
            <div class="nurse-status-item">
              <span class="badge badge-${nurseStatusBadge(n.status)}" style="width:8px;height:8px;padding:0;border-radius:50%;"></span>
              <div class="mini-avatar" style="width:28px;height:28px;font-size:10px;background:${getColor(n.name)}">${initials(n.name)}</div>
              <div class="nurse-status-name">${n.name}</div>
              <div class="nurse-status-shift" style="font-size:10px;font-weight:600;">${n.status.toUpperCase()}</div>
            </div>
          `).join('')}
        </div>
      </div>`;
  }

  document.getElementById('dashboard-audit').innerHTML = state.auditLog.slice(0,5).map(auditHTML).join('');
}

// ══════════════════════════════════════
// PATIENTS
// ══════════════════════════════════════
function renderPatients() {
  const canDelete = state.role === 'admin' || state.role === 'doctor';
  document.getElementById('patients-tbody').innerHTML = state.patients.map(p => `
    <tr>
      <td><div class="avatar-cell">
        <div class="mini-avatar" style="background:${getColor(p.name)}">${initials(p.name)}</div>
        <div>
          <div style="font-weight:500">
            ${p.name}
            ${p.allergies && p.allergies.toLowerCase() !== 'none' ? '<span style="color:var(--danger);font-size:10px;margin-left:4px" title="Has Allergies">⚠️</span>' : ''}
          </div>
          <div style="font-size:11px;color:var(--muted)">${p.email}</div>
        </div>
      </div></td>
      <td>${calcAge(p.dob)}</td>
      <td style="max-width:160px">${p.reason}</td>
      <td style="max-width:160px;font-size:12px">${p.meds}</td>
      <td style="font-size:12px;color:var(--muted)">${p.created_by || p.createdBy}</td>
      <td><span class="badge badge-${statusBadge(p.status)}">${p.status}</span></td>
      <td>
        <div style="display:flex;gap:6px">
          <button class="btn btn-outline btn-sm" onclick="viewPatient(${p.id})">View</button>
          <button class="btn btn-primary btn-sm" onclick="editPatient(${p.id})">Edit</button>
          ${canDelete ? `<button class="btn btn-danger btn-sm" onclick="deletePatient(${p.id})">Delete</button>` : ''}
        </div>
      </td>
    </tr>
  `).join('');
}

function openPatientModal(editId = null) {
  const modal = document.getElementById('patient-modal');
  modal.dataset.editId = editId || '';
  document.querySelector('#patient-modal .modal-title').textContent = editId ? 'Edit Patient Record' : 'Add New Patient';
  
  if (!editId) {
    document.getElementById('p-name').value = '';
    document.getElementById('p-dob').value = '';
    document.getElementById('p-address').value = '';
    document.getElementById('p-email').value = '';
    document.getElementById('p-reason').value = '';
    document.getElementById('p-history').value = '';
    document.getElementById('p-allergies').value = '';
    document.getElementById('p-meds').value = '';
    document.getElementById('p-kin-name').value = '';
    document.getElementById('p-kin-info').value = '';
    [...document.getElementById('p-times').options].forEach(o => o.selected = false);
  }
  modal.classList.add('open');
}

function editPatient(id) {
  const p = state.patients.find(p => p.id == id);
  if (!p) return;
  
  openPatientModal(id);
  document.getElementById('p-name').value = p.name;
  document.getElementById('p-dob').value = p.dob;
  document.getElementById('p-address').value = p.address;
  document.getElementById('p-email').value = p.email;
  document.getElementById('p-reason').value = p.reason;
  document.getElementById('p-history').value = p.history;
  document.getElementById('p-allergies').value = p.allergies || '';
  document.getElementById('p-meds').value = p.meds;
  document.getElementById('p-kin-name').value = p.kinName || p.kin_name;
  document.getElementById('p-kin-info').value = p.kinInfo || p.kin_info;
  
  const times = p.times || [];
  [...document.getElementById('p-times').options].forEach(o => {
    o.selected = times.includes(o.value);
  });
}

async function savePatient() {
  const modal = document.getElementById('patient-modal');
  const editId = modal.dataset.editId;
  const name = document.getElementById('p-name').value.trim();
  if (!name) return showToast('Patient name is required', 'error');
  const times = [...document.getElementById('p-times').selectedOptions].map(o => o.value);
  
  const body = {
    id:      editId || undefined,
    name,
    dob:       document.getElementById('p-dob').value,
    address:   document.getElementById('p-address').value,
    email:     document.getElementById('p-email').value,
    reason:    document.getElementById('p-reason').value,
    history:   document.getElementById('p-history').value,
    allergies: document.getElementById('p-allergies').value,
    meds:      document.getElementById('p-meds').value,
    times,
    kinName:   document.getElementById('p-kin-name').value,
    kinInfo:   document.getElementById('p-kin-info').value
  };

  try {
    const action = editId ? 'update' : 'create';
    await api('php/patients.php', action, body);
    
    const logAction = editId ? 'updated' : 'created';
    await addAudit(editId ? 'update' : 'create', `<strong>${state.user.name}</strong> ${logAction} patient profile for <strong>${name}</strong>`);
    
    closeModal('patient-modal');
    await refreshData();
    renderPatients(); renderDashboard(); renderMedication();

    if (state.marContext && !editId) {
      state.marContext = false;
      openMARModal(name);
    }
    showToast(`Patient successfully ${logAction}!`, 'success');
  } catch (err) {}
}

async function deletePatient(id) {
  const p = state.patients.find(p => p.id == id);
  if (!confirm('Delete this patient record?')) return;
  try {
    await api('php/patients.php', 'delete', { id });
    await addAudit('delete', `<strong>${state.user.name}</strong> deleted patient record for <strong>${p.name}</strong>`);
    await refreshData();
    renderPatients(); renderDashboard(); renderMedication();
  } catch (err) {}
}

function showProfileModal(title, html) {
  document.getElementById('profile-view-title').textContent = title;
  document.getElementById('profile-view-body').innerHTML = html;
  document.getElementById('profile-view-modal').classList.add('open');
}

function viewPatient(id) {
  const p = state.patients.find(p => p.id == id);
  if (!p) return;
  const allergies = (p.allergies || '').trim();
  const allergyClass = allergies && allergies.toLowerCase() !== 'none' ? 'allergy-alert' : '';
  
  const html = `
    <div class="profile-view-grid">
      <div class="profile-view-item"><strong>Full Name</strong><div>${p.name}</div></div>
      <div class="profile-view-item"><strong>Date of Birth</strong><div>${p.dob} (Age: ${calcAge(p.dob)})</div></div>
      <div class="profile-view-item"><strong>Address</strong><div>${p.address}</div></div>
      <div class="profile-view-item"><strong>Email</strong><div>${p.email}</div></div>
      <div class="profile-view-item full"><strong>Admission Reason</strong><div>${p.reason}</div></div>
      <div class="profile-view-item full ${allergyClass}"><strong>⚠️ Known Allergies</strong><div>${allergies || 'None Reported'}</div></div>
      <div class="profile-view-item"><strong>Medical History</strong><div>${p.history}</div></div>
      <div class="profile-view-item"><strong>Current Medication</strong><div>${p.meds}</div></div>
      <div class="profile-view-item"><strong>Schedule</strong><div>${p.times.join(', ')}</div></div>
      <div class="profile-view-item"><strong>Next of Kin</strong><div>${p.kinName || p.kin_name} · ${p.kinInfo || p.kin_info}</div></div>
      <div class="profile-view-item"><strong>Status</strong><div class="badge badge-${statusBadge(p.status)}">${p.status}</div></div>
    </div>
  `;
  showProfileModal('Patient Profile', html);
}

function viewNurse(id) {
  const n = state.nurses.find(n => n.id == id);
  if (!n) return;
  const html = `
    <div class="profile-view-grid">
      <div class="profile-view-item"><strong>Full Name</strong><div>${n.name}</div></div>
      <div class="profile-view-item"><strong>Staff ID</strong><div>${n.staffId}</div></div>
      <div class="profile-view-item"><strong>Department</strong><div>${n.dept}</div></div>
      <div class="profile-view-item"><strong>Email</strong><div>${n.email}</div></div>
      <div class="profile-view-item"><strong>Phone</strong><div>${n.phone}</div></div>
      <div class="profile-view-item"><strong>Qualification</strong><div>${n.qual}</div></div>
      <div class="profile-view-item"><strong>Experience</strong><div>${n.exp} Years</div></div>
      <div class="profile-view-item"><strong>Status</strong><div class="badge badge-${nurseStatusBadge(n.status)}">${n.status}</div></div>
    </div>
  `;
  showProfileModal('Nurse Profile', html);
}

function viewDoctor(id) {
  const d = state.doctors.find(d => d.id == id);
  if (!d) return;
  const html = `
    <div class="profile-view-grid">
      <div class="profile-view-item"><strong>Full Name</strong><div>${d.name}</div></div>
      <div class="profile-view-item"><strong>Staff ID</strong><div>${d.staffId}</div></div>
      <div class="profile-view-item"><strong>Specialty</strong><div>${d.spec}</div></div>
      <div class="profile-view-item"><strong>Email</strong><div>${d.email}</div></div>
      <div class="profile-view-item"><strong>Phone</strong><div>${d.phone}</div></div>
      <div class="profile-view-item"><strong>License No.</strong><div>${d.lic}</div></div>
      <div class="profile-view-item"><strong>Experience</strong><div>${d.exp} Years</div></div>
      <div class="profile-view-item"><strong>Status</strong><div class="badge badge-${doctorStatusBadge(d.status)}">${d.status}</div></div>
    </div>
  `;
  showProfileModal('Doctor Profile', html);
}

// ══════════════════════════════════════
// TOP BAR UTILITIES
// ══════════════════════════════════════

// ── SEARCH ──
function doGlobalSearch(q) {
  const overlay = document.getElementById('search-overlay');
  if (!q || q.length < 2) {
    overlay.classList.remove('open');
    return;
  }

  const query = q.toLowerCase();
  
  // Role-based visibility
  const canSeeStaff = (state.role === 'admin' || state.role === 'doctor');
  const canSeeDoctors = (state.role === 'admin');

  const patients = state.patients.filter(p => p.name.toLowerCase().includes(query)).slice(0, 5);
  
  let staff = [];
  if (canSeeStaff) {
    staff = [...state.nurses];
    if (canSeeDoctors) staff = [...state.doctors, ...staff];
    staff = staff.filter(s => s.name.toLowerCase().includes(query)).slice(0, 5);
  }

  if (patients.length === 0 && staff.length === 0) {
    overlay.innerHTML = '<div style="padding:16px;font-size:12px;color:var(--muted);text-align:center">No records found.</div>';
  } else {
    let html = '';
    if (patients.length > 0) {
      html += '<div class="search-group-label">Matching Patients</div>';
      html += patients.map(p => `
        <div class="search-item" onclick="goToSearchResult('patients', ${p.id})">
          <div class="mini-avatar" style="width:28px;height:28px;font-size:10px;background:${getColor(p.name)}">${initials(p.name)}</div>
          <div class="search-item-info">
            <div class="search-item-name">${p.name}</div>
            <div class="search-item-meta">${p.status} · ${p.reason}</div>
          </div>
          <div class="btn btn-xs btn-outline">View Profile</div>
        </div>
      `).join('');
    }
    if (staff.length > 0) {
      html += '<div class="search-group-label">Hospital Staff</div>';
      html += staff.map(s => `
        <div class="search-item" onclick="goToSearchResult('${s.role}s', ${s.id})">
          <div class="mini-avatar" style="width:28px;height:28px;font-size:10px;background:${getColor(s.name)}">${initials(s.name)}</div>
          <div class="search-item-info">
            <div class="search-item-name">${s.name}</div>
            <div class="search-item-meta">${s.role.toUpperCase()} · ${s.status}</div>
          </div>
          <div class="btn btn-xs btn-outline">View Profile</div>
        </div>
      `).join('');
    }
    overlay.innerHTML = html;
  }
  overlay.classList.add('open');
}

function goToSearchResult(type, id) {
  // Only switch panel if it exists for the user
  const panelId = 'panel-' + type;
  const panel = document.getElementById(panelId);
  
  if (panel && state.role !== 'nurse' || type === 'patients') {
    showPanel(panelId);
  }
  
  document.getElementById('search-overlay').classList.remove('open');
  document.getElementById('top-search').value = '';
  
  // Professional delay before opening profile
  setTimeout(() => {
    if (type === 'patients') viewPatient(id);
    else if (type === 'nurses') viewNurse(id);
    else if (type === 'doctors') viewDoctor(id);
  }, 150);
}

// ── NOTIFICATIONS ──
function toggleNotifications() {
  const panel = document.getElementById('notif-panel');
  const overlay = document.getElementById('panel-overlay');
  const isOpen = panel.classList.contains('open');

  if (!isOpen) {
    renderNotifications();
    document.getElementById('notif-dot').style.display = 'none';
    panel.classList.add('open');
    overlay.classList.add('open');
  } else {
    panel.classList.remove('open');
    overlay.classList.remove('open');
  }
}

function renderNotifications() {
  const list = document.getElementById('notif-list');
  list.innerHTML = state.auditLog.map(a => `
    <div class="notif-item">
      <div class="notif-title">${a.type.toUpperCase()}</div>
      <div class="notif-text">${a.text}</div>
      <span class="notif-time">${a.timestamp || a.time}</span>
    </div>
  `).join('');
}

function closeAllSidePanels() {
  document.getElementById('notif-panel').classList.remove('open');
  document.getElementById('panel-overlay').classList.remove('open');
  document.getElementById('search-overlay').classList.remove('open');
}

// ── SETTINGS ──
async function openSettings() {
  try {
    const res = await api('php/staff.php', 'get_profile');
    document.getElementById('s-name').value = res.data.name;
    document.getElementById('s-email').value = res.data.email;
    document.getElementById('s-phone').value = res.data.phone || '';
    document.getElementById('s-pass').value = '';
    document.getElementById('settings-modal').classList.add('open');
  } catch (err) {}
}

async function saveSettings() {
  const name = document.getElementById('s-name').value.trim();
  const email = document.getElementById('s-email').value.trim();
  const phone = document.getElementById('s-phone').value.trim();
  const pass = document.getElementById('s-pass').value;

  if (!name || !email) return showToast('Name and email are required', 'error');

  try {
    await api('php/staff.php', 'update_profile', { name, email, phone, password: pass });
    showToast('Profile updated successfully!', 'success');
    closeModal('settings-modal');
    await refreshData();
    buildSidebar(); // Update name in sidebar
  } catch (err) {}
}

// ══════════════════════════════════════
// NURSES
// ══════════════════════════════════════
function renderNurses() {
  document.getElementById('nurses-tbody').innerHTML = state.nurses.map(n => `
    <tr>
      <td><div class="avatar-cell">
        <div class="mini-avatar" style="background:${getColor(n.name)}">${initials(n.name)}</div>
        <div><div style="font-weight:500">${n.name}</div><div style="font-size:11px;color:var(--muted)">${n.email}</div></div>
      </div></td>
      <td style="font-family:monospace;font-size:12px">${n.staffId}</td>
      <td>${n.dept}</td>
      <td>${n.qual}</td>
      <td>${n.exp} yrs</td>
      <td><span class="badge badge-${nurseStatusBadge(n.status)}">${n.status}</span></td>
      <td>
        <div style="display:flex;gap:6px">
          <button class="btn btn-outline btn-sm" onclick="viewNurse(${n.id})">View</button>
          <button class="btn btn-outline btn-sm" onclick="toggleNurseStatus(${n.id})">Toggle Status</button>
          ${state.role==='admin' ? `<button class="btn btn-danger btn-sm" onclick="deleteNurse(${n.id})">Remove</button>` : ''}
        </div>
      </td>
    </tr>
  `).join('');
}

function openNurseModal() {
  document.getElementById('nurse-modal').classList.add('open');
}

async function saveNurse() {
  const name = document.getElementById('n-name').value.trim();
  if (!name) return showToast('Nurse name is required', 'error');
  
  const body = {
    name,
    staffId:  document.getElementById('n-id').value,
    email:    document.getElementById('n-email').value,
    phone:    document.getElementById('n-phone').value,
    dept:     document.getElementById('n-dept').value,
    qual:     document.getElementById('n-qual').value,
    exp:      document.getElementById('n-exp').value,
    status:   document.getElementById('n-status').value,
    username: document.getElementById('n-user').value,
    password: document.getElementById('n-pass').value
  };

  try {
    await api('php/staff.php', 'create_nurse', body);
    await addAudit('create', `<strong>${state.user.name}</strong> created nurse profile for <strong>${name}</strong>`);
    closeModal('nurse-modal');
    await refreshData();
    renderNurses(); renderDashboard();
  } catch (err) {}
}

async function toggleNurseStatus(id) {
  const n = state.nurses.find(n => n.id == id);
  try {
    await api('php/staff.php', 'toggle_nurse', { id });
    await addAudit('update', `<strong>${state.user.name}</strong> updated status of <strong>${n.name}</strong>`);
    await refreshData();
    renderNurses(); renderDashboard();
  } catch (err) {}
}

async function deleteNurse(id) {
  const n = state.nurses.find(n => n.id == id);
  if (!confirm(`Remove ${n.name}?`)) return;
  try {
    await api('php/staff.php', 'delete_nurse', { id });
    await addAudit('delete', `<strong>${state.user.name}</strong> removed nurse <strong>${n.name}</strong>`);
    await refreshData();
    renderNurses(); renderDashboard();
  } catch (err) {}
}

// ══════════════════════════════════════
// DOCTORS
// ══════════════════════════════════════
function renderDoctors() {
  document.getElementById('doctors-tbody').innerHTML = state.doctors.map(d => `
    <tr>
      <td><div class="avatar-cell">
        <div class="mini-avatar" style="background:${getColor(d.name)}">${initials(d.name)}</div>
        <div><div style="font-weight:500">${d.name}</div><div style="font-size:11px;color:var(--muted)">${d.email}</div></div>
      </div></td>
      <td style="font-family:monospace;font-size:12px">${d.staffId}</td>
      <td>${d.spec}</td>
      <td style="font-family:monospace;font-size:12px">${d.lic}</td>
      <td>${d.exp} yrs</td>
      <td><span class="badge badge-${doctorStatusBadge(d.status)}">${d.status}</span></td>
      <td>
        <div style="display:flex;gap:6px">
          ${state.role==='admin' ? `<button class="btn btn-outline btn-sm" onclick="viewDoctor(${d.id})">View</button>` : ''}
          ${state.role==='admin' ? `<button class="btn btn-danger btn-sm" onclick="deleteDoctor(${d.id})">Remove</button>` : ''}
          ${state.role!=='admin' ? '<span style="color:var(--muted);font-size:12px">View only</span>' : ''}
        </div>
      </td>
    </tr>
  `).join('');
}

function openDoctorModal() {
  if (state.role !== 'admin') return showToast('Only Super Administrators can create doctor profiles.', 'error');
  document.getElementById('doctor-modal').classList.add('open');
}

async function saveDoctor() {
  const name = document.getElementById('d-name').value.trim();
  if (!name) return showToast('Doctor name is required', 'error');
  
  const body = {
    name,
    staffId:  document.getElementById('d-id').value,
    email:    document.getElementById('d-email').value,
    phone:    document.getElementById('d-phone').value,
    spec:     document.getElementById('d-spec').value,
    lic:      document.getElementById('d-lic').value,
    exp:      document.getElementById('d-exp').value,
    status:   document.getElementById('d-status').value,
    username: document.getElementById('d-user').value,
    password: document.getElementById('d-pass').value
  };

  try {
    await api('php/staff.php', 'create_doctor', body);
    await addAudit('create', `<strong>${state.user.name}</strong> created doctor profile for <strong>${name}</strong>`);
    closeModal('doctor-modal');
    await refreshData();
    renderDoctors(); renderDashboard();
  } catch (err) {}
}

async function deleteDoctor(id) {
  const d = state.doctors.find(d => d.id == id);
  if (!confirm(`Remove ${d.name}?`)) return;
  try {
    await api('php/staff.php', 'delete_doctor', { id });
    await addAudit('delete', `<strong>${state.user.name}</strong> removed doctor <strong>${d.name}</strong>`);
    await refreshData();
    renderDoctors(); renderDashboard();
  } catch (err) {}
}

// ══════════════════════════════════════
// MAR
// ══════════════════════════════════════
function renderMAR() {
  const container = document.getElementById('mar-tbody');
  if (!container) return;

  container.innerHTML = state.marRecords.map(m => {
    const isActionable = m.status === 'Scheduled' || m.status === 'Gap';
    const reasonText = m.reason ? `<div style="font-size:10px;color:var(--muted);font-style:italic">Reason: ${m.reason}</div>` : '';
    
    return `
      <tr>
        <td style="font-weight:500">
          ${m.patient}
          ${m.status === 'Gap' ? '<span style="color:var(--danger);font-size:10px;margin-left:5px">⚠️ Overdue</span>' : ''}
        </td>
        <td>${m.drug}</td>
        <td>${m.dosage}</td>
        <td>
          <div style="font-weight:500">${m.time}</div>
          <div style="font-size:10px;color:var(--muted)">${new Date(m.scheduledFor).toLocaleDateString()}</div>
        </td>
        <td style="color:var(--muted);font-size:12px">${m.prescribedBy}</td>
        <td style="color:var(--muted);font-size:12px">
          ${m.administeredBy || '-'}
          ${reasonText}
        </td>
        <td><span class="badge badge-${marStatusBadge(m.status)}">${m.status}</span></td>
        <td>
          ${isActionable ? `
            <div style="display:flex;gap:4px">
              <button class="btn btn-success btn-xs" onclick="updateMARStatus(${m.id}, 'Administered')" title="Administer">✓</button>
              <button class="btn btn-warning btn-xs" onclick="promptRefusal(${m.id})" title="Refused/Not Administered">✕</button>
              <button class="btn btn-info btn-xs" onclick="updateMARStatus(${m.id}, 'Self Administered')" title="Self Administered">👤</button>
            </div>
          ` : '<span style="color:var(--muted);font-size:11px">Locked</span>'}
        </td>
      </tr>
    `;
  }).join('');
}

async function updateMARStatus(id, status, reason = '') {
  try {
    await api('php/mar.php', 'update_mar', { id, status, reason });
    
    const m = state.marRecords.find(x => x.id == id);
    const logText = `<strong>${state.user.name}</strong> marked <strong>${m.drug}</strong> for <strong>${m.patient}</strong> as <strong>${status}</strong>${reason ? ' (Reason: '+reason+')' : ''}`;
    await addAudit('update', logText);
    
    await refreshData();
    renderMAR(); renderDashboard(); renderMedication();
  } catch (err) {}
}

function promptRefusal(id) {
  const reason = prompt("Please provide a reason for non-administration (e.g., Patient Refused, Sleeping, Nauseous):");
  if (reason !== null && reason.trim() !== '') {
    updateMARStatus(id, 'Not Administered', reason.trim());
  } else if (reason !== null) {
    showToast("A reason is required to mark medication as Not Administered.", 'error');
  }
}
function triggerNewPatientFromMAR() {
  state.marContext = true;
  closeModal('mar-modal');
  openPatientModal();
}

function openMARModal(selectedPatient = null) {
  const sel = document.getElementById('mar-p-name');
  if (!sel) return;
  sel.innerHTML = state.patients.map(p => `<option value="${p.name}" ${p.name === selectedPatient ? 'selected' : ''}>${p.name}</option>`).join('');
  document.getElementById('mar-date').value = new Date().toISOString().split('T')[0];
  document.getElementById('mar-modal').classList.add('open');
}

async function saveMARRecord() {
  const pName = document.getElementById('mar-p-name').value;
  const drug  = document.getElementById('mar-drug').value.trim();
  const dose  = document.getElementById('mar-dosage').value.trim();
  const date  = document.getElementById('mar-date').value;
  const time  = document.getElementById('mar-time').value;

  if (!pName || !drug || !dose || !date || !time) return showToast('All fields are required', 'error');

  // Format time for display (e.g. "08:00 AM")
  const [h, m] = time.split(':');
  const h24 = parseInt(h);
  const ampm = h24 >= 12 ? 'PM' : 'AM';
  const h12 = h24 % 12 || 12;
  const timeStr = `${h12}:${m} ${ampm}`;
  const schedFor = `${date} ${time}:00`;

  try {
    await api('php/mar.php', 'create_mar', {
      patient_name: pName,
      drug: drug,
      dosage: dose,
      time: timeStr,
      scheduled_for: schedFor
    });
    
    await addAudit('create', `<strong>${state.user.name}</strong> manually scheduled <strong>${drug}</strong> for <strong>${pName}</strong>`);
    closeModal('mar-modal');
    await refreshData();
    renderMAR(); renderDashboard(); renderMedication();
    
    // Clear form
    document.getElementById('mar-drug').value = '';
    document.getElementById('mar-dosage').value = '';
  } catch (err) {}
}

// ══════════════════════════════════════
// AUDIT
// ══════════════════════════════════════
async function addAudit(type, text) {
  try {
    await api('php/mar.php', 'add_audit', { type, text });
    // Don't refresh whole data for every audit to save bandwidth, but locally update if admin
    if (state.role === 'admin') {
      state.auditLog.unshift({ type, text, timestamp: 'just now' });
      renderAudit();
    }
  } catch (err) {}
}

function renderAudit() {
  const full = document.getElementById('audit-list');
  const dash = document.getElementById('dashboard-audit');
  if (full) full.innerHTML = state.auditLog.map(auditHTML).join('');
  if (dash) dash.innerHTML = state.auditLog.slice(0,5).map(auditHTML).join('');
}

function auditHTML(a) {
  // Simple time formatter or just use timestamp
  return `<div class="audit-item">
    <div class="audit-dot ${a.type}"></div>
    <div class="audit-text">${a.text}</div>
    <div class="audit-time">${a.timestamp || a.time}</div>
  </div>`;
}

// ══════════════════════════════════════
// MEDICATION SCHEDULE
// ══════════════════════════════════════
const SHIFTS = [
  { label:'8:00 AM – 12:00 PM', key:'8:00 AM',  hours:[8,9,10,11]        },
  { label:'12:00 PM – 4:00 PM', key:'12:00 PM', hours:[12,13,14,15]      },
  { label:'4:00 PM – 8:00 PM',  key:'4:00 PM',  hours:[16,17,18,19]      },
  { label:'8:00 PM – 12:00 AM', key:'8:00 PM',  hours:[20,21,22,23]      },
  { label:'12:00 AM – 7:59 AM', key:'12:00 AM', hours:[0,1,2,3,4,5,6,7] },
];

function updateTimeDisplay() {
  const el = document.getElementById('current-time-display');
  if (el) el.textContent = `Current time: ${new Date().toLocaleTimeString('en-GB',{hour:'2-digit',minute:'2-digit'})}`;
}

function renderMedication() {
  const currentHour = new Date().getHours();
  const grid = document.getElementById('schedule-grid');
  if (!grid) return;

  grid.innerHTML = SHIFTS.map(shift => {
    const isCurrent = shift.hours.includes(currentHour);
    
    // Filter patients who have ANY medication time that falls within this shift's hours
    const patientsInShift = state.patients.filter(p => {
      if (!p.times || !Array.isArray(p.times)) return false;
      return p.times.some(timeStr => {
        // Parse "8:00 AM" or "14:00" etc
        const [time, modifier] = timeStr.split(' ');
        let [hours, minutes] = time.split(':');
        hours = parseInt(hours);
        if (modifier === 'PM' && hours < 12) hours += 12;
        if (modifier === 'AM' && hours === 12) hours = 0;
        return shift.hours.includes(hours);
      });
    });

    return `
      <div class="shift-card ${isCurrent ? 'active-shift' : ''}">
        <div class="shift-time">${shift.label}</div>
        <div class="shift-patients">
          ${patientsInShift.length === 0
            ? '<div style="color:var(--muted);font-size:12px">No medications scheduled</div>'
            : patientsInShift.map(p => {
                // Find which of this patient's times fall into this shift
                const relevantTimes = p.times.filter(timeStr => {
                  const [time, modifier] = timeStr.split(' ');
                  let [hours] = time.split(':');
                  hours = parseInt(hours);
                  if (modifier === 'PM' && hours < 12) hours += 12;
                  if (modifier === 'AM' && hours === 12) hours = 0;
                  return shift.hours.includes(hours);
                });

                return relevantTimes.map(t => `
                  <div class="shift-patient">
                    <div>
                      <div class="shift-patient-name">${p.name}</div>
                      <div class="shift-patient-drug">${p.meds ? p.meds.split(',')[0] : 'Prescription'} <span style="font-size:10px;color:var(--teal)">· ${t}</span></div>
                    </div>
                    <button class="check-btn ${isCurrent ? 'pending' : 'done'}">${isCurrent ? '⏳' : '✓'}</button>
                  </div>
                `).join('');
              }).join('')
          }
        </div>
      </div>`;
  }).join('');
}

// ══════════════════════════════════════
// MODALS
// ══════════════════════════════════════
function closeModal(id) {
  document.getElementById(id).classList.remove('open');
}

document.querySelectorAll('.modal-overlay').forEach(o => {
  o.addEventListener('click', e => { if (e.target === o) o.classList.remove('open'); });
});

// ══════════════════════════════════════
// SVG ICONS
// ══════════════════════════════════════
function homeIcon()    { return `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>`; }
function patientIcon() { return `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>`; }
function pillIcon()    { return `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.5 20H4a2 2 0 0 1-2-2V5c0-1.1.9-2 2-2h3.93a2 2 0 0 1 1.66.9l.82 1.2a2 2 0 0 0 1.66.9H20a2 2 0 0 1 2 2v3"/><circle cx="18" cy="18" r="3"/><path d="m22 22-1.5-1.5"/></svg>`; }
function nurseIcon()   { return `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>`; }
function doctorIcon()  { return `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>`; }
function marIcon()     { return `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>`; }
function auditIcon()   { return `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>`; }

// ── KEYBOARD SHORTCUT ──
document.addEventListener('keydown', e => {
  if (e.key === 'Enter' && document.getElementById('login-page').classList.contains('active')) doLogin();
});

// ── INIT ──
checkSession();

// ── UTILITY: CLOSE SEARCH ON OUTSIDE CLICK ──
document.addEventListener('click', e => {
  const searchContainer = document.querySelector('.topbar-search');
  const searchOverlay = document.getElementById('search-overlay');
  if (searchContainer && !searchContainer.contains(e.target)) {
    if (searchOverlay) searchOverlay.classList.remove('open');
  }
});

// ══════════════════════════════════════
// RESPONSIVE HELPERS
// ══════════════════════════════════════
function toggleSidebar() {
  const sidebar = document.getElementById('sidebar');
  const overlay = document.getElementById('panel-overlay');
  if (sidebar.classList.contains('mobile-open')) {
    sidebar.classList.remove('mobile-open');
    overlay.classList.remove('open');
  } else {
    sidebar.classList.add('mobile-open');
    overlay.classList.add('open');
  }
}

// Close sidebar when clicking a nav item on mobile
document.addEventListener('click', (e) => {
  if (window.innerWidth <= 1024) {
    if (e.target.closest('.nav-item')) {
      document.getElementById('sidebar').classList.remove('mobile-open');
      document.getElementById('panel-overlay').classList.remove('open');
    }
  }
});

function toggleMobileSearch() {
  if (window.innerWidth <= 1024) {
    const search = document.querySelector('.topbar-search');
    search.classList.toggle('expand');
    if (search.classList.contains('expand')) {
      document.getElementById('top-search').focus();
    }
  }
}

// Update closeAllSidePanels to handle mobile sidebar
const originalCloseAll = closeAllSidePanels;
closeAllSidePanels = function() {
  if (typeof originalCloseAll === 'function') originalCloseAll();
  const sidebar = document.getElementById('sidebar');
  if (sidebar) sidebar.classList.remove('mobile-open');
};
