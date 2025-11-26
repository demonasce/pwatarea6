<?php
require_once __DIR__ . "/auth.php";
require_role(["Administrator"]);

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id          = $_POST["id"] ?? "";
    $name        = trim($_POST["name"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $price       = trim($_POST["price"] ?? "");

    if ($name === "" || $price === "") {
        $message = "Nombre y precio son obligatorios.";
    } else {
        if ($id) {
            // update
            $stmt = $conn->prepare("UPDATE dishes SET name=?, description=?, price=? WHERE id=?");
            $stmt->bind_param("ssdi", $name, $description, $price, $id);
            $stmt->execute();
            $stmt->close();
            $message = "Plato actualizado correctamente.";
        } else {
            // insert
            $stmt = $conn->prepare("INSERT INTO dishes (name, description, price) VALUES (?, ?, ?)");
            $stmt->bind_param("ssd", $name, $description, $price);
            $stmt->execute();
            $stmt->close();
            $message = "Plato creado correctamente.";
        }
    }
}

// delete
if (isset($_GET["delete"])) {
    $id = (int) $_GET["delete"];
    $stmt = $conn->prepare("DELETE FROM dishes WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: admin_dishes.php");
    exit;
}

$editDish = null;
if (isset($_GET["edit"])) {
    $id = (int) $_GET["edit"];
    $stmt = $conn->prepare("SELECT * FROM dishes WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $editDish = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

$dishes = $conn->query("SELECT * FROM dishes ORDER BY id DESC");
include __DIR__ . "/header.php";
?>
<h1 class="h4 mb-3">Gestión de platos</h1>

<?php if ($message): ?>
    <div class="alert alert-success py-2"><?php echo htmlspecialchars($message, ENT_QUOTES, "UTF-8"); ?></div>
<?php endif; ?>

<div class="row">
    <div class="col-md-4">
        <div class="card shadow-sm mb-3">
            <div class="card-header">
                <?php echo $editDish ? "Editar plato" : "Nuevo plato"; ?>
            </div>
            <div class="card-body">
                <form method="post">
                    <input type="hidden" name="id" value="<?php echo $editDish["id"] ?? ""; ?>">
                    <div class="mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="name" class="form-control"
                               value="<?php echo htmlspecialchars($editDish["name"] ?? "", ENT_QUOTES, "UTF-8"); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea name="description" class="form-control" rows="2"><?php
                            echo htmlspecialchars($editDish["description"] ?? "", ENT_QUOTES, "UTF-8");
                        ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Precio</label>
                        <input type="number" step="0.01" min="0" name="price" class="form-control"
                               value="<?php echo htmlspecialchars($editDish["price"] ?? "", ENT_QUOTES, "UTF-8"); ?>" required>
                    </div>
                    <button type="submit" class="btn btn-dark w-100">
                        <?php echo $editDish ? "Actualizar" : "Crear"; ?>
                    </button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header">Listado de platos</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped mb-0 align-middle">
                        <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Descripción</th>
                            <th class="text-end">Precio</th>
                            <th>Acciones</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php while ($row = $dishes->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row["id"]; ?></td>
                                <td><?php echo htmlspecialchars($row["name"], ENT_QUOTES, "UTF-8"); ?></td>
                                <td><?php echo htmlspecialchars($row["description"], ENT_QUOTES, "UTF-8"); ?></td>
                                <td class="text-end">$<?php echo number_format($row["price"], 2); ?></td>
                                <td>
                                    <a class="btn btn-sm btn-outline-primary"
                                       href="admin_dishes.php?edit=<?php echo $row["id"]; ?>">Editar</a>
                                    <a class="btn btn-sm btn-outline-danger"
                                       href="admin_dishes.php?delete=<?php echo $row["id"]; ?>"
                                       onclick="return confirm('¿Eliminar este plato?');">Eliminar</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                        <?php if ($dishes->num_rows === 0): ?>
                            <tr>
                                <td colspan="5" class="text-center py-3">No hay platos registrados.</td>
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
