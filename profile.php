<?php
// নিজের প্রোফাইল পাতা — ডেমো সেশন।
// লগইন না থাকলে লগইন পাতায় পাঠানো হয়।
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

if (!is_logged_in()) {
    header('Location: login.php');
    exit;
}
$user = current_demo_user();

$page_title = $user['name'] . ' — প্রোফাইল | Nlithx';
$page_desc = 'Nlithx-এ ' . $user['name'] . ' — ডেমো প্রোফাইল।';
$page_canonical_path = '/profile.php';
require_once __DIR__ . '/includes/header.php';

$pin = '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-3px"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>';
$mail = '<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-3px"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>';
$check = '<svg viewBox="0 0 24 24" width="18" height="18" fill="#fff" aria-hidden="true"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm-1.2 14.2-4-4 1.4-1.4 2.6 2.6 5.6-5.6 1.4 1.4-7 7Z"/></svg>';
$dots = '<svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor" aria-hidden="true"><circle cx="12" cy="5" r="1.8"/><circle cx="12" cy="12" r="1.8"/><circle cx="12" cy="19" r="1.8"/></svg>';
?>
<section class="section">
  <div class="container" style="max-width:760px">
    <div class="sample-note">এটি একটি <strong>ডেমো প্রোফাইল</strong> — আসল অ্যাকাউন্ট সিস্টেম শীঘ্রই আসছে। নিচের সব তথ্য নমুনা, আসল তথ্য নয়।</div>

    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:20px;box-shadow:0 10px 30px rgba(47,62,77,.10);overflow:hidden">
      <!-- ব্যানার -->
      <div style="height:150px;background:linear-gradient(135deg,#4f46e5,#7b5cff 55%,#14b8a6)"></div>

      <!-- অবতার + অ্যাকশন -->
      <div style="display:flex;align-items:flex-start;justify-content:space-between;padding:0 24px;margin-top:-52px">
        <span class="avatar <?= esc(avatar_class($user['name'])) ?>" style="width:104px;height:104px;font-size:34px;margin:0;border:4px solid #fff;flex:none"><?= esc(avatar_initials($user['name'])) ?></span>
        <span style="display:flex;gap:10px;margin-top:64px;position:relative">
          <button type="button" class="btn btn-outline btn-sm" id="editBtn" style="padding:8px 18px">Edit</button>
          <span style="position:relative">
            <button type="button" id="menuBtn" aria-label="আরও" aria-expanded="false" aria-haspopup="true" style="width:38px;height:38px;border-radius:50%;border:1px solid #e2e8f0;background:#fff;color:#475569;cursor:pointer;display:grid;place-items:center"><?= $dots ?></button>
            <span id="menuDrop" style="display:none;position:absolute;right:0;top:46px;min-width:210px;background:#fff;border:1px solid #e2e8f0;border-radius:12px;box-shadow:0 12px 30px rgba(47,62,77,.16);overflow:hidden;z-index:20">
              <button type="button" data-demo="ডেমো — সেটিংস শীঘ্রই আসছে" style="display:block;width:100%;text-align:left;padding:12px 16px;background:none;border:0;font:inherit;font-size:15px;color:#1e293b;cursor:pointer">Settings</button>
              <button type="button" id="copyLinkBtn" style="display:block;width:100%;text-align:left;padding:12px 16px;background:none;border:0;font:inherit;font-size:15px;color:#1e293b;cursor:pointer">Copy Profile Link</button>
              <a href="logout.php" style="display:block;padding:12px 16px;font-size:15px;color:#dc2626;text-decoration:none">Logout</a>
            </span>
          </span>
        </span>
      </div>

      <!-- পরিচয় -->
      <div style="padding:18px 24px 26px;text-align:center">
        <h1 style="font-size:26px;display:inline-flex;align-items:center;gap:8px;flex-wrap:wrap;justify-content:center">
          <?= esc($user['name']) ?>
          <span style="display:inline-flex;align-items:center;gap:4px;color:#4f46e5" title="ভেরিফায়েড (নমুনা)"><?= $check ?><span style="font-size:14px;font-weight:600">ভেরিফায়েড</span></span>
          <span class="sample-tag">নমুনা তথ্য</span>
        </h1>
        <p style="color:#64748b;margin-top:6px"><?= esc($user['university']) ?> · <?= esc($user['dept']) ?></p>
        <p style="color:#64748b;margin-top:4px"><?= $pin ?> <?= esc($user['location']) ?></p>
        <p style="margin-top:10px">
          <strong><?= bn_num($user['connections']) ?>টি কানেকশন</strong>
          <span class="sample-tag">নমুনা তথ্য</span>
          · <a href="explore.php">দেখুন</a>
        </p>
        <p style="margin-top:14px">
          <span class="chip" style="font-size:14px;padding:6px 14px"><?= $mail ?> <?= esc($user['email']) ?></span>
          <span class="sample-tag">নমুনা তথ্য</span>
        </p>
      </div>
    </div>

    <!-- About -->
    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:20px;box-shadow:0 10px 30px rgba(47,62,77,.08);padding:24px;margin-top:20px">
      <div class="sec-head" style="margin-bottom:12px"><div><h2 style="font-size:20px">About</h2></div></div>
      <p style="color:#334155;line-height:1.8"><?= esc($user['about']) ?></p>
    </div>

    <!-- Skills -->
    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:20px;box-shadow:0 10px 30px rgba(47,62,77,.08);padding:24px;margin-top:20px">
      <div class="sec-head" style="margin-bottom:12px"><div><h2 style="font-size:20px">Skills</h2></div></div>
      <?php if (!empty($user['skills'])): ?>
      <span class="chips" style="justify-content:flex-start">
        <?php foreach ($user['skills'] as $sk): ?><span class="chip" style="font-size:14px;padding:6px 14px"><?= esc($sk) ?></span><?php endforeach; ?>
      </span>
      <?php else: ?>
      <p style="color:#94a3b8">এখনো কোনো দক্ষতা যোগ করা হয়নি।</p>
      <?php endif; ?>
    </div>

    <!-- Interests -->
    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:20px;box-shadow:0 10px 30px rgba(47,62,77,.08);padding:24px;margin-top:20px">
      <div class="sec-head" style="margin-bottom:12px"><div><h2 style="font-size:20px">Interests</h2></div></div>
      <?php if (!empty($user['interests'])): ?>
      <span class="chips" style="justify-content:flex-start">
        <?php foreach ($user['interests'] as $in): ?><span class="chip teal" style="font-size:14px;padding:6px 14px"><?= esc($in) ?></span><?php endforeach; ?>
      </span>
      <?php else: ?>
      <p style="color:#94a3b8">এখনো কোনো আগ্রহ যোগ করা হয়নি।</p>
      <?php endif; ?>
    </div>
  </div>
