<?php
// Simple debug - no dependencies
echo "<h2>Simple Authentication Debug</h2>";

// Load database config
$config = require 'config/database.php';

echo "<h3>Database Config</h3>";
echo "<pre>";
print_r($config);
echo "</pre>";

echo "<h3>Database Connection</h3>";
try {
    $pdo = new PDO("mysql:host={$config['host']};dbname={$config['database']};charset=utf8mb4", $config['username'], $config['password']);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<p style='color: green;'>✓ Connected to: " . $config['database'] . "</p>";
} catch (PDOException $e) {
    echo "<p style='color: red;'>✗ Error: " . $e->getMessage() . "</p>";
    exit;
}

echo "<h3>Check Users Table</h3>";
$stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
$count = $stmt->fetch(PDO::FETCH_ASSOC);
echo "<p>Total users: " . $count['count'] . "</p>";

echo "<h3>Admin User Details</h3>";
$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute(['admin@elsawy-eg.com']);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user) {
    echo "<p style='color: green;'>✓ User found</p>";
    echo "<pre>";
    echo "ID: " . $user['id'] . "\n";
    echo "Name: " . $user['name'] . "\n";
    echo "Email: " . $user['email'] . "\n";
    echo "Role: " . $user['role'] . "\n";
    echo "Active: " . $user['is_active'] . "\n";
    echo "Hash: " . substr($user['password'], 0, 70) . "...\n";
    echo "</pre>";

    echo "<h3>Password Test</h3>";
    $password = 'Admin@2024';
    $verify = password_verify($password, $user['password']);
    echo "<p>Password: " . $password . "</p>";
    echo "<p>Verify: " . ($verify ? '<span style="color: green;">✓ SUCCESS</span>' : '<span style="color: red;">✗ FAILED</span>') . "</p>";

    if (!$verify) {
        echo "<h3>Fix Password</h3>";
        $newHash = password_hash($password, PASSWORD_DEFAULT);
        $update = $pdo->prepare("UPDATE users SET password = ? WHERE email = ?");
        $update->execute([$newHash, 'admin@elsawy-eg.com']);
        echo "<p style='color: blue;'>✓ Password updated</p>";
        echo "<p>New hash: " . $newHash . "</p>";
    }
} else {
    echo "<p style='color: red;'>✗ User NOT found</p>";
    echo "<h3>Create User</h3>";
    $password = 'Admin@2024';
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $insert = $pdo->prepare("INSERT INTO users (name, email, password, role, is_active, created_at, updated_at) VALUES (?, ?, ?, ?, 1, NOW(), NOW())");
    $insert->execute(['Sameh Al Sawy', 'admin@elsawy-eg.com', $hash, 'super_admin']);
    echo "<p style='color: green;'>✓ User created</p>";
}

echo "<p style='color: red;'><strong>DELETE this file after use!</strong></p>";
