<?php
http_response_code(404);
$page_title = 'পেজটি পাওয়া যায়নি — Nlithx';
$page_desc = 'আপনি যে পেজটি খুঁজছেন সেটি পাওয়া যায়নি — লিংকটি ভুল হতে পারে, অথবা পেজটি সরিয়ে নেওয়া হয়েছে। হোমপেজে ফিরে যান অথবা নিচের জনপ্রিয় পেজগুলো দেখুন।';
$page_canonical_path = '/index.php';
require_once __DIR__ . '/includes/header.php';

$arrow = '<svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>';
?>

<section class="section">
  <div class="container" style="text-align:center;max-width:640px;">
    <p style="font-size:clamp(64px,12vw,110px);font-weight:800;line-height:1;color:var(--indigo);margin-bottom:8px;">৪০৪</p>
    <h1 style="font-size:clamp(26px,3.6vw,38px);margin-bottom:12px;">পেজটি পাওয়া যায়নি</h1>
    <p style="margin-bottom:28px;">আপনি যে পেজটি খুঁজছেন সেটি এখানে নেই — লিংকটি ভুল হতে পারে, অথবা পেজটি সরিয়ে নেওয়া হয়েছে। চিন্তা নেই, হোমপেজে ফিরে আবার শুরু করা যায়।</p>
    <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap;margin-bottom:36px;">
      <a class="btn btn-primary" href="index.php">হোমে ফিরুন <?= $arrow ?></a>
      <a class="btn btn-outline" href="explore.php">ছাত্রদের দেখুন</a>
    </div>
    <div class="sec-head" style="justify-content:center;">
      <div>
        <h2 style="font-size:22px;">জনপ্রিয় পেজ</h2>
      </div>
    </div>
    <div style="display:flex;flex-wrap:wrap;gap:10px;justify-content:center;">
      <a class="btn btn-outline" href="opportunity.php">সুযোগ</a>
      <a class="btn btn-outline" href="blog.php">ব্লগ</a>
      <a class="btn btn-outline" href="tools/cgpa-calculator.php">CGPA ক্যালকুলেটর</a>
      <a class="btn btn-outline" href="tools/image-to-pdf.php">ছবি থেকে PDF</a>
      <a class="btn btn-outline" href="about.php">আমাদের সম্পর্কে</a>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
