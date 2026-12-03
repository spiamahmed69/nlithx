<?php
/**
 * Nlithx — অ্যাডমিন: ব্লগ পোস্টের তালিকা + যোগ/এডিট/মুছুন।
 * স্লাগ শিরোনাম থেকে নিজে নিজে তৈরি হয়। DB থাকলে আসল CRUD
 * (prepared statement); DB না থাকলে ডেমো মোডে নমুনা লেখার তালিকা।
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
        $title = trim((string) ($_POST['title'] ?? ''));
        $excerpt = trim((string) ($_POST['excerpt'] ?? ''));
        $body = trim((string) ($_POST['body'] ?? ''));
        $author = trim((string) ($_POST['author'] ?? ''));
        if ($title === '' || $body === '') {
            $flash_err = 'শিরোনাম আর লেখা — দুটোই দিতে হবে।';
        } else {
            if ($id > 0) {
                $slug = make_slug($title, $id);
                $stmt = $db->prepare('UPDATE blog_posts SET slug=?, title=?, excerpt=?, body=?, author=? WHERE id=?');
                $stmt->bind_param('sssssi', $slug, $title, $excerpt, $body, $author, $id);
                $stmt->execute();
                $stmt->close();
                $flash_ok = 'লেখাটি হালনাগাদ হয়েছে।';
            } else {
                $slug = make_slug($title);
                $stmt = $db->prepare("INSERT INTO blog_posts (slug, title, excerpt, body, author, is_sample, published_at) VALUES (?,?,?,?,?,0,NOW())");
                $stmt->bind_param('sssss', $slug, $title, $excerpt, $body, $author);
                $stmt->execute();
                $stmt->close();
                $flash_ok = 'নতুন লেখা যোগ হয়েছে।';
            }
            $action = 'list';
        }
    } elseif (($_POST['form'] ?? '') === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);
        $stmt = $db->prepare('SELECT title, is_sample FROM blog_posts WHERE id=? LIMIT 1');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $stmt->close();
        if ($row) {
            $stmt = $db->prepare('DELETE FROM blog_posts WHERE id=?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $stmt->close();
            $flash_ok = 'লেখাটি মুছে ফেলা হয়েছে।' . ((int) $row['is_sample'] === 1 ? ' (এটা নমুনা লেখা ছিল।)' : '');
        } else {
            $flash_err = 'লেখাটি পাওয়া যায়নি।';
        }
        $action = 'list';
    }
}

$posts = [];
if ($db !== null) {
    $res = $db->query('SELECT id, slug, title, excerpt, author, is_sample, published_at FROM blog_posts ORDER BY id DESC');
    if ($res) {
        while ($row = $res->fetch_assoc()) $posts[] = $row;
    }
} else {
    foreach (sample_blog_posts() as $p) {
        $posts[] = [
            'id' => $p['id'], 'slug' => '', 'title' => $p['title'], 'excerpt' => $p['excerpt'],
            'author' => '', 'is_sample' => 1, 'published_at' => null, 'date_label' => $p['date'],
        ];
    }
}

$edit = null;
if ($action === 'edit') {
    $id = (int) ($_GET['id'] ?? 0);
    if ($db !== null) {
        $stmt = $db->prepare('SELECT * FROM blog_posts WHERE id=? LIMIT 1');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $res = $stmt->get_result();
        $edit = $res ? $res->fetch_assoc() : null;
        $stmt->close();
    } else {
        $p = sample_blog_post($id);
        if ($p) {
            $edit = ['id' => $p['id'], 'title' => $p['title'], 'excerpt' => $p['excerpt'], 'body' => implode("\n\n", $p['body']), 'author' => ''];
        }
    }
    if ($edit === null) { $action = 'list'; $flash_err = 'লেখাটি পাওয়া যায়নি।'; }
}

admin_page_head('ব্লগ', 'blog.php');
if ($flash_ok !== '') echo '<p class="flash ok">' . esc($flash_ok) . '</p>';
if ($flash_err !== '') echo '<p class="flash err">' . esc($flash_err) . '</p>';
admin_flash();
?>

<?php if ($action === 'new' || $action === 'edit'): ?>
<section class="card">
  <div class="page-head">
    <h2><?= $action === 'new' ? 'নতুন ব্লগ লিখুন' : 'লেখা এডিট করুন' ?></h2>
    <a class="btn btn-outline btn-sm" href="blog.php">তালিকায় ফিরুন</a>
  </div>
  <?php if ($demo): ?>
  <p class="warn-box" style="margin-top:14px">ডেমো মোড — ডেটাবেজ সংযুক্ত নয়। ফর্মটা দেখা যাবে, কিন্তু সংরক্ষণ করা যাবে না।</p>
  <?php endif; ?>
  <form method="post" action="blog.php" class="form-grid" style="margin-top:16px">
    <input type="hidden" name="csrf" value="<?= esc(admin_csrf_token()) ?>">
    <input type="hidden" name="form" value="save">
    <input type="hidden" name="id" value="<?= (int) ($edit['id'] ?? 0) ?>">
    <div class="field">
      <label for="title">শিরোনাম</label>
      <input type="text" id="title" name="title" value="<?= esc($edit['title'] ?? '') ?>" required>
      <p class="hint">স্লাগ শিরোনাম থেকে নিজে নিজে তৈরি হবে।</p>
    </div>
    <div class="field">
      <label for="excerpt">সংক্ষেপ</label>
      <textarea id="excerpt" name="excerpt" style="min-height:80px"><?= esc($edit['excerpt'] ?? '') ?></textarea>
    </div>
    <div class="field">
      <label for="body">লেখা</label>
      <textarea id="body" name="body" style="min-height:220px"><?= esc($edit['body'] ?? '') ?></textarea>
    </div>
    <div class="field">
      <label for="author">লেখক</label>
      <input type="text" id="author" name="author" value="<?= esc($edit['author'] ?? '') ?>" placeholder="যেমন: Nlithx টিম">
    </div>
    <div class="btn-row">
      <button type="submit" class="btn btn-primary">সংরক্ষণ করুন</button>
      <a class="btn btn-outline" href="blog.php">বাতিল</a>
    </div>
  </form>
</section>

<?php else: ?>
<section class="card">
  <div class="page-head">
    <div>
      <h2>সব ব্লগ লেখা (<?= bn_num(count($posts)) ?>টি)</h2>
      <p><?= $demo ? 'নমুনা লেখার তালিকা — আসল লেখা নয়।' : 'ডেটাবেজের লেখার তালিকা।' ?></p>
    </div>
    <a class="btn btn-primary btn-sm" href="blog.php?action=new">+ নতুন লেখা</a>
  </div>
  <?php if (empty($posts)): ?>
    <p class="empty" style="margin-top:16px"><strong>এখনো কোনো লেখা যোগ করা হয়নি</strong>নতুন লেখা যোগ করলে এখানে দেখাবে।</p>
  <?php else: ?>
  <div class="table-wrap" style="margin-top:16px">
    <table class="admin-table">
      <thead><tr><th>শিরোনাম</th><th>লেখক</th><th>তারিখ</th><th>কাজ</th></tr></thead>
      <tbody>
      <?php foreach ($posts as $p): ?>
        <tr>
          <td><strong><?= esc($p['title']) ?></strong><?php if (!empty($p['is_sample'])): ?> <span class="sample-tag">নমুনা তথ্য</span><?php endif; ?><br><span style="font-size:13px;color:#94a3b8"><?= esc($p['excerpt'] ?? '') ?></span></td>
          <td><?= esc($p['author'] !== '' ? $p['author'] : '—') ?></td>
          <td><?= esc($p['date_label'] ?? bn_date($p['published_at'] ?? null)) ?></td>
          <td style="white-space:nowrap">
            <a class="btn btn-outline btn-sm" href="blog.php?action=edit&amp;id=<?= (int) $p['id'] ?>">এডিট</a>
            <form class="inline-form" method="post" action="blog.php" onsubmit="return confirm('<?= !empty($p['is_sample']) ? 'এটা নমুনা লেখা — মুছে ফেললে সাইটে আর নমুনা হিসেবে দেখাবে না। সত্যিই মুছবেন?' : 'সত্যিই মুছবেন?' ?>')">
              <input type="hidden" name="csrf" value="<?= esc(admin_csrf_token()) ?>">
              <input type="hidden" name="form" value="delete">
              <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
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
