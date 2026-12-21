<?= $this->extend('plantillas/vplantilla') ?>

<?= $this->section('principal') ?>

<?php 
    
    /** @var array $tipos */
    /** @var array $instalaciones */
    /** @var array $opciones */
    /** @var string $deporteSeleccionado */
    /** @var string $precioSeleccionado */
    
    echo "<p>".session()->getFlashData('mensaje')."</p>";
    echo "<div class='row'>";
    echo "<div class='col-md-4'>";
    echo "<div>";
        echo "<h4>Filtros</h4>";
        echo form_open(site_url()."/filtrar");
            
            echo form_label("Deporte:");
            echo form_dropdown("deporte",$opciones,$deporteSeleccionado);

            echo "<br><br>";
            

            echo form_label("Precio máximo (€/h):");
            echo form_input(["name"=>"precio", "type"=>"range", 'min'=>10, 'max'=>20, 
                                'value'=>$precioSeleccionado, 'oninput'=>'salida.value = this.value']);
            
            echo "<output id='salida'>$precioSeleccionado</output>";

            echo "<br><br>";

            echo form_submit("submitFiltro", "FILTRAR");
        echo form_close();
    echo "</div>";

    echo "</div>";
    echo "<div class='col-md-8'>";
    echo "<table class='table'>";
    foreach($instalaciones as $inst){  
            echo "<tr>";
                echo "<th>$inst->nombre</th>";
                echo "<td>$inst->precio_hora €/h</td>";
                echo "<td>".anchor('/reservar/'.$inst->id_instalacion,'RESERVAR')."</td>";
            echo "</tr>";
    }
    echo "</table>";
    echo "</div>";
    echo "</div>";

?>

<?= $this->endSection(); ?>
