<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'trainer') {
    header("Location: login.php"); exit();
}
include 'db.php';

$tid = $_SESSION['user_id'];

// Fetch trainer
$stmt = $conn->prepare("SELECT * FROM trainers WHERE id = ?");
$stmt->execute([$tid]);
$trainer = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$trainer) { session_destroy(); header("Location: login.php"); exit(); }

$success = ''; $error = '';

// ── Handle delete session ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_session'])) {
    $sid = intval($_POST['session_id']);
    try {
        $conn->prepare("DELETE FROM classes WHERE id = ? AND trainer_id = ?")->execute([$sid, $tid]);
        $success = "Session removed.";
    } catch (PDOException $e) { $error = "Could not delete session."; }
}

// ── Handle create session ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_session'])) {
    $class_name   = trim($_POST['class_name'] ?? '');
    $class_type   = trim($_POST['class_type'] ?? '');
    $class_date   = trim($_POST['class_date'] ?? '');
    $class_time   = trim($_POST['class_time'] ?? '');
    $duration     = intval($_POST['duration']  ?? 60);
    $max_capacity = intval($_POST['max_capacity'] ?? 20);

    if ($class_name && $class_type && $class_date && $class_time) {
        try {
            $conn->prepare("INSERT INTO classes (trainer_id,class_name,class_type,class_date,class_time,duration,max_capacity) VALUES (?,?,?,?,?,?,?)")
                 ->execute([$tid,$class_name,$class_type,$class_date,$class_time,$duration,$max_capacity]);
            $success = "Session created successfully!";
        } catch (PDOException $e) { $error = "Could not create session. Please try again."; }
    } else { $error = "All required fields must be filled."; }
}

// ── Stats ──
$stmt = $conn->prepare("SELECT * FROM classes WHERE trainer_id = ? ORDER BY class_date DESC");
$stmt->execute([$tid]);
$sessions = $stmt->fetchAll(PDO::FETCH_ASSOC);

$upcoming = array_filter($sessions, fn($s) => $s['class_date'] >= date('Y-m-d'));
$past     = array_filter($sessions, fn($s) => $s['class_date'] <  date('Y-m-d'));

// Type distribution for chart
$type_counts = [];
foreach ($sessions as $s) {
    $t = $s['class_type'];
    $type_counts[$t] = ($type_counts[$t] ?? 0) + 1;
}

