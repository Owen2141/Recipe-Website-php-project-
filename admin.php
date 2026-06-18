<?php
include 'includes/auth_check.php';
include 'includes/config.php';
include 'includes/header.php';

$conn = db_connect();

if($_SESSION['role'] != 'admin'){
    echo "Access denied";
    exit();
}

$sql = "SELECT recipes.*, users.username
        FROM recipes
        JOIN users ON recipes.user_id = users.id";

$result = mysqli_query($conn, $sql);
?>

<h2>Admin Panel</h2>

<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>User</th>
        <th>Action</th>
    </tr>

    <?php while($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['title']; ?></td>
        <td><?php echo $row['username']; ?></td>
        <td>
            <a href="delete_recipe.php?id=<?php echo $row['id']; ?>"
            class="btn btn-danger btn-sm">
            Delete
            </a>
        </td>
    </tr>
    <?php } ?>
</table>

<?php include 'includes/footer.php'; ?>