<?php
session_start();
include 'conexion.php';

if (isset($_POST['confirmar']) && !empty($_SESSION['carrito'])) {
    $usuario_id = $_SESSION['usuario_id'];

    $codigo_recogida = strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 8));
    
    try {
        $pdo->beginTransaction();
        
        //  (30 minutos de reogida)
        $stmt = $pdo->prepare("INSERT INTO pedidos (usuario_id, codigo_recogida, total, expira_en) VALUES (?, ?, 0, DATE_ADD(CURRENT_TIMESTAMP, INTERVAL 30 MINUTE))");
        $stmt->execute([$usuario_id, $codigo_recogida]);
        $pedido_id = $pdo->lastInsertId();
        $total_pedido = 0;

        foreach ($_SESSION['carrito'] as $id_p => $cant) {
            $prod = $pdo->prepare("SELECT precio, stock FROM productos WHERE id = ? FOR UPDATE");
            $prod->execute([$id_p]);
            $p = $prod->fetch();

            if ($p['stock'] < $cant) {
                throw new Exception("Lo sentimos, no hay stock suficiente de uno de tus productos.");
            }

            $subtotal = $p['precio'] * $cant;
            $total_pedido += $subtotal;

            $pdo->prepare("INSERT INTO detalle_pedidos (pedido_id, producto_id, cantidad, precio_unitario) VALUES (?, ?, ?, ?)")
                ->execute([$pedido_id, $id_p, $cant, $p['precio']]);

            $pdo->prepare("UPDATE productos SET stock = stock - ? WHERE id = ?")->execute([$cant, $id_p]);
        }

        $pdo->prepare("UPDATE pedidos SET total = ? WHERE id = ?")->execute([$total_pedido, $pedido_id]);
        
        $pdo->commit();
        
        unset($_SESSION['carrito']);
        
        die("
        <!DOCTYPE html>
        <html lang='es'>
        <head>
            <meta charset='UTF-8'>
            <title>Pedido Confirmado - Cafetería</title>
            <style>
                body { font-family: 'Segoe UI', sans-serif; background: #f7f5f0; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
                .ticket { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); text-align: center; max-width: 400px; }
                .code { background: #efebe9; font-size: 32px; font-family: monospace; font-weight: bold; color: #5d4037; padding: 15px; border-radius: 8px; border: 2px dashed #8d6e63; margin: 20px 0; letter-spacing: 2px; }
                .alerta-tiempo { color: #b71c1c; font-weight: bold; background: #ffebee; padding: 10px; border-radius: 6px; margin-bottom: 20px; font-size: 14px; line-height: 1.4; }
                a { display: inline-block; padding: 12px 24px; background: #6d4c41; color: white; text-decoration: none; border-radius: 6px; font-weight: bold; transition: background 0.2s; }
                a:hover { background: #5d4037; }
            </style>
        </head>
        <body>
            <div class='ticket'>
                <h2 style='color:#5d4037; margin:0;'> ¡Pedido Exitoso!</h2>
                <p style='color:#795548;'>Muestra este código en la barra para recibir tu orden:</p>
                <div class='code'>$codigo_recogida</div>
                <div class='alerta-tiempo'> Tienes un límite de 30 minutos para recogerlo. Si expira, el pedido se cancelará y los productos volverán al mostrador.</div>
                <a href='index.php'>Volver al Menú</a>
            </div>
        </body>
        </html>");
        
    } catch (Exception $e) {
        $pdo->rollBack();
        die("<div style='font-family:sans-serif; text-align:center; margin-top:50px; color:#d32f2f;'><h2>Error: " . $e->getMessage() . "</h2><a href='carrito.php'>Regresar al carrito</a></div>");
    }
}

if (!isset($_SESSION['carrito']) || empty($_SESSION['carrito'])) {
    die("
    <div style='font-family:sans-serif; text-align:center; margin-top:80px; color:#5d4037;'>
        <h2>Tu carrito está vacío 🛒</h2>
        <a href='index.php' style='color:#8d6e63; font-weight:bold; text-decoration:none;'>← Volver al menú de la cafetería</a>
    </div>");
}

$ids = array_keys($_SESSION['carrito']);
$in = implode(',', array_fill(0, count($ids), '?'));
$stmt = $pdo->prepare("SELECT * FROM productos WHERE id IN ($in)");
$stmt->execute($ids);
$productos = $stmt->fetchAll();
$total = 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tu Carrito - Cafetería</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background-color: #fdfbf7; color: #3e2723; margin: 0; padding: 20px; }
        .wrapper { max-width: 700px; margin: 40px auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,0.03); }
        h2 { color: #5d4037; margin-top: 0; border-bottom: 2px solid #efebe9; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th { text-align: left; padding: 12px; background: #f5f5f5; color: #5d4037; font-weight: bold; }
        td { padding: 12px; border-bottom: 1px solid #efebe9; }
        .total-row { font-size: 18px; font-weight: bold; background: #fafafa; color: #3e2723; }
        .actions { display: flex; justify-content: space-between; align-items: center; margin-top: 20px; }
        .back-link { color: #8d6e63; text-decoration: none; font-weight: bold; font-size: 15px; }
        .back-link:hover { text-decoration: underline; }
        .confirm-btn { background: #2e7d32; color: white; border: none; padding: 12px 24px; border-radius: 6px; font-size: 16px; font-weight: bold; cursor: pointer; transition: background 0.2s; }
        .confirm-btn:hover { background: #1b5e20; }
    </style>
</head>
<body>
    <div class="wrapper">
        <h2>🛒 Tu Carrito de Compras</h2>
        <table>
            <tr>
                <th>Producto</th>
                <th>Precio</th>
                <th>Cantidad</th>
                <th>Subtotal</th>
            </tr>
            <?php foreach ($productos as $p): 
                $cant = $_SESSION['carrito'][$p['id']];
                $sub = $p['precio'] * $cant; 
                $total += $sub;
            ?>
            <tr>
                <td><b><?= htmlspecialchars($p['nombre']) ?></b></td>
                <td>$<?= number_format($p['precio'], 2) ?></td>
                <td><?= $cant ?></td>
                <td>$<?= number_format($sub, 2) ?></td>
            </tr>
            <?php endforeach; ?>
            <tr class="total-row">
                <td colspan="3" align="right">Total a pagar:</td>
                <td>$<?= number_format($total, 2) ?></td>
            </tr>
        </table>
        
        <div class="actions">
            <a href="index.php" class="back-link">← Volver al menú</a>
            <form method="POST">
                <button type="submit" name="confirmar" class="confirm-btn">Confirmar Pedido </button>
            </form>
        </div>
    </div>
</body>
</html>