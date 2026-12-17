<?php

echo "<p>".session()->getFlashData('mensaje')."</p>";

/** @var object $instalacion */
/** @var array $vacantes */
/** @var String $fecha */

echo "<h1>Reservar instalación</h1>";
echo "<p>$instalacion->nombre</p>";
echo "<p>Precio $instalacion->precio_hora €/hora</p>";

echo form_open(site_url()."/reservar/$instalacion->id_instalacion");

echo form_label("Selecciona una fecha");
echo "<br>";
echo form_input(["type"=>"date", "name"=>'fecha']);
echo "<br>";
echo form_submit("submitFecha","SELECCIONAR");

echo form_close();

if(!empty($vacantes)){
    echo form_open(site_url()."/confirmar");
    echo form_hidden('id_instalacion', $instalacion->id_instalacion);
    echo form_hidden('fecha', $fecha);

    foreach($vacantes as $vacante){
        if($vacante->reservado!=1)
            echo form_radio('hora', $vacante->id_vacante . "," .
                                    $vacante->hora_ini . "," . 
                                    $vacante->duracion , false).
                            "$vacante->hora_ini (libre)";
        else
            echo form_radio('hora', $vacante->hora_ini, false, 'disabled'). "$vacante->hora_ini (ocupado)";
    }

    echo "<br><br>";
    echo form_submit("submitContinuarReserva", "CONTINUAR");

    echo form_close();

    echo anchor(site_url(),'Volver');
}