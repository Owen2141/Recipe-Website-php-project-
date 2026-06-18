<?php
include 'includes/auth_check.php';
include 'includes/config.php';

$conn = db_connect();

if(isset($_POST['submit_comment'])) {

    $recipe_id = $_POST['recipe_id'];
    $comment = $_POST['comment'];
    $user_id = $_SESSION['user_id'];

    if(!empty($comment)) {

        $sql = "INSERT INTO comments (recipe_id, user_id, comment)
                VALUES ('$recipe_id', '$user_id', '$comment')";

        mysqli_query($conn, $sql);
    }

    header("Location: recipe.php?id=$recipe_id");
    exit();
}
?>