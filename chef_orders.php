<?php
require_once __DIR__ . "/auth.php";
require_role(["Chef"]);

$stmt = $conn->prepare("
    SELECT o.id, d.name AS dish_name, o.quantity, o.status,
           u.username AS client_name
    FROM orders o
    JOIN dishes d ON d.id = o.dish_id
    JOIN users u ON u.id = o.user_id
    WHERE o.status IN ('Pending', 'Preparing', 'Ready to serve')
    ORDER BY o.id ASC
");
$stmt->execute();
$orders = $stmt->get_result();
$stmt->close();

include __DIR__ . "/header.php";
?>
<h1 class="h4 mb-3">Pedidos en cocina</h1>
<p class="text-muted">
    El Chef puede pasar un pedido de <strong>Pending</strong> a <strong>Preparing</strong> y luego a
    <strong>Ready to serve</strong>.
</p>
<div class="card shadow-sm">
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
                            <?php
                            $nextStatus = null;
                            if ($status === "Pending") $nextStatus = "Preparing";
                            elseif ($status === "Preparing") $nextStatus = "Ready to serve";
                            ?>
                            <?php if ($nextStatus): ?>
                                <form method="post" action="update_order_status.php" class="d-inline">
                                    <input type="hidden" name="order_id" value="<?php echo $o["id"]; ?>">
                                    <input type="hidden" name="new_status" value="<?php echo $nextStatus; ?>">
                                    <button class="btn btn-sm btn-dark" type="submit">
                                        Marcar <?php echo $nextStatus; ?>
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
                        <td colspan="6" class="text-center py-3">No hay pedidos para cocina.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include __DIR__ . "/footer.php"; ?>
