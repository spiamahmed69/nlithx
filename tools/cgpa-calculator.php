<?php
$page_title = 'CGPA ক্যালকুলেটর — Nlithx';
$page_desc = 'UGC ৪.০০ স্কেলে সেমিস্টার ধরে CGPA হিসাব করুন — কোর্সের ক্রেডিট ও গ্রেড দিয়ে Nlithx-এর বিনামূল্যের CGPA ক্যালকুলেটর।';
$page_canonical_path = '/tools/cgpa-calculator.php';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="tool-hero">
  <div class="tool-wrap">
    <h1>CGPA ক্যালকুলেটর</h1>
    <p>প্রতিটা সেমিস্টারের কোর্সের ক্রেডিট আর গ্রেড বসান — মোট ক্রেডিট ও CGPA সঙ্গে সঙ্গে হিসাব হয়ে যাবে। UGC ৪.০০ স্কেল অনুযায়ী।</p>
  </div>
</section>

<div class="tool-wrap">
  <div class="tool-card">
    <h2>আপনার সেমিস্টার ও কোর্স</h2>
    <p>ডিফল্টে ১টি সেমিস্টার ও ৩টি কোর্স দেওয়া আছে — প্রয়োজনমতো সেমিস্টার বা কোর্স যোগ/বাদ করুন।</p>
    <div id="semList"></div>
    <div class="tool-actions">
      <button class="btn btn-ghost" id="addSemBtn" type="button">+ পরের সেমিস্টার যোগ করুন</button>
      <button class="btn btn-primary" id="calcBtn" type="button">CGPA হিসাব করুন</button>
    </div>
    <div class="sticky-summary" id="stickySummary">
      <span class="sum-item"><span class="sum-label">মোট ক্রেডিট</span><b id="totalCreditsOut">—</b></span>
      <span class="sum-item"><span class="sum-label">মোট CGPA</span><b id="totalCgpaOut">—</b></span>
    </div>
    <div class="result-box" id="resultBox" hidden>
      <div class="big" id="cgpaOut">—</div>
      <div class="sub" id="gradeOut"></div>
      <div class="detail" id="detailOut"></div>
    </div>
  </div>

  <section class="tool-card">
    <h2>সূত্র ও গ্রেড স্কেল</h2>
    <div class="formula-block">CGPA = Σ(ক্রেডিট × গ্রেড পয়েন্ট) / Σক্রেডিট</div>
    <p>প্রতিটা কোর্সের ক্রেডিটকে তার গ্রেড পয়েন্ট দিয়ে গুণ করে সব যোগ করা হয়, তারপর মোট ক্রেডিট দিয়ে ভাগ করা হয়। ফল ২ দশমিক পর্যন্ত দেখানো হয়।</p>
    <table class="grade-table">
      <thead><tr><th>গ্রেড</th><th>গ্রেড পয়েন্ট</th></tr></thead>
      <tbody>
        <tr><td>A+</td><td>৪.০০</td></tr>
        <tr><td>A</td><td>৩.৭৫</td></tr>
        <tr><td>A−</td><td>৩.৫০</td></tr>
        <tr><td>B+</td><td>৩.২৫</td></tr>
        <tr><td>B</td><td>৩.০০</td></tr>
        <tr><td>B−</td><td>২.৭৫</td></tr>
        <tr><td>C+</td><td>২.৫০</td></tr>
        <tr><td>C</td><td>২.২৫</td></tr>
        <tr><td>D</td><td>২.০০</td></tr>
        <tr><td>F</td><td>০.০০</td></tr>
      </tbody>
    </table>
    <p class="marks-note" style="margin-top:10px">যাচাই উদাহরণ: ৩ ক্রেডিট A (৩.৭৫) + ৩ ক্রেডিট B+ (৩.২৫) → (৩×৩.৭৫ + ৩×৩.২৫) / ৬ = ২১.০০ / ৬ = <strong>৩.৫০</strong>।</p>
  </section>

  <section class="tool-card">
    <h2>প্রশ্নোত্তর</h2>
    <div class="faq-list">
      <details><summary>CGPA কীভাবে হিসাব করা হয়?</summary><p>প্রতিটা কোর্সের ক্রেডিট × গ্রেড পয়েন্ট যোগ করে মোট ক্রেডিট দিয়ে ভাগ করা হয়। যেমন ৩ ক্রেডিটের A (৩.৭৫) ও ৩ ক্রেডিটের B+ (৩.২৫) মিলে CGPA হয় ৩.৫০।</p></details>
      <details><summary>কোন স্কেল ব্যবহার করা হয়েছে?</summary><p>বাংলাদেশের বিশ্ববিদ্যালয় মঞ্জুরি কমিশন (UGC)-এর ৪.০০ স্কেল — A+ ৪.০০ থেকে F ০.০০ পর্যন্ত।</p></details>
      <details><summary>F গ্রেডের কোর্স কি হিসাবে আসে?</summary><p>হ্যাঁ — F-এর পয়েন্ট ০.০০ হলেও তার ক্রেডিট মোট ক্রেডিটে যোগ হয়, তাই CGPA কমে যায়।</p></details>
      <details><summary>সেমিস্টার কি একাধিক যোগ করা যায়?</summary><p>হ্যাঁ, "পরের সেমিস্টার যোগ করুন" চাপলে নতুন সেমিস্টার আসবে; প্রতিটা সেমিস্টারে আলাদা করে কোর্স যোগ করা যায়। প্রতিটা সেমিস্টারের GPA তার হেডারে দেখা যায়, আর সব সেমিস্টার মিলিয়ে একটাই মোট CGPA বের হয়।</p></details>
    </div>
  </section>

  <section style="margin: 28px 0 48px;">
    <div class="sec-head"><div><h2>সম্পর্কিত টুল</h2><p>পড়াশোনার আরও দরকারি টুল দেখুন।</p></div></div>
    <div class="related-grid">
      <a class="related-card" href="target-cgpa-calculator.php"><span class="related-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg></span><h3>টার্গেট CGPA ক্যালকুলেটর</h3><p>লক্ষ্য CGPA পেতে আর কত GPA দরকার দেখুন।</p></a>
      <a class="related-card" href="ssc-gpa-calculator.php"><span class="related-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10 12 5 2 10l10 5 10-5Z"/><path d="M6 12v5c0 1.7 2.7 3 6 3s6-1.3 6-3v-5"/></svg></span><h3>SSC GPA ক্যালকুলেটর</h3><p>নম্বর থেকে SSC GPA বের করুন।</p></a>
      <a class="related-card" href="hsc-gpa-calculator.php"><span class="related-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/></svg></span><h3>HSC GPA ক্যালকুলেটর</h3><p>নম্বর থেকে HSC GPA বের করুন।</p></a>
      <a class="related-card" href="image-to-pdf.php"><span class="related-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6"/></svg></span><h3>ছবি থেকে PDF</h3><p>ছবি সাজিয়ে এক ক্লিকে PDF বানান।</p></a>
    </div>
  </section>
