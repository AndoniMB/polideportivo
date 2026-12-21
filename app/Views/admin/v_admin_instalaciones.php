<?= $this->extend('plantillas/vplantilla') ?>

<?= $this->section('principal') ?>

<?php 
    /** @var array $instalaciones */

    echo "<h1>ADMINISTRACION</h1>";

        echo "<table>";
        echo "<tr><th>Instalacion</th><th>Precio</th><th>Acciones</th></tr>";
        foreach ($instalaciones as $inst) {
            echo "<tr>"; 
                echo "<td>$inst->nombre</td>";
                echo "<td>$inst->precio_hora €</td>";
                echo "<td>".
                    anchor('/ver-reservas/'.$inst->id_instalacion,'VER')." ".
                    anchor('/admin-vacantes/'.$inst->id_instalacion,'ADMINISTRAR VACANTES')
                ."</td>";
                echo "</tr>";
        }
        echo "</table>";
?>

<?= $this->endSection(); ?>