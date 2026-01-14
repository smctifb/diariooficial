<?php

if (!function_exists('__loadCMS')) {
    function __loadCMS($className) {
        $directories = array('core', 'controllers', 'controllers/dao', 'controllers/util', 'controllers/integration', 'controllers/util/push', 'controllers/integration', 'libraries', 'models/Entity', 'hooks', 'third_party', 'interfaces');
        foreach ($directories as $directory) {
            $path = APPPATH . "" . $directory . "/" . $className . ".php";
            if (file_exists($path)) {
                include_once $path;
                return true;
            }
        }
        return false;
    }
}



if (!function_exists('__loadREL')) {
    function __loadREL($className) {
        $directories = array('controllers/dao/reports');
        foreach ($directories as $directory) {
            $path = APPPATH . "" . $directory . "/" . $className . ".php";
            if (file_exists($path)) {
                include_once $path;
                return true;
            }
        }
        return false;
    }
}

if (!function_exists('abbreviateText')) {
    function abbreviateText($text, $maxLength = 50) {
        // Remove todas as tags HTML
        $textWithoutHtml = strip_tags($text);
        // Verifica se o texto já está dentro do limite
        if (strlen($textWithoutHtml) <= $maxLength) {
            return $textWithoutHtml;
        }
        // Corta o texto e adiciona reticências
        return substr($textWithoutHtml, 0, $maxLength - 3) . '...';
    }
}


if (!function_exists('mountImageUploadUrl')) {
    function mountImageUploadUrl(?String $image, ?String $area, ?int $id) {
        if (empty($image)|| is_null($image)) {
            return base_url("assets/img/no-image.jpg");
        } else {
            return base_url("uploads/".$area."/".$id."/".$image); 
        }
       
    }
}

if (!function_exists('mountImageUploadUrlApi')) {
    function mountImageUploadUrlApi(?String $image, ?String $area, ?int $id) {
        if (empty($image)|| is_null($image)) {
            return "";
        } else {
            return base_url("uploads/".$area."/".$id."/".$image); 
        }
       
    }
}


if(!function_exists('getTypeRequest')) {
    function getTypeRequest($status) {
        $statusMap = [
            'accession' => 'Adesão',
            'ride' => 'Carona',
        ];
    
        return isset($statusMap[$status]) ? $statusMap[$status] : 'Tipo desconhecido';
    }
}

if(!function_exists('getTypeColorRequest')) {
    function getTypeColorRequest($status) {
        $statusMap = [
            'accession' => 'text-blue-light',
            'ride' => 'text-orange',
        ];
    
        return isset($statusMap[$status]) ? $statusMap[$status] : 'Tipo desconhecido';
    }
}

if(!function_exists('getStatusRequest')) {
    function getStatusRequest($status) {
        $statusMap = [
            Entity\Request::STATUS_PENDING   => 'Pendente',
            Entity\Request::STATUS_CONFIRMED => 'Confirmado',
            Entity\Request::STATUS_COMMITTED => 'Empenhado',
            Entity\Request::STATUS_CANCELED  => 'Cancelado',
            Entity\Request::STATUS_FINISHED  => 'Finalizado',
        ];
    
        return isset($statusMap[$status]) ? $statusMap[$status] : 'Status desconhecido';
    }
}

if(!function_exists('getTextColorByStatusRequest')) {
    function getTextColorByStatusRequest($status) {
        $statusMap = [
            Entity\Request::STATUS_PENDING   => 'text-yellow',
            Entity\Request::STATUS_CONFIRMED => 'text-green',
            Entity\Request::STATUS_COMMITTED => 'text-green',
            Entity\Request::STATUS_CANCELED  => 'text-red',
            Entity\Request::STATUS_FINISHED  => 'text-blue',
        ];
    
        return isset($statusMap[$status]) ? $statusMap[$status] : 'Status desconhecido';
    }
}

if(!function_exists('getOfficialLetterType')) {
    function getOfficialLetterType($type) {
        $typeMap = [
            'item_addition' => 'Adição de Item',
            'item_remission' => 'Diminuição de Item',
            'request_new' => 'Nova Solicitação',
            'request_cancelled' => 'Cancelamento',
            'request_time' => 'Prazo Limite',
            'request_committed' => 'Emissão Empenho',
            'request_finished' => 'Processo Finalizado',
            'request_confirmed' => 'Solicitação Confirmada',
            'item_request_confirmed_consortium' => 'Item Confirmado',
            'item_request_cancelled' => 'Solicitação de Item Cancelada',
            'item_request_confirmed' => 'Solicitação de Item Confirmada',
            'item_request_finished' => 'Solicitação de Item Finalizada',
            'item_request_commited' => 'Solicitação de Item Empenhada'
        ];
    
        if (isset($typeMap[$type])) {
            return $typeMap[$type];
        }
        return 'Desconhecido';
    }
}

