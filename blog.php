<?php
$page_title = 'ব্লগ — Nlithx';
$page_desc = 'পড়াশোনা, ক্যারিয়ার আর দক্ষতা নিয়ে Nlithx ব্লগের লেখা পড়ুন — ছাত্রদের কাজে লাগে এমন সহজ বাংলায় লেখা।';
$page_canonical_path = '/blog.php';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/content.php';

$posts = sample_blog_posts();
$arrow = '<svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>';
$cal = '<svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>';
?>

<section class="section">
  <div class="container">
    <div class="sec-head">
      <div>
        <h2>Nlithx ব্লগ</h2>
        <p>পড়াশোনা, ক্যারিয়ার আর দক্ষতা নিয়ে লেখা — ছাত্রদের কাজে লাগে এমন সহজ বাংলায়।</p>
      </div>
    </div>
    <div class="sample-note">এই পাতার লেখাগুলো <strong>নমুনা তথ্য</strong> — Nlithx টিমের নমুনা লেখা, আসল প্রকাশিত লেখা নয়।</div>
    <div class="why-grid">
      <?php foreach ($posts as $p): ?>
      <article class="why-card">
        <div style="background:<?= esc($p['thumb']) ?>;height:150px;border-radius:12px;margin-bottom:16px;display:grid;place-items:center;color:#fff;font-weight:700;font-size:15px;"><?= esc($p['category']) ?></div>
        <span class="sample-tag">নমুনা তথ্য</span>
        <h3 style="margin-top:10px;"><?= esc($p['title']) ?></h3>
        <p style="font-size:14px;margin-top:6px;"><?= $cal ?> <?= esc($p['date']) ?> · <?= esc($p['category']) ?></p>
        <p style="text-align:left;margin-top:10px;"><?= esc($p['excerpt']) ?></p>
        <p style="margin-top:14px;"><a class="view-all" href="blog-single.php?id=<?= (int) $p['id'] ?>">পুরো লেখা পড়ুন <?= $arrow ?></a></p>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
