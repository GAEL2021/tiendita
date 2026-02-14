<?php
include '../config/db.php';
include '../includes/header.php';

// Auto-fix schema: check if 'estado' column exists, if not, add it
$check_estado = mysqli_query($conn, "SHOW COLUMNS FROM lotes LIKE 'estado'");
if (mysqli_num_rows($check_estado) == 0) {
    mysqli_query($conn, "ALTER TABLE lotes ADD COLUMN estado ENUM('Borrador', 'Activa', 'Completada', 'Liquidación') DEFAULT 'Activa'");
}

// Obtener lotes con conteo de prendas
$query = "SELECT l.*, 
          (SELECT COUNT(*) FROM productos p WHERE p.lote_id = l.id AND p.activo = 1) as total_prendas,
          (SELECT COUNT(*) FROM productos p WHERE p.lote_id = l.id AND p.activo = 1 AND p.estado = 'Vendido') as vendidas
          FROM lotes l ORDER BY l.fecha_compra DESC";
$result = mysqli_query($conn, $query);
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-file-invoice-dollar me-2 text-primary"></i>Registro de Compras Realizadas</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="create.php" class="btn btn-sm btn-outline-primary shadow-sm">
            <i class="fas fa-plus"></i> Nueva Compra
        </a>
    </div>
</div>

<?php if ($result && mysqli_num_rows($result) > 0): ?>
    <div class="card shadow border-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 datatable" width="100%">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">ID</th>
                        <th>Identificador</th>
                        <th>Fecha</th>
                        <th>Estatus</th>
                        <th>Prendas (📦/✅)</th>
                        <th>Inversión</th>
                        <th>Documento</th>
                        <th class="text-end pe-4">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td class="ps-4 text-muted small">#<?php echo $row['id']; ?></td>
                            <td class="fw-bold text-dark"><?php echo htmlspecialchars($row['nombre_lote']); ?></td>
                            <td class="small"><?php echo date('d/m/y', strtotime($row['fecha_compra'])); ?></td>
                            <td>
                                <?php
                                $estado = $row['estado'] ?: 'Activa';
                                $badgeClass = 'bg-success';
                                switch ($estado) {
                                    case 'Borrador':
                                        $badgeClass = 'bg-secondary';
                                        break;
                                    case 'Completada':
                                        $badgeClass = 'bg-primary';
                                        break;
                                    case 'Liquidación':
                                        $badgeClass = 'bg-danger';
                                        break;
                                }
                                ?>
                                <span
                                    class="badge rounded-pill <?php echo $badgeClass; ?> px-3 small opacity-75"><?php echo $estado; ?></span>
                            </td>
                            <td>
                                <a href="../productos/index.php?lote_id=<?php echo $row['id']; ?>" class="text-decoration-none"
                                    title="Ver prendas de este lote">
                                    <span class="fw-bold text-primary"><?php echo $row['vendidas']; ?></span>
                                    <span class="text-muted">/ <?php echo $row['total_prendas']; ?></span>
                                    <i class="fas fa-external-link-alt ms-1 small opacity-50"></i>
                                </a>
                            </td>
                            <td class="fw-bold text-success">$<?php echo number_format($row['inversion_total'], 2); ?></td>
                            <td>
                                <?php
                                $fid = $row['id'];
                                $f_count_query = "SELECT COUNT(*) as total FROM lotes_facturas WHERE lote_id = $fid";
                                $f_count_res = mysqli_query($conn, $f_count_query);
                                $f_count_data = mysqli_fetch_assoc($f_count_res);
                                $total_facturas = $f_count_data['total'];

                                if ($total_facturas > 0): ?>
                                    <a href="view.php?id=<?php echo $row['id']; ?>"
                                        class="btn btn-sm btn-outline-primary border-0 py-0">
                                        <i class="fas fa-file-invoice me-1"></i> <?php echo $total_facturas; ?> Doc(s)
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted small">Sin adjuntos</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end pe-4">
                                <div class="btn-group shadow-sm">
                                    <a href="../productos/create.php?lote_id=<?php echo $row['id']; ?>"
                                        class="btn btn-sm btn-outline-success border-0" title="Agregar Prenda a este lote">
                                        <i class="fas fa-plus-circle"></i>
                                    </a>
                                    <a href="edit.php?id=<?php echo $row['id']; ?>"
                                        class="btn btn-sm btn-outline-warning border-0" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="delete.php?id=<?php echo $row['id']; ?>"
                                        class="btn btn-sm btn-outline-danger border-0" title="Eliminar"
                                        onclick="return confirm('¿Estás seguro de eliminar esta compra? Se eliminarán también sus prendas.')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                    <a href="view.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-info border-0"
                                        title="Ver Detalles">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php else: ?>
    <div class="card shadow border-0">
        <div class="card-body text-center py-5">
            <i class="fas fa-folder-open fa-3x text-light mb-3"></i>
            <h4 class="text-muted">No hay compras registradas</h4>
            <p class="text-muted lead">Para comenzar, registre su primera compra de mercadería.</p>
            <a href="create.php" class="btn btn-primary btn-sm mt-3">Registrar Primera Compra</a>
        </div>
    </div>
<?php endif; ?>

<?php
include '../includes/footer.php';
?>