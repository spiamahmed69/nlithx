<?php
// ডেমো রেজিস্ট্রেশন — আসল অ্যাকাউন্ট সিস্টেম এখনো নেই।
// যেকোনো নাম + ইমেইল + পাসওয়ার্ডে ডেমো প্রোফাইল খুলবে; কিছুই সংরক্ষণ করা হয় না।
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/includes/functions.php';
$register_error = '';
if (is_logged_in()) {
    header('Location: profile.php');
    exit;
}
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = (string) ($_POST['password'] ?? '');
    if ($fullname !== '' && $email !== '' && $password !== '') {
        $user = demo_profile();
        $user['name'] = $fullname;
        $user['email'] = $email;
        $_SESSION['nlithx_demo_user'] = $user;
        header('Location: profile.php');
        exit;
    }
    $register_error = 'নাম, ইমেইল ও পাসওয়ার্ড — সবগুলোই দিন।';
}
?>
<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>অ্যাকাউন্ট খুলুন — Nlithx</title>
<meta name="description" content="Nlithx-এ নতুন অ্যাকাউন্ট খুলুন — বাংলাদেশের ছাত্রদের নিজের নেটওয়ার্কে যোগ দিন।">
<link rel="canonical" href="https://spproject.great-site.net/nlithx/register.php">
<meta name="theme-color" content="#2f3e4d">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  :root{--slate:#2f3e4d;--indigo:#4f46e5;--violet:#7b5cff;--teal:#14b8a6;--ink:#1e293b;--muted:#64748b;--line:#e2e8f0;--bg:#f1f5f9;--danger:#dc2626;--google:#db4437;--green:#16a34a;}
  *{box-sizing:border-box;margin:0;padding:0}
  body{font-family:'Hind Siliguri','Inter',system-ui,sans-serif;background:linear-gradient(160deg,#eef2ff 0%,var(--bg) 45%,#e6fffa 100%);color:var(--ink);min-height:100vh;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:32px 16px}
  a{color:var(--indigo);text-decoration:none;font-weight:600}
  a:hover{text-decoration:underline}
  .brand{display:inline-flex;align-items:center;gap:10px;margin-bottom:22px;color:var(--slate)}
  .brand:hover{text-decoration:none}
  .brand-mark{width:40px;height:40px;border-radius:12px;display:grid;place-items:center;background:linear-gradient(135deg,var(--indigo),var(--violet));color:#fff;box-shadow:0 6px 18px rgba(79,70,229,.35)}
  .brand-mark svg{width:24px;height:24px}
  .brand-name{font-family:'Inter',sans-serif;font-size:26px;font-weight:800;letter-spacing:.3px}
  .card{background:#fff;width:100%;max-width:420px;border-radius:20px;box-shadow:0 18px 45px rgba(47,62,77,.14);padding:32px 28px}
  .card h1{font-size:24px;font-weight:700;color:var(--slate);text-align:center}
  .card .sub{text-align:center;color:var(--muted);font-size:15px;margin:8px 0 22px}
  .demo-note{background:#fef9c3;border:1px solid #fde68a;color:#854d0e;border-radius:10px;padding:10px 12px;font-size:14px;margin-bottom:20px;text-align:center}
  .field{margin-bottom:16px}
  .field label{display:block;font-weight:600;font-size:14px;margin-bottom:6px;color:var(--slate)}
  .field input{width:100%;padding:12px 14px;border:1.5px solid var(--line);border-radius:12px;font:inherit;font-size:15px;color:var(--ink);background:#fff;outline:none;transition:border-color .15s,box-shadow .15s}
  .field input:focus{border-color:var(--indigo);box-shadow:0 0 0 3px rgba(79,70,229,.15)}
  .pw-wrap{position:relative}
  .pw-wrap input{padding-right:46px}
  .eye{position:absolute;right:8px;top:50%;transform:translateY(-50%);background:none;border:0;cursor:pointer;color:var(--muted);padding:6px;border-radius:8px;display:grid;place-items:center}
  .eye:hover{color:var(--slate);background:#f1f5f9}
  .eye svg{width:20px;height:20px}
  .rules{list-style:none;margin:-6px 0 16px;display:grid;gap:6px}
  .rules li{display:flex;align-items:center;gap:8px;font-size:14px;color:var(--muted)}
  .rules li .mark{width:20px;height:20px;border-radius:50%;display:grid;place-items:center;flex:none;background:#fee2e2;color:var(--danger)}
  .rules li .mark svg{width:12px;height:12px}
  .rules li.valid{color:var(--green)}
  .rules li.valid .mark{background:#dcfce7;color:var(--green)}
  .btn{width:100%;padding:13px;border:0;border-radius:999px;font:inherit;font-size:16px;font-weight:700;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:9px;transition:transform .1s,box-shadow .15s}
  .btn:active{transform:scale(.98)}
  .btn-primary{background:linear-gradient(135deg,var(--indigo),var(--violet));color:#fff;box-shadow:0 6px 18px rgba(79,70,229,.35)}
  .btn-primary:hover{box-shadow:0 10px 24px rgba(79,70,229,.45)}
  .btn-google{background:var(--google);color:#fff;margin-top:12px;box-shadow:0 6px 16px rgba(219,68,55,.3)}
  .btn-google:hover{box-shadow:0 10px 22px rgba(219,68,55,.4)}
  .btn-google svg{width:20px;height:20px;background:#fff;border-radius:50%;padding:3px}
  .divider{display:flex;align-items:center;gap:12px;color:var(--muted);font-size:13px;margin:20px 0 4px}
  .divider::before,.divider::after{content:"";flex:1;height:1px;background:var(--line)}
  .msg{display:none;border-radius:10px;padding:12px 14px;font-size:14px;line-height:1.6;margin-bottom:16px}
  .msg.show{display:block}
  .msg.info{background:#eef2ff;border:1px solid #c7d2fe;color:#3730a3}
  .switch{text-align:center;margin-top:20px;font-size:15px;color:var(--muted)}
  .home-link{margin-top:22px;font-size:14px;color:var(--muted);display:inline-flex;align-items:center;gap:6px}
  .home-link svg{width:16px;height:16px}
  .home-link:hover{color:var(--slate)}
  @media (max-width:480px){.card{padding:26px 20px}.card h1{font-size:22px}}
</style>
</head>
<body>
<a class="brand" href="index.php" aria-label="Nlithx হোম">
  <span class="brand-mark" aria-hidden="true">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="5" cy="6" r="2.4"/><circle cx="19" cy="6" r="2.4"/><circle cx="12" cy="18" r="2.4"/><path d="M7 7.5 10.5 16M17 7.5 13.5 16M7.4 6h9.2"/></svg>
  </span>
  <span class="brand-name">Nlithx</span>
</a>

<main class="card">
  <h1>অ্যাকাউন্ট খুলুন</h1>
  <p class="sub">Nlithx-এ যোগ দিন — ছাত্রদের নিজের নেটওয়ার্ক</p>
  <p class="demo-note">ডেমো লগইন — আসল অ্যাকাউন্ট সিস্টেম শীঘ্রই আসছে; যেকোনো ইমেইল/পাসওয়ার্ডে ডেমো প্রোফাইল খুলবে।</p>

  <div class="msg info<?= $register_error !== '' ? ' show' : '' ?>" id="formMsg" role="status"><?= $register_error !== '' ? esc($register_error) : '' ?></div>

  <form id="registerForm" method="post" action="register.php" novalidate>
    <div class="field">
      <label for="fullname">পুরো নাম</label>
      <input type="text" id="fullname" name="fullname" placeholder="আপনার পুরো নাম লিখুন" autocomplete="name" required>
    </div>
    <div class="field">
      <label for="email">ইমেইল</label>
      <input type="email" id="email" name="email" placeholder="আপনার ইমেইল লিখুন" autocomplete="email" required>
    </div>
    <div class="field">
      <label for="password">পাসওয়ার্ড</label>
      <div class="pw-wrap">
        <input type="password" id="password" name="password" placeholder="একটি শক্ত পাসওয়ার্ড দিন" autocomplete="new-password" required>
        <button type="button" class="eye" id="eyeBtn" aria-label="পাসওয়ার্ড দেখুন" aria-pressed="false">
          <svg id="eyeOpen" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
          <svg id="eyeClosed" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c6.5 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3.5 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><path d="m2 2 20 20"/></svg>
        </button>
      </div>
    </div>
    <ul class="rules" id="pwRules" aria-live="polite">
      <li id="ruleLength"><span class="mark"><svg class="ic-cross" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg><svg class="ic-tick" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round" style="display:none"><path d="M20 6 9 17l-5-5"/></svg></span>কমপক্ষে ৮ অক্ষর</li>
      <li id="ruleUpper"><span class="mark"><svg class="ic-cross" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg><svg class="ic-tick" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round" style="display:none"><path d="M20 6 9 17l-5-5"/></svg></span>১টি বড় হাতের অক্ষর (A–Z)</li>
      <li id="ruleDigit"><span class="mark"><svg class="ic-cross" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg><svg class="ic-tick" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round" style="display:none"><path d="M20 6 9 17l-5-5"/></svg></span>১টি সংখ্যা (0–9)</li>
    </ul>
    <button type="submit" class="btn btn-primary">অ্যাকাউন্ট খুলুন</button>
  </form>

  <div class="divider">অথবা</div>
  <button type="button" class="btn btn-google" id="googleBtn">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.19-2.27H12v4.51h6.47a5.53 5.53 0 0 1-2.4 3.58v3h3.86c2.26-2.09 3.56-5.17 3.56-8.82Z"/><path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.86-3c-1.08.72-2.45 1.16-4.07 1.16-3.13 0-5.78-2.11-6.73-4.96H1.29v3.09A12 12 0 0 0 12 24Z"/><path fill="#FBBC05" d="M5.27 14.29A7.2 7.2 0 0 1 4.89 12c0-.8.14-1.57.38-2.29V6.62H1.29a12 12 0 0 0 0 10.76l3.98-3.09Z"/><path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42A11.98 11.98 0 0 0 12 0 12 12 0 0 0 1.29 6.62l3.98 3.09C6.22 6.86 8.87 4.75 12 4.75Z"/></svg>
    Google দিয়ে অ্যাকাউন্ট খুলুন
  </button>
  <div class="msg info" id="googleMsg" role="status" style="margin-top:14px;margin-bottom:0"></div>

  <p class="switch">ইতিমধ্যে অ্যাকাউন্ট আছে? <a href="login.php">লগইন করুন</a></p>
</main>

<a class="home-link" href="index.php">
  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
  হোমে ফিরুন
</a>

<script>
(function () {
  var pw = document.getElementById('password');
  var eyeBtn = document.getElementById('eyeBtn');
  var eyeOpen = document.getElementById('eyeOpen');
  var eyeClosed = document.getElementById('eyeClosed');
  eyeBtn.addEventListener('click', function () {
    var show = pw.type === 'password';
    pw.type = show ? 'text' : 'password';
    eyeOpen.style.display = show ? 'none' : '';
    eyeClosed.style.display = show ? '' : 'none';
    eyeBtn.setAttribute('aria-pressed', show ? 'true' : 'false');
    eyeBtn.setAttribute('aria-label', show ? 'পাসওয়ার্ড লুকান' : 'পাসওয়ার্ড দেখুন');
  });

  function setRule(id, ok) {
    var li = document.getElementById(id);
    li.classList.toggle('valid', ok);
    li.querySelector('.ic-cross').style.display = ok ? 'none' : '';
    li.querySelector('.ic-tick').style.display = ok ? '' : 'none';
  }
  pw.addEventListener('input', function () {
    var v = pw.value;
    setRule('ruleLength', v.length >= 8);
    setRule('ruleUpper', /[A-Z]/.test(v));
    setRule('ruleDigit', /[0-9]/.test(v));
  });

  var formMsg = document.getElementById('formMsg');
  document.getElementById('registerForm').addEventListener('submit', function (e) {
    var name = document.getElementById('fullname').value.trim();
    var email = document.getElementById('email').value.trim();
    var v = pw.value;
    var ok = name !== '' && email !== '' && v.length >= 8 && /[A-Z]/.test(v) && /[0-9]/.test(v);
    if (!ok) {
      e.preventDefault();
      formMsg.textContent = 'নাম, ইমেইল দিন আর পাসওয়ার্ডের তিনটি নিয়মই পূরণ করুন।';
      formMsg.classList.add('show');
      formMsg.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }
    // সব ঠিক থাকলে ফর্ম আসলেই POST হবে — সার্ভার ডেমো সেশন বসিয়ে প্রোফাইলে পাঠাবে।
  });

  var googleMsg = document.getElementById('googleMsg');
  document.getElementById('googleBtn').addEventListener('click', function () {
    googleMsg.textContent = 'Google লগইন শীঘ্রই আসছে';
    googleMsg.classList.add('show');
  });
})();
</script>
</body>
</html>
