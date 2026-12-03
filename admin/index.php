<?php
/**
 * Nlithx — অ্যাডমিন ড্যাশবোর্ড।
 * ৫ স্ট্যাট কার্ড — সব DB-র আসল COUNT; DB না থাকলে নমুনা ডেটার সংখ্যা
 * "নমুনা তথ্য" লেবেলসহ। কোনো ভুয়া সংখ্যা/গ্রাফ নেই।
 */
require_once __DIR__ . '/includes/layout.php';
admin_require_login();

$db = nlithx_db();
$demo = ($db === null);

// স্ট্যাট: DB থাকলে আসল COUNT, না থাকলে নমুনা ডেটার সংখ্যা।
$counts = [];
if ($db !== null) {
    foreach (['users', 'opportunities', 'blog_posts', 'team_members', 'feedback'] as $t) {
        $counts[$t] = admin_table_count($t) ?? 0;
    }
} else {
    $counts = [
        'users' => count(sample_students()),
        'opportunities' => count(sample_opportunities()),
        'blog_posts' => count(sample_blog_posts()),
        'team_members' => count(sample_team_members()),
        'feedback' => 0,
    ];
}

// সাম্প্রতিক মতামত (DB থাকলে)।
$recent_feedback = [];
if ($db !== null) {
    $res = $db->query('SELECT f.message, f.created_at, u.full_name FROM feedback f LEFT JOIN users u ON u.id = f.user_id ORDER BY f.created_at DESC, f.id DESC LIMIT 5');
    if ($res) {
        while ($row = $res->fetch_assoc()) $recent_feedback[] = $row;
    }
}

// সাম্প্রতিক সুযোগ: DB থাকলে আসল, না থাকলে নমুনা (প্রথম ৫টি)।
$recent_opps = [];
if ($db !== null) {
    $res = $db->query('SELECT id, type, title, organizer, event_date, location, is_sample FROM opportunities ORDER BY id DESC LIMIT 5');
    if ($res) {
        while ($row = $res->fetch_assoc()) $recent_opps[] = $row;
    }
} else {
    foreach (array_slice(sample_opportunities(), 0, 5) as $o) {
        $recent_opps[] = [
            'id' => $o['id'], 'type' => $o['type'], 'title' => $o['title'],
            'organizer' => $o['organizer'], 'event_date' => null, 'location' => $o['location'],
            'is_sample' => 1, 'date_label' => $o['date'],
        ];
    }
}

$stats = [
    ['users', 'মোট ছাত্র', '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>'],
    ['opportunities', 'মোট সুযোগ', '<path d="M20 6 9 17l-5-5"/>'],
    ['blog_posts', 'মোট ব্লগ', '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/>'],
    ['team_members', 'টিম সদস্য', '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>'],
    ['feedback', 'মোট মতামত', '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2Z"/>'],
];

admin_page_head('ড্যাশবোর্ড', 'index.php');
?>
<div class="stat-grid">
  <?php foreach ($stats as [$key, $label, $icon]): ?>
  <div class="stat-card">
    <span class="stat-label">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><?= $icon ?></svg>
      <?= esc($label) ?>
    </span>
    <div class="stat-num"><?= bn_num($counts[$key]) ?></div>
    <span class="stat-note"><?= $demo ? 'নমুনা তথ্য' : 'ডেটাবেজের আসল সংখ্যা' ?></span>
  </div>
  <?php endforeach; ?>
</div>

<div class="grid-2">
  <section class="card">
    <h2>সাম্প্রতিক মতামত</h2>
    <?php if ($demo): ?>
      <p class="empty"><strong>ডেমো মোডে মতামত দেখা যাবে না</strong>ডেটাবেজ সংযুক্ত হলে ব্যবহারকারীদের পাঠানো মতামত এখানে দেখাবে।</p>
    <?php elseif (empty($recent_feedback)): ?>
      <p class="empty"><strong>এখনো কোনো মতামত আসেনি</strong>ব্যবহারকারীরা মতামত পাঠালে এখানে দেখাবে।</p>
    <?php else: ?>
      <?php foreach ($recent_feedback as $f): ?>
      <div class="list-item">
        <strong><?= esc($f['full_name'] ?? 'নামহীন ব্যবহারকারী') ?></strong>
        <p><?= esc($f['message']) ?></p>
        <span class="meta"><?= bn_date($f['created_at']) ?></span>
      </div>
      <?php endforeach; ?>
      <p style="margin-top:12px"><a href="feedback.php">সব মতামত দেখুন</a></p>
    <?php endif; ?>
  </section>

  <section class="card">
    <h2>সাম্প্রতিক সুযোগ</h2>
    <?php if (empty($recent_opps)): ?>
      <p class="empty"><strong>এখনো কোনো সুযোগ যোগ করা হয়নি</strong>নতুন সুযোগ যোগ করলে এখানে দেখাবে।</p>
    <?php else: ?>
      <?php foreach ($recent_opps as $o): ?>
      <div class="list-item">
        <strong><?= esc($o['title']) ?></strong>
        <?php if (!empty($o['is_sample'])): ?> <span class="sample-tag">নমুনা তথ্য</span><?php endif; ?>
        <p><?= esc($o['organizer']) ?> · <?= esc($o['location'] ?? '') ?></p>
        <span class="meta"><?= esc($o['date_label'] ?? bn_date($o['event_date'] ?? null)) ?></span>
      </div>
      <?php endforeach; ?>
      <p style="margin-top:12px"><a href="opportunities.php">সব সুযোগ দেখুন</a></p>
    <?php endif; ?>
  </section>
</div>

<section class="card">
  <h2>দ্রুত কাজ</h2>
  <div class="quick-links">
    <a class="btn btn-primary btn-sm" href="opportunities.php?action=new">নতুন সুযোগ যোগ করুন</a>
    <a class="btn btn-teal btn-sm" href="blog.php?action=new">নতুন ব্লগ লিখুন</a>
    <a class="btn btn-outline btn-sm" href="team.php?action=new">টিমে সদস্য যোগ করুন</a>
    <a class="btn btn-outline btn-sm" href="../index.php" target="_blank" rel="noopener">সাইট দেখুন</a>
  </div>
</section>

<?php admin_page_foot(); ?>
