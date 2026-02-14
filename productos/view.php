<?php
include '../config/db.php';
include '../includes/header.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = (int) $_GET['id'];
$query = "SELECT p.*, l.nombre_lote 
          FROM productos p 
          JOIN lotes l ON p.lote_id = l.id 
          WHERE p.id = $id AND p.activo = 1";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    echo "<div class='alert alert-danger'>Producto no encontrado.</div>";
    include '../includes/footer.php';
    exit();
}

$p = mysqli_fetch_assoc($result);

// Color de badge según estado
$badgeClass = 'bg-secondary';
$statusLabel = $p['estado'];
switch ($p['estado']) {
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
        $statusLabel = 'OFERTA 🔥';
        break;
}
?>

<style>
    .product-image-container {
        position: relative;
        border-radius: 12px;
        overflow: hidden;
        background: #f8f9fa;
        min-height: 500px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .overlay-info {
        position: absolute;
        bottom: 20px;
        left: 20px;
        right: 20px;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        padding: 20px;
        border-radius: 15px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        z-index: 10;
        transition: all 0.3s ease;
    }

    .sale-ribbon {
        position: absolute;
        top: 20px;
        right: -35px;
        background: #ffc107;
        color: #000;
        padding: 8px 45px;
        transform: rotate(45deg);
        font-weight: 900;
        font-size: 0.9rem;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        z-index: 15;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .product-price-tag {
        font-size: 2.2rem;
        font-weight: 800;
        color: #1877F2;
        line-height: 1;
    }

    .product-title-overlay {
        font-size: 1.4rem;
        font-weight: 700;
        color: #212529;
        margin-bottom: 5px;
    }

    @media print {
        .no-print {
            display: none !important;
        }

        .overlay-info {
            background: white !important;
            box-shadow: none !important;
        }
    }
</style>

<div class="container-fluid py-2">
    <!-- Action Bar / No Print -->
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent p-0 mb-0">
                <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none text-muted"><i
                            class="fas fa-th-list me-1"></i>Catálogo</a></li>
                <li class="breadcrumb-item active" aria-current="page">Captura de Producto</li>
            </ol>
        </nav>
        <div class="btn-group shadow-sm">
            <button id="download-btn" class="btn btn-outline-success border-0 bg-white shadow-sm">
                <i class="fas fa-download me-2"></i>Descargar Imagen (Social Media)
            </button>
            <a href="edit.php?id=<?php echo $p['id']; ?>" class="btn btn-outline-primary border-0 bg-white ms-2">
                <i class="fas fa-edit me-2"></i>Editar
            </a>
        </div>
    </div>

    <div class="row g-4 justify-content-center">
        <!-- Main Poster Card -->
        <div class="col-lg-8">
            <div class="product-image-container shadow-lg">
                <?php if ($p['estado'] == 'En oferta'): ?>
                    <div class="sale-ribbon">Oferta Especial</div>
                <?php endif; ?>

                <?php if ($p['imagen_ruta']): ?>
                    <img src="../<?php echo htmlspecialchars($p['imagen_ruta']); ?>" class="img-fluid"
                        style="width: 100%; height: 100%; object-fit: contain;" alt="Producto">
                <?php else: ?>
                    <i class="fas fa-image fa-10x text-muted opacity-25"></i>
                <?php endif; ?>

                <!-- Overlay con Información Directa (Perfecto para capturas) -->
                <div class="overlay-info">
                    <div class="row align-items-center">
                        <div class="col">
                            <span class="badge rounded-pill <?php echo $badgeClass; ?> px-3 py-1 mb-2">
                                <?php echo $statusLabel; ?>
                            </span>
                            <div class="product-title-overlay"><?php echo htmlspecialchars($p['nombre']); ?></div>
                            <div class="d-flex gap-3 small text-muted font-monospace">
                                <span><i
                                        class="fas fa-copyright me-1"></i><?php echo htmlspecialchars($p['marca'] ?: '-'); ?></span>
                                <span><i
                                        class="fas fa-compress me-1"></i><?php echo htmlspecialchars($p['talla'] ?: '-'); ?></span>

                            </div>
                        </div>
                        <div class="col-auto text-end">
                            <div class="text-muted small fw-bold mb-0">PRECIO ESPECIAL</div>
                            <div class="product-price-tag">$<?php echo number_format($p['precio_venta'], 2); ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-4 text-center no-print text-muted small">
                <i class="fas fa-info-circle me-1"></i> Tip: Puedes usar <strong>Windows + Shift + S</strong> para
                capturar esta área y publicarla en tus redes.
            </div>
        </div>

        <!-- Columna Lateral - Detalles adicionales (No se incluyen en la captura principal si se recorta) -->
        <div class="col-lg-4 no-print">
            <div class="card border-0 shadow-sm p-4" style="border-radius: 12px;">
                <h5 class="fw-bold mb-4">Gestión Interna</h5>

                <div class="mb-3">
                    <label class="small text-muted d-block">Cliente / Encargo</label>
                    <div class="fw-bold fs-5"><?php echo htmlspecialchars($p['cliente_nombre'] ?: 'Disponible'); ?>
                    </div>
                </div>

                <div class="row g-2 mb-4">
                    <div class="col-6">
                        <div class="p-3 bg-light rounded text-center">
                            <div class="small text-muted">Costo</div>
                            <div class="fw-bold">$<?php echo number_format($p['precio_compra'], 2); ?></div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-light rounded text-center">
                            <div class="small text-muted">Margen</div>
                            <div class="fw-bold text-success">
                                <?php echo number_format($p['porcentaje_ganancia'], 1); ?>%
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <button
                        onclick="navigator.clipboard.writeText('<?php echo htmlspecialchars($p['nombre']); ?> - $<?php echo number_format($p['precio_venta'], 2); ?>'); alert('Detalles copiados para redes sociales');"
                        class="btn btn-primary py-3 fw-bold border-0 shadow-sm"
                        style="background: #1877F2; border-radius: 8px;">
                        <i class="fas fa-copy me-2"></i>Copiar Texto Publicación
                    </button>
                    <a href="index.php" class="btn btn-light py-2 fw-bold border-0">
                        <i class="fas fa-arrow-left me-2"></i>Cerrar Vista
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- html2canvas Library -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script>
    document.getElementById('download-btn').addEventListener('click', function () {
        const target = document.querySelector('.product-image-container');

        // Desactivar lightbox temporalmente si es necesario o asegurar que no interfiera
        html2canvas(target, {
            useCORS: true,
            scale: 2, // Mejor calidad
            backgroundColor: "#f8f9fa",
            logging: false
        }).then(canvas => {
            const link = document.createElement('a');
            link.download = '<?php echo htmlspecialchars($p["nombre"]); ?>_post.png';
            link.href = canvas.toDataURL("image/png");
            link.click();
        });
    });
</script>

<?php include '../includes/footer.php'; ?>