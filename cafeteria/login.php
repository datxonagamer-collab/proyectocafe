<?php
session_start();
include 'conexion.php';
$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = $_POST['correo'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE correo = ?");
    $stmt->execute([$correo]);
    $usuario = $stmt->fetch();

    if ($usuario && password_verify($password, $usuario['password'])) {
        
        if ($usuario['verificado'] == 0) {
            $mensaje = "Debes verificar tu cuenta primero.";
        } else {

            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['rol'] = $usuario['rol'];
            
            if ($usuario['rol'] === 'admin') {
                header("Location: admin.php");
            } else {
                header("Location: index.php");
            }
            exit;
        }
    } else {
        $mensaje = "El correo electrónico o la contraseña son incorrectos.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión - Cafetería</title>
    <style>
body { 
    font-family: 'Segoe UI', Arial, sans-serif; 
    background-color: #f0f4f8; /* Fondo general en azul grisáceo muy suave */
    color: #334155; /* Texto principal en gris oscuro azulado para mejor legibilidad */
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
    max-width: 360px; 
    text-align: center; 
    box-sizing: border-box; 
}
h2 { 
    color: #1e3a8a; /* Azul rey pastel/oscuro para destacar el título */
    margin-top: 0; 
    margin-bottom: 5px; 
}
.subtitle { 
    font-size: 14px; 
    color: #64748b; /* Gris azulado medio para subtítulos */
    margin-bottom: 25px; 
    display: block; 
}
input { 
    width: 100%; 
    padding: 12px; 
    margin: 10px 0; 
    border: 1px solid #cbd5e1; /* Borde suave */
    border-radius: 6px; 
    box-sizing: border-box; 
    font-size: 14px; 
    background-color: #f8fafc; 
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
.links-container { 
    margin-top: 20px; 
    border-top: 1px solid #e2e8f0; /* Línea divisoria suave */
    padding-top: 15px; 
    font-size: 14px; 
}
p { 
    margin: 8px 0; 
}
a { 
    color: #2563eb; /* Enlaces en azul clásico */
    text-decoration: none; 
    font-weight: bold; 
}
a:hover { 
    text-decoration: underline; 
    color: #1d4ed8; 
}
.error { 
    color: #991b1b; 
    background: #fef2f2; 
    padding: 10px; 
    border-radius: 6px; 
    font-size: 14px; 
    text-align: left; 
    margin-bottom: 15px; 
    border-left: 4px solid #ef4444; /* Mantiene alerta roja pero más integrada al entorno claro */
}
    </style>
</head>
<body>
    <div class="card">
        <h2>¡Bienvenido!</h2>
        <span class="subtitle">Cafetería Central</span>
        
        <?php if($mensaje) echo "<p class='error'>$mensaje</p>"; ?>
        
        <form method="POST">
            <input type="email" name="correo" placeholder="Correo electrónico" required>
            <input type="password" name="password" placeholder="Contraseña" required>
            <button type="submit">Entrar a la Barra</button>
        </form>
        
        <div class="links-container">
            <p>¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a></p>
            <p><a href="recuperar.php">¿Olvidaste tu contraseña?</a></p>
        </div>
    </div>
</body>
</html>