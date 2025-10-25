<?php
    class Fechas{

            public $meses=[
            1 => ["nombre"=>"Enero", "dias"=>31],   //empiezo el índice en 1 porque es un array asoc y le doy el valor que yo quiera al índice
            2 => ["nombre"=>"Febrero", "dias"=>28],
            3 => ["nombre"=>"Marzo","dias"=> 31],
            4 => ["nombre"=>"Abril", "dias"=> 30],
            5 => ["nombre"=>"Mayo", "dias"=>31],
            6 => ["nombre"=>"Junio", "dias"=>30],
            7 => ["nombre"=>"Julio", "dias"=>31],
            8 => ["nombre"=>"Agosto", "dias"=>31],
            9 => ["nombre"=>"Septiembre", "dias"=>30],
            10 => ["nombre"=>"Octubre", "dias"=>31],
            11 => ["nombre"=>"Noviembre", "dias"=>30],
            12 => ["nombre"=>"Diciembre", "dias"=>31],
        ];

        function esBisiesto($aa){
    
            if(($aa % 4==0 && $aa % 100 !=0) || ($aa % 400 == 0)){
                $this->modificarFecha();
                return true;
            }
            return false;

            $this->visualizarFecha($dd, $mm, $aa);

        }

        function modificarFecha(){
            $this->meses[2]["dias"]=29;
        }

        function visualizarFecha ($fecha){
            $dd= substr($fecha, 0,2);
            $mm = (int)substr($fecha, 3,2);
            $aa = substr($fecha, 6,4);
            if($this->esBisiesto($aa))
                $this->modificarFecha();           
            return "<p> FECHA: ".$dd." / ".$this->meses[$mm]["nombre"]." / ".$aa."<br>";
        }

    }
?>