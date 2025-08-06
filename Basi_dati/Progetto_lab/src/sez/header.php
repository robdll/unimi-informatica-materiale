<?php include_once "lib/config.php" ?>

<nav class="navbar navbar-expand-lg bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href=<?= homelink ?>>Fioco Cicli</a>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href=<?= homelink ?>>Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/user_dashboard.php">Area cliente</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/manager_dashboard.php">Area manager</a>
        </li>
      </ul>
    </div>
  </div>
</nav>