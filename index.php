<?php
$cities = [
  "london" => [
    "title" => "London",
    "content" => "
      <p>London is the capital of England, a city that blends deep history with modern culture.</p>
      <p>It is known for its landmarks like Big Ben, the London Eye, and the River Thames.</p>
    "
  ],
  "paris" => [
    "title" => "Paris",
    "content" => "
      <p>Paris, the capital of France, is celebrated for its art, fashion, and gastronomy.</p>
      <p>Its elegant boulevards and the Eiffel Tower make it one of the most visited cities in the world.</p>
    "
  ],
  "tokyo" => [
    "title" => "Tokyo",
    "content" => "
      <p>Tokyo is the bustling capital of Japan, a mix of futuristic innovation and rich tradition.</p>
      <p>From Shibuya Crossing to peaceful temples, Tokyo is a city of contrasts and charm.</p>
    "
  ]
];

$selected = $_GET['city'] ?? "london";
$currentCity = $cities[$selected] ?? $cities["london"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $currentCity['title'] ?> - Modern Cities</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
  <h1> Cities</h1>
</header>

<section>
  <nav>
    <ul>
      <li><a href="index.php?city=london" class="<?= $selected == 'london' ? 'active' : '' ?>">London</a></li>
      <li><a href="index.php?city=paris" class="<?= $selected == 'paris' ? 'active' : '' ?>">Paris</a></li>
      <li><a href="index.php?city=tokyo" class="<?= $selected == 'tokyo' ? 'active' : '' ?>">Tokyo</a></li>
    </ul>
  </nav>

  <article>
    <h2><?= $currentCity['title'] ?></h2>
    <?= $currentCity['content'] ?>
  </article>
</section>

<footer>
  <p>&copy; <?= date("Y") ?> Modern Cities</p>
</footer>

</body>
</html>
