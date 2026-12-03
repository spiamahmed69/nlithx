<?php
$page_title = 'টিম — Nlithx';
$page_desc = 'Nlithx-এর পেছনে যারা কাজ করছেন — টিমের সদস্যদের পরিচয় জানুন।';
$page_canonical_path = '/team.php';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/content.php';

$members = sample_team_members();
?>

<section class="section">
  <div class="container">
    <div class="sec-head">
      <div>
        <h2>আমাদের টিম</h2>
        <p>Nlithx-এর পেছনে যারা কাজ করছেন, তাঁদের পরিচয়।</p>
      </div>
    </div>
    <div class="sample-note">নিচের নাম, পদ ও পরিচয় <strong>নমুনা তথ্য</strong> — আসল টিমের তথ্য নয়। আসল টিমের তথ্য এলে এখানে তা দেখাবে।</div>
    <div class="student-grid">
      <?php foreach ($members as $m): ?>
      <article class="student-card">
        <span class="sample-tag">নমুনা তথ্য</span>
        <span class="avatar <?= esc(avatar_class($m['name'])) ?>"><?= esc(avatar_initials($m['name'])) ?></span>
        <h3><?= esc($m['name']) ?></h3>
        <p class="uni"><?= esc($m['role']) ?></p>
        <p style="font-size:14.5px;text-align:left;"><?= esc($m['bio']) ?></p>
        <span class="chips" style="margin-top:12px;">
          <?php foreach ($m['tags'] as $t): ?><span class="chip"><?= esc($t) ?></span><?php endforeach; ?>
        </span>
      </article>
      <?php endforeach; ?>
    </div>
    <div class="center-cta">
      <a class="btn btn-primary" href="about.php">Nlithx সম্পর্কে জানুন</a>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
