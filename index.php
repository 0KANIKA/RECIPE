<?php
$recipes = json_decode(file_get_contents('recipes.json'), true);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Recipe Station</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <h1>🍳 Recipe Station</h1>
  <p>Click a recipe to see it come alive!</p>
</header>
<section class="about">
  <h2>About Recipe Station</h2>
  <p>Welcome to Recipe Station!   
  Explore a variety of recipes from breakfast to desserts,  
  all in one interactive hub. Click on any recipe card to view ingredients and step-by-step instructions with smooth animations.  
  Happy cooking!</p>
</section>
<section class="recipe-grid">
  <?php foreach($recipes as $key => $r): ?>
    <a href="recipe.php?recipe=<?= $key ?>" class="recipe-card">
      <img src="<?= $r['image'] ?>" alt="<?= $r['name'] ?>">
      <h2><?= $r['name'] ?></h2>
      <p><?= $r['description'] ?></p>
    </a>
  <?php endforeach; ?>
</section>
<footer>
  <p>© 2026 Recipe Station. All rights reserved.</p>
  <p>Created with ❤️ by Kanika
    
  </p>
</footer>
</body>
</html>