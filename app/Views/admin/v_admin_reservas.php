<?= $this->extend('plantillas/vplantilla') ?>

<?= $this->section('principal') ?>
<?php 
    /** @var array $reservas */

    echo "<h1>RESERVAS</h1>";
    echo anchor('/admin','Volver');
        if(!empty($reservas)){
            echo "<table>";
            echo "<tr><th>Usuario</th><th>Fecha</th><th>Horas</th><th>Estado</th></tr>";
            foreach ($reservas as $res) {
                echo "<tr>"; 
                    echo "<td>$res->id_usuario</td>";
                    echo "<td>$res->fecha</td>";
                    echo "<td>".date("H:i",strtotime($res->hora_ini))."-".date("H:i",strtotime($res->hora_fin))."</td>";
                    echo ($res->estado == 1) ? "<td>ACTIVA</td>" : "<td>CANCELADA</td>";
                    echo "</tr>";
            }
            echo "</table>";
        } else echo "<h2>No se han realizado reservas para la instalación seleccionada</h2>";
?>

<?= $this->endSection(); ?>