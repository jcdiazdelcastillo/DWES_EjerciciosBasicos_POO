<?php
    require "calculadora.php";

        $n1=$_POST["n1"];
        $n2=$_POST["n2"];
        $op=$_POST["operacion"];

        $objCalculadora = new Calculadora();

        switch($op){
            case "suma":
                echo "Resultado de la suma: ".$objCalculadora->sumar($n1, $n2);
                break;
            case "resta":
                echo "Resultado de la Resta: ".$objCalculadora->restar($n1, $n2);
                break;
            case "multiplicacion":
                echo "Resultado de la Multiplicacion: ".$objCalculadora->multiplicar($n1, $n2);
                break;
            case "division":
                echo "Resultado de la Division: ".$objCalculadora->dividir($n1, $n2);
                break;
        }
?>