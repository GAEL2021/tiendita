<?php
include '../config/db.php';
include '../includes/header.php';

// Obtener todos los lotes para el filtro
$lotes_list_query = "SELECT id, nombre_lote FROM lotes ORDER BY nombre_lote";
$lotes_list_result = mysqli_query($conn, $lotes_list_query);

// Obtener lote seleccionado
$selected_lote_id = isset($_GET['lote_id']) ? (int) $_GET['lote_id'] : 0;

$where_clause = "WHERE activo = 1";
if ($selected_lote_id > 0) {
    $where_clause .= " AND lote_id = $selected_lote_id";
}

// 1. Resumen por Estado (Sumas totales)
$status_query = "SELECT estado, COUNT(*) as total_items, SUM(precio_venta) as suma_venta, SUM(precio_compra) as suma_compra 
                 FROM productos $where_clause GROUP BY estado";
$status_result = mysqli_query($conn, $status_query);

// 2. Resumen por Lote / Colección
$lote_filter = "";
if ($selected_lote_id > 0) {
    $lote_filter = "WHERE l.id = $selected_lote_id";
}

$lote_query = "SELECT l.nombre_lote, COUNT(p.id) as total_productos, 
               SUM(p.precio_compra) as inversion_lote, 
               SUM(p.precio_venta) as venta_potencial_lote
               FROM lotes l
               LEFT JOIN productos p ON l.id = p.lote_id AND p.activo = 1
               $lote_filter
               GROUP BY l.id, l.nombre_lote";
$lote_result = mysqli_query($conn, $lote_query);

// Totales generales para el Dashboard
$totals_query = "SELECT 
    SUM(precio_compra) as total_inversion, 
    SUM(precio_venta) as total_potencial,
    SUM(CASE WHEN estado = 'Vendido' THEN precio_venta ELSE 0 END) as ventas_reales,
    SUM(CASE WHEN estado = 'Vendido' THEN (precio_venta - precio_compra) ELSE 0 END) as ganancia_real,
    SUM(CASE WHEN estado != 'Vendido' THEN (precio_venta - precio_compra) ELSE 0 END) as ganancia_potencial,
    COUNT(*) as total_prods,
    COUNT(CASE WHEN estado = 'Vendido' THEN 1 END) as prods_vendidos,
    COUNT(CASE WHEN estado = 'En venta' THEN 1 END) as prods_en_venta,
    COUNT(CASE WHEN estado = 'Reservado' THEN 1 END) as prods_reservados
    FROM productos $where_clause";
$totals_res = mysqli_fetch_assoc(mysqli_query($conn, $totals_query));
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-chart-pie text-success me-2"></i>Reportes Financieros</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="../index.php" class="btn btn-sm btn-outline-secondary shadow-sm">
            <i class="fas fa-arrow-left me-1"></i> Volver
        </a>
    </div>
</div>

