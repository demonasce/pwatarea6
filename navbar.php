<?php
$loggedIn = isset($_SESSION["user_id"]);
$roleName = $loggedIn ? ($_SESSION["role_name"] ?? "") : "";
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="<?php echo $loggedIn ? 'dashboard.php' : 'index.php'; ?>">
            Restaurante Online
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
                aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNavbar">
            <?php if ($loggedIn): ?>
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <?php if ($roleName === "Client"): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="menu_client.php">Menú y pedidos</a>
                        </li>
                    <?php endif; ?>

                    <?php if ($roleName === "Chef"): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="chef_orders.php">Pedidos para preparar</a>
                        </li>
                    <?php endif; ?>

                    <?php if ($roleName === "Waiter"): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="waiter_orders.php">Pedidos por atender</a>
                        </li>
                    <?php endif; ?>

                    <?php if ($roleName === "Administrator"): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="admin_dishes.php">Gestión de platos</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="admin_users.php">Usuarios</a>
                        </li>
                    <?php endif; ?>
                </ul>
                <span class="navbar-text me-3">
                    <?php echo htmlspecialchars($_SESSION["username"] ?? "", ENT_QUOTES, "UTF-8"); ?>
                    (<?php echo htmlspecialchars($roleName, ENT_QUOTES, "UTF-8"); ?>)
                </span>
                <a class="btn btn-outline-light btn-sm" href="logout.php">Cerrar sesión</a>
            <?php else: ?>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Iniciar sesión</a>
                    </li>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</nav>
