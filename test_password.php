<?php
echo "<h1>Testing password_verify() on PHP " . PHP_VERSION . "</h1>";

// The hash you have in your database
$existing_hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';
$password = 'admin123';

echo "<h2>Test 1: Verify existing hash</h2>";
echo "<p>Hash from database: <code>" . $existing_hash . "</code></p>";
echo "<p>Password to test: <strong>admin123</strong></p>";

$result1 = password_verify($password, $existing_hash);
echo "<p>Result: " . ($result1 ? "<span style='color:green'>✅ TRUE (would work)</span>" : "<span style='color:red'>❌ FALSE (would fail)</span>") . "</p>";

echo "<h2>Test 2: Create a NEW hash and verify it</h2>";
$new_hash = password_hash($password, PASSWORD_DEFAULT);
echo "<p>Newly created hash: <code>" . $new_hash . "</code></p>";

$result2 = password_verify($password, $new_hash);
echo "<p>Verifying new hash: " . ($result2 ? "<span style='color:green'>✅ TRUE - password_hash() works!</span>" : "<span style='color:red'>❌ FALSE - something is broken!</span>") . "</p>";

if($result2) {
    echo "<h2 style='color:green'>✅ Good news! password_hash() and password_verify() are working correctly!</h2>";
    echo "<p>The issue is that the existing hash in your database doesn't match 'admin123'.</p>";
    echo "<p>Let's update your database with a working hash:</p>";
    
    // Update the database with the new working hash
    require_once __DIR__ . '/config/database.php';
    
    try {
        $stmt = $pdo->prepare("UPDATE admins SET password = ? WHERE username = 'admin'");
        $stmt->execute([$new_hash]);
        
        echo "<p style='color:green'>✅ Database updated with new working hash!</p>";
        
        // Verify again
        $stmt = $pdo->query("SELECT password FROM admins WHERE username = 'admin'");
        $admin = $stmt->fetch();
        
        if(password_verify('admin123', $admin['password'])) {
            echo "<p style='color:green;font-size:18px;'>✅✅✅ VERIFICATION SUCCESSFUL! Login will work now! ✅✅✅</p>";
            echo "<br><a href='admin/login.php' style='font-size:20px;'>→ Click here to login now ←</a>";
        } else {
            echo "<p style='color:red'>Still having issues. Let's try a different approach.</p>";
        }
        
    } catch(Exception $e) {
        echo "<p style='color:red'>Database error: " . $e->getMessage() . "</p>";
    }
    
} else {
    echo "<h2 style='color:red'>❌ CRITICAL ISSUE: password_hash() and password_verify() are NOT working!</h2>";
    echo "<p>This is unusual for PHP 8.2. Your XAMPP installation might be corrupted.</p>";
    echo "<p>Try restarting XAMPP or reinstalling it.</p>";
}
?>