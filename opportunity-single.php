<?php
require_once __DIR__ . '/includes/functions.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$opp = null;
foreach (sample_opportunities() as $o) {
    if ($o['id'] === $id) { $opp = $o; break; }
}

if ($opp) {
    $page_title = $opp['title'] . ' — Nlithx';
    $page_desc = $opp['short'];
    $page_canonical_path = '/opportunity-single.php?id=' . $opp['id'];
} else {
    $page_title = 'সুযোগটি পাওয়া যায়নি — Nlithx';
    $page_desc = 'আপনি যে সুযোগটি খুঁজছেন সেটি পাওয়া যায়নি। Nlithx-এর অন্য সুযোগগুলো দেখুন।';
    $page_canonical_path = '/opportunity.php';
}
require_once __DIR__ . '/includes/header.php';

// ধরন অনুযায়ী ব্যানারের গ্রেডিয়েন্ট (.opp-thumb-এর ধাঁচে)
$type_gradients = [
    'প্রতিযোগিতা' => 'linear-gradient(135deg,#6366f1,#8b5cf6)',
    'ইন্টার্নশিপ' => 'linear-gradient(135deg,#14b8a6,#0ea5e9)',
    'কর্মশালা' => 'linear-gradient(135deg,#f59e0b,#f43f5e)',
    'ইভেন্ট' => 'linear-gradient(135deg,#8b5cf6,#d946ef)',
    'প্রশিক্ষণ' => 'linear-gradient(135deg,#059669,#0ea5e9)',
];

// ধরন অনুযায়ী বাড়তি অনুচ্ছেদ (নিজের লেখা, আয়োজকের তথ্য নয়)
$type_extra = [
    'প্রতিযোগিতা' => 'প্রতিযোগিতায় অংশ নেওয়ার আগে নিয়মগুলো ভালো করে পড়ে নেওয়া ভালো — দলের সদস্য সংখ্যা, সময়সীমা আর জমা দেওয়ার পদ্ধতি আগেই জেনে রাখলে শেষ মুহূর্তে তাড়াহুড়ো করতে হয় না। নিজের দক্ষতার সঙ্গে মিলিয়ে প্রস্তুতি নিলে অংশগ্রহণটা আরও ফলপ্রসূ হয়।',
    'ইন্টার্নশিপ' => 'ইন্টার্নশিপে আবেদন করার সময় নিজের শেখার আগ্রহ আর আগে করা ছোট কাজগুলো তুলে ধরা ভালো। অভিজ্ঞতা কম থাকলেও শেখার মানসিকতা আর নিয়মিত থাকার অভ্যাসটাই এখানে সবচেয়ে বেশি কাজে আসে।',
    'কর্মশালা' => 'কর্মশালায় শুধু শুনে গেলে পুরো লাভ হয় না — সঙ্গে নোট নেওয়া আর হাতে-কলমে অনুশীলনে অংশ নিলে শেখাটা মাথায় থাকে। প্রশ্ন করার সুযোগ থাকলে নির্দ্বিধায় প্রশ্ন করুন।',
    'ইভেন্ট' => 'ইভেন্টে যাওয়ার আগে নিজের পরিচয় সংক্ষেপে বলার প্রস্তুতি রাখা ভালো — কার সঙ্গে পরিচিত হতে চান, কী শিখতে চান, সেটা আগেই ভেবে রাখলে সময়টা কাজে লাগে।',
    'প্রশিক্ষণ' => 'প্রশিক্ষণে নিয়মিত উপস্থিতি আর প্রতিটা পাঠের পর নিজে অনুশীলন করাটাই আসল শেখা। ক্লাসে যা শেখানো হয়, সেটা নিজের কাজে প্রয়োগ করে দেখলে দক্ষতাটা স্থায়ী হয়।',
];

$cal = '<svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>';
$pin = '<svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>';
$user_ic = '<svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>';
$tag_ic = '<svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41 12 22 2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82Z"/><circle cx="7" cy="7" r="1.2" fill="currentColor"/></svg>';
$arrow = '<svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>';
$share_ic = '<svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="m8.59 13.51 6.83 3.98M15.41 6.51l-6.82 3.98"/></svg>';
$link_ic = '<svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>';
?>

<?php if ($opp): ?>
<?php
    $gradient = $type_gradients[$opp['type']] ?? 'linear-gradient(135deg,#6366f1,#8b5cf6)';
    $extra = $type_extra[$opp['type']] ?? '';
    $share_url = site_url('opportunity-single.php?id=' . $opp['id']);
    // সম্পর্কিত সুযোগ: প্রথমে একই ধরনের, তারপর বাকিগুলো দিয়ে ৩টা পূরণ
    $related = [];
    foreach (sample_opportunities() as $r) {
        if ($r['id'] !== $opp['id'] && $r['type'] === $opp['type']) $related[] = $r;
    }
    foreach (sample_opportunities() as $r) {
        if (count($related) >= 3) break;
        if ($r['id'] !== $opp['id'] && $r['type'] !== $opp['type']) $related[] = $r;
    }
    $related = array_slice($related, 0, 3);