if (!function_exists('getOfficialLetterDetailsForTimeline')) {
    function getOfficialLetterDetailsForTimeline($type, $item = '') {
        $typeMap = [
            'item_addition' => [
                'text' => 'Adição do Item ' . $item,
                'icon' => 'fad fa-file-plus',
                'color' => 'info',
            ],
            'item_remission' => [
                'text' => 'Diminuição do Item ' . $item,
                'icon' => 'fad fa-file-minus',
                'color' => 'warning',
            ],
            'request_new' => [
                'text' => 'Nova Solicitação',
                'icon' => 'fad fa-file-plus',
                'color' => 'primary',
            ],
            'request_cancelled' => [
                'text' => 'Cancelamento',
                'icon' => 'fad fa-times-octagon',
                'color' => 'danger',
            ],
            'request_deadline_exceeded' => [
                'text' => 'Cancelamento Automático',
                'icon' => 'fad fa-times-octagon',
                'color' => 'danger',
            ],
            'request_time' => [
                'text' => 'Prazo Limite',
                'icon' => 'fad fa-clock',
                'color' => 'warning',
            ],
            'request_committed' => [
                'text' => 'Emissão Empenho',
                'icon' => 'fad fa-money-bill-wave',
                'color' => 'success',
            ],
            'request_finished' => [
                'text' => 'Processo Finalizado',
                'icon' => 'fad fa-box-check',
                'color' => 'info',
            ],
            'request_confirmed' => [
                'text' => 'Solicitação Confirmada',
                'icon' => 'fad fa-file-check',
                'color' => 'primary',
            ],
            'item_request_confirmed_consortium' => [
                'text' => 'Solicitação de ' . $item . ' Confirmado',
                'icon' => 'fad fa-truck-loading',
                'color' => 'primary',
            ],
            'item_request_cancelled' => [
                'text' => 'Solicitação de ' . $item . ' Cancelada',
                'icon' => 'fad fa-times-octagon',
                'color' => 'danger',
            ],
            'item_request_deadline_exceeded' => [
                'text' => 'Solicitação de ' . $item . ' Cancelada Automaticamente',
                'icon' => 'fad fa-times-octagon',
                'color' => 'danger',
            ],
            'item_request_confirmed' => [
                'text' => 'Solicitação de ' . $item . ' Confirmada',
                'icon' => 'fad fa-truck-loading',
                'color' => 'primary',
            ],
            'item_request_finished' => [
                'text' => 'Solicitação de ' . $item . ' Finalizada',
                'icon' => 'fad fa-box-check',
                'color' => 'info',
            ],
            'item_request_committed' => [
                'text' => 'Solicitação de ' . $item . ' Empenhada',
                'icon' => 'fad fa-money-bill-wave',
                'color' => 'success',
            ],
        ];

        if (isset($typeMap[$type])) {
            return $typeMap[$type];
        }

        return [
            'text' => "Desconhecido",
            'icon' => 'fad fa-question-circle',
            'color' => 'secondary',
        ];
    }
}


if(!function_exists('guestType')) {
    function guestType($type) {  
        $typeMap = [
            Entity\GuestPublicHearing::TYPE_PUBLIC_AGENCY_AUDITOR =>'Órgão Publico (Auditor)',
            Entity\GuestPublicHearing::TYPE_PUBLIC_AGENCY => 'Órgão Publico (Interessado)',
            Entity\GuestPublicHearing::TYPE_SUPPLIER => 'Empresa',
        ];
    
        if (isset($typeMap[$type])) {
            return $typeMap[$type];
        }
        return 'Desconhecido';
    }
}


if(!function_exists('getExtenseMonth')) {
    function getExtenseMonth($month) {  
        $m = "";
        switch($month){
            case "01" : $m = "Janeiro"; break;
            case "02" : $m = "Fevereiro"; break;
            case "03" : $m = "Março"; break;
            case "04" : $m = "Abril"; break;
            case "05" : $m = "Maio"; break;
            case "06" : $m = "Junho"; break;
            case "07" : $m = "Julho"; break;
            case "08" : $m = "Agosto"; break;
            case "09" : $m = "Setembro"; break;
            case "10" : $m = "Outubro"; break;
            case "11" : $m = "Novembro"; break;
            case "12" : $m = "Dezembro"; break;
        }
        return $m;
    }
}

if(!function_exists('getExtenseDay')) {
    function getExtenseDay($day) {  
        $d = "";
        switch($day){
            case "0" : $d = "Domingo"; break;
            case "1" : $d = "Segunda-Feira"; break;
            case "2" : $d = "Terça-Feira"; break;
            case "3" : $d = "Quarta-Feira"; break;
            case "4" : $d = "Quinta-Feira"; break;
            case "5" : $d = "Sexta-Feira"; break;
            case "6" : $d = "Sábado"; break;
        }
        return $d;
    }
}





if (!function_exists('isValidEmail')) {
    function isValidEmail($email) {
        $regex = "/^(([0-9a-zA-Z]+[-._+&])*[0-9a-zA-Z_]+@([-0-9a-zA-Z]+[.])+[a-zA-Z]{2,6}){0,1}$/";
        return preg_match($regex, $email) > 0;
    }
}

if (!function_exists('convertStringToArray')) {
    function convertStringToArray($string) {
        $array = explode(',', $string);
        $arrayReturn = array();
        foreach ($array as $value) {
            $arrayReturn[] = array('value' => $value);
        }
        return $arrayReturn;
    }
}

if (!function_exists('handleInputTag')) {
    function handleInputTag($value) {
        $array = json_decode($value, true);
        $values = array();
        foreach ($array as $item) {
            $values[] = $item['value'];
        }
        return implode(',', $values);
    }
}


function extrairValores($json) {
    $array = json_decode($json, true);
    $valores = array();
    foreach ($array as $item) {
        $valores[] = $item['value'];
    }
    return implode(',', $valores);
}


if (!function_exists('zeroFill')) {
    function zeroFill($string, $size) {
        $zeros = "";
        $length = ($size - strlen($string));
        for ($i = 0; $i < $length; $i++) {
            $zeros .= 0;
        }
        $string = $zeros . $string;
        return $string;
    }
}



if (!function_exists('addZeros')) {
    function addZeros($string, $size) {
        $zeros = '';
        $size = ($size - strlen($string));
        for ($i = 0; $i < $size; $i++) {
            $zeros .= 0;
        }
        $string = $zeros . $string;
        return $string;
    }
}

