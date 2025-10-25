<?php
    
    class Calculadora{
        private int $n1;
        private int $n2;

        function __construct(int $n1, int $n2)
        {
            $this->n1=$n1;
            $this->n2=$n2;
        }
     
        public function sumar(){
            return $this->n1+$this->n2;
        }

        public function restar(){
            if($this->verMayor())
                return $this->n2-$this->n1;
            else
                return $this->n1-$this->n2;
        }

        public function multiplicar(){
            return $this->n1*$this->n2;
        }

        public function dividir(){

            if($this->verMayor()) //Si n2 es mayor a n1 divide n2 entre n1
                return $this->n2/$this->n1;
            else
                return $this->n1/$this->n2;
        }

        private function verMayor(){
            if($this->n2>$this->n1)
                return true;
            else
                return false;
        }
        
    }


?>