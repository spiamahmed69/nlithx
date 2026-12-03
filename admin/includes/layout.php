<?php
/**
 * Nlithx — অ্যাডমিন লেআউট: গাঢ় স্লেট সাইডবার + সাদা কনটেন্ট।
 * প্রতিটা অ্যাডমিন পেজ auth.php require করে admin_page_head() দিয়ে শুরু
 * আর admin_page_foot() দিয়ে শেষ করবে।
 */
require_once __DIR__ . '/auth.php';

function admin_nav_items(): array {
    return [
        ['index.php', 'ড্যাশবোর্ড', '<path d="M3 9.5 12 3l9 6.5V20a1 1 0 0 1-1 1h-5v-6h-6v6H4a1 1 0 0 1-1-1Z"/>'],
        ['opportunities.php', 'সুযোগ', '<path d="M20 6 9 17l-5-5"/>'],
        ['blog.php', 'ব্লগ', '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/>'],
        ['team.php', 'টিম', '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>'],
        ['users.php', 'ছাত্র', '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>'],
        ['feedback.php', 'মতামত', '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2Z"/>'],
        ['settings.php', 'সেটিংস', '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1Z"/>'],
    ];
}

function admin_page_head(string $title, string $active): void {
    $cur = basename($_SERVER['SCRIPT_NAME'] ?? '');
    ?>
<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex, nofollow">
<title><?= esc($title) ?> — অ্যাডমিন · Nlithx</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/admin.css">
</head>
<body>
<div class="admin-shell">
  <aside class="admin-sidebar" id="adminSidebar" aria-label="অ্যাডমিন মেনু">
    <a class="admin-brand" href="index.php">
      <span class="admin-brand-mark" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="5" cy="6" r="2.4"/><circle cx="19" cy="6" r="2.4"/><circle cx="12" cy="18" r="2.4"/><path d="M7 7.5 10.5 16M17 7.5 13.5 16M7.4 6h9.2"/></svg>
      </span>
      <span><strong>Nlithx</strong><small>অ্যাডমিন প্যানেল</small></span>
    </a>
    <nav class="admin-nav">
      <?php foreach (admin_nav_items() as [$file, $label, $icon]): ?>
      <a href="<?= esc($file) ?>" class="<?= $active === $file ? 'active' : '' ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><?= $icon ?></svg>
        <?= esc($label) ?>
      </a>
      <?php endforeach; ?>
    </nav>
    <div class="admin-side-foot">
      <a href="../index.php" target="_blank" rel="noopener">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><path d="M15 3h6v6"/><path d="M10 14 21 3"/></svg>
        সাইট দেখুন
      </a>
      <a href="logout.php">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5"/><path d="M21 12H9"/></svg>
        লগআউট
      </a>
    </div>
  </aside>

  <div class="admin-main">
    <header class="admin-topbar">
      <button class="admin-menu-btn" id="adminMenuBtn" aria-label="মেনু খুলুন" aria-expanded="false">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
      </button>
      <h1><?= esc($title) ?></h1>
      <span class="admin-user">
        <span class="avatar <?= esc(avatar_class(admin_display_name())) ?>"><?= esc(avatar_initials(admin_display_name())) ?></span>
        <span><?= esc(admin_display_name()) ?></span>
      </span>
    </header>
    <main class="admin-content">
    <?php if (admin_is_demo()): ?>
      <p class="demo-banner">ডেমো মোড — ডেটাবেজ সংযুক্ত নয়, তাই এখানকার সংখ্যা নমুনা ডেটার আর কিছুই সংরক্ষণ করা যাবে না। লাইভে ডেটাবেজ সংযুক্ত হলে আসল তথ্য দেখাবে।</p>
    <?php endif;
}

function admin_page_foot(): void {
    ?>
    </main>
    <footer class="admin-footer">Nlithx অ্যাডমিন · এই পেজ Google-এ আসে না</footer>
  </div>
</div>
<script>
(function () {
  var btn = document.getElementById('adminMenuBtn');
  var sidebar = document.getElementById('adminSidebar');
  if (!btn || !sidebar) return;
  btn.addEventListener('click', function () {
    var open = sidebar.classList.toggle('open');
    btn.setAttribute('aria-expanded', open ? 'true' : 'false');
  });
  sidebar.addEventListener('click', function (e) {
    if (e.target.closest('a')) sidebar.classList.remove('open');
  });
})();
</script>
</body>
</html>
<?php
}

/** সফল/ভুল বার্তা বাক্স (GET প্যারামিটার থেকে)। */
function admin_flash(): void {
    if (isset($_GET['ok'])) {
        echo '<p class="flash ok">' . esc($_GET['ok']) . '</p>';
    } elseif (isset($_GET['err'])) {
        echo '<p class="flash err">' . esc($_GET['err']) . '</p>';
    }
}