if (!function_exists('convertDateTimeSQLtoDateTimeBR')) {
    function convertDateTimeSQLtoDateTimeBR($dateTimeSql) {
        if($dateTimeSql != null && $dateTimeSql != ''){
            try {
                return $dateTimeSql->format('d/m/Y H:i:s');
            } catch (Exception $e) {
                return '';
            }
        }
    }
}

if(!function_exists('calculateRemainingDays')) {
    function calculateRemainingDays($inputDate) {
        if (is_null($inputDate)) {
            return 0;
        }
        $currentDate = new DateTime();
    
        if ($inputDate < $currentDate) {
            return 0;
        }
        $interval = $currentDate->diff($inputDate);
        return $interval->days;
    }
}


if (!function_exists('convertDateSQLtoDateBR')) {
    function convertDateSQLtoDateBR($date) {
        if (empty($date)) {
            return null;
        }

        if ($date instanceof DateTime) {
            return $date->format("d/m/Y");
        }

        if (is_string($date)) {
            try {
                $date = new DateTime($date);
                return $date->format("d/m/Y");
            } catch (Exception $e) {
                return null;
            }
        }
        return null;
    }
}


if (!function_exists('convertDateTimeBRtoSQL')) {
    function convertDateTimeBRtoSQL($dateTimeBR) {
        if(strlen($dateTimeBR) == 16 ){
            $dateTimeBR = $dateTimeBR . ":00";
        }
    
        $dateTime = DateTime::createFromFormat('d/m/Y H:i:s', $dateTimeBR);
        return $dateTime->format('Y-m-d H:i:s');
    }
}

if (!function_exists('convertTimeBRtoSQL')) {
    function convertTimeBRtoSQL($dateTimeBR) {
        if(strlen($dateTimeBR) == 5 ){
            $dateTimeBR = $dateTimeBR . ":00";
        }
        
        return DateTime::createFromFormat('H:i:s', $dateTimeBR);
    }
}
if (!function_exists('convertTimeSQLtoBR')) {
    function convertTimeSQLtoBR($dateTime) {
    
        if ($dateTime instanceof DateTime) {
            return $dateTime->format('H:i');
        }

        if (is_string($dateTime) && strlen($dateTime) === 8) {
            $dateTimeObj = DateTime::createFromFormat('H:i:s', $dateTime);
            
            if ($dateTimeObj !== false) {
                return $dateTimeObj->format('H:i');
            }
        }

        return '00:00';
    }
}

if (!function_exists('convertDateBRtoDateSQL')) {
    function convertDateBRtoDateSQL($date) {
        if(isset($date) && $date != "") {
            list($d, $m, $y) = explode("/", $date);
            $dateSql = $y . "-" . $m . "-" . $d;
            return $dateSql;
        } else {
            return null;
        }
    }
}

if (!function_exists('dateMonthAndYear')) {
    function dateMonthAndYear($dateSql) {
        list($y, $m, $d) = explode("-", $dateSql);
        return  $m . "/" . $y;
    }
}

if(!function_exists('summarizeText')) {
    function summarizeText($text, $limit) {
        $cleanText = strip_tags($text);
        if (mb_strlen($cleanText, 'UTF-8') > $limit) {
            return mb_substr($cleanText, 0, $limit, 'UTF-8') . '...';
        } else {
            return $cleanText;
        }
    }
}

if (!function_exists('formatCpfCnpj')) {
    function formatCpfCnpj($value) {
        $clean = clearInt($value);
        $size = (strlen($clean) - 2);
        if ($size != 9 && $size!= 12) {
            return false;
        }
        $mask = ($size == 9) ? '###.###.###-##' : '##.###.###/####-##';
        $indice = -1;
        for ($i = 0; $i < strlen($mask); $i++) {
            if ($mask[$i] == '#')
                $mask[$i] = $clean[++$indice];
        }
        return $mask;
    }
}

if (!function_exists('getFileNameWithoutExtension')) {
    function getFileNameWithoutExtension($fileName) {
        return pathinfo($fileName, PATHINFO_FILENAME);
    }
}


if (!function_exists('getIconByExtension')) {
    function getIconByExtension($filename) {
        $extensionIcons = [
            'pdf' => 'file-pdf',
            'doc' => 'file-word',
            'docx' => 'file-word',
            'xls' => 'file-excel',
            'xlsx' => 'file-excel',
            'ppt' => 'file-powerpoint',
            'pptx' => 'file-powerpoint',
            'jpg' => 'file-image',
            'jpeg' => 'file-image',
            'png' => 'file-image',
            'gif' => 'file-image',
            'txt' => 'file-alt',
            'zip' => 'file-archive',
            'rar' => 'file-archive',
            'csv' => 'file-csv',
            'mp3' => 'file-audio',
            'wav' => 'file-audio',
            'mp4' => 'file-video',
            'avi' => 'file-video',
            'odt' => 'file-word',
            'ods' => 'file-excel',
            'odp' => 'file-powerpoint'
        ];

        $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        return isset($extensionIcons[$extension]) ? 'fa-'.$extensionIcons[$extension] : 'fa-file';
    }
    }



if (!function_exists('isValidCPF')) {
    function isValidCPF($cpf) {
        // Extrai somente os números
        $cpf = preg_replace('/[^0-9]/is', '', $cpf);
        // Verifica se foi informado todos os digitos corretamente
        if (strlen($cpf) != 11) {
            return false;
        }
        // Verifica se foi informada uma sequência de digitos repetidos. Ex: 111.111.111-11
        if (preg_match('/(\d)\1{10}/', $cpf)) {
            return false;
        }
        // Faz o calculo para validar o CPF
        for ($t = 9; $t < 11; $t++) {
            for ($d = 0, $c = 0; $c < $t; $c++) {
                $d += $cpf[$c] * (($t + 1) - $c);
            }
            $d = ((10 * $d) % 11) % 10;
            if ($cpf[$c] != $d) {
                return false;
            }
        }
        return true;
    }
}



