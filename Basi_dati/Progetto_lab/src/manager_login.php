<?php
if (isset($_COOKIE['manager_login'])) {
    header("Location: /manager_dashboard.php");
}

include_once "lib/connection.php";
include_once "lib/db_calls.php";
include_once "lib/config.php";
$TITLE_PAGE = "Manager Login";
$login_fail = false;

if (isset($_POST['manager_data'])) {
    $dati = $_POST['manager_data'];
    $id = login_manager($dati['negozio'], $dati['password']);
    if ($id == null) {
        $login_fail = true;
    } else {
        setcookie("manager_login", $id);
        header("Location: /manager_dashboard.php");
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
                <h1 class="text-center mb-4">Login Manager</h1>

                <?php if ($login_fail): ?>
                    <p class="text-center text-warning mb-4">Negozio o password errati</p>
                <?php endif; ?>

                <form method="POST" action=<?= $_SERVER['PHP_SELF']; ?>>
                    <div class="mb-3">
                        <label class="form-label">Negozio</label>
                        <select class="form-select" name="manager_data[negozio]">
                            <option selected>Seleziona il negozio</option>
                            <?php
                            $connection = open_connection_pg();
                            $sql = "SELECT id, citta, via, civico FROM Negozio WHERE chiuso_definitivamente = false ORDER BY citta, via, civico";
                            $result = pg_query($connection, $sql);
                            while ($row = pg_fetch_assoc($result)): ?>
                                <option value="<?= $row['id'] ?>"><?= $row['citta'].", ".$row['via']." ".$row['civico'] ?></option>
                            <?php endwhile;
                            close_connection_pg($connection);
                            ?>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-control" name="manager_data[password]">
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