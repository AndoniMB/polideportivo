<?= $this->extend('plantillas/vplantilla') ?>

<?= $this->section('principal') ?>

<?php 
    echo "<p>".session()->getFlashData('mensaje')."</p>";

    /** @var array $reservas */
    /** @var array $instalaciones */

    $nombres=[];
    foreach($instalaciones as $inst){
        $nombres[$inst->id_instalacion]=$inst->nombre;
    }

    echo "<h1>Mis Reservas</h1>";

    if(!empty($reservas)){
        echo "<table>";
        echo "<tr><th>Instalacion</th><th>Fecha</th><th>Horario</th></tr>";
        foreach ($reservas as $reserva) {
            echo "<tr>"; 
                echo "<td>".$nombres[$reserva->id_instalacion]."</td>";
                echo "<td>$reserva->fecha</td>";
                echo "<td>".date("H:i",strtotime($reserva->hora_ini))."-".date("H:i",strtotime($reserva->hora_fin))."</td>";
                echo "<td>".anchor('/cancelar/'.$reserva->id_reserva,'CANCELAR')."</td>";
            echo "</tr>";
        }
        
        
        
        echo "</table>";
    } else echo "<h3>No has realizado ninguna reserva</h3>";

?>





<?= $this->endSection(); ?>