?>
<section class="section">
  <div class="container">
    <div style="background:<?= esc($gradient) ?>;height:200px;border-radius:16px;margin-bottom:28px;display:grid;place-items:center;color:#fff;font-weight:700;font-size:20px;text-align:center;padding:16px;"><?= esc($opp['type']) ?></div>
    <span class="sample-tag">নমুনা তথ্য</span>
    <h1 style="font-size:clamp(26px,3.6vw,38px);margin:14px 0 10px;"><?= esc($opp['title']) ?></h1>
    <p class="opp-meta" style="margin-bottom:22px;">
      <span><?= $cal ?> <?= esc($opp['date']) ?></span>
      <span><?= $pin ?> <?= esc($opp['location']) ?></span>
      <span><?= $tag_ic ?> <?= esc($opp['type']) ?></span>
      <span><?= $user_ic ?> আয়োজক: <?= esc($opp['organizer']) ?></span>
    </p>
    <div class="sample-note">এই সুযোগটি <strong>নমুনা তথ্য</strong> — আসল সুযোগ নয়। আসল আয়োজকরা সুযোগ দিলে এখানে আসল তথ্য দেখাবে।</div>
    <p style="margin-bottom:16px;color:var(--ink);font-size:17px;"><?= esc($opp['description']) ?></p>
    <?php if ($extra !== ''): ?>
    <p style="margin-bottom:16px;color:var(--ink);font-size:17px;"><?= esc($extra) ?></p>
    <?php endif; ?>
    <p style="margin-bottom:26px;color:var(--ink);font-size:17px;">আবেদন করার আগে সুযোগের তারিখ আর স্থান আরেকবার মিলিয়ে নিন। কোনো প্রশ্ন থাকলে আয়োজকের সঙ্গে যোগাযোগের তথ্য আবেদন পাতায় পাওয়া যাবে — আবেদন করতে লগইন করতে হবে।</p>
    <div style="display:flex;flex-wrap:wrap;gap:12px;align-items:center;margin-bottom:40px;">
      <a class="btn btn-primary" href="login.php">আবেদন করুন <?= $arrow ?></a>
      <a class="btn btn-outline" href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($share_url) ?>" target="_blank" rel="noopener">ফেসবুকে শেয়ার করুন</a>
      <button class="btn btn-outline" type="button" id="copyLinkBtn"><?= $link_ic ?> লিংক কপি করুন</button>
      <span id="copyMsg" style="color:var(--teal-dark);font-weight:600;display:none;">লিংক কপি হয়েছে</span>
    </div>
    <script>
      document.getElementById('copyLinkBtn').addEventListener('click', function () {
        var url = window.location.href;
        var msg = document.getElementById('copyMsg');
        function done() { msg.style.display = 'inline'; }
        if (navigator.clipboard && navigator.clipboard.writeText) {
          navigator.clipboard.writeText(url).then(done, function () { msg.style.display = 'inline'; msg.textContent = 'লিংক কপি করা যায়নি — ঠিকানা বার থেকে কপি করুন'; });
        } else {
          msg.style.display = 'inline';
          msg.textContent = 'আপনার ব্রাউজারে কপি সমর্থিত নয় — ঠিকানা বার থেকে কপি করুন';
        }
      });
    </script>

    <?php if (!empty($related)): ?>
    <div class="sec-head">
      <div>
        <h2>সম্পর্কিত সুযোগ</h2>
        <p>আপনার পছন্দের সঙ্গে মিলে এমন আরও সুযোগ দেখুন।</p>
      </div>
    </div>
    <div class="opp-list">
      <?php foreach ($related as $i => $r): ?>
      <a class="opp-card" href="opportunity-single.php?id=<?= (int) $r['id'] ?>">
        <span class="opp-thumb t<?= ($i % 3) + 1 ?>"><?= esc($r['type']) ?></span>
        <span>
          <span class="opp-recent"><?= esc($r['type']) ?> · <span class="sample-tag">নমুনা তথ্য</span></span>
          <h3><?= esc($r['title']) ?></h3>
          <span class="opp-meta">
            <span><?= $cal ?> <?= esc($r['date']) ?></span>
            <span><?= $pin ?> <?= esc($r['location']) ?></span>
            <span>আয়োজক: <?= esc($r['organizer']) ?></span>
          </span>
          <span class="opp-short"><?= esc($r['short']) ?></span>
        </span>
      </a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php else: ?>
<section class="section">
  <div class="container">
    <div class="cta-band">
      <h2>সুযোগটি পাওয়া যায়নি</h2>
      <p>দুঃখিত — আপনি যে সুযোগটি খুঁজছেন সেটি এখানে নেই। লিংকটি ভুল হতে পারে, অথবা সুযোগটি সরিয়ে নেওয়া হয়েছে।</p>
      <div class="cta-btns">
        <a class="btn btn-white" href="opportunity.php">সব সুযোগ দেখুন</a>
        <a class="btn btn-outline" href="index.php">হোমে যান</a>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
