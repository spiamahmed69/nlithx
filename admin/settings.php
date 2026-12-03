<?php
/**
 * Nlithx — অ্যাডমিন: সেটিংস।
 * পাসওয়ার্ড বদলানো (বর্তমান + নতুন, নতুন কমপক্ষে ৮ অক্ষর) + সাইট তথ্য।
 * DB না থাকলে পাসওয়ার্ড বদলানো যাবে না — সৎ বার্তা দেখাবে।
 */
require_once __DIR__ . '/includes/layout.php';
admin_require_login();

$db = nlithx_db();
$demo = ($db === null);
$flash_ok = '';
$flash_err = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (!admin_csrf_check()) {
        $flash_err = 'অনুরোধটি যাচাই করা যায়নি — পেজটি আবার খুলে চেষ্টা করুন।';
    } elseif ($demo) {
        $flash_err = 'ডেমো মোড — ডেটাবেজ সংযুক্ত নয়, তাই পাসওয়ার্ড বদলানো যাবে না।';
    } elseif (($_POST['form'] ?? '') === 'password') {
        $current = (string) ($_POST['current_password'] ?? '');
        $new = (string) ($_POST['new_password'] ?? '');
        $confirm = (string) ($_POST['confirm_password'] ?? '');
        $admin_id = (int) ($_SESSION['nlithx_admin_id'] ?? 0);
        if ($admin_id <= 0) {
            $flash_err = 'সেশন শেষ হয়ে গেছে — আবার লগইন করুন।';
        } elseif ($current === '' || $new === '' || $confirm === '') {
            $flash_err = 'তিনটে ঘরই পূরণ করুন।';
        } elseif (strlen($new) < 8) {
            $flash_err = 'নতুন পাসওয়ার্ড কমপক্ষে ৮ অক্ষরের হতে হবে।';
        } elseif ($new !== $confirm) {
            $flash_err = 'নতুন পাসওয়ার্ড আর নিশ্চিতকরণ মিলছে না।';
        } else {
            $stmt = $db->prepare('SELECT password_hash FROM users WHERE id=? LIMIT 1');
            $stmt->bind_param('i', $admin_id);
            $stmt->execute();
            $res = $stmt->get_result();
            $row = $res ? $res->fetch_assoc() : null;
            $stmt->close();
            if (!$row || !password_verify($current, $row['password_hash'])) {
                $flash_err = 'বর্তমান পাসওয়ার্ড ভুল হয়েছে।';
            } else {
                $hash = password_hash($new, PASSWORD_DEFAULT);
                $stmt = $db->prepare('UPDATE users SET password_hash=? WHERE id=?');
                $stmt->bind_param('si', $hash, $admin_id);
                $stmt->execute();
                $stmt->close();
                $flash_ok = 'পাসওয়ার্ড বদলে গেছে। পরেরবার নতুন পাসওয়ার্ড দিয়ে লগইন করুন।';
            }
        }
    }
}

admin_page_head('সেটিংস', 'settings.php');
if ($flash_ok !== '') echo '<p class="flash ok">' . esc($flash_ok) . '</p>';
if ($flash_err !== '') echo '<p class="flash err">' . esc($flash_err) . '</p>';
admin_flash();
?>

<div class="grid-2">
  <section class="card">
    <h2>পাসওয়ার্ড বদলান</h2>
    <?php if ($demo): ?>
      <p class="warn-box">ডেমো মোড — ডেটাবেজ সংযুক্ত নয়, তাই পাসওয়ার্ড বদলানো যাবে না। লাইভে ডেটাবেজ সংযুক্ত হলে এখান থেকে পাসওয়ার্ড বদলানো যাবে।</p>
    <?php else: ?>
      <p class="warn-box" style="margin-bottom:16px">প্রথম লগইনের পর ডিফল্ট পাসওয়ার্ড বদলে নিন। ডিফল্ট পাসওয়ার্ড রেখে সাইট চালাবেন না।</p>
      <form method="post" action="settings.php" class="form-grid">
        <input type="hidden" name="csrf" value="<?= esc(admin_csrf_token()) ?>">
        <input type="hidden" name="form" value="password">
        <div class="field">
          <label for="current_password">বর্তমান পাসওয়ার্ড</label>
          <input type="password" id="current_password" name="current_password" autocomplete="current-password" required>
        </div>
        <div class="field">
          <label for="new_password">নতুন পাসওয়ার্ড</label>
          <input type="password" id="new_password" name="new_password" autocomplete="new-password" required>
          <p class="hint">কমপক্ষে ৮ অক্ষর।</p>
        </div>
        <div class="field">
          <label for="confirm_password">নতুন পাসওয়ার্ড আবার লিখুন</label>
          <input type="password" id="confirm_password" name="confirm_password" autocomplete="new-password" required>
        </div>
        <div class="btn-row">
          <button type="submit" class="btn btn-primary">পাসওয়ার্ড বদলান</button>
        </div>
      </form>
    <?php endif; ?>
  </section>

  <section class="card">
    <h2>সাইটের তথ্য</h2>
    <div class="table-wrap">
      <table class="admin-table">
        <tbody>
          <tr><th style="width:45%">সাইটের নাম</th><td><?= esc(SITE_NAME) ?> (<?= esc(SITE_NAME_BN) ?>)</td></tr>
          <tr><th>লাইভ ঠিকানা</th><td><a href="<?= esc(SITE_URL) ?>/" target="_blank" rel="noopener"><?= esc(SITE_URL) ?>/</a></td></tr>
          <tr><th>অ্যাডমিন ঠিকানা</th><td><a href="<?= esc(SITE_URL) ?>/admin/" target="_blank" rel="noopener"><?= esc(SITE_URL) ?>/admin/</a></td></tr>
          <tr><th>ডেটাবেজ</th><td><?= $demo ? 'সংযুক্ত নয় (ডেমো মোড)' : 'সংযুক্ত — ' . esc(DB_NAME) . ' (' . esc(DB_HOST) . ')' ?></td></tr>
          <tr><th>অ্যাপের অবস্থা</th><td><?= APP_STATUS === 'coming_soon' ? 'শীঘ্রই আসছে' : esc(APP_STATUS) ?></td></tr>
          <tr><th>লগইন করা অ্যাডমিন</th><td><?= esc(admin_display_name()) ?> (<?= esc(admin_display_email()) ?>)</td></tr>
        </tbody>
      </table>
    </div>
    <p style="margin-top:14px;font-size:14px">অ্যাডমিন পেজ Google-এ আসে না — <code>robots.txt</code>-এ <code>Disallow: /admin/</code> দেওয়া আছে, আর প্রতিটা অ্যাডমিন পেজে <code>noindex, nofollow</code> মেটা আছে।</p>
  </section>
</div>

<?php admin_page_foot(); ?>
