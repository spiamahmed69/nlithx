<?php
/**
 * Nlithx — অ্যাডমিন: ছাত্রদের (ব্যবহারকারী) তালিকা।
 * শুধু দেখা যায় — এখান থেকে ছাত্র যোগ/মোছা যায় না।
 * DB না থাকলে খালি-অবস্থার লেখা (নমুনা ছাত্রের তালিকা এখানে দেখানো হয় না)।
 */
require_once __DIR__ . '/includes/layout.php';
admin_require_login();

$db = nlithx_db();
$demo = ($db === null);
$users = [];
if ($db !== null) {
    $res = $db->query('SELECT id, full_name, email, university, department, role, created_at FROM users ORDER BY id DESC');
    if ($res) {
        while ($row = $res->fetch_assoc()) $users[] = $row;
    }
}

admin_page_head('ছাত্র', 'users.php');
?>
<section class="card">
  <div class="page-head">
    <div>
      <h2>সব ব্যবহারকারী (<?= bn_num(count($users)) ?> জন)</h2>
      <p><?= $demo ? 'ডেটাবেজ সংযুক্ত নয় — তাই তালিকা খালি।' : 'ডেটাবেজের ব্যবহারকারীর তালিকা।' ?></p>
    </div>
  </div>
  <?php if ($demo): ?>
    <p class="empty" style="margin-top:16px"><strong>এখনো কোনো ছাত্রের তথ্য এখানে নেই</strong>ডেমো মোডে নমুনা ছাত্রের তালিকা দেখানো হয় না। ডেটাবেজ সংযুক্ত হলে রেজিস্টার করা ছাত্ররা এখানে দেখাবে।</p>
  <?php elseif (empty($users)): ?>
    <p class="empty" style="margin-top:16px"><strong>এখনো কেউ রেজিস্টার করেননি</strong>ছাত্ররা অ্যাকাউন্ট খুললে এখানে তাঁদের তালিকা দেখাবে।</p>
  <?php else: ?>
  <div class="table-wrap" style="margin-top:16px">
    <table class="admin-table">
      <thead><tr><th>নাম</th><th>ইমেইল</th><th>বিশ্ববিদ্যালয়</th><th>বিভাগ</th><th>ভূমিকা</th><th>যোগদানের তারিখ</th></tr></thead>
      <tbody>
      <?php foreach ($users as $u): ?>
        <tr>
          <td><strong><?= esc($u['full_name']) ?></strong></td>
          <td><?= esc($u['email']) ?></td>
          <td><?= esc($u['university'] !== '' && $u['university'] !== null ? $u['university'] : '—') ?></td>
          <td><?= esc($u['department'] !== '' && $u['department'] !== null ? $u['department'] : '—') ?></td>
          <td><span class="badge <?= $u['role'] === 'admin' ? 'badge-admin' : 'badge-student' ?>"><?= $u['role'] === 'admin' ? 'অ্যাডমিন' : 'ছাত্র' ?></span></td>
          <td><?= bn_date($u['created_at']) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</section>
<?php admin_page_foot(); ?>
