<?php
$page_title = 'ছাত্রদের খুঁজুন — Nlithx';
$page_desc = 'Nlithx-এ সারা বাংলাদেশের ছাত্রদের খুঁজুন — প্রতিষ্ঠান, অবস্থান, আগ্রহ আর দক্ষতা দিয়ে ফিল্টার করুন।';
$page_canonical_path = '/explore.php';
require_once __DIR__ . '/includes/header.php';

$students = sample_students();

$pin = '<svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>';

// --- ফিল্টার মান (GET) ---
$f_q = trim($_GET['q'] ?? '');
$f_uni = trim($_GET['university'] ?? '');
$f_loc = trim($_GET['location'] ?? '');
$f_int = trim($_GET['interest'] ?? '');
$f_skill = trim($_GET['skill'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));

// --- ফিল্টার অপশন: ডেটা থেকে অনন্য মান ---
$unis = [];
$locs = [];
$ints = [];
$skills = [];
foreach ($students as $s) {
    if (!in_array($s['university'], $unis, true)) $unis[] = $s['university'];
    if (!in_array($s['location'], $locs, true)) $locs[] = $s['location'];
    foreach ($s['skills'] as $sk) {
        if (!in_array($sk, $skills, true)) $skills[] = $sk;
    }
    foreach ($s['interests'] as $in) {
        if (!in_array($in, $ints, true)) $ints[] = $in;
    }
}

// --- ফিল্টার + দ্রুত খোঁজ প্রয়োগ ---
$filtered = [];
foreach ($students as $s) {
    // দ্রুত খোঁজ: নাম, বিশ্ববিদ্যালয় বা দক্ষতা
    if ($f_q !== '') {
        $hay = [$s['name'], $s['university']];
        foreach ($s['skills'] as $sk) $hay[] = $sk;
        $hit = false;
        foreach ($hay as $v) {
            if (strpos($v, $f_q) !== false) { $hit = true; break; }
        }
        if (!$hit) continue;
    }
    if ($f_uni !== '' && $s['university'] !== $f_uni) continue;
    if ($f_loc !== '' && $s['location'] !== $f_loc) continue;
    if ($f_int !== '' && !in_array($f_int, $s['interests'], true)) continue;
    if ($f_skill !== '' && !in_array($f_skill, array_merge($s['skills'], $s['interests']), true)) continue;
    $filtered[] = $s;
}

$total = count($filtered);
$per_page = 6;
$total_pages = max(1, (int) ceil($total / $per_page));
if ($page > $total_pages) $page = $total_pages;
$offset = ($page - 1) * $per_page;
$shown_students = array_slice($filtered, $offset, $per_page);
$shown = count($shown_students);

// পেজিনেশন লিংকের জন্য বর্তমান ফিল্টার প্যারামিটার
$base_params = [];
if ($f_q !== '') $base_params['q'] = $f_q;
if ($f_uni !== '') $base_params['university'] = $f_uni;
if ($f_loc !== '') $base_params['location'] = $f_loc;
if ($f_int !== '') $base_params['interest'] = $f_int;
if ($f_skill !== '') $base_params['skill'] = $f_skill;
$page_url = function (int $p) use ($base_params): string {
    $params = $base_params;
    $params['page'] = $p;
    return 'explore.php?' . http_build_query($params);
};
$has_filter = $f_q !== '' || $f_uni !== '' || $f_loc !== '' || $f_int !== '' || $f_skill !== '';
?>

