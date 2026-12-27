<?php
// Set a password, or make someone a shop manager. Run from the project folder:
//   php scripts/account.php password <username>
//   php scripts/account.php manager <username>
if (PHP_SAPI !== 'cli') {
    exit;
}
require __DIR__ . '/../includes/bootstrap.php';
set_exception_handler(function (Throwable $e): void { fwrite(STDERR, $e->getMessage() . "\n"); exit(1); });
[, $action, $name] = $argv + [null, '', ''];
if (!in_array($action, ['password', 'manager'], true) || $name === '') {
    exit("Usage: php scripts/account.php password|manager <username>\n");
}
$found = row('SELECT user_id FROM users WHERE lower(user_name) = lower($1)', [$name]);
if (!$found) {
    exit("There is no account called $name. Create it on the website first.\n");
}
if ($action === 'manager') {
    q('UPDATE users SET is_admin = TRUE WHERE user_id = $1', [$found['user_id']]);
    exit("$name can now manage the shop.\n");
}
echo 'New password (at least ' . MIN_PASSWORD . ' characters): ';
$password = rtrim((string) fgets(STDIN), "\r\n");
if (mb_strlen($password) < MIN_PASSWORD) {
    exit("Too short. Nothing changed.\n");
}
q('UPDATE users SET user_pass = $2 WHERE user_id = $1', [$found['user_id'], password_hash($password, PASSWORD_DEFAULT)]);
echo "Password set for $name.\n";
