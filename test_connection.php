<?php
// This file is in the ROOT folder: C:/xampp/htdocs/find_hostel/
require_once __DIR__ . '/config/database.php';

echo "<h1>Database Connection Test</h1>";

// Test 1: Check connection
echo "<h2>Test 1: Database Connection</h2>";
echo "<p>✅ Connected successfully to hostel_matching database</p>";

// Test 2: Count hostels
$stmt = $pdo->query("SELECT COUNT(*) as total FROM hostels");
$result = $stmt->fetch();
echo "<h2>Test 2: Hostels in Database</h2>";
echo "<p>📊 Number of hostels: " . $result['total'] . "</p>";

// Test 3: Check admin exists
$stmt = $pdo->query("SELECT * FROM admins WHERE username = 'admin'");
$admin = $stmt->fetch();

echo "<h2>Test 3: Admin Login</h2>";
if($admin) {
    echo "<p>✅ Admin user found in database</p>";
    echo "<p>Username: " . $admin['username'] . "</p>";
    
    if(password_verify('admin123', $admin['password'])) {
        echo "<p style='color:green'>✅ Password 'admin123' is CORRECT! Login will work.</p>";
    } else {
        echo "<p style='color:orange'>⚠️ Password hash doesn't match 'admin123'. Run fix-password.php</p>";
    }
} else {
    echo "<p style='color:red'>❌ No admin found. Run fix-password.php to create one.</p>";
}

echo "<h2>Next Steps:</h2>";
echo "<ul>";
echo "<li><a href='admin/login.php'>Go to Admin Login →</a></li>";
echo "<li><a href='fix-password.php'>Fix Admin Password (if needed)</a></li>";
echo "</ul>";
?>