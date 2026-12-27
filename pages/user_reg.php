<?php
require __DIR__ . '/../includes/bootstrap.php';
require __DIR__ . '/../includes/form.php';
require_shop();

if (user()) {
    redirect('farmer_dashboard.php');
}
$values = $errors = [];
if (posted()) {
    foreach (['full_name' => 100, 'user_name' => 30, 'user_email' => 150, 'contact_no' => 20, 'user_add' => 150, 'user_farmarea' => 50, 'u_s_type' => 50] as $key => $max) {
        $values[$key] = field($key, $max);
    }
    $password = is_string($_POST['user_pass'] ?? null) ? $_POST['user_pass'] : '';
    if ($values['full_name'] === '') {
        $errors['full_name'] = 'Enter your name.';
    }
    if (!preg_match('/^[A-Za-z0-9_.]{3,30}$/', $values['user_name'])) {
        $errors['user_name'] = 'Use 3 to 30 letters, numbers, dots or underscores.';
    } elseif (row('SELECT 1 FROM users WHERE lower(user_name) = lower($1)', [$values['user_name']])) {
        $errors['user_name'] = 'That username is taken. Try another.';
    }
    if (!filter_var($values['user_email'], FILTER_VALIDATE_EMAIL)) {
        $errors['user_email'] = 'Enter an email address like name@example.com.';
    }
    if (!valid_phone($values['contact_no'])) {
        $errors['contact_no'] = 'Enter a 10-digit mobile number.';
    }
    if (mb_strlen($password) < MIN_PASSWORD) {
        $errors['user_pass'] = 'Use at least ' . MIN_PASSWORD . ' characters.';
    } elseif (strlen($password) > 72) {
        $errors['user_pass'] = 'Use a shorter password, up to 72 characters.';
    }
    if (!$errors) {
        $new = row(
            'INSERT INTO users (user_name, full_name, user_pass, user_email, contact_no, user_add, user_farmarea, u_s_type)
             VALUES ($1, $2, $3, $4, $5, $6, $7, $8) RETURNING user_id',
            [$values['user_name'], $values['full_name'], password_hash($password, PASSWORD_DEFAULT), $values['user_email'], $values['contact_no'], $values['user_add'], $values['user_farmarea'], $values['u_s_type']]
        );
        $next = $_SESSION['after_login'] ?? 'farmer_dashboard.php';
        unset($_SESSION['after_login'], $_SESSION['csrf']);
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $new['user_id'];
        flash('Your account is ready.');
        redirect($next);
    }
}
page_start('Create an account', 'user_login.php');
?>
<main class="wrap account">
  <div class="account-photo"><?= photo('field', '', 800, 1000, true) ?></div>
  <div class="account-form">
    <h1>Create an account</h1>
    <p>You need one to order from the shop. The growing guides are open to everyone.</p>
<?php if ($errors): ?><p class="form-error" role="alert">Please fix the marked fields.</p><?php endif; ?>
    <form method="post"><?= csrf_field() ?>
      <?= input('full_name', 'Full name', $values, $errors, ['autocomplete' => 'name', 'maxlength' => 100]) ?>
      <?= input('user_name', 'Username', $values, $errors, ['autocomplete' => 'username', 'autocapitalize' => 'none', 'maxlength' => 30]) ?>
      <?= input('user_email', 'Email', $values, $errors, ['type' => 'email', 'autocomplete' => 'email', 'maxlength' => 150]) ?>
      <?= input('contact_no', 'Mobile number', $values, $errors, ['type' => 'tel', 'autocomplete' => 'tel', 'maxlength' => 20]) ?>
      <?= input('user_pass', 'Password', $values, $errors, ['type' => 'password', 'autocomplete' => 'new-password', 'minlength' => MIN_PASSWORD, 'hint' => 'At least ' . MIN_PASSWORD . ' characters.']) ?>
      <?= input('user_add', 'Village or city', $values, $errors, ['optional' => 1, 'maxlength' => 150]) ?>
      <?= input('user_farmarea', 'Farm area', $values, $errors, ['optional' => 1, 'maxlength' => 50]) ?>
      <?= input('u_s_type', 'Soil type', $values, $errors, ['optional' => 1, 'maxlength' => 50]) ?>
      <button class="button wide">Create account</button>
    </form>
    <p>Already have one? <a href="<?= h(url('user_login.php')) ?>">Sign in</a></p>
  </div>
</main>
<?php page_end();
