<?php
$recipes = json_decode(file_get_contents('recipes.json'), true);
$page = $_GET['recipe'] ?? null;
$r = $recipes[$page] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $r['name'] ?? "Recipe Not Found" ?></title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<?php if($r): ?>
<header>
  <h1>🍳 <?= $r['name'] ?></h1>
  <a href="index.php" class="back">← Back to Recipe Station</a>
</header>

<section class="ingredients">
  <h2>Ingredients</h2>
  <ul>
    <?php foreach($r['ingredients'] as $ing) echo "<li>$ing</li>"; ?>
  </ul>
</section>

<section class="steps">
  <h2>Steps</h2>
  <ol>
    <?php foreach($r['steps'] as $step) echo "<li class='fade-step'>$step</li>"; ?>
  </ol>
</section>

<script src="script.js"></script>
<?php else: ?>
<p>Sorry, this recipe does not exist.</p>
<a href="index.php" class="back">← Back</a>
<?php endif; ?>
</body>
</html>