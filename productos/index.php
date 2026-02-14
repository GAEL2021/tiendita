<?php
include '../config/db.php';
include '../includes/header.php';

// Obtener prendas (con filtro opcional por lote)
$lote_id_filter = isset($_GET['lote_id']) ? (int) $_GET['lote_id'] : null;
$where_clause = "WHERE p.activo = 1";
if ($lote_id_filter) {
    $where_clause .= " AND p.lote_id = $lote_id_filter";
}

$query = "SELECT p.*, l.nombre_lote FROM productos p JOIN lotes l ON p.lote_id = l.id $where_clause ORDER BY p.fecha_registro DESC";
$result = mysqli_query($conn, $query);

// Obtener nombre del lote si está filtrado
$lote_nombre_header = "";
if ($lote_id_filter) {
    $l_name_query = "SELECT nombre_lote FROM lotes WHERE id = $lote_id_filter";
    $l_res = mysqli_query($conn, $l_name_query);
    if ($l_row = mysqli_fetch_assoc($l_res)) {
        $lote_nombre_header = " en " . $l_row['nombre_lote'];
    }
}
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Catálogo de Prendas<span class="text-primary"><?php echo $lote_nombre_header; ?></span></h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <?php if ($lote_id_filter): ?>
            <a href="index.php" class="btn btn-sm btn-outline-danger me-2 shadow-sm">
                <i class="fas fa-times-circle"></i> Quitar Filtro
            </a>
        <?php endif; ?>
        <a href="create.php<?php echo $lote_id_filter ? '?lote_id=' . $lote_id_filter : ''; ?>"
            class="btn btn-sm btn-outline-primary shadow-sm">
            <i class="fas fa-plus"></i> Nueva Prenda
        </a>
    </div>
</div>

<?php if (mysqli_num_rows($result) > 0): ?>
    <div class="card shadow border-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 datatable" width="100%">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Prenda / Referencia</th>
                        <th>Marca / Talla</th>
                        <th>Lote</th>
                        <th>Precio Compra</th>
                        <th>Precio Venta</th>
                        <th>Estado</th>
                        <th>Cliente</th>
                        <th class="text-end pe-4">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="me-3">
                                        <?php if ($row['imagen_ruta']): ?>
                                            <a href="../<?php echo htmlspecialchars($row['imagen_ruta']); ?>"
                                                data-lightbox="prendas"
                                                data-title="<?php echo htmlspecialchars($row['nombre']); ?>">
                                                <img src="../<?php echo htmlspecialchars($row['imagen_ruta']); ?>"
                                                    class="rounded shadow-sm" alt="<?php echo htmlspecialchars($row['nombre']); ?>"
                                                    style="width: 45px; height: 45px; object-fit: cover;">
                                            </a>
                                        <?php else: ?>
                                            <div class="rounded bg-light d-flex align-items-center justify-content-center shadow-sm"
                                                style="width: 45px; height: 45px;">
                                                <i class="fas fa-image text-muted"></i>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark"><?php echo htmlspecialchars($row['nombre']); ?></div>
                                        <small class="text-muted">ID: #<?php echo $row['id']; ?></small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="small fw-bold text-primary"><?php echo htmlspecialchars($row['marca'] ?: '-'); ?>
                                </div>
                                <div class="badge bg-light text-dark border-0 p-0">
                                    <?php echo htmlspecialchars($row['talla'] ?: '-'); ?>
                                </div>
                            </td>
                            <td><span
                                    class="badge bg-light text-dark border"><?php echo htmlspecialchars($row['nombre_lote']); ?></span>
                            </td>
                            <td class="fw-bold text-muted">$<?php echo number_format($row['precio_compra'], 2); ?></td>
                            <td class="fw-bold text-primary">$<?php echo number_format($row['precio_venta'], 2); ?></td>
                            <td>
                                <?php
                                $badgeClass = 'bg-secondary';
                                switch ($row['estado']) {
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
                                    class="badge rounded-pill <?php echo $badgeClass; ?> px-3"><?php echo $row['estado']; ?></span>
                            </td>
                            <td>
                                <?php if ($row['cliente_nombre']): ?>
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-user-circle me-2 text-secondary"></i>
                                        <?php echo htmlspecialchars($row['cliente_nombre']); ?>
                                    </div>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end pe-4">
                                <div class="btn-group shadow-sm">
                                    <a href="view.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-info border-0"
                                        title="Ver Detalles">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="edit.php?id=<?php echo $row['id']; ?><?php echo $lote_id_filter ? '&lote_id_filter=' . $lote_id_filter : ''; ?>"
                                        class="btn btn-sm btn-outline-warning border-0" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="delete.php?id=<?php echo $row['id']; ?><?php echo $lote_id_filter ? '&lote_id=' . $lote_id_filter : ''; ?>"
                                        class="btn btn-sm btn-outline-danger border-0" title="Eliminar"
                                        onclick="return confirm('¿Estás seguro de eliminar esta prenda?')">
                                        <i class="fas fa-trash"></i>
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
            <i class="fas fa-box-open fa-3x text-light mb-3"></i>
            <h4 class="text-muted">No hay prendas registradas</h4>
            <p class="text-muted lead">Parece que no hay prendas que coincidan con los criterios actuales.</p>
            <a href="create.php<?php echo $lote_id_filter ? '?lote_id=' . $lote_id_filter : ''; ?>"
                class="btn btn-primary btn-sm mt-2">Agregar Primera Prenda</a>
        </div>
    </div>
<?php endif; ?>

<?php
include '../includes/footer.php';
?>