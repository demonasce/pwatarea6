<?php
require_once __DIR__ . "/auth.php";
require_role(["Administrator"]);

$result = $conn->query("
    SELECT u.id, u.username, u.email, r.name AS role_name
    FROM users u
    JOIN roles r ON r.id = u.role_id
    ORDER BY u.id ASC
");
include __DIR__ . "/header.php";
?>
<h1 class="h4 mb-3">Usuarios del sistema</h1>
<p class="text-muted">
    En este ejemplo los usuarios se administran desde la base de datos (phpMyAdmin).
    Aquí solo listamos los usuarios y sus roles.
</p>
<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Usuario</th>
                    <th>Email</th>
                    <th>Rol</th>
                </tr>
                </thead>
                <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row["id"]; ?></td>
                        <td><?php echo htmlspecialchars($row["username"], ENT_QUOTES, "UTF-8"); ?></td>
                        <td><?php echo htmlspecialchars($row["email"], ENT_QUOTES, "UTF-8"); ?></td>
                        <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row["role_name"], ENT_QUOTES, "UTF-8"); ?></span></td>
                    </tr>
                <?php endwhile; ?>
                <?php if ($result->num_rows === 0): ?>
                    <tr>
                        <td colspan="4" class="text-center py-3">No hay usuarios registrados.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include __DIR__ . "/footer.php"; ?>
