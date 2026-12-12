<?php
// Build step: switches this VM's challenges on/off and writes its flags and passwords.
// Usage: php tools/apply_challenges.php <student.json>
if (PHP_SAPI !== 'cli') {
    exit(1);
}
if ($argc !== 2 || !is_file($argv[1])) {
    fwrite(STDERR, "usage: php tools/apply_challenges.php <student.json>\n");
    exit(1);
}
require __DIR__ . '/../config.php';

$cfg = json_decode(file_get_contents($argv[1]), true, 512, JSON_THROW_ON_ERROR);
$ch = $cfg['challenges'];

// 1) copy the vulnerable or the safe version of each challenge into includes/
$dirs = [
    'c1' => 'c1_price',
    'c2' => 'c2_quantity',
    'c3' => 'c3_orders',
    'c4' => 'c4_coupon',
    'c5' => 'c5_login',
];
foreach ($dirs as $id => $dir) {
    $variant = $ch[$id]['enabled'] ? 'vulnerable' : 'safe';
    $source = __DIR__ . "/../challenges/$dir/$variant.php";
    if (!is_file($source)) {
        echo "$id: skipped, $dir not built yet\n";
        continue;
    }
    copy($source, __DIR__ . "/../includes/$dir.php");
    echo "$id: $variant\n";
}

// 2) flags file: real flag if ON, empty string if OFF
$flags = [];
foreach (['c1', 'c2', 'c3', 'c4', 'c6'] as $id) {
    $flags[$id] = $ch[$id]['enabled'] ? $ch[$id]['flag'] : '';
}
file_put_contents(__DIR__ . '/../includes/flags.php', "<?php\nreturn " . var_export($flags, true) . ";\n");
echo "flags written\n";

// 3) passwords: staff weak or strong (C6), admin always strong
$stmt = $conn->prepare('UPDATE admins SET password = ? WHERE email = ?');
$stmt->execute([password_hash($cfg['staff_password'], PASSWORD_DEFAULT), 'staff@example.com']);
echo 'c6: staff password ' . ($ch['c6']['enabled'] ? 'weak' : 'strong') . "\n";
$stmt->execute([password_hash($cfg['admin_password'], PASSWORD_DEFAULT), 'admin@example.com']);
echo "admin password: strong\n";

// 4) C5: the VIP account holds the flag in its note (empty if C5 is OFF)
try {
    $stmt = $conn->prepare("UPDATE data SET note = ?, password = ? WHERE email = 'vip@example.com'");
    $stmt->execute([$ch['c5']['enabled'] ? $ch['c5']['flag'] : '', password_hash($cfg['vip_password'], PASSWORD_DEFAULT)]);
    echo $stmt->rowCount() === 1 ? "c5: vip account updated\n" : "c5: skipped, vip account not found\n";
} catch (PDOException $e) {
    echo "c5: skipped, data.note column not added yet\n";
}

echo "challenges applied for {$cfg['student']}\n";