$initials = strtoupper(substr($trainer['fullname'], 0, 1));
$type_icons = ['Hatha'=>'☀️','Vinyasa'=>'🌊','Yin'=>'🌙','Power'=>'⚡','Meditation'=>'🧘','Restorative'=>'💚'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Instructor Dashboard — Yoga Studio</title>
<link rel="stylesheet" href="style_dashboard.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<style>
.trainer-hero {
  background: linear-gradient(135deg, #1E3A5F 0%, #2C5282 50%, #3B6CB5 100%);
  border-radius: 18px; padding: 26px 32px; margin-bottom: 24px;
  position: relative; overflow: hidden; display: flex; align-items: center; gap: 20px;
}
.trainer-hero::after { content: '🏃'; position: absolute; right: 30px; top: 50%; transform: translateY(-50%); font-size: 56px; opacity: .15; }
.trainer-avatar-lg { width: 64px; height: 64px; border-radius: 50%; background: rgba(255,255,255,.2); border: 3px solid rgba(255,255,255,.3); display: flex; align-items: center; justify-content: center; font-size: 26px; font-weight: 800; color: #fff; flex-shrink: 0; }
.trainer-hero-info h2 { font-size: 22px; font-weight: 800; color: #fff; margin-bottom: 3px; }
.trainer-hero-info p  { font-size: 13px; color: rgba(255,255,255,.7); }
.trainer-hero-badges  { display: flex; gap: 8px; margin-top: 10px; flex-wrap: wrap; }
.hero-pill { background: rgba(255,255,255,.15); border: 1px solid rgba(255,255,255,.2); border-radius: 20px; padding: 4px 14px; font-size: 12px; font-weight: 600; color: rgba(255,255,255,.9); }

/* Create session panel */
.create-panel { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-lg); overflow: hidden; margin-bottom: 20px; }
.create-panel-header { background: var(--accent-soft); border-bottom: 1px solid var(--border); padding: 16px 22px; display: flex; align-items: center; justify-content: space-between; cursor: pointer; }
.create-panel-header h3 { font-size: 15px; font-weight: 700; color: var(--primary); }
.create-panel-body { padding: 22px; display: none; }
.create-panel-body.open { display: block; animation: fadeIn .2s ease; }
@keyframes fadeIn { from { opacity: 0; transform: translateY(-8px); } to { opacity: 1; transform: translateY(0); } }

/* Session cards */
.session-card {
  background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-lg);
  padding: 16px 18px; display: flex; align-items: center; gap: 14px;
  transition: var(--transition); margin-bottom: 10px;
}
.session-card:hover { box-shadow: var(--shadow-sm); border-color: var(--border-dark); }
.session-type-badge { width: 44px; height: 44px; border-radius: var(--radius-md); background: var(--accent-soft); display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0; }
.session-card-info { flex: 1; min-width: 0; }
.session-card-name { font-size: 14px; font-weight: 700; color: var(--text-primary); }
.session-card-meta { font-size: 12px; color: var(--text-muted); margin-top: 3px; display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
.session-card-meta span { display: inline-flex; align-items: center; gap: 4px; }
.session-card-right { display: flex; flex-direction: column; align-items: flex-end; gap: 6px; flex-shrink: 0; }
.upcoming-pill { background: var(--success-bg); color: var(--success-text); font-size: 11px; font-weight: 700; padding: 3px 10px; border-radius: 20px; }
.past-pill     { background: var(--surface-2); color: var(--text-muted); font-size: 11px; font-weight: 600; padding: 3px 10px; border-radius: 20px; }

/* Tabs */
.tabs { display: flex; gap: 0; border: 1px solid var(--border); border-radius: var(--radius-md); overflow: hidden; margin-bottom: 16px; background: var(--surface-2); }
.tab-btn { flex: 1; padding: 9px; text-align: center; font-size: 13px; font-weight: 600; color: var(--text-muted); background: transparent; border: none; cursor: pointer; transition: var(--transition); }
.tab-btn.active { background: var(--surface); color: var(--primary); box-shadow: 0 1px 4px rgba(0,0,0,.08); }
.tab-pane { display: none; }
.tab-pane.active { display: block; }

.chart-wrap { position: relative; height: 200px; }
.empty-state { text-align: center; padding: 36px 20px; color: var(--text-muted); }
.empty-state i { font-size: 32px; margin-bottom: 10px; display: block; }
.empty-state p { font-size: 13px; margin-bottom: 14px; }
</style>
</head>
<body>

<div class="dashboard-container">

<!-- ── Sidebar ── -->
<aside class="sidebar" id="sidebar">
  <div class="sidebar-logo">
    <div class="logo-mark">Yoga<span>Studio</span></div>
    <div class="logo-sub">Instructor Portal</div>
  </div>
  <div class="sidebar-user">
    <div class="sidebar-avatar" style="background:rgba(255,255,255,.2);"><?php echo $initials; ?></div>
    <div>
      <div class="sidebar-user-name"><?php echo htmlspecialchars($trainer['fullname']); ?></div>
      <div class="sidebar-user-role">📌 <?php echo htmlspecialchars($trainer['specialty'] ?? 'Yoga Instructor'); ?></div>
    </div>
  </div>
  <div class="nav-section-label">Navigation</div>
  <ul class="nav-links">
    <li><a href="trainer_dashboard.php" class="active"><i class="fas fa-home"></i> Dashboard</a></li>
    <li><a href="#" onclick="openCreatePanel();return false;"><i class="fas fa-plus-circle"></i> Create Session</a></li>
    <li><a href="#all-sessions" onclick="scrollToSessions()"><i class="fas fa-spa"></i> My Sessions
      <?php if (count($sessions) > 0): ?>
      <span class="nav-badge"><?php echo count($sessions); ?></span>
      <?php endif; ?>
    </a></li>
    <li><a href="#"><i class="fas fa-users"></i> My Members</a></li>
    <li><a href="#"><i class="fas fa-chart-bar"></i> Analytics</a></li>
  </ul>
  <div class="sidebar-footer">
    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Sign Out</a>
  </div>
</aside>
<div class="sidebar-overlay" id="overlay" onclick="closeSidebar()"></div>

<!-- ── Main Content ── -->
<div class="main-content">

  <!-- Top bar -->
  <div class="topbar">
    <div style="display:flex;align-items:center;">
      <button class="hamburger" onclick="openSidebar()"><i class="fas fa-bars"></i></button>
      <div class="topbar-left">
        <div class="page-title">Instructor Dashboard</div>
        <div class="page-subtitle"><?php echo date('l, F j, Y'); ?></div>
      </div>
    </div>
    <div class="topbar-right">
      <div class="topbar-date">
        <div class="date-day"><?php echo htmlspecialchars($trainer['specialty'] ?? 'Yoga'); ?> Instructor</div>
        <div class="date-time" id="live-clock"><?php echo date('g:i A'); ?></div>
      </div>
      <button onclick="openCreatePanel()" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> New Session</button>
      <a href="logout.php" class="topbar-btn"><i class="fas fa-sign-out-alt"></i></a>
    </div>
  </div>

  <div class="page-content">

    <?php if ($success): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i><?php echo htmlspecialchars($success); ?></div><?php endif; ?>
    <?php if ($error):   ?><div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

    <!-- Trainer hero card -->
    <div class="trainer-hero">
      <div class="trainer-avatar-lg"><?php echo $initials; ?></div>
      <div class="trainer-hero-info">
        <h2><?php echo htmlspecialchars($trainer['fullname']); ?></h2>
        <p><?php echo htmlspecialchars($trainer['email']); ?></p>
        <div class="trainer-hero-badges">
          <span class="hero-pill">🧘 <?php echo htmlspecialchars($trainer['specialty'] ?? ''); ?></span>
          <span class="hero-pill">⭐ <?php echo $trainer['experience']; ?> yrs experience</span>
          <?php if (!empty($trainer['schedule'])): ?>
          <span class="hero-pill">📅 <?php echo htmlspecialchars($trainer['schedule']); ?></span>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- Stats -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-card-icon"><i class="fas fa-spa"></i></div>
        <div><div class="stat-label">Total Sessions</div><div class="stat-value"><?php echo count($sessions); ?></div></div>
      </div>
      <div class="stat-card accent">
        <div class="stat-card-icon"><i class="fas fa-calendar-check"></i></div>
        <div><div class="stat-label">Upcoming</div><div class="stat-value"><?php echo count($upcoming); ?></div></div>
      </div>
      <div class="stat-card info">
        <div class="stat-card-icon"><i class="fas fa-history"></i></div>
        <div><div class="stat-label">Completed</div><div class="stat-value"><?php echo count($past); ?></div></div>
      </div>
      <div class="stat-card">
        <div class="stat-card-icon"><i class="fas fa-star"></i></div>
        <div><div class="stat-label">Experience</div><div class="stat-value"><?php echo $trainer['experience']; ?> <span style="font-size:14px;font-weight:500;">yrs</span></div></div>
      </div>
    </div>

    <!-- Create session panel -->
    <div class="create-panel" id="create-panel">
      <div class="create-panel-header" onclick="toggleCreatePanel()">
        <h3><i class="fas fa-plus-circle" style="margin-right:8px;"></i>Create New Session</h3>
        <i class="fas fa-chevron-down" id="create-chevron" style="color:var(--primary);transition:.2s;"></i>
      </div>
      <div class="create-panel-body" id="create-body">
        <form method="POST">
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
            <div class="form-group">
              <label>Session Name <span style="color:red">*</span></label>
              <input type="text" name="class_name" placeholder="e.g. Morning Hatha Flow" required style="width:100%;padding:10px 13px;border:1.5px solid var(--border);border-radius:10px;font-size:14px;font-family:inherit;">
            </div>
            <div class="form-group">
              <label>Session Type <span style="color:red">*</span></label>
              <select name="class_type" required style="width:100%;padding:10px 13px;border:1.5px solid var(--border);border-radius:10px;font-size:14px;font-family:inherit;background:var(--surface);">
                <option value="">-- Select type --</option>
                <option value="Hatha">☀️ Hatha Yoga</option>
                <option value="Vinyasa">🌊 Vinyasa Flow</option>
                <option value="Yin">🌙 Yin Yoga</option>
                <option value="Power">⚡ Power Yoga</option>
                <option value="Meditation">🧘 Meditation</option>
                <option value="Restorative">💚 Restorative</option>
              </select>
            </div>
            <div class="form-group">
              <label>Date <span style="color:red">*</span></label>
              <input type="date" name="class_date" required min="<?php echo date('Y-m-d'); ?>" style="width:100%;padding:10px 13px;border:1.5px solid var(--border);border-radius:10px;font-size:14px;font-family:inherit;">
            </div>
            <div class="form-group">
              <label>Start Time <span style="color:red">*</span></label>
              <input type="time" name="class_time" required style="width:100%;padding:10px 13px;border:1.5px solid var(--border);border-radius:10px;font-size:14px;font-family:inherit;">
            </div>
            <div class="form-group">
              <label>Duration (minutes)</label>
              <input type="number" name="duration" value="60" min="15" max="180" step="15" style="width:100%;padding:10px 13px;border:1.5px solid var(--border);border-radius:10px;font-size:14px;font-family:inherit;">
            </div>
            <div class="form-group">
              <label>Max Capacity</label>
              <input type="number" name="max_capacity" value="20" min="1" max="100" style="width:100%;padding:10px 13px;border:1.5px solid var(--border);border-radius:10px;font-size:14px;font-family:inherit;">
            </div>
          </div>
          <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:4px;">
            <button type="button" onclick="toggleCreatePanel()" class="btn btn-secondary">Cancel</button>
            <button type="submit" name="create_session" class="btn btn-primary"><i class="fas fa-plus"></i> Create Session</button>
          </div>
        </form>
      </div>
    </div>

    <!-- Sessions + Chart -->
    <div class="content-grid thirds">

      <!-- Sessions list -->
      <div id="all-sessions">
        <div class="card">
          <div class="card-header">
            <span class="card-title">My Sessions (<?php echo count($sessions); ?>)</span>
            <button onclick="openCreatePanel()" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> New</button>
          </div>

          <?php if (empty($sessions)): ?>
          <div class="empty-state">
            <i class="fas fa-spa"></i>
            <p>No sessions yet. Create your first session above.</p>
          </div>
          <?php else: ?>

          <!-- Tabs -->
          <div class="tabs">
            <button class="tab-btn active" onclick="showTab('upcoming-tab', this)">Upcoming (<?php echo count($upcoming); ?>)</button>
            <button class="tab-btn" onclick="showTab('past-tab', this)">Completed (<?php echo count($past); ?>)</button>
            <button class="tab-btn" onclick="showTab('all-tab', this)">All (<?php echo count($sessions); ?>)</button>
          </div>

          <!-- Upcoming tab -->
          <div class="tab-pane active" id="upcoming-tab">
            <?php $up = array_values($upcoming);
            if (empty($up)): ?>
              <div class="empty-state"><p>No upcoming sessions. <a href="#" onclick="openCreatePanel();return false;">Create one?</a></p></div>
            <?php else: ?>
              <?php foreach ($up as $s): ?>
              <div class="session-card">
                <div class="session-type-badge"><?php echo $type_icons[$s['class_type']] ?? '🧘'; ?></div>
                <div class="session-card-info">
                  <div class="session-card-name"><?php echo htmlspecialchars($s['class_name']); ?></div>
                  <div class="session-card-meta">
                    <span><i class="fas fa-calendar"></i><?php echo date('D d M Y', strtotime($s['class_date'])); ?></span>
                    <span><i class="fas fa-clock"></i><?php echo date('g:i A', strtotime($s['class_time'])); ?></span>
                    <span><i class="fas fa-hourglass-half"></i><?php echo $s['duration']; ?> min</span>
                    <span><i class="fas fa-users"></i><?php echo $s['max_capacity'] ?? 20; ?> max</span>
                  </div>
                </div>
                <div class="session-card-right">
                  <span class="upcoming-pill">Upcoming</span>
                  <form method="POST" onsubmit="return confirm('Delete this session?');">
                    <input type="hidden" name="session_id" value="<?php echo $s['id']; ?>">
                    <button type="submit" name="delete_session" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                  </form>
                </div>
              </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>

          <!-- Past tab -->
          <div class="tab-pane" id="past-tab">
            <?php $ps = array_values($past);
            if (empty($ps)): ?>
              <div class="empty-state"><p>No completed sessions yet.</p></div>
            <?php else: ?>
              <?php foreach ($ps as $s): ?>
              <div class="session-card" style="opacity:.75;">
                <div class="session-type-badge"><?php echo $type_icons[$s['class_type']] ?? '🧘'; ?></div>
                <div class="session-card-info">
                  <div class="session-card-name"><?php echo htmlspecialchars($s['class_name']); ?></div>
                  <div class="session-card-meta">
                    <span><i class="fas fa-calendar"></i><?php echo date('D d M Y', strtotime($s['class_date'])); ?></span>
                    <span><i class="fas fa-clock"></i><?php echo date('g:i A', strtotime($s['class_time'])); ?></span>
                    <span><i class="fas fa-hourglass-half"></i><?php echo $s['duration']; ?> min</span>
                  </div>
                </div>
                <div class="session-card-right">
                  <span class="past-pill">Completed</span>
                  <form method="POST" onsubmit="return confirm('Remove this session?');">
                    <input type="hidden" name="session_id" value="<?php echo $s['id']; ?>">
                    <button type="submit" name="delete_session" class="btn btn-ghost btn-sm"><i class="fas fa-trash"></i></button>
                  </form>
                </div>
              </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>

          <!-- All tab -->
          <div class="tab-pane" id="all-tab">
            <?php foreach ($sessions as $s): ?>
            <div class="session-card">
              <div class="session-type-badge"><?php echo $type_icons[$s['class_type']] ?? '🧘'; ?></div>
              <div class="session-card-info">
                <div class="session-card-name"><?php echo htmlspecialchars($s['class_name']); ?></div>
                <div class="session-card-meta">
                  <span><i class="fas fa-tag"></i><?php echo htmlspecialchars($s['class_type']); ?></span>
                  <span><i class="fas fa-calendar"></i><?php echo date('D d M Y', strtotime($s['class_date'])); ?></span>
                  <span><i class="fas fa-clock"></i><?php echo date('g:i A', strtotime($s['class_time'])); ?></span>
                </div>
              </div>
              <div class="session-card-right">
                <?php if ($s['class_date'] >= date('Y-m-d')): ?><span class="upcoming-pill">Upcoming</span><?php else: ?><span class="past-pill">Done</span><?php endif; ?>
                <form method="POST" onsubmit="return confirm('Delete?');">
                  <input type="hidden" name="session_id" value="<?php echo $s['id']; ?>">
                  <button type="submit" name="delete_session" class="btn btn-ghost btn-sm"><i class="fas fa-trash"></i></button>
                </form>
              </div>
            </div>
            <?php endforeach; ?>
          </div>

          <?php endif; ?>
        </div>
      </div>

      <!-- Right column: profile + chart -->
      <div>
        <!-- Profile card -->
        <div class="card" style="margin-bottom:20px;">
          <div class="card-header"><span class="card-title">Profile</span></div>
          <div style="text-align:center;padding:8px 0 16px;">
            <div style="width:58px;height:58px;border-radius:50%;background:var(--info-bg);border:3px solid #b2cff5;display:flex;align-items:center;justify-content:center;font-size:22px;font-weight:800;color:#3D7BD4;margin:0 auto 10px;"><?php echo $initials; ?></div>
            <div style="font-size:15px;font-weight:700;"><?php echo htmlspecialchars($trainer['fullname']); ?></div>
            <div style="font-size:12px;color:var(--text-muted);margin-top:2px;"><?php echo htmlspecialchars($trainer['email']); ?></div>
          </div>
          <div>
            <div class="info-row"><i class="fas fa-phone"></i><div><div class="info-key">Phone</div><div class="info-value"><?php echo htmlspecialchars($trainer['phone'] ?? 'Not set'); ?></div></div></div>
            <div class="info-row"><i class="fas fa-spa"></i><div><div class="info-key">Specialty</div><div class="info-value"><?php echo htmlspecialchars($trainer['specialty'] ?? ''); ?></div></div></div>
            <div class="info-row"><i class="fas fa-award"></i><div><div class="info-key">Experience</div><div class="info-value"><?php echo $trainer['experience']; ?> years</div></div></div>
            <?php if (!empty($trainer['schedule'])): ?>
            <div class="info-row"><i class="fas fa-calendar-alt"></i><div><div class="info-key">Schedule</div><div class="info-value"><?php echo htmlspecialchars($trainer['schedule']); ?></div></div></div>
            <?php endif; ?>
          </div>
        </div>

        <!-- Sessions by type chart -->
        <?php if (!empty($type_counts)): ?>
        <div class="card">
          <div class="card-header"><span class="card-title">Sessions by Type</span></div>
          <div class="chart-wrap">
            <canvas id="typeChart"></canvas>
          </div>
        </div>
        <?php endif; ?>

      </div>
    </div>

  </div><!-- /page-content -->
</div><!-- /main-content -->
</div><!-- /dashboard-container -->

<script>
// Live clock
function tick() {
  const d = new Date(), h = d.getHours()%12||12, m = String(d.getMinutes()).padStart(2,'0');
  document.getElementById('live-clock').textContent = h+':'+m+' '+(d.getHours()>=12?'PM':'AM');
}
setInterval(tick,1000);

// Sidebar toggle
function openSidebar()  { document.getElementById('sidebar').classList.add('open'); document.getElementById('overlay').classList.add('open'); }
function closeSidebar() { document.getElementById('sidebar').classList.remove('open'); document.getElementById('overlay').classList.remove('open'); }

// Create panel
function openCreatePanel() {
  document.getElementById('create-body').classList.add('open');
  document.getElementById('create-chevron').style.transform = 'rotate(180deg)';
  document.getElementById('create-panel').scrollIntoView({ behavior:'smooth', block:'start' });
}
function toggleCreatePanel() {
  const body = document.getElementById('create-body');
  const chev = document.getElementById('create-chevron');
  body.classList.toggle('open');
  chev.style.transform = body.classList.contains('open') ? 'rotate(180deg)' : 'rotate(0deg)';
}
function scrollToSessions() { document.getElementById('all-sessions').scrollIntoView({behavior:'smooth'}); }

// Auto-open if just created
<?php if ($success && str_contains($success, 'created')): ?>
document.addEventListener('DOMContentLoaded', () => {
  document.getElementById('all-sessions').scrollIntoView({behavior:'smooth'});
});
<?php endif; ?>

// Tabs
function showTab(id, btn) {
  document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));
  document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
  document.getElementById(id).classList.add('active');
  btn.classList.add('active');
}

// Sessions by type chart
<?php if (!empty($type_counts)): ?>
const tCtx = document.getElementById('typeChart').getContext('2d');
new Chart(tCtx, {
  type: 'doughnut',
  data: {
    labels: <?php echo json_encode(array_keys($type_counts)); ?>,
    datasets: [{
      data: <?php echo json_encode(array_values($type_counts)); ?>,
      backgroundColor: ['#2D6A5A','#D4A853','#3D7BD4','#D46A4A','#8B4DB5','#27AE60'],
      borderWidth: 2, borderColor: '#fff',
    }]
  },
  options: {
    responsive: true, maintainAspectRatio: false, cutout: '60%',
    plugins: { legend: { position: 'bottom', labels: { font:{size:11}, boxWidth:12, padding:10 } } }
  }
});
<?php endif; ?>
</script>

</body>
</html>
