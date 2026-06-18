<?php
include 'includes/auth_check.php';
include 'includes/config.php';

$conn = db_connect();

$id = (int)$_GET['id'];

$sql = "SELECT * FROM recipes WHERE id = $id";
$result = mysqli_query($conn, $sql);
$recipe = mysqli_fetch_assoc($result);

$cat_result = mysqli_query($conn, "SELECT * FROM categories");

$errors = [];

if(isset($_POST['update'])) {

    $title       = trim($_POST['title']);
    $ingredients = trim($_POST['ingredients']);
    $steps       = trim($_POST['steps']);
    $category_id = trim($_POST['category_id']);

    if(empty($title))       $errors[] = "Recipe title is required.";
    if(empty($category_id)) $errors[] = "Please select a category.";
    if(empty($ingredients)) $errors[] = "Ingredients are required.";
    if(empty($steps))       $errors[] = "Preparation steps are required.";

    if(empty($errors)) {

        $title       = mysqli_real_escape_string($conn, $title);
        $ingredients = mysqli_real_escape_string($conn, $ingredients);
        $steps       = mysqli_real_escape_string($conn, $steps);
        $category_id = (int)$category_id;

        $update = "UPDATE recipes SET
                    title='$title',
                    ingredients='$ingredients',
                    steps='$steps',
                    category_id='$category_id'
                    WHERE id=$id";

        if(mysqli_query($conn, $update)) {
            header("Location: dashboard.php");
            exit();
        } else {
            $errors[] = "Something went wrong, please try again.";
        }
    }
}
?>

<?php include 'includes/header.php'; ?>

<style>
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

    .btn-submit:hover { background: #a93226; color: #fff; }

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

    .error-box p { margin: 0; font-size: 0.88rem; color: #a93226; font-weight: 500; }
    .error-box ul { margin: 8px 0 0 16px; padding: 0; }
    .error-box ul li { font-size: 0.87rem; color: #a93226; margin-bottom: 3px; }

    .just-validate-error-label {
        color: #c0392b;
        font-size: 0.82rem;
        margin-top: 4px;
        display: block;
    }
</style>

<div class="form-wrap">

    <div class="page-header">
        <h1>Edit Recipe</h1>
        <p>Update your recipe details</p>
    </div>

    <?php if(!empty($errors)) { ?>
        <div class="error-box">
            <p>Please fix the following:</p>
            <ul>
                <?php foreach($errors as $error) { ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                <?php } ?>
            </ul>
        </div>
    <?php } ?>

    <div class="form-card">
        <form method="POST" id="editRecipeForm" novalidate>

            <p class="section-label">Basic Info</p>

            <div class="mb-3">
                <label class="form-label">Recipe Title *</label>
                <input type="text" name="title" id="title" class="form-control"
                       value="<?php echo htmlspecialchars($recipe['title']); ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Category *</label>
                <select name="category_id" id="category_id" class="form-select">
                    <option value="">— Select a category —</option>
                    <?php while($cat = mysqli_fetch_assoc($cat_result)) { ?>
                        <option value="<?php echo $cat['category_id']; ?>"
                            <?php echo ($recipe['category_id'] == $cat['category_id']) ? 'selected' : ''; ?>>
                            <?php echo $cat['name']; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <hr class="divider">
            <p class="section-label">Ingredients</p>

            <div class="mb-3">
                <label class="form-label">One ingredient per line *</label>
                <textarea name="ingredients" id="ingredients"
                          class="form-control" rows="6"><?php echo htmlspecialchars($recipe['ingredients']); ?></textarea>
            </div>

            <hr class="divider">
            <p class="section-label">Preparation Steps</p>

            <div class="mb-3">
                <label class="form-label">One step per line *</label>
                <textarea name="steps" id="steps"
                          class="form-control" rows="6"><?php echo htmlspecialchars($recipe['steps']); ?></textarea>
            </div>

            <button type="submit" name="update" class="btn-submit">
                Save Changes
            </button>

        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/just-validate@4.3.0/dist/just-validate.production.min.js"></script>
<script>
const editValidation = new JustValidate('#editRecipeForm', {
    errorFieldCssClass: 'is-invalid',
});

editValidation
    .addField('#title', [
        { rule: 'required', errorMessage: 'Recipe title is required.' }
    ])
    .addField('#category_id', [
        { rule: 'required', errorMessage: 'Please select a category.' }
    ])
    .addField('#ingredients', [
        { rule: 'required', errorMessage: 'Ingredients are required.' }
    ])
    .addField('#steps', [
        { rule: 'required', errorMessage: 'Preparation steps are required.' }
    ]);
</script>

<?php include 'includes/footer.php'; ?>