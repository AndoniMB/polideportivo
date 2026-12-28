<?= $this->extend('plantillas/vplantilla') ?>

<?= $this->section('principal') ?>

<?php 
    /** @var array $reservas */
    /** @var array $instalaciones */

    echo session()->getFlashdata("mensaje")."<br>";

    echo "<h1>Reservas Futuras</h1>";

    echo "<table>";
        echo "<tr><th>INSTALACIÓN</th><th>FECHA</th><th>HI</th><th>HF</th></tr>";
        foreach ($reservas as $reserva) {
            echo "<tr>"; 
                echo "<td>".$instalaciones[$reserva->id_instalacion]."</td>";
                echo "<td>$reserva->fecha</td>";
                echo "<td>".date("H:i",strtotime($reserva->hora_ini))."</td>";
                echo "<td>".date("H:i",strtotime($reserva->hora_fin))."</td>";
                if($reserva->estado==1){
                    echo "<td>".anchor('/reservas-futuras/ver-usuario/'.$reserva->id_reserva,'VER USUARIO')."</td>";
                }
            echo "</tr>";
        } 
    echo "</table>";

    echo "<br>";
    
    if(session()->get("cambios")){
        echo session()->get("cambios")." cambios en sesión";
    }
?>

<?= $this->endSection(); ?>