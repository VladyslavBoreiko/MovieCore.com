<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register | Movie Core</title>

    <link rel="stylesheet" href="../assets/auth.css">

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500&display=swap"
        rel="stylesheet"
    >

</head>

<body>
<?php if (isset($_SESSION['message'])) : ?>

    <div class="flash-message">

        <?= $_SESSION['message'] ?>

    </div>

    <?php unset($_SESSION['message']); ?>

<?php endif; ?>

<div class="auth-container">

    <!-- LEFT -->

    <div class="auth-left">

        <div class="auth-logo">

            <div class="logo-circle">
                MC
            </div>

            <span>
                Movie Core
            </span>

        </div>

        <h1>
            Welcome<br>
            back.
        </h1>

        <p>
            Log in to continue discovering films, writing reviews and connecting with the Movie Core community.
        </p>

    </div>

    <!-- RIGHT -->

    <div class="auth-right">

        <div class="auth-card">

            <h2 class="auth-title">
                Register Now
            </h2>

            <p class="auth-subtitle">
                Access your account
            </p>

            <form
                action="../actions/register_user.php"
                method="POST"
                class="auth-form"
            >

                <input
                    type="text"
                    name="username"
                    placeholder="Username"
                    required
                >

                <input
                    type="email"
                    name="email"
                    placeholder="Email"
                    required
                >

                <input
                    type="password"
                    name="password"
                    placeholder="Password"
                    required
                >

                <button
                    type="submit"
                    class="auth-btn"
                >
                    Create Account
                </button>

            </form>
            <a href="../index.php" class="back-home">
                ← Back to Home
            </a>
            <div class="auth-links">

                Already have an account?

                <a href="login.php">
                    Sign In
                </a>

            </div>

        </div>

    </div>

</div>

</body>
</html>