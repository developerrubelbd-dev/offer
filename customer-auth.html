<?php
header('Content-Type: application/json; charset=utf-8');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'db.php';

function jsonResponse(array $data, int $statusCode = 200): void
{
    http_response_code($statusCode);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

if (!isset($pdo) || !($pdo instanceof PDO)) {
    jsonResponse([
        'status' => 'error',
        'message' => 'ডাটাবেস সংযোগ ($pdo) পাওয়া যায়নি। db.php ফাইল যাচাই করুন।'
    ], 500);
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$rawInput = file_get_contents('php://input');
$decodedInput = json_decode($rawInput, true);
$input = is_array($decodedInput) ? $decodedInput : $_POST;

$action = trim((string)($_GET['action'] ?? ($input['action'] ?? '')));

try {
    if ($method === 'GET' && $action === 'session') {
        if (!empty($_SESSION['customer_id'])) {
            $stmt = $pdo->prepare("SELECT id, full_name, phone, email, default_address FROM customers WHERE id = :id LIMIT 1");
            $stmt->execute([':id' => (int)$_SESSION['customer_id']]);
            $customer = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($customer) {
                jsonResponse([
                    'status' => 'logged_in',
                    'customer' => $customer
                ]);
            }
        }

        unset($_SESSION['customer_id']);
        jsonResponse([
            'status' => 'logged_out',
            'customer' => null
        ]);
    }

    if ($method !== 'POST') {
        jsonResponse([
            'status' => 'error',
            'message' => 'অনুমোদিত রিকোয়েস্ট মেথড নয়।'
        ], 405);
    }

    if ($action === 'signup') {
        $fullName = trim((string)($input['full_name'] ?? ''));
        $phone = trim((string)($input['phone'] ?? ''));
        $email = trim((string)($input['email'] ?? ''));
        $password = (string)($input['password'] ?? '');
        $defaultAddress = trim((string)($input['default_address'] ?? ''));

        if ($fullName === '' || $phone === '' || $email === '' || $password === '') {
            jsonResponse([
                'status' => 'error',
                'message' => 'নাম, ফোন নাম্বার, ইমেইল এবং পাসওয়ার্ড আবশ্যক।'
            ], 400);
        }

        if (!preg_match('/^[0-9]{11}$/', $phone)) {
            jsonResponse([
                'status' => 'error',
                'message' => 'সঠিক ১১ ডিজিটের মোবাইল নাম্বার দিন।'
            ], 400);
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            jsonResponse([
                'status' => 'error',
                'message' => 'সঠিক ইমেইল অ্যাড্রেস দিন।'
            ], 400);
        }

        if (strlen($password) < 6) {
            jsonResponse([
                'status' => 'error',
                'message' => 'পাসওয়ার্ড কমপক্ষে ৬ অক্ষরের হতে হবে।'
            ], 400);
        }

        $checkStmt = $pdo->prepare("SELECT id FROM customers WHERE phone = :phone OR email = :email LIMIT 1");
        $checkStmt->execute([
            ':phone' => $phone,
            ':email' => $email
        ]);

        if ($checkStmt->fetch(PDO::FETCH_ASSOC)) {
            jsonResponse([
                'status' => 'error',
                'message' => 'এই ফোন নাম্বার বা ইমেইল দিয়ে ইতোমধ্যে অ্যাকাউন্ট রয়েছে। লগইন করুন।'
            ], 409);
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $insertStmt = $pdo->prepare("
            INSERT INTO customers (full_name, phone, email, password, default_address)
            VALUES (:full_name, :phone, :email, :password, :default_address)
        ");
        $insertStmt->execute([
            ':full_name' => $fullName,
            ':phone' => $phone,
            ':email' => $email,
            ':password' => $passwordHash,
            ':default_address' => $defaultAddress !== '' ? $defaultAddress : null
        ]);

        $newId = (int)$pdo->lastInsertId();
        $_SESSION['customer_id'] = $newId;

        jsonResponse([
            'status' => 'success',
            'message' => 'অ্যাকাউন্ট সফলভাবে তৈরি হয়েছে!',
            'customer' => [
                'id' => $newId,
                'full_name' => $fullName,
                'phone' => $phone,
                'email' => $email,
                'default_address' => $defaultAddress
            ]
        ]);
    }

    if ($action === 'login') {
        $identifier = trim((string)($input['identifier'] ?? ''));
        $password = (string)($input['password'] ?? '');

        if ($identifier === '' || $password === '') {
            jsonResponse([
                'status' => 'error',
                'message' => 'ফোন নাম্বার/ইমেইল এবং পাসওয়ার্ড দিন।'
            ], 400);
        }

        $stmt = $pdo->prepare("
            SELECT id, full_name, phone, email, password, default_address
            FROM customers
            WHERE phone = :phone OR email = :email
            LIMIT 1
        ");
        $stmt->execute([
            ':phone' => $identifier,
            ':email' => $identifier
        ]);
        $customer = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$customer || !password_verify($password, (string)$customer['password'])) {
            jsonResponse([
                'status' => 'error',
                'message' => 'ফোন নাম্বার/ইমেইল অথবা পাসওয়ার্ড সঠিক নয়।'
            ], 401);
        }

        $_SESSION['customer_id'] = (int)$customer['id'];
        unset($customer['password']);

        jsonResponse([
            'status' => 'success',
            'message' => 'সফলভাবে লগইন হয়েছে!',
            'customer' => $customer
        ]);
    }

    if ($action === 'logout') {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        session_destroy();

        jsonResponse([
            'status' => 'success',
            'message' => 'লগআউট সম্পন্ন হয়েছে।'
        ]);
    }

    jsonResponse([
        'status' => 'error',
        'message' => 'অজানা অ্যাকশন।'
    ], 400);
} catch (Throwable $e) {
    jsonResponse([
        'status' => 'error',
        'message' => 'সার্ভার ত্রুটি: ' . $e->getMessage()
    ], 500);
}
