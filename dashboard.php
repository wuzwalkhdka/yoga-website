<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'member') {
    header("Location: login.php"); exit();
}
include 'db.php';

$user_id = $_SESSION['user_id'];

// Fetch user
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Stats — real counts
$bookings_count = $conn->prepare("SELECT COUNT(*) FROM class_bookings WHERE user_id = ?");
$bookings_count->execute([$user_id]);
$total_bookings = $bookings_count->fetchColumn();

$food_count = $conn->prepare("SELECT COUNT(*) FROM food_logs WHERE user_id = ?");
$food_count->execute([$user_id]);
$wellness_logs = $food_count->fetchColumn();

// Upcoming classes booked by user
$upcoming_stmt = $conn->prepare("SELECT * FROM class_bookings WHERE user_id = ? ORDER BY booked_at DESC LIMIT 4");
$upcoming_stmt->execute([$user_id]);
$upcoming = $upcoming_stmt->fetchAll(PDO::FETCH_ASSOC);

// Available classes from trainers
$avail_stmt = $conn->query("SELECT c.*, t.fullname as trainer_name FROM classes c LEFT JOIN trainers t ON c.trainer_id = t.id WHERE c.class_date >= CURDATE() ORDER BY c.class_date ASC LIMIT 5");
$available_classes = $avail_stmt ? $avail_stmt->fetchAll(PDO::FETCH_ASSOC) : [];

// Plan details
$plans = [
    'basic'    => ['label'=>'Basic',    'price'=>'$29/mo', 'icon'=>'🌿', 'color'=>'#2D6A5A'],
    'standard' => ['label'=>'Standard', 'price'=>'$49/mo', 'icon'=>'🧘', 'color'=>'#1E6B9E'],
    'premium'  => ['label'=>'Premium',  'price'=>'$79/mo', 'icon'=>'✨', 'color'=>'#8B4513'],
    'student'  => ['label'=>'Student',  'price'=>'$19/mo', 'icon'=>'🎓', 'color'=>'#556B2F'],
    'family'   => ['label'=>'Family',   'price'=>'$99/mo', 'icon'=>'👨‍👩‍👧', 'color'=>'#6A2D6A'],
];
$current_plan = $plans[$user['plan'] ?? 'basic'] ?? $plans['basic'];
$initials = strtoupper(substr($user['fullname'], 0, 1));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard — Yoga Studio</title>
<link rel="stylesheet" href="style_dashboard.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<style>
.greeting-card {
  background: linear-gradient(135deg, #1E4D41 0%, #2D6A5A 50%, #3D8B73 100%);
  border-radius: 18px; padding: 28px 32px; margin-bottom: 24px;
  position: relative; overflow: hidden; color: #fff;
}
.greeting-card::after { content: '🧘'; position: absolute; right: 30px; top: 50%; transform: translateY(-50%); font-size: 64px; opacity: .2; }
.greeting-name { font-size: 24px; font-weight: 800; margin-bottom: 4px; }
.greeting-sub  { font-size: 14px; opacity: .75; }
.greeting-plan { display: inline-flex; align-items: center; gap: 6px; background: rgba(255,255,255,.15); border: 1px solid rgba(255,255,255,.2); border-radius: 20px; padding: 4px 14px; font-size: 12px; font-weight: 600; margin-top: 12px; }

.quick-actions { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 24px; }
.qa-btn {
  background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-lg);
  padding: 18px 12px; text-align: center; cursor: pointer; transition: var(--transition);
  text-decoration: none; color: var(--text-primary);
}
.qa-btn:hover { border-color: var(--primary); background: var(--accent-soft); transform: translateY(-3px); box-shadow: 0 6px 20px rgba(45,106,90,.15); }
.qa-icon { font-size: 24px; margin-bottom: 8px; }
.qa-label { font-size: 12px; font-weight: 600; color: var(--text-2); }

.booking-item { display: flex; align-items: center; gap: 14px; padding: 12px 0; border-bottom: 1px solid var(--border); }
.booking-item:last-child { border-bottom: none; padding-bottom: 0; }
.booking-dot { width: 42px; height: 42px; border-radius: var(--radius-md); background: var(--accent-soft); display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0; }
.booking-info { flex: 1; min-width: 0; }
.booking-name { font-size: 14px; font-weight: 600; color: var(--text-primary); }
.booking-meta { font-size: 12px; color: var(--text-muted); margin-top: 2px; }
.booking-time { font-size: 12px; font-weight: 600; color: var(--primary); white-space: nowrap; }

