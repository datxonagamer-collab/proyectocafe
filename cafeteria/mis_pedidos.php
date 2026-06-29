<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];


try {
    $pdo->beginTransaction();
    $pdo->exec("
        UPDATE productos p
        INNER JOIN detalle_pedidos dp ON p.id = dp.producto_id
        INNER JOIN pedidos ped ON dp.pedido_id = ped.id
        SET p.stock = p.stock + dp.cantidad
        WHERE ped.estado = 'pendiente' AND ped.expira_en <= NOW()
    ");
    $pdo->exec("UPDATE pedidos SET estado = 'vencido' WHERE estado = 'pendiente' AND expira_en <= NOW()");
    $pdo->commit();
} catch (Exception $e) {
    $pdo->rollBack();
}
$query = $pdo->prepare("
    SELECT id, codigo_recogida, total, estado, creado_en, expira_en 
    FROM pedidos 
    WHERE usuario_id = ? 
    ORDER BY creado_en DESC
");
$query->execute([$usuario_id]);
$pedidos = $query->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Pedidos - Cafetería</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background-color: #f4f8fa; color: #2c3e50; margin: 0; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; }
        .header-box { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 2px solid #e2e8f0; padding-bottom: 10px; }
        .btn-volver { background: #3b82f6; color: white; text-decoration: none; padding: 10px 15px; border-radius: 6px; font-weight: bold; font-size: 14px; }
        .btn-volver:hover { background: #2563eb; }
        
        /* TARJETAS DE PEDIDOS */
        .card-pedido { background: white; border-radius: 12px; padding: 20px; margin-bottom: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.03); border: 1px solid #e2e8f0; }
        .pedido-header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #f1f5f9; padding-bottom: 10px; margin-bottom: 15px; }
        .codigo { font-size: 18px; font-weight: bold; color: #1e3a8a; background: #d0e1fd; padding: 4px 10px; border-radius: 6px; }
        
        /* ESTATUS COLORES */
        .estado { text-transform: uppercase; font-size: 12px; font-weight: bold; padding: 6px 12px; border-radius: 20px; letter-spacing: 0.5px; }
        .estado.pendiente { background: #fef3c7; color: #d97706; }
        .estado.vencido { background: #fee2e2; color: #dc2626; }
        .estado.entregado { background: #d1fae5; color: #065f46; }
        
        /* CAJAS DE TIEMPO */
        .timer-box { background: #fef2f2; border: 1px solid #fee2e2; color: #991b1b; padding: 12px; border-radius: 8px; margin-top: 15px; font-size: 14px; display: flex; align-items: center; justify-content: space-between; }
        .timer-clock { font-weight: bold; font-size: 16px; background: #fee2e2; padding: 2px 8px; border-radius: 4px; }
    </style>
</head>
<body>

<div class="container">
    <div class="header-box">
        <h2 style="color: #1e3a8a; margin: 0;">📋 Mi Historial de Pedidos</h2>
        <a href="index.php" class="btn-volver">⬅ Volver al Menú</a>
    </div>

    <?php if (empty($pedidos)): ?>
        <p style="text-align: center; color: #64748b; padding: 30px;">Aún no has realizado ningún pedido.</p>
    <?php else: ?>
        <?php foreach ($pedidos as $pedido): ?>
            <div class="card-pedido">
                <div class="pedido-header">
                    <div>
                        <span style="color: #64748b; font-size: 14px;">Código para Recoger:</span>
                        <span class="codigo"><?= htmlspecialchars($pedido['codigo_recogida']) ?></span>
                    </div>
                    <span class="estado <?= htmlspecialchars($pedido['estado']) ?>"><?= htmlspecialchars($pedido['estado']) ?></span>
                </div>
                
                <p style="margin: 6px 0;"><b>Fecha de Compra:</b> <?= date('d/m/Y H:i:s', strtotime($pedido['creado_en'])) ?></p>
                <p style="margin: 6px 0;"><b>Total Pagado:</b> <span style="color: #10b981; font-weight: bold;">$<?= number_format($pedido['total'], 2) ?></span></p>

                <?php if ($pedido['estado'] == 'pendiente' && !empty($pedido['expira_en'])): ?>
                    <div class="timer-box" style="background: #fffbeb; border-color: #fef3c7; color: #92400e;">
                        <span>⏳ Tiempo restante para recoger en mostrador:</span>
                        <span class="timer-clock" style="background: #fef3c7;" data-expire="<?= $pedido['expira_en'] ?>">Calculando...</span>
                    </div>
                <?php elseif ($pedido['estado'] == 'vencido'): ?>
                    <div class="timer-box" style="background: #f1f5f9; color: #64748b; border-color: #cbd5e1;">
                        <span>❌ El pedido venció. Los productos se reincorporaron al inventario disponible.</span>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const timers = document.querySelectorAll(".timer-clock");

    function actualizarTemporizadores() {
        const ahora = new Date().getTime();

        timers.forEach(timer => {
            const fechaExpiracionStr = timer.getAttribute("data-expire").replace(" ", "T");
            const tiempoExpiracion = new Date(fechaExpiracionStr).getTime();
            const diferencia = tiempoExpiracion - ahora;

            if (diferencia <= 0) {
                location.reload();
            } else {
                const minutos = Math.floor((diferencia % (1000 * 60 * 60)) / (1000 * 60));
                const segundos = Math.floor((diferencia % (1000 * 60)) / 1000);

                const minsFormateados = minutos < 10 ? "0" + minutos : minutos;
                const segsFormateados = segundos < 10 ? "0" + segundos : segundos;

                timer.innerHTML = minsFormateados + ":" + segsFormateados + " min";
            }
        });
    }

    actualizarTemporizadores();
    setInterval(actualizarTemporizadores, 1000);
});
</script>

</body>
</html>