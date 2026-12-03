<?php
require_once __DIR__ . '/includes/content.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$post = $id > 0 ? sample_blog_post($id) : null;

if ($post) {
    $page_title = $post['title'] . ' — Nlithx ব্লগ';
    $page_desc = $post['excerpt'];
    $page_canonical_path = '/blog-single.php?id=' . $post['id'];
} else {
    $page_title = 'লেখাটি পাওয়া যায়নি — Nlithx ব্লগ';
    $page_desc = 'আপনি যে লেখাটি খুঁজছেন সেটি পাওয়া যায়নি। Nlithx ব্লগের অন্য লেখাগুলো দেখুন।';
    $page_canonical_path = '/blog.php';
}
require_once __DIR__ . '/includes/header.php';

$arrow = '<svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>';
$cal = '<svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>';
?>

<?php if ($post): ?>
<section class="section">
  <div class="container">
    <span class="sample-tag">নমুনা তথ্য</span>
    <h1 style="font-size:clamp(26px,3.6vw,38px);margin:14px 0 8px;"><?= esc($post['title']) ?></h1>
    <p style="margin-bottom:24px;"><?= $cal ?> <?= esc($post['date']) ?> · <?= esc($post['category']) ?> · Nlithx ব্লগ</p>
    <div style="background:<?= esc($post['thumb']) ?>;height:220px;border-radius:16px;margin-bottom:28px;display:grid;place-items:center;color:#fff;font-weight:700;font-size:18px;"><?= esc($post['category']) ?></div>
    <div class="sample-note">এই লেখাটি <strong>নমুনা তথ্য</strong> — Nlithx টিমের নমুনা লেখা, আসল প্রকাশিত লেখা নয়।</div>
    <?php foreach ($post['body'] as $para): ?>
    <p style="margin-bottom:16px;color:var(--ink);font-size:17px;"><?= esc($para) ?></p>
    <?php endforeach; ?>
    <div class="center-cta">
      <a class="btn btn-primary" href="blog.php">সব লেখা দেখুন <?= $arrow ?></a>
    </div>
  </div>
</section>
<?php else: ?>
<section class="section">
  <div class="container">
    <div class="cta-band">
      <h2>লেখাটি পাওয়া যায়নি</h2>
      <p>দুঃখিত — আপনি যে লেখাটি খুঁজছেন সেটি এখানে নেই। লিংকটি ভুল হতে পারে, অথবা লেখাটি সরিয়ে নেওয়া হয়েছে।</p>
      <div class="cta-btns">
        <a class="btn btn-white" href="blog.php">ব্লগে ফিরে যান</a>
        <a class="btn btn-outline" href="index.php">হোমে যান</a>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
