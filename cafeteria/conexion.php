<?php
try {
     $pdo = new PDO("mysql:host=localhost;dbname=cafeteria;charset=utf8mb4", "root", "");
     $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
     $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
     die("Error de conexión: " . $e->getMessage());
}

function verificarPedidosVencidos($pdo) {
    try {
        $stmt = $pdo->query("SELECT id FROM pedidos WHERE estado = 'pendiente' AND expira_en <= CURRENT_TIMESTAMP");
        $pedidos_vencidos = $stmt->fetchAll();

        if (!empty($pedidos_vencidos)) {
            foreach ($pedidos_vencidos as $pedido) {
                $pedido_id = $pedido['id'];

                $pdo->beginTransaction();

                $stmtDetalle = $pdo->prepare("SELECT producto_id, cantidad FROM detalle_pedidos WHERE pedido_id = ?");
                $stmtDetalle->execute([$pedido_id]);
                $detalles = $stmtDetalle->fetchAll();

                foreach ($detalles as $item) {
                    $stmtRestaurar = $pdo->prepare("UPDATE productos SET stock = stock + ? WHERE id = ?");
                    $stmtRestaurar->execute([$item['cantidad'], $item['producto_id']]);
                }

                $stmtEliminar = $pdo->prepare("DELETE FROM pedidos WHERE id = ?");
                $stmtEliminar->execute([$pedido_id]);

                $pdo->commit();
            }
        }
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
    }
}

verificarPedidosVencidos($pdo);
?>