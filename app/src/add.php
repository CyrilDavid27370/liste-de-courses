<?php
  session_start();


  if(!empty($_POST)) {
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("Erreur CSRF");
    }

    $name = trim($_POST['item']);
    
    if (!empty ($name)) {
    $pdo = new PDO('mysql:dbname=courses;host=mysql;charset=UTF8', 'user', 'pwd');
    $sql = "INSERT INTO product(name) VALUES (:name)";
    $request = $pdo->prepare($sql);
    $request->execute(['name' => $name]);
    $request->closeCursor();
  }

  header("location:/index.php");
  exit;
}

?>