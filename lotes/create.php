<?php
include '../config/db.php';
include '../includes/header.php';
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-cart-plus text-primary me-2"></i>Registrar Nueva Compra</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="index.php" class="btn btn-sm btn-outline-secondary shadow-sm">
            <i class="fas fa-arrow-left"></i> Volver al Listado
        </a>
    </div>
</div>

<div class="card shadow border-0">
    <div class="card-body p-4 p-md-5">
        <form action="store.php" method="POST" enctype="multipart/form-data">
            <div class="row g-4">
                <div class="col-md-4 mb-3">
                    <label for="nombre_lote" class="form-label"><i class="fas fa-file-signature me-2"></i>Identificador
                        de Compra</label>
                    <input type="text" class="form-control shadow-sm" id="nombre_lote" name="nombre_lote"
                        placeholder="Ej: Compra Importación Enero" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="fecha_compra" class="form-label"><i class="fas fa-calendar-alt me-2"></i>Fecha de
                        Adquisición</label>
                    <input type="date" class="form-control shadow-sm" id="fecha_compra" name="fecha_compra" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="estado" class="form-label"><i class="fas fa-info-circle me-2"></i>Estado Inicial</label>
                    <select class="form-select shadow-sm" id="estado" name="estado">
                        <option value="Borrador">Borrador</option>
                        <option value="Activa" selected>Activa</option>
                        <option value="Completada">Completada</option>
                        <option value="Liquidación">Liquidación</option>
                    </select>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-md-6 mb-3">
                    <label for="inversion_total" class="form-label"><i class="fas fa-coins me-2"></i>Monto de Inversión
                        Total ($)</label>
                    <div class="input-group shadow-sm">
                        <span class="input-group-text">$</span>
                        <input type="number" step="0.01" class="form-control" id="inversion_total"
                            name="inversion_total" placeholder="0.00" required>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="factura" class="form-label"><i class="fas fa-file-invoice me-2"></i>Adjuntar Facturas
                        (PDF/Imagen)</label>
                    <input type="file" class="form-control shadow-sm" id="factura" name="facturas[]"
                        accept="image/*,.pdf" multiple required>
                    <small class="text-muted">Puedes seleccionar varios archivos a la vez manteniendo presionado Ctrl o
                        Shift.</small>
                </div>
            </div>

            <div class="mb-4">
                <label for="descripcion" class="form-label"><i class="fas fa-align-left me-2"></i>Notas
                    Adicionales</label>
                <textarea class="form-control shadow-sm" id="descripcion" name="descripcion" rows="4"
                    placeholder="Detalles sobre el proveedor, tipo de prendas, etc."></textarea>
            </div>

            <hr class="my-4 opacity-25">

            <div class="d-grid gap-3 d-md-flex justify-content-md-end">
                <a href="index.php" class="btn btn-light btn-lg px-5">Cancelar</a>
                <button type="submit" class="btn btn-primary btn-lg px-5 shadow">
                    <i class="fas fa-save me-2"></i>Registrar Compra en FASHION
                </button>
            </div>
        </form>
    </div>
</div>

<?php
include '../includes/footer.php';
?>