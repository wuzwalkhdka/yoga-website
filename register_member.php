<?php
session_start();
include 'db.php';

$success_message = '';
$error_message   = '';

if (isset($_POST['register'])) {
    $fullname = trim($_POST['fullname'] ?? '');
    $email    = trim($_POST['email']    ?? '');
    $phone    = trim($_POST['phone']    ?? '');
    $plan     = $_POST['plan']          ?? '';
    $goals    = trim($_POST['goals']    ?? '');
    $password = $_POST['password']      ?? '';

    if (!$fullname || !$email || !$phone || !$plan || !$password) {
        $error_message = "Please fill in all required fields.";
    } elseif (strlen($password) < 8) {
        $error_message = "Password must be at least 8 characters.";
    } else {
        try {
            $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
            $check->execute([$email]);

            if ($check->rowCount() > 0) {
                $error_message = "This email is already registered. <a href='login.php'>Login instead?</a>";
            } else {
                $stmt = $conn->prepare("INSERT INTO users (fullname, email, phone, plan, goals, password, role) VALUES (?, ?, ?, ?, ?, ?, 'member')");
                $stmt->execute([$fullname, $email, $phone, $plan, $goals, password_hash($password, PASSWORD_BCRYPT)]);
                $success_message = $fullname;
            }
        } catch (PDOException $e) {
            $error_message = "Registration failed. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Join Yoga Studio — Begin Your Journey</title>
<style>
/* ── Reset ── */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
:root {
  --primary: #2D6A5A; --primary-dark: #1E4D41; --primary-light: #3D8B73;
  --accent: #A8D5BA; --accent-soft: #EBF5EF;
  --gold: #D4A853; --gold-soft: #FDF3E0;
  --bg: #F0F5F2;
  --surface: #FFFFFF; --surface-2: #F5F8F6;
  --border: #DDE8E2; --border-focus: #2D6A5A;
  --text: #1A2E28; --text-2: #4A6358; --text-3: #7A9589;
  --red: #C0392B; --red-soft: #FDEAEA;
  --green: #27AE60; --green-soft: #E6F4ED;
  --radius: 12px; --radius-lg: 20px;
  --shadow: 0 4px 24px rgba(0,0,0,.10);
  --transition: all .22s ease;
}
html, body { min-height: 100vh; font-family: 'Segoe UI', system-ui, sans-serif;
  background: var(--bg); color: var(--text); -webkit-font-smoothing: antialiased; }

/* ── Nav ── */
.site-nav {
  background: var(--surface); border-bottom: 1px solid var(--border);
  padding: 0 40px; display: flex; align-items: center; justify-content: space-between;
  height: 60px; position: sticky; top: 0; z-index: 50; box-shadow: 0 1px 8px rgba(0,0,0,.06);
}
.nav-logo { font-size: 18px; font-weight: 800; color: var(--primary); letter-spacing: -.5px; }
.nav-logo span { color: var(--gold); }
.nav-links-bar a { font-size: 13px; color: var(--text-2); margin-left: 20px; font-weight: 500; transition: var(--transition); }
.nav-links-bar a:hover { color: var(--primary); }
.nav-links-bar a.cta { background: var(--primary); color: #fff; padding: 7px 16px; border-radius: 8px; }
.nav-links-bar a.cta:hover { background: var(--primary-dark); }

/* ── Hero ── */
.page-hero {
  background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 60%, var(--primary-light) 100%);
  padding: 48px 40px 0; text-align: center; position: relative; overflow: hidden;
}
.page-hero::before {
  content: ''; position: absolute; inset: 0;
  background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.04'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
}
.hero-text { position: relative; }
.hero-text h1 { font-size: 32px; font-weight: 800; color: #fff; line-height: 1.2; margin-bottom: 10px; }
.hero-text p  { font-size: 15px; color: rgba(255,255,255,.75); margin-bottom: 32px; }
.hero-steps { display: flex; justify-content: center; gap: 0; position: relative; }
.step-indicator {
  display: flex; align-items: center; gap: 10px; padding: 10px 20px;
  background: rgba(255,255,255,.1); border-radius: 30px 0 0 0;
  border: 1px solid rgba(255,255,255,.15); cursor: pointer; position: relative;
}
.step-indicator:first-child { border-radius: 30px 0 0 0; }
.step-indicator:last-child  { border-radius: 0 30px 0 0; border-left: none; }
.step-indicator:not(:last-child):not(:first-child) { border-left: none; }
.step-indicator.active { background: rgba(255,255,255,.2); }
.step-indicator.done   { background: rgba(168,213,186,.2); }
.step-num { width: 26px; height: 26px; border-radius: 50%; background: rgba(255,255,255,.2); color: #fff; font-size: 12px; font-weight: 700; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.step-indicator.active .step-num { background: #fff; color: var(--primary); }
.step-indicator.done .step-num { background: var(--accent); color: var(--primary-dark); }
.step-label { font-size: 12px; color: rgba(255,255,255,.8); font-weight: 500; white-space: nowrap; }
.step-indicator.active .step-label { color: #fff; font-weight: 700; }

/* ── Form wrapper ── */
.form-wrapper {
  max-width: 640px; margin: -2px auto 48px; padding: 36px 40px;
  background: var(--surface); border-radius: 0 0 var(--radius-lg) var(--radius-lg);
  box-shadow: var(--shadow); border: 1px solid var(--border); border-top: none;
}

/* ── Alert ── */
.alert { padding: 13px 16px; border-radius: var(--radius); margin-bottom: 20px; font-size: 13.5px; font-weight: 500; display: flex; align-items: flex-start; gap: 10px; }
.alert-error   { background: var(--red-soft); color: var(--red); border: 1px solid #f5c0c0; }
.alert-success { background: var(--green-soft); color: var(--primary-dark); border: 1px solid #b2dfc4; }
.alert a { color: inherit; font-weight: 700; }

/* ── Steps ── */
.form-step { display: none; }
.form-step.active { display: block; animation: fadeInUp .3s ease; }
@keyframes fadeInUp { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: translateY(0); } }

.step-heading { font-size: 20px; font-weight: 800; color: var(--text); margin-bottom: 4px; }
.step-subtext { font-size: 13px; color: var(--text-3); margin-bottom: 24px; }

/* ── Form fields ── */
.form-group { margin-bottom: 18px; }
.form-group label { display: block; font-size: 13px; font-weight: 600; color: var(--text-2); margin-bottom: 7px; }
.input-wrap { position: relative; }
.input-wrap i { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: var(--text-3); font-size: 15px; pointer-events: none; }
.input-wrap input,
.input-wrap select,
.input-wrap textarea { width: 100%; padding: 11px 14px 11px 40px; border: 1.5px solid var(--border); border-radius: var(--radius); font-size: 14px; color: var(--text); background: var(--surface); transition: var(--transition); font-family: inherit; }
.input-wrap input:focus,
.input-wrap select:focus { outline: none; border-color: var(--border-focus); box-shadow: 0 0 0 3px rgba(45,106,90,.1); }
.input-wrap input.error { border-color: var(--red); }
.input-wrap input.valid { border-color: var(--green); }
.field-error { font-size: 12px; color: var(--red); margin-top: 5px; display: none; }
.field-error.show { display: block; }
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

/* ── Plan cards ── */
.plan-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 20px; }
.plan-card {
  border: 2px solid var(--border); border-radius: var(--radius); padding: 16px;
  cursor: pointer; transition: var(--transition); position: relative; overflow: hidden;
}
.plan-card:hover { border-color: var(--primary); background: var(--accent-soft); }
.plan-card.selected { border-color: var(--primary); background: var(--accent-soft); }
.plan-card input[type=radio] { position: absolute; opacity: 0; pointer-events: none; }
.plan-card .plan-check { position: absolute; top: 12px; right: 12px; width: 20px; height: 20px; border-radius: 50%; border: 2px solid var(--border); display: flex; align-items: center; justify-content: center; transition: var(--transition); }
.plan-card.selected .plan-check { background: var(--primary); border-color: var(--primary); }
.plan-card.selected .plan-check::after { content: '✓'; color: #fff; font-size: 11px; font-weight: 700; }
.plan-icon { font-size: 24px; margin-bottom: 8px; }
.plan-name { font-size: 14px; font-weight: 700; color: var(--text); }
.plan-price { font-size: 20px; font-weight: 800; color: var(--primary); margin: 4px 0; }
.plan-price span { font-size: 12px; font-weight: 500; color: var(--text-3); }
.plan-desc { font-size: 11.5px; color: var(--text-3); line-height: 1.5; }
.plan-card.popular::before { content: 'Most popular'; position: absolute; top: 0; left: 0; background: var(--gold); color: var(--primary-dark); font-size: 10px; font-weight: 700; padding: 3px 10px; border-radius: 0 0 8px 0; }

/* ── Password strength ── */
.pw-wrap { position: relative; }
.pw-toggle { position: absolute; right: 13px; top: 50%; transform: translateY(-50%); cursor: pointer; color: var(--text-3); font-size: 15px; background: none; border: none; }
.strength-bar { height: 4px; border-radius: 4px; background: var(--border); margin-top: 8px; overflow: hidden; }
.strength-fill { height: 100%; width: 0; border-radius: 4px; transition: all .4s ease; }
.strength-label { font-size: 11px; color: var(--text-3); margin-top: 4px; }

/* ── Navigation buttons ── */
.step-nav { display: flex; justify-content: space-between; align-items: center; margin-top: 24px; }
.btn {
  display: inline-flex; align-items: center; justify-content: center; gap: 8px;
  padding: 12px 24px; border-radius: var(--radius); font-size: 14px; font-weight: 700;
  border: none; cursor: pointer; transition: var(--transition); text-decoration: none;
}
.btn-primary  { background: var(--primary); color: #fff; }
.btn-primary:hover  { background: var(--primary-dark); transform: translateY(-1px); box-shadow: 0 4px 16px rgba(45,106,90,.35); }
.btn-secondary{ background: var(--surface-2); color: var(--text-2); border: 1.5px solid var(--border); }
.btn-secondary:hover { background: var(--border); }
.btn-full { width: 100%; }
.btn i { font-size: 13px; }

/* ── Success screen ── */
.success-screen { text-align: center; padding: 20px 0; }
.success-icon { width: 80px; height: 80px; border-radius: 50%; background: var(--green-soft); display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; }
.success-icon i { font-size: 36px; color: var(--green); }
.success-screen h2 { font-size: 24px; font-weight: 800; color: var(--text); margin-bottom: 8px; }
.success-screen p { font-size: 14px; color: var(--text-3); margin-bottom: 28px; }

/* ── Already member ── */
.already-member { text-align: center; margin-top: 20px; font-size: 13px; color: var(--text-3); }
.already-member a { color: var(--primary); font-weight: 700; }

/* ── Trust badges ── */
.trust-bar { display: flex; justify-content: center; gap: 24px; padding: 28px 40px; background: var(--surface); border-top: 1px solid var(--border); }
.trust-item { display: flex; align-items: center; gap: 8px; font-size: 13px; color: var(--text-3); }
.trust-item i { font-size: 18px; color: var(--primary); }

/* ── Footer ── */
.site-footer { text-align: center; padding: 20px; font-size: 12px; color: var(--text-3); border-top: 1px solid var(--border); background: var(--surface); }
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<!-- Navbar -->
<nav class="site-nav">
  <div class="nav-logo">Yoga<span>Studio</span></div>
  <div class="nav-links-bar">
    <a href="index.html">Home</a>
    <a href="about.html">About</a>
    <a href="schedule.html">Schedule</a>
    <a href="membership_plans.html">Plans</a>
    <a href="login.php" class="cta">Login</a>
  </div>
</nav>

<?php if ($success_message): ?>
<!-- ── SUCCESS SCREEN ── -->
<div style="max-width:640px;margin:60px auto;padding:0 20px;">
  <div style="background:#fff;border-radius:20px;padding:48px 40px;text-align:center;box-shadow:0 4px 24px rgba(0,0,0,.1);border:1px solid #DDE8E2;">
    <div class="success-icon"><i class="fas fa-check"></i></div>
    <h2 style="font-size:26px;font-weight:800;color:#1A2E28;margin-bottom:8px;">Welcome, <?php echo htmlspecialchars($success_message); ?>! 🌿</h2>
    <p style="font-size:15px;color:#7A9589;margin-bottom:32px;line-height:1.6;">Your yoga journey begins now. Your account has been created successfully.</p>
    <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
      <a href="login.php" class="btn btn-primary"><i class="fas fa-sign-in-alt"></i> Go to Login</a>
      <a href="index.html" class="btn btn-secondary"><i class="fas fa-home"></i> Back to Home</a>
    </div>
  </div>
</div>

<?php else: ?>
<!-- ── REGISTRATION FORM ── -->

<!-- Hero with step indicators -->
<div class="page-hero">
  <div class="hero-text">
    <h1>Begin Your Yoga Journey</h1>
    <p>Join thousands of members living healthier, more balanced lives.</p>
  </div>
  <div class="hero-steps">
    <div class="step-indicator active" id="si-1">
      <div class="step-num">1</div>
      <div class="step-label">Personal Info</div>
    </div>
    <div class="step-indicator" id="si-2">
      <div class="step-num">2</div>
      <div class="step-label">Choose Plan</div>
    </div>
    <div class="step-indicator" id="si-3">
      <div class="step-num">3</div>
      <div class="step-label">Set Password</div>
    </div>
  </div>
</div>

<div class="form-wrapper">

  <?php if ($error_message): ?>
  <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i>
    <span><?php echo $error_message; ?></span>
  </div>
  <?php endif; ?>

  <form method="POST" id="registerForm" novalidate>

    <!-- ── STEP 1: Personal Info ── -->
    <div class="form-step active" id="step-1">
      <div class="step-heading">Tell us about yourself</div>
      <div class="step-subtext">We'll use this to personalise your experience.</div>

      <div class="form-row">
        <div class="form-group">
          <label>Full Name <span style="color:red">*</span></label>
          <div class="input-wrap">
            <i class="fas fa-user"></i>
            <input type="text" name="fullname" id="fullname" placeholder="Jane Doe" required value="<?php echo htmlspecialchars($_POST['fullname'] ?? '') ?>">
          </div>
          <div class="field-error" id="err-fullname">Please enter your full name.</div>
        </div>
        <div class="form-group">
          <label>Phone Number <span style="color:red">*</span></label>
          <div class="input-wrap">
            <i class="fas fa-phone"></i>
            <input type="tel" name="phone" id="phone" placeholder="+61 400 000 000" required value="<?php echo htmlspecialchars($_POST['phone'] ?? '') ?>">
          </div>
          <div class="field-error" id="err-phone">Please enter your phone number.</div>
        </div>
      </div>

      <div class="form-group">
        <label>Email Address <span style="color:red">*</span></label>
        <div class="input-wrap">
          <i class="fas fa-envelope"></i>
          <input type="email" name="email" id="email" placeholder="you@example.com" required value="<?php echo htmlspecialchars($_POST['email'] ?? '') ?>">
        </div>
        <div class="field-error" id="err-email">Please enter a valid email address.</div>
      </div>

      <div class="form-group">
        <label>Your Yoga Goals <span style="color:#7A9589;font-weight:400">(optional)</span></label>
        <div class="input-wrap">
          <i class="fas fa-bullseye" style="top:16px;transform:none;"></i>
          <textarea name="goals" placeholder="Improve flexibility, reduce stress, build strength..." style="padding-left:40px;min-height:80px;"><?php echo htmlspecialchars($_POST['goals'] ?? '') ?></textarea>
        </div>
      </div>

      <div class="step-nav">
        <span></span>
        <button type="button" class="btn btn-primary" onclick="goStep(2)">Continue <i class="fas fa-arrow-right"></i></button>
      </div>
    </div>

    <!-- ── STEP 2: Plan Selection ── -->
    <div class="form-step" id="step-2">
      <div class="step-heading">Choose your plan</div>
      <div class="step-subtext">All plans include unlimited access to our studio facilities.</div>

      <div class="plan-grid">
        <label class="plan-card" id="plan-basic" onclick="selectPlan('basic', this)">
          <input type="radio" name="plan" value="basic" <?php echo (($_POST['plan']??'') === 'basic' ? 'checked':'') ?>>
          <div class="plan-check"></div>
          <div class="plan-icon">🌿</div>
          <div class="plan-name">Basic</div>
          <div class="plan-price">$29<span>/mo</span></div>
          <div class="plan-desc">Yoga class access, online resources, community forum</div>
        </label>

        <label class="plan-card popular" id="plan-standard" onclick="selectPlan('standard', this)">
          <input type="radio" name="plan" value="standard" <?php echo (($_POST['plan']??'') === 'standard' ? 'checked':'') ?>>
          <div class="plan-check"></div>
          <div class="plan-icon">🧘</div>
          <div class="plan-name">Standard</div>
          <div class="plan-price">$49<span>/mo</span></div>
          <div class="plan-desc">Yoga + group sessions, wellness tracking, priority booking</div>
        </label>

        <label class="plan-card" id="plan-premium" onclick="selectPlan('premium', this)">
          <input type="radio" name="plan" value="premium" <?php echo (($_POST['plan']??'') === 'premium' ? 'checked':'') ?>>
          <div class="plan-check"></div>
          <div class="plan-icon">✨</div>
          <div class="plan-name">Premium</div>
          <div class="plan-price">$79<span>/mo</span></div>
          <div class="plan-desc">All access + personal instructor guidance & nutrition plan</div>
        </label>

        <label class="plan-card" id="plan-student" onclick="selectPlan('student', this)">
          <input type="radio" name="plan" value="student" <?php echo (($_POST['plan']??'') === 'student' ? 'checked':'') ?>>
          <div class="plan-check"></div>
          <div class="plan-icon">🎓</div>
          <div class="plan-name">Student</div>
          <div class="plan-price">$19<span>/mo</span></div>
          <div class="plan-desc">Valid student ID required. Yoga access + group sessions</div>
        </label>
      </div>

      <div class="field-error" id="err-plan" style="margin-bottom:10px;">Please select a membership plan.</div>

      <div class="step-nav">
        <button type="button" class="btn btn-secondary" onclick="goStep(1)"><i class="fas fa-arrow-left"></i> Back</button>
        <button type="button" class="btn btn-primary" onclick="goStep(3)">Continue <i class="fas fa-arrow-right"></i></button>
      </div>
    </div>

    <!-- ── STEP 3: Password & Submit ── -->
    <div class="form-step" id="step-3">
      <div class="step-heading">Secure your account</div>
      <div class="step-subtext">Create a strong password to protect your membership.</div>

      <div class="form-group">
        <label>Password <span style="color:red">*</span></label>
        <div class="input-wrap pw-wrap">
          <i class="fas fa-lock"></i>
          <input type="password" name="password" id="password" placeholder="At least 8 characters" required oninput="checkStrength(this.value)">
          <button type="button" class="pw-toggle" onclick="togglePw('password',this)"><i class="fas fa-eye"></i></button>
        </div>
        <div class="strength-bar"><div class="strength-fill" id="strength-fill"></div></div>
        <div class="strength-label" id="strength-label">Enter a password</div>
        <div class="field-error" id="err-password">Password must be at least 8 characters.</div>
      </div>

      <div class="form-group">
        <label>Confirm Password <span style="color:red">*</span></label>
        <div class="input-wrap pw-wrap">
          <i class="fas fa-lock"></i>
          <input type="password" id="confirm_password" placeholder="Re-enter password">
          <button type="button" class="pw-toggle" onclick="togglePw('confirm_password',this)"><i class="fas fa-eye"></i></button>
        </div>
        <div class="field-error" id="err-confirm">Passwords do not match.</div>
      </div>

      <!-- Summary -->
      <div style="background:#F5F8F6;border:1px solid #DDE8E2;border-radius:12px;padding:16px;margin-bottom:20px;" id="summary-box">
        <div style="font-size:13px;font-weight:700;color:#2D6A5A;margin-bottom:10px;">Registration Summary</div>
        <div style="font-size:13px;color:#4A6358;" id="summary-content">Complete the previous steps to see your summary.</div>
      </div>

      <div class="step-nav">
        <button type="button" class="btn btn-secondary" onclick="goStep(2)"><i class="fas fa-arrow-left"></i> Back</button>
        <button type="submit" name="register" class="btn btn-primary btn-full" style="flex:1;margin-left:12px;" id="submit-btn">
          <i class="fas fa-user-plus"></i> Create My Account
        </button>
      </div>
    </div>

  </form>

  <div class="already-member">
    Already a member? <a href="login.php">Sign in here</a>
  </div>
</div>

<div class="trust-bar">
  <div class="trust-item"><i class="fas fa-shield-alt"></i> Secure & Private</div>
  <div class="trust-item"><i class="fas fa-undo"></i> Cancel Anytime</div>
  <div class="trust-item"><i class="fas fa-star"></i> 500+ Happy Members</div>
  <div class="trust-item"><i class="fas fa-headset"></i> 7-day Support</div>
</div>

<?php endif; ?>

<footer class="site-footer">&copy; <?php echo date('Y'); ?> Yoga Studio. All rights reserved.</footer>

<script>
let currentStep = 1;
const PLAN_NAMES = { basic:'🌿 Basic – $29/mo', standard:'🧘 Standard – $49/mo', premium:'✨ Premium – $79/mo', student:'🎓 Student – $19/mo' };

function goStep(n) {
  if (n > currentStep && !validateStep(currentStep)) return;
  document.getElementById('step-' + currentStep).classList.remove('active');
  ['si-1','si-2','si-3'].forEach((id,i) => {
    const el = document.getElementById(id);
    el.classList.remove('active','done');
    if (i+1 === n) el.classList.add('active');
    else if (i+1 < n) el.classList.add('done');
  });
  document.getElementById('step-' + n).classList.add('active');
  currentStep = n;
  if (n === 3) updateSummary();
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

function validateStep(step) {
  if (step === 1) {
    let ok = true;
    const fn = document.getElementById('fullname');
    const em = document.getElementById('email');
    const ph = document.getElementById('phone');
    if (!fn.value.trim())                           { showErr('err-fullname', true); fn.classList.add('error'); ok=false; }
    else                                             { showErr('err-fullname', false); fn.classList.remove('error'); }
    if (!em.value.trim() || !em.value.includes('@')){ showErr('err-email', true);    em.classList.add('error'); ok=false; }
    else                                             { showErr('err-email', false);    em.classList.remove('error'); }
    if (!ph.value.trim())                           { showErr('err-phone', true);    ph.classList.add('error'); ok=false; }
    else                                             { showErr('err-phone', false);    ph.classList.remove('error'); }
    return ok;
  }
  if (step === 2) {
    const sel = document.querySelector('input[name=plan]:checked');
    if (!sel) { showErr('err-plan', true); return false; }
    showErr('err-plan', false); return true;
  }
  return true;
}

function showErr(id, show) {
  const el = document.getElementById(id);
  if (el) el.classList.toggle('show', show);
}

function selectPlan(val, el) {
  document.querySelectorAll('.plan-card').forEach(c => c.classList.remove('selected'));
  el.classList.add('selected');
  el.querySelector('input').checked = true;
  showErr('err-plan', false);
}

// Pre-select if PHP re-filled
(function() {
  const checked = document.querySelector('input[name=plan]:checked');
  if (checked) {
    const label = checked.closest('.plan-card');
    if (label) label.classList.add('selected');
  }
})();

function togglePw(id, btn) {
  const inp = document.getElementById(id);
  const icon = btn.querySelector('i');
  if (inp.type === 'password') { inp.type = 'text';     icon.className = 'fas fa-eye-slash'; }
  else                          { inp.type = 'password'; icon.className = 'fas fa-eye'; }
}

function checkStrength(pw) {
  const fill  = document.getElementById('strength-fill');
  const label = document.getElementById('strength-label');
  let score = 0;
  if (pw.length >= 8)             score++;
  if (/[A-Z]/.test(pw))          score++;
  if (/[0-9]/.test(pw))          score++;
  if (/[^A-Za-z0-9]/.test(pw))   score++;
  const levels = [
    { w:'0%',    color:'transparent', text: 'Enter a password' },
    { w:'25%',   color:'#E74C3C',     text: 'Weak password' },
    { w:'50%',   color:'#E67E22',     text: 'Fair password' },
    { w:'75%',   color:'#F1C40F',     text: 'Good password' },
    { w:'100%',  color:'#27AE60',     text: 'Strong password ✓' },
  ];
  const l = levels[score];
  fill.style.width = l.w; fill.style.background = l.color; label.textContent = l.text;
  label.style.color = l.color;
}

function updateSummary() {
  const name  = document.getElementById('fullname').value;
  const email = document.getElementById('email').value;
  const plan  = document.querySelector('input[name=plan]:checked');
  document.getElementById('summary-content').innerHTML =
    `<div style="display:grid;grid-template-columns:1fr 1fr;gap:6px;">
       <span style="color:#7A9589;">Name:</span><strong>${name}</strong>
       <span style="color:#7A9589;">Email:</span><strong>${email}</strong>
       <span style="color:#7A9589;">Plan:</span><strong>${plan ? PLAN_NAMES[plan.value] : '—'}</strong>
     </div>`;
}

// Final validation before submit
document.getElementById('registerForm').addEventListener('submit', function(e) {
  const pw  = document.getElementById('password').value;
  const cpw = document.getElementById('confirm_password').value;
  let ok = true;
  if (pw.length < 8) { showErr('err-password', true); ok = false; }
  else                { showErr('err-password', false); }
  if (pw !== cpw)     { showErr('err-confirm', true);   ok = false; }
  else                { showErr('err-confirm', false); }
  if (!ok) e.preventDefault();
});

// Show loading on submit
document.getElementById('submit-btn').addEventListener('click', function() {
  setTimeout(() => { if(document.getElementById('password').value.length >= 8) { this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creating account...'; this.disabled = true; } }, 100);
});

// If PHP returned with error, jump to right step
<?php if ($error_message): ?>
document.addEventListener('DOMContentLoaded', () => { });
<?php endif; ?>
</script>
</body>
</html>
