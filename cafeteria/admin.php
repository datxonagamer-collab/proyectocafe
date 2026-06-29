<?php
session_start();
include 'conexion.php';

if (isset($_POST['guardar_cambios'])) {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];
    $descripcion = $_POST['descripcion'];
    
    $nombre_imagen = $_POST['imagen_actual']; 

    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $permitidos = ['jpg', 'jpeg', 'png', 'webp'];
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        
        if (in_array(strtolower($ext), $permitidos)) {
            $nombre_imagen = time() . "_" . preg_replace("/[^A-Za-z0-9.]/", "_", $_FILES['foto']['name']);
            $ruta_destino = "img/" . $nombre_imagen;
            
            move_uploaded_file($_FILES['foto']['tmp_name'], $ruta_destino);
        }
    }

    $stmt = $pdo->prepare("UPDATE productos SET nombre = ?, precio = ?, stock = ?, descripcion = ?, imagen = ? WHERE id = ?");
    if ($stmt->execute([$nombre, $precio, $stock, $descripcion, $nombre_imagen, $id])) {
        echo "<script>alert('¡Producto modificado correctamente!'); window.location='admin.php';</script>";
        exit;
    }
}

$query = $pdo->query("SELECT * FROM productos ORDER BY id ASC");
$productos = $query->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Administradores</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background-color: #f4f8fa; color: #2c3e50; margin: 0; padding: 0; }
        .container { max-width: 1100px; margin: 30px auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        
        /* NAVBAR SUPERIOR - AZUL PASTEL */
        .navbar-admin { background-color: #d0e1fd; color: #2c3e50; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        .brand-container { display: flex; align-items: center; gap: 10px; }
        .brand-container h2 { margin: 0; font-size: 22px; color: #1e3a8a; }
        .logo-mini { width: 32px; height: 32px; object-fit: contain; }

        .btn-nav { background: #3b82f6; color: white; text-decoration: none; padding: 8px 16px; border-radius: 6px; font-size: 14px; font-weight: bold; margin-left: 10px; }
        .btn-nav:hover { background: #2563eb; }
        
        .box-edicion { background: #f8fafc; padding: 20px; border: 1px solid #cbd5e1; border-radius: 8px; margin-top: 25px; margin-bottom: 30px; }
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 15px; }
        label { font-weight: bold; font-size: 13px; color: #475569; display: block; margin-bottom: 5px; }
        input[type="text"], input[type="number"], textarea, input[type="file"] { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; }
        .btn-guardar { background: #10b981; color: white; border: none; padding: 12px 25px; border-radius: 6px; font-weight: bold; cursor: pointer; }
        .btn-guardar:hover { background: #059669; }

        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #e2e8f0; }
        th { background-color: #f1f5f9; color: #1e3a8a; }
        .img-mini { width: 50px; height: 50px; object-fit: cover; border-radius: 6px; background: #e2e8f0; }
        .btn-editar-click { background: #f1f5f9; border: 1px solid #cbd5e1; padding: 5px 10px; border-radius: 4px; cursor: pointer; text-decoration: none; color: #334155; font-size: 13px; }
        .btn-editar-click:hover { background: #e2e8f0; }
    </style>
</head>
<body>

<div class="navbar-admin">
    <div class="brand-container">
        <img src="img/logo.png" alt="Logo" class="cecy.png" onerror="this.style.display='none'">
        <h2>Panel de Administrador</h2>
    </div>
    <div>
        <a href="pedidos_admin.php" class="btn-nav" style="background:#10b981;">📋 Ver Órdenes</a>
        <a href="index.php" class="btn-nav" style="background:#64748b;">Vista Cliente</a>
    </div>
</div>

<div class="container">
    <div class="box-edicion">
        <h3 style="margin-top:0; color:#1e3a8a;"> Modificar o Cargar Producto</h3>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" id="form_id" value="<?= $productos[0]['id'] ?? '' ?>">
            <input type="hidden" name="imagen_actual" id="form_imagen_actual" value="<?= $productos[0]['imagen'] ?? 'default.png' ?>">

            <div class="form-grid">
                <div>
                    <label>Nombre del Producto:</label>
                    <input type="text" name="nombre" id="form_nombre" value="<?= htmlspecialchars($productos[0]['nombre'] ?? '') ?>" required>
                </div>
                <div>
                    <label>Precio Unitario ($):</label>
                    <input type="number" step="0.01" name="precio" id="form_precio" value="<?= $productos[0]['precio'] ?? '' ?>" required>
                </div>
                <div>
                    <label>Stock Disponible:</label>
                    <input type="number" name="stock" id="form_stock" value="<?= $productos[0]['stock'] ?? '' ?>" required>
                </div>
                <div>
                    <label>Subir Nueva Foto:</label>
                    <input type="file" name="foto" accept="image/*">
                </div>
            </div>
            
            <div style="margin-bottom: 15px;">
                <label>Descripción del Alimento/Bebida:</label>
                <textarea name="descripcion" id="form_descripcion" rows="2"><?= htmlspecialchars($productos[0]['descripcion'] ?? '') ?></textarea>
            </div>

            <button type="submit" name="guardar_cambios" class="btn-guardar">Aplicar y Guardar Cambios ✔</button>
        </form>
    </div>

    <h3 style="color:#1e3a8a;"> Lista de Productos Actuales</h3>
    <table>
        <thead>
            <tr>
                <th>Miniatura</th>
                <th>Producto</th>
                <th>Descripción</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($productos as $p): ?>
                <tr>
                    <td>
                        <img src="img/<?= !empty($p['imagen']) ? $p['imagen'] : 'default.png' ?>" class="img-mini">
                    </td>
                    <td><b><?= htmlspecialchars($p['nombre']) ?></b></td>
                    <td style="color:#64748b; font-size:14px;"><?= htmlspecialchars($p['descripcion']) ?></td>
                    <td><b>$<?= number_format($p['precio'], 2) ?></b></td>
                    <td><?= $p['stock'] ?> pz</td>
                    <td>
                        <button type="button" class="btn-editar-click" onclick="cargarFormulario(<?= htmlspecialchars(json_encode($p)) ?>)">✏️ Seleccionar</button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script>
function cargarFormulario(producto) {
    document.getElementById('form_id').value = producto.id;
    document.getElementById('form_nombre').value = producto.nombre;
    document.getElementById('form_precio').value = producto.precio;
    document.getElementById('form_stock').value = producto.stock;
    document.getElementById('form_descripcion').value = producto.descripcion;
    document.getElementById('form_imagen_actual').value = producto.imagen ? producto.imagen : 'default.png';
    window.scrollTo({top: 0, behavior: 'smooth'});
}
</script>
</body>
</html>