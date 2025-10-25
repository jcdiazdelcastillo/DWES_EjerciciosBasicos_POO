<?php
require "Fechas.php";
    $fecha=$_POST["fecha"];

    $mm=(int)substr($fecha, 3,4); //para acceder al indice y visualizar el numero de dias del mes

    $objFecha = new Fechas();
    echo $objFecha->visualizarFecha($fecha);
    echo "El mes tiene ".$objFecha->meses[$mm]["dias"]." días";

?>