<?php
include '../config/db.php';
include '../includes/header.php';

// Obtener todas las ventas detalladas
$query = "SELECT p.*, l.nombre_lote 
          FROM productos p 
          JOIN lotes l ON p.lote_id = l.id 
          WHERE p.estado = 'Vendido' 
          ORDER BY p.id DESC";
$result = mysqli_query($conn, $query);

// Totales de ventas y ganancias
$total_query = "SELECT SUM(precio_venta) as total_ventas, 
                SUM(precio_venta - precio_compra) as total_ganancia 
                FROM productos WHERE estado = 'Vendido'";
$total_res = mysqli_fetch_assoc(mysqli_query($conn, $total_query));
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-shopping-cart text-success me-2"></i>Detalle de Ventas</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="../index.php" class="btn btn-sm btn-outline-secondary shadow-sm">
            <i class="fas fa-arrow-left me-1"></i> Volver al Dashboard
        </a>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card shadow-sm border-0 bg-success text-white p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-white-50 small text-uppercase fw-bold">Total Recaudado</div>
                    <div class="h2 fw-bold mb-0 text-white">$
                        <?php echo number_format($total_res['total_ventas'] ?? 0, 2); ?>
                    </div>
                </div>
                <i class="fas fa-cash-register fa-3x text-white-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm border-0 bg-info text-white p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-white-50 small text-uppercase fw-bold">Ganancia Neta</div>
                    <div class="h2 fw-bold mb-0 text-white">$
                        <?php echo number_format($total_res['total_ganancia'] ?? 0, 2); ?>
                    </div>
                </div>
                <i class="fas fa-hand-holding-usd fa-3x text-white-50"></i>
            </div>
        </div>
    </div>
</div>

<div class="card shadow border-0 overflow-hidden">
    <div class="card-header bg-white py-3">
        <h6 class="m-0 font-weight-bold text-primary">Registro Detallado de lo Realizado</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle datatable" width="100%">
                <thead class="bg-light">
                    <tr>
                        <th>Producto</th>
                        <th>Lote</th>
                        <th>Cliente</th>
                        <th>Precio Venta</th>
                        <th>Ganancia</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <?php $ganancia = $row['precio_venta'] - $row['precio_compra']; ?>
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
                            <td>
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-user-circle me-2 text-secondary"></i>
                                    <?php echo htmlspecialchars($row['cliente_nombre'] ?? 'Anonimo'); ?>
                                </div>
                            </td>
                            <td class="fw-bold text-success">$
                                <?php echo number_format($row['precio_venta'], 2); ?>
                            </td>
                            <td class="fw-bold text-info">+$
                                <?php echo number_format($ganancia, 2); ?>
                            </td>
                            <td>
                                <div class="btn-group shadow-sm">
                                    <a href="../productos/view.php?id=<?php echo $row['id']; ?>"
                                        class="btn btn-sm btn-outline-info border-0" title="Ver Detalles">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <span class="badge bg-primary rounded-pill px-3">
                                        <?php echo $row['estado']; ?>
                                    </span>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>