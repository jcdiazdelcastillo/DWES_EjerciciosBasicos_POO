<?php
    
    class Calculadora{
     
        public function sumar(int $n1, int $n2){
            return $n1+$n2;
        }

        public function restar(int $n1, int $n2){
            if($this->verMayor($n1, $n2))
                return $n2-$n1;
            else
                return $n1-$n2;
        }

        public function multiplicar(int $n1, int $n2){
            return $n1*$n2;
        }

        public function dividir(int $n1, int $n2){

            if($this->verMayor($n1, $n2)) // si verMayor devuelve true, significa que que n2>n1, si devuelve false n1>n2
                return $n2/$n1;
            else
                return $n1/$n2;
        }

        private function verMayor(int $n1, int $n2){
            if($n2>$n1)
                return true;
            else
                return false;
        }
        
    }


?>