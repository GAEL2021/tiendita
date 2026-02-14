<?php
include '../config/db.php';
include '../includes/header.php';

// Obtener todas las inversiones (todos los productos activos)
$query = "SELECT p.*, l.nombre_lote 
          FROM productos p 
          JOIN lotes l ON p.lote_id = l.id 
          WHERE p.activo = 1 
          ORDER BY p.id DESC";
$result = mysqli_query($conn, $query);

// Totales de inversión
$total_query = "SELECT SUM(precio_compra) as total_inversion,
                COUNT(*) as total_items
                FROM productos WHERE activo = 1";
$total_res = mysqli_fetch_assoc(mysqli_query($conn, $total_query));
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-dollar-sign text-danger me-2"></i>Desglose de Inversión</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="../index.php" class="btn btn-sm btn-outline-secondary shadow-sm">
            <i class="fas fa-arrow-left me-1"></i> Volver al Dashboard
        </a>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card shadow-sm border-0 bg-danger text-white p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-white-50 small text-uppercase fw-bold">Inversión Total</div>
                    <div class="h2 fw-bold mb-0 text-white">$
                        <?php echo number_format($total_res['total_inversion'] ?? 0, 2); ?>
                    </div>
                </div>
                <i class="fas fa-money-bill-wave fa-3x text-white-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm border-0 bg-dark text-white p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-white-50 small text-uppercase fw-bold">Items en Inventario</div>
                    <div class="h2 fw-bold mb-0 text-white">
                        <?php echo $total_res['total_items']; ?> Unid.
                    </div>
                </div>
                <i class="fas fa-clipboard-list fa-3x text-white-50"></i>
            </div>
        </div>
    </div>
</div>

<div class="card shadow border-0 overflow-hidden">
    <div class="card-header bg-white py-3">
        <h6 class="m-0 font-weight-bold text-primary">Inversiones por Producto y Lote</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle datatable" width="100%">
                <thead class="bg-light">
                    <tr>
                        <th>Producto</th>
                        <th>Lote</th>
                        <th>Costo de Compra</th>
                        <th>Precio de Venta</th>
                        <th>Estado Actual</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td>
                                <div class="fw-bold">
                                    <?php echo htmlspecialchars($row['nombre']); ?>
                                </div>
                                <small class="text-muted">ID: #
                                    <?php echo $row['id']; ?>
                                </small>
                            </td>
                            <td><span class="badge border text-dark">
                                    <?php echo htmlspecialchars($row['nombre_lote']); ?>
                                </span></td>
                            <td class="fw-bold text-danger">$
                                <?php echo number_format($row['precio_compra'], 2); ?>
                            </td>
                            <td class="text-muted">$
                                <?php echo number_format($row['precio_venta'], 2); ?>
                            </td>
                            <td>
                                <?php
                                $badgeClass = 'bg-secondary';
                                if ($row['estado'] == 'Vendido')
                                    $badgeClass = 'bg-primary';
                                if ($row['estado'] == 'En venta')
                                    $badgeClass = 'bg-success';
                                if ($row['estado'] == 'Reservado')
                                    $badgeClass = 'bg-warning text-dark';
                                ?>
                                <span class="badge <?php echo $badgeClass; ?> rounded-pill px-3">
                                    <?php echo $row['estado']; ?>
                                </span>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>