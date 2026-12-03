<?php
$page_title = 'সুযোগ — Nlithx';
$page_desc = 'Nlithx-এ প্রতিযোগিতা, ইভেন্ট, ইন্টার্নশিপ, প্রশিক্ষণ আর কর্মশালার সুযোগ দেখুন।';
$page_canonical_path = '/opportunity.php';
require_once __DIR__ . '/includes/header.php';

$opps = sample_opportunities();

$cal = '<svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>';
$pin = '<svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>';
$check = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>';

// ক্যাটাগরি অনুযায়ী গ্রুপ — ক্রম আর বিবরণ নিজের লেখা
$groups = [
    'প্রতিযোগিতা' => [
        'slug' => 'protijogita',
        'desc' => 'নিজের দক্ষতা যাচাই করুন — প্রোগ্রামিং, বিতর্কসহ নানা প্রতিযোগিতায় একা বা দল বেঁধে অংশ নিন।',
    ],
    'ইভেন্ট' => [
        'slug' => 'event',
        'desc' => 'সম্মেলন, মেলা আর মিলনমেলায় নতুন মানুষের সঙ্গে পরিচিত হোন আর অভিজ্ঞতা নিন।',
    ],
    'ইন্টার্নশিপ' => [
        'slug' => 'internship',
        'desc' => 'বাস্তব কাজের অভিজ্ঞতা নিন — ছাত্রজীবন থেকেই পেশাদার কাজ শিখুন আর পোর্টফোলিও গড়ুন।',
    ],
    'প্রশিক্ষণ' => [
        'slug' => 'proshikkhon',
        'desc' => 'হাতে-কলমে শেখার প্রশিক্ষণে নতুন দক্ষতা গড়ে তুলুন, ধাপে ধাপে, অভিজ্ঞ প্রশিক্ষকের সঙ্গে।',
    ],
    'কর্মশালা' => [
        'slug' => 'kormoshala',
        'desc' => 'ছোট দলে সরাসরি অনুশীলনের মাধ্যমে শিখুন — সিভি, কথা বলাসহ নানা বিষয়ে একদিনের কর্মশালা।',
    ],
];

$cats = array_merge(['সবগুলো'], array_keys($groups));
$cat = trim($_GET['cat'] ?? '');
if ($cat === '' || !in_array($cat, $cats, true)) $cat = 'সবগুলো';

// ?cat= দিলে শুধু ওই ক্যাটাগরির গ্রুপ দেখাবে (আগের আচরণ)
$shown_groups = [];
foreach ($groups as $name => $g) {
    if ($cat !== 'সবগুলো' && $name !== $cat) continue;
    $shown_groups[$name] = $g;
}

$grouped = [];
foreach ($opps as $o) {
    $grouped[$o['type']][] = $o;
}

$total = count($opps);
$shown = 0;
foreach ($shown_groups as $name => $g) $shown += count($grouped[$name] ?? []);
?>

