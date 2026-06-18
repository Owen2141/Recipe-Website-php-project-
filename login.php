<?php
session_start();

include 'includes/config.php';

$conn = db_connect();

$message = "";

if(isset($_POST['submit'])) {

    $login    = trim($_POST['login']);
    $password = trim($_POST['password']);

    if(empty($login) || empty($password)) {

        $message = "All fields are required";

    } else {

        $stmt = mysqli_prepare(
            $conn,
            "SELECT id, name, surname, email, mobile, password, profile_image, role
             FROM users
             WHERE email = ? OR mobile = ?"
        );

        mysqli_stmt_bind_param($stmt, "ss", $login, $login);

        mysqli_stmt_execute($stmt);

        mysqli_stmt_bind_result(
            $stmt,
            $id,
            $name,
            $surname,
            $email,
            $mobile,
            $hashed_password,
            $profile_image,
            $role
        );

        if(mysqli_stmt_fetch($stmt)) {

            if(password_verify($password, $hashed_password)) {

                session_regenerate_id(true);

                $_SESSION['user_id']       = $id;
                $_SESSION['name']          = $name;
                $_SESSION['role']          = $role;
                $_SESSION['profile_image'] = $profile_image;

                header("Location: index.php");
                exit();

            } else {

                $message = "Incorrect password";

            }

        } else {

            $message = "User not found";

        }

        mysqli_stmt_close($stmt);
    }
}
?>

<?php include 'includes/header.php'; ?>

<style>
    .login-wrap {
        max-width: 440px;
        margin: 60px auto;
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

    .register-link {
        text-align: center;
        margin-top: 20px;
        font-size: 0.9rem;
        color: #888;
    }

    .register-link a {
        color: #c0392b;
        font-weight: 500;
        text-decoration: none;
    }

    .register-link a:hover { text-decoration: underline; }
</style>

<div class="login-wrap">

    <div class="page-header">
        <h1>Welcome Back</h1>
        <p>Log in to browse and share recipes</p>
    </div>

    <?php if(!empty($message)) { ?>
        <div class="alert alert-danger mb-4"><?php echo $message; ?></div>
    <?php } ?>

    <div class="form-card">
        <form method="POST">

            <div class="mb-3">
                <label class="form-label">Email or Mobile *</label>
                <input type="text"
                       name="login"
                       class="form-control"
                       placeholder="john@example.com or 99999999"
                       value="<?php echo isset($_POST['login']) ? htmlspecialchars($_POST['login']) : ''; ?>">
            </div>

            <div class="mb-4">
                <label class="form-label">Password *</label>
                <input type="password"
                       name="password"
                       class="form-control"
                       placeholder="••••••••">
            </div>

            <button type="submit" name="submit" class="btn-submit">
                Log In
            </button>

        </form>
    </div>

    <div class="register-link">
        Don't have an account? <a href="register.php">Create one</a>
    </div>

</div>

<?php include 'includes/footer.php'; ?>