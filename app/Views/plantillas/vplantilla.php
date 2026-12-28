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

<body class="min-vh-100 d-flex flex-column">
    <?php $paginaActual = trim(uri_string(), '/'); ?>

    <nav class="navbar navbar-expand-lg bg-info">
        <div class="container-fluid">
            <?php if(!empty(session("usuario")) || !empty(session("admin"))){ ?>
            <ul class="navbar-nav flex-row gap-2">
                <?php if(!empty(session("admin"))){ ?>
                <li class="nav-item">
                    <a class="nav-link <?= $paginaActual == '' ? 'active' : '' ?>"
                        href="<?= esc(site_url()."/admin") ?>"
                        <?= $paginaActual == '' ? 'aria-current="page"' : '' ?>>
                        Inicio
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $paginaActual == '' ? 'active' : '' ?>"
                        href="<?= esc(site_url()."/reservas-futuras") ?>"
                        <?= $paginaActual == '' ? 'aria-current="page"' : '' ?>>
                        Reservas futuras
                    </a>
                </li>
                <?php } else { ?>
                <li class="nav-item">
                    <a class="nav-link <?= $paginaActual == '' ? 'active' : '' ?>"
                        href="<?= esc(site_url()) ?>"
                        <?= $paginaActual == '' ? 'aria-current="page"' : '' ?>>
                        Inicio
                    </a>
                </li>
                <?php } ?>

                <?php if(!empty(session("usuario"))){ ?>
                <li class="nav-item">
                    <a class="nav-link <?= $paginaActual == 'mis-reservas' ? 'active' : '' ?>"
                        href="<?= esc(site_url('mis-reservas')) ?>"
                        <?= $paginaActual == 'mis-reservas' ? 'aria-current="page"' : '' ?>>
                        Mis Reservas
                    </a>
                </li>
                <?php } ?>
            </ul>
            <?php } ?>

            <span class="navbar-brand mx-auto fw-bold">POLIDEPORTIVO</span>

            <?php if(!empty(session("usuario")) || !empty(session("admin"))){ ?>
                <a class="btn btn-outline-dark" href="<?= esc(site_url('logout')) ?>">Cerrar sesión</a>
            <?php } ?>
        </div>
    </nav>

    <div class="container mx-auto py-4 flex-grow-1">
        <?= $this->renderSection('principal') ?>
    </div>

    <footer class="bg-secondary text-light text-center py-3 mt-auto">
        Proyecto CI4 Andoni Montero 2026
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>