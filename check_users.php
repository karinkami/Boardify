<?php
require_once 'classes/User.php';

$user = new User();
$users = $user->getAllUsers();

echo "<pre>";
foreach ($users as $u) {
    echo "ID: {$u['id']} | user_name: {$u['user_name']} | is_admin: {$u['is_admin']}\n";
}
echo "</pre>";
?> 