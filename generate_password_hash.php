<?php
// Run this file to generate a new password hash
// Access: http://localhost/elsawy-eg.com/generate_password_hash.php

$password = 'Admin@2024';
$hash = password_hash($password, PASSWORD_ARGON2ID, [
    'memory_cost' => 65536,
    'time_cost'   => 4,
    'threads'     => 3,
]);

echo "Password: " . $password . "\n";
echo "Hash: " . $hash . "\n";
echo "Verify: " . (password_verify($password, $hash) ? 'true' : 'false') . "\n";

// Also try with default settings
$hashDefault = password_hash($password, PASSWORD_DEFAULT);
echo "\nDefault Hash: " . $hashDefault . "\n";
echo "Default Verify: " . (password_verify($password, $hashDefault) ? 'true' : 'false') . "\n";
