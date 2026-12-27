<?php
require __DIR__ . '/../includes/bootstrap.php';
page_start('About us');
?>
<main class="wrap narrow prose">
  <header class="page-head"><h1>About us</h1><p class="lead">Online Farm is a free library of the plants people farm, open to everyone.</p></header>
  <p>A new farmer has to learn which crops suit which season, what soil they need and which fertilizer to buy. That knowledge is often scattered. We put it in one place, in plain words, and open to everyone.</p>
  <p>The library covers <?= number_format(count(all_plants())) ?> plants. It goes from rice and wheat to crops grown in a few villages, such as raishan in the Khasi hills and browntop millet in Karnataka. No list can hold every plant that people grow. If yours is missing, <a href="<?= h(url('contact_us.php')) ?>">tell us its name and place</a>.</p>
  <h2 id="photos">Sources and photos</h2>
  <p>Growing conditions come from <a href="https://www.fao.org/land-water/resources/tools/databases/ecocrop/en">ECOCROP</a>, a database by the Food and Agriculture Organization of the United Nations (FAO). FAO stopped updating it around 2015, and does not endorse this website.</p>
  <p>States, seasons and notes for Indian crops were written for this site as general guidance. Check them with your local Krishi Vigyan Kendra.</p>
  <p>The map of India is adapted from <a href="https://www.npmjs.com/package/@react-map/india">@react-map/india</a> (MIT licence). Its borders are approximate.</p>
  <p>Most plant photos and introductions load from <a href="https://en.wikipedia.org">Wikipedia</a> and Wikimedia Commons. Each plant page links to its photo’s author and licence.</p>
  <p>These photos are from <a href="https://unsplash.com/license">Unsplash</a>:</p>
  <ul class="credits"><?php foreach (PHOTOS as $slug => $x): ?><li><a href="<?= h($x['page']) ?>"><?= h(PLANTS[$slug]['name'] ?? 'Green field') ?></a> by <?= h($x['by']) ?></li><?php endforeach; ?></ul>
</main>
<?php page_end();
