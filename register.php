<?php
include 'includes/config.php';

$conn = db_connect();

$message = "";
$errors = [];

if(isset($_POST['register'])) {

    $name     = trim($_POST['name']);
    $surname  = trim($_POST['surname']);
    $email    = trim($_POST['email']);
    $mobile   = trim($_POST['mobile']);
    $password = trim($_POST['password']);

    // empty() checks
    if(empty($name))     $errors[] = "Name is required.";
    if(empty($surname))  $errors[] = "Surname is required.";
    if(empty($email))    $errors[] = "Email is required.";
    if(empty($password)) $errors[] = "Password is required.";

    if(empty($errors)) {

        // password_hash()
        $hash = password_hash($password, PASSWORD_DEFAULT);

        // mysqli_prepare()
        $stmt = mysqli_prepare($conn,
            "INSERT INTO users (name, surname, email, mobile, password)
             VALUES (?, ?, ?, ?, ?)"
        );

        // mysqli_stmt_bind_param()
        mysqli_stmt_bind_param($stmt, "sssss", $name, $surname, $email, $mobile, $hash);

        // mysqli_stmt_execute()
        if(mysqli_stmt_execute($stmt)) {
            $message = "Registered successfully! You can now log in.";
        } else {
            $errors[] = "Email already exists or something went wrong.";
        }
    }
}
?>

<?php include 'includes/header.php'; ?>

<style>
    .register-wrap {
        max-width: 500px;
        margin: 40px auto;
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

    .form-control {
        border: 1.5px solid #e0d8d0;
        border-radius: 4px;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.92rem;
        background: #faf8f5;
        color: #1a1a1a;
    }

    .form-control:focus {
        border-color: #c0392b;
        box-shadow: 0 0 0 3px rgba(192,57,43,0.1);
        background: #fff;
    }

    .form-control.is-invalid {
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

    .login-link {
        text-align: center;
        margin-top: 20px;
        font-size: 0.9rem;
        color: #888;
    }

    .login-link a {
        color: #c0392b;
        font-weight: 500;
        text-decoration: none;
    }

    .login-link a:hover {
        text-decoration: underline;
    }
</style>

<div class="register-wrap">

    <div class="page-header">
        <h1>Create Account</h1>
        <p>Join ForkIt and start sharing recipes</p>
    </div>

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

    <?php if(!empty($message)) { ?>
        <div class="alert alert-success mb-4"><?php echo $message; ?></div>
    <?php } ?>

    <div class="form-card">
        <form method="POST" enctype="multipart/form-data" id="registerForm" novalidate>

            <div class="mb-3">
                <label class="form-label">Name *</label>
                <input type="text"
                       name="name"
                       id="name"
                       class="form-control"
                       placeholder="John"
                       value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                <div class="invalid-feedback" id="name-error"></div>
            </div>

            <div class="mb-3">
                <label class="form-label">Surname *</label>
                <input type="text"
                       name="surname"
                       id="surname"
                       class="form-control"
                       placeholder="Doe"
                       value="<?php echo isset($_POST['surname']) ? htmlspecialchars($_POST['surname']) : ''; ?>">
                <div class="invalid-feedback" id="surname-error"></div>
            </div>

            <div class="mb-3">
                <label class="form-label">Email *</label>
                <input type="email"
                       name="email"
                       id="email"
                       class="form-control"
                       placeholder="john@example.com"
                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                <div class="invalid-feedback" id="email-error"></div>
            </div>

            <div class="mb-3">
                <label class="form-label">Mobile</label>
                <input type="text"
                       name="mobile"
                       id="mobile"
                       class="form-control"
                       placeholder="+356 9999 9999"
                       value="<?php echo isset($_POST['mobile']) ? htmlspecialchars($_POST['mobile']) : ''; ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Password *</label>
                <input type="password"
                       name="password"
                       id="password"
                       class="form-control"
                       placeholder="Min. 6 characters">
                <div class="invalid-feedback" id="password-error"></div>
            </div>

            <div class="mb-4">
                <label class="form-label">Profile Photo</label>
                <input type="file"
                       name="profile_image"
                       id="profile_image"
                       class="form-control"
                       accept="image/*">
            </div>

            <button type="submit" name="register" class="btn-submit">
                Create Account
            </button>

        </form>
    </div>

    <div class="login-link">
        Already have an account? <a href="login.php">Log in</a>
    </div>

</div>

<!-- Client-side validation -->
<script>
document.getElementById('registerForm').addEventListener('submit', function(e) {

    let valid = true;

    // Clear previous errors
    document.querySelectorAll('.form-control').forEach(el => {
        el.classList.remove('is-invalid');
    });
    document.querySelectorAll('.invalid-feedback').forEach(el => {
        el.textContent = '';
    });

    const name = document.getElementById('name');
    if(name.value.trim() === '') {
        name.classList.add('is-invalid');
        document.getElementById('name-error').textContent = 'Name is required.';
        valid = false;
    }

    const surname = document.getElementById('surname');
    if(surname.value.trim() === '') {
        surname.classList.add('is-invalid');
        document.getElementById('surname-error').textContent = 'Surname is required.';
        valid = false;
    }

    const email = document.getElementById('email');
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if(email.value.trim() === '') {
        email.classList.add('is-invalid');
        document.getElementById('email-error').textContent = 'Email is required.';
        valid = false;
    } else if(!emailPattern.test(email.value.trim())) {
        email.classList.add('is-invalid');
        document.getElementById('email-error').textContent = 'Please enter a valid email.';
        valid = false;
    }

    const password = document.getElementById('password');
    if(password.value.trim() === '') {
        password.classList.add('is-invalid');
        document.getElementById('password-error').textContent = 'Password is required.';
        valid = false;
    } else if(password.value.length < 6) {
        password.classList.add('is-invalid');
        document.getElementById('password-error').textContent = 'Password must be at least 6 characters.';
        valid = false;
    }

    if(!valid) {
        e.preventDefault();
        document.querySelector('.is-invalid').scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
});
</script>

<?php include 'includes/footer.php'; ?>