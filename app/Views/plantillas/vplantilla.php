<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proyecto CI4 Andoni</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
</head>
<body>

<nav class="navbar navbar-expand-lg bg-info">
    <div class="container-fluid">
        <ul class="navbar-nav flex-row gap-2">
            <li class="nav-item">
                <a class="nav-link active" href="<?php site_url(); ?>">Inicio</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?php site_url()."/mis-reservas"; ?>">Mis Reservas</a>
            </li>
        </ul>

        <span class="navbar-brand mx-auto fw-bold">POLIDEPORTIVO</span>
    </div>
</nav>

<div class="container py-4">
    <?= $this->renderSection('principal') ?>
</div>

</body>
</html>