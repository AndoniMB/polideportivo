<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proyecto CI4 Andoni</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body>
    <?php $paginaActual = trim(uri_string(), '/'); ?>

    <nav class="navbar navbar-expand-lg bg-info">
        <div class="container-fluid">
            <ul class="navbar-nav flex-row gap-2">
                <li class="nav-item">
                    <a class="nav-link <?= $paginaActual === '' ? 'active' : '' ?>"
                        href="<?= esc(site_url()) ?>"
                        <?= $paginaActual === '' ? 'aria-current="page"' : '' ?>>
                        Inicio
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= $paginaActual === 'mis-reservas' ? 'active' : '' ?>"
                        href="<?= esc(site_url('mis-reservas')) ?>"
                        <?= $paginaActual === 'mis-reservas' ? 'aria-current="page"' : '' ?>>
                        Mis Reservas
                    </a>
                </li>
            </ul>

            <span class="navbar-brand mx-auto fw-bold">POLIDEPORTIVO</span>
        </div>
    </nav>

    <div class="container py-4">
        <?= $this->renderSection('principal') ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>