if (!function_exists('removeSeparators')) {
    function removeSeparators($string, $space = true) {
        $string = str_replace(".", "", $string);
        $string = str_replace(",", "", $string);
        $string = str_replace("(", "", $string);
        $string = str_replace(")", "", $string);
        $string = str_replace("/", "", $string);
        $string = str_replace("\\", "", $string);
        $string = str_replace("|", "", $string);
        $string = str_replace("_", "", $string);
        $string = str_replace("[", "", $string);
        $string = str_replace("]", "", $string);
        $string = str_replace("{", "", $string);
        $string = str_replace("}", "", $string);
        $string = str_replace("-", "", $string);
        $string = str_replace("?", "", $string);
        $string = str_replace("!", "", $string);
        if ($space) {
            $string = str_replace(" ", "", $string);
        }
        return $string;
    }
}


if (!function_exists('removeBasicSeparators')) {
    function removeBasicSeparators($string) {
        $string = str_replace(".", "", $string);
        $string = str_replace(",", "", $string);
        $string = str_replace("-", "", $string);
        return $string;
    }
}



if (!function_exists('clearInt')) {
    function clearInt($var) {
        return preg_replace("/[^0-9]/", "", $var);
    }
}


if(!function_exists('add90DaysToDate')) {
    function add90DaysToDate($dateString) {
        $date = new DateTime($dateString);
        $date->modify('+90 days');
        return $date->format('Y-m-d');
    }
}


if (!function_exists('formatPhone')) {
    function formatPhone($phone) {
        $phone = str_replace("+55", "", $phone);
        $phone = str_replace(" ", "", $phone);
        if (!empty($phone)) {
            $phone = clearInt($phone);
            $code = substr($phone, 0, 2);
            $prefix = substr($phone, 2, 4);
            if (strlen($phone) > 8) {
                $number = substr($phone, 6, 5);
            } else {
                $number = substr($phone, 6, 4);
            }
            $result = "(" . $code . ") " . $prefix . "-" . $number;
            return($result);
        } else {
            return "";
        }
    }
}



if (!function_exists('formatCellPhone')) {
    function formatCellPhone($cellPhone) {
        $cellPhone = str_replace("+55", "", $cellPhone);
        $cellPhone = str_replace(" ", "", $cellPhone);
        if (!empty($cellPhone)) {
            $cellPhone = clearInt($cellPhone);
            $code = substr($cellPhone, 0, 2);
            $prefix = substr($cellPhone, 3, 4);
            $number = substr($cellPhone, -4, 4);
            $result = "(" . $code . ") 9 " . $prefix . "-" . $number;
            return($result);
        } else {
            return "";
        }
    }
}



if (!function_exists('isValidCNPJ')) {
    function isValidCNPJ($cnpj) {
        $cnpj = preg_replace('/[^0-9]/', '', (string) $cnpj);
        // Valida tamanho
        if (strlen($cnpj) != 14)
            return false;
        for ($i = 0, $j = 5, $sum = 0; $i < 12; $i++) {
            $sum += $cnpj[$i] * $j;
            $j = ($j == 2) ? 9 : $j - 1;
        }
        $diference = $sum % 11;
        if ($cnpj[12] != ($diference < 2 ? 0 : 11 - $diference))
            return false;
        for ($i = 0, $j = 6, $sum = 0; $i < 13; $i++) {
            $sum += $cnpj[$i] * $j;
            $j = ($j == 2) ? 9 : $j - 1;
        }
        $diference = $sum % 11;
        return $cnpj[13] == ($diference < 2 ? 0 : 11 - $diference);
    }
}



if (!function_exists('getAge')) {
    function getAge(DateTime $birthday, $justYears = false) {
        $diference = $birthday->diff(new DateTime());
        $result = "";
        if ($diference->y) {
            $result .= $diference->format("%y anos ");
        }
        if (!$justYears) {
            if ($diference->m) {
                $result .= $diference->format(", %m meses ");
            }
            if ($diference->d) {
                $result .= $diference->format("e %d dias ");
            }
        }
        return $result;
    }
}


if (!function_exists('checkMoreThanDays')) {
    function checkMoreThanDays($sqlDateTime) {
        $now = new DateTime(); 
        $diff = $now->diff($sqlDateTime);

        if ($diff->h >= 24 || $diff->d > 0) {
           return true;
        } else {
           return false;
        }
    }
}




if (!function_exists('formatPostalCode')) {
    function formatPostalCode($postalCode) {
        $postalCode = clearInt($postalCode);
        $return = substr($postalCode, 0, 2) . "." . substr($postalCode, 2, 3) . "-" . substr($postalCode, 5, 3);
        return($return);
    }
}



if (!function_exists('getStringAccessLevel')) {
    function getStringAccessLevel($level) {
        $n = "";
        switch ($level) {
            case 'Administrator' : $n = "Administrador/Editor";
                break;
            case 'Autor' : $n = "Autor";
                break;
        }
        return $n;
    }
}

if (!function_exists('getFirstAndLastNameInitials')) {
    function getFirstAndLastNameInitials($fullName) {
        $nameParts = explode(' ', trim($fullName));
        $initials = '';
        
        if ($nameParts) {
            // Adiciona a primeira letra do primeiro nome.
            $initials .= strtoupper($nameParts[0][0]);
            
            // Se houver mais de um nome, adiciona a primeira letra do último sobrenome.
            if (count($nameParts) > 1) {
                $initials .= strtoupper($nameParts[count($nameParts) - 1][0]);
            }
        }
        return $initials;
    }
}