<!-- গাঢ় হিরো ব্যানার -->
<section class="opp-hero">
  <div class="container">
    <h1>সুযোগ</h1>
    <p>প্রতিযোগিতা, ইভেন্ট, ইন্টার্নশিপ, প্রশিক্ষণ আর কর্মশালা — আপনার জন্য নতুন সুযোগগুলো এক জায়গায় দেখুন, আর নিজের পছন্দমতো বেছে নিন।</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="sample-note">নিচের সুযোগগুলো <strong>নমুনা তথ্য</strong> — আসল সুযোগ নয়। আসল আয়োজকরা সুযোগ দিলে এখানে আসল তথ্য দেখাবে।</div>

    <!-- গ্রুপে যাওয়ার অ্যাঙ্কর পিল -->
    <div class="pill-row" role="navigation" aria-label="সুযোগের ধরন">
      <a class="pill<?= $cat === 'সবগুলো' ? ' active' : '' ?>" href="opportunity.php">সবগুলো</a>
      <?php foreach ($groups as $name => $g): ?>
      <a class="pill<?= $cat === $name ? ' active' : '' ?>" href="opportunity.php?cat=<?= urlencode($name) ?>#cat-<?= esc($g['slug']) ?>"><?= esc($name) ?></a>
      <?php endforeach; ?>
    </div>

    <p class="result-count">মোট <strong><?= bn_num($total) ?>টি সুযোগের</strong> মধ্যে <strong><?= bn_num($shown) ?>টি</strong> দেখানো হচ্ছে</p>

    <div class="opp-layout">
      <!-- গ্রুপ সেকশন -->
      <div class="opp-main">
        <?php if ($shown === 0): ?>
        <div class="empty-state">
          <h3>এই ধরনের কোনো সুযোগ পাওয়া যায়নি</h3>
          <p>অন্য ধরন বেছে দেখুন, অথবা সবগুলো সুযোগ দেখুন।</p>
          <a class="btn btn-outline btn-sm" href="opportunity.php">সব সুযোগ দেখুন</a>
        </div>
        <?php else: ?>
        <?php foreach ($shown_groups as $name => $g): ?>
        <section class="opp-group" id="cat-<?= esc($g['slug']) ?>">
          <div class="opp-group-head">
            <span class="cat-badge"><?= esc($name) ?></span>
            <h2><?= esc($name) ?></h2>
            <p><?= esc($g['desc']) ?></p>
          </div>
          <div class="opp-list">
            <?php foreach ($grouped[$name] ?? [] as $o): ?>
            <a class="opp-card" href="opportunity-single.php?id=<?= (int) $o['id'] ?>">
              <span class="opp-thumb t<?= ((int) $o['id'] % 3) + 1 ?>"><?= esc($o['type']) ?></span>
              <span>
                <span class="opp-recent"><?= esc($o['type']) ?> · <span class="sample-tag">নমুনা তথ্য</span></span>
                <h3><?= esc($o['title']) ?></h3>
                <span class="opp-meta">
                  <span><?= $cal ?> <?= esc($o['date']) ?></span>
                  <span><?= $pin ?> <?= esc($o['location']) ?></span>
                  <span>আয়োজক: <?= esc($o['organizer']) ?></span>
                </span>
                <span class="opp-short"><?= esc($o['short']) ?></span>
              </span>
            </a>
            <?php endforeach; ?>
          </div>
        </section>
        <?php endforeach; ?>
        <?php endif; ?>
      </div>

      <!-- পাশের তথ্য কার্ড -->
      <aside class="opp-side" aria-label="সুযোগ সম্পর্কে তথ্য">
        <div class="side-card">
          <h2>সুযোগে কীভাবে অংশ নিতে হয়</h2>
          <ol class="how-steps">
            <li><span class="step-check"><?= $check ?></span><span><strong>সুযোগটি খুলে পড়ুন</strong> — কার্ডে ক্লিক করে বিস্তারিত, তারিখ আর স্থান দেখে নিন।</span></li>
            <li><span class="step-check"><?= $check ?></span><span><strong>নিজের সঙ্গে মিলিয়ে নিন</strong> — সময়, জায়গা আর যা যা লাগবে, তা আপনার সঙ্গে যায় কি না দেখুন।</span></li>
            <li><span class="step-check"><?= $check ?></span><span><strong>অ্যাকাউন্টে লগইন করুন</strong> — অংশ নিতে Nlithx অ্যাকাউন্ট লাগবে; না থাকলে বিনামূল্যে খুলে নিন।</span></li>
            <li><span class="step-check"><?= $check ?></span><span><strong>আয়োজকের নির্দেশনা মানুন</strong> — আবেদন বা নিবন্ধনের নিয়ম সুযোগের পাতায় দেওয়া থাকবে।</span></li>
          </ol>
          <p class="side-note">আসল সুযোগ এলে তার পাতাতেই আবেদনের পথ দেখাবে — এখানকার তালিকাটা এখন নমুনা।</p>
        </div>
        <div class="side-card join-card">
          <h2>এখনই যোগ দিন</h2>
          <p>অ্যাকাউন্ট খুলে নিজের প্রোফাইল সাজান, আর নতুন সুযোগের খবর সবার আগে পান।</p>
          <a class="btn btn-primary" href="register.php">Join Now</a>
        </div>
      </aside>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