</div>

<script>
(function () {
  // UGC ৪.০০ স্কেল: গ্রেড -> পয়েন্ট
  var GRADES = { 'A+': 4.00, 'A': 3.75, 'A-': 3.50, 'B+': 3.25, 'B': 3.00, 'B-': 2.75, 'C+': 2.50, 'C': 2.25, 'D': 2.00, 'F': 0.00 };
  // সূত্র: CGPA = Σ(ক্রেডিট × গ্রেড পয়েন্ট) / Σক্রেডিট ; ফল ২ দশমিক
  // যাচাই: ৩ ক্রেডিট A (৩.৭৫) + ৩ ক্রেডিট B+ (৩.২৫) -> (৩×৩.৭৫+৩×৩.২৫)/৬ = ৩.৫০
  var semList = document.getElementById('semList');
  var semCount = 0;

  function gradeOptions(selected) {
    return Object.keys(GRADES).map(function (g) {
      return '<option value="' + g + '"' + (g === selected ? ' selected' : '') + '>' + g + ' (' + GRADES[g].toFixed(2) + ')</option>';
    }).join('');
  }

  function addCourse(courseBox, name, credit, grade) {
    var row = document.createElement('div');
    row.className = 'course-row';
    row.innerHTML =
      '<input class="tool-input" type="text" placeholder="কোর্সের নাম (যেমন: ডেটা স্ট্রাকচার)" value="' + (name || '') + '" aria-label="কোর্সের নাম">' +
      '<input class="tool-input credit" type="number" min="0" max="10" step="0.5" value="' + (credit != null ? credit : 3) + '" aria-label="ক্রেডিট">' +
      '<select class="tool-select grade" aria-label="গ্রেড">' + gradeOptions(grade || 'A') + '</select>' +
      '<button class="btn btn-danger" type="button">বাদ দিন</button>';
    row.querySelector('.btn-danger').addEventListener('click', function () { row.remove(); calculate(); });
    row.querySelectorAll('input, select').forEach(function (el) { el.addEventListener('input', calculate); el.addEventListener('change', calculate); });
    courseBox.appendChild(row);
  }

  function addSemester() {
    semCount++;
    var block = document.createElement('div');
    block.className = 'sem-block';
    block.innerHTML =
      '<div class="sem-head"><div class="sem-head-left"><h3>সেমিস্টার ' + semCount + '</h3><span class="sem-gpa">GPA: —</span></div>' +
      '<button class="btn btn-danger btn-sm2" type="button">সেমিস্টার বাদ দিন</button></div>' +
      '<div class="course-box"></div>' +
      '<button class="btn btn-ghost btn-sm2" type="button">+ কোর্স যোগ করুন</button>';
    var courseBox = block.querySelector('.course-box');
    block.querySelector('.btn-ghost').addEventListener('click', function () { addCourse(courseBox); });
    block.querySelector('.sem-head .btn-danger').addEventListener('click', function () { block.remove(); renumber(); calculate(); });
    semList.appendChild(block);
    return courseBox;
  }

  function renumber() {
    var n = 0;
    semList.querySelectorAll('.sem-block h3').forEach(function (h) { n++; h.textContent = 'সেমিস্টার ' + n; });
    semCount = n;
  }

  function calculate() {
    var totalPoints = 0, totalCredits = 0, courseCount = 0;
    // প্রতিটা সেমিস্টারের নিজের GPA হেডারে লাইভ দেখাও
    semList.querySelectorAll('.sem-block').forEach(function (block) {
      var sp = 0, sc = 0;
      block.querySelectorAll('.course-row').forEach(function (row) {
        var credit = parseFloat(row.querySelector('.credit').value);
        if (isNaN(credit) || credit <= 0) return;
        sp += credit * GRADES[row.querySelector('.grade').value];
        sc += credit;
      });
      var pill = block.querySelector('.sem-gpa');
      if (pill) pill.textContent = sc > 0 ? 'GPA: ' + (sp / sc).toFixed(2) : 'GPA: —';
    });
    semList.querySelectorAll('.course-row').forEach(function (row) {
      var credit = parseFloat(row.querySelector('.credit').value);
      if (isNaN(credit) || credit <= 0) return;
      var gp = GRADES[row.querySelector('.grade').value];
      totalPoints += credit * gp;
      totalCredits += credit;
      courseCount++;
    });
    var box = document.getElementById('resultBox');
    document.getElementById('totalCreditsOut').textContent = totalCredits > 0 ? totalCredits : '—';
    document.getElementById('totalCgpaOut').textContent = totalCredits > 0 ? (totalPoints / totalCredits).toFixed(2) : '—';
    if (totalCredits === 0) { box.hidden = true; return; }
    var cgpa = totalPoints / totalCredits;
    box.hidden = false;
    document.getElementById('cgpaOut').textContent = cgpa.toFixed(2);
    document.getElementById('gradeOut').textContent = courseCount + 'টি কোর্স · মোট ক্রেডিট ' + totalCredits;
    document.getElementById('detailOut').textContent = 'মোট পয়েন্ট ' + totalPoints.toFixed(2) + ' ÷ মোট ক্রেডিট ' + totalCredits + ' = ' + cgpa.toFixed(2);
  }

  document.getElementById('addSemBtn').addEventListener('click', function () { addSemester(); });
  document.getElementById('calcBtn').addEventListener('click', calculate);

  // ডিফল্ট: ১ সেমিস্টার, ৩ কোর্স (A, B+, A-)
  var first = addSemester();
  addCourse(first, 'কোর্স ১', 3, 'A');
  addCourse(first, 'কোর্স ২', 3, 'B+');
  addCourse(first, 'কোর্স ৩', 3, 'A-');
  calculate();
})();
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
