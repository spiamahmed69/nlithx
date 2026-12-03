<?php
/**
 * Nlithx — অ্যাডমিন: টিম সদস্যের তালিকা + যোগ/এডিট/মুছুন।
 * DB থাকলে আসল CRUD (prepared statement); DB না থাকলে ডেমো মোডে
 * নমুনা টিমের তালিকা।
 */
require_once __DIR__ . '/includes/layout.php';
admin_require_login();

$db = nlithx_db();
$demo = ($db === null);
$action = $_GET['action'] ?? 'list';
$flash_ok = '';
$flash_err = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (!admin_csrf_check()) {
        $flash_err = 'অনুরোধটি যাচাই করা যায়নি — পেজটি আবার খুলে চেষ্টা করুন।';
    } elseif ($demo) {
        $flash_err = 'ডেমো মোড — ডেটাবেজ সংযুক্ত নয়, তাই কিছুই সংরক্ষণ করা যাবে না।';
    } elseif (($_POST['form'] ?? '') === 'save') {
        $id = (int) ($_POST['id'] ?? 0);
        $name = trim((string) ($_POST['name'] ?? ''));
        $role = trim((string) ($_POST['role'] ?? ''));
        $bio = trim((string) ($_POST['bio'] ?? ''));
        $sort_order = (int) ($_POST['sort_order'] ?? 0);
        if ($name === '' || $role === '') {
            $flash_err = 'নাম আর পদ — দুটোই দিতে হবে।';
        } else {
            if ($id > 0) {
                $stmt = $db->prepare('UPDATE team_members SET name=?, role=?, bio=?, sort_order=? WHERE id=?');
                $stmt->bind_param('sssii', $name, $role, $bio, $sort_order, $id);
                $stmt->execute();
                $stmt->close();
                $flash_ok = 'টিম সদস্যের তথ্য হালনাগাদ হয়েছে।';
            } else {
                $stmt = $db->prepare('INSERT INTO team_members (name, role, bio, sort_order, is_sample) VALUES (?,?,?,?,0)');
                $stmt->bind_param('sssi', $name, $role, $bio, $sort_order);
                $stmt->execute();
                $stmt->close();
                $flash_ok = 'নতুন টিম সদস্য যোগ হয়েছে।';
            }
            $action = 'list';
        }
    } elseif (($_POST['form'] ?? '') === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);
        $stmt = $db->prepare('SELECT name, is_sample FROM team_members WHERE id=? LIMIT 1');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $stmt->close();
        if ($row) {
            $stmt = $db->prepare('DELETE FROM team_members WHERE id=?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $stmt->close();
            $flash_ok = 'টিম সদস্যকে মুছে ফেলা হয়েছে।' . ((int) $row['is_sample'] === 1 ? ' (এটা নমুনা তথ্য ছিল।)' : '');
        } else {
            $flash_err = 'টিম সদস্যকে পাওয়া যায়নি।';
        }
        $action = 'list';
    }
}

$members = [];
if ($db !== null) {
    $res = $db->query('SELECT id, name, role, bio, sort_order, is_sample FROM team_members ORDER BY sort_order ASC, id ASC');
    if ($res) {
        while ($row = $res->fetch_assoc()) $members[] = $row;
    }
} else {
    $i = 1;
    foreach (sample_team_members() as $m) {
        $members[] = ['id' => $i++, 'name' => $m['name'], 'role' => $m['role'], 'bio' => $m['bio'], 'sort_order' => 0, 'is_sample' => 1];
    }
}

$edit = null;
if ($action === 'edit') {
    $id = (int) ($_GET['id'] ?? 0);
    if ($db !== null) {
        $stmt = $db->prepare('SELECT * FROM team_members WHERE id=? LIMIT 1');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $res = $stmt->get_result();
        $edit = $res ? $res->fetch_assoc() : null;
        $stmt->close();
    } else {
        foreach ($members as $m) {
            if ((int) $m['id'] === $id) $edit = $m;
        }
    }
    if ($edit === null) { $action = 'list'; $flash_err = 'টিম সদস্যকে পাওয়া যায়নি।'; }
}

admin_page_head('টিম', 'team.php');
if ($flash_ok !== '') echo '<p class="flash ok">' . esc($flash_ok) . '</p>';
if ($flash_err !== '') echo '<p class="flash err">' . esc($flash_err) . '</p>';
admin_flash();
?>

