<?php
$host = "localhost";
$dbname = "maryambo_app";
$username = "maryambo_app";
$password = "miMm@2017";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $pdo->exec("CREATE TABLE IF NOT EXISTS `orders` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `order_id` VARCHAR(50) NOT NULL,
        `name` VARCHAR(150) NOT NULL,
        `phone` VARCHAR(20) NOT NULL,
        `address` TEXT NOT NULL,
        `delivery_area` VARCHAR(100),
        `payment_method` VARCHAR(50),
        `bkash_num` VARCHAR(30),
        `bkash_trx` VARCHAR(50),
        `items_json` LONGTEXT,
        `subtotal` INT DEFAULT 0,
        `bkash_discount` INT DEFAULT 0,
        `shipping` INT DEFAULT 0,
        `grand_total` INT DEFAULT 0,
        `customer_ip` VARCHAR(64) DEFAULT NULL,
        `order_status` VARCHAR(50) DEFAULT 'Pending',
        `steadfast_consignment_id` VARCHAR(100) DEFAULT NULL,
        `steadfast_tracking_code` VARCHAR(100) DEFAULT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    $orderColumnsToAdd = [
        "order_id VARCHAR(50) NOT NULL DEFAULT ''",
        "name VARCHAR(150) NOT NULL DEFAULT ''",
        "phone VARCHAR(20) NOT NULL DEFAULT ''",
        "address TEXT",
        "delivery_area VARCHAR(100) DEFAULT ''",
        "payment_method VARCHAR(50) DEFAULT 'cod'",
        "bkash_num VARCHAR(30) DEFAULT ''",
        "bkash_trx VARCHAR(50) DEFAULT ''",
        "items_json LONGTEXT",
        "subtotal INT DEFAULT 0",
        "bkash_discount INT DEFAULT 0",
        "shipping INT DEFAULT 0",
        "grand_total INT DEFAULT 0",
        "customer_ip VARCHAR(64) DEFAULT NULL",
        "order_status VARCHAR(50) DEFAULT 'Pending'",
        "steadfast_consignment_id VARCHAR(100) DEFAULT NULL",
        "steadfast_tracking_code VARCHAR(100) DEFAULT NULL",
        "created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP"
    ];

    foreach ($orderColumnsToAdd as $colDef) {
        $colName = explode(' ', $colDef)[0];
        $check = $pdo->query("SHOW COLUMNS FROM `orders` LIKE '$colName'");
        if ($check->rowCount() === 0) {
            $pdo->exec("ALTER TABLE `orders` ADD COLUMN $colDef");
        }
    }

    $pdo->exec("CREATE TABLE IF NOT EXISTS `blocked_ips` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `ip_address` VARCHAR(64) NOT NULL UNIQUE,
        `reason` VARCHAR(255) DEFAULT 'ব্লক করা হয়েছে',
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `site_settings` (
        `id` INT PRIMARY KEY,
        `admin_password` VARCHAR(255) NOT NULL DEFAULT 'admin123',
        `fb_pixel` VARCHAR(100) DEFAULT '2269762267205958',
        `gtm_id` VARCHAR(100) DEFAULT 'G-G9Y7F6NFBG',
        `tiktok_pixel` VARCHAR(100) DEFAULT '',
        `snapchat_pixel` VARCHAR(100) DEFAULT '',
        `telegram_bot_token` VARCHAR(255) DEFAULT '8329131844:AAGhjx5mxK8djw2q2aqOIMRHqI2SQTneV2Q',
        `telegram_chat_id` VARCHAR(100) DEFAULT '8763624743',
        `steadfast_api_key` VARCHAR(255) DEFAULT '',
        `steadfast_secret_key` VARCHAR(255) DEFAULT '',
        `steadfast_default_note` TEXT,
        `active_theme` VARCHAR(50) DEFAULT 'theme_crimson',
        `site_title` VARCHAR(255) DEFAULT 'স্টুডেন্ট বাজেট কালেকশন',
        `site_subtitle` TEXT,
        `hotline_phone` VARCHAR(50) DEFAULT '09658085033',
        `bkash_merchant_number` VARCHAR(50) DEFAULT '01910919875',
        `bkash_qr_url` TEXT,
        `fabric_badge_title` VARCHAR(255) DEFAULT '✨ ১০০% প্রিমিয়াম কোয়ালিটি নিশ্চিত ✨',
        `fabric_badge_desc` TEXT,
        `logo_url` TEXT,
        `footer_text` VARCHAR(255) DEFAULT 'Ismail Hossain',
        `footer_link` VARCHAR(255) DEFAULT 'https://wa.me/message/MTUF3TYZKTG4B1',
        `delivery_inside` INT DEFAULT 80,
        `delivery_outside` INT DEFAULT 150,
        `free_delivery_all` TINYINT(1) DEFAULT 0,
        `order_cooldown_minutes` INT DEFAULT 1,
        `faq_json` LONGTEXT,
        `products_json` LONGTEXT
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    $columnsToAdd = [
        "telegram_bot_token VARCHAR(255) DEFAULT '8329131844:AAGhjx5mxK8djw2q2aqOIMRHqI2SQTneV2Q'",
        "telegram_chat_id VARCHAR(100) DEFAULT '8763624743'",
        "active_theme VARCHAR(50) DEFAULT 'theme_crimson'",
        "site_title VARCHAR(255) DEFAULT 'স্টুডেন্ট বাজেট কালেকশন'",
        "site_subtitle TEXT",
        "hotline_phone VARCHAR(50) DEFAULT '09658085033'",
        "bkash_merchant_number VARCHAR(50) DEFAULT '01910919875'",
        "bkash_qr_url TEXT",
        "fabric_badge_title VARCHAR(255) DEFAULT '✨ ১০০% প্রিমিয়াম কোয়ালিটি নিশ্চিত ✨'",
        "fabric_badge_desc TEXT",
        "logo_url TEXT",
        "footer_text VARCHAR(255) DEFAULT 'Ismail Hossain'",
        "footer_link VARCHAR(255) DEFAULT 'https://wa.me/message/MTUF3TYZKTG4B1'",
        "delivery_inside INT DEFAULT 80",
        "delivery_outside INT DEFAULT 150",
        "free_delivery_all TINYINT(1) DEFAULT 0",
        "order_cooldown_minutes INT DEFAULT 1",
        "faq_json LONGTEXT",
        "products_json LONGTEXT"
    ];

    foreach ($columnsToAdd as $colDef) {
        $colName = explode(' ', $colDef)[0];
        $check = $pdo->query("SHOW COLUMNS FROM `site_settings` LIKE '$colName'");
        if ($check->rowCount() === 0) {
            $pdo->exec("ALTER TABLE `site_settings` ADD COLUMN $colDef");
        }
    }

    $defaultVariants = ["৫০ (বডি 44)", "৫২ (বডি 46)", "৫৪ (বডি 48)", "৫৬ (বডি 48)", "৫৮ (বডি 48)"];

    $defaultProducts = json_encode([
        [
            "id" => 1,
            "title" => "এডজাস্ট কোটি বোরকা",
            "numericPrice" => 799,
            "regularPrice" => 1065,
            "hasHijabAddon" => true,
            "hasSize" => true,
            "variants" => $defaultVariants,
            "images" => [
                ["url" => "https://offer.dhakaborka.com/wp-content/uploads/2026/09/received_1387280466207370.jpeg", "color" => "ব্ল্যাক"],
                ["url" => "https://offer.dhakaborka.com/wp-content/uploads/2026/09/1785008063518-1.png", "color" => "জলপাই"],
                ["url" => "https://offer.dhakaborka.com/wp-content/uploads/2026/09/1785008098574.png", "color" => "কলিজা"]
            ]
        ],
        [
            "id" => 2,
            "title" => "Premium Leica Borka",
            "numericPrice" => 1249,
            "regularPrice" => 1665,
            "hasHijabAddon" => true,
            "hasSize" => true,
            "variants" => $defaultVariants,
            "images" => [
                ["url" => "https://offer.dhakaborka.com/wp-content/uploads/2026/09/1772308375-fb_img_17548106005151756119846.jpg", "color" => "কালো"]
            ]
        ],
        [
            "id" => 3,
            "title" => "১ পার্ট মরিয়ম বোরকা",
            "numericPrice" => 699,
            "regularPrice" => 999,
            "hasHijabAddon" => true,
            "hasSize" => true,
            "variants" => $defaultVariants,
            "images" => [
                ["url" => "https://offer.dhakaborka.com/wp-content/uploads/2026/10/clean-1000037822.jpg", "color" => "কালো"],
                ["url" => "https://offer.dhakaborka.com/wp-content/uploads/2026/10/clean-1000037820.jpg", "color" => "কলিজা"],
                ["url" => "https://offer.dhakaborka.com/wp-content/uploads/2026/10/clean-1000037819.jpg", "color" => "জলপাই"]
            ]
        ],
        [
            "id" => 4,
            "title" => "মরিয়ম বোরকা এস পাথর",
            "numericPrice" => 699,
            "regularPrice" => 999,
            "hasHijabAddon" => true,
            "hasSize" => true,
            "variants" => $defaultVariants,
            "images" => [
                ["url" => "https://offer.dhakaborka.com/wp-content/uploads/2026/10/clean-1000040634.jpg", "color" => "কালো"],
                ["url" => "https://offer.dhakaborka.com/wp-content/uploads/2026/10/1790887957325.jpg", "color" => "কলিজা"],
                ["url" => "https://offer.dhakaborka.com/wp-content/uploads/2026/10/Screenshot_2024-10-23-22-09-53-47_f598e1360c96b5a5aa16536c303cff92.jpg", "color" => "জলপাই"]
            ]
        ],
        [
            "id" => 5,
            "title" => "এক পার্ট লেইস বোরকা",
            "numericPrice" => 799,
            "regularPrice" => 1050,
            "hasHijabAddon" => true,
            "hasSize" => true,
            "variants" => $defaultVariants,
            "images" => [
                ["url" => "https://offer.dhakaborka.com/wp-content/uploads/2026/09/IMG-20260726-WA0003.jpg", "color" => "কালো"],
                ["url" => "https://offer.dhakaborka.com/wp-content/uploads/2026/09/1785005295909.png", "color" => "কলিজা"],
                ["url" => "https://offer.dhakaborka.com/wp-content/uploads/2026/09/1789755367986.png", "color" => "জলপাই"]
            ]
        ],
        [
            "id" => 6,
            "title" => "মরিয়ম কুচি বোরকা",
            "numericPrice" => 1149,
            "regularPrice" => 1750,
            "hasHijabAddon" => true,
            "hasSize" => true,
            "variants" => $defaultVariants,
            "images" => [
                ["url" => "https://offer.dhakaborka.com/wp-content/uploads/2026/09/1772315045-img-20250616-wa00031750102269.jpg", "color" => "জলপাই"],
                ["url" => "https://offer.dhakaborka.com/wp-content/uploads/2026/09/1772315045-img_20250616_1754421750102921-1.jpg", "color" => "কালো"]
            ]
        ],
        [
            "id" => 7,
            "title" => "স্টুডেন্ট আবায়া",
            "numericPrice" => 699,
            "regularPrice" => 999,
            "hasHijabAddon" => true,
            "hasSize" => true,
            "variants" => $defaultVariants,
            "images" => [
                ["url" => "https://offer.dhakaborka.com/wp-content/uploads/2026/09/IMG-20260718-WA0007.jpg", "color" => "কালো"],
                ["url" => "https://offer.dhakaborka.com/wp-content/uploads/2026/09/1789727044951.png", "color" => "জলপাই"],
                ["url" => "https://offer.dhakaborka.com/wp-content/uploads/2026/09/IMG-20260718-WA0005.jpg", "color" => "কলিজা"]
            ]
        ],
        [
            "id" => 8,
            "title" => "ইনস্ট্যান্ট রেডি হিজাব",
            "numericPrice" => 999,
            "regularPrice" => 1350,
            "hasHijabAddon" => false,
            "hasSize" => false,
            "variants" => [],
            "images" => [
                ["url" => "https://offer.dhakaborka.com/wp-content/uploads/2026/10/FB_IMG_17909709993542.jpg", "color" => "কালো"],
                ["url" => "https://offer.dhakaborka.com/wp-content/uploads/2026/10/FB_IMG_17909709743082.jpg", "color" => "কলিজা"],
                ["url" => "https://offer.dhakaborka.com/wp-content/uploads/2026/10/FB_IMG_17909709816592.jpg", "color" => "পানি"]
            ]
        ]
    ], JSON_UNESCAPED_UNICODE);

    $defaultFaq = json_encode([
        ["q" => "প্রশ্ন: আপনাদের এই প্রোডাক্টগুলো কী ফেব্রিক্স বা উপাদানে তৈরি?", "a" => "উত্তর: আমাদের সকল প্রোডাক্ট ১০০% প্রিমিয়াম কোয়ালিটি ও অরজিনাল দুবাই চেরি ফেব্রিক্স দিয়ে তৈরি করা হয়।"],
        ["q" => "প্রশ্ন: প্রোডাক্ট নেওয়ার পর পছন্দ না হলে কি রিটার্ন করা যাবে?", "a" => "উত্তর: ডেলিভারি ম্যান যাওয়ার পর প্রোডাক্ট চেক করে দেখবেন, পছন্দ হলে রাখবেন। পছন্দ না হলে শুধুমাত্র ডেলিভারি চার্জ দিয়ে রিটার্ন করে দিতে পারবেন।"],
        ["q" => "প্রশ্ন: ভ্যারিয়েন্ট বা সাইজ না মিললে কি এক্সচেঞ্জ করা যাবে?", "a" => "উত্তর: জি, প্রোডাক্টের সাইজ/ভ্যারিয়েন্ট অথবা কালার যদি সঠিকভাবে না হয় আপনি অবশ্যই এক্সচেঞ্জ করে নিতে পারবেন।"],
        ["q" => "প্রশ্ন: আপনাদের কি কোনো বিকাশ মার্চেন্ট নাম্বার আছে?", "a" => "উত্তর: জি অবশ্যই, আমাদের বিকাশ মার্চেন্ট নাম্বারে কোনো চার্জ ছাড়া পেমেন্ট করতে পারবেন।"]
    ], JSON_UNESCAPED_UNICODE);

    $ins = $pdo->prepare("INSERT IGNORE INTO `site_settings`
        (`id`, `admin_password`, `fb_pixel`, `gtm_id`, `telegram_bot_token`, `telegram_chat_id`, `steadfast_default_note`, `active_theme`, `site_title`, `site_subtitle`, `hotline_phone`, `bkash_merchant_number`, `bkash_qr_url`, `fabric_badge_title`, `fabric_badge_desc`, `logo_url`, `footer_text`, `footer_link`, `delivery_inside`, `delivery_outside`, `free_delivery_all`, `order_cooldown_minutes`, `faq_json`, `products_json`)
        VALUES (1, 'admin123', '2269762267205958', 'G-G9Y7F6NFBG', '8329131844:AAGhjx5mxK8djw2q2aqOIMRHqI2SQTneV2Q', '8763624743', 'ডেলিভারি করার আগে কাস্টমারকে কল দিয়ে কনফার্ম হয়ে নেবেন।', 'theme_crimson', 'স্টুডেন্ট বাজেট কালেকশন', 'পছন্দের ডিজাইন ও ভ্যারিয়েন্ট নির্বাচন করুন এবং নিচে কালার ও সাইজ দিয়ে অর্ডার কনফার্ম করুন', '09658085033', '01910919875', 'https://offer.dhakaborka.com/wp-content/uploads/2026/10/bKash-Merchant-QR_01910919875_2026_10_08_01_06_37.jpg', '✨ ১০০% প্রিমিয়াম কোয়ালিটি নিশ্চিত ✨', 'আমাদের প্রতিটি পণ্য তৈরি করা হয়েছে অরজিনাল দুবাই চেরি প্রিমিয়াম ফেব্রিক্স দিয়ে।', 'https://offer.dhakaborka.com/wp-content/uploads/2026/10/1780350238-gemini_generated_image_bk7y21bk7y21bk7y.webp', 'Ismail Hossain', 'https://wa.me/message/MTUF3TYZKTG4B1', 80, 150, 0, 1, ?, ?)");
    $ins->execute([$defaultFaq, $defaultProducts]);

    $pdo->prepare("UPDATE `site_settings` SET `products_json` = ? WHERE `id` = 1 AND (`products_json` IS NULL OR `products_json` = '')")->execute([$defaultProducts]);
    $pdo->prepare("UPDATE `site_settings` SET `faq_json` = ? WHERE `id` = 1 AND (`faq_json` IS NULL OR `faq_json` = '')")->execute([$defaultFaq]);
} catch (PDOException $e) {
    http_response_code(500);
    die("Database Connection Failed: " . $e->getMessage());
}
?>
