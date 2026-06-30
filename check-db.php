<?php
require_once __DIR__ . '/config/database.php';

echo "<h1>Database Check</h1>";

// Get the admin record
$stmt = $pdo->query("SELECT * FROM admins WHERE username = 'admin'");
$admin = $stmt->fetch();

if($admin) {
    echo "<p>✅ Admin found in database</p>";
    echo "<p>Username: <strong>" . $admin['username'] . "</strong></p>";
    echo "<p>Password field value: <code>" . $admin['password'] . "</code></p>";
    echo "<p>Password length: " . strlen($admin['password']) . " characters</p>";
    
    // Check if it's the correct hash
    $correct_hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';
    
    if($admin['password'] === $correct_hash) {
        echo "<p style='color:green'>✅ The hash in database is CORRECT!</p>";
    } else {
        echo "<p style='color:red'>❌ The hash in database is DIFFERENT from what it should be</p>";
        echo "<p>Your database has: " . $admin['password'] . "</p>";
        echo "<p>It should be: " . $correct_hash . "</p>";
    }
    
    // Test password_verify
    $test = password_verify('admin123', $admin['password']);
    echo "<p>password_verify('admin123') result: " . ($test ? "✅ TRUE" : "❌ FALSE") . "</p>";
    
} else {
    echo "<p style='color:red'>❌ No admin found with username 'admin'</p>";
}
?>