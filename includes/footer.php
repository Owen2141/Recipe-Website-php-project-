</div><!-- end container -->

<footer>
    <style>
        footer {
            background-color: #1a1a1a;
            border-top: 3px solid #c0392b;
            padding: 40px 0 24px;
            margin-top: 80px;
            font-family: 'DM Sans', sans-serif;
        }

        .footer-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            color: #fff;
            margin-bottom: 6px;
        }

        .footer-brand span { color: #c0392b; }

        .footer-tagline {
            font-size: 0.85rem;
            color: #666;
            font-weight: 300;
        }

        .footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-links li {
            margin-bottom: 8px;
        }

        .footer-links a {
            color: #888;
            text-decoration: none;
            font-size: 0.88rem;
            transition: color 0.2s;
        }

        .footer-links a:hover {
            color: #c0392b;
        }

        .footer-heading {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: #555;
            font-weight: 500;
            margin-bottom: 14px;
        }

        .footer-divider {
            border-color: #2a2a2a;
            margin: 28px 0 20px;
        }

        .footer-bottom {
            font-size: 0.8rem;
            color: #555;
            text-align: center;
        }
    </style>

    <div class="container">
        <div class="row">

            <!-- Brand -->
            <div class="col-md-4 mb-4">
                <div class="footer-brand">Fork<span>It</span></div>
                <p class="footer-tagline">A place to discover, share,<br>and cook great food.</p>
            </div>

            <!-- Quick Links -->
            <div class="col-md-4 mb-4">
                <div class="footer-heading">Quick Links</div>
                <ul class="footer-links">
                    <li><a href="index.php">Home</a></li>
                    <?php if(isset($_SESSION['user_id'])) { ?>
                        <li><a href="add_recipe.php">Add a Recipe</a></li>
                        <li><a href="dashboard.php">My Dashboard</a></li>
                        <li><a href="logout.php">Log Out</a></li>
                    <?php } else { ?>
                        <li><a href="login.php">Log In</a></li>
                        <li><a href="register.php">Create Account</a></li>
                    <?php } ?>
                </ul>
            </div>

            <!-- Categories -->
            <div class="col-md-4 mb-4">
                <div class="footer-heading">Categories</div>
                <ul class="footer-links">
                    <li><a href="index.php?category=1">Breakfast</a></li>
                    <li><a href="index.php?category=2">Lunch</a></li>
                    <li><a href="index.php?category=3">Dinner</a></li>
                    <li><a href="index.php?category=4">Dessert</a></li>
                    <li><a href="index.php?category=5">Snacks</a></li>
                </ul>
            </div>

        </div>

        <hr class="footer-divider">

        <div class="footer-bottom">
            &copy; <?php echo date('Y'); ?> ForkIt. All rights reserved.
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>