<?= $this->extend('plantillas/vplantilla') ?>

<?= $this->section('principal') ?>

<?php

/** @var object $instalacion */
/** @var String $fecha */
/** @var String $horaIni */
/** @var String $horaFin */
/** @var String $duracion */

echo "<h1>Resumen de la reserva</h1>";
echo "<p>Instalacion:   $instalacion->nombre</p>";
echo "<p>Horario:   $horaIni - $horaFin</p>";
echo "<p>Duracion $duracion h</p>";
echo "<p>Precio: ".($instalacion->precio_hora*$duracion)."€</p>";

echo anchor('/confirmar','CONFIRMAR');
echo "<br><br>";
echo anchor('/reservar/'.$instalacion->id_instalacion,'Volver');

?>

<?= $this->endSection(); ?>