<?php
$page_title = 'Nlithx — বাংলাদেশের ছাত্রদের নিজের নেটওয়ার্ক';
$page_desc = 'Nlithx — বাংলাদেশের ছাত্রদের নিজের নেটওয়ার্ক। সহপাঠীদের খুঁজুন, ইন্টার্নশিপ, প্রতিযোগিতা ও কর্মশালার সুযোগ দেখুন, আর CGPA/GPA ক্যালকুলেটর ও ছবি থেকে PDF টুল বিনামূল্যে ব্যবহার করুন।';
$page_canonical_path = '/';
require_once __DIR__ . '/includes/header.php';

$students = sample_students();
$opps = sample_opportunities();
$arrow = '<svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>';
$cal = '<svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>';
$pin = '<svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>';
$check = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>';
?>

<!-- ১) হিরো -->
<section class="hero">
  <div class="hero-inner">
    <h1>ছাত্রদের নিজের জায়গা,<br><span class="light">শেখা আর এগিয়ে যাওয়ার নেটওয়ার্ক</span></h1>
    <p>সারা বাংলাদেশের ছাত্রদের সঙ্গে যুক্ত হোন — নতুন বন্ধু খুঁজুন, সুযোগ দেখুন, আর পড়াশোনার দরকারি টুল এক জায়গায় ব্যবহার করুন।</p>
    <a class="btn btn-primary" href="register.php">এখনই শুরু করুন <?= $arrow ?></a>
  </div>
</section>

<!-- ২) যাদের সঙ্গে যুক্ত হতে পারেন -->
<section class="section">
  <div class="container">
    <div class="sec-head">
      <div>
        <h2>যাদের সঙ্গে যুক্ত হতে পারেন</h2>
        <p>বিভিন্ন বিশ্ববিদ্যালয় আর কলেজের ছাত্রদের প্রোফাইল দেখুন।</p>
      </div>
    </div>
    <div class="sample-note">নিচের প্রোফাইলগুলো <strong>নমুনা তথ্য</strong> — আসল ছাত্রের তথ্য নয়। ছাত্ররা রেজিস্টার করলে এখানে তাঁদের আসল প্রোফাইল দেখাবে।</div>
    <div class="student-grid">
      <?php foreach ($students as $i => $s): ?>
      <a class="student-card<?= $i === 0 ? ' featured' : '' ?>" href="login.php">
        <span class="sample-tag">নমুনা তথ্য</span>
        <span class="avatar <?= esc(avatar_class($s['name'])) ?>"><?= esc(avatar_initials($s['name'])) ?></span>
        <h3><?= esc($s['name']) ?></h3>
        <p class="uni"><?= esc($s['university']) ?> · <?= esc($s['dept']) ?></p>
        <span class="chips">
          <?php foreach ($s['skills'] as $sk): ?><span class="chip"><?= esc($sk) ?></span><?php endforeach; ?>
          <?php foreach ($s['interests'] as $in): ?><span class="chip teal"><?= esc($in) ?></span><?php endforeach; ?>
        </span>
      </a>
      <?php endforeach; ?>
    </div>
    <div class="center-cta">
      <a class="btn btn-primary" href="register.php">যোগ দিয়ে আরও দেখুন <?= $arrow ?></a>
    </div>
  </div>
</section>

<!-- ৩) সাম্প্রতিক সুযোগ -->
<section class="section alt">
  <div class="container">
    <div class="sec-head">
      <div>
        <h2>সাম্প্রতিক সুযোগ</h2>
        <p>প্রতিযোগিতা, ইন্টার্নশিপ আর কর্মশালা — নতুন সুযোগগুলো দেখুন।</p>
      </div>
      <a class="view-all" href="opportunity.php">সব দেখুন <?= $arrow ?></a>
    </div>
    <div class="sample-note">নিচের সুযোগগুলো <strong>নমুনা তথ্য</strong> — আসল সুযোগ নয়। আসল আয়োজকরা সুযোগ দিলে এখানে আসল তথ্য দেখাবে।</div>
    <div class="opp-list">
      <?php foreach ($opps as $i => $o): ?>
      <a class="opp-card" href="login.php">
        <span class="opp-thumb t<?= $i + 1 ?>"><?= esc($o['type']) ?></span>
        <span>
          <span class="opp-recent">সম্প্রতি যুক্ত হয়েছে · <span class="sample-tag">নমুনা তথ্য</span></span>
          <h3><?= esc($o['title']) ?></h3>
          <span class="opp-meta">
            <span><?= $cal ?> <?= esc($o['date']) ?></span>
            <span><?= $pin ?> <?= esc($o['location']) ?></span>
            <span>আয়োজক: <?= esc($o['organizer']) ?></span>
          </span>
        </span>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ৪) কেন Nlithx? -->
<section class="section">
  <div class="container">
    <div class="sec-head"><div><h2>কেন Nlithx?</h2><p>ছাত্রজীবনে যা দরকার, এক জায়গায়।</p></div></div>
    <div class="why-grid">
      <div class="why-card">
        <span class="why-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg></span>
        <h3>নেটওয়ার্কিং</h3>
        <p>নিজের বিষয় আর আগ্রহের ছাত্রদের খুঁজে বের করুন, তাঁদের সঙ্গে পরিচিত হোন আর একসঙ্গে শিখুন।</p>
      </div>
      <div class="why-card">
        <span class="why-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10 12 5 2 10l10 5 10-5Z"/><path d="M6 12v5c0 1.7 2.7 3 6 3s6-1.3 6-3v-5"/></svg></span>
        <h3>ক্যারিয়ার গড়া</h3>
        <p>ইন্টার্নশিপ, প্রতিযোগিতা আর কর্মশালার সুযোগ দেখুন — ছাত্রজীবন থেকেই অভিজ্ঞতা গড়ে তুলুন।</p>
      </div>
      <div class="why-card">
        <span class="why-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2a7 7 0 0 1 7 7c0 2.4-1.2 4.2-2.6 5.6-.9.9-1.4 2-1.4 3.4H9c0-1.4-.5-2.5-1.4-3.4C6.2 13.2 5 11.4 5 9a7 7 0 0 1 7-7Z"/><path d="M9 21h6"/></svg></span>
        <h3>মেন্টরশিপ</h3>
        <p>অভিজ্ঞ ছাত্রদের কাছ থেকে পরামর্শ নিন, আর নিজে যা জানেন তা অন্যদের শেখাতে এগিয়ে আসুন।</p>
      </div>
    </div>
  </div>
