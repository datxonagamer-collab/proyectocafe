<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'admin') {
}

if (isset($_POST['entregar_pedido'])) {
    $pedido_id = $_POST['pedido_id'];
    
    $stmt = $pdo->prepare("UPDATE pedidos SET estado = 'Entregado' WHERE id = ?");
    if ($stmt->execute([$pedido_id])) {
        echo "<script>alert('¡Pedido entregado y despachado con éxito!'); window.location='pedidos_admin.php';</script>";
        exit;
    }
}

$query_pedidos = $pdo->query("
    SELECT p.*, u.correo 
    FROM pedidos p 
    JOIN usuarios u ON p.usuario_id = u.id 
    WHERE p.estado = 'pendiente' 
    ORDER BY p.creado_en DESC
");
$pedidos = $query_pedidos->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Pedidos Activos - Barra de Cafetería</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background-color: #f4f6f7; color: #2c3e50; margin: 0; padding: 20px; }
        .container { max-width: 1000px; margin: 30px auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        h2 { color: #2c3e50; margin-top: 0; display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #ecf0f1; padding-bottom: 15px; }
        .nav-links a { font-size: 14px; text-decoration: none; font-weight: bold; margin-left: 15px; color: #3498db; }
        .nav-links a.logout { color: #e74c3c; }
        .pedido-card { background: #fdfefe; border: 1px solid #e2e8f0; border-radius: 8px; padding: 20px; margin-bottom: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.01); }
        .pedido-header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px dashed #cbd5e1; padding-bottom: 10px; margin-bottom: 15px; }
        .codigo { font-family: monospace; font-size: 20px; font-weight: bold; color: #2e7d32; background: #e8f5e9; padding: 4px 10px; border-radius: 4px; }
        .detalles-tabla { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        .detalles-tabla th { text-align: left; color: #7f8c8d; font-size: 13px; padding: 5px 0; }
        .detalles-tabla td { padding: 8px 0; border-bottom: 1px solid #f1f2f6; font-size: 15px; }
        .total-pedido { font-size: 16px; font-weight: bold; color: #2c3e50; text-align: right; }
        .btn-entregar { background: #27ae60; color: white; border: none; padding: 10px 20px; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 14px; transition: background 0.2s; }
        .btn-entregar:hover { background: #219a52; }
        .no-pedidos { text-align: center; color: #7f8c8d; padding: 40px; font-size: 16px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>
             Órdenes en Barra (Pendientes)
            <div class="nav-links">
                <a href="admin.php">⚙️ Ver Inventario</a>
                <a href="logout.php" class="logout">Cerrar Sesión</a>
            </div>
        </h2>

        <?php if (empty($pedidos)): ?>
            <div class="no-pedidos"> No hay pedidos pendientes en la barra por el momento.</div>
        <?php else: ?>
            <?php foreach ($pedidos as $p): 

                $stmt_detalles = $pdo->prepare("
                    SELECT dp.cantidad, dp.precio_unitario, prod.nombre 
                    FROM detalle_pedidos dp
                    JOIN productos prod ON dp.producto_id = prod.id
                    WHERE dp.pedido_id = ?
                ");
                $stmt_detalles->execute([$p['id']]);
                $detalles = $stmt_detalles->fetchAll();
            ?>
                <div class="pedido-card">
                    <div class="pedido-header">
                        <div>
                            <strong>Cliente (ID: <?= $p['usuario_id'] ?>):</strong> En barra<br>
                            <small style="color: #94a3b8;">Pedido realizado: <?= $p['creado_en'] ?></small>
                        </div>
                        <div>
                            <span class="codigo"><?= $p['codigo_recogida'] ?></span>
                        </div>
                    </div>

                    <table class="detalles-tabla">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Cantidad</th>
                                <th>Precio Unitario</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($detalles as $d): ?>
                                <tr>
                                    <td><b><?= htmlspecialchars($d['nombre']) ?></b></td>
                                    <td><?= $d['cantidad'] ?></td>
                                    <td>$<?= number_format($d['precio_unitario'], 2) ?></td>
                                    <td>$<?= number_format($d['precio_unitario'] * $d['cantidad'], 2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div class="total-pedido">Total a Cobrar: $<?= number_format($p['total'], 2) ?></div>
                        <form method="POST">
                            <input type="hidden" name="pedido_id" value="<?= $p['id'] ?>">
                            <button type="submit" name="entregar_pedido" class="btn-entregar">✔ Despachar / Entregar</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>
</html>