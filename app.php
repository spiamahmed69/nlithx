<?php
$page_title = 'Nlithx অ্যাপ — শীঘ্রই আসছে';
$page_desc = 'Nlithx অ্যাপ তৈরি হচ্ছে — ড্যাশবোর্ড, কাজ আর ডেডলাইন, ডেডলাইন মনে করিয়ে দেওয়া, নোটিশ বানানো আর সুযোগের আপডেট এক জায়গায়। আপাতত ওয়েবসাইটেই সব টুল বিনামূল্যে ব্যবহার করা যায়।';
$page_canonical_path = '/app.php';
require_once __DIR__ . '/includes/header.php';

$check = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>';
$arrow = '<svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>';
?>

<style>
.app-faq { max-width: 760px; }
.app-faq details { background: #fff; border: 1px solid var(--line); border-radius: 12px; margin-bottom: 10px; padding: 0 18px; }
.app-faq summary { cursor: pointer; font-weight: 600; color: var(--ink); padding: 15px 0; list-style: none; display: flex; justify-content: space-between; align-items: center; gap: 12px; }
.app-faq summary::-webkit-details-marker { display: none; }
.app-faq summary::after { content: "+"; font-size: 22px; color: var(--indigo); font-weight: 700; flex: 0 0 auto; }
.app-faq details[open ] summary::after { content: "−"; }
.app-faq details p { padding: 0 0 16px; font-size: 15px; }
.step-num { display: inline-grid; place-items: center; width: 44px; height: 44px; border-radius: 50%; background: var(--indigo); color: #fff; font-weight: 800; font-size: 20px; margin-bottom: 14px; }
</style>

<!-- ১) হিরো -->
<section class="hero">
  <div class="hero-inner">
    <span class="app-pill">শীঘ্রই আসছে</span>
    <h1 style="margin-top:16px">Nlithx অ্যাপ — <span class="light">শীঘ্রই আসছে</span></h1>
    <p>পড়াশোনা, কাজ আর সুযোগ — সবকিছু এবার পকেটে থাকবে। Nlithx অ্যাপ তৈরি হচ্ছে; এলে এখান থেকেই ডাউনলোড করা যাবে। আপাতত ওয়েবসাইটেই সব টুল বিনামূল্যে ব্যবহার করা যায়।</p>
    <a class="btn btn-primary" href="register.php">ওয়েবসাইটে অ্যাকাউন্ট খুলুন <?= $arrow ?></a>
  </div>
</section>

<!-- ২) অ্যাপে যা থাকবে -->
<section class="section">
  <div class="container">
    <div class="sec-head">
      <div>
        <h2>অ্যাপে যা থাকবে</h2>
        <p>ছাত্রজীবনের দরকারি সবকিছু, এক জায়গায়।</p>
      </div>
    </div>
    <div class="why-grid">
      <div class="why-card">
        <span class="why-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg></span>
        <h3>ড্যাশবোর্ড</h3>
        <p>আপনার ক্লাস, কাজ, সুযোগ আর নোটিশ — সবকিছুর সারাংশ এক নজরে দেখা যাবে নিজের ড্যাশবোর্ডে।</p>
      </div>
      <div class="why-card">
        <span class="why-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg></span>
        <h3>কাজ আর ডেডলাইন</h3>
        <p>অ্যাসাইনমেন্ট, পড়ার পরিকল্পনা আর জমা দেওয়ার তারিখ সাজিয়ে রাখুন — কোনো কাজ আর হাতছাড়া হবে না।</p>
      </div>
      <div class="why-card">
        <span class="why-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg></span>
        <h3>ডেডলাইন মনে করিয়ে দেওয়া</h3>
        <p>ডেডলাইন ঘনিয়ে এলে অ্যাপ আগেই মনে করিয়ে দেবে, যাতে শেষ মুহূর্তে তাড়াহুড়ো করতে না হয়।</p>
      </div>
      <div class="why-card">
        <span class="why-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6M16 13H8M16 17H8M10 9H8"/></svg></span>
        <h3>নোটিশ বানানো</h3>
        <p>নিজের ক্লাস বা গ্রুপের জন্য নোটিশ বানিয়ে সহজেই সবার কাছে পৌঁছে দেওয়া যাবে।</p>
      </div>
      <div class="why-card">
        <span class="why-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 11 18-8-8 18-2.5-7.5L3 11Z"/></svg></span>
        <h3>সুযোগের আপডেট</h3>
        <p>নতুন ইন্টার্নশিপ, প্রতিযোগিতা আর কর্মশালার খবর আসার সঙ্গে সঙ্গে জানতে পারবেন।</p>
      </div>
      <div class="why-card">
        <span class="why-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2a7 7 0 0 1 7 7c0 2.4-1.2 4.2-2.6 5.6-.9.9-1.4 2-1.4 3.4H9c0-1.4-.5-2.5-1.4-3.4C6.2 13.2 5 11.4 5 9a7 7 0 0 1 7-7Z"/><path d="M9 21h6"/></svg></span>
        <h3>টুল এক জায়গায়</h3>
        <p>CGPA ক্যালকুলেটর, SSC ও HSC GPA ক্যালকুলেটর আর ছবি থেকে PDF বানানোর টুল — অ্যাপেই ব্যবহার করা যাবে।</p>
      </div>
    </div>
  </div>
