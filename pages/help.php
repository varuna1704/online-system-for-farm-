<?php
require __DIR__ . '/../includes/bootstrap.php';
page_start('Help');
$questions = [
    'How do I find out what to sow?' => 'Open the homepage. It shows what can be planted this month. Choose another month to plan ahead.',
    'How do I see what my state grows?' => 'Open India by state and choose yours. Local crops found in few other places come first.',
    'Can I search in Hindi?' => 'Yes. Type the name in Hindi, or in English letters, such as bajra or bhindi.',
    'Why is some information missing for a plant?' => 'Rare plants are poorly recorded. We show only what we have, and leave out the rest.',
    'Are the months right for my village?' => 'They are general windows for India. Rain, height and variety change them, so check with your local Krishi Vigyan Kendra.',
];
if (shop_ready()) {
    $questions += [
        'Do I need an account?' => 'Only to order from the fertilizer shop. Everything else is open.',
        'How do I order fertilizer?' => 'Sign in, open the fertilizer shop and choose Add to cart. Then open your cart, go to checkout and enter your address.',
        'How do I pay?' => 'In cash, when your order arrives.',
        'Where can I see my orders?' => 'Open My account. Each order shows whether it is placed, confirmed or delivered.',
        'I had an account on the old website. Why can’t I sign in?' => 'Old accounts need a new password. Contact us and we will set one with you.',
    ];
}
?>
<main class="wrap narrow">
  <header class="page-head"><h1>Help</h1></header>
  <div class="questions"><?php foreach ($questions as $question => $answer): ?><details><summary><?= h($question) ?></summary><p><?= h($answer) ?></p></details><?php endforeach; ?></div>
  <p>Still stuck? <a href="<?= h(url('contact_us.php')) ?>">Contact us</a>.</p>
</main>
<?php page_end();
