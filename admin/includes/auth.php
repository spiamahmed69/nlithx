<?php
/**
 * Nlithx — অ্যাডমিন সেশন গার্ড।
 * - $_SESSION['nlithx_admin_id'] না থাকলে admin/login.php-তে রিডাইরেক্ট।
 * - DB থাকলে লগইন করা ইউজারের role='admin' কি না DB থেকে যাচাই।
 * - DB না থাকলে ডেমো মোড: $_SESSION['nlithx_admin_demo'] সেশনে অ্যাডমিন ধরা হয়।
 *   ডেমো মোডে কিছুই সংরক্ষণ করা যায় না — সব পেজে ডেমো নোট দেখানো হয়।
 */
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/content.php';

/** অ্যাডমিন লগইন অবস্থায় আছে কি না। */
function admin_logged_in(): bool {
    return isset($_SESSION['nlithx_admin_id']) || isset($_SESSION['nlithx_admin_demo']);
}

/** লগইন করা অ্যাডমিনের নাম (ডেমো মোডে "ডেমো অ্যাডমিন")। */
function admin_display_name(): string {
    if (isset($_SESSION['nlithx_admin_name'])) return (string) $_SESSION['nlithx_admin_name'];
    if (isset($_SESSION['nlithx_admin_demo'])) return 'ডেমো অ্যাডমিন';
    return 'অ্যাডমিন';
}

/** লগইন করা অ্যাডমিনের ইমেইল। */
function admin_display_email(): string {
    if (isset($_SESSION['nlithx_admin_email'])) return (string) $_SESSION['nlithx_admin_email'];
    return 'admin@nlithx.local';
}

/** ডেমো মোড (DB সংযুক্ত নয়) কি না। */
function admin_is_demo(): bool {
    return isset($_SESSION['nlithx_admin_demo']) && nlithx_db() === null;
}

/** গার্ড — লগইন না থাকলে লগইন পেজে পাঠায়। DB থাকলে role আবার যাচাই করে। */
function admin_require_login(): void {
    if (!admin_logged_in()) {
        header('Location: login.php');
        exit;
    }
    $db = nlithx_db();
    if ($db !== null && isset($_SESSION['nlithx_admin_id'])) {
        $stmt = $db->prepare('SELECT role FROM users WHERE id = ? LIMIT 1');
        if ($stmt) {
            $id = (int) $_SESSION['nlithx_admin_id'];
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $res = $stmt->get_result();
            $row = $res ? $res->fetch_assoc() : null;
            $stmt->close();
            if (!$row || $row['role'] !== 'admin') {
                unset($_SESSION['nlithx_admin_id'], $_SESSION['nlithx_admin_name'], $_SESSION['nlithx_admin_email']);
                header('Location: login.php?err=role');
                exit;
            }
        }
    }
}

/** সহজ CSRF টোকেন — সব অ্যাডমিন POST ফর্মে ব্যবহার হয়। */
function admin_csrf_token(): string {
    if (empty($_SESSION['nlithx_admin_csrf'])) {
        $_SESSION['nlithx_admin_csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['nlithx_admin_csrf'];
}

function admin_csrf_check(): bool {
    $sent = (string) ($_POST['csrf'] ?? '');
    return $sent !== '' && hash_equals((string) ($_SESSION['nlithx_admin_csrf'] ?? ''), $sent);
}

/** কোনো টেবিলের আসল COUNT (DB থাকলে); DB না থাকলে null। */
function admin_table_count(string $table): ?int {
    $db = nlithx_db();
    if ($db === null) return null;
    $allowed = ['users', 'opportunities', 'blog_posts', 'team_members', 'feedback'];
    if (!in_array($table, $allowed, true)) return null;
    $res = $db->query('SELECT COUNT(*) AS c FROM `' . $table . '`');
    if (!$res) return null;
    $row = $res->fetch_assoc();
    return (int) ($row['c'] ?? 0);
}

/** ইংরেজি তারিখ (YYYY-MM-DD) বাংলায় দেখানো — ভুল তারিখে খালি স্ট্রিং। */
function bn_date(?string $date): string {
    if ($date === null || $date === '') return '—';
    $ts = strtotime($date);
    if ($ts === false) return esc($date);
    return bn_num(date('d-m-Y', $ts));
}

/** ব্লগ স্লাগ বানানো — শিরোনাম থেকে; বাংলা শিরোনামে ফাঁকা হলে post-সময় ভিত্তিক। */
function make_slug(string $title, ?int $exclude_id = null): string {
    $slug = strtolower(trim((string) preg_replace('/[^a-z0-9]+/i', '-', $title), '-'));
    if ($slug === '') $slug = 'post-' . date('Ymd-Hi');
    $db = nlithx_db();
    if ($db === null) return $slug;
    $base = $slug;
    $n = 2;
    while (true) {
        $stmt = $db->prepare('SELECT id FROM blog_posts WHERE slug = ? LIMIT 1');
        $stmt->bind_param('s', $slug);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $stmt->close();
        if (!$row || ($exclude_id !== null && (int) $row['id'] === $exclude_id)) return $slug;
        $slug = $base . '-' . $n;
        $n++;
    }
}
