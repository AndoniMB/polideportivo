<?= $this->extend('plantillas/vplantilla') ?>

<?= $this->section('principal') ?>
<?php

echo "<p>".session()->getFlashData('error')."</p>";
echo "<h2>CREA UNA CUENTA</h2>";

echo form_open(site_url()."/registro");
echo "<table>";
    echo "<tr>";
        echo "<td>".form_label("NOMBRE")."</td>";
        echo "<td>".form_input(["name"=>"nombre","type"=>"text"])."</td>";
    echo "<tr>";
    echo "<tr>";
        echo "<td>".form_label("EMAIL")."</td>";
        echo "<td>".form_input(["name"=>"email","type"=>"text"])."</td>";
    echo "<tr>";
    echo "<tr>";
        echo "<td>".form_label("PASSWORD")."</td>";
        echo "<td>".form_input(["name"=>"pass","type"=>"password"])."</td>";
    echo "<tr>";
        echo "<tr>";
        echo "<td>".form_label("REPETIR PASSWORD")."</td>";
        echo "<td>".form_input(["name"=>"pass2","type"=>"password"])."</td>";
    echo "<tr>";
echo "</table>";
echo form_submit("submitRegistro","REGISTRARSE");
echo form_close();

?>
<?= $this->endSection(); ?>