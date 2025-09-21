<main>
    <section class="container py-5">
        <div class='row g-4 align-items-start'>
            <div class='col-12 col-md-4 text-center'>
                <img src='<?= $producto['imagen'] ?>' alt='<?= $producto['nombre'] ?>' class='img-fluid'>
            </div>
            <div class='col-12 col-md-8 p-4 bg-white rounded shadow'>
                <h2 class='mb-3'><?= $producto['nombre'] ?></h2>
                <ul>
                    <li><span class='badge bg-primary me-2'><?= $categoriaTexto ?></span></li>
                    <li><span class='badge bg-success'>Entrega: <?= $entregaTexto ?></span></li>
                    <li><p class='bold mb-1'>Descripción:</p><span><?= $producto['descripcion_detallada'] ?></span></li>
                    <li><p class='bold mb-1'>Precio: <span><?= $precioTexto ?></span></p></li>
                    <li><p class='bold mb-1'>Stock: <span><?= $stockTexto ?></span></p></li>
                </ul>
                <div class="d-flex gap-2 mt-3">
                    <a href='productos.php' class='btn btn-secondary'>Volver a productos</a>
                    <button class='btn btn-primary'>Comprar</button>
                </div>
            </div>
        </div>
    </section>
</main>