if (!function_exists('getEducationLevel')) {
    function getEducationLevel($level) {
        $n = '';
        switch ($level) {
            case 'kindergarten' : $n = "Ensino Infantil";
                break;
            case 'kindergartenI' : $n = "Ensino Infantil I";
                break; 
            case 'kindergartenII' : $n = "Ensino Infantil II";
                break; 
            case 'kindergartenIII' : $n = "Ensino Infantil III";
                break;          
            case 'elementarySchoolI' : $n = "Ensino Fundamental I";
                break;
            case 'elementarySchoolII' : $n = "Ensino Fundamental II";
                break;
            case 'elementarySchoolIII' : $n = "Ensino Fundamental III";
                break;
            case 'highSchool' : $n = "Ensino Médio";
                break;
            case 'higherEducation' : $n = "Ensino Superior";
                break;
        }
        return $n;
    }
}

if (!function_exists('formatCardNumber')){
    function formatCardNumber($cardNumber){
        $cardNumber = preg_replace('/\s+/', '', $cardNumber); 
        $formatted = '';
    
        for ($i = 0; $i < strlen($cardNumber); $i++) {
       
            $formatted .= $cardNumber[$i];

            if (($i % 4 == 3) && ($i < strlen($cardNumber) - 4)) {
                $formatted .= ' ';
            }
        }
    
        return $formatted;
    }
}

if (!function_exists('abbreviateName')) {
    function abbreviateName($name) {
        $maxLength = 26;
        if (mb_strlen($name) <= $maxLength) {
            return $name;
        }
    
        $words = explode(' ', $name);
        $abbreviatedName = $words[0];
    
      
        for ($i = 1; $i < count($words) - 1; $i++) {
            if (mb_strlen($abbreviatedName . ' ' . $words[$i]) >= $maxLength) {
                break;
            }
    
            $word = $words[$i];
            
            // Remove os conectores
            if (in_array(strtolower($word), ['da', 'de', 'do', 'dos', 'e'])) {
                continue;
            }
           
            $abbreviatedName .= ' ' . mb_substr($word, 0, 1) . '.';
        }
    
        // Adicione o sobrenome se tivermos espaço
        $lastName = end($words);
        if (mb_strlen($abbreviatedName . ' ' . $lastName) <= $maxLength) {
            $abbreviatedName .= ' ' . $lastName;
        }
    
        // Se ainda for muito longo, continue abreviando da direita para a esquerda
        while (mb_strlen($abbreviatedName) > $maxLength) {
            $abbreviatedName = mb_substr($abbreviatedName, 0, mb_strrpos($abbreviatedName, ' '));
            $abbreviatedName = mb_substr($abbreviatedName, 0, mb_strrpos($abbreviatedName, ' ')+2) . '.';
        }
    
        return $abbreviatedName;
    }
}


if (!function_exists('getClassShift')) {
    function getClassShift($level) {
        switch ($level) {
            case 'M' : $n = "Manhã";
                break;
            case 'A' : $n = "Tarde";
                break;
            case 'N' : $n = "Noite";
                break;
            case 'F' : $n = "Integral";
                break;
            default : $n = "Manhã"; break;

        }
        return $n;
    }
}


if(!function_exists('getTypePublicAgency')){
    function getTypePublicAgency($value){
        $map = [
            'prefeitura' => 'Prefeitura',
            'secretaria' => 'Secretaria',
            'ministerio' => 'Ministério',
            'autarquia' => 'Autarquia',
            'fundacao' => 'Fundação',
            'empresa_publica' => 'Empresa Pública',
            'sociedade_economia_mista' => 'Sociedade de Economia Mista',
            'camara_municipal' => 'Câmara Municipal',
            'assembleia_legislativa' => 'Assembleia Legislativa',
            'tribunal' => 'Tribunal',
            'defensoria_publica' => 'Defensoria Pública',
            'procuradoria' => 'Procuradoria',
            'agencia_reguladora' => 'Agência Reguladora',
            'conselho' => 'Conselho',
            'instituto' => 'Instituto',
            'universidade_publica' => 'Universidade Pública',
            'hospitais_publicos' => 'Hospitais Públicos',
            'banco_publico' => 'Banco Público',
            'correios' => 'Correios',
            'casa_civil' => 'Casa Civil',
            'casa_militar' => 'Casa Militar',
            'departamento' => 'Departamento',
            'coordenacao' => 'Coordenação',
            'gabinete' => 'Gabinete',
            'superintendencia' => 'Superintendência',
            'escolas_publicas' => 'Escolas Públicas',
            'centros_referencia_assistencia_social' => 'Centros de Referência de Assistência Social (CRAS)'
        ];
        return $map[$value] ?? $value;
    }
}



