<main>
    <section class="container py-3">
        <?php if (!empty($message)): ?>
            <div class="alert alert-success"><?= $message ?></div>

            <div class="user-card text-center">
                <ul>
                    <?php foreach ($data as $key => $value): ?>
                        <li><span class="bold"><?= ucfirst($key) ?>:</span> <?= $value ?></li>
                    <?php endforeach; ?>
                </ul>
                <div class="text-center mt-3">
                    <a href="index.php" class="btn btn-product">Volver al inicio</a>
                </div>
            </div>

        <?php elseif (!empty($errors)): ?>
            <div class="alert alert-danger">
                <p>Hubo errores en el formulario:</p>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= $error ?></li>
                    <?php endforeach; ?>
                </ul>
                <div class="text-center mt-3">
                    <a href="contacto.php" class="btn btn-secondary">Volver al formulario</a>
                </div>
            </div>
        <?php endif; ?>
    </section>
</main>
