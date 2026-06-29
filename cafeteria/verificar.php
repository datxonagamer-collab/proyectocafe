<?php
include 'conexion.php';
$mensaje = "";
$correo = $_GET['correo'] ?? '';
$codigo_simulado = $_GET['simular_codigo'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = $_POST['correo'];
    $codigo = $_POST['codigo'];

    $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE correo = ? AND codigo_verificacion = ?");
    $stmt->execute([$correo, $codigo]);
    
    if ($stmt->fetch()) {
        $update = $pdo->prepare("UPDATE usuarios SET verificado = 1, codigo_verificacion = NULL WHERE correo = ?");
        $update->execute([$correo]);
        echo "<div style='font-family:sans-serif; text-align:center; margin-top:50px;'><h2>¡Cuenta verificada!</h2><a href='login.php' style='padding:10px 20px; background:#6d4c41; color:white; text-decoration:none; border-radius:5px;'>Iniciar Sesión</a></div>";
        exit;
    } else {
        $mensaje = "Código incorrecto.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Verificar Cuenta</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background-color: #f7f5f0; color: #3e2723; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; flex-direction: column; }
        .card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); width: 100%; max-width: 400px; text-align: center; }
        h2 { color: #5d4037; }
        .simulacion { background: #fff8e1; border-left: 5px solid #ffb300; padding: 15px; margin-bottom: 20px; text-align: left; border-radius: 4px; font-size: 14px; }
        input { width: 100%; padding: 12px; text-align: center; font-size: 18px; letter-spacing: 4px; border: 1px solid #d7ccc8; border-radius: 6px; margin-bottom: 15px; }
        button { width: 100%; padding: 12px; background-color: #6d4c41; color: white; border: none; border-radius: 6px; font-size: 16px; cursor: pointer; font-weight: bold; }
        .error { color: #d32f2f; }
    </style>
</head>
<body>
    <?php if($codigo_simulado): ?>
        <div class="simulacion">
            <strong>📧 Correo Recibido (Simulación):</strong><br>
            Tu código de verificación de la cafetería es: <b style="font-size:16px; color:#b71c1c;"><?= $codigo_simulado ?></b>
        </div>
    <?php endif; ?>

    <div class="card">
        <h2>Verifica tu Identidad</h2>
        <p>Introduce el código de 6 dígitos que te enviamos.</p>
        <?php if($mensaje) echo "<p class='error'>$mensaje</p>"; ?>
        <form method="POST">
            <input type="hidden" name="correo" value="<?= htmlspecialchars($correo) ?>">
            <input type="text" name="codigo" maxlength="6" placeholder="000000" required>
            <button type="submit">Verificar Cuenta</button>
        </form>
    </div>
</body>
</html>