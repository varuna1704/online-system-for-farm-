<?php
require __DIR__ . '/../includes/bootstrap.php';
require __DIR__ . '/../includes/form.php';
require_shop();

if (user()) {
    redirect('farmer_dashboard.php');
}
$error = '';
$values = [];
if (posted()) {
    $values['user_name'] = field('user_name', 50);
    $password = is_string($_POST['user_pass'] ?? null) ? $_POST['user_pass'] : '';
    // Vercel sets the first X-Forwarded-For entry itself. Elsewhere, trust only the direct address.
    $ip = getenv('VERCEL') ? trim(explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'] ?? '')[0]) : ($_SERVER['REMOTE_ADDR'] ?? '');
    $who = hash('sha256', mb_strtolower($values['user_name']) . '|' . $ip);
    q("DELETE FROM login_attempts WHERE at < now() - interval '15 minutes'");
    $tries = (int) row('SELECT count(*) AS n FROM login_attempts WHERE who = $1', [$who])['n'];
    if ($tries >= 8) {
        $error = 'Too many tries. Wait 15 minutes, then try again.';
    } else {
        $found = row('SELECT user_id, user_pass FROM users WHERE lower(user_name) = lower($1) ORDER BY user_id LIMIT 1', [$values['user_name']]);
        // Compare against a throwaway hash when there is no such user, so timing gives nothing away.
        $hash = $found['user_pass'] ?? '';
        $usable = password_get_info($hash)['algo'] !== null;
        $ok = password_verify($password, $usable ? $hash : '$2y$10$6Kb7lBBF0TWwYbXXShWxjuZhAamlRJFUIxqKdASxEg2PoQP9ipj2W') && $usable;
        if ($ok) {
            q('DELETE FROM login_attempts WHERE who = $1', [$who]);
            $next = $_SESSION['after_login'] ?? 'farmer_dashboard.php';
            unset($_SESSION['after_login'], $_SESSION['csrf']);
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $found['user_id'];
            redirect($next);
        }
        q('INSERT INTO login_attempts (who) VALUES ($1)', [$who]);
        $error = 'That username and password don’t match.';
    }
}
page_start('Sign in', 'user_login.php');
?>
<main class="wrap account">
  <div class="account-photo"><?= photo('field', '', 800, 1000, true) ?></div>
  <div class="account-form">
    <h1>Sign in</h1>
<?php if ($error): ?><p class="form-error" role="alert"><?= h($error) ?></p><?php endif; ?>
    <form method="post"><?= csrf_field() ?>
      <?= input('user_name', 'Username', $values, [], ['autocomplete' => 'username', 'autocapitalize' => 'none', 'maxlength' => 50]) ?>
      <?= input('user_pass', 'Password', $values, [], ['type' => 'password', 'autocomplete' => 'current-password']) ?>
      <button class="button wide">Sign in</button>
    </form>
    <p>New here? <a href="<?= h(url('user_reg.php')) ?>">Create an account</a></p>
    <p class="hint">If your account is from the old website, it needs a new password. <a href="<?= h(url('contact_us.php')) ?>">Contact us</a> to set one.</p>
  </div>
</main>
<?php page_end();
