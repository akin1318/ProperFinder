<?php
// This file is in the ROOT folder: C:/xampp/htdocs/find_hostel/
require_once __DIR__ . '/config/database.php';

echo "<h1>Fix Admin Password</h1>";

$correct_hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';

try {
    $stmt = $pdo->prepare("UPDATE admins SET password = ? WHERE username = 'admin'");
    $stmt->execute([$correct_hash]);
    
    echo "<p style='color:green'>✅ Password hash restored!</p>";
    echo "<p>Username: <strong>admin</strong></p>";
    echo "<p>Password: <strong>admin123</strong></p>";
    
    // Verify it worked
    $stmt = $pdo->prepare("SELECT password FROM admins WHERE username = 'admin'");
    $stmt->execute();
    $admin = $stmt->fetch();
    
    if(password_verify('admin123', $admin['password'])) {
        echo "<p style='color:green'>✅ Verification passed! You can now login.</p>";
        echo "<br><a href='admin/login.php'>Go to Login Page →</a>";
    } else {
        echo "<p style='color:red'>❌ Verification failed. Please check the database.</p>";
    }
    
} catch(Exception $e) {
    echo "<p style='color:red'>Error: " . $e->getMessage() . "</p>";
}
?>