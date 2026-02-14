<?php

if(!empty($_POST)) {
  $name = $_POST['item'];
  $pdo = new PDO('mysql:dbname=courses;host=mysql;charset=UTF8', 'user', 'pwd');
  $sql = "INSERT INTO product(name) VALUES (:name)";
  $request = $pdo->prepare($sql);
  $request->execute(['name' => $name]);
  $request->closeCursor();
  header("location:/index.php");
  exit;

}

?>