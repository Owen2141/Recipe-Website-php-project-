<?php
include 'includes/auth_check.php';
include 'includes/config.php';
include 'includes/header.php';

$conn = db_connect();

$id = $_GET['id'];

$sql = "SELECT recipes.*, users.name AS username
        FROM recipes
        JOIN users ON recipes.user_id = users.id
        WHERE recipes.id='$id'";

$result = mysqli_query($conn, $sql);
$recipe = mysqli_fetch_assoc($result);
?>

<h2><?php echo $recipe['title']; ?></h2>

<img src="uploads/<?php echo $recipe['image']; ?>"
     class="img-fluid rounded mb-4"
     style="max-width: 500px;">

<p><strong>By:</strong> <?php echo $recipe['username']; ?></p>

<h4>Ingredients</h4>

<ul>
<?php
$ingredients = array_filter(array_map('trim', explode("\n", $recipe['ingredients'])));
foreach($ingredients as $item){
    echo "<li>$item</li>";
}
?>
</ul>

<hr>

<h4>Preparation Steps</h4>
<ol>
<?php
$steps = array_filter(array_map('trim', explode("\n", $recipe['steps'])));
foreach($steps as $step){
    echo "<li>$step</li>";
}
?>
</ol>

<?php include 'includes/footer.php'; ?>
