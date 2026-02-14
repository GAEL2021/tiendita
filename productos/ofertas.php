<?php
include '../config/db.php';
include '../includes/header.php';

// Obtener productos en oferta agrupados por lote
$query = "SELECT p.*, l.nombre_lote 
          FROM productos p 
          JOIN lotes l ON p.lote_id = l.id 
          WHERE p.estado = 'En oferta' AND p.activo = 1 
          ORDER BY l.nombre_lote, p.nombre";
$result = mysqli_query($conn, $query);

$ofertas_por_lote = [];
while ($row = mysqli_fetch_assoc($result)) {
    $ofertas_por_lote[$row['nombre_lote']][] = $row;
}
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-tags text-warning me-2"></i>Prendas en Oferta / Sale</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="../index.php" class="btn btn-sm btn-outline-secondary shadow-sm">
            <i class="fas fa-arrow-left me-1"></i> Volver
        </a>
    </div>
</div>

<?php if (empty($ofertas_por_lote)): ?>
    <div class="card shadow-sm border-0 py-5 text-center">
        <div class="card-body">
            <i class="fas fa-search fa-4x text-light mb-3"></i>
            <h4 class="text-muted">No hay ofertas activas</h4>
            <p class="text-muted lead">Parece que no hay prendas marcadas "En oferta" en este momento.</p>
            <a href="index.php" class="btn btn-primary mt-3">Ir al Catálogo de Prendas</a>
        </div>
    </div>
<?php else: ?>
    <?php foreach ($ofertas_por_lote as $lote_nombre => $productos): ?>
        <div class="card shadow-sm border-0 mb-4 overflow-hidden">
            <div class="card-header bg-light py-3 border-0">
                <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-cubes text-primary me-2"></i>Lote:
                    <?php echo htmlspecialchars($lote_nombre); ?>
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light small text-uppercase fw-bold text-secondary">
                            <tr>
                                <th class="ps-4">Prenda / Referencia</th>
                                <th class="text-center">Precio Original</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($productos as $p): ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center py-2">
                                            <div class="me-3">
                                                <?php if ($p['imagen_ruta']): ?>
                                                    <img src="../<?php echo htmlspecialchars($p['imagen_ruta']); ?>"
                                                        class="rounded shadow-sm" style="width: 50px; height: 50px; object-fit: cover;">
                                                <?php else: ?>
                                                    <div class="rounded bg-light d-flex align-items-center justify-content-center shadow-sm"
                                                        style="width: 50px; height: 50px;">
                                                        <i class="fas fa-image text-muted"></i>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark"><?php echo htmlspecialchars($p['nombre']); ?></div>
                                                <span class="badge bg-info text-dark rounded-pill px-3">OFERTA</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center fw-bold text-primary">
                                        $<?php echo number_format($p['precio_venta'], 2); ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group shadow-sm">
                                            <a href="edit.php?id=<?php echo $p['id']; ?>"
                                                class="btn btn-sm btn-outline-warning border-0" title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="index.php" class="btn btn-sm btn-outline-primary border-0"
                                                title="Ver en Inventario">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php
include '../includes/footer.php';
?>