if (!function_exists('nameForWeb')) {
    function nameForWeb($nomeOriginal) {
        $string = str_replace("á", "a", $nomeOriginal);
        $string = str_replace("à", "a", $string);
        $string = str_replace("ª", "", $string);
        $string = str_replace("º", "", $string);
        $string = str_replace("ä", "a", $string);
        $string = str_replace("ã", "a", $string);
        $string = str_replace("â", "a", $string);
        $string = str_replace("é", "e", $string);
        $string = str_replace("ë", "e", $string);
        $string = str_replace("è", "e", $string);
        $string = str_replace("ê", "e", $string);
        $string = str_replace("í", "i", $string);
        $string = str_replace("ì", "i", $string);
        $string = str_replace("ï", "i", $string);
        $string = str_replace("ó", "o", $string);
        $string = str_replace("ò", "o", $string);
        $string = str_replace("ô", "o", $string);
        $string = str_replace("ö", "o", $string);
        $string = str_replace("ú", "u", $string);
        $string = str_replace("ù", "u", $string);
        $string = str_replace("û", "u", $string);
        $string = str_replace("ü", "u", $string);
        $string = str_replace("Â", "a", $string);
        $string = str_replace("Á", "a", $string);
        $string = str_replace("À", "a", $string);
        $string = str_replace("Ã", "a", $string);
        $string = str_replace("Ä", "a", $string);
        $string = str_replace("Ê", "e", $string);
        $string = str_replace("É", "e", $string);
        $string = str_replace("È", "e", $string);
        $string = str_replace("Ë", "e", $string);
        $string = str_replace("Î", "i", $string);
        $string = str_replace("Í", "i", $string);
        $string = str_replace("Ì", "i", $string);
        $string = str_replace("Ï", "i", $string);
        $string = str_replace("Ô", "o", $string);
        $string = str_replace("Ó", "o", $string);
        $string = str_replace("Ò", "o", $string);
        $string = str_replace("Õ", "o", $string);
        $string = str_replace("Ö", "o", $string);
        $string = str_replace("Û", "u", $string);
        $string = str_replace("Ú", "u", $string);
        $string = str_replace("Ù", "u", $string);
        $string = str_replace("/", "", $string);
        $string = str_replace("ç", "c", $string);
        $string = str_replace("Ç", "c", $string);
        $string = str_replace(" ", "_", $string);
        $string = str_replace("%", "_", $string);
        $string = str_replace("-", "_", $string);
        $string = str_replace("-", "_", $string);
        $string = str_replace("-", "_", $string);
        $string = str_replace("-", "_", $string);
        $string = str_replace("-", "_", $string);
        $string = str_replace(",", "_", $string);
        $string = str_replace("(", "_", $string);
        $string = str_replace(")", "_", $string);
        $string = str_replace(" ", "_", $string);
        $string = str_replace("/", "_", $string);
        $string = str_replace("\\", "_", $string);
        $string = str_replace("|", "_", $string);
        $string = str_replace("[", "_", $string);
        $string = str_replace("]", "_", $string);
        $string = str_replace("{", "_", $string);
        $string = str_replace("}", "_", $string);
        $string = str_replace("?", "_", $string);
        $string = str_replace("!", "_", $string);
        return $string;
    }
}



if (!function_exists('formatDateParse')) {
    function formatDateParse($date, $outputFormat = 'd/m/Y') {
        $formats = array(
            'd/m/Y',
            'Y-m-d',
            'c',
            'Y-m-d\TH:i:s.uP'
        );
        foreach ($formats as $format) {
            $dateObj = DateTime::createFromFormat($format, $date);
            if ($dateObj !== false) {
                break;
            }
        }
        if ($dateObj === false) {
            throw new Exception('Invalid date:' . $date);
        }
        //return $dateObj->format($outputFormat);
    }
}



if (!function_exists('isValidCellPhone')) {
    function isValidCellPhone($phone) {
        $phone = formatPhone($phone);
        static $regex;
        if ($regex === null) {
            $ddds = implode('|', array(
                11, 12, 13, 14, 15, 16, 17, 18, 19,
                21, 22, 24, 27, 28, 31, 32, 33, 34,
                35, 37, 38, 41, 42, 43, 44, 45, 46,
                47, 48, 49, 51, 53, 54, 55, 61, 62,
                64, 63, 65, 66, 67, 68, 69, 71, 73,
                74, 75, 77, 79, 81, 82, 83, 84, 85,
                86, 87, 88, 89, 91, 92, 93, 94, 95,
                96, 97, 98, 99
            ));
            $regex = '#^(\((' . $ddds . ')\) 9|\((?!' . $ddds . ')\d{2}\) )[6789]\d{3}-\d{4}$#';
        }
        return preg_match($regex, $phone) > 0;
    }
}



/**
 * Formata um número Double em Reais
 *
 * @param <Double> $numero
 * @return Real  Valor monetário tabulado
 */
if (!function_exists('formatMoney')) {
    function formatMoney($number) {
        if (!empty($number) || $number == "0") {
            return number_format($number, 2, ',', '.');
        } else {
            return "";
        }
    }
}

/**
 * Formata um número Double em Reais
 *
 * @param <Double> $numero
 * @return Real  Valor monetário tabulado
 */
if (!function_exists('formatMoney7')) {
    function formatMoney7($number) {
        if (!empty($number) || $number == "0") {
            return number_format($number, 7, ',', '.');
        } else {
            return "";
        }
    }
}

/**
 * Formata um número Double em Reais
 *
 * @param <Double> $numero
 * @return Real  Valor monetário tabulado
 */
if (!function_exists('formatReal')) {
    function formatReal($number) {
        if (!empty($number) || $number == "0") {
            $number = str_replace(".", "", $number);
            return str_replace(",", ".", $number);
        } else {
            return "";
        }
    }
}



/**
 * Formata um número Monetário em Double
 *
 * @param <String> $numero
 * @return Double  Valor double
 */
if (!function_exists('formatFloat')) {
    function formatFloat($number) {
        if (!empty($number) || $number == "0") {
            $number = str_replace(".", "", $number);
            return str_replace(",", ".", $number);
        } else {
            return "";
        }
    }
}



/**
 * Retorno o último caracter de uma string
 *
 * @param <String> $text
 * @return String  Último caracter da string
 */
if (!function_exists('lastChar')) {
    function lastChar($text) {
        return substr($text, -1);
    }
}

/**
 * Retorna o tempo desde a data informada
 */
