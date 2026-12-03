<?php
/**
 * Nlithx — অ্যাডমিন: সুযোগের তালিকা + যোগ/এডিট/মুছুন।
 * DB থাকলে আসল CRUD (prepared statement); DB না থাকলে ডেমো মোডে
 * নমুনা সুযোগের তালিকা দেখাবে, সংরক্ষণ করা যাবে না।
 */
require_once __DIR__ . '/includes/layout.php';
admin_require_login();

$db = nlithx_db();
$demo = ($db === null);
$types = ['প্রতিযোগিতা', 'ইভেন্ট', 'ইন্টার্নশিপ', 'প্রশিক্ষণ', 'কর্মশালা'];
$action = $_GET['action'] ?? 'list';
$flash_ok = '';
$flash_err = '';

// ---- POST: সংরক্ষণ / মোছা ----
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (!admin_csrf_check()) {
        $flash_err = 'অনুরোধটি যাচাই করা যায়নি — পেজটি আবার খুলে চেষ্টা করুন।';
    } elseif ($demo) {
        $flash_err = 'ডেমো মোড — ডেটাবেজ সংযুক্ত নয়, তাই কিছুই সংরক্ষণ করা যাবে না।';
    } elseif (($_POST['form'] ?? '') === 'save') {
        $id = (int) ($_POST['id'] ?? 0);
        $type = trim((string) ($_POST['type'] ?? ''));
        $title = trim((string) ($_POST['title'] ?? ''));
        $organizer = trim((string) ($_POST['organizer'] ?? ''));
        $event_date = trim((string) ($_POST['event_date'] ?? ''));
        $location = trim((string) ($_POST['location'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));
        $apply_url = trim((string) ($_POST['apply_url'] ?? ''));
        if (!in_array($type, $types, true) || $title === '' || $organizer === '') {
            $flash_err = 'ধরন, শিরোনাম আর আয়োজক — তিনটেই দিতে হবে।';
        } else {
            if ($event_date === '') $event_date = null;
            if ($id > 0) {
                $stmt = $db->prepare('UPDATE opportunities SET type=?, title=?, organizer=?, event_date=?, location=?, description=?, apply_url=? WHERE id=?');
                $stmt->bind_param('sssssssi', $type, $title, $organizer, $event_date, $location, $description, $apply_url, $id);
                $stmt->execute();
                $stmt->close();
                $flash_ok = 'সুযোগটি হালনাগাদ হয়েছে।';
            } else {
                $stmt = $db->prepare('INSERT INTO opportunities (type, title, organizer, event_date, location, description, apply_url, is_sample) VALUES (?,?,?,?,?,?,?,0)');
                $stmt->bind_param('sssssss', $type, $title, $organizer, $event_date, $location, $description, $apply_url);
                $stmt->execute();
                $stmt->close();
                $flash_ok = 'নতুন সুযোগ যোগ হয়েছে।';
            }
            $action = 'list';
        }
    } elseif (($_POST['form'] ?? '') === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);
        $stmt = $db->prepare('SELECT title, is_sample FROM opportunities WHERE id=? LIMIT 1');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $stmt->close();
        if ($row) {
            $stmt = $db->prepare('DELETE FROM opportunities WHERE id=?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $stmt->close();
            $flash_ok = 'সুযোগটি মুছে ফেলা হয়েছে।' . ((int) $row['is_sample'] === 1 ? ' (এটা নমুনা সুযোগ ছিল।)' : '');
        } else {
            $flash_err = 'সুযোগটি পাওয়া যায়নি।';
        }
        $action = 'list';
    }
}

// ---- তালিকা ----
$opps = [];
if ($db !== null) {
    $res = $db->query('SELECT id, type, title, organizer, event_date, location, is_sample FROM opportunities ORDER BY id DESC');
    if ($res) {
        while ($row = $res->fetch_assoc()) $opps[] = $row;
    }
} else {
    foreach (sample_opportunities() as $o) {
        $opps[] = [
            'id' => $o['id'], 'type' => $o['type'], 'title' => $o['title'],
            'organizer' => $o['organizer'], 'event_date' => null, 'location' => $o['location'],
            'is_sample' => 1, 'date_label' => $o['date'],
        ];
    }
}

// ---- এডিট ফর্মের ডেটা ----
$edit = null;
if ($action === 'edit') {
    $id = (int) ($_GET['id'] ?? 0);
    if ($db !== null) {
        $stmt = $db->prepare('SELECT * FROM opportunities WHERE id=? LIMIT 1');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $res = $stmt->get_result();
        $edit = $res ? $res->fetch_assoc() : null;
        $stmt->close();
    } else {
        foreach (sample_opportunities() as $o) {
            if ($o['id'] === $id) {
                $edit = ['id' => $o['id'], 'type' => $o['type'], 'title' => $o['title'], 'organizer' => $o['organizer'], 'event_date' => '', 'location' => $o['location'], 'description' => $o['description'], 'apply_url' => ''];
            }
        }
    }
    if ($edit === null) { $action = 'list'; $flash_err = 'সুযোগটি পাওয়া যায়নি।'; }
}

admin_page_head('সুযোগ', 'opportunities.php');
if ($flash_ok !== '') echo '<p class="flash ok">' . esc($flash_ok) . '</p>';
if ($flash_err !== '') echo '<p class="flash err">' . esc($flash_err) . '</p>';
admin_flash();
?>