.avail-item { display: flex; align-items: center; gap: 12px; padding: 11px 0; border-bottom: 1px solid var(--border); }
.avail-item:last-child { border-bottom: none; }
.avail-badge { padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; background: var(--accent-soft); color: var(--primary); white-space: nowrap; }
.avail-name { font-size: 13.5px; font-weight: 600; color: var(--text-primary); flex: 1; min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.avail-trainer { font-size: 12px; color: var(--text-muted); }
.avail-book-btn { background: var(--primary); color: #fff; border: none; border-radius: 6px; padding: 5px 12px; font-size: 12px; font-weight: 600; cursor: pointer; transition: var(--transition); white-space: nowrap; }
.avail-book-btn:hover { background: var(--primary-dark); }

.chart-wrap { position: relative; height: 200px; }
</style>
</head>
<body>

<div class="dashboard-container">

<!-- ── Sidebar ── -->
<aside class="sidebar" id="sidebar">
  <div class="sidebar-logo">
    <div class="logo-mark">Yoga<span>Studio</span></div>
    <div class="logo-sub">Member Portal</div>
  </div>
  <div class="sidebar-user">
    <div class="sidebar-avatar"><?php echo $initials; ?></div>
    <div>
      <div class="sidebar-user-name"><?php echo htmlspecialchars($user['fullname']); ?></div>
      <div class="sidebar-user-role"><?php echo $current_plan['icon']; ?> <?php echo $current_plan['label']; ?> Plan</div>
    </div>
  </div>
  <div class="nav-section-label">Main Menu</div>
  <ul class="nav-links">
    <li><a href="dashboard.php" class="active"><i class="fas fa-home"></i> Dashboard</a></li>
    <li><a href="profile.php"><i class="fas fa-user"></i> My Profile</a></li>
    <li><a href="manage_classes.php"><i class="fas fa-spa"></i> Yoga Sessions</a></li>
    <li><a href="schedule.php"><i class="fas fa-calendar-alt"></i> Schedule</a></li>
    <li><a href="manage_bookings.php"><i class="fas fa-list-check"></i> My Bookings
      <?php if ($total_bookings > 0): ?>
      <span class="nav-badge"><?php echo $total_bookings; ?></span>
      <?php endif; ?>
    </a></li>
    <li><a href="progress.php"><i class="fas fa-chart-line"></i> Progress</a></li>
    <li><a href="nutrition.php"><i class="fas fa-leaf"></i> Wellness Log</a></li>
    <li><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
  </ul>
  <div class="sidebar-footer">
    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Sign Out</a>
  </div>
</aside>
<div class="sidebar-overlay" id="overlay" onclick="closeSidebar()"></div>

<!-- ── Main ── -->
<div class="main-content">

  <!-- Top bar -->
  <div class="topbar">
    <div style="display:flex;align-items:center;">
      <button class="hamburger" onclick="openSidebar()"><i class="fas fa-bars"></i></button>
      <div class="topbar-left">
        <div class="page-title">Dashboard</div>
        <div class="page-subtitle">Welcome back, <?php echo htmlspecialchars($user['fullname']); ?></div>
      </div>
    </div>
    <div class="topbar-right">
      <div class="topbar-date">
        <div class="date-day"><?php echo date('l, F j'); ?></div>
        <div class="date-time" id="live-clock"><?php echo date('g:i A'); ?></div>
      </div>
      <a href="profile.php" class="topbar-btn" title="Profile"><i class="fas fa-user"></i></a>
      <a href="logout.php"  class="topbar-btn" title="Logout"><i class="fas fa-sign-out-alt"></i></a>
    </div>
  </div>

  <div class="page-content">

    <!-- Greeting banner -->
    <div class="greeting-card">
      <div class="greeting-name">Good <?php echo (date('G') < 12 ? 'morning' : (date('G') < 17 ? 'afternoon' : 'evening')); ?>, <?php echo htmlspecialchars(explode(' ', $user['fullname'])[0]); ?> 🌿</div>
      <div class="greeting-sub">Ready for your yoga practice today? You're on a great path.</div>
      <div><span class="greeting-plan"><?php echo $current_plan['icon']; ?> <?php echo $current_plan['label']; ?> Plan · <?php echo $current_plan['price']; ?></span></div>
    </div>

    <!-- Stats row -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-card-icon"><i class="fas fa-spa"></i></div>
        <div><div class="stat-label">Sessions Booked</div><div class="stat-value"><?php echo $total_bookings; ?></div></div>
      </div>
      <div class="stat-card accent">
        <div class="stat-card-icon"><i class="fas fa-leaf"></i></div>
        <div><div class="stat-label">Wellness Logs</div><div class="stat-value"><?php echo $wellness_logs; ?></div></div>
      </div>
      <div class="stat-card info">
        <div class="stat-card-icon"><i class="fas fa-calendar-check"></i></div>
        <div><div class="stat-label">Available Classes</div><div class="stat-value"><?php echo count($available_classes); ?></div></div>
      </div>
      <div class="stat-card">
        <div class="stat-card-icon"><i class="fas fa-fire"></i></div>
        <div><div class="stat-label">Day Streak</div><div class="stat-value"><?php echo max(1, $total_bookings > 0 ? min($total_bookings, 7) : 0); ?></div><div class="stat-sub">Keep it up!</div></div>
      </div>
    </div>

    <!-- Quick actions -->
    <div class="quick-actions">
      <a href="manage_classes.php" class="qa-btn"><div class="qa-icon">📅</div><div class="qa-label">Book Session</div></a>
      <a href="nutrition.php"      class="qa-btn"><div class="qa-icon">🥗</div><div class="qa-label">Log Wellness</div></a>
      <a href="progress.php"       class="qa-btn"><div class="qa-icon">📈</div><div class="qa-label">My Progress</div></a>
      <a href="profile.php"        class="qa-btn"><div class="qa-icon">👤</div><div class="qa-label">Edit Profile</div></a>
    </div>

    <!-- Content grid -->
    <div class="content-grid thirds">

      <!-- Left column -->
      <div>
        <!-- Wellness chart -->
        <div class="card" style="margin-bottom:20px;">
          <div class="card-header">
            <span class="card-title">Wellness Progress</span>
            <a href="progress.php" class="card-action">View all →</a>
          </div>
          <div class="chart-wrap">
            <canvas id="wellnessChart"></canvas>
          </div>
        </div>

        <!-- Available classes -->
        <div class="card">
          <div class="card-header">
            <span class="card-title">Available Classes</span>
            <a href="manage_classes.php" class="card-action">Browse all →</a>
          </div>
          <?php if (empty($available_classes)): ?>
            <div style="text-align:center;padding:24px 0;color:var(--text-muted);">
              <i class="fas fa-spa" style="font-size:28px;margin-bottom:8px;display:block;"></i>
              No classes scheduled yet.
            </div>
          <?php else: ?>
            <?php foreach ($available_classes as $cls): ?>
            <div class="avail-item">
              <span class="avail-badge"><?php echo htmlspecialchars($cls['class_type'] ?? 'Yoga'); ?></span>
              <div style="flex:1;min-width:0;">
                <div class="avail-name"><?php echo htmlspecialchars($cls['class_name']); ?></div>
                <div class="avail-trainer">by <?php echo htmlspecialchars($cls['trainer_name'] ?? 'Studio'); ?> · <?php echo date('D d M', strtotime($cls['class_date'])); ?></div>
              </div>
              <a href="manage_classes.php" class="avail-book-btn">Book</a>
            </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>

      <!-- Right column -->
      <div>
        <!-- Profile card -->
        <div class="card" style="margin-bottom:20px;">
          <div class="card-header">
            <span class="card-title">Your Profile</span>
            <a href="profile.php" class="card-action">Edit</a>
          </div>
          <div style="text-align:center;padding:10px 0 18px;">
            <div style="width:64px;height:64px;border-radius:50%;background:var(--accent-soft);border:3px solid var(--accent);display:flex;align-items:center;justify-content:center;font-size:24px;font-weight:800;color:var(--primary);margin:0 auto 12px;"><?php echo $initials; ?></div>
            <div style="font-size:16px;font-weight:700;"><?php echo htmlspecialchars($user['fullname']); ?></div>
            <div style="font-size:13px;color:var(--text-muted);margin-top:2px;"><?php echo htmlspecialchars($user['email']); ?></div>
            <div style="margin-top:10px;"><span class="plan-pill"><?php echo $current_plan['icon']; ?> <?php echo $current_plan['label']; ?> · <?php echo $current_plan['price']; ?></span></div>
          </div>
          <div>
            <div class="info-row"><i class="fas fa-phone"></i><div><div class="info-key">Phone</div><div class="info-value"><?php echo htmlspecialchars($user['phone'] ?? 'Not set'); ?></div></div></div>
            <div class="info-row"><i class="fas fa-calendar"></i><div><div class="info-key">Member since</div><div class="info-value"><?php echo date('F Y', strtotime($user['created_at'] ?? 'now')); ?></div></div></div>
            <?php if (!empty($user['goals'])): ?>
            <div class="info-row"><i class="fas fa-bullseye"></i><div><div class="info-key">Goals</div><div class="info-value"><?php echo htmlspecialchars($user['goals']); ?></div></div></div>
            <?php endif; ?>
          </div>
        </div>

        <!-- My bookings -->
        <div class="card">
          <div class="card-header">
            <span class="card-title">Recent Bookings</span>
            <a href="manage_bookings.php" class="card-action">View all →</a>
          </div>
          <?php if (empty($upcoming)): ?>
            <div style="text-align:center;padding:20px 0;color:var(--text-muted);font-size:13px;">
              <i class="fas fa-calendar-plus" style="font-size:24px;display:block;margin-bottom:8px;"></i>
              No bookings yet.
              <div style="margin-top:10px;"><a href="manage_classes.php" class="btn btn-primary btn-sm">Book a class</a></div>
            </div>
          <?php else: ?>
            <?php $dots = ['🧘','🌿','🏃','✨']; $i = 0; foreach ($upcoming as $b): ?>
            <div class="booking-item">
              <div class="booking-dot"><?php echo $dots[$i++ % 4]; ?></div>
              <div class="booking-info">
                <div class="booking-name"><?php echo htmlspecialchars($b['class_name']); ?></div>
                <div class="booking-meta"><?php echo htmlspecialchars($b['class_day']); ?> · <?php echo htmlspecialchars($b['instructor'] ?? 'Studio'); ?></div>
              </div>
              <div class="booking-time"><?php echo htmlspecialchars($b['class_time']); ?></div>
            </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>

      </div><!-- /right col -->
    </div><!-- /content-grid -->

  </div><!-- /page-content -->
</div><!-- /main-content -->
</div><!-- /dashboard-container -->

<script>
// Live clock
function tick() {
  const d = new Date();
  const h = d.getHours() % 12 || 12;
  const m = String(d.getMinutes()).padStart(2,'0');
  const ampm = d.getHours() >= 12 ? 'PM' : 'AM';
  document.getElementById('live-clock').textContent = h + ':' + m + ' ' + ampm;
}
setInterval(tick, 1000);

// Wellness chart
const ctx = document.getElementById('wellnessChart').getContext('2d');
new Chart(ctx, {
  type: 'line',
  data: {
    labels: ['Week 1','Week 2','Week 3','Week 4','Week 5','Week 6'],
    datasets: [
      {
        label: 'Sessions',
        data: [1, <?php echo max(1, intval($total_bookings * .2)); ?>, <?php echo max(2, intval($total_bookings * .4)); ?>, <?php echo max(2, intval($total_bookings * .6)); ?>, <?php echo max(3, intval($total_bookings * .8)); ?>, <?php echo max($total_bookings, 1); ?>],
        borderColor: '#2D6A5A', backgroundColor: 'rgba(45,106,90,.08)',
        tension: 0.4, fill: true, pointBackgroundColor: '#2D6A5A', pointRadius: 4,
      },
      {
        label: 'Wellness Logs',
        data: [0, <?php echo max(0, intval($wellness_logs * .2)); ?>, <?php echo max(0, intval($wellness_logs * .4)); ?>, <?php echo max(0, intval($wellness_logs * .6)); ?>, <?php echo max(0, intval($wellness_logs * .8)); ?>, <?php echo max($wellness_logs, 0); ?>],
        borderColor: '#D4A853', backgroundColor: 'rgba(212,168,83,.08)',
        tension: 0.4, fill: true, pointBackgroundColor: '#D4A853', pointRadius: 4,
      }
    ]
  },
  options: {
    responsive: true, maintainAspectRatio: false,
    plugins: { legend: { position: 'top', labels: { font: { size: 12 }, boxWidth: 14 } } },
    scales: {
      y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,.05)' }, ticks: { font: { size: 11 } } },
      x: { grid: { display: false }, ticks: { font: { size: 11 } } }
    }
  }
});

// Mobile sidebar
function openSidebar()  { document.getElementById('sidebar').classList.add('open'); document.getElementById('overlay').classList.add('open'); }
function closeSidebar() { document.getElementById('sidebar').classList.remove('open'); document.getElementById('overlay').classList.remove('open'); }
</script>

</body>
</html>
