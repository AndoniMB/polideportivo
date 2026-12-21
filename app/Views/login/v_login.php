<?= $this->extend('plantillas/vplantilla') ?>

<?= $this->section('principal') ?>
<?php

echo "<p>".session()->getFlashData('error')."</p>";
echo "<h2>INICIA SESION</h2>";

echo form_open(site_url()."/login");
echo "<table>";
    echo "<tr>";
        echo "<td>".form_label("EMAIL")."</td>";
        echo "<td>".form_input(["name"=>"email","type"=>"text"])."</td>";
    echo "<tr>";
    echo "<tr>";
        echo "<td>".form_label("PASSWORD")."</td>";
        echo "<td>".form_input(["name"=>"pass","type"=>"password"])."</td>";
    echo "<tr>";
echo "</table>";
echo form_submit("submitLogin","INICIAR SESION");
echo form_close();

echo "<p>No tienes cuenta? <a href='".site_url()."/registro'>REGISTRATE</a></p>";

?>

<?= $this->endSection(); ?>