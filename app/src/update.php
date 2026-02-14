<?php

    if (!isset($_GET['id'])) {
    header("location:/index.php");
    exit;
    }

    $id = $_GET['id'];

    $pdo = new PDO('mysql:dbname=courses;host=mysql;charset=UTF8', 'user', 'pwd');
    $sql = "SELECT * FROM product WHERE id = :id";
    $request = $pdo->prepare($sql);
    $request->execute(['id' => $id]);
    $product = $request->fetch(PDO::FETCH_ASSOC);
    $request->closeCursor();
    
    if(!empty($_POST)) {
    $name = $_POST['item'];

    $sql = "UPDATE product SET name = :name WHERE id=:id";
    $request = $pdo->prepare($sql);
    $request->execute([
            'id' => $id,
            'name' => $name,
        ]);
        $request->closeCursor();

        header("location:/index.php");
        exit;
    }
    
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier</title>
</head>
<body>
    <h1>Modifier le produit</h1>
    <form action="update.php?id=<?= $id ?>" method="post">             
        <label for="product">Produit : </label>
        <input type="text" name="item" value="<?= $product['name'] ?>">
        <input type="submit" value="Modifier">
    </form>
    <a href="../index.php">Retour à l'accueil</a>
</body>
</html>