<?php
// Debug login - remove this file after fixing the issue

echo "<h2>Login Debug</h2>";

// Load database config
require_once 'config/database.php';

try {
    $pdo = new PDO("mysql:host={$dbConfig['host']};dbname={$dbConfig['database']};charset=utf8mb4", $dbConfig['username'], $dbConfig['password']);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<p style='color: green;'>Database connection successful!</p>";
    echo "<p>Database: " . $dbConfig['database'] . "</p>";
    
    // Check if user exists
    $email = 'admin@elsawy-eg.com';
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user) {
        echo "<p style='color: green;'>User found!</p>";
        echo "<pre>";
        echo "ID: " . $user['id'] . "\n";
        echo "Name: " . $user['name'] . "\n";
        echo "Email: " . $user['email'] . "\n";
        echo "Role: " . $user['role'] . "\n";
        echo "Active: " . $user['is_active'] . "\n";
        echo "Hash: " . substr($user['password'], 0, 50) . "...\n";
        echo "</pre>";
        
        // Test password verification
        $password = 'Admin@2024';
        $verify = password_verify($password, $user['password']);
        echo "<p>Password verification: " . ($verify ? '<span style="color: green;">SUCCESS</span>' : '<span style="color: red;">FAILED</span>') . "</p>";
        
        // Generate new hash
        $newHash = password_hash($password, PASSWORD_DEFAULT);
        echo "<p>New hash for Admin@2024: " . $newHash . "</p>";
        
        // Update user with new hash
        $updateStmt = $pdo->prepare("UPDATE users SET password = :hash WHERE email = :email");
        $updateStmt->execute(['hash' => $newHash, 'email' => $email]);
        echo "<p style='color: blue;'>Password hash updated in database!</p>";
        
    } else {
        echo "<p style='color: red;'>User NOT found in database!</p>";
        echo "<p>Creating user...</p>";
        
        $newHash = password_hash('Admin@2024', PASSWORD_DEFAULT);
        $insertStmt = $pdo->prepare("INSERT INTO users (name, email, password, role, is_active, created_at, updated_at) VALUES (:name, :email, :password, :role, 1, NOW(), NOW())");
        $insertStmt->execute([
            'name' => 'Sameh Al Sawy',
            'email' => 'admin@elsawy-eg.com',
            'password' => $newHash,
            'role' => 'super_admin'
        ]);
        echo "<p style='color: green;'>User created successfully!</p>";
    }
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>Database error: " . $e->getMessage() . "</p>";
    echo "<p>Check your database password in config/database.php</p>";
}

// Check PHP version
echo "<p>PHP Version: " . PHP_VERSION . "</p>";
