<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>পাসওয়ার্ড রিসেট — Nlithx</title>
<meta name="description" content="Nlithx অ্যাকাউন্টের পাসওয়ার্ড ভুলে গেলে রিসেট লিংকের অনুরোধ করুন।">
<link rel="canonical" href="https://spproject.great-site.net/nlithx/forgot_password.php">
<meta name="theme-color" content="#2f3e4d">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  :root{--slate:#2f3e4d;--indigo:#4f46e5;--violet:#7b5cff;--teal:#14b8a6;--ink:#1e293b;--muted:#64748b;--line:#e2e8f0;--bg:#f1f5f9;}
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
  .card .sub{text-align:center;color:var(--muted);font-size:15px;margin:8px 0 22px;line-height:1.6}
  .demo-note{background:#fef9c3;border:1px solid #fde68a;color:#854d0e;border-radius:10px;padding:10px 12px;font-size:14px;margin-bottom:20px;text-align:center}
  .field{margin-bottom:18px}
  .field label{display:block;font-weight:600;font-size:14px;margin-bottom:6px;color:var(--slate)}
  .field input{width:100%;padding:12px 14px;border:1.5px solid var(--line);border-radius:12px;font:inherit;font-size:15px;color:var(--ink);background:#fff;outline:none;transition:border-color .15s,box-shadow .15s}
  .field input:focus{border-color:var(--indigo);box-shadow:0 0 0 3px rgba(79,70,229,.15)}
  .btn{width:100%;padding:13px;border:0;border-radius:999px;font:inherit;font-size:16px;font-weight:700;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:9px;transition:transform .1s,box-shadow .15s}
  .btn:active{transform:scale(.98)}
  .btn-primary{background:linear-gradient(135deg,var(--indigo),var(--violet));color:#fff;box-shadow:0 6px 18px rgba(79,70,229,.35)}
  .btn-primary:hover{box-shadow:0 10px 24px rgba(79,70,229,.45)}
  .msg{display:none;border-radius:10px;padding:12px 14px;font-size:14px;line-height:1.6;margin-bottom:16px}
  .msg.show{display:block}
  .msg.success{background:#ecfdf5;border:1px solid #a7f3d0;color:#065f46}
  .msg .back-link{display:inline-block;margin-top:10px;font-weight:700}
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
  <h1>পাসওয়ার্ড ভুলে গেছেন?</h1>
  <p class="sub">আপনার অ্যাকাউন্টের ইমেইল লিখুন — পাসওয়ার্ড রিসেট করার লিংক পাঠানো হবে।</p>
  <p class="demo-note">এটি একটি ডেমো ফর্ম — আসল ইমেইল পাঠানো হয় না।</p>

  <div class="msg success" id="successMsg" role="status">
    <span id="successText"></span>
    <br><a class="back-link" href="login.php">লগইন পেজে ফিরুন</a>
  </div>

  <form id="forgotForm" novalidate>
    <div class="field">
      <label for="email">ইমেইল</label>
      <input type="email" id="email" name="email" placeholder="আপনার ইমেইল লিখুন" autocomplete="email" required>
    </div>
    <button type="submit" class="btn btn-primary">রিসেট লিংক পাঠান</button>
  </form>

  <p class="switch">পাসওয়ার্ড মনে পড়েছে? <a href="login.php">লগইন করুন</a></p>
</main>

<a class="home-link" href="index.php">
  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
  হোমে ফিরুন
</a>

<script>
(function () {
  var form = document.getElementById('forgotForm');
  var msg = document.getElementById('successMsg');
  var text = document.getElementById('successText');
  form.addEventListener('submit', function (e) {
    e.preventDefault();
    text.textContent = 'যদি এই ইমেইলে অ্যাকাউন্ট থাকে, রিসেট লিংক পাঠানো হতো — এটি ডেমো, আসল ইমেইল পাঠানো হয় না';
    msg.classList.add('show');
    form.style.display = 'none';
    msg.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
  });
})();
</script>
</body>
</html>
