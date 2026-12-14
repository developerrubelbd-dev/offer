<?php
ob_start();
ini_set('display_errors', 0);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'db.php';

define('MAIN_ADMIN_USER', 'admin@gmail.com');
define('MAIN_ADMIN_PASS', '01911728850@');

function normalizeWhatsappInput($rawVal) {
    $trimmed = trim((string)$rawVal);
    if ($trimmed === '') {
        return '';
    }
    if (preg_match('/^https?:\/\//i', $trimmed)) {
        return $trimmed;
    }
    $digits = preg_replace('/\D+/', '', $trimmed);
    if ($digits !== '') {
        if (strlen($digits) === 11 && substr($digits, 0, 2) === '01') {
            $digits = '88' . $digits;
        }
        return 'https://wa.me/' . $digits;
    }
    return $trimmed;
}

function isMainAdminSession() {
    return !empty($_SESSION['is_admin_logged_in']) && !empty($_SESSION['is_main_admin']);
}

try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS admin_users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(120) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        can_delete TINYINT(1) NOT NULL DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
} catch (Throwable $e) {
}

$settings = [];
try {
    $stmt = $pdo->query("SELECT * FROM site_settings WHERE id = 1");
    $settings = $stmt ? ($stmt->fetch(PDO::FETCH_ASSOC) ?: []) : [];
} catch (Throwable $e) {
    $settings = [];
}

$admin_pass = !empty($settings['admin_password']) ? $settings['admin_password'] : 'admin123';

if (isset($_GET['logout'])) {
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
    header("Location: admin.php");
    exit;
}

