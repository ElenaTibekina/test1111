<main>
    <section id="productos" class="container py-5">
        <h2 class="mb-5">Productos</h2>

        <ul class="nav nav-tabs mb-4" role="tablist">
            <?php foreach ($categoriasMenu as $cat): ?>
                <li class="nav-item mx-1" role="presentation">
                    <a href="?categoria=<?= urlencode($cat) ?>"
                       class="nav-link <?= $categoriaSeleccionada === $cat ? 'active' : '' ?>">
                       <?= $cat ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>

        <ul class="row g-4 mt-3 list-unstyled">
            <?php foreach ($productosFiltrados as $producto): ?>
                <li class="col-12 col-md-6 col-lg-4">
                    <?php include 'views/components/card.html'; ?>
                </li>
            <?php endforeach; ?>
        </ul>

    </section>
</main>
