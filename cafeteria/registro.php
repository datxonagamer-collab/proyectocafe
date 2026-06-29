<?php
include 'conexion.php';
$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = $_POST['correo'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
	
    $codigo_verificacion = rand(100000, 999999);
    $llave_maestra = "KEY-" . strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 6));

    $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE correo = ?");
    $stmt->execute([$correo]);
    
    if ($stmt->fetch()) {
        $mensaje = "El correo ya está registrado.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO usuarios (correo, password, codigo_verificacion, verificado, llave_maestra) VALUES (?, ?, ?, 1, ?)");
        if ($stmt->execute([$correo, $password, $codigo_verificacion, $llave_maestra])) {
            
            die("
            <!DOCTYPE html>
            <html lang='es'>
            <head>
                <meta charset='UTF-8'>
    <title>Registro Exitoso - Cafetería</title>
    <style>
        body { 
            font-family: 'Segoe UI', sans-serif; 
            background: #f0f4f8; /* Fondo general azul hielo muy suave */
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            margin: 0; 
        }
        .card-key { 
            background: white; 
            padding: 40px; 
            border-radius: 12px; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.04); 
            text-align: center; 
            max-width: 400px; 
            box-sizing: border-box; 
        }
        .key-box { 
            background: #e0f2fe; /* Fondo azul cielo pastel suave para destacar la llave */
            font-size: 24px; 
            font-family: monospace; 
            font-weight: bold; 
            color: #0369a1; /* Texto azul profundo para el código */
            padding: 15px; 
            border-radius: 8px; 
            border: 2px dashed #7dd3fc; /* Borde segmentado azul pastel */
            margin: 20px 0; 
            letter-spacing: 1px; 
        }
        .advertencia { 
            color: #991b1b; /* Rojo oscuro para legibilidad */
            font-weight: bold; 
            background: #fef2f2; /* Fondo rojo pastel sutil */
            padding: 12px; 
            border-radius: 6px; 
            font-size: 14px; 
            line-height: 1.4; 
            text-align: left; 
            border-left: 4px solid #ef4444; /* Detalle lateral para enfatizar la advertencia */
        }
        a { 
            display: inline-block; 
            margin-top: 20px; 
            padding: 12px 24px; 
            background: #60a5fa; /* Botón principal azul pastel vibrante */
            color: white; 
            text-decoration: none; 
            border-radius: 6px; 
            font-weight: bold; 
            transition: background 0.2s;
        }
        a:hover { 
            background: #3b82f6; /* Azul un poco más fuerte al pasar el cursor */
        }
    </style>
</head>
<body>
    <div class='card-key'>
        <h2 style='color:#1e3a8a; margin:0;'> ¡Cuenta Creada!</h2>
        <p style='color:#64748b; font-size:15px;'>Tu registro fue exitoso. Aquí está tu <b>Llave Maestra de Recuperación</b>:</p>
        <div class='key-box'>$llave_maestra</div>
        <div class='advertencia'>⚠️ GUARDA ESTE CÓDIGO. Si olvidas tu contraseña, el sistema te pedirá esta llave exacta para poder cambiarla. No podrás verla de nuevo.</div>
        <a href='login.php'>Ir al Inicio de Sesión →</a>
    </div>
</body>
            </html>");
        } else {
            $mensaje = "Error al crear la cuenta.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro - La K-Fe</title>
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
    padding: 30px; 
    border-radius: 12px; 
    box-shadow: 0 4px 15px rgba(0,0,0,0.04); /* Sombra sutilizada */
    width: 100%; 
    max-width: 360px; 
    text-align: center; 
}
h2 { 
    color: #1e3a8a; /* Azul rey pastel/oscuro para destacar el título */
    margin-bottom: 20px; 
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
}
button:hover { 
    background-color: #3b82f6; /* Azul un poco más fuerte al pasar el cursor */
}
p { 
    font-size: 14px; 
    margin-top: 15px; 
}
a { 
    color: #2563eb; /* Enlaces en azul clásico */
    text-decoration: none; 
    font-weight: bold; 
}
.error { 
    color: #991b1b; 
    background: #fef2f2; 
    padding: 10px; 
    border-radius: 6px; 
    font-size: 14px; 
    text-align: left; 
}
    </style>
</head>
<body>
    <div class="card">
        <h2>Crear Cuenta</h2>
        <?php if($mensaje) echo "<p class='error'>$mensaje</p>"; ?>
        <form method="POST">
            <input type="email" name="correo" placeholder="Correo electrónico" required>
            <input type="password" name="password" placeholder="Contraseña" required>
            <button type="submit">Registrarse</button>
        </form>
        <p>¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>
    </div>
</body>
</html>