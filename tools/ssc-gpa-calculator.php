<?php
$page_title = 'SSC GPA ক্যালকুলেটর — Nlithx';
$page_desc = 'SSC পরীক্ষার নম্বর থেকে GPA হিসাব করুন — গ্রুপ অনুযায়ী বিষয়, ৪র্থ বিষয়ের বোনাসসহ Nlithx-এর বিনামূল্যের SSC GPA ক্যালকুলেটর।';
$page_canonical_path = '/tools/ssc-gpa-calculator.php';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="tool-hero">
  <div class="tool-wrap">
    <h1>SSC GPA ক্যালকুলেটর</h1>
    <p>গ্রুপ বেছে প্রতিটা বিষয়ের নম্বর বসান — গ্রেড আর GPA সঙ্গে সঙ্গে বের হয়ে যাবে। ঐচ্ছিক ৪র্থ বিষয়ের বোনাসও হিসাবে ধরা হয়।</p>
  </div>
</section>

<div class="tool-wrap">
  <div class="tool-card">
    <h2>গ্রুপ ও নম্বর</h2>
    <div class="form-grid-2" style="margin-bottom:18px">
      <div>
        <label class="tool-label" for="groupSel">গ্রুপ</label>
        <select class="tool-select" id="groupSel">
          <option value="science">বিজ্ঞান</option>
          <option value="business">ব্যবসায় শিক্ষা</option>
          <option value="humanities">মানবিক</option>
          <option value="vocational">ভোকেশনাল</option>
        </select>
      </div>
      <div>
        <label class="tool-label" for="fourthSel">৪র্থ বিষয় (ঐচ্ছিক)</label>
        <select class="tool-select" id="fourthSel"></select>
      </div>
    </div>
    <div id="subjectList"></div>
    <div style="margin-top:16px">
      <label class="tool-label" for="fourthMarks">৪র্থ বিষয়ের নম্বর (০–১০০, না থাকলে খালি রাখুন)</label>
      <input class="tool-input" id="fourthMarks" type="number" min="0" max="100" step="1" placeholder="যেমন: ৮৫" style="max-width:220px">
    </div>
    <div class="tool-actions">
      <button class="btn btn-primary" id="calcBtn" type="button">GPA হিসাব করুন</button>
      <button class="btn btn-ghost" id="resetBtn" type="button">রিসেট করুন</button>
    </div>
    <div class="result-panel">
      <h3>আপনার ফলাফল</h3>
      <div class="result-box" id="resultBox" hidden>
        <div class="big" id="gpaOut">—</div>
        <div class="sub" id="gradeOut"></div>
        <div class="detail" id="detailOut"></div>
      </div>
      <p class="marks-note" id="resultHint">এখনো হিসাব করা হয়নি — উপরে সব বিষয়ের নম্বর বসিয়ে "GPA হিসাব করুন" চাপুন।</p>
    </div>
  </div>

  <section class="tool-card">
    <h2>নিয়ম ও গ্রেডিং টেবিল</h2>
    <div class="formula-block">GPA = (মূল বিষয়গুলোর পয়েন্টের যোগফল + ৪র্থ বিষয়ের বোনাস) / মূল বিষয়ের সংখ্যা</div>
    <ul class="explain-list">
      <li>প্রতিটা বিষয়ের নম্বর থেকে গ্রেড পয়েন্ট বের করা হয় (নিচের টেবিল)।</li>
      <li>৪র্থ বিষয়ের বোনাস = (৪র্থ বিষয়ের পয়েন্ট − ২), তবে পয়েন্ট ২ বা তার কম হলে বোনাস ০। বোনাস মূল পয়েন্টের সঙ্গে যোগ হয়।</li>
      <li>কোনো মূল বিষয়ে F থাকলে ফল <strong>F</strong> — GPA হিসাব হয় না।</li>
      <li>ফল সর্বোচ্চ <strong>৫.০০</strong> — এর বেশি হলে ৫.০০ ধরা হয়।</li>
    </ul>
    <table class="grade-table">
      <thead><tr><th>নম্বর</th><th>গ্রেড</th><th>পয়েন্ট</th></tr></thead>
      <tbody>
        <tr><td>৮০–১০০</td><td>A+</td><td>৫.০০</td></tr>
        <tr><td>৭০–৭৯</td><td>A</td><td>৪.০০</td></tr>
        <tr><td>৬০–৬৯</td><td>A−</td><td>৩.৫০</td></tr>
        <tr><td>৫০–৫৯</td><td>B</td><td>৩.০০</td></tr>
        <tr><td>৪০–৪৯</td><td>C</td><td>২.০০</td></tr>
        <tr><td>৩৩–৩৯</td><td>D</td><td>১.০০</td></tr>
        <tr><td>০–৩২</td><td>F</td><td>০.০০</td></tr>
      </tbody>
    </table>
    <p class="marks-note" style="margin-top:10px">যাচাই উদাহরণ: সব মূল বিষয়ে A+ (৫.০০) → (১১ × ৫.০০) / ১১ = <strong>৫.০০</strong>।</p>
  </section>

  <section class="tool-card">
    <h2>প্রশ্নোত্তর</h2>
    <div class="faq-list">
      <details><summary>ভোকেশনাল গ্রুপে কোন বিষয়গুলো আছে?</summary><p>ভোকেশনাল বেছে নিলে সাধারণ বিষয়ের পাশাপাশি ট্রেড-সংক্রান্ত বিষয় দেখাবে — যেমন SSC-তে আত্মকর্মসংস্থান ও ব্যবসায় উদ্যোগ এবং ট্রেড-১। আপনার ট্রেড অনুযায়ী বিষয়ের নাম বোর্ডের সঙ্গে মিলিয়ে নিন।</p></details>
      <details><summary>৪র্থ বিষয়ের বোনাস কীভাবে কাজ করে?</summary><p>৪র্থ বিষয়ে A+ (৫.০০) পেলে বোনাস ৩.০০ (৫ − ২)। এই বোনাস মূল বিষয়গুলোর মোট পয়েন্টের সঙ্গে যোগ করে মূল বিষয়ের সংখ্যা দিয়ে ভাগ করা হয়। ৪র্থ বিষয়ে D (১.০০) বা F পেলে কোনো বোনাস মেলে না।</p></details>
      <details><summary>এক বিষয়ে ফেল করলে GPA কত হবে?</summary><p>কোনো মূল বিষয়ে F থাকলে ফল F — অন্য বিষয়ে যত ভালো নম্বরই থাকুক, GPA দেওয়া হয় না।</p></details>
      <details><summary>GPA কি ৫.০০-এর বেশি হতে পারে?</summary><p>না। বোনাসসহ হিসাব ৫.০০ ছাড়িয়ে গেলেও ফল সর্বোচ্চ ৫.০০ ধরা হয়।</p></details>
      <details><summary>এই হিসাব কি বোর্ডের অফিসিয়াল নিয়ম?</summary><p>হ্যাঁ — বাংলাদেশের শিক্ষা বোর্ডের গ্রেডিং ও ৪র্থ বিষয়ের বোনাসের সাধারণ নিয়ম অনুযায়ী হিসাব করা হয়। চূড়ান্ত ফল বোর্ডের প্রকাশিত ফলাফলই।</p></details>
    </div>
  </section>

  <section style="margin: 28px 0 48px;">
    <div class="sec-head"><div><h2>সম্পর্কিত টুল</h2><p>পড়াশোনার আরও দরকারি টুল দেখুন।</p></div></div>
    <div class="related-grid">
      <a class="related-card" href="hsc-gpa-calculator.php"><span class="related-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/></svg></span><h3>HSC GPA ক্যালকুলেটর</h3><p>নম্বর থেকে HSC GPA বের করুন।</p></a>
      <a class="related-card" href="cgpa-calculator.php"><span class="related-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="2" width="16" height="20" rx="2"/><path d="M8 6h8M8 11h.01M12 11h.01M16 11h.01M8 15h.01M12 15h.01M16 15h.01M8 19h.01M12 19h.01M16 19h.01"/></svg></span><h3>CGPA ক্যালকুলেটর</h3><p>সেমিস্টার ধরে CGPA হিসাব করুন।</p></a>
      <a class="related-card" href="target-cgpa-calculator.php"><span class="related-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg></span><h3>টার্গেট CGPA ক্যালকুলেটর</h3><p>লক্ষ্য CGPA পেতে আর কত GPA দরকার দেখুন।</p></a>
      <a class="related-card" href="image-to-pdf.php"><span class="related-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6"/></svg></span><h3>ছবি থেকে PDF</h3><p>ছবি সাজিয়ে এক ক্লিকে PDF বানান।</p></a>
    </div>
  </section>