<!-- Filtro por Lote -->
<div class="card shadow-sm border-0 mb-4 bg-light">
    <div class="card-body py-3">
        <form action="" method="GET" class="row align-items-center g-3">
            <div class="col-auto">
                <label class="fw-bold text-dark"><i class="fas fa-filter me-2 text-primary"></i>Colección /
                    Lote:</label>
            </div>
            <div class="col-md-4">
                <select name="lote_id" class="form-select shadow-sm" onchange="this.form.submit()">
                    <option value="0">--- Todos los Lotes ---</option>
                    <?php while ($lote = mysqli_fetch_assoc($lotes_list_result)): ?>
                        <option value="<?php echo $lote['id']; ?>" <?php echo ($selected_lote_id == $lote['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($lote['nombre_lote']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <?php if ($selected_lote_id > 0): ?>
                <div class="col-auto">
                    <a href="index.php" class="btn btn-link text-decoration-none text-muted p-0 ms-2">
                        <i class="fas fa-times-circle me-1"></i> Quitar filtro
                    </a>
                </div>
            <?php endif; ?>
        </form>
    </div>
</div>

<!-- Resumen General - FASHION INSIGHTS -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm border-0 bg-primary text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div class="small text-white-50 fw-bold uppercase">Inversión</div>
                    <i class="fas fa-wallet text-white-50"></i>
                </div>
                <div class="h3 fw-bold mb-0 text-white">
                    $<?php echo number_format($totals_res['total_inversion'] ?? 0, 2); ?></div>
                <div class="small mt-2 text-white-50">Costo total acumulado</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0 bg-success text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div class="small text-white-50 fw-bold uppercase">Ventas Reales</div>
                    <i class="fas fa-cash-register text-white-50"></i>
                </div>
                <div class="h3 fw-bold mb-0 text-white">
                    $<?php echo number_format($totals_res['ventas_reales'] ?? 0, 2); ?></div>
                <div class="small mt-2 text-white-50">Ingresos por ventas finalizadas</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0 bg-info text-white h-100 text-dark">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div class="small text-dark-50 fw-bold uppercase">Ganancia Real</div>
                    <i class="fas fa-hand-holding-dollar text-dark-50"></i>
                </div>
                <div class="h3 fw-bold mb-0 text-dark">
                    $<?php echo number_format($totals_res['ganancia_real'] ?? 0, 2); ?></div>
                <div class="small mt-2 text-dark-50">Beneficio neto actual</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0 bg-warning text-white h-100 text-dark">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div class="small text-dark-50 fw-bold uppercase">Venta Potencial</div>
                    <i class="fas fa-chart-line text-dark-50"></i>
                </div>
                <div class="h3 fw-bold mb-0 text-dark">
                    $<?php echo number_format($totals_res['total_potencial'] ?? 0, 2); ?></div>
                <div class="small mt-2 text-dark-50">Ganancia proyectada:
                    $<?php echo number_format($totals_res['ganancia_potencial'] ?? 0, 2); ?></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card shadow-sm border-0 bg-white p-3 border-start border-4 border-primary">
            <div class="d-flex align-items-center">
                <div class="rounded-circle bg-light p-3 me-3">
                    <i class="fas fa-box text-primary"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Prendas</div>
                    <div class="h5 fw-bold mb-0"><?php echo $totals_res['total_prods']; ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-0 bg-white p-3 border-start border-4 border-success">
            <div class="d-flex align-items-center">
                <div class="rounded-circle bg-light p-3 me-3">
                    <i class="fas fa-check-double text-success"></i>
                </div>
                <div>
                    <div class="text-muted small">Ventas Finalizadas</div>
                    <div class="h5 fw-bold mb-0"><?php echo $totals_res['prods_vendidos']; ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-0 bg-white p-3 border-start border-4 border-warning">
            <div class="d-flex align-items-center">
                <div class="rounded-circle bg-light p-3 me-3">
                    <i class="fas fa-hourglass-half text-warning"></i>
                </div>
                <div>
                    <div class="text-muted small">En Stock / Reserva</div>
                    <div class="h5 fw-bold mb-0">
                        <?php echo $totals_res['prods_en_venta'] + $totals_res['prods_reservados']; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Sumas por Estado -->
    <div class="col-lg-5 mb-4">
        <div class="card shadow border-0">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-filter me-2"></i>Ventas por Estado</h6>
            </div>
            <div class="card-body">
                <?php if (mysqli_num_rows($status_result) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle datatable" width="100%">
                            <thead class="bg-light">
                                <tr>
                                    <th>Estado</th>
                                    <th class="text-center">Cant.</th>
                                    <th class="text-end">Suma Venta</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($s = mysqli_fetch_assoc($status_result)): ?>
                                    <tr>
                                        <td>
                                            <?php
                                            $badgeClass = 'bg-secondary';
                                            switch ($s['estado']) {
                                                case 'En venta':
                                                    $badgeClass = 'bg-success';
                                                    break;
                                                case 'Reservado':
                                                    $badgeClass = 'bg-warning text-dark';
                                                    break;
                                                case 'Vendido':
                                                    $badgeClass = 'bg-primary';
                                                    break;
                                                case 'Devuelto':
                                                    $badgeClass = 'bg-danger';
                                                    break;
                                                case 'En oferta':
                                                    $badgeClass = 'bg-info text-dark';
                                                    break;
                                            }
                                            ?>
                                            <span
                                                class="badge rounded-pill <?php echo $badgeClass; ?>"><?php echo $s['estado']; ?></span>
                                        </td>
                                        <td class="text-center fw-bold"><?php echo $s['total_items']; ?></td>
                                        <td class="text-end fw-bold text-dark">
                                            $<?php echo number_format($s['suma_venta'], 2); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4">
                        <i class="fas fa-info-circle fa-2x text-light mb-2"></i>
                        <p class="text-muted small mb-0">No hay datos de ventas disponibles.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Desglose por Lote -->
    <div class="col-lg-7 mb-4">
        <div class="card shadow border-0">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-layer-group me-2"></i>Resumen por
                    Colección
                </h6>
            </div>
            <div class="card-body">
                <?php if ($lote_result && mysqli_num_rows($lote_result) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle datatable" width="100%">
                            <thead class="bg-light">
                                <tr>
                                    <th>Colección</th>
                                    <th class="text-center">Cant.</th>
                                    <th class="text-end">Inversión</th>
                                    <th class="text-end">Venta Pot.</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($l = mysqli_fetch_assoc($lote_result)): ?>
                                    <tr>
                                        <td class="fw-bold"><?php echo htmlspecialchars($l['nombre_lote']); ?></td>
                                        <td class="text-center"><?php echo $l['total_productos']; ?></td>
                                        <td class="text-end text-muted small">
                                            $<?php echo number_format($l['inversion_lote'] ?? 0, 2); ?></td>
                                        <td class="text-end fw-bold text-primary">
                                            $<?php echo number_format($l['venta_potencial_lote'] ?? 0, 2); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4">
                        <i class="fas fa-layer-group fa-2x text-light mb-2"></i>
                        <p class="text-muted small mb-0">No hay colecciones registradas.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php
include '../includes/footer.php';
?>