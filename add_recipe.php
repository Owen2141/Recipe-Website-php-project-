<?php
include 'includes/auth_check.php';
include 'includes/config.php';

$conn = db_connect();

$errors = [];
$message = "";

// Get categories for dropdown
$cat_result = mysqli_query($conn, "SELECT * FROM categories");

if(isset($_POST['add_recipe'])) {

    $title       = trim($_POST['title']);
    $ingredients = trim($_POST['ingredients']);
    $steps       = trim($_POST['steps']);
    $category_id = trim($_POST['category_id']);

    // Server-side validation
    if(empty($title))       $errors[] = "Recipe title is required.";
    if(empty($category_id)) $errors[] = "Please select a category.";
    if(empty($ingredients)) $errors[] = "Ingredients are required.";
    if(empty($steps))       $errors[] = "Preparation steps are required.";

    if(empty($_FILES['image']['name'])) {
        $errors[] = "Please upload a photo.";
    } else {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if(!in_array($ext, $allowed)) {
            $errors[] = "Only JPG, PNG, GIF or WEBP images are allowed.";
        }
    }

    if(empty($errors)) {

        $user_id    = $_SESSION['user_id'];
        $image_name = $_FILES['image']['name'];
        $tmp_name   = $_FILES['image']['tmp_name'];

        move_uploaded_file($tmp_name, "uploads/" . $image_name);

        $title       = mysqli_real_escape_string($conn, $title);
        $ingredients = mysqli_real_escape_string($conn, $ingredients);
        $steps       = mysqli_real_escape_string($conn, $steps);
        $category_id = (int)$category_id;

        $sql = "INSERT INTO recipes (user_id, title, ingredients, steps, image, category_id)
                VALUES ('$user_id', '$title', '$ingredients', '$steps', '$image_name', '$category_id')";

        if(mysqli_query($conn, $sql)) {
            $message = "Recipe added successfully!";
        } else {
            $errors[] = "Something went wrong, please try again.";
        }
    }
}
?>

<?php include 'includes/header.php'; ?>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@300;400;500&display=swap');

    body {
        background-color: #f5f0eb;
        font-family: 'DM Sans', sans-serif;
    }

    .form-wrap {
        max-width: 680px;
        margin: 0 auto;
    }

    .page-header {
        border-left: 5px solid #c0392b;
        padding-left: 20px;
        margin-bottom: 30px;
    }

    .page-header h1 {
        font-family: 'Playfair Display', serif;
        font-size: 2.2rem;
        color: #1a1a1a;
        margin: 0;
    }

    .page-header p {
        color: #888;
        font-size: 0.9rem;
        font-weight: 300;
        margin: 4px 0 0;
    }

    .form-card {
        background: #fff;
        border-radius: 6px;
        padding: 32px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    }

    .form-label {
        font-weight: 500;
        font-size: 0.88rem;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #555;
        margin-bottom: 6px;
    }

    .form-control,
    .form-select {
        border: 1.5px solid #e0d8d0;
        border-radius: 4px;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.92rem;
        background: #faf8f5;
        color: #1a1a1a;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #c0392b;
        box-shadow: 0 0 0 3px rgba(192,57,43,0.1);
        background: #fff;
    }

    .form-control.is-invalid,
    .form-select.is-invalid {
        border-color: #c0392b;
    }

    .btn-submit {
        background: #c0392b;
        color: #fff;
        border: none;
        border-radius: 4px;
        font-family: 'DM Sans', sans-serif;
        font-weight: 500;
        padding: 12px 32px;
        font-size: 0.95rem;
        transition: background 0.2s;
        width: 100%;
    }

    .btn-submit:hover {
        background: #a93226;
        color: #fff;
    }

    .divider {
        border: none;
        border-top: 1px solid #e0d8d0;
        margin: 24px 0;
    }

    .section-label {
        font-family: 'Playfair Display', serif;
        font-size: 1.1rem;
        color: #1a1a1a;
        margin-bottom: 16px;
    }

    .error-box {
        background: #fdecea;
        border-left: 4px solid #c0392b;
        border-radius: 4px;
        padding: 14px 18px;
        margin-bottom: 24px;
    }

    .error-box p {
        margin: 0;
        font-size: 0.88rem;
        color: #a93226;
        font-weight: 500;
    }

    .error-box ul {
        margin: 8px 0 0 16px;
        padding: 0;
    }

    .error-box ul li {
        font-size: 0.87rem;
        color: #a93226;
        margin-bottom: 3px;
    }
</style>

