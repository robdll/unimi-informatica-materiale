<?php
if (isset($_COOKIE['user_login'])) {
    header("Location: /user_dashboard.php");
}

include_once "lib/connection.php";
include_once "lib/db_calls.php";
include_once "lib/config.php";
$TITLE_PAGE = "User Login";
$login_fail = false;

if (isset($_POST['user_data'])) {
    $dati = $_POST['user_data'];
    $id = login_user($dati['email'], $dati['password']);
    if ($id == null) {
        $login_fail = true;
    } else {
        setcookie("user_login", $id);
        header("Location: /user_dashboard.php");
    }
}
?>
<!DOCTYPE html>
<html lang="it">

<head>
    <?php include 'sez/head.php'; ?>
</head>

<body>
    <header>
        <?php include 'sez/header.php'; ?>
    </header>

    <div class="container mt-4 mb-4">
        <div class="row justify-content-center">
            <div class="col-6 border p-3">
                <h1 class="text-center mb-4">Login User</h1>

                <?php if ($login_fail): ?>
                    <p class="text-center text-warning mb-4">Email o password errati</p>
                <?php endif; ?>

                <form method="POST" action=<?= $_SERVER['PHP_SELF']; ?>>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="user_data[email]">
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-control" name="user_data[password]">
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-primary w-100">Login</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <footer>
        <?php include 'sez/footer.php'; ?>
    </footer>
</body>

</html>