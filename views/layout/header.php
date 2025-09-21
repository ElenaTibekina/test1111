<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="Página principal de IDEA, tienda de artículos decorativos para el hogar. Proyecto desarrollado por Elena Tibekina, estudiante de la Escuela Da Vinci.">
    <link rel="icon" type="image/x-icon" href="assets/img/logo/favicon.ico">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/styles.css">
    <title>IDEA <?=$title?></title>
</head>
<body>
<header class="border-bottom sticky-top">
    <div class="container px-3 px-md-4 px-lg-0">
        <nav class="navbar navbar-expand-lg navbar-light">
            <a href="index.php" aria-label="Página principal IDEA">
                <h1 class="logo">IDEA</h1>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Menú">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <?php $current = basename($_SERVER['PHP_SELF']); ?>
                <ul class="navbar-nav mb-2 mb-lg-0 w-100 d-flex flex-column flex-lg-row align-items-center justify-content-lg-end text-start text-lg-end">
                    <li class="nav-item">
                        <a class="nav-link <?= $current === 'index.php' ? 'active' : '' ?>" href="index.php">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= $current === 'productos.php' ? 'active' : '' ?>" href="productos.php">Productos</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= $current === 'contactos.php' ? 'active' : '' ?>" href="contactos.php">Contactos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $current === 'alumna.php' ? 'active' : '' ?>" href="alumna.php">Alumna</a>
                    </li>

                </ul>
            </div>
        </nav>
    </div>
</header>
