<?php
require_once __DIR__ . "/config.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = trim($_POST["password"] ?? "");

    if ($username === "" || $password === "") {
        $error = "Ingrese usuario y contraseña.";
    } else {
        $stmt = $conn->prepare("
            SELECT u.id, u.username, u.password, r.name AS role_name
            FROM users u
            JOIN roles r ON r.id = u.role_id
            WHERE u.username = ? AND u.password = ?
            LIMIT 1
        ");
        $stmt->bind_param("ss", $username, $password);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($user = $result->fetch_assoc()) {
            $_SESSION["user_id"]   = $user["id"];
            $_SESSION["username"]  = $user["username"];
            $_SESSION["role_name"] = $user["role_name"];
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Credenciales inválidas.";
        }
        $stmt->close();
    }
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Login - Restaurante Online</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- BS5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body class="bg-light">
<div class="card card-login shadow">
    <div class="card-header bg-dark text-white text-center">
        <h5 class="mb-0">Sistema Restaurante Online</h5>
    </div>
    <div class="card-body">
        <?php if ($error): ?>
            <div class="alert alert-danger py-2"><?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?></div>
        <?php endif; ?>
        <form method="post" action="">
            <div class="mb-3">
                <label for="username" class="form-label">Usuario</label>
                <input type="text" name="username" id="username" class="form-control"
                       value="<?php echo htmlspecialchars($_POST["username"] ?? "", ENT_QUOTES, "UTF-8"); ?>" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Contraseña</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>
            <button class="btn btn-dark w-100" type="submit">Ingresar</button>
        </form>

        <div class="mt-3 small text-muted">
            <p class="mb-1">Puedes usar estos usuarios de ejemplo:</p>
            <ul class="mb-0">
                <li><strong>Administrador:</strong> usuario <code>admin</code> / clave <code>admin123</code></li>
                <li><strong>Chef:</strong> usuario <code>chef1</code> / clave <code>chef123</code></li>
                <li><strong>Camarero (Waiter):</strong> usuario <code>waiter1</code> / clave <code>waiter123</code></li>
                <li><strong>Cliente:</strong> usuario <code>client1</code> / clave <code>client123</code></li>
            </ul>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
</body>
</html>