</section>

<!-- ৫) ছবি থেকে PDF টুল -->
<section class="section alt">
  <div class="container split">
    <div>
      <h2>ছবি থেকে <span class="hl">PDF</span> বানান সহজে</h2>
      <p>নোটের ছবি, হাতে লেখা পাতা কিংবা স্ক্যান করা কাগজ — কয়েক ক্লিকেই একটা PDF ফাইলে সাজিয়ে নিন। লগইন করে বিনামূল্যে ব্যবহার করা যায়।</p>
      <a class="btn btn-dark" href="tools/image-to-pdf.php">কনভার্ট শুরু করুন <?= $arrow ?></a>
    </div>
    <div class="promo-visual" aria-hidden="true">
      <div class="doc-card">
        <div class="doc-line accent"></div>
        <div class="doc-line"></div>
        <div class="doc-line"></div>
        <div class="doc-line short"></div>
        <div class="doc-line"></div>
        <div class="doc-line short"></div>
      </div>
      <span class="doc-badge">PDF তৈরি হয়েছে · <b>বিনামূল্যে</b></span>
    </div>
  </div>
</section>

<!-- ৬) অ্যাপ প্রোমো -->
<section class="section">
  <div class="container">
    <div class="app-band">
      <div class="app-band-inner">
        <span class="app-pill">শীঘ্রই আসছে</span>
        <h2><span class="app-name">Nlithx অ্যাপ</span> — পড়াশোনা এবার পকেটে</h2>
        <p>আমাদের অ্যাপ তৈরি হচ্ছে। এলে এখান থেকেই ডাউনলোড করা যাবে — আপাতত ওয়েবসাইটেই সব টুল ব্যবহার করা যায়।</p>
        <div class="app-chips">
          <span class="app-chip"><?= $check ?> ড্যাশবোর্ড</span>
          <span class="app-chip"><?= $check ?> কাজ আর ডেডলাইন</span>
          <span class="app-chip"><?= $check ?> ডেডলাইন মনে করিয়ে দেওয়া</span>
          <span class="app-chip"><?= $check ?> নোটিশ বানানো</span>
          <span class="app-chip"><?= $check ?> সুযোগের আপডেট</span>
        </div>
        <span class="btn btn-primary" aria-disabled="true">শীঘ্রই আসছে</span>
        <span class="app-free">বিনামূল্যে · Nlithx-এর নিজের অ্যাপ</span>
      </div>
    </div>
  </div>
</section>

<!-- ৭) সারা বাংলাদেশের ছাত্রদের যুক্ত করছি -->
<section class="section alt">
  <div class="container split">
    <div>
      <h2>সারা বাংলাদেশের ছাত্রদের <span class="hl">যুক্ত করছি</span></h2>
      <p>ঢাকা থেকে চট্টগ্রাম, রাজশাহী থেকে সিলেট — দেশের নানা জায়গার ছাত্ররা এক প্ল্যাটফর্মে এসে পরিচিত হচ্ছে, শিখছে আর সুযোগ খুঁজে নিচ্ছে। আপনিও এই যাত্রায় যোগ দিন।</p>
      <a class="btn btn-primary" href="explore.php">ছাত্রদের দেখুন <?= $arrow ?></a>
    </div>
    <div class="connect-visual" aria-hidden="true">
      <div class="nodes">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><circle cx="5" cy="6" r="2.4"/><circle cx="19" cy="6" r="2.4"/><circle cx="12" cy="18" r="2.4"/><circle cx="12" cy="5" r="1.6"/><path d="M7 7.5 10.5 16M17 7.5 13.5 16M7.4 6h9.2M6.5 6.8 10.8 5.4M17.5 6.8 13.2 5.4"/></svg>
        <p>ঢাকা · চট্টগ্রাম · রাজশাহী · সিলেট · খুলনা · বরিশাল</p>
      </div>
    </div>
  </div>
</section>

<!-- ৮) শেষ CTA -->
<section class="section">
  <div class="container">
    <div class="cta-band">
      <h2>শুরু করার এখনই সেরা সময়</h2>
      <p>অ্যাকাউন্ট খুলুন, প্রোফাইল সাজান আর আপনার মতো ছাত্রদের সঙ্গে যুক্ত হোন।</p>
      <div class="cta-btns">
        <a class="btn btn-white" href="register.php">অ্যাকাউন্ট খুলুন</a>
        <a class="btn btn-outline" href="explore.php">আগে ঘুরে দেখুন</a>
      </div>
    </div>
  </div>
</section>

<!-- ৯) মতামত -->
<section class="section" style="padding-top:0">
  <div class="container">
    <div class="feedback-strip">
      <div>
        <h3>আপনার মতামত জানান</h3>
        <p>Nlithx-কে আরও ভালো করতে আপনার পরামর্শ আমাদের দরকার।</p>
      </div>
      <a class="btn btn-primary" href="login.php">মতামত দিন</a>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
