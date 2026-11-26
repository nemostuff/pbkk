<?php

require dirname(__DIR__) . '/vendor/autoload.php';

(new \CodeIgniter\Config\DotEnv(dirname(__DIR__)))->load();
$input = stream_get_contents(STDIN);
$setting = static fn (string $key): string => (string) (getenv("database.default.$key") ?: '');
$db = new mysqli($setting('hostname'), $setting('username'), $setting('password'), $setting('database'), (int) $setting('port'));
if (($argv[1] ?? '') === '--cleanup') {
    if (! preg_match('/\Aauth-test-[a-f0-9]{10}@example\.test\z/', $input)) {
        throw new RuntimeException('Cleanup requires a dedicated authentication test address.');
    }
    $db->execute_query('DELETE FROM users WHERE email = ?', [$input]);
    return;
}
$accounts = json_decode($input, true, 512, JSON_THROW_ON_ERROR);
$sql = 'SELECT id_user, email, role, password, phone, address, created_at, updated_at FROM users WHERE email = ?';

printf("MariaDB/MySQL %s | %s.users\n\n", $db->server_info, $setting('database'));
printf("%-35s %-10s %-18s %-16s %s\n", 'Email', 'Role', 'Hash algorithm', 'Password check', 'Timestamps');
foreach ($accounts as $email => $expected) {
    $row = $db->execute_query($sql, [$email])->fetch_assoc();
    $hash = $row['password'] ?? '';
    $algorithm = password_get_info($hash)['algoName'];
    if (! $row || $row['email'] !== $email || $row['role'] !== $expected['role']
        || $algorithm === 'unknown' || ! password_verify($expected['password'], $hash)
        || empty($row['created_at']) || empty($row['updated_at'])
    ) {
        throw new RuntimeException('Unexpected authentication record in MariaDB.');
    }
    if (isset($expected['phone']) && ($row['phone'] !== $expected['phone'] || $row['address'] !== $expected['address'])) {
        throw new RuntimeException('Optional registration fields were not stored.');
    }
    printf("%-35s %-10s %-18s %-16s %s\n", $email, $row['role'], $algorithm, 'Verified', 'Present');
}
