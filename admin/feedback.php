<?php
/**
 * Nlithx — অ্যাডমিন: মতামতের তালিকা (শুধু দেখা যায়)।
 * DB না থাকলে খালি-অবস্থার লেখা।
 */
require_once __DIR__ . '/includes/layout.php';
admin_require_login();

$db = nlithx_db();
$demo = ($db === null);
$items = [];
if ($db !== null) {
    $res = $db->query('SELECT f.id, f.message, f.created_at, u.full_name, u.email FROM feedback f LEFT JOIN users u ON u.id = f.user_id ORDER BY f.created_at DESC, f.id DESC');
    if ($res) {
        while ($row = $res->fetch_assoc()) $items[] = $row;
    }
}

admin_page_head('মতামত', 'feedback.php');
?>
<section class="card">
  <div class="page-head">
    <div>
      <h2>সব মতামত (<?= bn_num(count($items)) ?>টি)</h2>
      <p><?= $demo ? 'ডেটাবেজ সংযুক্ত নয় — তাই তালিকা খালি।' : 'ব্যবহারকারীদের পাঠানো মতামত।' ?></p>
    </div>
  </div>
  <?php if ($demo): ?>
    <p class="empty" style="margin-top:16px"><strong>এখনো কোনো মতামত আসেনি</strong>ডেটাবেজ সংযুক্ত হলে ব্যবহারকারীদের পাঠানো মতামত এখানে দেখাবে।</p>
  <?php elseif (empty($items)): ?>
    <p class="empty" style="margin-top:16px"><strong>এখনো কোনো মতামত আসেনি</strong>ব্যবহারকারীরা মতামত পাঠালে এখানে দেখাবে।</p>
  <?php else: ?>
  <div class="table-wrap" style="margin-top:16px">
    <table class="admin-table">
      <thead><tr><th>পাঠিয়েছেন</th><th>বার্তা</th><th>তারিখ</th></tr></thead>
      <tbody>
      <?php foreach ($items as $f): ?>
        <tr>
          <td><strong><?= esc($f['full_name'] ?? 'নামহীন ব্যবহারকারী') ?></strong><br><span style="font-size:13px;color:#94a3b8"><?= esc($f['email'] ?? '') ?></span></td>
          <td><?= esc($f['message']) ?></td>
          <td style="white-space:nowrap"><?= bn_date($f['created_at']) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</section>
<?php admin_page_foot(); ?>
