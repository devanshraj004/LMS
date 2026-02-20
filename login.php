<?php
// login.php - simple secure example
// Save this file as login.php and put it in the same folder as index.html
// NOTE: Never store plaintext passwords in production. Use password_hash() and password_verify().

session_start();

// Simple helper to sanitize POST data
function in($k) {
    return isset($_POST[$k]) ? trim($_POST[$k]) : '';
}

// Server-side validation (same rules as client)
$username = in('username');
$password = in('password');

$errors = [];
if ($username === '') $errors[] = 'Username required.';
if ($password === '') $errors[] = 'Password required.';
if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';

if (!empty($errors)) {
    // Return to form with error (this example returns a simple message; for production redirect with flash)
    http_response_code(400);
    echo '<p style="color:#ff6b6b;">Server validation failed: ' . implode(' ', $errors) . '</p>';
    echo '<p><a href="index.html">Go back</a></p>';
    exit;
}

/*
 * Option A: Secure DB verification (recommended)
 *
 * Example - uncomment and configure for your DB:
 *
try {
    $pdo = new PDO('mysql:host=localhost;dbname=your_db;charset=utf8mb4','db_user','db_pass', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    $stmt = $pdo->prepare('SELECT id, username, password_hash FROM admins WHERE username = :u LIMIT 1');
    $stmt->execute([':u' => $username]);
    $row = $stmt->fetch();

    if ($row && password_verify($password, $row['password_hash'])) {
        // login success
        $_SESSION['admin_id'] = $row['id'];
        header('Location: admin_dashboard.php'); // change to your dashboard
        exit;
    } else {
        // wrong creds
        http_response_code(401);
        echo '<p style="color:#ff6b6b;">Invalid username or password.</p>';
        echo '<p><a href="index.html">Back to login</a></p>';
        exit;
    }

} catch (PDOException $e) {
    // don't leak DB details in production
    http_response_code(500);
    echo '<p>Database error. Please try later.</p>';
    exit;
}
*/

/*
 * Option B: Quick fallback - compare to a hardcoded user.
 * Use ONLY for demos/testing. In production use Option A.
 */

// Demo admin credentials:
// username: admin
// password: Admin@123  (the hash below corresponds to that password)
$demo_username = 'admin';
$demo_password_hash = password_hash('Admin@123', PASSWORD_DEFAULT); // in production keep hashed in DB

// For demo, we call password_verify against the plain submitted password
if ($username === $demo_username && password_verify($password, $demo_password_hash)) {
    // success
    $_SESSION['admin'] = $username;
    // very small success page
    echo '<!doctype html><html><head><meta charset="utf-8"><title>Dashboard</title></head><body style="font-family:Arial,Helvetica,sans-serif;padding:30px;">';
    echo '<h2>Welcome, ' . htmlspecialchars($username) . '</h2>';
    echo '<p>Login successful. This is a demo dashboard. Implement a proper dashboard page (admin_dashboard.php).</p>';
    echo '<p><a href="index.html">Logout</a></p>';
    echo '</body></html>';
    exit;
} else {
    http_response_code(401);
    echo '<p style="color:#ff6b6b;">Invalid username or password (demo).</p>';
    echo '<p><a href="index.html">Back to login</a></p>';
    exit;
}
