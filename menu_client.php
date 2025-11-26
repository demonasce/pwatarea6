<?php
require_once __DIR__ . "/auth.php";
require_role(["Client"]);

$dishes = $conn->query("SELECT * FROM dishes ORDER BY name ASC");

$orders = null;
$stmt = $conn->prepare("
    SELECT o.id, d.name AS dish_name, o.quantity, o.status
    FROM orders o
    JOIN dishes d ON d.id = o.dish_id
    WHERE o.user_id = ?
    ORDER BY o.id DESC
");
$stmt->bind_param("i", $_SESSION["user_id"]);
$stmt->execute();
$orders = $stmt->get_result();
$stmt->close();

include __DIR__ . "/header.php";
?>
<h1 class="h4 mb-3">Menú del restaurante</h1>
<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm mb-3">
            <div class="card-header">Platos disponibles</div>
            <div class="card-body">
                <?php if ($dishes->num_rows === 0): ?>
                    <p class="text-muted mb-0">No hay platos registrados. El administrador debe crearlos.</p>
                <?php else: ?>
                    <div class="list-group">
                        <?php while ($dish = $dishes->fetch_assoc()): ?>
                            <div class="list-group-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1"><?php echo htmlspecialchars($dish["name"], ENT_QUOTES, "UTF-8"); ?></h6>
                                        <p class="mb-1 small text-muted">
                                            <?php echo htmlspecialchars($dish["description"], ENT_QUOTES, "UTF-8"); ?>
                                        </p>
                                        <span class="fw-bold">$<?php echo number_format($dish["price"], 2); ?></span>
                                    </div>
                                    <form method="post" action="place_order.php" class="d-flex flex-column align-items-end">
                                        <input type="hidden" name="dish_id" value="<?php echo $dish["id"]; ?>">
                                        <div class="input-group input-group-sm mb-2">
                                            <span class="input-group-text">Cant.</span>
                                            <input type="number" min="1" name="quantity" value="1" class="form-control" required>
                                        </div>
                                        <button class="btn btn-sm btn-dark" type="submit">Pedir</button>
                                    </form>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header">Mis pedidos</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm table-striped mb-0 table-status">
                        <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Plato</th>
                            <th>Cant.</th>
                            <th>Estado</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php while ($o = $orders->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $o["id"]; ?></td>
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
                            </tr>
                        <?php endwhile; ?>
                        <?php if ($orders->num_rows === 0): ?>
                            <tr>
                                <td colspan="4" class="text-center py-3">Aún no has realizado pedidos.</td>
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
