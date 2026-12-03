<?php
/**
 * Nlithx — অ্যাডমিন লগইন।
 * DB থাকলে: users টেবিলে role='admin' মিলিয়ে password_verify() দিয়ে যাচাই।
 * DB না থাকলে (ডেমো মোড): admin@nlithx.local ইমেইলে যেকোনো পাসওয়ার্ডে
 * ডেমো অ্যাডমিন সেশন খুলবে — কিছুই সংরক্ষণ করা হয় না।
 */
require_once __DIR__ . '/includes/auth.php';

if (admin_logged_in()) {
    header('Location: index.php');
    exit;
}

$error = '';
if (isset($_GET['err']) && $_GET['err'] === 'role') {
    $error = 'এই অ্যাকাউন্টের অ্যাডমিন অধিকার নেই।';
}

$db = nlithx_db();
$demo_mode = ($db === null);

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    if ($email === '' || $password === '') {
        $error = 'ইমেইল ও পাসওয়ার্ড — দুটোই দিন।';
    } elseif ($demo_mode) {
        // ডেমো মোড — DB নেই, তাই যাচাই ছাড়াই ডেমো অ্যাডমিন সেশন।
        $_SESSION['nlithx_admin_demo'] = true;
        $_SESSION['nlithx_admin_name'] = 'ডেমো অ্যাডমিন';
        $_SESSION['nlithx_admin_email'] = $email;
        header('Location: index.php');
        exit;
    } else {
        $stmt = $db->prepare('SELECT id, full_name, email, password_hash, role FROM users WHERE email = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $res = $stmt->get_result();
        $user = $res ? $res->fetch_assoc() : null;
        $stmt->close();
        if ($user && $user['role'] === 'admin' && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['nlithx_admin_id'] = (int) $user['id'];
            $_SESSION['nlithx_admin_name'] = $user['full_name'];
            $_SESSION['nlithx_admin_email'] = $user['email'];
            header('Location: index.php');
            exit;
        }
        $error = 'ইমেইল বা পাসওয়ার্ড ভুল হয়েছে, অথবা এই অ্যাকাউন্ট অ্যাডমিন নয়।';
    }
}
?>
<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex, nofollow">
<title>অ্যাডমিন লগইন — Nlithx</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  :root{--slate:#2f3e4d;--indigo:#4f46e5;--violet:#7b5cff;--teal:#14b8a6;--ink:#1e293b;--muted:#64748b;--line:#e2e8f0;--bg:#f1f5f9;--danger:#dc2626;}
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
  .note{border-radius:10px;padding:10px 12px;font-size:14px;margin-bottom:20px;text-align:center;line-height:1.6}
  .note.demo{background:#fef9c3;border:1px solid #fde68a;color:#854d0e}
  .note.warn{background:#fef2f2;border:1px solid #fecaca;color:#991b1b}
  .field{margin-bottom:16px}
  .field label{display:block;font-weight:600;font-size:14px;margin-bottom:6px;color:var(--slate)}
  .field input{width:100%;padding:12px 14px;border:1.5px solid var(--line);border-radius:12px;font:inherit;font-size:15px;color:var(--ink);background:#fff;outline:none}
  .field input:focus{border-color:var(--indigo);box-shadow:0 0 0 3px rgba(79,70,229,.15)}
  .pw-wrap{position:relative}
  .pw-wrap input{padding-right:46px}
  .eye{position:absolute;right:8px;top:50%;transform:translateY(-50%);background:none;border:0;cursor:pointer;color:var(--muted);padding:6px;border-radius:8px;display:grid;place-items:center}
  .eye svg{width:20px;height:20px}
  .btn{width:100%;padding:13px;border:0;border-radius:999px;font:inherit;font-size:16px;font-weight:700;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:9px;background:linear-gradient(135deg,var(--indigo),var(--violet));color:#fff;box-shadow:0 6px 18px rgba(79,70,229,.35)}
  .msg{display:none;border-radius:10px;padding:12px 14px;font-size:14px;line-height:1.6;margin-bottom:16px;background:#fef2f2;border:1px solid #fecaca;color:#991b1b}
  .msg.show{display:block}
  .home-link{margin-top:22px;font-size:14px;color:var(--muted);display:inline-flex;align-items:center;gap:6px}
  .home-link svg{width:16px;height:16px}
  @media (max-width:480px){.card{padding:26px 20px}.card h1{font-size:22px}}
</style>
</head>
<body>
<a class="brand" href="../index.php" aria-label="Nlithx হোম">
  <span class="brand-mark" aria-hidden="true">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="5" cy="6" r="2.4"/><circle cx="19" cy="6" r="2.4"/><circle cx="12" cy="18" r="2.4"/><path d="M7 7.5 10.5 16M17 7.5 13.5 16M7.4 6h9.2"/></svg>
  </span>
  <span class="brand-name">Nlithx</span>
</a>

<main class="card">
  <h1>অ্যাডমিন লগইন</h1>
  <p class="sub">শুধু অ্যাডমিনদের জন্য</p>

  <?php if ($demo_mode): ?>
  <p class="note demo">ডেমো মোড — ডেটাবেজ সংযুক্ত নয়। ডেমো অ্যাডমিন হিসেবে ঢুকে প্যানেলটা দেখা যাবে, তবে কিছুই সংরক্ষণ করা যাবে না।</p>
  <?php else: ?>
  <p class="note warn">প্রথম লগইনের পর সেটিংস থেকে ডিফল্ট পাসওয়ার্ড বদলে নিন। ডিফল্ট পাসওয়ার্ড রেখে সাইট চালাবেন না।</p>
  <?php endif; ?>

  <div class="msg<?= $error !== '' ? ' show' : '' ?>" role="status"><?= $error !== '' ? esc($error) : '' ?></div>

  <form method="post" action="login.php">
    <div class="field">
      <label for="email">অ্যাডমিন ইমেইল</label>
      <input type="email" id="email" name="email" placeholder="admin@nlithx.local" autocomplete="username" required>
    </div>
    <div class="field">
      <label for="password">পাসওয়ার্ড</label>
      <div class="pw-wrap">
        <input type="password" id="password" name="password" placeholder="পাসওয়ার্ড লিখুন" autocomplete="current-password" required>
        <button type="button" class="eye" id="eyeBtn" aria-label="পাসওয়ার্ড দেখুন" aria-pressed="false">
          <svg id="eyeOpen" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
          <svg id="eyeClosed" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c6.5 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3.5 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><path d="m2 2 20 20"/></svg>
        </button>
      </div>
    </div>
    <button type="submit" class="btn">লগইন করুন</button>
  </form>
</main>

<a class="home-link" href="../index.php">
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
  });
})();
</script>
</body>
</html>
