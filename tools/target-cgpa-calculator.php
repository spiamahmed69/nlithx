<?php
$page_title = 'টার্গেট CGPA ক্যালকুলেটর — Nlithx';
$page_desc = 'লক্ষ্য CGPA পেতে বাকি সেমিস্টারে কত GPA দরকার — বর্তমান CGPA, সম্পন্ন ও মোট ক্রেডিট দিয়ে হিসাব করুন।';
$page_canonical_path = '/tools/target-cgpa-calculator.php';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="tool-hero">
  <div class="tool-wrap">
    <h1>টার্গেট CGPA ক্যালকুলেটর</h1>
    <p>লক্ষ্য CGPA ঠিক করুন — বাকি ক্রেডিটে গড়ে কত GPA পেতে হবে, সেটা এখনই জেনে নিন। লক্ষ্য সম্ভব না হলে সেটাও সৎভাবে জানিয়ে দেওয়া হবে।</p>
  </div>
</section>

<div class="tool-wrap">
  <div class="tool-card">
    <h2>আপনার তথ্য দিন</h2>
    <p>চারটি সংখ্যা বসালেই দরকারি GPA বের হয়ে যাবে।</p>
    <div class="form-grid-2">
      <div>
        <label class="tool-label" for="curCgpa">বর্তমান CGPA</label>
        <input class="tool-input" id="curCgpa" type="number" min="0" max="4" step="0.01" value="3.50" placeholder="যেমন: ৩.৫০">
      </div>
      <div>
        <label class="tool-label" for="doneCredits">সম্পন্ন ক্রেডিট</label>
        <input class="tool-input" id="doneCredits" type="number" min="0" step="1" value="60" placeholder="যেমন: ৬০">
      </div>
      <div>
        <label class="tool-label" for="totalCredits">মোট ক্রেডিট</label>
        <input class="tool-input" id="totalCredits" type="number" min="1" step="1" value="120" placeholder="যেমন: ১২০">
      </div>
      <div>
        <label class="tool-label" for="targetCgpa">লক্ষ্য CGPA</label>
        <input class="tool-input" id="targetCgpa" type="number" min="0" max="4" step="0.01" value="3.75" placeholder="যেমন: ৩.৭৫">
      </div>
    </div>
    <p class="marks-note" style="margin-top:10px">বাকি ক্রেডিট = মোট ক্রেডিট − সম্পন্ন ক্রেডিট — নিজে বের করে বসাতে হবে না।</p>
    <div class="tool-actions">
      <button class="btn btn-primary" id="calcBtn" type="button">হিসাব করুন</button>
    </div>
    <div class="result-box" id="resultBox" hidden>
      <div class="big" id="needOut">—</div>
      <div class="sub" id="needSub"></div>
      <div class="detail" id="needDetail"></div>
    </div>
    <div class="sticky-summary" id="stickySummary">
      <span class="sum-item"><span class="sum-label">বাকি ক্রেডিটে দরকারি GPA</span><b id="needOut2">—</b></span>
      <span class="sum-item"><span class="sum-label">সর্বোচ্চ সম্ভাব্য CGPA</span><b id="maxOut2">—</b></span>
    </div>
    <div class="tool-error" id="errBox" hidden></div>
  </div>

  <section class="tool-card">
    <h2>সূত্র</h2>
    <div class="formula-block">বাকি ক্রেডিট = মোট ক্রেডিট − সম্পন্ন ক্রেডিট<br>দরকারি GPA = (লক্ষ্য CGPA × মোট ক্রেডিট − বর্তমান CGPA × সম্পন্ন ক্রেডিট) / বাকি ক্রেডিট</div>
    <p>বাকি ক্রেডিটে এই গড় GPA পেলে শেষে আপনার CGPA ঠিক লক্ষ্য CGPA-তে গিয়ে পৌঁছাবে।</p>
    <p class="marks-note">যাচাই উদাহরণ: বর্তমান ৩.৫০, সম্পন্ন ৬০, মোট ১২০, লক্ষ্য ৩.৭৫ → বাকি ৬০, (৩.৭৫×১২০ − ৩.৫০×৬০) / ৬০ = (৪৫০ − ২১০) / ৬০ = <strong>৪.০০</strong>। অর্থাৎ বাকি সব কোর্সে A+ (৪.০০) পেতে হবে।</p>
    <h2 style="margin-top:22px">UGC ৪.০০ গ্রেড স্কেল</h2>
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
  </section>

  <section class="tool-card">
    <h2>প্রশ্নোত্তর</h2>
    <div class="faq-list">
      <details><summary>দরকারি GPA ৪.০০-এর বেশি এলে কী হবে?</summary><p>তাহলে এই লক্ষ্য আর সম্ভব নয় — বাকি সব কোর্সে A+ পেলেও লক্ষ্যে পৌঁছানো যাবে না। তখন সর্বোচ্চ সম্ভাব্য CGPA দেখানো হয়, যাতে বাস্তবসম্মত নতুন লক্ষ্য ঠিক করতে পারেন।</p></details>
      <details><summary>সর্বোচ্চ সম্ভাব্য CGPA কীভাবে বের হয়?</summary><p>বাকি সব ক্রেডিটে ৪.০০ (A+) ধরে: (বর্তমান CGPA × সম্পন্ন ক্রেডিট + ৪.০০ × বাকি ক্রেডিট) / (সম্পন্ন + বাকি ক্রেডিট)।</p></details>
      <details><summary>লক্ষ্য বর্তমান CGPA-র চেয়ে কম হলে?</summary><p>তাহলেও হিসাব চলবে — দরকারি GPA বর্তমানের চেয়ে কম আসবে, অর্থাৎ CGPA একটু কমলেও লক্ষ্য পূরণ হবে।</p></details>
      <details><summary>এই হিসাব কি সব বিশ্ববিদ্যালয়ে খাটে?</summary><p>৪.০০ স্কেলের যেকোনো বিশ্ববিদ্যালয়ে খাটে। আপনার বিশ্ববিদ্যালয়ের গ্রেড স্কেল ভিন্ন হলে ফল কিছুটা আলাদা হতে পারে।</p></details>
    </div>
  </section>

  <section style="margin: 28px 0 48px;">
    <div class="sec-head"><div><h2>সম্পর্কিত টুল</h2><p>পড়াশোনার আরও দরকারি টুল দেখুন।</p></div></div>
    <div class="related-grid">
      <a class="related-card" href="cgpa-calculator.php"><span class="related-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="2" width="16" height="20" rx="2"/><path d="M8 6h8M8 11h.01M12 11h.01M16 11h.01M8 15h.01M12 15h.01M16 15h.01M8 19h.01M12 19h.01M16 19h.01"/></svg></span><h3>CGPA ক্যালকুলেটর</h3><p>সেমিস্টার ধরে CGPA হিসাব করুন।</p></a>
      <a class="related-card" href="ssc-gpa-calculator.php"><span class="related-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10 12 5 2 10l10 5 10-5Z"/><path d="M6 12v5c0 1.7 2.7 3 6 3s6-1.3 6-3v-5"/></svg></span><h3>SSC GPA ক্যালকুলেটর</h3><p>নম্বর থেকে SSC GPA বের করুন।</p></a>
      <a class="related-card" href="hsc-gpa-calculator.php"><span class="related-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/></svg></span><h3>HSC GPA ক্যালকুলেটর</h3><p>নম্বর থেকে HSC GPA বের করুন।</p></a>
      <a class="related-card" href="image-to-pdf.php"><span class="related-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6"/></svg></span><h3>ছবি থেকে PDF</h3><p>ছবি সাজিয়ে এক ক্লিকে PDF বানান।</p></a>
    </div>
  </section>