if (!function_exists('relativeTime')) {
    function relativeTime($to, $from = false, $granularity = 1) {
        $timestamp = $to;
        if (gettype($timestamp) === 'string')
            $timestamp = strtotime($timestamp);
        $from = $from ?: time();
        if (gettype($timestamp) === 'string')
            $from = strtotime($from);
        $timeDiff = $from - $timestamp;
        $absTimeDiff = abs($timeDiff);
        $absTimeDiff -= $absTimeDiff % $granularity;
        if ($absTimeDiff <= 2) {
            return $timeDiff >= 0 ? 'agora' : 'agora';
        }
        if ($absTimeDiff < 60) {
            return sprintf($timeDiff >= 0 ? '%d á segundos' : 'em %d segundos', $absTimeDiff);
        }
        if ($absTimeDiff < 120) {
            return sprintf($timeDiff >= 0 ? 'cerca de um minuto' : 'em cerca de um minuto');
        }
        if ($absTimeDiff < 3600) {
            return sprintf($timeDiff >= 0 ? '%d minutos' : 'em %d minutos', $absTimeDiff / 60);
        }
        if ($absTimeDiff < 7200) {
            return ($timeDiff >= 0 ? 'cerca de uma hora' : 'em cerca de uma hora');
        }
        if ($absTimeDiff < 86400) {
            return sprintf($timeDiff >= 0 ? '%d horas' : 'em %d horas', $absTimeDiff / 3600);
        }
        $days29 = 29 * 86400;
        if ($absTimeDiff < $days29) {
            return sprintf($timeDiff >= 0 ? '%d dias' : 'em %d dias', round($absTimeDiff / 86400));
        }
        $days60 = 60 * 86400;
        if ($absTimeDiff < $days60) {
            return ($timeDiff >= 0 ? 'mais ou menos um mês' : 'em cerca de um mês');
        }
        $currTimeYears = date('Y', $from);
        $timestampYears = date('Y', $timestamp);
        $currTimeMonths = $currTimeYears * 12 + date('n', $from);
        $timestampMonths = $timestampYears * 12 + date('n', $timestamp);
        $monthDiff = $currTimeMonths - $timestampMonths;
        if ($monthDiff < 12 && $monthDiff > -12) {
            return sprintf($monthDiff >= 0 ? '%d meses atrás' : 'em %d meses', abs($monthDiff));
        }
        $yearDiff = $currTimeYears - $timestampYears;
        if ($yearDiff < 2 && $yearDiff > -2) {
            return $yearDiff >= 0 ? 'um ano atrás' : 'em um ano';
        }
        return sprintf($yearDiff >= 0 ? '%d anos atrás' : 'em %d anos', abs($yearDiff));
    }
}

/**
 * Retorna a data caso o dia não seja o atual ou hora formatada
 */
if (!function_exists('showTimeOrDay')) {
    function  showTimeOrDay($date, $time) {
        $currentDate = new \DateTime();
        $inputDate = new \DateTime($date);
        
        if ($inputDate->format('Y-m-d') === $currentDate->format('Y-m-d')) {
            $timeObject = new \DateTime($time);
            return $timeObject->format('H:i');
        } else {
            return $inputDate->format('d/m/Y');
        }
    }
}


/**
 * Retorna o IP de acesso ao sistema
 */
if (!function_exists('__getRealIP')) {
    function __getRealIP() {
        if (isset($_SERVER['HTTP_X_SUCURI_CLIENTIP'])) {
            $_SERVER["REMOTE_ADDR"] = $_SERVER['HTTP_X_SUCURI_CLIENTIP'];
            $_SERVER['HTTP_CLIENT_IP'] = $_SERVER["HTTP_X_SUCURI_CLIENTIP"];
        } else if (isset($_SERVER["HTTP_CF_CONNECTING_IP"])) {
            $_SERVER['REMOTE_ADDR'] = $_SERVER["HTTP_CF_CONNECTING_IP"];
            $_SERVER['HTTP_CLIENT_IP'] = $_SERVER["HTTP_CF_CONNECTING_IP"];
        }
        $client = @$_SERVER['HTTP_CLIENT_IP'];
        $forward = @$_SERVER['HTTP_X_FORWARDED_FOR'];
        $remote = @$_SERVER['REMOTE_ADDR'];
        if (filter_var($client, FILTER_VALIDATE_IP)) {
            $ip = $client;
        } elseif (filter_var($forward, FILTER_VALIDATE_IP)) {
            $ip = $forward;
        } else {
            $ip = $remote;
        }
        return $ip;
    }
}

    

/**
 * Remove os acentos de uma string
 */
if (!function_exists('removeAccents')) {   
    function removeAccents($string){
        //return iconv('UTF-8', 'ASCII//TRANSLIT', $string);
        return preg_replace(array("/(á|à|ã|â|ä)/", 
                                  "/(Á|À|Ã|Â|Ä)/", 
                                  "/(é|è|ê|ë)/", 
                                  "/(É|È|Ê|Ë)/",
                                  "/(í|ì|î|ï)/",
                                  "/(Í|Ì|Î|Ï)/",
                                  "/(ó|ò|õ|ô|ö)/",
                                  "/(Ó|Ò|Õ|Ô|Ö)/",
                                  "/(ú|ù|û|ü)/",
                                  "/(Ú|Ù|Û|Ü)/",
                                  "/(ñ)/",
                                  "/(Ñ)/", 
                                  "/ç/", 
                                  "/Ç/"),
                            explode(" ", "a A e E i I o O u U n N c C"), 
                            $string);
    }
}



/**
 * Renomeia o arquivo com o stamp atual
 */
if (!function_exists('renameFile')) {   
    function renameFile($original, $prefix){
        $extension= strrchr($original, '.');
        $newName = (!empty($prefix) ? $prefix . "_" : "") . time(); 
        return $newName . $extension;
    }
}

