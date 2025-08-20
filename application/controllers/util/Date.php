<?php

class Date {

    public function convertDateSQLtoDateBR($date) {
        if ($date != null)
            return $date->format("d/m/Y");
    }

    public function convertHourBR($hour) {
        if ($hour != null)
            return $hour->format("H:i:s");
    }

    public function convertDateBRtoDateSQL($date) {
        list($d, $m, $y) = explode("/", $date);
        return new \DateTime($y . "-" . $m . "-" . $d);
    }

    public function mountSqlDate($date) {
        $d = substr($date, 0, 2);
        $m = substr($date, 2, 2);
        $y = substr($date, 4, 4);
        return $y . "-" . $m . "-" . $d;
    }


    /**
     * Compara a data fornecida com a data atual
     * Caso a data atual seja maior que a data fornecida retorna -1
     * Caso a data atual seja menor que a data fornecida retorna 1
     * Caso a data atual seja igual a data fornecida retorna 0
     *
     * @param <String> $data
     * @return <Integer>
     */
    public function compareDateWithActualDate($data) {
        $stampDate = strtotime($data);
        $stampActual = strtotime(date("Y-m-d"));
        if ($stampActual > $stampDate)
            return -1;
        if ($stampActual < $stampDate)
            return 1;
        if ($stampActual == $stampDate)
            return 0;
    }

    public function convertDateSqlToDateBRExtense($dt) {
        list($y, $m, $d) = explode("-", $dt);
        $m = $this->getMonth($m);
        return $d . " de " . $m . " de " . $y;
    }

    public function getDateBRExtense($date = null) {
        if (empty($date)) {
            return date("d") . " de " . $this->getMonth(date("m")) . " de " . date("Y");
        } else {
            list($d, $m, $y) = explode("/", $date);
            return $d . " de " . $this->getMonth($m) . " de " . $y;
        }
    }

    public function getMonth($month) {
        switch ($month) {
            case 01: $m = "Janeiro";
                break;
            case 02: $m = "Fevereiro";
                break;
            case 03: $m = "Março";
                break;
            case 04: $m = "Abril";
                break;
            case 05: $m = "Maio";
                break;
            case 06: $m = "Junho";
                break;
            case 07: $m = "Julho";
                break;
            case 8: $m = "Agosto";
                break;
            case 9: $m = "Setembro";
                break;
            case 10: $m = "Outubro";
                break;
            case 11: $m = "Novembro";
                break;
            case 12: $m = "Dezembro";
                break;
        }
        return $m;
    }

    public function getDayOfWeek() {
        switch (date('w')) {
            case 0: $d = "Domingo";
                break;
            case 1: $d = "Segunda-Feira";
                break;
            case 2: $d = "Terça-Feira";
                break;
            case 3: $d = "Quarta-Feira";
                break;
            case 4: $d = "Quinta-Feira";
                break;
            case 5: $d = "Sexta-Feira";
                break;
            case 6: $d = "Sab�do";
                break;
        }
        return $d;
    }

    public function getPeriodOfDay() {
        $hr = date("H");
        if ($hr > 4) {
            $msg = "Bom Dia";
        }
        if ($hr > 12) {
            $msg = "Boa Tarde";
        }
        if ($hr > 19) {
            $msg = "Boa Noite";
        }
        return $msg;
    }

    public function getDayMonth($date) {
        list($y, $m, $d) = explode("-", $date);
        return $d . "/" . $m;
    }

    public function getDayMonthBRExtense($date) {
        list($y, $m, $d) = explode("-", $date);
        return $d . " de " . $this->getMonth($m);
    }
}

?>
