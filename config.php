<?php
/**
 * Nlithx — সাইট কনফিগ
 * InfinityFree ফোল্ডার: /nlithx/
 * লাইভে ডেপ্লয়ের সময় DB মানগুলো শুধু লাইভ config-এ বসবে।
 * কোনো গোপন মান (পাসওয়ার্ড / ImgBB চাবি) এই ফাইলে লেখা নেই।
 */

// সাইট পরিচয়
define('SITE_NAME', 'Nlithx');
define('SITE_NAME_BN', 'নিলিথক্স');
define('SITE_TAGLINE', 'বাংলাদেশের ছাত্রদের নিজের নেটওয়ার্ক');
define('SITE_URL', 'https://spproject.great-site.net/nlithx');
define('SITE_LANG', 'bn');

// ডেটাবেজ — InfinityFree-তে আসল মান লাইভে বসানো হবে।
// লোকালে / DB ছাড়া চললে সাইট নমুনা ডেটা দিয়ে চলবে (includes/db.php দেখো)।
define('DB_HOST', getenv('NLITHX_DB_HOST') ?: 'sqlXXX.infinityfree.com');
define('DB_NAME', getenv('NLITHX_DB_NAME') ?: 'if0_43475595_nlithx');
define('DB_USER', getenv('NLITHX_DB_USER') ?: 'if0_43475595');
define('DB_PASS', getenv('NLITHX_DB_PASS') ?: '');

// ImgBB — চাবি শুধু সার্ভার এনভায়রনমেন্ট / লাইভ config-এ থাকবে।
// এই ফাইলে, GitHub-এ বা চ্যাটে চাবির মান কখনো লেখা যাবে না।
define('IMGBB_API_KEY', getenv('IMGBB_API_KEY') ?: '');

// অ্যাপ — এখনো তৈরি হয়নি। ভুয়া ডাউনলোড লিংক দেওয়া যাবে না।
define('APP_STATUS', 'coming_soon'); // coming_soon

// পেজিনেশন / তালিকা
define('STUDENTS_PER_PAGE', 12);
define('OPPORTUNITIES_PER_PAGE', 9);
