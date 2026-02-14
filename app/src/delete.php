<?php

$id = $_GET['id'];

  $pdo = new PDO('mysql:dbname=courses;host=mysql;charset=UTF8', 'user', 'pwd');
  $sql = "DELETE FROM product WHERE id = :id";
  $request = $pdo->prepare($sql);
  $request->execute(['id' => $id]);
  $request->closeCursor();
  header("location:/index.php");
  exit;
?>
