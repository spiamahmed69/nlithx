<?php
// শেয়ার্ড হেডার — প্রতিটা পাবলিক পেজ এই ফাইল include করবে।
// পেজগুলো আগে $page_title / $page_desc / $page_canonical_path সেট করবে।
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';

$title = ($page_title ?? 'Nlithx — বাংলাদেশের ছাত্রদের নিজের নেটওয়ার্ক');
$desc  = $page_desc ?? 'Nlithx — বাংলাদেশের ছাত্রদের নিজের নেটওয়ার্ক। সহপাঠীদের খুঁজুন, সুযোগ দেখুন, আর পড়াশোনার দরকারি টুল বিনামূল্যে ব্যবহার করুন।';
$canon_path = $page_canonical_path ?? '/';
if ($canon_path === '' || $canon_path === '/index.php') $canon_path = '/';
$canon = SITE_URL . $canon_path;

$jsonld = [
    '@context' => 'https://schema.org',
    '@type' => 'WebSite',
    'name' => 'Nlithx',
    'alternateName' => 'নিলিথক্স',
    'url' => SITE_URL . '/',
    'inLanguage' => 'bn',
    'description' => $desc,
];
$json_flags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
$cur = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
$in_tools = strpos($_SERVER['SCRIPT_NAME'] ?? '', '/tools/') !== false;
$base = $in_tools ? '../' : ''; // tools/ সাবফোল্ডারের পেজ থেকে লিংক ঠিক রাখে
$nav_active = fn($f) => $cur === $f ? 'active' : '';
$is_tools = in_array($cur, ['image-to-pdf.php', 'cgpa-calculator.php', 'target-cgpa-calculator.php', 'ssc-gpa-calculator.php', 'hsc-gpa-calculator.php'], true);
?>
<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= esc($title) ?></title>
<meta name="description" content="<?= esc($desc) ?>">
<link rel="canonical" href="<?= esc($canon) ?>">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Nlithx">
<meta property="og:title" content="<?= esc($title) ?>">
<meta property="og:description" content="<?= esc($desc) ?>">
<meta property="og:url" content="<?= esc($canon) ?>">
<meta name="theme-color" content="#2f3e4d">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= $base ?>assets/css/style.css">
<?php if ($is_tools): ?><link rel="stylesheet" href="<?= $base ?>assets/css/tools.css">
<?php endif; ?>
<script type="application/ld+json"><?= json_encode($jsonld, $json_flags) ?></script>
</head>
<body>
<header class="site-header">
  <div class="container header-inner">
    <a class="brand" href="<?= $base ?>index.php" aria-label="Nlithx হোম">
      <span class="brand-mark" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="5" cy="6" r="2.4"/><circle cx="19" cy="6" r="2.4"/><circle cx="12" cy="18" r="2.4"/><path d="M7 7.5 10.5 16M17 7.5 13.5 16M7.4 6h9.2"/></svg>
      </span>
      <span class="brand-name">Nlithx</span>
    </a>
    <button class="nav-toggle" id="navToggle" aria-label="মেনু খুলুন" aria-expanded="false">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
    </button>
    <nav class="main-nav" id="mainNav" aria-label="প্রধান মেনু">
      <a href="<?= $base ?>index.php" class="<?= $nav_active('index.php') ?>">হোম</a>
      <a href="<?= $base ?>explore.php" class="<?= $nav_active('explore.php') ?>">এক্সপ্লোর</a>
      <div class="nav-drop">
        <button class="nav-drop-btn <?= $is_tools ? 'active' : '' ?>" id="toolsDropBtn" aria-expanded="false" aria-haspopup="true">
          টুলস
          <svg class="ic-xs" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
        </button>
        <div class="nav-drop-menu" id="toolsDropMenu">
          <a href="<?= $base ?>tools/image-to-pdf.php">ছবি থেকে PDF</a>
          <a href="<?= $base ?>tools/cgpa-calculator.php">CGPA ক্যালকুলেটর</a>
          <a href="<?= $base ?>tools/target-cgpa-calculator.php">টার্গেট CGPA ক্যালকুলেটর</a>
          <a href="<?= $base ?>tools/ssc-gpa-calculator.php">SSC GPA ক্যালকুলেটর</a>
          <a href="<?= $base ?>tools/hsc-gpa-calculator.php">HSC GPA ক্যালকুলেটর</a>
        </div>
      </div>
      <a href="<?= $base ?>opportunity.php" class="<?= $nav_active('opportunity.php') ?>">সুযোগ</a>
      <a href="<?= $base ?>blog.php" class="<?= $nav_active('blog.php') ?>">ব্লগ</a>
      <a href="<?= $base ?>about.php" class="<?= $nav_active('about.php') ?>">আমাদের সম্পর্কে</a>
    </nav>
    <div class="header-actions">
      <?php if (is_logged_in()): $demo_user = current_demo_user(); ?>
      <a href="<?= $base ?>profile.php" class="avatar <?= esc(avatar_class($demo_user['name'])) ?>" style="width:42px;height:42px;font-size:16px;margin:0;border-width:2px;text-decoration:none" title="<?= esc($demo_user['name']) ?>" aria-label="আমার প্রোফাইল"><?= esc(avatar_initials($demo_user['name'])) ?></a>
      <?php else: ?>
      <a class="btn btn-login" href="<?= $base ?>login.php">লগইন</a>
      <a class="btn btn-primary btn-sm" href="<?= $base ?>register.php">রেজিস্টার</a>
      <?php endif; ?>
    </div>
  </div>
</header>
<main>
