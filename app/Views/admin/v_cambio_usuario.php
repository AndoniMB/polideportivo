<?= $this->extend('plantillas/vplantilla') ?>

<?= $this->section('principal') ?>

<?php 
    /** @var object $reserva */
    /** @var array $usuarios */
    /** @var object $instalacion */

    $ini=date("H:i",strtotime($reserva->hora_ini));
    $fin=date("H:i",strtotime($reserva->hora_fin));

    echo "<h2>Cambiando Reserva ($ini-$fin $reserva->fecha $instalacion->nombre)</h2>";

    echo form_open();
    
    foreach($usuarios as $usu){
        if($usu->id_usuario==$reserva->id_usuario)
            echo form_radio('usuario', $usu->id_usuario, true) . $usu->nombre; 
        else
            echo form_radio('usuario', $usu->id_usuario, false) . $usu->nombre; 
    }
    
    echo "<br><br>";
    echo form_submit("submitReasignar", "REASIGNAR");
    
    echo form_close();

?>

<?= $this->endSection(); ?>