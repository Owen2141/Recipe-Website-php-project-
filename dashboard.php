<?php
include 'includes/auth_check.php';
include 'includes/config.php';

$conn = db_connect();

$user_id = $_SESSION['user_id'];

// Get user's recipe count
$recipe_count_result = mysqli_query($conn, "SELECT COUNT(*) as total FROM recipes WHERE user_id = $user_id");
$recipe_count = mysqli_fetch_assoc($recipe_count_result)['total'];

// Get user's comment count
$comment_count_result = mysqli_query($conn, "SELECT COUNT(*) as total FROM comments WHERE user_id = $user_id");
$comment_count = mysqli_fetch_assoc($comment_count_result)['total'];

// Get user's recent recipes
$recent_result = mysqli_query($conn, "SELECT * FROM recipes WHERE user_id = $user_id ORDER BY created_at DESC LIMIT 3");

include 'includes/header.php';
?>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@300;400;500&display=swap');

    body {
        background-color: #f5f0eb;
        font-family: 'DM Sans', sans-serif;
    }

    .dash-wrapper {
        max-width: 960px;
        margin: 0 auto;
        padding: 40px 20px;
    }

    .dash-header {
        border-left: 5px solid #c0392b;
        padding-left: 20px;
        margin-bottom: 40px;
    }

    .dash-header h1 {
        font-family: 'Playfair Display', serif;
        font-size: 2.6rem;
        color: #1a1a1a;
        margin: 0;
    }

    .dash-header p {
        color: #888;
        font-size: 0.95rem;
        margin: 4px 0 0;
        font-weight: 300;
    }

    /* Stat cards */
    .stat-card {
        background: #fff;
        border-radius: 4px;
        padding: 28px 24px;
        display: flex;
        align-items: center;
        gap: 20px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    }

    .stat-icon {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        flex-shrink: 0;
    }

    .stat-icon.red   { background: #fdecea; }
    .stat-icon.green { background: #eaf7f0; }
    .stat-icon.blue  { background: #eaf0fd; }

    .stat-num {
        font-family: 'Playfair Display', serif;
        font-size: 2rem;
        color: #1a1a1a;
        line-height: 1;
    }

    .stat-label {
        font-size: 0.82rem;
        color: #999;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        margin-top: 4px;
    }

    /* Quick actions */
    .section-title {
        font-family: 'Playfair Display', serif;
        font-size: 1.3rem;
        color: #1a1a1a;
        margin-bottom: 16px;
        padding-bottom: 8px;
        border-bottom: 1px solid #e0d8d0;
    }

    .action-btn {
        display: flex;
        align-items: center;
        gap: 12px;
        background: #fff;
        border: none;
        border-radius: 4px;
        padding: 16px 20px;
        text-decoration: none;
        color: #1a1a1a;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.95rem;
        font-weight: 500;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        transition: all 0.2s ease;
        width: 100%;
        margin-bottom: 10px;
    }

    .action-btn:hover {
        background: #1a1a1a;
        color: #fff;
        transform: translateX(4px);
        text-decoration: none;
    }

    .action-btn .icon {
        width: 32px;
        height: 32px;
        border-radius: 4px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
    }

    .action-btn.add-recipe .icon  { background: #fdecea; }
    .action-btn.browse .icon      { background: #eaf0fd; }
    .action-btn.admin-link .icon  { background: #fff8e1; }

    /* Recipe cards */
    .recipe-card {
        background: #fff;
        border-radius: 4px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        height: 100%;
    }

    .recipe-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    }

    .recipe-card img {
        width: 100%;
        height: 140px;
        object-fit: cover;
    }

    .recipe-card .no-img {
        width: 100%;
        height: 140px;
        background: #f0ebe4;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
    }

    .recipe-card-body {
        padding: 14px 16px;
    }

    .recipe-card-body h6 {
        font-family: 'Playfair Display', serif;
        font-size: 1rem;
        margin: 0 0 10px;
        color: #1a1a1a;
    }

    .recipe-card-body .btn-group a {
        font-size: 0.78rem;
        padding: 4px 10px;
    }

    .empty-state {
        background: #fff;
        border-radius: 4px;
        padding: 40px;
        text-align: center;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    }

    .empty-state .emoji { font-size: 2.5rem; }
    .empty-state p { color: #999; margin: 10px 0 16px; }
</style>

<div class="dash-wrapper">

    <!-- Header -->
    <div class="dash-header">
        <h1>Welcome back, <?php echo htmlspecialchars($_SESSION['name']); ?></h1>
        <p><?php echo date('l, F j, Y'); ?></p>
    </div>

    <!-- Stats Row -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon red">🍽️</div>
                <div>
                    <div class="stat-num"><?php echo $recipe_count; ?></div>
                    <div class="stat-label">Recipes Posted</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon green">💬</div>
                <div>
                    <div class="stat-num"><?php echo $comment_count; ?></div>
                    <div class="stat-label">Comments Made</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon blue">👤</div>
                <div>
                    <div class="stat-num"><?php echo ucfirst($_SESSION['role']); ?></div>
                    <div class="stat-label">Account Role</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">

        <!-- Quick Actions -->
        <div class="col-md-4">
            <div class="section-title">Quick Actions</div>

            <a href="add_recipe.php" class="action-btn add-recipe">
                <div class="icon">➕</div>
                Add New Recipe
            </a>

            <a href="index.php" class="action-btn browse">
                <div class="icon">🔍</div>
                Browse All Recipes
            </a>

            <?php if($_SESSION['role'] == 'admin') { ?>
            <a href="admin.php" class="action-btn admin-link">
                <div class="icon">⚙️</div>
                Admin Panel
            </a>
            <?php } ?>

        </div>

        <!-- Recent Recipes -->
        <div class="col-md-8">
            <div class="section-title">Your Recent Recipes</div>

            <?php if(mysqli_num_rows($recent_result) > 0) { ?>
            <div class="row g-3">
                <?php while($row = mysqli_fetch_assoc($recent_result)) { ?>
                <div class="col-sm-4">
                    <div class="recipe-card">
                        <?php if(!empty($row['image'])) { ?>
                            <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" alt="recipe">
                        <?php } else { ?>
                            <div class="no-img">🍴</div>
                        <?php } ?>
                        <div class="recipe-card-body">
                            <h6><?php echo htmlspecialchars($row['title']); ?></h6>
                            <div class="btn-group">
                                <a href="recipe.php?id=<?php echo $row['id']; ?>" class="btn btn-dark btn-sm">View</a>
                                <a href="edit_recipe.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="delete_recipe.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm"
                                   onclick="return confirm('Delete this recipe?')">Del</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
            <?php } else { ?>
            <div class="empty-state">
                <div class="emoji">🍳</div>
                <p>You haven't posted any recipes yet.</p>
                <a href="add_recipe.php" class="btn btn-dark btn-sm">Post your first recipe</a>
            </div>
            <?php } ?>

        </div>

    </div>
</div>

<?php include 'includes/footer.php'; ?>