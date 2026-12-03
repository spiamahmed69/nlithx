<?php
$page_title = 'ছবি থেকে PDF — Nlithx';
$page_desc = 'একাধিক ছবি সাজিয়ে, ব্রাইটনেস ও কনট্রাস্ট ঠিক করে এক ক্লিকে PDF বানান — Nlithx-এর বিনামূল্যের ছবি থেকে PDF টুল।';
$page_canonical_path = '/tools/image-to-pdf.php';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="tool-hero">
  <div class="tool-wrap">
    <span class="demo-badge">ডেমো</span>
    <h1>ছবি থেকে PDF বানান</h1>
    <p>নোটের ছবি, হাতে লেখা পাতা কিংবা স্ক্যান করা কাগজ — ক্রম সাজিয়ে, আলো ঠিক করে একটাই PDF ফাইলে নিয়ে নিন। ছবি আপনার ব্রাউজারেই থাকে, কোথাও আপলোড হয় না।</p>
  </div>
</section>

<div class="tool-wrap">
  <div class="tool-card">
    <h2>ছবি যোগ করুন</h2>
    <p>একসঙ্গে অনেকগুলো ছবি বেছে নিতে পারেন। যোগ করার পর প্রতিটা ছবির ক্রম বদলানো, সরানো, ব্রাইটনেস আর কনট্রাস্ট ঠিক করা যাবে।</p>
    <div class="sample-note">এই টুলটি <strong>ডেমো</strong> হিসেবে চালানো যায়। ভবিষ্যতে ব্যবহার লগইন-গেটেড হওয়ার কথা — তখন লগইন করে ব্যবহার করতে হবে।</div>

    <label class="drop-zone drop-zone-lg" id="dropZone" for="imgInput">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m17 8-5-5-5 5"/><path d="M12 3v12"/></svg>
      <p>ছবি বেছে নিন বা এখানে টেনে ছাড়ুন</p>
      <small>JPG, PNG, WebP — একাধিক ছবি একসঙ্গে যোগ করা যায়</small>
    </label>
    <input type="file" id="imgInput" accept="image/*" multiple hidden>

    <div class="thumb-list" id="thumbList"></div>
    <p class="marks-note" id="emptyMsg">এখনো কোনো ছবি যোগ করা হয়নি। উপরের বাক্সে ক্লিক করে ছবি বেছে নিন।</p>

    <div class="tool-actions">
      <button class="btn btn-primary" id="exportBtn" type="button" disabled>PDF ডাউনলোড করুন</button>
      <button class="btn btn-ghost" id="previewBtn" type="button" disabled>প্রিভিউ</button>
      <button class="btn btn-ghost" id="sortBtn" type="button" disabled>নাম অনুযায়ী সাজান</button>
      <button class="btn btn-ghost" id="printBtn" type="button" disabled>প্রিন্ট / PDF হিসেবে সংরক্ষণ (বিকল্প)</button>
      <button class="btn btn-danger" id="clearBtn" type="button" disabled>সব মুছে ফেলুন</button>
    </div>
    <div class="tool-error" id="libError" hidden>PDF লাইব্রেরি লোড হয়নি — ইন্টারনেট দেখে আবার চেষ্টা করুন। অথবা নিচের "প্রিন্ট / PDF হিসেবে সংরক্ষণ" বোতামে প্রিন্ট ডায়ালগ থেকে PDF হিসেবে সংরক্ষণ করুন।</div>
    <div class="tool-note" id="statusMsg" hidden></div>
  </div>

  <div class="print-area" id="printArea" aria-hidden="true"></div>

  <div class="preview-modal" id="previewModal" hidden role="dialog" aria-label="ছবির প্রিভিউ">
    <div class="preview-box">
      <div class="preview-head">
        <h3>ছবির প্রিভিউ</h3>
        <button class="btn btn-ghost btn-sm2" id="previewCloseBtn" type="button">বন্ধ করুন</button>
      </div>
      <div class="preview-grid" id="previewGrid"></div>
    </div>
  </div>

  <section class="tool-card">
    <h2>কীভাবে ব্যবহার করবেন</h2>
    <div class="steps-grid">
      <div class="step-card"><span class="step-num">১</span><h3>ছবি যোগ করুন</h3><p>উপরের বাক্সে ক্লিক করে এক বা একাধিক ছবি বেছে নিন, অথবা ছবি টেনে ছাড়ুন।</p></div>
      <div class="step-card"><span class="step-num">২</span><h3>সাজান</h3><p>উপরে / নিচে বোতামে বা নাম অনুযায়ী সাজান — PDF-এ ছবিগুলো সেই ক্রমেই বসবে।</p></div>
      <div class="step-card"><span class="step-num">৩</span><h3>সেটিংস ঠিক করুন</h3><p>প্রতিটা ছবির ব্রাইটনেস ও কনট্রাস্ট স্লাইডার ঘুরিয়ে দেখুন — প্রিভিউতে সঙ্গে সঙ্গে বদলাবে।</p></div>
      <div class="step-card"><span class="step-num">৪</span><h3>PDF ডাউনলোড করুন</h3><p>PDF ডাউনলোড করুন চাপুন — প্রতিটা ছবি A4 পাতায়, অনুপাত ঠিক রেখে বসবে।</p></div>
    </div>
    <p class="marks-note" style="margin-top:14px">ছবি আপনার ডিভাইসেই প্রক্রিয়া হয়; Nlithx-এর সার্ভারে ছবি পাঠানো হয় না।</p>
    <h2 style="margin-top:22px">PDF-এর নিয়ম</h2>
    <table class="grade-table">
      <thead><tr><th>বিষয়</th><th>নিয়ম</th></tr></thead>
      <tbody>
        <tr><td>পাতার আকার</td><td>A4 (২১০ × ২৯৭ মিমি)</td></tr>
        <tr><td>ছবির ক্রম</td><td>তালিকার ক্রমেই পাতা সাজে — উপরে/নিচে বোতামে বদলানো যায়</td></tr>
        <tr><td>ছবির অনুপাত</td><td>আসল অনুপাত ঠিক থাকে, পাতার ভেতরে ফিট হয়</td></tr>
        <tr><td>ব্রাইটনেস / কনট্রাস্ট</td><td>৫০%–১৫০% — প্রিভিউ ও PDF দুটোতেই একইভাবে যায়</td></tr>
        <tr><td>ফাইলের নাম</td><td>nlithx-images.pdf</td></tr>
      </tbody>
    </table>
  </section>

  <section class="tool-card">
    <h2>প্রশ্নোত্তর</h2>
    <div class="faq-list">
      <details><summary>একসঙ্গে কয়টা ছবি PDF করা যায়?</summary><p>সংখ্যার কোনো কঠিন সীমা নেই — তবে অনেক বড় ছবি একসঙ্গে দিলে ব্রাউজার ধীর হতে পারে। ভালো ফলের জন্য ছবিগুলো আগে একটু ছোট করে নিলে PDF হালকা হয়।</p></details>
      <details><summary>ছবির ক্রম কি বদলানো যায়?</summary><p>হ্যাঁ। প্রতিটা ছবির কার্ডে উপরে ও নিচে নেওয়ার বোতাম আছে — PDF-এ ছবিগুলো সেই ক্রমেই বসবে।</p></details>
      <details><summary>PDF ডাউনলোড না হলে কী করব?</summary><p>PDF লাইব্রেরি ইন্টারনেট থেকে লোড হয়। লোড না হলে সৎ বার্তা দেখাবে — তখন ইন্টারনেট সংযোগ দেখে পাতাটি আবার লোড করুন, অথবা "প্রিন্ট / PDF হিসেবে সংরক্ষণ" বোতামে ব্রাউজারের প্রিন্ট ডায়ালগ থেকে PDF হিসেবে সংরক্ষণ করুন।</p></details>
      <details><summary>আমার ছবি কি সার্ভারে যাবে?</summary><p>না। ছবি শুধু আপনার ব্রাউজারেই থাকে, কোথাও আপলোড হয় না।</p></details>
    </div>
  </section>

  <section style="margin: 28px 0 48px;">
    <div class="sec-head"><div><h2>সম্পর্কিত টুল</h2><p>পড়াশোনার আরও দরকারি টুল দেখুন।</p></div></div>
    <div class="related-grid">
      <a class="related-card" href="cgpa-calculator.php"><span class="related-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="2" width="16" height="20" rx="2"/><path d="M8 6h8M8 11h.01M12 11h.01M16 11h.01M8 15h.01M12 15h.01M16 15h.01M8 19h.01M12 19h.01M16 19h.01"/></svg></span><h3>CGPA ক্যালকুলেটর</h3><p>সেমিস্টার ধরে CGPA হিসাব করুন।</p></a>
      <a class="related-card" href="target-cgpa-calculator.php"><span class="related-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg></span><h3>টার্গেট CGPA ক্যালকুলেটর</h3><p>লক্ষ্য CGPA পেতে আর কত GPA দরকার দেখুন।</p></a>
      <a class="related-card" href="ssc-gpa-calculator.php"><span class="related-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10 12 5 2 10l10 5 10-5Z"/><path d="M6 12v5c0 1.7 2.7 3 6 3s6-1.3 6-3v-5"/></svg></span><h3>SSC GPA ক্যালকুলেটর</h3><p>নম্বর থেকে SSC GPA বের করুন।</p></a>
      <a class="related-card" href="hsc-gpa-calculator.php"><span class="related-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/></svg></span><h3>HSC GPA ক্যালকুলেটর</h3><p>নম্বর থেকে HSC GPA বের করুন।</p></a>
    </div>
  </section>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script>
