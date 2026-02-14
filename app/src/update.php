<?php
    session_start();

    if (!isset($_GET['id'])) {
    header("location:/index.php");
    exit;
    }

    if (empty($session['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    $id = $_GET['id'];

    $pdo = new PDO('mysql:dbname=courses;host=mysql;charset=UTF8', 'user', 'pwd');
    $sql = "SELECT * FROM product WHERE id = :id";
    $request = $pdo->prepare($sql);
    $request->execute(['id' => $id]);
    $product = $request->fetch(PDO::FETCH_ASSOC);
    $request->closeCursor();
    
    if(!empty($_POST)) {

        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("Erreur CSRF");
    }

    $name = $_POST['item'];

    if (!empty($name)) {
        $sql = "UPDATE product SET name = :name WHERE id=:id";
        $request = $pdo->prepare($sql);
        $request->execute([
            'id' => $id,
            'name' => $name,
        ]);
        $request->closeCursor();
    }

        header("location:/index.php");
        exit;
    }
    
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/css/style.css">
    <title>Modifier</title>
</head>
<body>
    <h1>Modifier le produit</h1>
    <form action="update.php?id=<?= $id ?>" method="post">
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">                     
        <label for="product">Produit : </label>
        <input type="text" name="item" value="<?= $product['name'] ?>">
        <input type="submit" value="Modifier">
    </form>
    <a href="../index.php">Retour à l'accueil</a>
</body>
</html>