-- Nlithx — ডিফল্ট অ্যাডমিন ইউজার বানানোর SQL (phpMyAdmin-এ ইমপোর্ট করবেন)
-- ইমেইল: admin@nlithx.local, ভূমিকা: admin, নাম: Nlithx অ্যাডমিন
-- পাসওয়ার্ড এখানে প্লেইন লেখা নেই — শুধু password_hash()-এর হ্যাশ আছে।
-- প্রথম লগইনের পর সেটিংস থেকে পাসওয়ার্ড বদলে নিতে হবে।
-- ইউজারটি আগে থেকে থাকলে ভূমিকা admin করে দেওয়া হবে, পাসওয়ার্ড বদলানো হবে না।

INSERT INTO users (full_name, email, password_hash, role)
VALUES (
    'Nlithx অ্যাডমিন',
    'admin@nlithx.local',
    '$2b$12$fi6sbOH1SGvbCQfrXcpVpeAp2yblsiEKE8ALurHCNuObCsWN5z4Sa',
    'admin'
)
ON DUPLICATE KEY UPDATE role = 'admin';
