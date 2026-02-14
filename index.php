<?php
include 'includes/header.php';

// Consultas para el Dashboard
$lotes_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM lotes"))['total'];
$prods_stats = mysqli_fetch_assoc(mysqli_query($conn, "SELECT 
    COUNT(*) as total,
    COUNT(CASE WHEN estado = 'Vendido' THEN 1 END) as vendidos,
    COUNT(CASE WHEN estado = 'En venta' THEN 1 END) as disponibles,
    SUM(precio_compra) as inversion,
    SUM(CASE WHEN estado = 'Vendido' THEN (precio_venta - precio_compra) ELSE 0 END) as ganancia_neta
    FROM productos WHERE activo = 1"));

$clearance_rate = ($prods_stats['total'] > 0) ? round(($prods_stats['vendidos'] / $prods_stats['total']) * 100) : 0;
?>

<div class="row g-4">
    <div class="col-md-3">
        <div class="card dashboard-card border-0 shadow">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-white-50 small text-uppercase fw-bold">Compras</div>
                        <div class="h4 fw-bold mb-0"><?php echo $lotes_count; ?> Realizadas</div>
                    </div>
                    <i class="fas fa-boxes fa-2x text-white-50"></i>
                </div>
                <a class="stretched-link" href="<?php echo BASE_URL; ?>lotes/index.php"></a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card dashboard-card success border-0 shadow">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-white-50 small text-uppercase fw-bold">Prendas Vendidas</div>
                        <div class="h4 fw-bold mb-0"><?php echo $prods_stats['vendidos']; ?> Vendidas</div>
                    </div>
                    <i class="fas fa-shopping-cart fa-2x text-white-50"></i>
                </div>
                <a class="stretched-link" href="<?php echo BASE_URL; ?>reportes/ventas_detalle.php"></a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card dashboard-card warning border-0 shadow">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-white-50 small text-uppercase fw-bold">Prendas en Stock</div>
                        <div class="h4 fw-bold mb-0"><?php echo $prods_stats['disponibles']; ?> Disponibles</div>
                    </div>
                    <i class="fas fa-tags fa-2x text-white-50"></i>
                </div>
                <a class="stretched-link" href="<?php echo BASE_URL; ?>productos/index.php"></a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card dashboard-card danger border-0 shadow">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-white-50 small text-uppercase fw-bold">Ganancia Neta</div>
                        <div class="h4 fw-bold mb-0">$<?php echo number_format($prods_stats['ganancia_neta'], 2); ?>
                        </div>
                    </div>
                    <i class="fas fa-dollar-sign fa-2x text-white-50"></i>
                </div>
                <a class="stretched-link" href="<?php echo BASE_URL; ?>reportes/index.php"></a>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mt-1">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm p-4 bg-white h-100">
            <div class="d-flex align-items-center">
                <div class="rounded-circle bg-light p-3 me-3 text-primary">
                    <i class="fas fa-chart-pie fa-2x"></i>
                </div>
                <div class="flex-grow-1">
                    <div class="text-muted small fw-bold">Tasa de Desplazamiento</div>
                    <div class="progress mt-2" style="height: 10px; border-radius: 5px;">
                        <div class="progress-bar bg-primary" role="progressbar"
                            style="width: <?php echo $clearance_rate; ?>%;"
                            aria-valuenow="<?php echo $clearance_rate; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <div class="d-flex justify-content-between mt-1">
                        <span class="small text-muted"><?php echo $clearance_rate; ?>% del catálogo vendido</span>
                        <span class="small fw-bold text-primary"><?php echo $prods_stats['total']; ?> Prendas
                            Totales</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm p-4 bg-primary text-white h-100">
            <div class="d-flex align-items-center">
                <div class="rounded-circle bg-white bg-opacity-25 p-3 me-3">
                    <i class="fas fa-piggy-bank fa-2x"></i>
                </div>
                <div>
                    <div class="text-white-50 small fw-bold">Inversión Activa en Prendas</div>
                    <div class="h3 fw-bold mb-0">$<?php echo number_format($prods_stats['inversion'], 2); ?></div>
                    <div class="small text-white-50">Capital distribuido en prendas</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="mt-5 p-5 bg-white rounded shadow-sm border-0">
    <div class="row align-items-center">
        <div class="col-md-12">
            <h3 class="fw-bold mb-3 text-dark"><i class="fas fa-check-circle text-success me-2"></i>Bienvenido a FASHION
            </h3>
            <p class="text-muted lead mb-0">Su inventario está sincronizado y listo para ser gestionado de manera
                profesional.</p>
        </div>
    </div>
</div>

<?php
include 'includes/footer.php';
?>