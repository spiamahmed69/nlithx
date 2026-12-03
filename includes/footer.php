<?php // শেয়ার্ড ফুটার — </main> বন্ধ করে ফুটার দেখায়। ?>
</main>
<footer class="site-footer">
  <div class="container footer-grid">
    <div class="footer-col footer-brand">
      <a class="brand" href="<?= $base ?>index.php">
        <span class="brand-mark" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="5" cy="6" r="2.4"/><circle cx="19" cy="6" r="2.4"/><circle cx="12" cy="18" r="2.4"/><path d="M7 7.5 10.5 16M17 7.5 13.5 16M7.4 6h9.2"/></svg>
        </span>
        <span class="brand-name">Nlithx</span>
      </a>
      <p>বাংলাদেশের ছাত্রদের নিজের নেটওয়ার্ক — সহপাঠীদের খুঁজুন, সুযোগ দেখুন, আর পড়াশোনার দরকারি টুল বিনামূল্যে ব্যবহার করুন।</p>
      <p class="footer-contact">যোগাযোগ: শীঘ্রই যুক্ত হবে</p>
    </div>
    <div class="footer-col">
      <h3>কুইক লিংক</h3>
      <a href="<?= $base ?>index.php">হোম</a>
      <a href="<?= $base ?>explore.php">এক্সপ্লোর</a>
      <a href="<?= $base ?>opportunity.php">সুযোগ</a>
      <a href="<?= $base ?>blog.php">ব্লগ</a>
    </div>
    <div class="footer-col">
      <h3>টুলস</h3>
      <a href="<?= $base ?>tools/image-to-pdf.php">ছবি থেকে PDF</a>
      <a href="<?= $base ?>tools/cgpa-calculator.php">CGPA ক্যালকুলেটর</a>
      <a href="<?= $base ?>tools/ssc-gpa-calculator.php">SSC GPA ক্যালকুলেটর</a>
      <a href="<?= $base ?>tools/hsc-gpa-calculator.php">HSC GPA ক্যালকুলেটর</a>
    </div>
    <div class="footer-col">
      <h3>আরও</h3>
      <a href="<?= $base ?>about.php">আমাদের সম্পর্কে</a>
      <a href="<?= $base ?>team.php">টিম</a>
      <a href="<?= $base ?>privacy-policy.php">প্রাইভেসি পলিসি</a>
      <a href="<?= $base ?>terms-conditions.php">শর্তাবলি</a>
    </div>
  </div>
  <div class="footer-bottom">
    <div class="container footer-bottom-inner">
      <span>© <?= date('Y') ?> Nlithx — সর্বস্বত্ব সংরক্ষিত।</span>
      <span>বাংলাদেশের ছাত্রদের জন্য তৈরি</span>
    </div>
  </div>
</footer>
<script src="<?= $base ?>assets/js/main.js"></script>
</body>
</html>
