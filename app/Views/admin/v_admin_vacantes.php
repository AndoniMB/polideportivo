<?= $this->extend('plantillas/vplantilla') ?>

<?= $this->section('principal') ?>
<?php
/** @var string $titulo */
/** @var string $calendario */
/** @var int $instalacion */
/** @var int $anio */
/** @var int $mes */
/** @var string|null $fecha */
/** @var string|null $fecha_bd */
/** @var array $eventos */
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= esc($titulo) ?></title>
    <style>
        table { width: 100%; border-collapse: collapse; max-width: 600px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: center; }
        td a { display: block; background: #007bff; color: white; text-decoration: none; border-radius: 4px; padding: 4px; }
    </style>
</head>
<body>
    <h1><?= esc($titulo) ?></h1>
    
    <?= $calendario ?>

    <?php if (session()->getFlashdata('success')): ?>
        <p style="color: green;"><?= esc(session()->getFlashdata('success')) ?></p>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <p style="color: red;"><?= esc(session()->getFlashdata('error')) ?></p>
    <?php endif; ?>

    <?php if (!empty($fecha_bd)): ?>
        <h2>Vacantes para el día <?= esc($fecha) ?></h2>

        <?php if (empty($eventos)): ?>
            <p>No hay vacantes registradas para esta fecha.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($eventos as $evento): ?>
                    <?php
                        $minutos = (float) $evento->duracion * 60;
                        $horaFin = date('H:i', strtotime($evento->hora_ini) + $minutos * 60);
                    ?>
                    <li>
                        <strong><?= esc(date('H:i', strtotime($evento->hora_ini))) ?> -
                        <?= esc($horaFin) ?></strong>
                        <?= $evento->reservado ? '(reservada)' : '(libre)' ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <?php $dia = (int) substr($fecha_bd, 8, 2); ?>
        <form action="<?= site_url("admin-vacantes/detalle/{$instalacion}/{$anio}/{$mes}/{$dia}") ?>" method="post">
            <?= csrf_field() ?>
            <label>Hora inicio:
                <input type="time" name="hora_ini" required>
            </label>
            <label>Hora fin:
                <input type="time" name="hora_fin" required>
            </label>
            <input type="submit" value="AÑADIR">
        </form>
    <?php else: ?>
        <p>Haz clic en un día para ver o añadir vacantes.</p>
    <?php endif; ?>

    <p><a href="<?= site_url('admin') ?>">← Volver a instalaciones</a></p>
</body>
</html>

<?= $this->endSection(); ?>