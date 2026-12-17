<?php 
    /** @var array $reservas */

    echo "<h1>RESERVAS</h1>";
    anchor('/admin','Volver');

        echo "<table>";
        echo "<tr><th>Usuario</th><th>Fecha</th><th>Horas</th><th>Estado</th></tr>";
        foreach ($reservas as $res) {
            echo "<tr>"; 
                echo "<td>$res->id_usuario</td>";
                echo "<td>$res->fecha</td>";
                echo "<td>".date("H:i",strtotime($res->hora_ini))."-".date("H:i",strtotime($res->hora_fin))."</td>";
                //echo ($res->estado==1??"<td>ACTIVA</td>":"<td>$res->CANCELADA</td>");
                echo "</tr>";
        }
        echo "</table>";
        
?>