</div>

<script>
(function () {
  // নম্বর -> {গ্রেড, পয়েন্ট}: ৮০+ A+ ৫, ৭০-৭৯ A ৪, ৬০-৬৯ A- ৩.৫, ৫০-৫৯ B ৩,
  // ৪০-৪৯ C ২, ৩৩-৩৯ D ১, ০-৩২ F ০
  function gradeOf(marks) {
    if (marks >= 80) return { g: 'A+', p: 5.00 };
    if (marks >= 70) return { g: 'A', p: 4.00 };
    if (marks >= 60) return { g: 'A-', p: 3.50 };
    if (marks >= 50) return { g: 'B', p: 3.00 };
    if (marks >= 40) return { g: 'C', p: 2.00 };
    if (marks >= 33) return { g: 'D', p: 1.00 };
    return { g: 'F', p: 0.00 };
  }
  // GPA -> গ্রেড: ৫.০০ A+, ৪.০০+ A, ৩.৫০+ A-, ৩.০০+ B, ২.০০+ C, ১.০০+ D, নইলে F
  function gpaGrade(gpa) {
    if (gpa >= 5) return 'A+';
    if (gpa >= 4) return 'A';
    if (gpa >= 3.5) return 'A-';
    if (gpa >= 3) return 'B';
    if (gpa >= 2) return 'C';
    if (gpa >= 1) return 'D';
    return 'F';
  }
  // সূত্র: GPA = (Σ মূল পয়েন্ট + max(০, ৪র্থ পয়েন্ট − ২)) / মূল বিষয়ের সংখ্যা ; সর্বোচ্চ ৫.০০
  // যাচাই: সব বিষয়ে A+ -> (১১×৫)/১১ = ৫.০০ ; কোনো মূল বিষয়ে F থাকলে ফল F
  var GROUPS = {
    science: {
      subjects: ['বাংলা ১ম পত্র', 'বাংলা ২য় পত্র', 'ইংরেজি ১ম পত্র', 'ইংরেজি ২য় পত্র', 'গণিত', 'পদার্থবিজ্ঞান', 'রসায়ন', 'জীববিজ্ঞান', 'বাংলাদেশ ও বিশ্বপরিচয়', 'তথ্য ও যোগাযোগ প্রযুক্তি', 'ধর্ম ও নৈতিক শিক্ষা'],
      fourth: ['উচ্চতর গণিত', 'কৃষিশিক্ষা', 'গার্হস্থ্য বিজ্ঞান']
    },
    humanities: {
      subjects: ['বাংলা ১ম পত্র', 'বাংলা ২য় পত্র', 'ইংরেজি ১ম পত্র', 'ইংরেজি ২য় পত্র', 'গণিত', 'বাংলাদেশ ও বিশ্বপরিচয়', 'ভূগোল ও পরিবেশ', 'ইতিহাস ও বিশ্বসভ্যতা', 'অর্থনীতি', 'পৌরনীতি ও নাগরিকতা', 'তথ্য ও যোগাযোগ প্রযুক্তি', 'ধর্ম ও নৈতিক শিক্ষা'],
      fourth: ['কৃষিশিক্ষা', 'গার্হস্থ্য বিজ্ঞান', 'উচ্চতর গণিত']
    },
    business: {
      subjects: ['বাংলা ১ম পত্র', 'বাংলা ২য় পত্র', 'ইংরেজি ১ম পত্র', 'ইংরেজি ২য় পত্র', 'গণিত', 'হিসাববিজ্ঞান', 'ব্যবসায় উদ্যোগ', 'ফিন্যান্স ও ব্যাংকিং', 'বাংলাদেশ ও বিশ্বপরিচয়', 'তথ্য ও যোগাযোগ প্রযুক্তি', 'ধর্ম ও নৈতিক শিক্ষা'],
      fourth: ['কৃষিশিক্ষা', 'গার্হস্থ্য বিজ্ঞান', 'অর্থনীতি']
    },
    vocational: {
      subjects: ['বাংলা ১ম পত্র', 'বাংলা ২য় পত্র', 'ইংরেজি ১ম পত্র', 'ইংরেজি ২য় পত্র', 'গণিত', 'পদার্থবিজ্ঞান', 'রসায়ন', 'তথ্য ও যোগাযোগ প্রযুক্তি', 'ধর্ম ও নৈতিক শিক্ষা', 'আত্মকর্মসংস্থান ও ব্যবসায় উদ্যোগ', 'ট্রেড-১ (তত্ত্বীয়)'],
      fourth: ['কৃষিশিক্ষা', 'গার্হস্থ্য বিজ্ঞান', 'উচ্চতর গণিত']
    }
  };
  var groupSel = document.getElementById('groupSel');
  var fourthSel = document.getElementById('fourthSel');
  var subjectList = document.getElementById('subjectList');

  function renderSubjects() {
    var g = GROUPS[groupSel.value];
    fourthSel.innerHTML = '<option value="">৪র্থ বিষয় নেই</option>' + g.fourth.map(function (s) { return '<option>' + s + '</option>'; }).join('');
    subjectList.innerHTML = '';
    g.subjects.forEach(function (name) {
      var row = document.createElement('div');
      row.className = 'subject-row';
      row.innerHTML = '<span class="subj-name">' + name + '</span>' +
        '<input class="tool-input marks" type="number" min="0" max="100" step="1" placeholder="নম্বর (০–১০০)" aria-label="' + name + ' নম্বর">' +
        '<span class="subj-grade">—</span>';
      row.querySelector('.marks').addEventListener('input', function () { updateGrades(); });
      subjectList.appendChild(row);
    });
    document.getElementById('resultBox').hidden = true;
    document.getElementById('resultHint').style.display = '';
  }

  function updateGrades() {
    subjectList.querySelectorAll('.subject-row').forEach(function (row) {
      var v = parseFloat(row.querySelector('.marks').value);
      var cell = row.querySelector('.subj-grade');
      if (isNaN(v) || v < 0 || v > 100) { cell.textContent = '—'; return; }
      var gr = gradeOf(v);
      cell.textContent = gr.g + ' (' + gr.p.toFixed(2) + ')';
    });
  }

  function calculate() {
    var g = GROUPS[groupSel.value];
    var sum = 0, count = 0, hasFail = false, missing = false;
    subjectList.querySelectorAll('.subject-row').forEach(function (row) {
      var v = parseFloat(row.querySelector('.marks').value);
      if (isNaN(v) || v < 0 || v > 100) { missing = true; return; }
      var gr = gradeOf(v);
      if (gr.g === 'F') hasFail = true;
      sum += gr.p; count++;
    });
    var box = document.getElementById('resultBox');
    var out = document.getElementById('gpaOut');
    var sub = document.getElementById('gradeOut');
    var detail = document.getElementById('detailOut');
    box.hidden = false;
    document.getElementById('resultHint').style.display = 'none';
    box.classList.remove('fail');
    if (missing) { out.textContent = '—'; sub.textContent = 'সব বিষয়ের নম্বর বসান'; detail.textContent = 'প্রতিটা মূল বিষয়ে ০ থেকে ১০০-এর মধ্যে নম্বর দিতে হবে।'; return; }
    if (hasFail) {
      box.classList.add('fail');
      out.textContent = 'F';
      sub.textContent = 'এক বা একাধিক মূল বিষয়ে F';
      detail.textContent = 'কোনো মূল বিষয়ে F থাকলে ফল F হয় — GPA দেওয়া হয় না।';
      return;
    }
    var bonus = 0, fourthInfo = '৪র্থ বিষয় ছাড়া';
    var fm = parseFloat(document.getElementById('fourthMarks').value);
    if (!isNaN(fm) && fm >= 0 && fm <= 100 && fourthSel.value) {
      var fp = gradeOf(fm).p;
      bonus = Math.max(0, fp - 2);
      fourthInfo = '৪র্থ বিষয় (' + fourthSel.value + '): ' + gradeOf(fm).g + ' (' + fp.toFixed(2) + '), বোনাস ' + bonus.toFixed(2);
    }
    var gpa = Math.min(5.00, (sum + bonus) / count);
    out.textContent = gpa.toFixed(2);
    sub.textContent = 'গ্রেড: ' + gpaGrade(gpa) + ' · ' + count + 'টি মূল বিষয়';
    detail.textContent = '(' + sum.toFixed(2) + ' + বোনাস ' + bonus.toFixed(2) + ') ÷ ' + count + ' = ' + gpa.toFixed(2) + '। ' + fourthInfo + '।';
  }

  groupSel.addEventListener('change', renderSubjects);
  document.getElementById('calcBtn').addEventListener('click', calculate);
  document.getElementById('resetBtn').addEventListener('click', function () {
    subjectList.querySelectorAll('.marks').forEach(function (m) { m.value = ''; });
    document.getElementById('fourthMarks').value = '';
    fourthSel.selectedIndex = 0;
    document.getElementById('resultBox').hidden = true;
    document.getElementById('resultHint').style.display = '';
    updateGrades();
  });
  document.getElementById('fourthMarks').addEventListener('input', updateGrades);
  renderSubjects();
})();
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
