<?php

$pdo = new PDO('mysql:dbname=courses;host=mysql;charset=UTF8', 'user', 'pwd');
$sql = "SELECT * FROM product";
$request = $pdo->prepare($sql);
$request->execute();
$products = $request->fetchAll(PDO::FETCH_ASSOC);
$request->closeCursor();

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste de courses</title>
</head>
<body>
    <h1>Liste de courses :</h1>
        <form action="/src/add.php" method="post">
            <label for="product">Produit : </label>
            <input type="text" name="item" id="product" required>
            <input type="submit" value="Ajouter">
        </form>
    
    <ul>
        
        <?php foreach ($products as $product) { ?>
            
            <li>
                <?= htmlspecialchars($product['name']) ?>
                <a href="/src/delete.php?id=<?= $product['id'] ?>">❌</a>      
                <a href="/src/update.php?id=<?= $product['id'] ?>">✏️</a>
            </li>

        <?php } ?>

    </ul>
</body>
</html>