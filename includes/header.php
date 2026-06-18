<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ForkIt – Recipe Sharing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@300;400;500&display=swap');

        body {
            background-color: #f5f0eb;
            font-family: 'DM Sans', sans-serif;
        }

        .navbar {
            background-color: #1a1a1a !important;
            padding: 14px 28px;
            border-bottom: 3px solid #c0392b;
        }

        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem;
            color: #fff !important;
            letter-spacing: -0.5px;
        }

        .navbar-brand span {
            color: #c0392b;
        }

        .nav-btn {
            font-family: 'DM Sans', sans-serif;
            font-size: 0.85rem;
            font-weight: 500;
            padding: 7px 16px;
            border-radius: 4px;
            text-decoration: none;
            transition: all 0.2s;
            margin-left: 6px;
        }

        .nav-btn-home {
            color: #ccc;
            border: 1.5px solid #444;
            background: transparent;
        }

        .nav-btn-home:hover {
            color: #fff;
            border-color: #fff;
            background: transparent;
        }

        .nav-btn-add {
            color: #fff;
            background: #c0392b;
            border: 1.5px solid #c0392b;
        }

        .nav-btn-add:hover {
            background: #a93226;
            border-color: #a93226;
            color: #fff;
        }

        .nav-btn-dashboard {
            color: #1a1a1a;
            background: #f5f0eb;
            border: 1.5px solid #f5f0eb;
        }

        .nav-btn-dashboard:hover {
            background: #e8e0d5;
            border-color: #e8e0d5;
            color: #1a1a1a;
        }

        .nav-btn-admin {
            color: #fff;
            background: #e67e22;
            border: 1.5px solid #e67e22;
        }

        .nav-btn-admin:hover {
            background: #ca6f1e;
            border-color: #ca6f1e;
            color: #fff;
        }

        .nav-btn-logout {
            color: #ccc;
            border: 1.5px solid #444;
            background: transparent;
        }

        .nav-btn-logout:hover {
            color: #fff;
            border-color: #c0392b;
            color: #c0392b;
        }

        .nav-btn-login {
            color: #fff;
            background: #c0392b;
            border: 1.5px solid #c0392b;
        }

        .nav-btn-login:hover {
            background: #a93226;
            border-color: #a93226;
            color: #fff;
        }

        .nav-btn-register {
            color: #1a1a1a;
            background: #f5f0eb;
            border: 1.5px solid #f5f0eb;
        }

        .nav-btn-register:hover {
            background: #e8e0d5;
            color: #1a1a1a;
        }

        .nav-user-greeting {
            font-size: 0.82rem;
            color: #888;
            margin-right: 8px;
            font-weight: 300;
        }

        .nav-user-greeting span {
            color: #f5f0eb;
            font-weight: 500;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg">
    <a class="navbar-brand" href="index.php">Fork<span>It</span></a>

    <div class="ms-auto d-flex align-items-center flex-wrap gap-1">

        <?php if(isset($_SESSION['user_id'])) { ?>

            <span class="nav-user-greeting">
                Hello, <span><?php echo htmlspecialchars($_SESSION['name']); ?></span>
            </span>

            <a class="nav-btn nav-btn-home" href="index.php">Home</a>
            <a class="nav-btn nav-btn-add" href="add_recipe.php">+ Add Recipe</a>
            <a class="nav-btn nav-btn-dashboard" href="dashboard.php">Dashboard</a>

            <?php if($_SESSION['role'] == 'admin') { ?>
                <a class="nav-btn nav-btn-admin" href="admin.php">Admin</a>
            <?php } ?>

            <a class="nav-btn nav-btn-logout" href="logout.php">Log Out</a>

        <?php } else { ?>

            <a class="nav-btn nav-btn-login" href="login.php">Log In</a>
            <a class="nav-btn nav-btn-register" href="register.php">Register</a>

        <?php } ?>

    </div>
</nav>

<div class="container mt-4">