if (isset($_GET['fraud_check_phone'])) {
    header('Content-Type: application/json; charset=utf-8');
    $cleanPhone = preg_replace('/[^0-9]/', '', $_GET['fraud_check_phone']);
    if (strlen($cleanPhone) < 10) {
        echo json_encode(['ok' => false, 'message' => 'সঠিক মোবাইল নম্বর দিন।']);
        exit;
    }

    $history = [];
    try {
        $qStmt = $pdo->prepare("SELECT * FROM orders WHERE REPLACE(REPLACE(phone, ' ', ''), '-', '') LIKE ? ORDER BY id DESC");
        $qStmt->execute(['%' . substr($cleanPhone, -10)]);
        $history = $qStmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Throwable $e) {
        $qStmt = $pdo->prepare("SELECT * FROM orders WHERE REPLACE(REPLACE(phone, ' ', ''), '-', '') LIKE ?");
        $qStmt->execute(['%' . substr($cleanPhone, -10)]);
        $history = array_reverse($qStmt->fetchAll(PDO::FETCH_ASSOC));
    }

    $totalCount = count($history);
    $cancelledCount = 0;
    $deliveredCount = 0;
    $recentHourCount = 0;
    $nowTs = time();

    foreach ($history as $h) {
        $st = strtolower(trim($h['order_status'] ?? ''));
        if (in_array($st, ['cancelled', 'canceled', 'returned', 'failed'])) {
            $cancelledCount++;
        }
        if (in_array($st, ['delivered', 'sent to courier', 'confirmed'])) {
            $deliveredCount++;
        }
        $ts = strtotime($h['created_at'] ?? '');
        if ($ts && ($nowTs - $ts) <= 3600) {
            $recentHourCount++;
        }
    }

    $riskScore = 0;
    $reasons = [];
    if ($cancelledCount > 0) {
        $riskScore += min(60, $cancelledCount * 30);
        $reasons[] = "পূর্বে {$cancelledCount}টি অর্ডার বাতিল/রিটার্ন হয়েছে";
    }
    if ($recentHourCount >= 3) {
        $riskScore += 35;
        $reasons[] = "গত ১ ঘণ্টায় {$recentHourCount}টি অর্ডার এসেছে";
    }
    if ($totalCount === 0) {
        $reasons[] = "এই নম্বরের আগের কোনো অর্ডার রেকর্ড নেই (নতুন কাস্টমার)";
    } else {
        $reasons[] = "মোট {$totalCount}টি অর্ডার পাওয়া গেছে";
    }

    $sfInfo = null;
    $sfApi = trim($settings['steadfast_api_key'] ?? '');
    $sfSecret = trim($settings['steadfast_secret_key'] ?? '');
    if ($sfApi !== '' && $sfSecret !== '' && !empty($history[0]['order_id'])) {
        $inv = urlencode($history[0]['order_id']);
        $ch = curl_init("https://portal.packzy.com/api/v1/status_by_invoice/{$inv}");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 6);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Api-Key: {$sfApi}",
            "Secret-Key: {$sfSecret}",
            "Content-Type: application/json"
        ]);
        $sfRes = curl_exec($ch);
        curl_close($ch);
        if ($sfRes) {
            $decodedSf = json_decode($sfRes, true);
            if (is_array($decodedSf) && isset($decodedSf['delivery_status'])) {
                $sfInfo = $decodedSf['delivery_status'];
            }
        }
    }

    $riskScore = min(100, $riskScore);
    $verdict = $riskScore >= 50 ? 'উচ্চ ঝুঁকি (High Fault/Risk)' : ($riskScore >= 25 ? 'মাঝারি ঝুঁকি (Caution)' : 'নিরাপদ / স্বাভাবিক');

    echo json_encode([
        'ok' => true,
        'phone' => $cleanPhone,
        'total_orders' => $totalCount,
        'cancelled_orders' => $cancelledCount,
        'positive_orders' => $deliveredCount,
        'risk_score' => $riskScore,
        'verdict' => $verdict,
        'steadfast_latest_status' => $sfInfo,
        'reasons' => $reasons,
        'orders' => array_slice($history, 0, 5)
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$login_error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login_password'])) {
    $entered_user = trim($_POST['login_username'] ?? '');
    $entered_pass = trim($_POST['login_password'] ?? '');

    $isExactMainAdmin = ($entered_user === MAIN_ADMIN_USER && $entered_pass === MAIN_ADMIN_PASS);

    $matchedSubAdmin = null;
    if (!$isExactMainAdmin && $entered_user !== '') {
        try {
            $uStmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = ? LIMIT 1");
            $uStmt->execute([$entered_user]);
            $uRow = $uStmt->fetch(PDO::FETCH_ASSOC);
            if ($uRow && $entered_pass === (string)($uRow['password'] ?? '')) {
                $matchedSubAdmin = $uRow;
            }
        } catch (Throwable $e) {
            $matchedSubAdmin = null;
        }
    }

    if ($isExactMainAdmin) {
        $_SESSION['is_admin_logged_in'] = true;
        $_SESSION['is_main_admin'] = true;
        $_SESSION['admin_login_name'] = MAIN_ADMIN_USER;
        session_write_close();
        header("Location: admin.php");
        exit;
    } elseif ($matchedSubAdmin) {
        $_SESSION['is_admin_logged_in'] = true;
        $_SESSION['is_main_admin'] = false;
        $_SESSION['admin_login_name'] = $matchedSubAdmin['username'];
        session_write_close();
        header("Location: admin.php");
        exit;
    } elseif ($entered_pass === $admin_pass) {
        $_SESSION['is_admin_logged_in'] = true;
        $_SESSION['is_main_admin'] = false;
        $_SESSION['admin_login_name'] = $entered_user !== '' ? $entered_user : 'Sub Admin';
        session_write_close();
        header("Location: admin.php");
        exit;
    } else {
        $login_error = "ভুল ইউজারনেম বা পাসওয়ার্ড! সঠিক তথ্য দিন।";
    }
}

if (empty($_SESSION['is_admin_logged_in'])):
?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>অ্যাডমিন লগইন</title>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; font-family: 'Hind Siliguri', sans-serif; }
        body { background: #0f172a; display: flex; align-items: center; justify-content: center; height: 100vh; margin: 0; }
        .login-card { background: #fff; padding: 35px; border-radius: 12px; width: 90%; max-width: 400px; text-align: center; box-shadow: 0 20px 30px rgba(0,0,0,0.3); }
        h2 { color: #7f1d1d; margin-bottom: 10px; }
        input { width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; margin: 8px 0; font-size: 16px; }
        button { width: 100%; background: #dc2626; color: white; border: none; padding: 12px; border-radius: 8px; font-size: 16px; font-weight: 700; cursor: pointer; margin-top: 6px; }
        .err { color: #dc2626; font-weight: 600; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="login-card">
        <h2>অ্যাডমিন লগইন</h2>
        <p style="color:#64748b; font-size:14px;">ড্যাশবোর্ডে প্রবেশ করতে ইমেইল/ইউজারনেম ও পাসওয়ার্ড দিন</p>
        <?php if ($login_error): ?><div class="err"><?= htmlspecialchars($login_error) ?></div><?php endif; ?>
        <form method="POST" action="admin.php">
            <input type="text" name="login_username" placeholder="অ্যাডমিন ইমেইল বা ইউজারনেম লিখুন" autofocus>
            <input type="password" name="login_password" placeholder="অ্যাডমিন পাসওয়ার্ড লিখুন" required>
            <button type="submit">লগইন করুন</button>
        </form>
        <div style="margin-top:15px;"><a href="index.php" style="color:#059669; text-decoration:none; font-weight:600;">← ওয়েবসাইটে যান</a></div>
    </div>
</body>
</html>
<?php
ob_end_flush();
exit;
endif;

$canDelete = isMainAdminSession();
$currentAdminLabel = $_SESSION['admin_login_name'] ?? 'Admin';

$alert_msg = '';
$error_msg = '';
$order_query_error = '';
$active_tab = $_GET['tab'] ?? 'orders';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_sub_admin'])) {
    $active_tab = 'password';
    if (!$canDelete) {
        $error_msg = "শুধুমাত্র মেইন অ্যাডমিন (" . MAIN_ADMIN_USER . ") নতুন অ্যাডমিন যোগ করতে পারবেন।";
    } else {
        $newAdminUser = trim($_POST['new_admin_username'] ?? '');
        $newAdminPass = trim($_POST['new_admin_password'] ?? '');
        if ($newAdminUser === '' || strlen($newAdminPass) < 4) {
            $error_msg = "নতুন অ্যাডমিনের ইউজারনেম এবং কমপক্ষে ৪ অক্ষরের পাসওয়ার্ড দিন।";
        } elseif ($newAdminUser === MAIN_ADMIN_USER) {
            $error_msg = "এই ইউজারনেমটি মেইন অ্যাডমিনের জন্য সংরক্ষিত।";
        } else {
            try {
                $insAdmin = $pdo->prepare("INSERT INTO admin_users (username, password, can_delete) VALUES (?, ?, 0) ON DUPLICATE KEY UPDATE password = VALUES(password), can_delete = 0");
                $insAdmin->execute([$newAdminUser, $newAdminPass]);
                $alert_msg = "নতুন অ্যাডমিন ({$newAdminUser}) যুক্ত হয়েছে! তিনি এডিট ও বাকি সব কাজ করতে পারবেন, কিন্তু ডিলিট করতে পারবেন না।";
            } catch (Throwable $e) {
                $error_msg = "নতুন অ্যাডমিন যোগ করতে সমস্যা হয়েছে: " . $e->getMessage();
            }
        }
    }
}

if (isset($_GET['remove_sub_admin'])) {
    $active_tab = 'password';
    if (!$canDelete) {
        $error_msg = "শুধুমাত্র মেইন অ্যাডমিন (" . MAIN_ADMIN_USER . ") অ্যাডমিন রিমুভ করতে পারবেন।";
    } else {
        try {
            $pdo->prepare("DELETE FROM admin_users WHERE id = ?")->execute([intval($_GET['remove_sub_admin'])]);
            $alert_msg = "অ্যাডমিন অ্যাকাউন্টটি মুছে ফেলা হয়েছে।";
        } catch (Throwable $e) {
            $error_msg = "অ্যাডমিন মুছতে সমস্যা হয়েছে।";
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_social_links'])) {
    $active_tab = 'social_links';
    $fb_url = trim($_POST['facebook_url'] ?? '');
    $yt_url = trim($_POST['youtube_url'] ?? '');
    $ig_url = trim($_POST['instagram_url'] ?? '');
    $tt_url = trim($_POST['tiktok_url'] ?? '');
    $wa_url = normalizeWhatsappInput($_POST['whatsapp_url'] ?? '');

    try {
        $colsStmt = $pdo->query("SHOW COLUMNS FROM site_settings");
        $existingCols = $colsStmt ? $colsStmt->fetchAll(PDO::FETCH_COLUMN) : [];
        $socialCols = [
            'facebook_url' => "ALTER TABLE site_settings ADD COLUMN facebook_url VARCHAR(255) DEFAULT ''",
            'youtube_url' => "ALTER TABLE site_settings ADD COLUMN youtube_url VARCHAR(255) DEFAULT ''",
            'instagram_url' => "ALTER TABLE site_settings ADD COLUMN instagram_url VARCHAR(255) DEFAULT ''",
            'tiktok_url' => "ALTER TABLE site_settings ADD COLUMN tiktok_url VARCHAR(255) DEFAULT ''",
            'whatsapp_url' => "ALTER TABLE site_settings ADD COLUMN whatsapp_url VARCHAR(255) DEFAULT ''"
        ];
        foreach ($socialCols as $colName => $alterSql) {
            if (!in_array($colName, $existingCols, true)) {
                $pdo->exec($alterSql);
            }
        }

        $stmt = $pdo->prepare("UPDATE site_settings SET facebook_url=?, youtube_url=?, instagram_url=?, tiktok_url=?, whatsapp_url=? WHERE id=1");
        $stmt->execute([$fb_url, $yt_url, $ig_url, $tt_url, $wa_url]);
        $settings = $pdo->query("SELECT * FROM site_settings WHERE id = 1")->fetch(PDO::FETCH_ASSOC);
        $alert_msg = "হোয়াটসঅ্যাপ ও সোশ্যাল মিডিয়া লিংকগুলো (WhatsApp, Facebook, YouTube, Instagram, TikTok) সেভ হয়েছে!";
    } catch (Throwable $e) {
        $error_msg = "সোশ্যাল মিডিয়া লিংক সেভ করতে সমস্যা হয়েছে: " . $e->getMessage();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_footer_policies'])) {
    $active_tab = 'footer_policies';
    $terms_text = trim($_POST['terms_conditions'] ?? '');
    $return_text = trim($_POST['return_policy'] ?? '');
    $about_text = trim($_POST['about_us'] ?? '');

    try {
        $colsStmt = $pdo->query("SHOW COLUMNS FROM site_settings");
        $existingCols = $colsStmt ? $colsStmt->fetchAll(PDO::FETCH_COLUMN) : [];
        $policyCols = [
            'terms_conditions' => "ALTER TABLE site_settings ADD COLUMN terms_conditions TEXT",
            'return_policy' => "ALTER TABLE site_settings ADD COLUMN return_policy TEXT",
            'about_us' => "ALTER TABLE site_settings ADD COLUMN about_us TEXT"
        ];
        foreach ($policyCols as $colName => $alterSql) {
            if (!in_array($colName, $existingCols, true)) {
                $pdo->exec($alterSql);
            }
        }

        $stmt = $pdo->prepare("UPDATE site_settings SET terms_conditions=?, return_policy=?, about_us=? WHERE id=1");
        $stmt->execute([$terms_text, $return_text, $about_text]);
        $settings = $pdo->query("SELECT * FROM site_settings WHERE id = 1")->fetch(PDO::FETCH_ASSOC);
        $alert_msg = "টার্মস অ্যান্ড কন্ডিশন, রিটার্ন পলিসি ও এবাউট সেভ হয়েছে!";
    } catch (Throwable $e) {
        $error_msg = "ফুটার পলিসি সেভ করতে সমস্যা হয়েছে: " . $e->getMessage();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_admin_password'])) {
    $active_tab = 'password';
    $current_input_pass = trim($_POST['current_password'] ?? '');
    $new_pass_input = trim($_POST['new_password'] ?? '');
    $confirm_pass_input = trim($_POST['confirm_password'] ?? '');

    if ($current_input_pass !== $admin_pass && $current_input_pass !== MAIN_ADMIN_PASS) {
        $error_msg = "বর্তমান অ্যাডমিন পাসওয়ার্ড সঠিক নয়!";
    } elseif (strlen($new_pass_input) < 4) {
        $error_msg = "নতুন পাসওয়ার্ড কমপক্ষে ৪ অক্ষরের হতে হবে।";
    } elseif ($new_pass_input !== $confirm_pass_input) {
        $error_msg = "নতুন পাসওয়ার্ড ও কনফার্ম পাসওয়ার্ড মিলছে না!";
    } else {
        $stmt = $pdo->prepare("UPDATE site_settings SET admin_password=? WHERE id=1");
        $stmt->execute([$new_pass_input]);
        $settings = $pdo->query("SELECT * FROM site_settings WHERE id = 1")->fetch(PDO::FETCH_ASSOC);
        $admin_pass = $new_pass_input;
        $alert_msg = "অ্যাডমিন পাসওয়ার্ড সফলভাবে পরিবর্তন করা হয়েছে!";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_blocked_ip'])) {
    $active_tab = 'ip_block';
    $ipToBlock = trim($_POST['ip_address'] ?? '');
    $reason = trim($_POST['reason'] ?? 'ভুয়া / সন্দেহজনক অর্ডার');
    if (filter_var($ipToBlock, FILTER_VALIDATE_IP)) {
        $stmt = $pdo->prepare("INSERT INTO blocked_ips (ip_address, reason) VALUES (?, ?) ON DUPLICATE KEY UPDATE reason = VALUES(reason)");
        $stmt->execute([$ipToBlock, $reason !== '' ? $reason : 'ব্লক করা হয়েছে']);
        $alert_msg = "IP ({$ipToBlock}) সফলভাবে ব্লক করা হয়েছে!";
    } else {
        $alert_msg = "সঠিক IPv4 বা IPv6 অ্যাড্রেস দিন।";
    }
}

if (isset($_GET['quick_block_ip'])) {
    $active_tab = 'orders';
    $qIp = trim($_GET['quick_block_ip']);
    if (filter_var($qIp, FILTER_VALIDATE_IP)) {
        $stmt = $pdo->prepare("INSERT INTO blocked_ips (ip_address, reason) VALUES (?, ?) ON DUPLICATE KEY UPDATE reason = VALUES(reason)");
        $stmt->execute([$qIp, 'অর্ডার বক্স থেকে ব্লক করা হয়েছে']);
        $alert_msg = "কাস্টমারের IP ({$qIp}) ব্লক করা হয়েছে! এখন এই IP থেকে আর অর্ডার করা যাবে না।";
    }
}

if (isset($_GET['unblock_ip'])) {
    $active_tab = 'ip_block';
    if (!$canDelete) {
        $error_msg = "অনুমতি নেই! শুধুমাত্র মেইন অ্যাডমিন (" . MAIN_ADMIN_USER . ") ডিলিট/আনব্লক করতে পারবেন।";
    } else {
        $pdo->prepare("DELETE FROM blocked_ips WHERE id = ?")->execute([intval($_GET['unblock_ip'])]);
        $alert_msg = "IP আনব্লক করা হয়েছে।";
    }
}

$availableThemes = [
    'theme_crimson' => ['name' => '১. Crimson Classic', 'swatch' => 'linear-gradient(135deg, #dc2626, #f59e0b)', 'desc' => 'গাঢ় লাল ও সোনালি ক্লাসিক ই-কমার্স থিম'],
    'theme_emerald' => ['name' => '২. Emerald Luxe', 'swatch' => 'linear-gradient(135deg, #059669, #34d399)', 'desc' => 'ফ্রেশ এমেরাল্ড গ্রিন ও প্রিমিয়াম হোয়াইট থিম'],
    'theme_midnight' => ['name' => '৩. Royal Midnight', 'swatch' => 'linear-gradient(135deg, #0f172a, #38bdf8)', 'desc' => 'ডার্ক নেভি/স্লেট ও স্কাই অ্যাম্বার হাইলাইট থিম'],
    'theme_rose' => ['name' => '৪. Rose Velvet', 'swatch' => 'linear-gradient(135deg, #e11d48, #fda4af)', 'desc' => 'সফট রোজ ভেলভেট ও প্যাস্টেল ফ্যাশন থিম'],
    'theme_amber' => ['name' => '৫. Amber Gold', 'swatch' => 'linear-gradient(135deg, #d97706, #fcd34d)', 'desc' => 'ওয়ার্ম অ্যাম্বার গোল্ড ও ব্রোঞ্জ স্টোর থিম'],
    'theme_ocean' => ['name' => '৬. Ocean Teal', 'swatch' => 'linear-gradient(135deg, #0284c7, #22d3ee)', 'desc' => 'ক্লিন ওশান টিল ও স্কাই ব্লু মডার্ন থিম'],
    'theme_lavender' => ['name' => '৭. Lavender Royal', 'swatch' => 'linear-gradient(135deg, #7c3aed, #c084fc)', 'desc' => 'ল্যাভেন্ডার পার্পল ও সফট ভায়োলেট বুটিক থিম'],
    'theme_mint_sand' => ['name' => '৮. Mint & Warm Sand', 'swatch' => 'linear-gradient(135deg, #0d9488, #fb923c)', 'desc' => 'মিন্ট টিল ও ওয়ার্ম স্যান্ড মিনিমাল থিম'],
    'theme_obsidian_gold' => ['name' => '৯. Obsidian Gold', 'swatch' => 'linear-gradient(135deg, #111111, #eab308)', 'desc' => 'ডার্ক অবসিডিয়ান ব্ল্যাক ও প্রিমিয়াম গোল্ড থিম'],
    'theme_velvet_plum' => ['name' => '১০. Velvet Plum', 'swatch' => 'linear-gradient(135deg, #be185d, #f472b6)', 'desc' => 'ভেলভেট প্লাম ও ম্যাজেন্টা এক্সক্লুসিভ থিম']
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_theme_brand'])) {
    $active_tab = 'theme_brand';
    $theme = array_key_exists($_POST['active_theme'] ?? '', $availableThemes) ? $_POST['active_theme'] : 'theme_crimson';
    $site_title = trim($_POST['site_title'] ?? 'স্টুডেন্ট বাজেট কালেকশন');
    $site_subtitle = trim($_POST['site_subtitle'] ?? '');
    $logo_url = trim($_POST['logo_url'] ?? '');
    $footer_text = trim($_POST['footer_text'] ?? 'Ismail Hossain');
    $footer_link = trim($_POST['footer_link'] ?? 'https://wa.me/message/MTUF3TYZKTG4B1');

    $stmt = $pdo->prepare("UPDATE site_settings SET active_theme=?, site_title=?, site_subtitle=?, logo_url=?, footer_text=?, footer_link=? WHERE id=1");
    $stmt->execute([$theme, $site_title, $site_subtitle, $logo_url, $footer_text, $footer_link]);
    $settings = $pdo->query("SELECT * FROM site_settings WHERE id = 1")->fetch(PDO::FETCH_ASSOC);
    $alert_msg = "থিম (" . $availableThemes[$theme]['name'] . "), ব্র্যান্ড তথ্য, লোগো ও ফুটার সেভ হয়েছে!";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_products'])) {
    $active_tab = 'products';
    $postedProducts = $_POST['products'] ?? [];
    $cleanedProducts = [];
    $maxId = 0;

    foreach ($postedProducts as $p) {
        $pid = intval($p['id'] ?? 0);
        if ($pid > $maxId) $maxId = $pid;
    }

    foreach ($postedProducts as $p) {
        $title = trim($p['title'] ?? '');
        $numPrice = max(1, intval($p['numericPrice'] ?? 0));
        $regPrice = max($numPrice, intval($p['regularPrice'] ?? $numPrice));

        $rawVariants = trim($p['variants_text'] ?? '');
        $parts = preg_split('/[\n,]+/', $rawVariants);
        $variants = [];
        foreach ($parts as $part) {
            $v = trim($part);
            if ($v !== '') $variants[] = $v;
        }

        $imgs = [];
        if (!empty($p['images']) && is_array($p['images'])) {
            foreach ($p['images'] as $img) {
                $u = trim($img['url'] ?? '');
                $c = trim($img['color'] ?? '');
                if ($u !== '') {
                    $imgs[] = ['url' => $u, 'color' => $c !== '' ? $c : 'কালো'];
                }
            }
        }

        if ($title === '' && empty($imgs)) continue;
        if ($title === '') $title = 'নতুন প্রোডাক্ট';
        if (empty($imgs)) {
            $imgs[] = ['url' => 'https://offer.dhakaborka.com/wp-content/uploads/2026/09/received_1387280466207370.jpeg', 'color' => 'কালো'];
        }

        $hasSize = !empty($p['hasSize']);
        if ($hasSize && empty($variants)) {
            $variants = ["৫০ (বডি 44)", "৫২ (বডি 46)", "৫৪ (বডি 48)"];
        }

        $pid = intval($p['id'] ?? 0);
        if ($pid <= 0) {
            $maxId++;
            $pid = $maxId;
        }

        $cleanedProducts[] = [
            'id' => $pid,
            'title' => $title,
            'numericPrice' => $numPrice,
            'regularPrice' => $regPrice,
            'hasHijabAddon' => !empty($p['hasHijabAddon']),
            'hasSize' => $hasSize,
            'variants' => $variants,
            'images' => $imgs
        ];
    }

    $pdo->prepare("UPDATE site_settings SET products_json=? WHERE id=1")->execute([json_encode($cleanedProducts, JSON_UNESCAPED_UNICODE)]);
    $settings = $pdo->query("SELECT * FROM site_settings WHERE id = 1")->fetch(PDO::FETCH_ASSOC);
    $alert_msg = "সকল প্রোডাক্ট, প্রাইস, ভ্যারিয়েন্ট ও ছবির লিংক সেভ হয়েছে!";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_delivery'])) {
    $active_tab = 'delivery';
    $delivery_inside = max(0, intval($_POST['delivery_inside'] ?? 80));
    $delivery_outside = max(0, intval($_POST['delivery_outside'] ?? 150));
    $free_delivery_all = !empty($_POST['free_delivery_all']) ? 1 : 0;
    $order_cooldown_minutes = min(4320, max(0, intval($_POST['order_cooldown_minutes'] ?? 1)));

    $stmt = $pdo->prepare("UPDATE site_settings SET delivery_inside=?, delivery_outside=?, free_delivery_all=?, order_cooldown_minutes=? WHERE id=1");
    $stmt->execute([$delivery_inside, $delivery_outside, $free_delivery_all, $order_cooldown_minutes]);
    $settings = $pdo->query("SELECT * FROM site_settings WHERE id = 1")->fetch(PDO::FETCH_ASSOC);
    $alert_msg = "ডেলিভারি চার্জ ও অর্ডার কুলডাউন সময় ({$order_cooldown_minutes} মিনিট) সেভ হয়েছে!";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_payment'])) {
    $active_tab = 'payment';
    $hotline_phone = trim($_POST['hotline_phone'] ?? '09658085033');
    $bkash_merchant = trim($_POST['bkash_merchant_number'] ?? '01910919875');
    $bkash_qr_url = trim($_POST['bkash_qr_url'] ?? '');
    $fabric_title = trim($_POST['fabric_badge_title'] ?? '');
    $fabric_desc = trim($_POST['fabric_badge_desc'] ?? '');
    $wa_url = normalizeWhatsappInput($_POST['whatsapp_url'] ?? ($settings['whatsapp_url'] ?? ''));

    try {
        $colsStmt = $pdo->query("SHOW COLUMNS FROM site_settings");
        $existingCols = $colsStmt ? $colsStmt->fetchAll(PDO::FETCH_COLUMN) : [];
        if (!in_array('whatsapp_url', $existingCols, true)) {
            $pdo->exec("ALTER TABLE site_settings ADD COLUMN whatsapp_url VARCHAR(255) DEFAULT ''");
        }
    } catch (Throwable $e) {
    }

    $stmt = $pdo->prepare("UPDATE site_settings SET hotline_phone=?, bkash_merchant_number=?, bkash_qr_url=?, fabric_badge_title=?, fabric_badge_desc=?, whatsapp_url=? WHERE id=1");
    $stmt->execute([$hotline_phone, $bkash_merchant, $bkash_qr_url, $fabric_title, $fabric_desc, $wa_url]);
    $settings = $pdo->query("SELECT * FROM site_settings WHERE id = 1")->fetch(PDO::FETCH_ASSOC);
    $alert_msg = "হটলাইন, হোয়াটসঅ্যাপ, পেমেন্ট নম্বর ও ব্যানার সেভ হয়েছে!";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_faq'])) {
    $active_tab = 'faq';
    $postedFaq = $_POST['faq'] ?? [];
    $cleanedFaq = [];
    foreach ($postedFaq as $item) {
        $q = trim($item['q'] ?? '');
        $a = trim($item['a'] ?? '');
        if ($q !== '' && $a !== '') {
            $cleanedFaq[] = ['q' => $q, 'a' => $a];
        }
    }
    $pdo->prepare("UPDATE site_settings SET faq_json=? WHERE id=1")->execute([json_encode($cleanedFaq, JSON_UNESCAPED_UNICODE)]);
    $settings = $pdo->query("SELECT * FROM site_settings WHERE id = 1")->fetch(PDO::FETCH_ASSOC);
    $alert_msg = "FAQ প্রশ্ন ও উত্তর আপডেট হয়েছে!";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_pixels'])) {
    $active_tab = 'pixels';
    $fb_pixel = trim($_POST['fb_pixel'] ?? '');
    $gtm_id = trim($_POST['gtm_id'] ?? '');
    $tiktok_pixel = trim($_POST['tiktok_pixel'] ?? '');
    $snapchat_pixel = trim($_POST['snapchat_pixel'] ?? '');

    $stmt = $pdo->prepare("UPDATE site_settings SET fb_pixel=?, gtm_id=?, tiktok_pixel=?, snapchat_pixel=? WHERE id=1");
    $stmt->execute([$fb_pixel, $gtm_id, $tiktok_pixel, $snapchat_pixel]);
    $settings = $pdo->query("SELECT * FROM site_settings WHERE id = 1")->fetch(PDO::FETCH_ASSOC);
    $alert_msg = "পিক্সেল ও অ্যানালিটিক্স আইডি সেভ হয়েছে!";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_telegram'])) {
    $active_tab = 'telegram';
    $tg_token = trim($_POST['telegram_bot_token'] ?? '');
    $tg_chat_id = trim($_POST['telegram_chat_id'] ?? '');

    $stmt = $pdo->prepare("UPDATE site_settings SET telegram_bot_token=?, telegram_chat_id=? WHERE id=1");
    $stmt->execute([$tg_token, $tg_chat_id]);
    $settings = $pdo->query("SELECT * FROM site_settings WHERE id = 1")->fetch(PDO::FETCH_ASSOC);
    $alert_msg = "টেলিগ্রাম বট টোকেন ও চ্যাট আইডি সেভ হয়েছে!";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_steadfast'])) {
    $active_tab = 'steadfast';
    $new_pass = trim($_POST['admin_password'] ?? '') ?: $admin_pass;
    $sf_api = trim($_POST['steadfast_api_key'] ?? '');
    $sf_secret = trim($_POST['steadfast_secret_key'] ?? '');
    $sf_note = trim($_POST['steadfast_default_note'] ?? '');

    $stmt = $pdo->prepare("UPDATE site_settings SET admin_password=?, steadfast_api_key=?, steadfast_secret_key=?, steadfast_default_note=? WHERE id=1");
    $stmt->execute([$new_pass, $sf_api, $sf_secret, $sf_note]);
    $settings = $pdo->query("SELECT * FROM site_settings WHERE id = 1")->fetch(PDO::FETCH_ASSOC);
    $admin_pass = $new_pass;
    $alert_msg = "Steadfast API, নোট ও অ্যাডমিন পাসওয়ার্ড সেভ হয়েছে!";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_admin_order'])) {
    $active_tab = 'orders';
    $ord_code = 'DB-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));
    $c_name = trim($_POST['name'] ?? '');
    $c_phone = trim($_POST['phone'] ?? '');
    $c_address = trim($_POST['address'] ?? '');
    $d_area = trim($_POST['delivery_area'] ?? 'ঢাকার বাইরে');
    $p_method = trim($_POST['payment_method'] ?? 'cod');
    $g_total = max(0, intval($_POST['grand_total'] ?? 0));
    $o_status = trim($_POST['order_status'] ?? 'Confirmed');
    $item_note = trim($_POST['item_summary'] ?? 'অ্যাডমিন প্যানেল থেকে যুক্ত অর্ডার');

    $itemsArr = [[
        'title' => $item_note,
        'color' => '-',
        'size' => '-',
        'qty' => 1,
        'price' => $g_total
    ]];

    if ($c_name !== '' && $c_phone !== '' && $c_address !== '') {
        try {
            $stmt = $pdo->prepare("INSERT INTO `orders`
                (`order_id`, `name`, `phone`, `address`, `delivery_area`, `payment_method`, `items_json`, `subtotal`, `shipping`, `grand_total`, `order_status`)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, 0, ?, ?)");
            $stmt->execute([
                $ord_code,
                $c_name,
                $c_phone,
                $c_address,
                $d_area,
                $p_method,
                json_encode($itemsArr, JSON_UNESCAPED_UNICODE),
                $g_total,
                $g_total,
                $o_status
            ]);
        } catch (Throwable $e) {
            $stmt = $pdo->prepare("INSERT INTO `orders` (`order_id`, `name`, `phone`, `address`, `items_json`, `grand_total`, `order_status`) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $ord_code,
                $c_name,
                $c_phone,
                $c_address,
                json_encode($itemsArr, JSON_UNESCAPED_UNICODE),
                $g_total,
                $o_status
            ]);
        }

        if (!empty($_POST['notify_telegram']) && !empty($settings['telegram_bot_token']) && !empty($settings['telegram_chat_id'])) {
            $tgMsg = "নতুন অর্ডার (অ্যাডমিন প্যানেল থেকে যুক্ত)\nঅর্ডার আইডি: {$ord_code}\nগ্রাহক: {$c_name} ({$c_phone})\nঠিকানা: {$c_address} ({$d_area})\nআইটেম: {$item_note}\nসর্বমোট: ৳{$g_total}";
            $ch = curl_init("https://api.telegram.org/bot" . $settings['telegram_bot_token'] . "/sendMessage");
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
                'chat_id' => $settings['telegram_chat_id'],
                'text' => $tgMsg
            ]));
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
            curl_exec($ch);
            curl_close($ch);
        }

        $alert_msg = "নতুন অর্ডার ({$ord_code}) সফলভাবে জমা হয়েছে!";
    } else {
        $alert_msg = "কাস্টমারের নাম, মোবাইল নম্বর ও ঠিকানা দিন।";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_order'])) {
    $active_tab = 'orders';
    $stmt = $pdo->prepare("UPDATE orders SET name=?, phone=?, address=?, grand_total=?, order_status=? WHERE id=?");
    $stmt->execute([trim($_POST['name']), trim($_POST['phone']), trim($_POST['address']), intval($_POST['grand_total']), trim($_POST['order_status']), intval($_POST['id'])]);
    $alert_msg = "অর্ডার তথ্য আপডেট করা হয়েছে!";
}

if (isset($_GET['delete_order'])) {
    if (!$canDelete) {
        header("Location: admin.php?tab=orders&delete_denied=1");
        exit;
    }
    $pdo->prepare("DELETE FROM orders WHERE id=?")->execute([intval($_GET['delete_order'])]);
    header("Location: admin.php?tab=orders&deleted=1");
    exit;
}
if (isset($_GET['deleted'])) {
    $active_tab = 'orders';
    $alert_msg = "অর্ডারটি ডিলিট করা হয়েছে।";
}
if (isset($_GET['delete_denied'])) {
    $active_tab = 'orders';
    $error_msg = "অনুমতি নেই! শুধুমাত্র মেইন অ্যাডমিন (" . MAIN_ADMIN_USER . ") ডিলিট করতে পারবেন; আপনি এডিট ও বাকি সব কাজ করতে পারবেন।";
}

if (isset($_GET['send_steadfast'])) {
    $active_tab = 'orders';
    $ord_db_id = intval($_GET['send_steadfast']);
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE id=?");
    $stmt->execute([$ord_db_id]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($order) {
        $api_key = $settings['steadfast_api_key'] ?? '';
        $secret_key = $settings['steadfast_secret_key'] ?? '';
        $custom_note = trim($settings['steadfast_default_note'] ?? '');

        if (empty($api_key) || empty($secret_key)) {
            $alert_msg = "প্রথমে '৯. Steadfast API ও নোট' সেকশন থেকে API Key ও Secret Key সেভ করুন!";
        } else {
            $payload = [
                "invoice" => $order['order_id'],
                "recipient_name" => $order['name'],
                "recipient_phone" => $order['phone'],
                "recipient_address" => $order['address'],
                "cod_amount" => intval($order['grand_total']),
                "note" => $custom_note
            ];

            $ch = curl_init("https://portal.packzy.com/api/v1/create_order");
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                "Api-Key: " . $api_key,
                "Secret-Key: " . $secret_key,
                "Content-Type: application/json"
            ]);
            $response = curl_exec($ch);
            $curl_err = curl_error($ch);
            curl_close($ch);

            if ($curl_err) {
                $alert_msg = "কুরিয়ার সংযোগ ত্রুটি: " . $curl_err;
            } else {
                $res_data = json_decode($response, true);
                if (isset($res_data['status']) && $res_data['status'] == 200 && isset($res_data['consignment'])) {
                    $cid = $res_data['consignment']['consignment_id'];
                    $tcode = $res_data['consignment']['tracking_code'];
                    $pdo->prepare("UPDATE orders SET order_status='Sent to Courier', steadfast_consignment_id=?, steadfast_tracking_code=? WHERE id=?")->execute([$cid, $tcode, $ord_db_id]);
                    $alert_msg = "Steadfast-এ পার্সেল এন্ট্রি হয়েছে! CID: $cid | Tracking: $tcode";
                } else {
                    $alert_msg = "Steadfast এন্ট্রি ব্যর্থ: " . htmlspecialchars($res_data['message'] ?? $response);
                }
            }
        }
    }
}

$subAdmins = [];
try {
    $subAdmins = $pdo->query("SELECT id, username, created_at FROM admin_users ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $e) {
    $subAdmins = [];
}

$orders = [];
try {
    $orders = $pdo->query("SELECT * FROM orders ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $e1) {
    try {
        $orders = array_reverse($pdo->query("SELECT * FROM orders")->fetchAll(PDO::FETCH_ASSOC));
    } catch (Throwable $e2) {
        $orders = [];
        $order_query_error = $e2->getMessage();
    }
}

$blockedIps = [];
try {
    $blockedIps = $pdo->query("SELECT * FROM blocked_ips ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $e) {
    $blockedIps = [];
}
$blockedIpSet = array_column($blockedIps, 'ip_address');

$productsList = json_decode($settings['products_json'] ?? '[]', true);
if (!is_array($productsList)) $productsList = [];
$faqList = json_decode($settings['faq_json'] ?? '[]', true);
if (!is_array($faqList)) $faqList = [];

$total_sales = 0;
$today_orders = 0;
$today_str = date('Y-m-d');
foreach ($orders as $o) {
    if (($o['order_status'] ?? '') !== 'Cancelled') {
        $total_sales += intval($o['grand_total'] ?? 0);
    }
    if (strpos((string)($o['created_at'] ?? ''), $today_str) === 0) {
        $today_orders++;
    }
}

$currentCooldownMins = isset($settings['order_cooldown_minutes']) ? intval($settings['order_cooldown_minutes']) : 1;

$allTabs = ['orders', 'products', 'theme_brand', 'delivery', 'payment', 'faq', 'pixels', 'telegram', 'steadfast', 'ip_block', 'password', 'social_links', 'footer_policies'];
$tabMeta = [
    'orders' => [
        'label' => '১. অর্ডার ও ফল্ট চেকার',
        'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>'
    ],
    'products' => [
        'label' => '২. প্রোডাক্ট ম্যানেজ',
        'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/></svg>'
    ],
    'theme_brand' => [
        'label' => '৩. ১০টি থিম ও লোগো',
        'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>'
    ],
    'delivery' => [
        'label' => '৪. ডেলিভারি ও কুলডাউন',
        'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>'
    ],
    'payment' => [
        'label' => '৫. হটলাইন ও পেমেন্ট',
        'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>'
    ],
    'faq' => [
        'label' => '৬. FAQ সেকশন',
        'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>'
    ],
    'pixels' => [
        'label' => '৭. পিক্সেল ও অ্যানালিটিক্স',
        'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>'
    ],
    'telegram' => [
        'label' => '৮. টেলিগ্রাম বট আইডি',
        'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>'
    ],
    'steadfast' => [
        'label' => '৯. Steadfast API ও নোট',
        'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>'
    ],
    'ip_block' => [
        'label' => '১০. IP ব্লক তালিকা',
        'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/></svg>'
    ],
    'password' => [
        'label' => '১১. অ্যাডমিন ও পাসওয়ার্ড',
        'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>'
    ],
    'social_links' => [
        'label' => '১২. হোয়াটসঅ্যাপ ও সোশ্যাল লিংক',
        'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>'
    ],
    'footer_policies' => [
        'label' => '১৩. ফুটার পলিসি ও এবাউট',
        'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>'
    ]
];
?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>অ্যাডমিন ড্যাশবোর্ড</title>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; font-family: 'Hind Siliguri', sans-serif; margin: 0; padding: 0; }
        body { background: #f3f4f6; color: #1e293b; min-height: 100vh; }

        .topbar { background: #2d3436; color: #fff; height: 60px; padding: 0 16px; display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; z-index: 1000; box-shadow: 0 2px 8px rgba(0,0,0,0.15); }
        .topbar-left { display: flex; align-items: center; gap: 12px; }
        .menu-toggle-btn { background: transparent; border: none; color: #fff; width: 38px; height: 38px; border-radius: 8px; display: flex; align-items: center; justify-content: center; cursor: pointer; }
        .menu-toggle-btn svg { width: 22px; height: 22px; }
        .brand-logo-img { height: 38px; max-width: 150px; object-fit: contain; background: #fff; border-radius: 6px; padding: 2px 6px; }
        .brand-title-text { font-size: 17px; font-weight: 700; color: #fff; }
        .topbar-right { display: flex; align-items: center; gap: 10px; }
        .top-action-link { color: #fff; text-decoration: none; font-size: 13px; font-weight: 700; padding: 6px 11px; border-radius: 6px; display: inline-flex; align-items: center; gap: 6px; }

        .app-shell { display: flex; min-height: calc(100vh - 60px); position: relative; }
        .sidebar { width: 265px; background: #090a0d; color: #cbd5e1; flex-shrink: 0; padding: 14px 0; transition: transform 0.25s ease; z-index: 950; }
        .sidebar-heading { padding: 8px 18px 14px; font-size: 13px; font-weight: 700; color: #94a3b8; border-bottom: 1px solid rgba(255,255,255,0.08); margin-bottom: 8px; display: flex; align-items: center; gap: 8px; }
        .side-nav-btn { width: 100%; background: transparent; border: none; color: #cbd5e1; padding: 12px 18px; display: flex; align-items: center; gap: 12px; font-size: 14px; font-weight: 600; text-align: left; cursor: pointer; border-left: 3px solid transparent; transition: 0.2s; }
        .side-nav-btn svg { width: 18px; height: 18px; flex-shrink: 0; }
        .side-nav-btn:hover { background: rgba(255,255,255,0.06); color: #fff; }
        .side-nav-btn.active { background: rgba(255,255,255,0.1); color: #fff; border-left-color: #38bdf8; font-weight: 700; }

        .sidebar-backdrop { display: none; position: fixed; inset: 60px 0 0 0; background: rgba(0,0,0,0.45); z-index: 900; }
        .sidebar-backdrop.open { display: block; }

        .main-content { flex: 1; padding: 20px; max-width: 100%; overflow-x: hidden; }
        .page-heading-bar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 18px; }
        .page-heading-title { font-size: 22px; font-weight: 700; color: #1e293b; display: flex; align-items: center; gap: 10px; }
        .role-pill { display: inline-flex; align-items: center; gap: 6px; padding: 4px 11px; border-radius: 20px; font-size: 12px; font-weight: 700; }
        .role-pill.main { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
        .role-pill.sub { background: #fef3c7; color: #92400e; border: 1px solid #fcd34d; }

        .stat-cards-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 22px; }
        .stat-card { background: #fff; border-radius: 10px; padding: 20px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 2px 10px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; cursor: pointer; transition: transform 0.2s; }
        .stat-card:hover { transform: translateY(-2px); }
        .stat-icon-circle { width: 58px; height: 58px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .stat-icon-circle svg { width: 26px; height: 26px; }
        .stat-purple { background: #ede9fe; color: #7c3aed; }
        .stat-green { background: #d1fae5; color: #059669; }
        .stat-blue { background: #e0f2fe; color: #0284c7; }
        .stat-amber { background: #fef3c7; color: #d97706; }
        .stat-text-right { text-align: right; }
        .stat-num { font-size: 26px; font-weight: 700; color: #1e293b; line-height: 1.1; }
        .stat-label { font-size: 14px; color: #64748b; font-weight: 600; margin-top: 4px; }

        .tab-panel { display: none; }
        .tab-panel.active { display: block; }

        .alert-box { background: #dcfce7; border: 1px solid #22c55e; color: #166534; padding: 13px 18px; border-radius: 8px; margin-bottom: 18px; font-weight: 700; }
        .err-box { background: #fee2e2; border: 1px solid #ef4444; color: #991b1b; padding: 13px 18px; border-radius: 8px; margin-bottom: 18px; font-weight: 700; }
        .card { background: #fff; border-radius: 10px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 22px; border: 1px solid #e2e8f0; }
        .card-header-flex { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 15px; border-bottom: 1px solid #e2e8f0; padding-bottom: 12px; }
        .card-title { font-size: 18px; font-weight: 700; color: #0f172a; display: flex; align-items: center; gap: 8px; }
        .card-title svg { width: 20px; height: 20px; color: #0284c7; }

        .orders-box-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(340px, 1fr)); gap: 16px; }
        .order-single-box { background: #f8fafc; border: 1px solid #cbd5e1; border-left: 5px solid #0284c7; border-radius: 12px; padding: 16px; display: flex; flex-direction: column; justify-content: space-between; gap: 12px; box-shadow: 0 2px 8px rgba(15,23,42,0.05); transition: transform 0.15s, box-shadow 0.15s; }
        .order-single-box:hover { transform: translateY(-2px); box-shadow: 0 6px 16px rgba(15,23,42,0.08); }
        .order-single-box.is-sent { border-left-color: #059669; }
        .order-single-box.is-cancelled { border-left-color: #dc2626; opacity: 0.9; }
        .order-box-top { display: flex; justify-content: space-between; align-items: flex-start; gap: 8px; padding-bottom: 10px; border-bottom: 1px dashed #cbd5e1; }
        .order-id-text { font-size: 15px; font-weight: 700; color: #0f172a; }
        .order-time-text { font-size: 12px; color: #64748b; }
        .order-box-section { background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 12px; font-size: 13.5px; line-height: 1.55; }
        .order-section-label { font-size: 11.5px; font-weight: 700; color: #64748b; text-transform: uppercase; margin-bottom: 4px; }
        .order-total-row { display: flex; justify-content: space-between; align-items: center; background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 8px; padding: 9px 12px; font-size: 14px; font-weight: 700; color: #1e3a8a; }
        .order-box-actions { display: flex; flex-wrap: wrap; gap: 7px; padding-top: 6px; }

        .settings-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 15px; }
        .form-group label { display: block; font-size: 13px; font-weight: 700; color: #334155; margin-bottom: 5px; }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; background: #fff; }
        .free-delivery-toggle-box { background: #ecfdf5; border: 1px solid #6ee7b7; padding: 12px 14px; border-radius: 8px; margin-top: 14px; display: flex; align-items: center; gap: 10px; }
        .free-delivery-toggle-box input[type="checkbox"] { width: 18px; height: 18px; accent-color: #059669; cursor: pointer; }
        .btn-save { background: #059669; color: white; border: none; padding: 11px 22px; border-radius: 8px; font-weight: 700; cursor: pointer; font-size: 15px; margin-top: 15px; }
        .btn-save:hover { background: #047857; }
        .btn-add-prod { background: #0f172a; color: #fff; border: none; padding: 9px 16px; border-radius: 8px; font-size: 14px; font-weight: 700; cursor: pointer; }
        .btn-add-prod:hover { background: #1e293b; }

        .theme-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 12px; margin-bottom: 18px; }
        .theme-option-card { border: 2px solid #cbd5e1; border-radius: 10px; padding: 12px; cursor: pointer; display: flex; align-items: flex-start; gap: 10px; background: #f8fafc; transition: 0.2s; }
        .theme-option-card.selected { border-color: #059669; background: #ecfdf5; }
        .theme-swatch { width: 28px; height: 28px; border-radius: 50%; flex-shrink: 0; border: 2px solid #fff; box-shadow: 0 2px 6px rgba(0,0,0,0.2); margin-top: 2px; }

        .prod-search-bar { display: flex; gap: 10px; margin-bottom: 14px; flex-wrap: wrap; }
        .prod-search-bar input { flex: 1; min-width: 200px; padding: 10px 14px; border: 1.5px solid #cbd5e1; border-radius: 8px; font-size: 14px; background: #fff; }
        .prod-search-bar button { background: #29b6f6; color: #fff; border: none; padding: 10px 20px; border-radius: 8px; font-size: 14px; font-weight: 700; cursor: pointer; }

        .prod-table-head { display: grid; grid-template-columns: 74px 1.6fr 74px; gap: 10px; padding: 12px 14px; background: #eef2f6; border-radius: 8px; font-size: 13.5px; font-weight: 700; color: #334155; margin-bottom: 10px; align-items: center; }

        .products-serial-list { display: flex; flex-direction: column; gap: 12px; }
        .prod-serial-row { border: 1.5px solid #e2e8f0; border-radius: 10px; background: #fff; box-shadow: 0 2px 6px rgba(15,23,42,0.04); overflow: hidden; transition: border-color 0.2s, box-shadow 0.2s; }
        .prod-serial-row.is-open { border-color: #0284c7; box-shadow: 0 6px 18px rgba(2,132,199,0.12); background: #f8fafc; }

        .prod-row-summary { display: grid; grid-template-columns: 74px 1.6fr 74px; gap: 10px; padding: 14px; align-items: center; background: #fff; }
        .prod-action-stack { display: flex; flex-direction: column; gap: 8px; align-items: center; justify-content: center; }
        .prod-icon-btn { background: transparent; border: none; color: #475569; cursor: pointer; padding: 4px; border-radius: 6px; display: inline-flex; align-items: center; justify-content: center; transition: background 0.15s, color 0.15s; }
        .prod-icon-btn:hover { background: #f1f5f9; color: #0f172a; }
        .prod-icon-btn.del:hover { background: #fee2e2; color: #dc2626; }
        .prod-icon-btn svg { width: 18px; height: 18px; }

        .prod-name-trigger { background: transparent; border: none; text-align: left; font-size: 15.5px; font-weight: 700; color: #1e293b; cursor: pointer; display: flex; flex-direction: column; gap: 4px; }
        .prod-name-trigger:hover .prod-title-text { color: #0284c7; text-decoration: underline; }
        .prod-sl-tag { font-size: 11.5px; color: #64748b; font-weight: 700; }
        .prod-price-mini { font-size: 12.5px; color: #059669; font-weight: 700; }

        .prod-thumb-circle { width: 58px; height: 58px; border-radius: 50%; object-fit: cover; border: 2px solid #e2e8f0; background: #f8fafc; display: block; margin: 0 auto; }

        .prod-edit-card { display: none; border-top: 1.5px dashed #cbd5e1; padding: 16px; background: #f8fafc; }
        .prod-serial-row.is-open .prod-edit-card { display: block; }
        .prod-card-top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; padding-bottom: 8px; border-bottom: 1px dashed #cbd5e1; gap: 8px; flex-wrap: wrap; }
        .prod-box-section { background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px; margin-bottom: 12px; }
        .prod-edit-top { display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 10px; }
        .img-row-item { display: flex; gap: 8px; align-items: center; margin-bottom: 8px; flex-wrap: wrap; }
        .img-row-item input[type="text"] { flex: 1; min-width: 140px; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; background: #fff; }
        .btn-add-img { background: #0284c7; color: #fff; border: none; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 700; cursor: pointer; }
        .btn-rm-img { background: #ef4444; color: #fff; border: none; padding: 6px 10px; border-radius: 6px; font-size: 12px; font-weight: 700; cursor: pointer; }
        .btn-collapse-box { background: #e2e8f0; color: #0f172a; border: none; padding: 6px 11px; border-radius: 6px; font-size: 12px; font-weight: 700; cursor: pointer; }

        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { padding: 10px; border-bottom: 1px solid #e2e8f0; text-align: left; vertical-align: top; }
        th { background: #f8fafc; font-weight: 700; color: #0f172a; }
        .btn-sf { background: #0284c7; color: white; padding: 6px 11px; border-radius: 6px; text-decoration: none; font-weight: 700; font-size: 12px; display: inline-block; }
        .btn-fraud { background: #7c3aed; color: white; border: none; padding: 6px 11px; border-radius: 6px; font-weight: 700; font-size: 12px; display: inline-block; cursor: pointer; }
        .btn-block-ip { background: #991b1b; color: white; padding: 3px 8px; border-radius: 5px; text-decoration: none; font-weight: 700; font-size: 11px; display: inline-block; margin-left: 4px; }
        .btn-edit { background: #f59e0b; color: #0f172a; border: none; padding: 6px 11px; border-radius: 6px; font-weight: 700; font-size: 12px; cursor: pointer; }
        .btn-del { background: #dc2626; color: white; padding: 6px 11px; border-radius: 6px; text-decoration: none; font-weight: 700; font-size: 12px; display: inline-block; border: none; cursor: pointer; }
        .btn-del.locked { background: #94a3b8; color: #f8fafc; cursor: not-allowed; }
        .badge { padding: 3px 9px; border-radius: 12px; font-size: 12px; font-weight: 700; background: #e2e8f0; color: #1e293b; }
        .badge-sent { background: #dcfce7; color: #166534; }
        .badge-blocked { background: #fee2e2; color: #991b1b; padding: 2px 7px; border-radius: 8px; font-size: 11px; font-weight: 700; margin-left: 4px; }

        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); align-items: center; justify-content: center; z-index: 9999; }
        .modal.active { display: flex; }
        .modal-content { background: #fff; padding: 25px; border-radius: 12px; width: 92%; max-width: 520px; max-height: 90vh; overflow-y: auto; }
        .fraud-summary-box { background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 10px; padding: 14px; margin-bottom: 14px; }
        .fraud-verdict-high { color: #dc2626; font-weight: 700; }
        .fraud-verdict-mid { color: #d97706; font-weight: 700; }
        .fraud-verdict-low { color: #059669; font-weight: 700; }

        @media (max-width: 820px) {
            .sidebar { position: fixed; top: 60px; left: 0; bottom: 0; transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .orders-box-grid { grid-template-columns: 1fr; }
            .prod-table-head, .prod-row-summary { grid-template-columns: 56px 1.4fr 62px; gap: 8px; padding: 10px; }
            .prod-thumb-circle { width: 48px; height: 48px; }
        }
    </style>
</head>
<body>

<div class="topbar">
    <div class="topbar-left">
        <button type="button" class="menu-toggle-btn" onclick="toggleSidebar()" aria-label="Menu">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                <line x1="3" y1="6" x2="21" y2="6"/>
                <line x1="3" y1="12" x2="21" y2="12"/>
                <line x1="3" y1="18" x2="21" y2="18"/>
            </svg>
        </button>
        <?php if (!empty($settings['logo_url'])): ?>
            <img src="<?= htmlspecialchars($settings['logo_url']) ?>" alt="Logo" class="brand-logo-img">
        <?php endif; ?>
        <span class="brand-title-text"><?= htmlspecialchars($settings['site_title'] ?? 'অ্যাডমিন ড্যাশবোর্ড') ?></span>
    </div>
    <div class="topbar-right">
        <a href="index.php" class="top-action-link" style="background:#059669;">ওয়েবসাইট</a>
        <a href="admin.php?logout=1" class="top-action-link" style="background:#dc2626;">লগআউট</a>
    </div>
</div>

<div class="sidebar-backdrop" id="sidebarBackdrop" onclick="toggleSidebar(false)"></div>

<div class="app-shell">
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-heading">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/></svg>
            <span>অ্যাডমিন ড্যাশবোর্ড</span>
        </div>
        <?php foreach ($allTabs as $tKey): ?>
            <button type="button" id="side-btn-<?= $tKey ?>" class="side-nav-btn <?= $active_tab === $tKey ? 'active' : '' ?>" onclick="switchAdminTab('<?= $tKey ?>'); if (window.innerWidth <= 820) toggleSidebar(false);">
                <?= $tabMeta[$tKey]['icon'] ?>
                <span><?= $tabMeta[$tKey]['label'] ?></span>
            </button>
        <?php endforeach; ?>
    </aside>

    <main class="main-content">
        <div class="page-heading-bar">
            <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                <h1 class="page-heading-title">অ্যাডমিন ড্যাশবোর্ড</h1>
                <?php if ($canDelete): ?>
                    <span class="role-pill main">✓ মেইন অ্যাডমিন (সকল ডিলিট ও এডিট অনুমতি সক্রিয়)</span>
                <?php else: ?>
                    <span class="role-pill sub">🔒 এডিট ও সাধারণ পারমিশন (ডিলিট অনুমতি নেই)</span>
                <?php endif; ?>
            </div>
            <span style="font-size:13px; color:#64748b; font-weight:600;">
                ইউজার: <strong><?= htmlspecialchars($currentAdminLabel) ?></strong> | কুলডাউন: <strong><?= $currentCooldownMins ?> মিনিট</strong> | ব্লকড IP: <strong><?= count($blockedIps) ?>টি</strong>
            </span>
        </div>

        <div class="stat-cards-grid">
            <div class="stat-card" onclick="switchAdminTab('orders')">
                <div class="stat-icon-circle stat-purple">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                </div>
                <div class="stat-text-right">
                    <div class="stat-num"><?= count($orders) ?></div>
                    <div class="stat-label">মোট অর্ডার</div>
                </div>
            </div>

            <div class="stat-card" onclick="switchAdminTab('orders')">
                <div class="stat-icon-circle stat-green">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                </div>
                <div class="stat-text-right">
                    <div class="stat-num"><?= $today_orders ?></div>
                    <div class="stat-label">আজকের অর্ডার</div>
                </div>
            </div>

            <div class="stat-card" onclick="switchAdminTab('products')">
                <div class="stat-icon-circle stat-blue">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/></svg>
                </div>
                <div class="stat-text-right">
                    <div class="stat-num"><?= count($productsList) ?></div>
                    <div class="stat-label">প্রোডাক্ট</div>
                </div>
            </div>

            <div class="stat-card" onclick="switchAdminTab('ip_block')">
                <div class="stat-icon-circle stat-amber">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/></svg>
                </div>
                <div class="stat-text-right">
                    <div class="stat-num"><?= count($blockedIps) ?></div>
                    <div class="stat-label">ব্লকড IP</div>
                </div>
            </div>
        </div>

        <?php if ($alert_msg): ?>
            <div class="alert-box"><?= htmlspecialchars($alert_msg) ?></div>
        <?php endif; ?>

        <?php if ($error_msg): ?>
            <div class="err-box"><?= htmlspecialchars($error_msg) ?></div>
        <?php endif; ?>

        <?php if ($order_query_error): ?>
            <div class="err-box">Orders টেবিল পড়তে সমস্যা হচ্ছে: <?= htmlspecialchars($order_query_error) ?></div>
        <?php endif; ?>

        <div id="panel-orders" class="tab-panel <?= $active_tab === 'orders' ? 'active' : '' ?>">
            <div class="card">
                <div class="card-header-flex">
                    <div class="card-title"><?= $tabMeta['orders']['icon'] ?><span>অনলাইন অর্ডার বক্স, ফল্ট কাস্টমার চেকার ও কুরিয়ার</span></div>
                    <div style="display:flex; gap:8px; flex-wrap:wrap;">
                        <button type="button" class="btn-add-prod" style="background:#7c3aed;" onclick="openFraudModal('')">ফল্ট কাস্টমার চেক</button>
                        <button type="button" class="btn-add-prod" onclick="openAddOrderModal()">+ নতুন অর্ডার যোগ করুন</button>
                    </div>
                </div>

                <?php if (empty($orders)): ?>
                    <div style="text-align:center; padding:30px; color:#64748b; font-weight:600;">
                        <code>orders</code> টেবিলে এখনো কোনো অর্ডার পাওয়া যায়নি। নতুন অর্ডার আসলে বা "+ নতুন অর্ডার যোগ করুন" চাপলে এখানে বক্স আকারে দেখা যাবে।
                    </div>
                <?php else: ?>
                    <div class="orders-box-grid">
                        <?php foreach ($orders as $row):
                            $items = json_decode($row['items_json'] ?? '[]', true);
                            $rowId = intval($row['id'] ?? 0);
                            $rowOrderId = (string)($row['order_id'] ?? ('ORD-' . $rowId));
                            $rowIp = trim($row['customer_ip'] ?? '');
                            $isRowIpBlocked = ($rowIp !== '' && in_array($rowIp, $blockedIpSet, true));
                            $statusRaw = trim($row['order_status'] ?? 'Pending');
                            $boxExtraClass = !empty($row['steadfast_consignment_id']) ? 'is-sent' : (strtolower($statusRaw) === 'cancelled' ? 'is-cancelled' : '');
                        ?>
                        <div class="order-single-box <?= $boxExtraClass ?>">
                            <div>
                                <div class="order-box-top">
                                    <div>
                                        <div class="order-id-text">#<?= htmlspecialchars($rowOrderId) ?></div>
                                        <div class="order-time-text"><?= htmlspecialchars($row['created_at'] ?? '') ?></div>
                                    </div>
                                    <span class="badge <?= !empty($row['steadfast_consignment_id']) ? 'badge-sent' : '' ?>"><?= htmlspecialchars($statusRaw) ?></span>
                                </div>

                                <div class="order-box-section" style="margin-top:10px;">
                                    <div class="order-section-label">কাস্টমার তথ্য</div>
                                    <div><b><?= htmlspecialchars($row['name'] ?? '') ?></b></div>
                                    <div>📞 <a href="tel:<?= htmlspecialchars($row['phone'] ?? '') ?>" style="color:#0284c7; text-decoration:none; font-weight:600;"><?= htmlspecialchars($row['phone'] ?? '') ?></a></div>
                                    <div>📍 <?= htmlspecialchars($row['address'] ?? '') ?></div>
                                    <?php if ($rowIp !== ''): ?>
                                        <div style="margin-top:5px; font-size:12px; color:#475569;">
                                            🌐 IP: <b><?= htmlspecialchars($rowIp) ?></b>
                                            <?php if ($isRowIpBlocked): ?>
                                                <span class="badge-blocked">ব্লকড</span>
                                            <?php else: ?>
                                                <a href="admin.php?tab=orders&quick_block_ip=<?= urlencode($rowIp) ?>" class="btn-block-ip" onclick="return confirm('এই IP (' + '<?= htmlspecialchars($rowIp) ?>' + ') ব্লক করতে চান?')">🚫 Block IP</a>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="order-box-section" style="margin-top:8px;">
                                    <div class="order-section-label">পণ্য ও ভ্যারিয়েন্ট</div>
                                    <?php if (is_array($items) && !empty($items)): foreach ($items as $it): ?>
                                        <div>• <b><?= htmlspecialchars($it['title'] ?? '') ?></b> (<?= htmlspecialchars($it['color'] ?? '') ?>, <?= htmlspecialchars($it['size'] ?? '') ?>) × <?= intval($it['qty'] ?? 1) ?></div>
                                    <?php endforeach; else: ?>
                                        <div style="color:#64748b;">তথ্য নেই</div>
                                    <?php endif; ?>
                                </div>

                                <div class="order-total-row" style="margin-top:8px;">
                                    <span>বিল: ৳<?= intval($row['grand_total'] ?? 0) ?></span>
                                    <span style="font-size:12.5px;"><?= ($row['payment_method'] ?? 'cod') === 'bkash' ? 'bKash (' . htmlspecialchars($row['bkash_trx'] ?? '') . ')' : 'Cash on Delivery' ?></span>
                                </div>

                                <?php if (!empty($row['steadfast_consignment_id'])): ?>
                                    <div style="font-size:12px; margin-top:8px; color:#0369a1; background:#f0f9ff; padding:6px 10px; border-radius:6px;">
                                        <b>Steadfast CID:</b> <?= htmlspecialchars($row['steadfast_consignment_id']) ?> | <b>Track:</b> <?= htmlspecialchars($row['steadfast_tracking_code'] ?? '') ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="order-box-actions">
                                <button type="button" class="btn-fraud" onclick="openFraudModal('<?= htmlspecialchars(preg_replace('/[^0-9]/', '', $row['phone'] ?? '')) ?>')">Fraud Check</button>
                                <?php if ($rowId > 0 && empty($row['steadfast_consignment_id'])): ?>
                                    <a href="admin.php?tab=orders&send_steadfast=<?= $rowId ?>" class="btn-sf" onclick="return confirm('Steadfast Courier-এ পাঠাতে চান?')">Steadfast</a>
                                <?php endif; ?>
                                <button type="button" class="btn-edit" onclick='openEditModal(<?= json_encode($row, JSON_UNESCAPED_UNICODE) ?>)'>Edit</button>
                                <?php if ($rowId > 0): ?>
                                    <?php if ($canDelete): ?>
                                        <a href="admin.php?tab=orders&delete_order=<?= $rowId ?>" class="btn-del" onclick="return confirm('অর্ডারটি ডিলিট করতে চান?')">Delete</a>
                                    <?php else: ?>
                                        <button type="button" class="btn-del locked" onclick="showDeleteDeniedNotice()">Delete (লক)</button>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div id="panel-products" class="tab-panel <?= $active_tab === 'products' ? 'active' : '' ?>">
            <div class="card">
                <div class="card-header-flex">
                    <div class="card-title"><?= $tabMeta['products']['icon'] ?><span>প্রোডাক্ট ম্যানেজ (শুধুমাত্র যে প্রোডাক্টে ক্লিক করবেন সেটিই এডিটে ওপেন হবে)</span></div>
                    <button type="button" class="btn-add-prod" onclick="addNewProductCard()">+ নতুন প্রোডাক্ট যোগ করুন</button>
                </div>

                <div class="prod-search-bar">
                    <input type="text" id="prodSearchInput" placeholder="প্রোডাক্টের নাম দিয়ে খুঁজুন..." onkeyup="filterProductRows()">
                    <button type="button" onclick="filterProductRows()">Search</button>
                </div>

                <form method="POST">
                    <div class="prod-table-head">
                        <div style="text-align:center;">Action</div>
                        <div>Name</div>
                        <div style="text-align:center;">Image</div>
                    </div>

                    <div id="products-list-container" class="products-serial-list">
                        <?php foreach ($productsList as $pIdx => $prod):
                            $existingVariants = $prod['variants'] ?? ["৫০ (বডি 44)", "৫২ (বডি 46)", "৫৪ (বডি 48)"];
                            $slNo = $pIdx + 1;
                            $prodTitleSafe = htmlspecialchars($prod['title'] ?? 'নামবিহীন প্রোডাক্ট');
                            $firstImgUrl = '';
                            if (!empty($prod['images']) && is_array($prod['images'])) {
                                foreach ($prod['images'] as $im) {
                                    if (!empty($im['url'])) {
                                        $firstImgUrl = trim($im['url']);
                                        break;
                                    }
                                }
                            }
                            if ($firstImgUrl === '') {
                                $firstImgUrl = 'https://offer.dhakaborka.com/wp-content/uploads/2026/09/received_1387280466207370.jpeg';
                            }
                        ?>
                        <div class="prod-serial-row" id="prod-row-<?= $pIdx ?>" data-search="<?= htmlspecialchars(mb_strtolower(($prod['title'] ?? ''), 'UTF-8')) ?>">
                            <div class="prod-row-summary">
                                <div class="prod-action-stack">
                                    <button type="button" class="prod-icon-btn" title="শুধুমাত্র এই প্রোডাক্টটি এডিটে খুলুন" onclick="toggleProductBox('prod-row-<?= $pIdx ?>')">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                    </button>
                                    <?php if ($canDelete): ?>
                                        <button type="button" class="prod-icon-btn del" title="প্রোডাক্ট মুছুন" onclick="if(confirm('এই প্রোডাক্টটি মুছে ফেলতে চান?')) this.closest('.prod-serial-row').remove()">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                                        </button>
                                    <?php else: ?>
                                        <button type="button" class="prod-icon-btn" style="opacity:0.4; cursor:not-allowed;" title="শুধুমাত্র মেইন অ্যাডমিন ডিলিট করতে পারবেন" onclick="showDeleteDeniedNotice()">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                        </button>
                                    <?php endif; ?>
                                </div>

                                <button type="button" class="prod-name-trigger" onclick="toggleProductBox('prod-row-<?= $pIdx ?>')">
                                    <span class="prod-sl-tag">সিরিয়াল #<?= $slNo ?></span>
                                    <span class="prod-title-text"><?= $prodTitleSafe ?></span>
                                    <span class="prod-price-mini">৳<?= intval($prod['numericPrice'] ?? 0) ?> <span id="hint-prod-row-<?= $pIdx ?>" style="color:#0284c7; font-size:11.5px;">(ক্লিক করে এডিট বক্স খুলুন ▾)</span></span>
                                </button>

                                <div>
                                    <img src="<?= htmlspecialchars($firstImgUrl) ?>" alt="<?= $prodTitleSafe ?>" class="prod-thumb-circle" onerror="this.src='https://offer.dhakaborka.com/wp-content/uploads/2026/09/received_1387280466207370.jpeg'">
                                </div>
                            </div>

                            <div class="prod-edit-card">
                                <div class="prod-card-top-bar">
                                    <b>সিরিয়াল #<?= $slNo ?> — এডিট বক্স</b>
                                    <div style="display:flex; gap:6px;">
                                        <button type="button" class="btn-collapse-box" onclick="toggleProductBox('prod-row-<?= $pIdx ?>', false)">বক্স বন্ধ করুন ▴</button>
                                        <?php if ($canDelete): ?>
                                            <button type="button" class="btn-rm-img" onclick="this.closest('.prod-serial-row').remove()">প্রোডাক্ট মুছুন</button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <input type="hidden" name="products[<?= $pIdx ?>][id]" value="<?= intval($prod['id'] ?? ($pIdx + 1)) ?>">

                                <div class="prod-box-section">
                                    <div class="prod-edit-top">
                                        <div class="form-group">
                                            <label>প্রোডাক্টের নাম *</label>
                                            <input type="text" name="products[<?= $pIdx ?>][title]" value="<?= htmlspecialchars($prod['title'] ?? '') ?>" required>
                                        </div>
                                        <div class="form-group">
                                            <label>অফার প্রাইস (৳) *</label>
                                            <input type="number" name="products[<?= $pIdx ?>][numericPrice]" value="<?= intval($prod['numericPrice'] ?? 0) ?>" min="1" required>
                                        </div>
                                        <div class="form-group">
                                            <label>রেগুলার প্রাইস (৳) *</label>
                                            <input type="number" name="products[<?= $pIdx ?>][regularPrice]" value="<?= intval($prod['regularPrice'] ?? 0) ?>" min="1" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="prod-box-section">
                                    <div class="form-group" style="margin-bottom:10px;">
                                        <label>সব সাইজ / ভ্যারিয়েন্ট (কমা `,` দিয়ে লিখুন)</label>
                                        <input type="text" name="products[<?= $pIdx ?>][variants_text]" value="<?= htmlspecialchars(implode(', ', $existingVariants)) ?>">
                                    </div>
                                    <div style="display:flex; flex-wrap:wrap; gap:14px;">
                                        <label style="font-size:13px; font-weight:700; cursor:pointer;"><input type="checkbox" name="products[<?= $pIdx ?>][hasSize]" value="1" <?= !empty($prod['hasSize']) ? 'checked' : '' ?>> সাইজ/ভ্যারিয়েন্ট চালু</label>
                                        <label style="font-size:13px; font-weight:700; cursor:pointer;"><input type="checkbox" name="products[<?= $pIdx ?>][hasHijabAddon]" value="1" <?= !empty($prod['hasHijabAddon']) ? 'checked' : '' ?>> হিজাব অ্যাড-অন চালু</label>
                                    </div>
                                </div>

                                <div class="prod-box-section" style="margin-bottom:0;">
                                    <label style="font-size:13px; font-weight:700; color:#0f172a; display:block; margin-bottom:8px;">এই প্রোডাক্টের সব কালার ও ছবির লিংক (URL):</label>
                                    <div id="img-list-<?= $pIdx ?>">
                                        <?php foreach (($prod['images'] ?? []) as $iIdx => $img): ?>
                                        <div class="img-row-item">
                                            <input type="text" name="products[<?= $pIdx ?>][images][<?= $iIdx ?>][color]" value="<?= htmlspecialchars($img['color'] ?? '') ?>" placeholder="কালার (যেমন: কালো)">
                                            <input type="text" name="products[<?= $pIdx ?>][images][<?= $iIdx ?>][url]" value="<?= htmlspecialchars($img['url'] ?? '') ?>" placeholder="ছবির লিংক (https://...)">
                                            <?php if ($canDelete): ?>
                                                <button type="button" class="btn-rm-img" onclick="this.parentElement.remove()">✕</button>
                                            <?php endif; ?>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <button type="button" class="btn-add-img" onclick="addProductImageRow('<?= $pIdx ?>')">+ এই বক্সে আরেকটি কালার ও ছবি যোগ করুন</button>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <button type="submit" name="save_products" class="btn-save">সকল প্রোডাক্ট সেভ করুন</button>
                </form>
            </div>
        </div>

        <div id="panel-theme_brand" class="tab-panel <?= $active_tab === 'theme_brand' ? 'active' : '' ?>">
            <div class="card">
                <div class="card-header-flex">
                    <div class="card-title"><?= $tabMeta['theme_brand']['icon'] ?><span>১০টি থিম নির্বাচন ও ব্র্যান্ড, লোগো ও ফুটার সেটিংস</span></div>
                </div>
                <form method="POST">
                    <label style="font-size:14px; font-weight:700; display:block; margin-bottom:10px;">১০টি ইউনিক ডিজাইনের থিম থেকে যে কোনো একটি নির্বাচন করুন:</label>
                    <div class="theme-grid">
                        <?php $currTheme = $settings['active_theme'] ?? 'theme_crimson'; ?>
                        <?php foreach ($availableThemes as $tKey => $tInfo): ?>
                        <label class="theme-option-card <?= $currTheme === $tKey ? 'selected' : '' ?>">
                            <input type="radio" name="active_theme" value="<?= $tKey ?>" <?= $currTheme === $tKey ? 'checked' : '' ?> onchange="highlightThemeCards()">
                            <span class="theme-swatch" style="background: <?= $tInfo['swatch'] ?>;"></span>
                            <div>
                                <div style="font-weight:700; font-size:14px;"><?= $tInfo['name'] ?></div>
                                <small style="color:#64748b;"><?= $tInfo['desc'] ?></small>
                            </div>
                        </label>
                        <?php endforeach; ?>
                    </div>

                    <div class="settings-grid">
                        <div class="form-group">
                            <label>ওয়েবসাইটের মূল শিরোনাম</label>
                            <input type="text" name="site_title" value="<?= htmlspecialchars($settings['site_title'] ?? 'স্টুডেন্ট বাজেট কালেকশন') ?>" required>
                        </div>
                        <div class="form-group">
                            <label>ওয়েবসাইটের লোগো লিংক (Logo URL)</label>
                            <input type="text" name="logo_url" value="<?= htmlspecialchars($settings['logo_url'] ?? '') ?>" placeholder="https://.../logo.png">
                        </div>
                        <div class="form-group">
                            <label>ফুটার নাম</label>
                            <input type="text" name="footer_text" value="<?= htmlspecialchars($settings['footer_text'] ?? 'Ismail Hossain') ?>" required>
                        </div>
                        <div class="form-group">
                            <label>ফুটার লিংক (WhatsApp / Website URL)</label>
                            <input type="text" name="footer_link" value="<?= htmlspecialchars($settings['footer_link'] ?? 'https://wa.me/message/MTUF3TYZKTG4B1') ?>" required>
                        </div>
                    </div>

                    <div class="form-group" style="margin-top:14px;">
                        <label>হেডার সাবটাইটেল / বর্ণনা</label>
                        <input type="text" name="site_subtitle" value="<?= htmlspecialchars($settings['site_subtitle'] ?? '') ?>">
                    </div>

                    <button type="submit" name="save_theme_brand" class="btn-save">থিম, লোগো ও ফুটার সেভ করুন</button>
                </form>
            </div>
        </div>

        <div id="panel-delivery" class="tab-panel <?= $active_tab === 'delivery' ? 'active' : '' ?>">
            <div class="card">
                <div class="card-header-flex">
                    <div class="card-title"><?= $tabMeta['delivery']['icon'] ?><span>ডেলিভারি চার্জ ও অর্ডার কুলডাউন / রেস্ট্রিকশন সময়</span></div>
                </div>
                <form method="POST">
                    <div class="settings-grid">
                        <div class="form-group">
                            <label>ঢাকার ভেতরে ডেলিভারি চার্জ (৳)</label>
                            <input type="number" name="delivery_inside" value="<?= intval($settings['delivery_inside'] ?? 80) ?>" min="0" required>
                        </div>
                        <div class="form-group">
                            <label>ঢাকার বাইরে ডেলিভারি চার্জ (৳)</label>
                            <input type="number" name="delivery_outside" value="<?= intval($settings['delivery_outside'] ?? 150) ?>" min="0" required>
                        </div>
                        <div class="form-group">
                            <label>অর্ডার কুলডাউন সময় (মিনিট — ডিফল্ট ১, সর্বোচ্চ ৪৩২০ = ৭২ ঘণ্টা)</label>
                            <input type="number" name="order_cooldown_minutes" value="<?= $currentCooldownMins ?>" min="0" max="4320" required>
                            <small style="color:#64748b;">ডিফল্ট: <strong>1</strong> মিনিট। ০ দিলে কোনো কুলডাউন থাকবে না; সর্বোচ্চ <strong>4320</strong> মিনিট (৭২ ঘণ্টা) পর্যন্ত দেওয়া যাবে।</small>
                        </div>
                    </div>

                    <div class="free-delivery-toggle-box">
                        <input type="checkbox" id="free-delivery-all" name="free_delivery_all" value="1" <?= !empty($settings['free_delivery_all']) ? 'checked' : '' ?>>
                        <label for="free-delivery-all" style="margin:0; font-size:14px; font-weight:700; color:#065f46; cursor:pointer;">সব অর্ডারে ডেলিভারি চার্জ ফ্রি রাখুন (ঢাকার ভেতরে ও বাইরে ৳০)</label>
                    </div>

                    <button type="submit" name="save_delivery" class="btn-save">ডেলিভারি ও কুলডাউন সেভ করুন</button>
                </form>
            </div>
        </div>

        <div id="panel-payment" class="tab-panel <?= $active_tab === 'payment' ? 'active' : '' ?>">
            <div class="card">
                <div class="card-header-flex">
                    <div class="card-title"><?= $tabMeta['payment']['icon'] ?><span>হটলাইন নম্বর, হোয়াটসঅ্যাপ নম্বর, বিকাশ পেমেন্ট নম্বর ও ব্যানার</span></div>
                </div>
                <form method="POST">
                    <div class="settings-grid">
                        <div class="form-group">
                            <label>হটলাইন মোবাইল নম্বর</label>
                            <input type="text" name="hotline_phone" value="<?= htmlspecialchars($settings['hotline_phone'] ?? '09658085033') ?>">
                        </div>
                        <div class="form-group">
                            <label>হোয়াটসঅ্যাপ নম্বর বা লিংক (WhatsApp)</label>
                            <input type="text" name="whatsapp_url" value="<?= htmlspecialchars($settings['whatsapp_url'] ?? '') ?>" placeholder="01XXXXXXXXX অথবা https://wa.me/8801...">
                        </div>
                        <div class="form-group">
                            <label>বিকাশ মার্চেন্ট নম্বর</label>
                            <input type="text" name="bkash_merchant_number" value="<?= htmlspecialchars($settings['bkash_merchant_number'] ?? '01910919875') ?>">
                        </div>
                        <div class="form-group">
                            <label>বিকাশ QR ছবির লিংক (URL)</label>
                            <input type="text" name="bkash_qr_url" value="<?= htmlspecialchars($settings['bkash_qr_url'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label>কোয়ালিটি ব্যানার শিরোনাম</label>
                            <input type="text" name="fabric_badge_title" value="<?= htmlspecialchars($settings['fabric_badge_title'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="form-group" style="margin-top:14px;">
                        <label>কোয়ালিটি ব্যানার বিবরণ</label>
                        <input type="text" name="fabric_badge_desc" value="<?= htmlspecialchars($settings['fabric_badge_desc'] ?? '') ?>">
                    </div>
                    <button type="submit" name="save_payment" class="btn-save">হটলাইন, হোয়াটসঅ্যাপ ও পেমেন্ট তথ্য সেভ করুন</button>
                </form>
            </div>
        </div>

        <div id="panel-faq" class="tab-panel <?= $active_tab === 'faq' ? 'active' : '' ?>">
            <div class="card">
                <div class="card-header-flex">
                    <div class="card-title"><?= $tabMeta['faq']['icon'] ?><span>সাধারণ প্রশ্ন ও উত্তর (FAQ) এডিট</span></div>
                </div>
                <form method="POST">
                    <div id="faq-container">
                        <?php foreach ($faqList as $fIdx => $fItem): ?>
                        <div class="prod-box-section" style="background:#f8fafc; margin-bottom:14px;">
                            <div class="form-group" style="margin-bottom:8px;">
                                <label>প্রশ্ন #<?= $fIdx + 1 ?></label>
                                <input type="text" name="faq[<?= $fIdx ?>][q]" value="<?= htmlspecialchars($fItem['q'] ?? '') ?>" required>
                            </div>
                            <div class="form-group">
                                <label>উত্তর</label>
                                <textarea name="faq[<?= $fIdx ?>][a]" rows="2" required><?= htmlspecialchars($fItem['a'] ?? '') ?></textarea>
                            </div>
                            <?php if ($canDelete): ?>
                                <button type="button" class="btn-rm-img" style="margin-top:8px;" onclick="this.parentElement.remove()">প্রশ্ন মুছুন</button>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" class="btn-add-img" onclick="addFaqItem()">+ নতুন FAQ যুক্ত করুন</button><br>
                    <button type="submit" name="save_faq" class="btn-save">FAQ সেভ করুন</button>
                </form>
            </div>
        </div>

        <div id="panel-pixels" class="tab-panel <?= $active_tab === 'pixels' ? 'active' : '' ?>">
            <div class="card">
                <div class="card-header-flex">
                    <div class="card-title"><?= $tabMeta['pixels']['icon'] ?><span>পিক্সেল ও অ্যানালিটিক্স আইডি সেটিংস</span></div>
                </div>
                <form method="POST">
                    <div class="settings-grid">
                        <div class="form-group"><label>Facebook Pixel ID</label><input type="text" name="fb_pixel" value="<?= htmlspecialchars($settings['fb_pixel'] ?? '') ?>"></div>
                        <div class="form-group"><label>Google Analytics / GTM ID</label><input type="text" name="gtm_id" value="<?= htmlspecialchars($settings['gtm_id'] ?? '') ?>"></div>
                        <div class="form-group"><label>TikTok Pixel ID</label><input type="text" name="tiktok_pixel" value="<?= htmlspecialchars($settings['tiktok_pixel'] ?? '') ?>"></div>
                        <div class="form-group"><label>Snapchat Pixel ID</label><input type="text" name="snapchat_pixel" value="<?= htmlspecialchars($settings['snapchat_pixel'] ?? '') ?>"></div>
                    </div>
                    <button type="submit" name="save_pixels" class="btn-save">পিক্সেল সেটিংস সেভ করুন</button>
                </form>
            </div>
        </div>

        <div id="panel-telegram" class="tab-panel <?= $active_tab === 'telegram' ? 'active' : '' ?>">
            <div class="card">
                <div class="card-header-flex">
                    <div class="card-title"><?= $tabMeta['telegram']['icon'] ?><span>টেলিগ্রাম বট টোকেন ও চ্যাট আইডি</span></div>
                </div>
                <form method="POST">
                    <div class="settings-grid">
                        <div class="form-group"><label>Telegram Bot Token</label><input type="text" name="telegram_bot_token" value="<?= htmlspecialchars($settings['telegram_bot_token'] ?? '') ?>" placeholder="123456789:ABCdef..."></div>
                        <div class="form-group"><label>Telegram Chat ID</label><input type="text" name="telegram_chat_id" value="<?= htmlspecialchars($settings['telegram_chat_id'] ?? '') ?>" placeholder="8763624743"></div>
                    </div>
                    <button type="submit" name="save_telegram" class="btn-save">টেলিগ্রাম সেটিংস সেভ করুন</button>
                </form>
            </div>
        </div>

        <div id="panel-steadfast" class="tab-panel <?= $active_tab === 'steadfast' ? 'active' : '' ?>">
            <div class="card">
                <div class="card-header-flex">
                    <div class="card-title"><?= $tabMeta['steadfast']['icon'] ?><span>Steadfast Courier API, কাস্টম নোট ও পাসওয়ার্ড</span></div>
                </div>
                <form method="POST">
                    <div class="settings-grid">
                        <div class="form-group"><label>Steadfast API Key</label><input type="text" name="steadfast_api_key" value="<?= htmlspecialchars($settings['steadfast_api_key'] ?? '') ?>"></div>
                        <div class="form-group"><label>Steadfast Secret Key</label><input type="text" name="steadfast_secret_key" value="<?= htmlspecialchars($settings['steadfast_secret_key'] ?? '') ?>"></div>
                        <div class="form-group"><label>অ্যাডমিন পাসওয়ার্ড</label><input type="text" name="admin_password" value="<?= htmlspecialchars($settings['admin_password'] ?? 'admin123') ?>"></div>
                    </div>
                    <div class="form-group" style="margin-top:16px;">
                        <label>Steadfast Courier নোট (শুধুমাত্র এই লেখাটুকুই কুরিয়ারে যাবে)</label>
                        <textarea name="steadfast_default_note" rows="3"><?= htmlspecialchars($settings['steadfast_default_note'] ?? '') ?></textarea>
                    </div>
                    <button type="submit" name="save_steadfast" class="btn-save">Steadfast ও পাসওয়ার্ড সেভ করুন</button>
                </form>
            </div>
        </div>

        <div id="panel-ip_block" class="tab-panel <?= $active_tab === 'ip_block' ? 'active' : '' ?>">
            <div class="card">
                <div class="card-header-flex">
                    <div class="card-title"><?= $tabMeta['ip_block']['icon'] ?><span>কাস্টমার IP ব্লক ও আনব্লক ম্যানেজমেন্ট</span></div>
                </div>
                <form method="POST" style="margin-bottom:20px;">
                    <div class="settings-grid">
                        <div class="form-group">
                            <label>ব্লক করার জন্য IP অ্যাড্রেস *</label>
                            <input type="text" name="ip_address" placeholder="যেমন: 103.120.44.18" required>
                        </div>
                        <div class="form-group">
                            <label>ব্লক করার কারণ (ঐচ্ছিক)</label>
                            <input type="text" name="reason" placeholder="যেমন: বারবার ভুয়া অর্ডার">
                        </div>
                    </div>
                    <button type="submit" name="add_blocked_ip" class="btn-save" style="background:#dc2626;">IP ব্লক করুন</button>
                </form>

                <div style="overflow-x:auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>IP অ্যাড্রেস</th>
                                <th>কারণ</th>
                                <th>ব্লকের সময়</th>
                                <th>অ্যাকশন</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($blockedIps)): ?>
                                <tr><td colspan="5" style="text-align:center; color:#64748b;">কোনো IP ব্লক করা নেই।</td></tr>
                            <?php else: foreach ($blockedIps as $idx => $bIp): ?>
                                <tr>
                                    <td><?= $idx + 1 ?></td>
                                    <td><b><?= htmlspecialchars($bIp['ip_address']) ?></b></td>
                                    <td><?= htmlspecialchars($bIp['reason'] ?? '-') ?></td>
                                    <td><small><?= htmlspecialchars($bIp['created_at'] ?? '') ?></small></td>
                                    <td>
                                        <?php if ($canDelete): ?>
                                            <a href="admin.php?tab=ip_block&unblock_ip=<?= intval($bIp['id']) ?>" class="btn-sf" style="background:#059669;" onclick="return confirm('এই IP আনব্লক করতে চান?')">Unblock</a>
                                        <?php else: ?>
                                            <button type="button" class="btn-del locked" onclick="showDeleteDeniedNotice()">Unblock (লক)</button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div id="panel-password" class="tab-panel <?= $active_tab === 'password' ? 'active' : '' ?>">
            <div class="card">
                <div class="card-header-flex">
                    <div class="card-title"><?= $tabMeta['password']['icon'] ?><span>+ নতুন অ্যাডমিন যুক্ত করুন (ডিলিট অনুমতি ছাড়া)</span></div>
                </div>
                <?php if ($canDelete): ?>
                    <form method="POST" style="margin-bottom:20px;">
                        <div class="settings-grid">
                            <div class="form-group">
                                <label>নতুন অ্যাডমিন ইউজারনেম *</label>
                                <input type="text" name="new_admin_username" placeholder="যেমন: staff01" required>
                            </div>
                            <div class="form-group">
                                <label>নতুন অ্যাডমিন পাসওয়ার্ড *</label>
                                <input type="text" name="new_admin_password" placeholder="কমপক্ষে ৪ অক্ষর" required>
                            </div>
                        </div>
                        <small style="display:block; margin-top:8px; color:#64748b;">নতুন অ্যাডমিন লগইন করলে এডিট ও বাকি সব কাজ করতে পারবেন, কিন্তু কোনো কিছু ডিলিট করতে পারবেন না।</small>
                        <button type="submit" name="add_sub_admin" class="btn-save" style="background:#0284c7;">+ নতুন অ্যাডমিন যুক্ত করুন</button>
                    </form>

                    <div style="overflow-x:auto;">
                        <table>
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>ইউজারনেম</th>
                                    <th>পারমিশন</th>
                                    <th>অ্যাকশন</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($subAdmins)): ?>
                                    <tr><td colspan="4" style="text-align:center; color:#64748b;">কোনো অতিরিক্ত অ্যাডমিন যুক্ত করা হয়নি।</td></tr>
                                <?php else: foreach ($subAdmins as $sIdx => $sa): ?>
                                    <tr>
                                        <td><?= $sIdx + 1 ?></td>
                                        <td><b><?= htmlspecialchars($sa['username']) ?></b></td>
                                        <td><span class="badge">এডিট ও সব কাজ (ডিলিট লক)</span></td>
                                        <td>
                                            <a href="admin.php?tab=password&remove_sub_admin=<?= intval($sa['id']) ?>" class="btn-del" onclick="return confirm('এই অ্যাডমিন রিমুভ করতে চান?')">Remove</a>
                                        </td>
                                    </tr>
                                <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p style="color:#64748b; font-weight:600;">শুধুমাত্র মেইন অ্যাডমিন (<?= htmlspecialchars(MAIN_ADMIN_USER) ?>) নতুন অ্যাডমিন যোগ বা রিমুভ করতে পারবেন।</p>
                <?php endif; ?>
            </div>

            <div class="card">
                <div class="card-header-flex">
                    <div class="card-title"><?= $tabMeta['password']['icon'] ?><span>অ্যাডমিন পাসওয়ার্ড পরিবর্তন করুন</span></div>
                </div>
                <form method="POST" style="max-width:520px;">
                    <div class="form-group" style="margin-bottom:14px;">
                        <label>বর্তমান পাসওয়ার্ড *</label>
                        <input type="password" name="current_password" placeholder="বর্তমান অ্যাডমিন পাসওয়ার্ড লিখুন" required>
                    </div>
                    <div class="form-group" style="margin-bottom:14px;">
                        <label>নতুন পাসওয়ার্ড *</label>
                        <input type="password" name="new_password" placeholder="নতুন পাসওয়ার্ড লিখুন (কমপক্ষে ৪ অক্ষর)" required>
                    </div>
                    <div class="form-group" style="margin-bottom:14px;">
                        <label>নতুন পাসওয়ার্ড নিশ্চিত করুন *</label>
                        <input type="password" name="confirm_password" placeholder="আবার নতুন পাসওয়ার্ড লিখুন" required>
                    </div>
                    <button type="submit" name="change_admin_password" class="btn-save">পাসওয়ার্ড পরিবর্তন করুন</button>
                </form>
            </div>
        </div>

        <div id="panel-social_links" class="tab-panel <?= $active_tab === 'social_links' ? 'active' : '' ?>">
            <div class="card">
                <div class="card-header-flex">
                    <div class="card-title"><?= $tabMeta['social_links']['icon'] ?><span>হোয়াটসঅ্যাপ নাম্বার/লিংক ও সোশ্যাল মিডিয়া লিংক</span></div>
                </div>
                <form method="POST">
                    <div class="settings-grid">
                        <div class="form-group">
                            <label>WhatsApp নাম্বার বা লিংক *</label>
                            <input type="text" name="whatsapp_url" value="<?= htmlspecialchars($settings['whatsapp_url'] ?? '') ?>" placeholder="01XXXXXXXXX অথবা https://wa.me/8801...">
                            <small style="color:#64748b;">১১ ডিজিটের মোবাইল নাম্বার দিলে অটোমেটিক `https://wa.me/8801...` লিংকে সেভ হবে।</small>
                        </div>
                        <div class="form-group">
                            <label>Facebook লিংক (URL)</label>
                            <input type="url" name="facebook_url" value="<?= htmlspecialchars($settings['facebook_url'] ?? '') ?>" placeholder="https://facebook.com/yourpage">
                        </div>
                        <div class="form-group">
                            <label>YouTube লিংক (URL)</label>
                            <input type="url" name="youtube_url" value="<?= htmlspecialchars($settings['youtube_url'] ?? '') ?>" placeholder="https://youtube.com/@yourchannel">
                        </div>
                        <div class="form-group">
                            <label>Instagram লিংক (URL)</label>
                            <input type="url" name="instagram_url" value="<?= htmlspecialchars($settings['instagram_url'] ?? '') ?>" placeholder="https://instagram.com/yourprofile">
                        </div>
                        <div class="form-group">
                            <label>TikTok লিংক (URL)</label>
                            <input type="url" name="tiktok_url" value="<?= htmlspecialchars($settings['tiktok_url'] ?? '') ?>" placeholder="https://tiktok.com/@yourhandle">
                        </div>
                    </div>
                    <small style="display:block; margin-top:10px; color:#64748b;">যে সোশ্যাল মিডিয়ার লিংক খালি রাখবেন, ওয়েবসাইটের ফুটারে সেটি দেখাবে না।</small>
                    <button type="submit" name="save_social_links" class="btn-save">হোয়াটসঅ্যাপ ও সোশ্যাল লিংক সেভ করুন</button>
                </form>
            </div>
        </div>

        <div id="panel-footer_policies" class="tab-panel <?= $active_tab === 'footer_policies' ? 'active' : '' ?>">
            <div class="card">
                <div class="card-header-flex">
                    <div class="card-title"><?= $tabMeta['footer_policies']['icon'] ?><span>ফুটারের টার্মস অ্যান্ড কন্ডিশন, রিটার্ন পলিসি ও এবাউট</span></div>
                </div>
                <form method="POST">
                    <div class="form-group" style="margin-bottom:14px;">
                        <label>টার্মস অ্যান্ড কন্ডিশন (Terms & Conditions)</label>
                        <textarea name="terms_conditions" rows="4" placeholder="কাস্টমার অর্ডার ও শর্তাবলী লিখুন..."><?= htmlspecialchars($settings['terms_conditions'] ?? '') ?></textarea>
                    </div>
                    <div class="form-group" style="margin-bottom:14px;">
                        <label>রিটার্ন পলিসি (Return Policy)</label>
                        <textarea name="return_policy" rows="4" placeholder="রিটার্ন ও এক্সচেঞ্জের নিয়মাবলী লিখুন..."><?= htmlspecialchars($settings['return_policy'] ?? '') ?></textarea>
                    </div>
                    <div class="form-group" style="margin-bottom:14px;">
                        <label>এবাউট (About Us)</label>
                        <textarea name="about_us" rows="4" placeholder="আপনার শপ বা ব্র্যান্ড সম্পর্কে সংক্ষেপে লিখুন..."><?= htmlspecialchars($settings['about_us'] ?? '') ?></textarea>
                    </div>
                    <button type="submit" name="save_footer_policies" class="btn-save">ফুটার পলিসি ও এবাউট সেভ করুন</button>
                </form>
            </div>
        </div>
    </main>
</div>

<div class="modal" id="fraudModal">
    <div class="modal-content">
        <h3 style="margin-bottom:12px; color:#0f172a;">ফল্ট কাস্টমার চেকার (Fraud Check)</h3>
        <div style="display:flex; gap:8px; margin-bottom:14px;">
            <input type="tel" id="fraud-phone-input" placeholder="১১ ডিজিটের মোবাইল নম্বর লিখুন" style="flex:1; padding:9px 12px; border:1px solid #cbd5e1; border-radius:6px; font-size:14px;">
            <button type="button" class="btn-add-prod" style="background:#7c3aed;" onclick="runFraudCheck()">চেক করুন</button>
        </div>
        <div id="fraud-result-box" class="fraud-summary-box">
            <small style="color:#64748b;">কাস্টমারের নম্বর লিখে "চেক করুন" বাটনে চাপুন।</small>
        </div>
        <button type="button" onclick="closeFraudModal()" style="background:#1e293b; color:#fff; border:none; padding:9px 16px; border-radius:8px; font-weight:700; cursor:pointer; width:100%;">বন্ধ করুন</button>
    </div>
</div>

<div class="modal" id="addOrderModal">
    <div class="modal-content">
        <h3 style="margin-bottom:15px; color:#0f172a;">+ নতুন অর্ডার জমা দিন</h3>
        <form method="POST">
            <div class="form-group" style="margin-bottom:10px;"><label>কাস্টমারের নাম *</label><input type="text" name="name" required></div>
            <div class="form-group" style="margin-bottom:10px;"><label>মোবাইল নাম্বার *</label><input type="text" name="phone" required></div>
            <div class="form-group" style="margin-bottom:10px;"><label>ঠিকানা *</label><textarea name="address" rows="2" required></textarea></div>
            <div class="form-group" style="margin-bottom:10px;"><label>পণ্য ও বিবরণ</label><input type="text" name="item_summary" placeholder="যেমন: এডজাস্ট কোটি বোরকা (ব্ল্যাক, ৫২) x1"></div>
            <div class="form-group" style="margin-bottom:10px;"><label>ডেলিভারি এরিয়া</label><input type="text" name="delivery_area" value="ঢাকার বাইরে"></div>
            <div class="form-group" style="margin-bottom:10px;">
                <label>পেমেন্ট মেথড</label>
                <select name="payment_method">
                    <option value="cod">COD</option>
                    <option value="bkash">bKash</option>
                </select>
            </div>
            <div class="form-group" style="margin-bottom:10px;"><label>সর্বমোট বিল (৳) *</label><input type="number" name="grand_total" min="0" required></div>
            <div class="form-group" style="margin-bottom:12px;">
                <label>স্ট্যাটাস</label>
                <select name="order_status">
                    <option value="Confirmed">Confirmed</option>
                    <option value="Pending">Pending</option>
                    <option value="Sent to Courier">Sent to Courier</option>
                    <option value="Delivered">Delivered</option>
                </select>
            </div>
            <label style="display:flex; align-items:center; gap:8px; font-size:13px; font-weight:700; margin-bottom:12px; cursor:pointer;">
                <input type="checkbox" name="notify_telegram" value="1" checked> টেলিগ্রামে নোটিফিকেশন পাঠান
            </label>
            <div style="display:flex; gap:10px;">
                <button type="submit" name="create_admin_order" class="btn-save" style="margin-top:0; flex:1;">অর্ডার সেভ করুন</button>
                <button type="button" onclick="closeAddOrderModal()" style="background:#64748b; color:#fff; border:none; padding:10px 16px; border-radius:8px; font-weight:700; cursor:pointer;">বাতিল</button>
            </div>
        </form>
    </div>
</div>

<div class="modal" id="editModal">
    <div class="modal-content">
        <h3 style="margin-bottom:15px; color:#7f1d1d;">অর্ডার তথ্য এডিট করুন</h3>
        <form method="POST">
            <input type="hidden" name="id" id="edit-id">
            <div class="form-group" style="margin-bottom:10px;"><label>কাস্টমারের নাম</label><input type="text" name="name" id="edit-name" required></div>
            <div class="form-group" style="margin-bottom:10px;"><label>মোবাইল নাম্বার</label><input type="text" name="phone" id="edit-phone" required></div>
            <div class="form-group" style="margin-bottom:10px;"><label>ঠিকানা</label><textarea name="address" id="edit-address" rows="2" required></textarea></div>
            <div class="form-group" style="margin-bottom:10px;"><label>সর্বমোট বিল (COD)</label><input type="number" name="grand_total" id="edit-total" required></div>
            <div class="form-group" style="margin-bottom:15px;">
                <label>স্ট্যাটাস</label>
                <select name="order_status" id="edit-status">
                    <option value="Pending">Pending</option>
                    <option value="Confirmed">Confirmed</option>
                    <option value="Sent to Courier">Sent to Courier</option>
                    <option value="Delivered">Delivered</option>
                    <option value="Cancelled">Cancelled</option>
                </select>
            </div>
            <div style="display:flex; gap:10px;">
                <button type="submit" name="update_order" class="btn-save" style="margin-top:0; flex:1;">আপডেট করুন</button>
                <button type="button" onclick="closeEditModal()" style="background:#64748b; color:#fff; border:none; padding:10px 16px; border-radius:8px; font-weight:700; cursor:pointer;">বাতিল</button>
            </div>
        </form>
    </div>
</div>

<script>
const allTabs = <?= json_encode($allTabs) ?>;
const canDelete = <?= $canDelete ? 'true' : 'false' ?>;
const defaultThumbUrl = 'https://offer.dhakaborka.com/wp-content/uploads/2026/09/received_1387280466207370.jpeg';
let newProdCounter = 1000;

function showDeleteDeniedNotice() {
    alert('শুধুমাত্র মেইন অ্যাডমিন (admin@gmail.com) ডিলিট করতে পারবেন। আপনার পারমিশনে এডিট ও বাকি সব কাজ করা যাবে।');
}
function toggleSidebar(forceState) {
    const sb = document.getElementById('sidebar');
    const bd = document.getElementById('sidebarBackdrop');
    const nextOpen = typeof forceState === 'boolean' ? forceState : !sb.classList.contains('open');
    sb.classList.toggle('open', nextOpen);
    bd.classList.toggle('open', nextOpen);
}
function switchAdminTab(tabName) {
    allTabs.forEach(t => {
        const btn = document.getElementById('side-btn-' + t);
        const pnl = document.getElementById('panel-' + t);
        if (btn) btn.classList.toggle('active', t === tabName);
        if (pnl) pnl.classList.toggle('active', t === tabName);
    });
}
function toggleProductBox(rowId, forceOpen) {
    const targetRow = document.getElementById(rowId);
    if (!targetRow) return;
    const wasOpen = targetRow.classList.contains('is-open');
    const nextOpen = typeof forceOpen === 'boolean' ? forceOpen : !wasOpen;

    document.querySelectorAll('#products-list-container .prod-serial-row').forEach(r => {
        r.classList.remove('is-open');
        const h = r.querySelector('.prod-price-mini span[id^="hint-"]');
        if (h) h.textContent = '(ক্লিক করে এডিট বক্স খুলুন ▾)';
    });

    if (nextOpen) {
        targetRow.classList.add('is-open');
        const targetHint = document.getElementById('hint-' + rowId);
        if (targetHint) targetHint.textContent = '(এডিট বক্স খোলা আছে ▴)';
    }
}
function filterProductRows() {
    const q = (document.getElementById('prodSearchInput').value || '').trim().toLowerCase();
    document.querySelectorAll('#products-list-container .prod-serial-row').forEach(row => {
        const hay = (row.getAttribute('data-search') || '').toLowerCase();
        row.style.display = (!q || hay.includes(q)) ? '' : 'none';
    });
}
function highlightThemeCards() {
    document.querySelectorAll('.theme-option-card').forEach(card => {
        const radio = card.querySelector('input[type="radio"]');
        card.classList.toggle('selected', radio && radio.checked);
    });
}
function openFraudModal(phone) {
    document.getElementById('fraud-phone-input').value = phone || '';
    document.getElementById('fraudModal').classList.add('active');
    if (phone) {
        runFraudCheck();
    } else {
        document.getElementById('fraud-result-box').innerHTML = '<small style="color:#64748b;">কাস্টমারের নম্বর লিখে "চেক করুন" বাটনে চাপুন।</small>';
    }
}
function closeFraudModal() {
    document.getElementById('fraudModal').classList.remove('active');
}
async function runFraudCheck() {
    const phoneVal = document.getElementById('fraud-phone-input').value.trim();
    const box = document.getElementById('fraud-result-box');
    if (!phoneVal) {
        box.innerHTML = '<div class="fraud-verdict-mid">দয়া করে মোবাইল নম্বর দিন।</div>';
        return;
    }
    box.innerHTML = '<small>চেক করা হচ্ছে...</small>';
    try {
        const res = await fetch('admin.php?fraud_check_phone=' + encodeURIComponent(phoneVal));
        const data = await res.json();
        if (!data.ok) {
            box.innerHTML = '<div class="fraud-verdict-high">' + (data.message || 'চেক করা যায়নি') + '</div>';
            return;
        }
        const vClass = data.risk_score >= 50 ? 'fraud-verdict-high' : (data.risk_score >= 25 ? 'fraud-verdict-mid' : 'fraud-verdict-low');
        const reasonsHtml = (data.reasons || []).map(r => '<li>' + r + '</li>').join('');
        const recentHtml = (data.orders || []).map(o =>
            '<div style="font-size:12px; padding:4px 0; border-top:1px dashed #e2e8f0;"><b>' + o.order_id + '</b> | ৳' + o.grand_total + ' | স্ট্যাটাস: ' + o.order_status + (o.customer_ip ? ' | IP: ' + o.customer_ip : '') + '</div>'
        ).join('');
        const sfLine = data.steadfast_latest_status ? '<div style="font-size:12px; color:#0369a1; margin-top:6px;"><b>Steadfast স্ট্যাটাস:</b> ' + data.steadfast_latest_status + '</div>' : '';

        box.innerHTML = `
            <div class="${vClass}" style="font-size:16px; margin-bottom:6px;">${data.verdict} (ঝুঁকি: ${data.risk_score}%)</div>
            <div style="font-size:13px; margin-bottom:8px;">নম্বর: <b>${data.phone}</b> | মোট অর্ডার: <b>${data.total_orders}</b> | বাতিল/রিটার্ন: <b>${data.cancelled_orders}</b></div>
            <ul style="padding-left:18px; font-size:13px; color:#334155; margin-bottom:8px;">${reasonsHtml}</ul>
            ${sfLine}
            ${recentHtml}
        `;
    } catch (e) {
        box.innerHTML = '<div class="fraud-verdict-high">সার্ভার থেকে তথ্য আনা যায়নি।</div>';
    }
}
function addNewProductCard() {
    newProdCounter++;
    const key = 'new_' + newProdCounter;
    const rowId = 'prod-row-' + key;
    const container = document.getElementById('products-list-container');
    const slNumber = container.querySelectorAll('.prod-serial-row').length + 1;

    container.querySelectorAll('.prod-serial-row').forEach(r => {
        r.classList.remove('is-open');
        const h = r.querySelector('.prod-price-mini span[id^="hint-"]');
        if (h) h.textContent = '(ক্লিক করে এডিট বক্স খুলুন ▾)';
    });

    const delButtonHtml = canDelete
        ? `<button type="button" class="prod-icon-btn del" title="প্রোডাক্ট মুছুন" onclick="this.closest('.prod-serial-row').remove()">
               <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
           </button>`
        : '';

    const cardDelBtnHtml = canDelete
        ? `<button type="button" class="btn-rm-img" onclick="this.closest('.prod-serial-row').remove()">প্রোডাক্ট মুছুন</button>`
        : '';

    const imgDelBtnHtml = canDelete
        ? `<button type="button" class="btn-rm-img" onclick="this.parentElement.remove()">✕</button>`
        : '';

    const div = document.createElement('div');
    div.className = 'prod-serial-row is-open';
    div.id = rowId;
    div.setAttribute('data-search', 'নতুন প্রোডাক্ট');
    div.innerHTML = `
        <div class="prod-row-summary">
            <div class="prod-action-stack">
                <button type="button" class="prod-icon-btn" title="শুধুমাত্র এই প্রোডাক্টটি এডিটে খুলুন" onclick="toggleProductBox('${rowId}')">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                </button>
                ${delButtonHtml}
            </div>

            <button type="button" class="prod-name-trigger" onclick="toggleProductBox('${rowId}')">
                <span class="prod-sl-tag">সিরিয়াল #${slNumber}</span>
                <span class="prod-title-text" style="color:#059669;">নতুন প্রোডাক্ট</span>
                <span class="prod-price-mini">৳799 <span id="hint-${rowId}" style="color:#0284c7; font-size:11.5px;">(এডিট বক্স খোলা আছে ▴)</span></span>
            </button>

            <div>
                <img src="${defaultThumbUrl}" alt="New Product" class="prod-thumb-circle">
            </div>
        </div>

        <div class="prod-edit-card">
            <div class="prod-card-top-bar">
                <b style="color:#059669;">📦 নতুন প্রোডাক্ট এডিট বক্স</b>
                <div style="display:flex; gap:6px;">
                    <button type="button" class="btn-collapse-box" onclick="toggleProductBox('${rowId}', false)">বক্স বন্ধ করুন ▴</button>
                    ${cardDelBtnHtml}
                </div>
            </div>
            <input type="hidden" name="products[${key}][id]" value="0">

            <div class="prod-box-section">
                <div class="prod-edit-top">
                    <div class="form-group">
                        <label>প্রোডাক্টের নাম *</label>
                        <input type="text" name="products[${key}][title]" placeholder="নতুন প্রোডাক্টের নাম লিখুন" required>
                    </div>
                    <div class="form-group">
                        <label>অফার প্রাইস (৳) *</label>
                        <input type="number" name="products[${key}][numericPrice]" value="799" min="1" required>
                    </div>
                    <div class="form-group">
                        <label>রেগুলার প্রাইস (৳) *</label>
                        <input type="number" name="products[${key}][regularPrice]" value="1099" min="1" required>
                    </div>
                </div>
            </div>

            <div class="prod-box-section">
                <div class="form-group" style="margin-bottom:10px;">
                    <label>সব সাইজ / ভ্যারিয়েন্ট (কমা \`,\` দিয়ে লিখুন)</label>
                    <input type="text" name="products[${key}][variants_text]" value="৫০ (বডি 44), ৫২ (বডি 46), ৫৪ (বডি 48), ৫৬ (বডি 48)">
                </div>
                <div style="display:flex; flex-wrap:wrap; gap:14px;">
                    <label style="font-size:13px; font-weight:700; cursor:pointer;"><input type="checkbox" name="products[${key}][hasSize]" value="1" checked> সাইজ/ভ্যারিয়েন্ট চালু</label>
                    <label style="font-size:13px; font-weight:700; cursor:pointer;"><input type="checkbox" name="products[${key}][hasHijabAddon]" value="1" checked> হিজাব অ্যাড-অন চালু</label>
                </div>
            </div>

            <div class="prod-box-section" style="margin-bottom:0;">
                <label style="font-size:13px; font-weight:700; color:#0f172a; display:block; margin-bottom:8px;">এই প্রোডাক্টের সব কালার ও ছবির লিংক (URL):</label>
                <div id="img-list-${key}">
                    <div class="img-row-item">
                        <input type="text" name="products[${key}][images][0][color]" placeholder="কালার (যেমন: কালো)">
                        <input type="text" name="products[${key}][images][0][url]" placeholder="ছবির লিংক (https://...)" required>
                        ${imgDelBtnHtml}
                    </div>
                </div>
                <button type="button" class="btn-add-img" onclick="addProductImageRow('${key}')">+ এই বক্সে আরেকটি কালার ও ছবি যোগ করুন</button>
            </div>
        </div>
    `;
    container.appendChild(div);
    div.scrollIntoView({ behavior: 'smooth', block: 'center' });
}
function addProductImageRow(prodIdx) {
    const container = document.getElementById('img-list-' + prodIdx);
    const uniqueIdx = Date.now() + Math.floor(Math.random() * 1000);
    const rmBtn = canDelete ? `<button type="button" class="btn-rm-img" onclick="this.parentElement.remove()">✕</button>` : '';
    const div = document.createElement('div');
    div.className = 'img-row-item';
    div.innerHTML = `
        <input type="text" name="products[${prodIdx}][images][${uniqueIdx}][color]" placeholder="কালার (যেমন: কালো)">
        <input type="text" name="products[${prodIdx}][images][${uniqueIdx}][url]" placeholder="ছবির লিংক (https://...)">
        ${rmBtn}
    `;
    container.appendChild(div);
}
function addFaqItem() {
    const container = document.getElementById('faq-container');
    const idx = Date.now() + Math.floor(Math.random() * 1000);
    const rmBtn = canDelete ? `<button type="button" class="btn-rm-img" style="margin-top:8px;" onclick="this.parentElement.remove()">প্রশ্ন মুছুন</button>` : '';
    const div = document.createElement('div');
    div.className = 'prod-box-section';
    div.style.background = '#f8fafc';
    div.style.marginBottom = '14px';
    div.innerHTML = `
        <div class="form-group" style="margin-bottom:8px;"><label>নতুন প্রশ্ন</label><input type="text" name="faq[${idx}][q]" required></div>
        <div class="form-group"><label>উত্তর</label><textarea name="faq[${idx}][a]" rows="2" required></textarea></div>
        ${rmBtn}
    `;
    container.appendChild(div);
}
function openAddOrderModal() {
    document.getElementById('addOrderModal').classList.add('active');
}
function closeAddOrderModal() {
    document.getElementById('addOrderModal').classList.remove('active');
}
function openEditModal(order) {
    document.getElementById('edit-id').value = order.id;
    document.getElementById('edit-name').value = order.name;
    document.getElementById('edit-phone').value = order.phone;
    document.getElementById('edit-address').value = order.address;
    document.getElementById('edit-total').value = order.grand_total;
    document.getElementById('edit-status').value = order.order_status;
    document.getElementById('editModal').classList.add('active');
}
function closeEditModal() {
    document.getElementById('editModal').classList.remove('active');
}
</script>
</body>
</html>
<?php ob_end_flush(); ?>