<?php if ($action === 'new' || $action === 'edit'): ?>
<section class="card">
  <div class="page-head">
    <h2><?= $action === 'new' ? 'টিমে সদস্য যোগ করুন' : 'টিম সদস্য এডিট করুন' ?></h2>
    <a class="btn btn-outline btn-sm" href="team.php">তালিকায় ফিরুন</a>
  </div>
  <?php if ($demo): ?>
  <p class="warn-box" style="margin-top:14px">ডেমো মোড — ডেটাবেজ সংযুক্ত নয়। ফর্মটা দেখা যাবে, কিন্তু সংরক্ষণ করা যাবে না।</p>
  <?php endif; ?>
  <form method="post" action="team.php" class="form-grid" style="margin-top:16px">
    <input type="hidden" name="csrf" value="<?= esc(admin_csrf_token()) ?>">
    <input type="hidden" name="form" value="save">
    <input type="hidden" name="id" value="<?= (int) ($edit['id'] ?? 0) ?>">
    <div class="form-row">
      <div class="field">
        <label for="name">নাম</label>
        <input type="text" id="name" name="name" value="<?= esc($edit['name'] ?? '') ?>" required>
      </div>
      <div class="field">
        <label for="role">পদ</label>
        <input type="text" id="role" name="role" value="<?= esc($edit['role'] ?? '') ?>" required>
      </div>
    </div>
    <div class="field">
      <label for="bio">পরিচয়</label>
      <textarea id="bio" name="bio" style="min-height:100px"><?= esc($edit['bio'] ?? '') ?></textarea>
    </div>
    <div class="field">
      <label for="sort_order">ক্রম (ছোট সংখ্যা আগে দেখাবে)</label>
      <input type="number" id="sort_order" name="sort_order" value="<?= (int) ($edit['sort_order'] ?? 0) ?>" min="0">
    </div>
    <div class="btn-row">
      <button type="submit" class="btn btn-primary">সংরক্ষণ করুন</button>
      <a class="btn btn-outline" href="team.php">বাতিল</a>
    </div>
  </form>
</section>

<?php else: ?>
<section class="card">
  <div class="page-head">
    <div>
      <h2>টিম সদস্য (<?= bn_num(count($members)) ?> জন)</h2>
      <p><?= $demo ? 'নমুনা টিমের তালিকা — আসল টিম নয়।' : 'ডেটাবেজের টিমের তালিকা।' ?></p>
    </div>
    <a class="btn btn-primary btn-sm" href="team.php?action=new">+ সদস্য যোগ করুন</a>
  </div>
  <?php if (empty($members)): ?>
    <p class="empty" style="margin-top:16px"><strong>এখনো কোনো টিম সদস্য যোগ করা হয়নি</strong>সদস্য যোগ করলে এখানে দেখাবে।</p>
  <?php else: ?>
  <div class="table-wrap" style="margin-top:16px">
    <table class="admin-table">
      <thead><tr><th>নাম</th><th>পদ</th><th>পরিচয়</th><th>কাজ</th></tr></thead>
      <tbody>
      <?php foreach ($members as $m): ?>
        <tr>
          <td><strong><?= esc($m['name']) ?></strong><?php if (!empty($m['is_sample'])): ?> <span class="sample-tag">নমুনা তথ্য</span><?php endif; ?></td>
          <td><?= esc($m['role']) ?></td>
          <td><?= esc($m['bio'] ?? '—') ?></td>
          <td style="white-space:nowrap">
            <a class="btn btn-outline btn-sm" href="team.php?action=edit&amp;id=<?= (int) $m['id'] ?>">এডিট</a>
            <form class="inline-form" method="post" action="team.php" onsubmit="return confirm('<?= !empty($m['is_sample']) ? 'এটা নমুনা তথ্য — মুছে ফেললে সাইটে আর নমুনা হিসেবে দেখাবে না। সত্যিই মুছবেন?' : 'সত্যিই মুছবেন?' ?>')">
              <input type="hidden" name="csrf" value="<?= esc(admin_csrf_token()) ?>">
              <input type="hidden" name="form" value="delete">
              <input type="hidden" name="id" value="<?= (int) $m['id'] ?>">
              <button type="submit" class="btn btn-danger btn-sm">মুছুন</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</section>
<?php endif; ?>

<?php admin_page_foot(); ?>
