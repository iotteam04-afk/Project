<?php

if (PHP_SAPI !== 'cli') {
    exit(1);
}
if ($argc !== 2 || $argv[1] === '') {
    fwrite(STDERR, "usage: php tools/set_staff_password.php <password>\n");
    exit(1);
}
require __DIR__ . '/../config.php';

$stmt = $conn->prepare('UPDATE admins SET password = ? WHERE email = ?');
$stmt->execute([password_hash($argv[1], PASSWORD_DEFAULT), 'staff@example.com']);
echo $stmt->rowCount() === 1 ? "staff password updated\n" : "staff account not found\n";
