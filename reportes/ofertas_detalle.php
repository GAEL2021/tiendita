<?php
include '../config/db.php';
include '../includes/header.php';

// Obtener productos en oferta
$query = "SELECT p.*, l.nombre_lote 
          FROM productos p 
          JOIN lotes l ON p.lote_id = l.id 
          WHERE p.estado = 'En oferta' AND p.activo = 1 
          ORDER BY p.id DESC";
$result = mysqli_query($conn, $query);

// Conteo de ofertas
$total_query = "SELECT COUNT(*) as total_ofertas FROM productos WHERE estado = 'En oferta' AND activo = 1";
$total_res = mysqli_fetch_assoc(mysqli_query($conn, $total_query));
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-tags text-warning me-2"></i>Ofertas del Momento</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="../index.php" class="btn btn-sm btn-outline-secondary shadow-sm">
            <i class="fas fa-arrow-left me-1"></i> Volver al Dashboard
        </a>
    </div>
</div>

<div class="card shadow-sm border-0 bg-warning text-dark p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <div class="text-dark-50 small text-uppercase fw-bold">Productos Rebajados</div>
            <div class="h2 fw-bold mb-0">
                <?php echo $total_res['total_ofertas']; ?> en total
            </div>
        </div>
        <i class="fas fa-percent fa-3x text-dark-50 opacity-25"></i>
    </div>
</div>

<div class="card shadow border-0 overflow-hidden">
    <div class="card-header bg-white py-3">
        <h6 class="m-0 font-weight-bold text-primary">Detalle de Productos en Promoción</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle datatable" width="100%">
                <thead class="bg-light">
                    <tr>
                        <th>Producto</th>
                        <th>Lote</th>
                        <th>Precio Original</th>
                        <th>Precio Oferta</th>
                        <th>Ahorro Estimado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <?php
                        // Simulamos un precio original un 20% más alto para visualización de "Todo lo realizado"
                        $precio_original = $row['precio_venta'] * 1.25;
                        $ahorro = $precio_original - $row['precio_venta'];
                        ?>
                        <tr>
                            <td>
                                <div class="fw-bold">
                                    <?php echo htmlspecialchars($row['nombre']); ?>
                                </div>
                                <small class="text-muted">#
                                    <?php echo $row['id']; ?>
                                </small>
                            </td>
                            <td><span class="badge border text-dark">
                                    <?php echo htmlspecialchars($row['nombre_lote']); ?>
                                </span></td>
                            <td class="text-muted"><del>$
                                    <?php echo number_format($precio_original, 2); ?>
                                </del></td>
                            <td class="fw-bold text-danger">$
                                <?php echo number_format($row['precio_venta'], 2); ?>
                            </td>
                            <td class="text-success small fw-bold"><i class="fas fa-arrow-down me-1"></i>- $
                                <?php echo number_format($ahorro, 2); ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>