if (!function_exists('isValidDate')) { 
    function isValidDate($date, $format = 'd/m/Y') {
        $d = DateTime::createFromFormat($format, $date);
        return $d && $d->format($format) == $date;
    }
}


if (!function_exists('convertDateTimeBRtoDateTimeSQL')) {
    function convertDateTimeBRtoDateTimeSQL($dateTime) {
        list($date, $time) = explode(" ", $dateTime);
        list($d, $m, $y) = explode("/", $date);
        return new DateTime($y . "-" . $m . "-" . $d." ".$time);
    }
}

    /**
     * Retorna um dateTimeBR
     * @param DateTime $dateTime
     * 
     * @return string
     */
if (!function_exists('convertDateTimeSQLtoDateTimeBR')) {     
    function convertDateTimeSQLtoDateTimeBR($dateTimeSql) {
        if($dateTimeSql != null && $dateTimeSql != ''){
            try {
                return $dateTimeSql->format('d/m/Y H:i:s');
            } catch (Exception $e) {
                return '';
            }
        }
        return '';
    }
}

if (!function_exists('formatPreferentialPayment')) {
    function formatPreferentialPayment($status) {
        $s = '';
        switch ($status) {
            case 'S' : $s = "Sim";
                break;
            case 'N' : $s = "Não";
                break;     
            case 'P' : $s = "Parcelado";
                break; 
            default : $s = "Não";
                break; 
        }
        return $s;
    }
}


if (!function_exists('formatCourtOrderNature')) {
    function formatCourtOrderNature($status) {
        $s = '';
        switch ($status) {
            case 'A' : $s = "Alimentar";
                break;
            case 'C' : $s = "Comum";
                break;     
        }
        return $s;
    }
}


if (!function_exists('isWeekDay')) {
    function isWeekDay() {
        return (date('w') >= 1 && date('w') <= 5);
    }
}


if (!function_exists('sequenceLetter')) {
    function sequenceLetter($sequence) {
        $letters = ["","A","B","C","D","E","F","G","H","I","J","K","L","M","N","O","P","Q","R","S","T","U","V","W","X","Y","Z"];
        return $letters[$sequence];
    }
}


if (!function_exists('numberToRoman')) {
    function numberToRoman($number) {
        $map = array('M' => 1000, 'CM' => 900, 'D' => 500, 'CD' => 400, 'C' => 100, 'XC' => 90, 'L' => 50, 'XL' => 40, 'X' => 10, 'IX' => 9, 'V' => 5, 'IV' => 4, 'I' => 1);
        $returnValue = '';
        while ($number > 0) {
            foreach ($map as $roman => $int) {
                if($number >= $int) {
                    $number -= $int;
                    $returnValue .= $roman;
                    break;
                }
            }
        }
        return $returnValue;
    }
}


if (!function_exists('dateExtense')) {
    function dateExtense($date, $showDay = true) {
        return ($showDay ? getExtenseDay($date->format("w")) . ", " : "") . ($date->format("d") == "01" ? "1º" : $date->format("d")). " de ". getExtenseMonth($date->format("m")) . " de " . $date->format("Y");
    }
}


if (!function_exists('generateRandomCode')) {
    function generateRandomCode($type, $id) {
        $letters = ["A","B","C","D","E","F","G","H","I","J","K","L","M","N","O","P","Q","R","S","T","U","V","W","X","Y","Z"];
        $id = addZeros($id, 5);
        $letter01 = $letters[substr($id, -1)];
        $letter02 = $letters[substr($id, -2, 1)];
        return $type . addZeros(rand(0, 9999), 4) . $letters[rand(0, count($letters) -1)]. substr($id, 0, 3) . $letter02 . $letter01;        
    }
}


if (!function_exists('getDocumentStatus')) {
    function getDocumentStatus($status) {
        $statusMap = [
            Entity\Document::STATUS_DRAFT   => '<span class="label label-lg label-light-warning label-inline font-weight-bold py-2"><i class="far fa-file text-warning"></i>&nbsp;Rascunho</span>',
            Entity\Document::STATUS_WAITING_APPROVAL => '<span class="label label-lg label-light-primary label-inline font-weight-bold py-2"><i class="fad fa-user-clock text-primary"></i>&nbsp;Aguardando Homologação</span>',
            Entity\Document::STATUS_WAITING_PUBLICATION => '<span class="label label-lg label-light-success label-inline font-weight-bold py-2"><i class="fad fa-calendar-day text-success"></i>&nbsp;Aguardando Publicação</span>',
            Entity\Document::STATUS_CANCELED  => '<span class="label label-lg label-light-danger label-inline font-weight-bold py-2"><i class="fad fa-times-circle text-danger"></i>&nbsp;Cancelado</span>',
            Entity\Document::STATUS_REJECTED  => '<span class="label label-lg label-light-danger label-inline font-weight-bold py-2"><i class="fad fa-times-circle text-danger"></i>&nbsp;Rejeitado</span>',
            Entity\Document::STATUS_PUBLISHED  => '<span class="label label-lg label-light-success label-inline font-weight-bold py-2"><i class="fad fa-check-circle text-white"></i>&nbsp;Publicado</span>',
        ];
        return isset($statusMap[$status]) ? $statusMap[$status] : '<span class="label label-lg label-light-secondary label-inline font-weight-bold py-2"><i class="fad fa-question-circle text-secondary"></i>&nbsp;Desconhecido</span>';
    }
}


if (!function_exists('rendererLabelDepartment')) {
    function rendererLabelDepartment(?\Entity\Department $object) {
        $label = "";
        if($object instanceof \Entity\Department){
            $label = $object->getName() .  " (" . ($object->getPower() == "E" ? "Poder Executivo" : "Poder Legislativo") . ")";
        }
        return $label;
    }
}

