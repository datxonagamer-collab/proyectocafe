<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['usuario_id']) || empty($_SESSION['carrito'])) {
    header("Location: index.php");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];
try {
    $pdo->beginTransaction();

    $sql_regresar_stock = "
        UPDATE productos p
        INNER JOIN detalle_pedidos dp ON p.id = dp.producto_id
        INNER JOIN pedidos ped ON dp.pedido_id = ped.id
        SET p.stock = p.stock + dp.cantidad
        WHERE ped.estado = 'pendiente' AND ped.expira_en <= NOW()
    ";
    $pdo->exec($sql_regresar_stock);

    $sql_cambiar_estado = "
        UPDATE pedidos 
        SET estado = 'vencido' 
        WHERE estado = 'pendiente' AND expira_en <= NOW()
    ";
    $pdo->exec($sql_cambiar_estado);

    $pdo->commit();
} catch (Exception $e) {
    $pdo->rollBack(); 
}

$total = 0;
foreach ($_SESSION['carrito'] as $item) {
    $total += $item['precio'] * $item['cantidad'];
}

$codigo_recogida = strtoupper(substr(md5(uniqid(rand(), true)), 0, 8));

try {
    $pdo->beginTransaction();

    $stmt_pedido = $pdo->prepare("
        INSERT INTO pedidos (usuario_id, codigo_recogida, total, estado, creado_en, expira_en) 
        VALUES (?, ?, ?, 'pendiente', NOW(), DATE_ADD(NOW(), INTERVAL 30 MINUTE))
    ");
    $stmt_pedido->execute([$usuario_id, $codigo_recogida, $total]);
    
    $pedido_id = $pdo->lastInsertId();

    foreach ($_SESSION['carrito'] as $producto_id => $item) {
        $cantidad = $item['cantidad'];
        $precio_unitario = $item['precio'];

        $stmt_detalle = $pdo->prepare("
            INSERT INTO detalle_pedidos (pedido_id, producto_id, cantidad, precio_unitario) 
            VALUES (?, ?, ?, ?)
        ");
        $stmt_detalle->execute([$pedido_id, $producto_id, $cantidad, $precio_unitario]);

        // Restar del inventario
        $stmt_stock = $pdo->prepare("
            UPDATE productos 
            SET stock = stock - ? 
            WHERE id = ?
        ");
        $stmt_stock->execute([$cantidad, $producto_id]);
    }

    $pdo->commit();
    unset($_SESSION['carrito']); // limpiar carrito

    header("Location: mis_pedidos.php");
    exit;

} catch (Exception $e) {
    $pdo->rollBack();
    die("Error crítico al procesar tu pedido: " . $e->getMessage());
}