-- Nlithx — ডেটাবেজ স্কিমা (MySQL / InfinityFree)
-- CHARSET utf8mb4। নমুনা ডেটা স্পষ্টভাবে নমুনা — আসল তথ্য নয়।
-- phpMyAdmin-এ ইমপোর্ট করলে টেবিল + নমুনা ডেটা তৈরি হবে।

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    university VARCHAR(190) DEFAULT NULL,
    department VARCHAR(190) DEFAULT NULL,
    location VARCHAR(120) DEFAULT NULL,
    about TEXT DEFAULT NULL,
    avatar_url VARCHAR(500) DEFAULT NULL,
    is_verified TINYINT(1) NOT NULL DEFAULT 0,
    role ENUM('student','admin') NOT NULL DEFAULT 'student',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS user_skills (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    kind ENUM('skill','interest') NOT NULL DEFAULT 'skill',
    label VARCHAR(120) NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS opportunities (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    type ENUM('প্রতিযোগিতা','ইন্টার্নশিপ','ইভেন্ট','প্রশিক্ষণ','কর্মশালা') NOT NULL,
    title VARCHAR(255) NOT NULL,
    organizer VARCHAR(190) NOT NULL,
    event_date DATE DEFAULT NULL,
    location VARCHAR(190) DEFAULT NULL,
    description TEXT DEFAULT NULL,
    apply_url VARCHAR(500) DEFAULT NULL,
    is_sample TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS blog_posts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(190) NOT NULL UNIQUE,
    title VARCHAR(255) NOT NULL,
    excerpt VARCHAR(500) DEFAULT NULL,
    body MEDIUMTEXT DEFAULT NULL,
    cover_url VARCHAR(500) DEFAULT NULL,
    author VARCHAR(120) DEFAULT NULL,
    is_sample TINYINT(1) NOT NULL DEFAULT 0,
    published_at TIMESTAMP NULL DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS team_members (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    role VARCHAR(190) NOT NULL,
    bio VARCHAR(500) DEFAULT NULL,
    photo_url VARCHAR(500) DEFAULT NULL,
    sort_order INT NOT NULL DEFAULT 0,
    is_sample TINYINT(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS feedback (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED DEFAULT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- নমুনা সুযোগ (is_sample = 1) — আসল সুযোগ নয়, পেজে "নমুনা তথ্য" লেবেলসহ দেখাতে হবে।
INSERT INTO opportunities (type, title, organizer, event_date, location, description, is_sample) VALUES
('প্রতিযোগিতা', 'জাতীয় প্রোগ্রামিং প্রতিযোগিতা (নমুনা)', 'নমুনা আয়োজক', '2026-12-15', 'ঢাকা', 'দেশের ছাত্রদের জন্য উন্মুক্ত প্রোগ্রামিং প্রতিযোগিতা — দল গঠন করে অংশ নেওয়া যায়।', 1),
('ইন্টার্নশিপ', 'ওয়েব ডেভেলপমেন্ট ইন্টার্নশিপ (নমুনা)', 'নমুনা প্রতিষ্ঠান', '2027-01-01', 'দূরবর্তী (রিমোট)', 'তিন মাসের ইন্টার্নশিপ — বাস্তব প্রজেক্টে কাজ শেখার সুযোগ।', 1),
('কর্মশালা', 'সিভি ও ক্যারিয়ার প্রস্তুতি কর্মশালা (নমুনা)', 'নমুনা আয়োজক', '2026-12-20', 'চট্টগ্রাম', 'সিভি লেখা, ইন্টারভিউ প্রস্তুতি আর ক্যারিয়ার পরিকল্পনা নিয়ে একদিনের কর্মশালা।', 1);
