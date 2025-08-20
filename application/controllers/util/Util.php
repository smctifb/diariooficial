<?php

class Util {
    

    /**
     * Adiciona uma determina quantidade de 0 no início da string
     * 
     * @param string $string
     * @param integer $size
     * @return string
     */
    public function addZeros($string, $size) {
        $zeros = '';
        $size = ($size - strlen($string));
        for ($i = 0; $i < $size; $i++) {
            $zeros .= 0;
        }
        $string = $zeros . $string;
        return $string;
    }
    
}