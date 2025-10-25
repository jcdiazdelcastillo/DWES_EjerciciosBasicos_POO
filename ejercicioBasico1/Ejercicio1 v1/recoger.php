<?php
    require "calculadora.php";

        $n1=$_POST["n1"];
        $n2=$_POST["n2"];
        $op=$_POST["operacion"];

        $objCalculadora = new Calculadora($n1, $n2);

        switch($op){
            case "suma":
                echo "Resultado de la suma: ".$objCalculadora->sumar();
                break;
            case "resta":
                echo "Resultado de la Resta: ".$objCalculadora->restar();
                break;
            case "multiplicacion":
                echo "Resultado de la Multiplicacion: ".$objCalculadora->multiplicar();
                break;
            case "division":
                echo "Resultado de la Division: ".$objCalculadora->dividir();
                break;
        }
?>