</section>

<!-- ৩) কীভাবে কাজ করবে -->
<section class="section alt">
  <div class="container">
    <div class="sec-head">
      <div>
        <h2>কীভাবে কাজ করবে</h2>
        <p>অ্যাপ এলে মাত্র তিন ধাপে শুরু করা যাবে।</p>
      </div>
    </div>
    <div class="why-grid">
      <div class="why-card">
        <span class="step-num">১</span>
        <h3>অ্যাকাউন্ট খুলুন</h3>
        <p>অ্যাপ আসার আগেই এই ওয়েবসাইটে বিনামূল্যে অ্যাকাউন্ট খুলে প্রোফাইল সাজিয়ে নিন।</p>
      </div>
      <div class="why-card">
        <span class="step-num">২</span>
        <h3>অ্যাপ ডাউনলোড করুন</h3>
        <p>অ্যাপ প্রকাশ হলে এই পেজ থেকেই ডাউনলোডের লিংক দেওয়া হবে — সেখান থেকে অ্যাপটি নামান।</p>
      </div>
      <div class="why-card">
        <span class="step-num">৩</span>
        <h3>একই অ্যাকাউন্টে লগইন করুন</h3>
        <p>ওয়েবসাইটের একই অ্যাকাউন্ট দিয়ে অ্যাপে লগইন করুন — আপনার প্রোফাইল, কাজ আর ডেডলাইন সব সেখানেই থাকবে।</p>
      </div>
    </div>
  </div>
</section>

<!-- ৪) প্রশ্নোত্তর -->
<section class="section">
  <div class="container">
    <div class="sec-head">
      <div>
        <h2>প্রশ্নোত্তর</h2>
        <p>অ্যাপ নিয়ে যেসব প্রশ্ন বেশি আসে।</p>
      </div>
    </div>
    <div class="app-faq">
      <details><summary>Nlithx অ্যাপ কবে আসবে?</summary><p>অ্যাপটি এখনো তৈরি হচ্ছে, তাই নির্দিষ্ট কোনো তারিখ এখনো ঠিক হয়নি। অ্যাপ প্রকাশ হলে এই পেজেই জানিয়ে দেওয়া হবে।</p></details>
      <details><summary>অ্যাপ ডাউনলোড করতে কি টাকা লাগবে?</summary><p>না — Nlithx অ্যাপ সম্পূর্ণ বিনামূল্যে থাকবে। ডাউনলোড বা ব্যবহারের জন্য কোনো টাকা লাগবে না।</p></details>
      <details><summary>ওয়েবসাইটের অ্যাকাউন্ট কি অ্যাপে চলবে?</summary><p>হ্যাঁ — ওয়েবসাইটে যে অ্যাকাউন্ট খুলবেন, সেই একই অ্যাকাউন্ট দিয়েই অ্যাপে লগইন করা যাবে। আলাদা অ্যাকাউন্ট খুলতে হবে না।</p></details>
      <details><summary>অ্যাপটি কোন ফোনে চলবে?</summary><p>অ্যাপটি অ্যান্ড্রয়েড ফোনের জন্য আসবে প্রথমে। অন্য প্ল্যাটফর্মের বিষয়ে পরে জানানো হবে।</p></details>
      <details><summary>অ্যাপ না আসা পর্যন্ত কীভাবে ব্যবহার করব?</summary><p>আপাতত এই ওয়েবসাইটেই সবকিছু ব্যবহার করা যায় — ছাত্রদের খোঁজা, সুযোগ দেখা, আর CGPA/GPA ক্যালকুলেটর ও ছবি থেকে PDF বানানোর টুল বিনামূল্যে চালানো যায়।</p></details>
    </div>
  </div>
</section>

<!-- ৫) ডাউনলোড -->
<section class="section" style="padding-top:0">
  <div class="container">
    <div class="app-band">
      <div class="app-band-inner">
        <span class="app-pill">শীঘ্রই আসছে</span>
        <h2><span class="app-name">Nlithx অ্যাপ</span> — পড়াশোনা এবার পকেটে</h2>
        <p>অ্যাপটি এখনো তৈরি হচ্ছে। প্রকাশ হলে এই পেজ থেকেই ডাউনলোড করা যাবে — আপাতত ওয়েবসাইটেই সব টুল ব্যবহার করা যায়।</p>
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

<?php require_once __DIR__ . '/includes/footer.php'; ?>