<div class="form-wrap">

    <div class="page-header">
        <h1>Add a Recipe</h1>
        <p>Share your dish with the community</p>
    </div>

    <!-- Server-side errors -->
    <?php if(!empty($errors)) { ?>
        <div class="error-box">
            <p>Please fix the following:</p>
            <ul>
                <?php foreach($errors as $error) { ?>
                    <li><?php echo $error; ?></li>
                <?php } ?>
            </ul>
        </div>
    <?php } ?>

    <!-- Success message -->
    <?php if(!empty($message)) { ?>
        <div class="alert alert-success mb-4"><?php echo $message; ?></div>
    <?php } ?>

    <div class="form-card">
        <form method="POST" enctype="multipart/form-data" id="recipeForm" novalidate>

            <!-- Basic Info -->
            <p class="section-label">Basic Info</p>

            <div class="mb-3">
                <label class="form-label">Recipe Title *</label>
                <input type="text"
                       name="title"
                       id="title"
                       class="form-control"
                       placeholder="e.g. Creamy Garlic Pasta"
                       value="<?php echo isset($_POST['title']) ? htmlspecialchars($_POST['title']) : ''; ?>">
                <div class="invalid-feedback" id="title-error"></div>
            </div>

            <div class="mb-3">
                <label class="form-label">Category *</label>
                <select name="category_id" id="category_id" class="form-select">
                    <option value="">— Select a category —</option>
                    <?php while($cat = mysqli_fetch_assoc($cat_result)) { ?>
                        <option value="<?php echo $cat['category_id']; ?>"
                            <?php echo (isset($_POST['category_id']) && $_POST['category_id'] == $cat['category_id']) ? 'selected' : ''; ?>>
                            <?php echo $cat['name']; ?>
                        </option>
                    <?php } ?>
                </select>
                <div class="invalid-feedback" id="category-error"></div>
            </div>

            <div class="mb-3">
                <label class="form-label">Photo *</label>
                <input type="file"
                       name="image"
                       id="image"
                       class="form-control"
                       accept="image/*">
                <div class="invalid-feedback" id="image-error"></div>
            </div>

            <hr class="divider">

            <!-- Ingredients -->
            <p class="section-label">Ingredients</p>

            <div class="mb-3">
                <label class="form-label">One ingredient per line *</label>
                <textarea name="ingredients"
                          id="ingredients"
                          class="form-control"
                          rows="6"
                          placeholder="200g pasta&#10;3 cloves garlic&#10;100ml cream"><?php echo isset($_POST['ingredients']) ? htmlspecialchars($_POST['ingredients']) : ''; ?></textarea>
                <div class="invalid-feedback" id="ingredients-error"></div>
            </div>

            <hr class="divider">

            <!-- Steps -->
            <p class="section-label">Preparation Steps</p>

            <div class="mb-3">
                <label class="form-label">One step per line *</label>
                <textarea name="steps"
                          id="steps"
                          class="form-control"
                          rows="6"
                          placeholder="Boil the pasta until al dente&#10;Fry garlic in olive oil&#10;Add cream and stir"><?php echo isset($_POST['steps']) ? htmlspecialchars($_POST['steps']) : ''; ?></textarea>
                <div class="invalid-feedback" id="steps-error"></div>
            </div>

            <button type="submit" name="add_recipe" class="btn-submit">
                Post Recipe
            </button>

        </form>
    </div>
</div>

<!-- Client-side validation -->
<script>
document.getElementById('recipeForm').addEventListener('submit', function(e) {

    let valid = true;

    // Clear previous errors
    document.querySelectorAll('.form-control, .form-select').forEach(el => {
        el.classList.remove('is-invalid');
    });
    document.querySelectorAll('.invalid-feedback').forEach(el => {
        el.textContent = '';
    });

    // Title
    const title = document.getElementById('title');
    if(title.value.trim() === '') {
        title.classList.add('is-invalid');
        document.getElementById('title-error').textContent = 'Recipe title is required.';
        valid = false;
    }

    // Category
    const category = document.getElementById('category_id');
    if(category.value === '') {
        category.classList.add('is-invalid');
        document.getElementById('category-error').textContent = 'Please select a category.';
        valid = false;
    }

    // Image
    const image = document.getElementById('image');
    if(image.files.length === 0) {
        image.classList.add('is-invalid');
        document.getElementById('image-error').textContent = 'Please upload a photo.';
        valid = false;
    } else {
        const allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        const ext = image.files[0].name.split('.').pop().toLowerCase();
        if(!allowed.includes(ext)) {
            image.classList.add('is-invalid');
            document.getElementById('image-error').textContent = 'Only JPG, PNG, GIF or WEBP allowed.';
            valid = false;
        }
    }

    // Ingredients
    const ingredients = document.getElementById('ingredients');
    if(ingredients.value.trim() === '') {
        ingredients.classList.add('is-invalid');
        document.getElementById('ingredients-error').textContent = 'Ingredients are required.';
        valid = false;
    }

    // Steps
    const steps = document.getElementById('steps');
    if(steps.value.trim() === '') {
        steps.classList.add('is-invalid');
        document.getElementById('steps-error').textContent = 'Preparation steps are required.';
        valid = false;
    }

    if(!valid) {
        e.preventDefault();
        // Scroll to first error
        document.querySelector('.is-invalid').scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
});
</script>

<?php include 'includes/footer.php'; ?>