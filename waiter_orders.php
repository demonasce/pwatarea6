<?php
require_once __DIR__ . "/auth.php";
require_role(["Waiter"]);

// Pedidos listos para servir o ya servidos
$stmt = $conn->prepare("
    SELECT o.id, d.name AS dish_name, o.quantity, o.status,
           u.username AS client_name
    FROM orders o
    JOIN dishes d ON d.id = o.dish_id
    JOIN users u ON u.id = o.user_id
    WHERE o.status IN ('Ready to serve', 'Served')
    ORDER BY o.id ASC
");
$stmt->execute();
$orders = $stmt->get_result();
$stmt->close();

// Clientes para crear pedidos en su nombre
$clients = $conn->query("
    SELECT id, username
    FROM users
    WHERE role_id = (SELECT id FROM roles WHERE name = 'Client' LIMIT 1)
    ORDER BY username ASC
");

$dishes = $conn->query("SELECT * FROM dishes ORDER BY name ASC");

include __DIR__ . "/header.php";
?>
<h1 class="h4 mb-3">Pedidos del camarero</h1>
<div class="row">
    <div class="col-md-5">
        <div class="card shadow-sm mb-3">
            <div class="card-header">Crear pedido para un cliente</div>
            <div class="card-body">
                <?php if ($clients->num_rows === 0 || $dishes->num_rows === 0): ?>
                    <p class="text-muted mb-0">
                        Deben existir <strong>clientes</strong> y <strong>platos</strong> para crear pedidos.
                    </p>
                <?php else: ?>
                    <form method="post" action="place_order.php">
                        <div class="mb-3">
                            <label class="form-label">Cliente</label>
                            <select name="client_id" class="form-select" required>
                                <option value="">Seleccione un cliente...</option>
                                <?php while ($c = $clients->fetch_assoc()): ?>
                                    <option value="<?php echo $c["id"]; ?>">
                                        <?php echo htmlspecialchars($c["username"], ENT_QUOTES, "UTF-8"); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Plato</label>
                            <select name="dish_id" class="form-select" required>
                                <?php while ($d = $dishes->fetch_assoc()): ?>
                                    <option value="<?php echo $d["id"]; ?>">
                                        <?php echo htmlspecialchars($d["name"], ENT_QUOTES, "UTF-8"); ?>
                                        ($<?php echo number_format($d["price"], 2); ?>)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Cantidad</label>
                            <input type="number" name="quantity" min="1" value="1" class="form-control" required>
                        </div>
                        <button class="btn btn-dark w-100" type="submit">Crear pedido</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header">Pedidos a entregar</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped mb-0 table-status align-middle">
                        <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Cliente</th>
                            <th>Plato</th>
                            <th>Cant.</th>
                            <th>Estado</th>
                            <th>Acción</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php while ($o = $orders->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $o["id"]; ?></td>
                                <td><?php echo htmlspecialchars($o["client_name"], ENT_QUOTES, "UTF-8"); ?></td>
                                <td><?php echo htmlspecialchars($o["dish_name"], ENT_QUOTES, "UTF-8"); ?></td>
                                <td><?php echo $o["quantity"]; ?></td>
                                <td>
                                    <?php
                                    $status = $o["status"];
                                    $class = "bg-secondary";
                                    if ($status === "Pending") $class = "bg-warning text-dark";
                                    elseif ($status === "Preparing") $class = "bg-info text-dark";
                                    elseif ($status === "Ready to serve") $class = "bg-primary";
                                    elseif ($status === "Served") $class = "bg-success";
                                    ?>
                                    <span class="badge <?php echo $class; ?>">
                                        <?php echo htmlspecialchars($status, ENT_QUOTES, "UTF-8"); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($status === "Ready to serve"): ?>
                                        <form method="post" action="update_order_status.php" class="d-inline">
                                            <input type="hidden" name="order_id" value="<?php echo $o["id"]; ?>">
                                            <input type="hidden" name="new_status" value="Served">
                                            <button class="btn btn-sm btn-success" type="submit">
                                                Marcar servido
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <span class="text-muted small">Sin acciones</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                        <?php if ($orders->num_rows === 0): ?>
                            <tr>
                                <td colspan="6" class="text-center py-3">No hay pedidos listos o servidos.</td>
                            </tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . "/footer.php"; ?>
