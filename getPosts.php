<?php
// print_r($_POST);
$title = $_POST["title"];
$content = $_POST["content"];

try {
$pdo = new PDO("mysql:host=localhost;dbname=TestAjax", 'root', '');
$sql = 'INSERT INTO posts (title, content) VALUES (:title, :content)';
$statement = $pdo->prepare($sql);
$statement->execute([
    ':title'=> $title,
    ':content'=> $content
]);
} catch (PDOException $exception) {
    die('Error: ' .  $exception->getMessage());
}
?>
