<?php
include 'conexion.php';
$mensaje = "";
$clase_mensaje = "error";
$paso = 1; 
$correo_confirmado = "";

// validar correo y llave 
if (isset($_POST['verificar_llave'])) {
    $correo = $_POST['correo'];
    $llave = trim($_POST['llave_maestra']);

    // usuario 
    $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE correo = ? AND llave_maestra = ?");
    $stmt->execute([$correo, $llave]);
    
    if ($stmt->fetch()) {
        $paso = 2;
        $correo_confirmado = $correo;
    } else {
        $mensaje = "El correo o la Llave Maestra de recuperación son incorrectos.";
    }
}

// new pass
if (isset($_POST['cambiar_password'])) {
    $correo = $_POST['correo_usuario'];
    $pass1 = $_POST['nueva_pass'];
    $pass2 = $_POST['confirmar_pass'];

    if ($pass1 !== $pass2) {
        $mensaje = "Las contraseñas no coinciden. Inténtalo de nuevo.";
        $paso = 2;
        $correo_confirmado = $correo;
    } else {
        $nueva_pass_encriptada = password_hash($pass1, PASSWORD_BCRYPT);

        $stmt = $pdo->prepare("UPDATE usuarios SET password = ? WHERE correo = ?");
        if ($stmt->execute([$nueva_pass_encriptada, $correo])) {
            $mensaje = "¡Contraseña reestablecida con éxito! Ya puedes iniciar sesión.";
            $clase_mensaje = "exito";
            $paso = 3; 
        } else {
            $mensaje = "Hubo un error al guardar tu nueva contraseña.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recuperar por Llave Maestra - Cafetería</title>
    <style>
body { 
    font-family: 'Segoe UI', Arial, sans-serif; 
    background-color: #f0f4f8; /* Fondo general azul hielo muy suave */
    color: #334155; /* Texto principal en gris azulado oscuro */
    display: flex; 
    justify-content: center; 
    align-items: center; 
    height: 100vh; 
    margin: 0; 
}
.card { 
    background: white; 
    padding: 35px; 
    border-radius: 12px; 
    box-shadow: 0 4px 15px rgba(0,0,0,0.04); /* Sombra sutilizada */
    width: 100%; 
    max-width: 380px; 
    text-align: center; 
    box-sizing: border-box; 
}
h2 { 
    color: #1e3a8a; /* Azul rey pastel/oscuro para destacar el título */
    margin-top: 0; 
    margin-bottom: 10px; 
}
p { 
    font-size: 14px; 
    color: #64748b; /* Gris azulado medio para los párrafos */
    margin-bottom: 20px; 
    line-height: 1.4; 
}
input { 
    width: 100%; 
    padding: 12px; 
    margin: 10px 0; 
    border: 1px solid #cbd5e1; /* Borde suave azul/gris */
    border-radius: 6px; 
    box-sizing: border-box; 
    font-size: 14px; 
}
input:focus { 
    border-color: #3b82f6; /* Azul brillante pastel al dar foco */
    outline: none; 
}
button { 
    width: 100%; 
    padding: 12px; 
    background-color: #60a5fa; /* Botón principal azul pastel vibrante */
    color: white; 
    border: none; 
    border-radius: 6px; 
    font-size: 16px; 
    cursor: pointer; 
    font-weight: bold; 
    margin-top: 10px; 
    transition: background 0.2s; 
}
button:hover { 
    background-color: #3b82f6; /* Azul un poco más fuerte al pasar el cursor */
}
a { 
    color: #2563eb; /* Enlaces en azul clásico */
    text-decoration: none; 
    font-weight: bold; 
    font-size: 14px; 
    display: inline-block; 
    margin-top: 20px; 
}
a:hover { 
    text-decoration: underline; 
    color: #1d4ed8; 
}
.alerta { 
    padding: 12px; 
    border-radius: 6px; 
    font-size: 14px; 
    text-align: left; 
    margin-bottom: 20px; 
}
.error { 
    color: #991b1b; 
    background: #fef2f2; 
    border-left: 4px solid #ef4444; /* Alerta roja integrada al entorno claro */
}
.exito { 
    color: #065f46; 
    background: #e6fffa; 
    border-left: 4px solid #319795; /* Alerta de éxito en verde/turquesa pastel */
}
    </style>
</head>
<body>
    <div class="card">
        <h2>Recuperación</h2>
        
        <?php if($mensaje) echo "<div class='alerta $clase_mensaje'>$mensaje</div>"; ?>

        <?php if ($paso === 1): ?>
            <p>Ingresa tu correo y la <b>Llave Maestra</b> (KEY-XXXXXX) que te dio el sistema al registrarte.</p>
            <form method="POST">
                <input type="email" name="correo" placeholder="Correo electrónico" required>
                <input type="text" name="llave_maestra" placeholder="KEY-XXXXXX" required autocomplete="off">
                <button type="submit" name="verificar_llave">Validar Llave</button>
            </form>
        
        <?php elseif ($paso === 2): ?>
            <p>Llave correcta. Escribe la nueva contraseña para tu cuenta:</p>
            <form method="POST">
                <input type="hidden" name="correo_usuario" value="<?= htmlspecialchars($correo_confirmado) ?>">
                <input type="password" name="nueva_pass" placeholder="Nueva contraseña" minlength="4" required>
                <input type="password" name="confirmar_pass" placeholder="Confirma tu contraseña" minlength="4" required>
                <button type="submit" name="cambiar_password">Actualizar Contraseña</button>
            </form>
        
        <?php elseif ($paso === 3): ?>
            <p>Tu contraseña ha sido reestablecida de forma segura.</p>
        <?php endif; ?>
        
        <a href="login.php">← Volver al Login</a>
    </div>
</body>
</html>