<section class="section">
  <div class="container">
    <div class="page-head">
      <h1>ছাত্রদের খুঁজুন</h1>
      <p>প্রতিষ্ঠান, অবস্থান, আগ্রহ আর দক্ষতা দিয়ে আপনার মতো ছাত্রদের খুঁজে বের করুন।</p>
    </div>
    <div class="sample-note">নিচের প্রোফাইলগুলো <strong>নমুনা তথ্য</strong> — আসল ছাত্রের তথ্য নয়। ছাত্ররা রেজিস্টার করলে এখানে তাঁদের আসল প্রোফাইল দেখাবে।</div>

    <div class="explore-layout">
      <!-- বাম সাইডবার: দ্রুত খোঁজ + ফিল্টার -->
      <aside class="filter-card" aria-label="খোঁজ আর ফিল্টার">
        <form method="get" action="explore.php">
          <div class="quick-search">
            <h2>Quick Search</h2>
            <label for="f-q">নাম, বিশ্ববিদ্যালয় বা দক্ষতা লিখে খুঁজুন</label>
            <input class="filter-input" id="f-q" type="search" name="q" value="<?= esc($f_q) ?>" placeholder="যেমন: রাহাত, ঢাকা, পাইথন">
          </div>

          <h2 class="filter-title">ফিল্টার</h2>
          <div class="filter-group">
            <label for="f-uni">প্রতিষ্ঠান</label>
            <select class="filter-select" id="f-uni" name="university">
              <option value="">সব প্রতিষ্ঠান</option>
              <?php foreach ($unis as $u): ?>
              <option value="<?= esc($u) ?>"<?= $f_uni === $u ? ' selected' : '' ?>><?= esc($u) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="filter-group">
            <label for="f-loc">লোকেশন</label>
            <select class="filter-select" id="f-loc" name="location">
              <option value="">সব লোকেশন</option>
              <?php foreach ($locs as $l): ?>
              <option value="<?= esc($l) ?>"<?= $f_loc === $l ? ' selected' : '' ?>><?= esc($l) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="filter-group">
            <label for="f-int">আগ্রহ</label>
            <select class="filter-select" id="f-int" name="interest">
              <option value="">সব আগ্রহ</option>
              <?php foreach ($ints as $in): ?>
              <option value="<?= esc($in) ?>"<?= $f_int === $in ? ' selected' : '' ?>><?= esc($in) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="filter-group">
            <label for="f-skill">দক্ষতা</label>
            <select class="filter-select" id="f-skill" name="skill">
              <option value="">সব দক্ষতা</option>
              <?php foreach ($skills as $sk): ?>
              <option value="<?= esc($sk) ?>"<?= $f_skill === $sk ? ' selected' : '' ?>><?= esc($sk) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="filter-actions">
            <button class="btn btn-primary btn-sm" type="submit">Apply</button>
            <a class="btn btn-outline btn-sm" href="explore.php">Reset</a>
          </div>
          <?php if ($has_filter): ?>
          <p class="filter-active-note">ফিল্টার চালু আছে — সব পরিষ্কার করতে Reset চাপুন।</p>
          <?php endif; ?>
        </form>
      </aside>

      <!-- ডানে ফলাফল -->
      <div>
        <p class="result-count">মোট <strong><?= bn_num($total) ?> জনের</strong> মধ্যে <strong><?= bn_num($shown) ?> জন</strong> দেখানো হচ্ছে<?= $total_pages > 1 ? ' — পৃষ্ঠা ' . bn_num($page) . '/' . bn_num($total_pages) : '' ?></p>

        <?php if ($shown === 0): ?>
        <div class="empty-state">
          <h3>কোনো ছাত্র পাওয়া যায়নি</h3>
          <p>এই খোঁজ বা ফিল্টারে কোনো প্রোফাইল মিলছে না। খোঁজের শব্দ বা ফিল্টার বদলে আবার চেষ্টা করুন।</p>
          <a class="btn btn-outline btn-sm" href="explore.php">ফিল্টার পরিষ্কার করুন</a>
        </div>
        <?php else: ?>
        <div class="student-grid cols-3">
          <?php foreach ($shown_students as $s): ?>
          <article class="student-card">
            <span class="sample-tag">নমুনা তথ্য</span>
            <span class="avatar <?= esc(avatar_class($s['name'])) ?>"><?= esc(avatar_initials($s['name'])) ?></span>
            <h3><?= esc($s['name']) ?></h3>
            <p class="uni"><?= esc($s['university']) ?> · <?= esc($s['dept']) ?></p>
            <p class="student-loc"><?= $pin ?> <?= esc($s['location']) ?></p>
            <p class="student-about"><?= esc($s['about']) ?></p>
            <span class="chips">
              <?php foreach ($s['skills'] as $sk): ?><span class="chip"><?= esc($sk) ?></span><?php endforeach; ?>
              <?php foreach ($s['interests'] as $in): ?><span class="chip teal"><?= esc($in) ?></span><?php endforeach; ?>
            </span>
            <a class="btn btn-primary btn-sm profile-btn" href="user.php?id=<?= (int) $s['id'] ?>">View Full Profile</a>
          </article>
          <?php endforeach; ?>
        </div>

        <?php if ($total_pages > 1): ?>
        <nav class="pagination" aria-label="পৃষ্ঠা">
          <?php if ($page > 1): ?>
          <a class="page-link" href="<?= esc($page_url($page - 1)) ?>">← আগের পৃষ্ঠা</a>
          <?php else: ?>
          <span class="page-link disabled">← আগের পৃষ্ঠা</span>
          <?php endif; ?>
          <?php for ($p = 1; $p <= $total_pages; $p++): ?>
          <a class="page-link<?= $p === $page ? ' active' : '' ?>" href="<?= esc($page_url($p)) ?>"><?= bn_num($p) ?></a>
          <?php endfor; ?>
          <?php if ($page < $total_pages): ?>
          <a class="page-link" href="<?= esc($page_url($page + 1)) ?>">পরের পৃষ্ঠা →</a>
          <?php else: ?>
          <span class="page-link disabled">পরের পৃষ্ঠা →</span>
          <?php endif; ?>
        </nav>
        <?php endif; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
