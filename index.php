<?php
include 'includes/auth_check.php';
include 'includes/config.php';
$conn = db_connect();
include 'includes/header.php';

// Get all categories for the filter
$cat_result = mysqli_query($conn, "SELECT * FROM categories");

// Build search/filter query
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category = isset($_GET['category']) ? (int)$_GET['category'] : 0;

$sql = "SELECT recipes.*, users.name AS username, categories.name AS category_name
        FROM recipes
        LEFT JOIN users ON recipes.user_id = users.id
        LEFT JOIN categories ON recipes.category_id = categories.category_id
        WHERE 1=1";

if(!empty($search)) {
    $search_safe = mysqli_real_escape_string($conn, $search);
    $sql .= " AND recipes.title LIKE '%$search_safe%'";
}

if($category > 0) {
    $sql .= " AND recipes.category_id = $category";
}

$sql .= " ORDER BY recipes.created_at DESC";

$result = mysqli_query($conn, $sql);
$total = mysqli_num_rows($result);
?>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@300;400;500&display=swap');

    body {
        background-color: #f5f0eb;
        font-family: 'DM Sans', sans-serif;
    }

    .page-header {
        border-left: 5px solid #c0392b;
        padding-left: 20px;
        margin-bottom: 30px;
    }

    .page-header h1 {
        font-family: 'Playfair Display', serif;
        font-size: 2.4rem;
        color: #1a1a1a;
        margin: 0;
    }

    .page-header p {
        color: #888;
        font-size: 0.9rem;
        font-weight: 300;
        margin: 4px 0 0;
    }

    .search-bar-wrap {
        background: #fff;
        border-radius: 6px;
        padding: 20px 24px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        margin-bottom: 28px;
    }

    .search-bar-wrap .form-control,
    .search-bar-wrap .form-select {
        border: 1.5px solid #e0d8d0;
        border-radius: 4px;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.92rem;
        background: #faf8f5;
        color: #1a1a1a;
    }

    .search-bar-wrap .form-control:focus,
    .search-bar-wrap .form-select:focus {
        border-color: #c0392b;
        box-shadow: 0 0 0 3px rgba(192,57,43,0.1);
        background: #fff;
    }

    .btn-search {
        background: #c0392b;
        color: #fff;
        border: none;
        border-radius: 4px;
        font-family: 'DM Sans', sans-serif;
        font-weight: 500;
        padding: 10px 24px;
        transition: background 0.2s;
    }

    .btn-search:hover {
        background: #a93226;
        color: #fff;
    }

    .btn-clear {
        background: #1a1a1a;
        color: #fff;
        border: none;
        border-radius: 4px;
        font-family: 'DM Sans', sans-serif;
        font-weight: 500;
        padding: 10px 18px;
        text-decoration: none;
        transition: background 0.2s;
        display: inline-block;
    }

    .btn-clear:hover {
        background: #333;
        color: #fff;
        text-decoration: none;
    }

    .cat-pills {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 14px;
    }

    .cat-pill {
        text-decoration: none;
        padding: 5px 14px;
        border-radius: 20px;
        font-size: 0.82rem;
        font-weight: 500;
        border: 1.5px solid #e0d8d0;
        color: #555;
        background: #faf8f5;
        transition: all 0.15s;
    }

    .cat-pill:hover {
        border-color: #c0392b;
        color: #c0392b;
        text-decoration: none;
    }

    .cat-pill.active {
        background: #c0392b;
        border-color: #c0392b;
        color: #fff;
    }

    .results-info {
        font-size: 0.88rem;
        color: #999;
        margin-bottom: 16px;
    }

    .results-info span {
        color: #1a1a1a;
        font-weight: 500;
    }

    .recipe-card {
        background: #fff;
        border-radius: 6px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .recipe-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 28px rgba(0,0,0,0.12);
    }

    .recipe-card img {
        width: 100%;
        height: 190px;
        object-fit: cover;
    }

    .recipe-card .no-img {
        width: 100%;
        height: 190px;
        background: #f0ebe4;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3rem;
    }

    .recipe-card-body {
        padding: 16px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .recipe-card-body h5 {
        font-family: 'Playfair Display', serif;
        font-size: 1.1rem;
        color: #1a1a1a;
        margin: 0 0 6px;
    }

    .recipe-meta {
        font-size: 0.8rem;
        color: #aaa;
        margin-bottom: 12px;
        flex: 1;
    }

    .recipe-meta .cat-badge {
        background: #fdecea;
        color: #c0392b;
        padding: 2px 8px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 500;
        margin-right: 6px;
    }

    .recipe-card-body .btn-view {
        background: #1a1a1a;
        color: #fff;
        border: none;
        border-radius: 4px;
        padding: 8px 16px;
        font-size: 0.85rem;
        font-family: 'DM Sans', sans-serif;
        font-weight: 500;
        text-decoration: none;
        text-align: center;
        transition: background 0.2s;
        display: block;
    }

    .recipe-card-body .btn-view:hover {
        background: #c0392b;
        color: #fff;
        text-decoration: none;
    }

    .empty-state {
        background: #fff;
        border-radius: 6px;
        padding: 60px 40px;
        text-align: center;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    }

    .empty-state .emoji { font-size: 3rem; }
    .empty-state h5 {
        font-family: 'Playfair Display', serif;
        margin: 14px 0 6px;
        color: #1a1a1a;
    }
    .empty-state p { color: #aaa; font-size: 0.9rem; }
</style>

<div class="page-header">
    <h1>All Recipes</h1>
    <p>Discover something delicious to cook today</p>
</div>

<div class="search-bar-wrap">
    <form method="GET" action="index.php">
        <div class="row g-2 align-items-center">
            <div class="col-md-6">
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="🔍  Search recipes..."
                       value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div class="col-md-3">
                <select name="category" class="form-select">
                    <option value="0">All Categories</option>
                    <?php
                    mysqli_data_seek($cat_result, 0);
                    while($cat = mysqli_fetch_assoc($cat_result)) {
                        $selected = ($category == $cat['category_id']) ? 'selected' : '';
                        echo "<option value='{$cat['category_id']}' $selected>{$cat['name']}</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn-search w-100">Search</button>
                <?php if(!empty($search) || $category > 0) { ?>
                    <a href="index.php" class="btn-clear">Clear</a>
                <?php } ?>
            </div>
        </div>
    </form>

    <div class="cat-pills">
        <a href="index.php" class="cat-pill <?php echo ($category == 0 && empty($search)) ? 'active' : ''; ?>">
            All
        </a>
        <?php
        mysqli_data_seek($cat_result, 0);
        while($cat = mysqli_fetch_assoc($cat_result)) {
            $active = ($category == $cat['category_id']) ? 'active' : '';
            echo "<a href='index.php?category={$cat['category_id']}' class='cat-pill $active'>{$cat['name']}</a>";
        }
        ?>
    </div>
</div>

<p class="results-info">
    Showing <span><?php echo $total; ?></span> recipe<?php echo $total != 1 ? 's' : ''; ?>
    <?php if(!empty($search)) echo " for <span>\"" . htmlspecialchars($search) . "\"</span>"; ?>
    <?php if($category > 0) {
        mysqli_data_seek($cat_result, 0);
        while($cat = mysqli_fetch_assoc($cat_result)) {
            if($cat['category_id'] == $category) echo " in <span>" . $cat['name'] . "</span>";
        }
    } ?>
</p>

<?php if($total > 0) { ?>
<div class="row row-cols-1 row-cols-md-3 g-4">
    <?php while($row = mysqli_fetch_assoc($result)) { ?>
    <div class="col">
        <div class="recipe-card">
            <?php if(!empty($row['image'])) { ?>
                <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
            <?php } else { ?>
                <div class="no-img">🍴</div>
            <?php } ?>
            <div class="recipe-card-body">
                <h5><?php echo htmlspecialchars($row['title']); ?></h5>
                <div class="recipe-meta">
                    <?php if(!empty($row['category_name'])) { ?>
                        <span class="cat-badge"><?php echo htmlspecialchars($row['category_name']); ?></span>
                    <?php } ?>
                    By <?php echo htmlspecialchars($row['username']); ?>
                </div>
                <a href="recipe.php?id=<?php echo $row['id']; ?>" class="btn-view">View Recipe</a>
            </div>
        </div>
    </div>
    <?php } ?>
</div>

<?php } else { ?>
<div class="empty-state">
    <div class="emoji">🍳</div>
    <h5>No recipes found</h5>
    <p>Try a different search term or category.</p>
    <a href="add_recipe.php" class="btn-search" style="display:inline-block; padding: 10px 24px; text-decoration:none;">
        Add the first one
    </a>
</div>
<?php } ?>

<?php include 'includes/footer.php'; ?>