</div>

<script>
(function () {
  // সূত্র: বাকি = মোট − সম্পন্ন ; দরকারি GPA = (লক্ষ্য×মোট − বর্তমান×সম্পন্ন) / বাকি
  // যাচাই: বর্তমান ৩.৫০, সম্পন্ন ৬০, মোট ১২০, লক্ষ্য ৩.৭৫ -> বাকি ৬০
  //   -> (৩.৭৫×১২০ − ৩.৫০×৬০)/৬০ = (৪৫০−২১০)/৬০ = ৪.০০
  // সর্বোচ্চ সম্ভাব্য CGPA = (বর্তমান×সম্পন্ন + ৪.০০×বাকি) / মোট
  function calculate() {
    var cur = parseFloat(document.getElementById('curCgpa').value);
    var done = parseFloat(document.getElementById('doneCredits').value);
    var total = parseFloat(document.getElementById('totalCredits').value);
    var target = parseFloat(document.getElementById('targetCgpa').value);
    var box = document.getElementById('resultBox');
    var err = document.getElementById('errBox');
    box.hidden = true; err.hidden = true;
    document.getElementById('needOut2').textContent = '—';
    document.getElementById('maxOut2').textContent = '—';
    if (isNaN(cur) || isNaN(done) || isNaN(target) || isNaN(total)) { err.hidden = false; err.textContent = 'চারটি ঘরেই সঠিক সংখ্যা বসান।'; return; }
    if (cur < 0 || cur > 4 || target < 0 || target > 4) { err.hidden = false; err.textContent = 'CGPA ০ থেকে ৪.০০-এর মধ্যে হতে হবে।'; return; }
    if (done < 0 || total <= 0) { err.hidden = false; err.textContent = 'সম্পন্ন ক্রেডিট ০ বা বেশি, আর মোট ক্রেডিট ০-এর বেশি হতে হবে।'; return; }
    if (total <= done) { err.hidden = false; err.textContent = 'মোট ক্রেডিট সম্পন্ন ক্রেডিটের চেয়ে বেশি হতে হবে — মোট ক্রেডিট সম্পন্ন ক্রেডিটের সমান বা কম হলে বাকি ক্রেডিট থাকে না, তাই দরকারি GPA বের করা যায় না।'; return; }
    var left = total - done;
    var need = (target * total - cur * done) / left;
    var maxPossible = (cur * done + 4.00 * left) / total;
    box.hidden = false;
    box.classList.remove('warn');
    if (need > 4.00) {
      // লক্ষ্য অসম্ভব — সৎ বার্তা + সর্বোচ্চ সম্ভাব্য CGPA
      box.classList.add('warn');
      document.getElementById('needOut').textContent = 'এই লক্ষ্য আর সম্ভব নয়';
      document.getElementById('needOut2').textContent = need.toFixed(2) + ' (অসম্ভব)';
      document.getElementById('maxOut2').textContent = maxPossible.toFixed(2);
      document.getElementById('needSub').textContent = 'দরকারি GPA হতো ' + need.toFixed(2) + ', যা ৪.০০-এর বেশি।';
      document.getElementById('needDetail').textContent = 'বাকি সব কোর্সে A+ (৪.০০) পেলেও আপনার সর্বোচ্চ সম্ভাব্য CGPA হবে ' + maxPossible.toFixed(2) + '। সেই অনুযায়ী নতুন লক্ষ্য ঠিক করুন।';
    } else if (need < 0) {
      document.getElementById('needOut').textContent = '০.০০';
      document.getElementById('needOut2').textContent = '০.০০';
      document.getElementById('maxOut2').textContent = maxPossible.toFixed(2);
      document.getElementById('needSub').textContent = 'লক্ষ্য এরই মধ্যে পূরণ হয়ে আছে।';
      document.getElementById('needDetail').textContent = 'বাকি কোর্সে যেকোনো ফল হলেও আপনার CGPA লক্ষ্যের উপরে থাকবে। সর্বোচ্চ সম্ভাব্য CGPA ' + maxPossible.toFixed(2) + '।';
    } else {
      document.getElementById('needOut').textContent = need.toFixed(2);
      document.getElementById('needOut2').textContent = need.toFixed(2);
      document.getElementById('maxOut2').textContent = maxPossible.toFixed(2);
      document.getElementById('needSub').textContent = 'বাকি ' + left + ' ক্রেডিটে গড়ে এই GPA দরকার';
      document.getElementById('needDetail').textContent = '(' + target.toFixed(2) + ' × ' + total + ' − ' + cur.toFixed(2) + ' × ' + done + ') ÷ ' + left + ' = ' + need.toFixed(2) + '। বাকি সব কোর্সে A+ পেলে সর্বোচ্চ CGPA হবে ' + maxPossible.toFixed(2) + '।';
    }
  }
  document.getElementById('calcBtn').addEventListener('click', calculate);
  ['curCgpa', 'doneCredits', 'totalCredits', 'targetCgpa'].forEach(function (id) {
    document.getElementById(id).addEventListener('input', calculate);
  });
  calculate();
})();
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
