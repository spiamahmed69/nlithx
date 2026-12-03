<?php
require_once __DIR__ . '/includes/functions.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$student = null;
foreach (sample_students() as $s) {
    if ($s['id'] === $id) { $student = $s; break; }
}

if ($student) {
    $page_title = $student['name'] . ' — ' . $student['university'] . ' — Nlithx';
    $page_desc = $student['name'] . ' — ' . $student['university'] . ' · ' . $student['dept'] . ' — Nlithx-এ প্রোফাইল দেখুন।';
    $page_canonical_path = '/user.php?id=' . $student['id'];
} else {
    $page_title = 'প্রোফাইলটি পাওয়া যায়নি — Nlithx';
    $page_desc = 'আপনি যে প্রোফাইলটি খুঁজছেন সেটি পাওয়া যায়নি। Nlithx-এর অন্য ছাত্রদের দেখুন।';
    $page_canonical_path = '/explore.php';
}
require_once __DIR__ . '/includes/header.php';

// অবতার ক্লাস অনুযায়ী কভারের গ্রেডিয়েন্ট
$cover_gradients = [
    'av-indigo' => 'linear-gradient(135deg,#6366f1,#8b5cf6)',
    'av-teal' => 'linear-gradient(135deg,#14b8a6,#0ea5e9)',
    'av-violet' => 'linear-gradient(135deg,#8b5cf6,#d946ef)',
    'av-sky' => 'linear-gradient(135deg,#0ea5e9,#6366f1)',
    'av-rose' => 'linear-gradient(135deg,#f43f5e,#f97316)',
    'av-amber' => 'linear-gradient(135deg,#f59e0b,#ef4444)',
];

$pin = '<svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>';
$mail = '<svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>';
$arrow = '<svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>';
?>

<?php if ($student): ?>
<?php $cover = $cover_gradients[avatar_class($student['name'])] ?? 'linear-gradient(135deg,#6366f1,#8b5cf6)'; ?>
<section class="section">
  <div class="container">
    <div style="background:<?= esc($cover) ?>;height:180px;border-radius:16px 16px 0 0;"></div>
    <div style="background:#fff;border:1px solid var(--line);border-top:none;border-radius:0 0 16px 16px;padding:0 28px 28px;box-shadow:var(--shadow);text-align:center;">
      <span class="avatar <?= esc(avatar_class($student['name'])) ?>" style="width:120px;height:120px;font-size:38px;margin:-60px auto 16px;"><?= esc(avatar_initials($student['name'])) ?></span>
      <span class="sample-tag">নমুনা তথ্য</span>
      <h1 style="font-size:clamp(26px,3.6vw,36px);margin:12px 0 6px;"><?= esc($student['name']) ?></h1>
      <p style="font-size:17px;margin-bottom:6px;"><?= esc($student['university']) ?> · <?= esc($student['dept']) ?></p>
      <p style="margin-bottom:20px;"><?= $pin ?> <?= esc($student['location']) ?></p>
      <div class="sample-note" style="text-align:left;">এই প্রোফাইলটি <strong>নমুনা তথ্য</strong> — আসল ছাত্রের তথ্য নয়। ছাত্ররা রেজিস্টার করলে এখানে তাঁদের আসল প্রোফাইল দেখাবে।</div>

      <div style="text-align:left;max-width:640px;margin:0 auto;">
        <h2 style="font-size:20px;margin:24px 0 8px;">নিজের সম্পর্কে</h2>
        <p style="margin-bottom:14px;color:var(--ink);font-size:17px;"><?= esc($student['about']) ?></p>
        <p style="margin-bottom:14px;color:var(--ink);font-size:17px;">Nlithx-এ তিনি নিজের বিষয় আর আগ্রহের ছাত্রদের সঙ্গে যুক্ত হতে চান — একসঙ্গে শিখতে, অভিজ্ঞতা ভাগ করে নিতে আর নতুন সুযোগ খুঁজে পেতে। একই আগ্রহের কেউ থাকলে তাঁর সঙ্গে পরিচিত হওয়া এখান থেকেই শুরু করা যায়।</p>

        <h2 style="font-size:20px;margin:24px 0 10px;">দক্ষতা</h2>
        <span class="chips" style="justify-content:flex-start;margin-bottom:8px;">
          <?php foreach ($student['skills'] as $sk): ?><span class="chip"><?= esc($sk) ?></span><?php endforeach; ?>
        </span>

        <h2 style="font-size:20px;margin:24px 0 10px;">আগ্রহ</h2>
        <span class="chips" style="justify-content:flex-start;margin-bottom:26px;">
          <?php foreach ($student['interests'] as $in): ?><span class="chip teal"><?= esc($in) ?></span><?php endforeach; ?>
        </span>
      </div>

      <a class="btn btn-primary" href="login.php"><?= $mail ?> ইমেইল চাওয়া</a>
      <p style="margin-top:12px;font-size:14px;">ইমেইল ঠিকানা দেখতে আর যোগাযোগ করতে লগইন করতে হবে।</p>
      <div class="center-cta">
        <a class="btn btn-outline" href="explore.php">আরও ছাত্র দেখুন <?= $arrow ?></a>
      </div>
    </div>
  </div>
</section>
<?php else: ?>
<section class="section">
  <div class="container">
    <div class="cta-band">
      <h2>প্রোফাইলটি পাওয়া যায়নি</h2>
      <p>দুঃখিত — আপনি যে প্রোফাইলটি খুঁজছেন সেটি এখানে নেই। লিংকটি ভুল হতে পারে, অথবা প্রোফাইলটি সরিয়ে নেওয়া হয়েছে।</p>
      <div class="cta-btns">
        <a class="btn btn-white" href="explore.php">ছাত্রদের খুঁজুন</a>
        <a class="btn btn-outline" href="index.php">হোমে যান</a>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
