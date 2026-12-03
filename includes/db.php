<?php
// সেশন — কোনো আউটপুটের আগে শুরু করতে হবে (হেডার/রিডাইরেক্টের জন্য)।
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Nlithx — ডেটাবেজ সংযোগ।
 * DB না থাকলে (লোকাল / এখনো সেটআপ হয়নি) সংযোগ চুপচাপ null থাকে —
 * সাইট তখন নমুনা ডেটা দিয়ে চলে, কোনো ফ্যাটাল এরর দেখায় না।
 */
require_once __DIR__ . '/../config.php';

function nlithx_db(): ?mysqli {
    static $db = null;
    static $tried = false;
    if ($tried) return $db;
    $tried = true;
    if (DB_PASS === '' && getenv('NLITHX_DB_PASS') === false) {
        return null; // লাইভ মান বসানো হয়নি — নমুনা ডেটা মোড
    }
    mysqli_report(MYSQLI_REPORT_OFF);
    try {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($conn->connect_errno) return null;
        $conn->set_charset('utf8mb4');
        $db = $conn;
    } catch (Throwable $e) {
        $db = null;
    }
    return $db;
}

function db_available(): bool {
    return nlithx_db() !== null;
}
