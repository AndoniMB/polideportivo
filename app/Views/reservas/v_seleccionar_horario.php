<?php

/** @var object $instalacion */
/** @var array $vacantes */

echo "<h1>Reservar instalación</h1>";
echo "<p>$instalacion->nombre</p>";
echo "<p>Precio $instalacion->precio_hora €/hora</p>";

echo form_open(site_url()."/reservar/$instalacion->id_instalacion");

echo form_label("Selecciona una fecha");
echo form_input(["type"=>"date", "name"=>'fecha']);
echo form_submit("submmitFecha","SELECCIONAR");

echo form_close();