</section>

<div id="demoToast" role="status" style="display:none;position:fixed;left:50%;bottom:24px;transform:translateX(-50%);background:#2f3e4d;color:#fff;padding:12px 20px;border-radius:999px;font-size:15px;box-shadow:0 10px 30px rgba(0,0,0,.25);z-index:50;max-width:90vw;text-align:center"></div>

<script>
(function () {
  var toast = document.getElementById('demoToast');
  var timer = null;
  function showToast(msg) {
    toast.textContent = msg;
    toast.style.display = 'block';
    clearTimeout(timer);
    timer = setTimeout(function () { toast.style.display = 'none'; }, 2600);
  }

  document.getElementById('editBtn').addEventListener('click', function () {
    showToast('ডেমো — প্রোফাইল সম্পাদনা শীঘ্রই আসছে');
  });

  var menuBtn = document.getElementById('menuBtn');
  var menuDrop = document.getElementById('menuDrop');
  menuBtn.addEventListener('click', function (e) {
    e.stopPropagation();
    var open = menuDrop.style.display === 'block';
    menuDrop.style.display = open ? 'none' : 'block';
    menuBtn.setAttribute('aria-expanded', open ? 'false' : 'true');
  });
  document.addEventListener('click', function () {
    menuDrop.style.display = 'none';
    menuBtn.setAttribute('aria-expanded', 'false');
  });
  menuDrop.addEventListener('click', function (e) { e.stopPropagation(); });

  menuDrop.querySelector('[data-demo]').addEventListener('click', function () {
    showToast(this.getAttribute('data-demo'));
    menuDrop.style.display = 'none';
  });

  document.getElementById('copyLinkBtn').addEventListener('click', function () {
    var url = window.location.href;
    function done() { showToast('লিংক কপি হয়েছে'); menuDrop.style.display = 'none'; }
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(url).then(done, function () { showToast('লিংক কপি করা যায়নি'); });
    } else {
      var ta = document.createElement('textarea');
      ta.value = url;
      document.body.appendChild(ta);
      ta.select();
      try { document.execCommand('copy'); done(); } catch (e) { showToast('লিংক কপি করা যায়নি'); }
      document.body.removeChild(ta);
    }
  });
})();
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