<?php if ($action === 'new' || $action === 'edit'): ?>
<section class="card">
  <div class="page-head">
    <h2><?= $action === 'new' ? 'নতুন সুযোগ যোগ করুন' : 'সুযোগ এডিট করুন' ?></h2>
    <a class="btn btn-outline btn-sm" href="opportunities.php">তালিকায় ফিরুন</a>
  </div>
  <?php if ($demo): ?>
  <p class="warn-box" style="margin-top:14px">ডেমো মোড — ডেটাবেজ সংযুক্ত নয়। ফর্মটা দেখা যাবে, কিন্তু সংরক্ষণ করা যাবে না।</p>
  <?php endif; ?>
  <form method="post" action="opportunities.php" class="form-grid" style="margin-top:16px">
    <input type="hidden" name="csrf" value="<?= esc(admin_csrf_token()) ?>">
    <input type="hidden" name="form" value="save">
    <input type="hidden" name="id" value="<?= (int) ($edit['id'] ?? 0) ?>">
    <div class="form-row">
      <div class="field">
        <label for="type">ধরন</label>
        <select id="type" name="type" required>
          <?php foreach ($types as $t): ?>
          <option value="<?= esc($t) ?>"<?= ($edit['type'] ?? '') === $t ? ' selected' : '' ?>><?= esc($t) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="field">
        <label for="event_date">তারিখ</label>
        <input type="date" id="event_date" name="event_date" value="<?= esc($edit['event_date'] ?? '') ?>">
      </div>
    </div>
    <div class="field">
      <label for="title">শিরোনাম</label>
      <input type="text" id="title" name="title" value="<?= esc($edit['title'] ?? '') ?>" required>
    </div>
    <div class="form-row">
      <div class="field">
        <label for="organizer">আয়োজক</label>
        <input type="text" id="organizer" name="organizer" value="<?= esc($edit['organizer'] ?? '') ?>" required>
      </div>
      <div class="field">
        <label for="location">স্থান</label>
        <input type="text" id="location" name="location" value="<?= esc($edit['location'] ?? '') ?>">
      </div>
    </div>
    <div class="field">
      <label for="description">বিবরণ</label>
      <textarea id="description" name="description"><?= esc($edit['description'] ?? '') ?></textarea>
    </div>
    <div class="field">
      <label for="apply_url">আবেদনের লিংক (যদি থাকে)</label>
      <input type="url" id="apply_url" name="apply_url" value="<?= esc($edit['apply_url'] ?? '') ?>" placeholder="https://">
    </div>
    <div class="btn-row">
      <button type="submit" class="btn btn-primary">সংরক্ষণ করুন</button>
      <a class="btn btn-outline" href="opportunities.php">বাতিল</a>
    </div>
  </form>
</section>

<?php else: ?>
<section class="card">
  <div class="page-head">
    <div>
      <h2>সব সুযোগ (<?= bn_num(count($opps)) ?>টি)</h2>
      <p><?= $demo ? 'নমুনা সুযোগের তালিকা — আসল সুযোগ নয়।' : 'ডেটাবেজের সুযোগের তালিকা।' ?></p>
    </div>
    <a class="btn btn-primary btn-sm" href="opportunities.php?action=new">+ নতুন সুযোগ</a>
  </div>
  <?php if (empty($opps)): ?>
    <p class="empty" style="margin-top:16px"><strong>এখনো কোনো সুযোগ যোগ করা হয়নি</strong>নতুন সুযোগ যোগ করলে এখানে দেখাবে।</p>
  <?php else: ?>
  <div class="table-wrap" style="margin-top:16px">
    <table class="admin-table">
      <thead><tr><th>শিরোনাম</th><th>ধরন</th><th>আয়োজক</th><th>তারিখ</th><th>স্থান</th><th>কাজ</th></tr></thead>
      <tbody>
      <?php foreach ($opps as $o): ?>
        <tr>
          <td><strong><?= esc($o['title']) ?></strong><?php if (!empty($o['is_sample'])): ?> <span class="sample-tag">নমুনা তথ্য</span><?php endif; ?></td>
          <td><span class="badge badge-type"><?= esc($o['type']) ?></span></td>
          <td><?= esc($o['organizer']) ?></td>
          <td><?= esc($o['date_label'] ?? bn_date($o['event_date'] ?? null)) ?></td>
          <td><?= esc($o['location'] ?? '—') ?></td>
          <td style="white-space:nowrap">
            <a class="btn btn-outline btn-sm" href="opportunities.php?action=edit&amp;id=<?= (int) $o['id'] ?>">এডিট</a>
            <form class="inline-form" method="post" action="opportunities.php" onsubmit="return confirm('<?= !empty($o['is_sample']) ? 'এটা নমুনা সুযোগ — মুছে ফেললে সাইটে আর নমুনা হিসেবে দেখাবে না। সত্যিই মুছবেন?' : 'সত্যিই মুছবেন?' ?>')">
              <input type="hidden" name="csrf" value="<?= esc(admin_csrf_token()) ?>">
              <input type="hidden" name="form" value="delete">
              <input type="hidden" name="id" value="<?= (int) $o['id'] ?>">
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
