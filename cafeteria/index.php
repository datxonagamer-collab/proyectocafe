<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['agregar_carrito'])) {
    $id_producto = $_POST['producto_id'];
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];
    
    if (!isset($_SESSION['carrito'])) {
        $_SESSION['carrito'] = [];
    }
    
    if (isset($_SESSION['carrito'][$id_producto])) {
        $_SESSION['carrito'][$id_producto]['cantidad']++;
    } else {
        $_SESSION['carrito'][$id_producto] = [
            'nombre' => $nombre,
            'precio' => $precio,
            'cantidad' => 1
        ];
    }
    header("Location: index.php");
    exit;
}

if (isset($_GET['vaciar'])) {
    unset($_SESSION['carrito']);
    header("Location: index.php");
    exit;
}

$query = $pdo->query("SELECT * FROM productos WHERE stock > 0 ORDER BY id ASC");
$productos = $query->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Menú La K-Fe</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background-color: #f4f8fa; color: #2c3e50; margin: 0; padding: 0; }
        
        /* NAVBAR SUPERIOR */
        .navbar { background-color: #d0e1fd; color: #2c3e50; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        .brand-container { display: flex; align-items: center; gap: 10px; }
        .brand-container h1 { margin: 0; font-size: 24px; color: #1e3a8a; }
        .logo-mini { width: 32px; height: 32px; object-fit: contain; }

        .user-menu { color: #4b5563; font-size: 14px; }
        .user-menu b { color: #1e3a8a; }
        .user-menu a { color: #2563eb; text-decoration: none; font-weight: bold; margin-left: 15px; font-size: 14px; }
        .user-menu a:hover { color: #1d4ed8; text-decoration: underline; }
        .user-menu .logout { color: #dc2626; }

        .main-layout { display: flex; max-width: 1200px; margin: 30px auto; padding: 0 20px; gap: 30px; }
        
        /* CUADRÍCULA DE PRODUCTOS */
        .menu-seccion { flex: 3; }
        .grid-productos { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 20px; }
        .card-producto { background: white; border-radius: 12px; padding: 15px; text-align: center; box-shadow: 0 4px 12px rgba(0,0,0,0.03); display: flex; flex-direction: column; justify-content: space-between; border: 1px solid #e2e8f0; transition: transform 0.2s; }
        .card-producto:hover { transform: translateY(-3px); }
        
        .wrapper-img { width: 100%; height: 150px; overflow: hidden; border-radius: 8px; background: #f1f5f9; margin-bottom: 12px; display: flex; align-items: center; justify-content: center; }
        .wrapper-img img { width: 100%; height: 100%; object-fit: cover; }

        .card-producto h3 { margin: 0 0 5px 0; font-size: 18px; color: #1e3a8a; }
        .card-producto p { font-size: 13px; color: #64748b; margin: 0 0 15px 0; line-height: 1.4; flex-grow: 1; }
        .precio { font-size: 18px; font-weight: bold; color: #10b981; margin-bottom: 5px; }
        .stock-label { font-size: 13px; color: #64748b; margin-bottom: 12px; }
        
        .btn-agregar { background: #3b82f6; color: white; border: none; padding: 10px; width: 100%; border-radius: 6px; font-weight: bold; cursor: pointer; transition: background 0.2s; }
        .btn-agregar:hover { background: #2563eb; }

        /* BARRA LATERAL DEL CARRITO */
        .sidebar-carrito { flex: 1; background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.04); height: fit-content; border: 1px solid #e2e8f0; }
        .sidebar-carrito h2 { margin-top: 0; border-bottom: 2px solid #e2e8f0; padding-bottom: 10px; color: #1e3a8a; }
        .item-carrito { display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid #f1f5f9; font-size: 14px; }
        .total-box { font-size: 18px; font-weight: bold; margin-top: 20px; text-align: right; color: #1e3a8a; }
        .btn-ordenar { display: block; background: #10b981; color: white; text-align: center; text-decoration: none; padding: 12px; margin-top: 15px; border-radius: 6px; font-weight: bold; transition: background 0.2s; }
        .btn-ordenar:hover { background: #059669; }
        .btn-vaciar { display: block; text-align: center; color: #ef4444; font-size: 13px; text-decoration: none; margin-top: 10px; }
    </style>
</head>
<body>

    <div class="navbar">
        <div class="brand-container">
            <img src="img/logo.png" alt="Logo" class="logo-mini" onerror="this.style.display='none'">
            <h1>La K-Fe</h1>
        </div>
        <div class="user-menu">
            <span>Sesión: <b><?= htmlspecialchars($_SESSION['correo'] ?? 'Cliente') ?></b></span>
            <a href="mis_pedidos.php">📋 Mis Pedidos</a> 
            <a href="logout.php" class="logout">Cerrar Sesión</a>
        </div>
    </div>

    <div class="main-layout">
        
        <div class="menu-seccion">
            <h2 style="color: #1e3a8a; margin-bottom: 20px;">Menú</h2>
            <div class="grid-productos">
                <?php foreach ($productos as $prod): ?>
                    <div class="card-producto">
                        <div>
                            <div class="wrapper-img">
                                <?php 
                                $foto_producto = (!empty($prod['imagen']) && trim($prod['imagen']) != '') ? $prod['imagen'] : 'default.png'; 
                                ?>
                                <img src="img/<?= htmlspecialchars($foto_producto) ?>" alt="<?= htmlspecialchars($prod['nombre']) ?>">
                            </div>
                            <h3><?= htmlspecialchars($prod['nombre']) ?></h3>
                            <p><?= htmlspecialchars($prod['descripcion']) ?></p>
                        </div>
                        <div>
                            <div class="precio">$<?= number_format($prod['precio'], 2) ?></div>
                            
                            <div class="stock-label">
                                Disponibles: <b><?= $prod['stock'] ?> pz</b>
                            </div>

                            <form method="POST">
                                <input type="hidden" name="producto_id" value="<?= $prod['id'] ?>">
                                <input type="hidden" name="nombre" value="<?= htmlspecialchars($prod['nombre']) ?>">
                                <input type="hidden" name="precio" value="<?= $prod['precio'] ?>">
                                
                                <button type="submit" name="agregar_carrito" class="btn-agregar">
                                    🛒 Agregar
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="sidebar-carrito">
            <h2>Tu Carrito</h2>
            <?php if (empty($_SESSION['carrito'])): ?>
                <p style="color: #64748b; text-align: center; padding: 20px 0;">El carrito está vacío.</p>
            <?php else: 
                $total = 0;
                foreach ($_SESSION['carrito'] as $id => $item): 
                    $subtotal = $item['precio'] * $item['cantidad'];
                    $total += $subtotal;
                ?>
                    <div class="item-carrito">
                        <div>
                            <b><?= htmlspecialchars($item['nombre']) ?></b><br>
                            <small style="color: #64748b;">$<?= number_format($item['precio'], 2) ?> x <?= $item['cantidad'] ?></small>
                        </div>
                        <div>
                            <b>$<?= number_format($subtotal, 2) ?></b>
                        </div>
                    </div>
                <?php endforeach; ?>
                
                <div class="total-box">Total: $<?= number_format($total, 2) ?></div>
                <a href="procesar_pedido.php" class="btn-ordenar">Confirmar Pedido ✔</a>
                <a href="index.php?vaciar=1" class="btn-vaciar">Vaciar Carrito</a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>