(function () {
  // ছবির তালিকা: {name, dataUrl, brightness(%), contrast(%)}
  var images = [];
  var input = document.getElementById('imgInput');
  var dropZone = document.getElementById('dropZone');
  var thumbList = document.getElementById('thumbList');
  var emptyMsg = document.getElementById('emptyMsg');
  var exportBtn = document.getElementById('exportBtn');
  var printBtn = document.getElementById('printBtn');
  var clearBtn = document.getElementById('clearBtn');
  var sortBtn = document.getElementById('sortBtn');
  var previewBtn = document.getElementById('previewBtn');
  var previewModal = document.getElementById('previewModal');
  var previewGrid = document.getElementById('previewGrid');
  var libError = document.getElementById('libError');
  var statusMsg = document.getElementById('statusMsg');

  function filterOf(img) { return 'brightness(' + img.brightness + '%) contrast(' + img.contrast + '%)'; }

  function render() {
    thumbList.innerHTML = '';
    emptyMsg.style.display = images.length ? 'none' : '';
    exportBtn.disabled = printBtn.disabled = clearBtn.disabled = sortBtn.disabled = previewBtn.disabled = images.length === 0;
    images.forEach(function (img, i) {
      var card = document.createElement('div');
      card.className = 'thumb-card';
      card.innerHTML =
        '<img alt="" src="' + img.dataUrl + '" style="filter:' + filterOf(img) + '">' +
        '<div class="thumb-name">' + (i + 1) + '. ' + escapeHtml(img.name) + '</div>' +
        '<label class="slider-row"><span>ব্রাইটনেস</span><input type="range" min="50" max="150" value="' + img.brightness + '" data-k="brightness" aria-label="ব্রাইটনেস"><b>' + img.brightness + '%</b></label>' +
        '<label class="slider-row"><span>কনট্রাস্ট</span><input type="range" min="50" max="150" value="' + img.contrast + '" data-k="contrast" aria-label="কনট্রাস্ট"><b>' + img.contrast + '%</b></label>' +
        '<div class="thumb-btns">' +
        '<button class="btn btn-ghost" type="button" data-act="up"' + (i === 0 ? ' disabled' : '') + '>উপরে</button>' +
        '<button class="btn btn-ghost" type="button" data-act="down"' + (i === images.length - 1 ? ' disabled' : '') + '>নিচে</button>' +
        '<button class="btn btn-danger" type="button" data-act="remove">সরান</button>' +
        '</div>';
      card.querySelectorAll('input[type="range"]').forEach(function (r) {
        r.addEventListener('input', function () {
          img[r.dataset.k] = parseInt(r.value, 10);
          r.parentElement.querySelector('b').textContent = r.value + '%';
          card.querySelector('img').style.filter = filterOf(img);
        });
      });
      card.querySelectorAll('[data-act]').forEach(function (b) {
        b.addEventListener('click', function () {
          var act = b.dataset.act;
          if (act === 'remove') images.splice(i, 1);
          else if (act === 'up' && i > 0) { var t = images[i - 1]; images[i - 1] = images[i]; images[i] = t; }
          else if (act === 'down' && i < images.length - 1) { var t2 = images[i + 1]; images[i + 1] = images[i]; images[i] = t2; }
          render();
        });
      });
      thumbList.appendChild(card);
    });
  }

  function escapeHtml(s) { return s.replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); }

  function addFiles(files) {
    Array.prototype.forEach.call(files, function (f) {
      if (!f.type || f.type.indexOf('image/') !== 0) return;
      var reader = new FileReader();
      reader.onload = function (e) { images.push({ name: f.name, dataUrl: e.target.result, brightness: 100, contrast: 100 }); render(); };
      reader.readAsDataURL(f);
    });
  }

  input.addEventListener('change', function () { addFiles(input.files); input.value = ''; });
  dropZone.addEventListener('dragover', function (e) { e.preventDefault(); dropZone.classList.add('drag'); });
  dropZone.addEventListener('dragleave', function () { dropZone.classList.remove('drag'); });
  dropZone.addEventListener('drop', function (e) { e.preventDefault(); dropZone.classList.remove('drag'); addFiles(e.dataTransfer.files); });

  clearBtn.addEventListener('click', function () { images = []; statusMsg.hidden = true; render(); });

  sortBtn.addEventListener('click', function () {
    images.sort(function (a, b) { return a.name.localeCompare(b.name); });
    render();
  });

  previewBtn.addEventListener('click', function () {
    previewGrid.innerHTML = images.map(function (img, i) {
      return '<figure><img src="' + img.dataUrl + '" style="filter:' + filterOf(img) + '" alt="' + escapeHtml(img.name) + '"><figcaption class="thumb-name">' + (i + 1) + '. ' + escapeHtml(img.name) + '</figcaption></figure>';
    }).join('');
    previewModal.hidden = false;
  });
  document.getElementById('previewCloseBtn').addEventListener('click', function () { previewModal.hidden = true; });
  previewModal.addEventListener('click', function (e) { if (e.target === previewModal) previewModal.hidden = true; });

  printBtn.addEventListener('click', function () {
    var area = document.getElementById('printArea');
    area.innerHTML = images.map(function (img) {
      return '<img src="' + img.dataUrl + '" style="filter:' + filterOf(img) + '" alt="">';
    }).join('');
    window.print();
  });

  exportBtn.addEventListener('click', function () {
    libError.hidden = true; statusMsg.hidden = true;
    // jsPDF CDN লোড না হলে ভুয়া সফল বার্তা নয় — সৎ বার্তা দেখাও
    if (!window.jspdf || !window.jspdf.jsPDF) {
      libError.hidden = false;
      return;
    }
    var doc = new window.jspdf.jsPDF({ unit: 'mm', format: 'a4', orientation: 'portrait' });
    var pageW = 210, pageH = 297, margin = 10;
    var done = 0, failed = 0;
    images.forEach(function (img, idx) {
      var im = new Image();
      im.onload = function () {
        // স্লাইডারের filter canvas-এ প্রয়োগ: ctx.filter একই মান পায়
        var maxW = pageW - margin * 2, maxH = pageH - margin * 2;
        var scale = Math.min(maxW / im.naturalWidth, maxH / im.naturalHeight, 1);
        var w = im.naturalWidth * scale, h = im.naturalHeight * scale;
        var canvas = document.createElement('canvas');
        canvas.width = im.naturalWidth; canvas.height = im.naturalHeight;
        var ctx = canvas.getContext('2d');
        ctx.filter = filterOf(img);
        ctx.drawImage(im, 0, 0);
        if (idx > 0) doc.addPage('a4', 'portrait');
        doc.addImage(canvas.toDataURL('image/jpeg', 0.92), 'JPEG', (pageW - w) / 2, (pageH - h) / 2, w, h);
        done++;
        if (done + failed === images.length) finish();
      };
      im.onerror = function () { failed++; if (done + failed === images.length) finish(); };
      im.src = img.dataUrl;
    });
    function finish() {
      if (done === 0) { libError.hidden = false; return; }
      doc.save('nlithx-images.pdf');
      statusMsg.hidden = false;
      statusMsg.textContent = done + 'টি ছবি দিয়ে PDF তৈরি হয়েছে।' + (failed ? ' ' + failed + 'টি ছবি পড়া যায়নি।' : '');
    }
  });

  render();
})();
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
