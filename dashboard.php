<?php
require_once __DIR__ . "/auth.php";
include __DIR__ . "/header.php";
?>
<div class="row">
    <div class="col-12">
        <h1 class="h3 mb-3">Panel principal</h1>
        <p class="lead">
            Bienvenido,
            <strong><?php echo htmlspecialchars($_SESSION["username"] ?? "", ENT_QUOTES, "UTF-8"); ?></strong>.
        </p>
        <p>
            Tu rol es: <span class="badge bg-primary">
            <?php echo htmlspecialchars($_SESSION["role_name"] ?? "", ENT_QUOTES, "UTF-8"); ?>
            </span>
        </p>
        <hr>
    </div>
</div>

<div class="row g-3">
    <?php if ($_SESSION["role_name"] === "Administrator"): ?>
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Gestión de platos</h5>
                    <p class="card-text">Crear, editar y eliminar platos del menú.</p>
                    <a href="admin_dishes.php" class="btn btn-sm btn-dark">Ir a platos</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Usuarios</h5>
                    <p class="card-text">Ver la lista de usuarios y sus roles.</p>
                    <a href="admin_users.php" class="btn btn-sm btn-dark">Ver usuarios</a>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($_SESSION["role_name"] === "Client"): ?>
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Ver menú</h5>
                    <p class="card-text">Revisa el menú del restaurante y crea nuevos pedidos.</p>
                    <a href="menu_client.php" class="btn btn-sm btn-dark">Ir al menú</a>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($_SESSION["role_name"] === "Chef"): ?>
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Pedidos a preparar</h5>
                    <p class="card-text">Revisa los pedidos y actualiza el estado de preparación.</p>
                    <a href="chef_orders.php" class="btn btn-sm btn-dark">Ver pedidos</a>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($_SESSION["role_name"] === "Waiter"): ?>
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Pedidos a entregar</h5>
                    <p class="card-text">Ve los pedidos listos y márcalos como servidos.</p>
                    <a href="waiter_orders.php" class="btn btn-sm btn-dark">Ver pedidos</a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
<?php include __DIR__ . "/footer.php"; ?>
