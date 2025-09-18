<?php

/**
 * Classe para integração e retorno do carimbo de tempo
 *  
 * @author Cledson Lodi <cledson@imaxis.com.br>
 * 
 */
class TimeStampIntegration {


    // TOKEN AUTHORIZATION GERADO NO BRY CLOUD
    private $token = "264e29db-7f77-4edc-862b-d73498401ea4";

    /** CREDENCIAIS PARA TESTE - AMBIENTE DE HOMOLOGAÇÃO */
   // private $apiUrl = "https://fw2.bry.com.br/api/carimbo-service/v1/timestamps";
    private $apiUrl = "https://cloud-hom.bry.com.br/carimbo-do-tempo/tsp";
    private $clientId = "264e29db-7f77-4edc-862b-d73498401ea4";
    private $clientSecret = "OYJtuWv4S2kWPXOb5IqtNP7e90C7Py2WtdrVhFDuv6KCfL2K0ayu1A==";
    private $refreshToken = "eyJhbGciOiJIUzI1NiIsInR5cCIgOiAiSldUIiwia2lkIiA6ICJhNzRhNmMwMi04MTI5LTRmN2EtYWVhMi0zM2JlYzgxZmM3NDQifQ.eyJleHAiOjE3NjA3MzExNTMsImlhdCI6MTc1ODEzOTE1MywianRpIjoiNjI3NjFmMzMtMGZhNC00ZThlLWEwMjktYTRkMTRhOTE5NzVlIiwiaXNzIjoiaHR0cHM6Ly9jbG91ZC1ob20uYnJ5LmNvbS5ici9hdXRoL3JlYWxtcy9jbG91ZCIsImF1ZCI6Imh0dHBzOi8vY2xvdWQtaG9tLmJyeS5jb20uYnIvYXV0aC9yZWFsbXMvY2xvdWQiLCJzdWIiOiJmOjk1MDE5Njk3LTFmZWItNDI0Yy1hMzZmLTc5YzY0YjU5ZDMyYzpmcmFuY2lzY29iZWx0cmFvIiwidHlwIjoiUmVmcmVzaCIsImF6cCI6InRlcmNlaXJvcyIsInNlc3Npb25fc3RhdGUiOiIzYTAwMWI2My05MTIwLTQ3NGItYjcxZS1mN2ExZWEyOTY5ZTkiLCJzY29wZSI6InByb2ZpbGUgZW1haWwiLCJzaWQiOiIzYTAwMWI2My05MTIwLTQ3NGItYjcxZS1mN2ExZWEyOTY5ZTkifQ.q1FD_9lTkqcfDbcOtCETUyVjYcQDm95hfDkNox_8neA";
    private $accessToken =  "eyJhbGciOiJSUzI1NiIsInR5cCIgOiAiSldUIiwia2lkIiA6ICI4R2QyX3JWbnZWcllsQk1GaXVLNTdMVldFbnBUOF9YTlZzYTBxUVRGN1Q4In0.eyJleHAiOjE3NTgyMjU1NTMsImlhdCI6MTc1ODEzOTE1MywianRpIjoiOWI0YzM1MDctMDIyYS00ZWUxLWE3YTQtNTZlZjcwY2ZkNmFjIiwiaXNzIjoiaHR0cHM6Ly9jbG91ZC1ob20uYnJ5LmNvbS5ici9hdXRoL3JlYWxtcy9jbG91ZCIsImF1ZCI6ImFjY291bnQiLCJzdWIiOiJmOjk1MDE5Njk3LTFmZWItNDI0Yy1hMzZmLTc5YzY0YjU5ZDMyYzpmcmFuY2lzY29iZWx0cmFvIiwidHlwIjoiQmVhcmVyIiwiYXpwIjoidGVyY2Vpcm9zIiwic2Vzc2lvbl9zdGF0ZSI6IjNhMDAxYjYzLTkxMjAtNDc0Yi1iNzFlLWY3YTFlYTI5NjllOSIsImFsbG93ZWQtb3JpZ2lucyI6WyIvKiJdLCJyZWFsbV9hY2Nlc3MiOnsicm9sZXMiOlsiZGVmYXVsdC1yb2xlcy1teXJlYWxtIiwib2ZmbGluZV9hY2Nlc3MiLCJ1c3VhcmlvIiwidW1hX2F1dGhvcml6YXRpb24iLCJ1c2VyIl19LCJyZXNvdXJjZV9hY2Nlc3MiOnsiYWNjb3VudCI6eyJyb2xlcyI6WyJtYW5hZ2UtYWNjb3VudCIsIm1hbmFnZS1hY2NvdW50LWxpbmtzIiwidmlldy1wcm9maWxlIl19fSwic2NvcGUiOiJwcm9maWxlIGVtYWlsIiwic2lkIjoiM2EwMDFiNjMtOTEyMC00NzRiLWI3MWUtZjdhMWVhMjk2OWU5IiwiY2xvdWRfYXBwX2tleSI6ImFwcC5mcmFuY2lzY29iZWx0cmFvLjE3NTgxMzc5NjQyNDUiLCJjb2RlIjoiNzc4MTY1MTAwMDAxNjYiLCJlbWFpbF92ZXJpZmllZCI6ZmFsc2UsIm5hbWUiOiJQcmVmZWl0dXJhIE11bmljaXBhbCBkZSBGcmFuY2lzY28gQmVsdHLDo28iLCJwcmVmZXJyZWRfdXNlcm5hbWUiOiJmcmFuY2lzY29iZWx0cmFvIiwiY2xvdWRfdG9rZW4iOiJlSW9OTWlCSVAwS1RKcDNRT2hoZnY2SWtqM0s2dGR5ZkwxaGpIOEJRaWF3Vk5OelkwMmxycWpCQXZyeEJHTGVmIiwiZ2l2ZW5fbmFtZSI6IlByZWZlaXR1cmEiLCJmYW1pbHlfbmFtZSI6Ik11bmljaXBhbCBkZSBGcmFuY2lzY28gQmVsdHLDo28ifQ.S_X2K4Lizne5Qb79Ty9lqwmtm2fXakJtT8li87AExeOcSsZZOVndUuKqbX9tlFGwVI3udEIHB4SLhbXmrOzcijFAaWSHau9GChdL_46jvx-K1U6Kc9jq6t513jN-5sVckGmjB1Q8XJoo3xEcDSOtmaeZyf4NGaCHSanWyE6UWB7YJ9y2EMVaOg_dC7LiWbVuNZZytU8_JQfVJ2HDXL2N3OkWCIz7AdhCpReGO1UmkbrrG94kjT2vUi-881yxhNAAXW1JoRwbzgs2JDlVioBAtL_3mArxCi01V50roBDaWypgjQqpSX4UEejBco9BPqzAZShH1hgO7uNaNzu7BRg-TQ";


    /**
     * Construtor principal - padrão
     *
     * @param array $arrayPermissions
     * @param boolean $form
     */
    public function __construct() {}



    /**
     * Creates a Timestamp Requestfile from a hash
     *
     * @param string $hash: The hashed data (sha1)
     * @return string: path of the created timestamp-requestfile
     */
    public static function createRequestfile ($filePath) {
        $document = file_get_contents($filePath);
        $hash = hash ( 'sha256', $document);
        if (strlen($hash) !== 64)
            throw new Exception("Invalid Hash.");
        $outfilepath = self::createTempFile();
        $cmd = "openssl ts -query -digest ".escapeshellarg($hash)." -sha256 -cert -out ".escapeshellarg($outfilepath);
        $retarray = array();
        exec($cmd." 2>&1", $retarray, $retcode);
        if ($retcode !== 0)
            echo "OpenSSL does not seem to be installed: ".implode(", ", $retarray);
        if (stripos($retarray[0], "openssl:Error") !== false)
            echo ("There was an error with OpenSSL. Is version >= 0.99 installed?: ".implode(", ", $retarray));
        return $outfilepath;
    }



    /**
     * Create a tempfile in the systems temp path
     *
     * @param string $str: Content which should be written to the newly created tempfile
     * @return string: filepath of the created tempfile
     */
    public static function createTempFile ($str = "") {
        $tempFilename = tempnam(sys_get_temp_dir(), rand());
        if (!file_exists($tempFilename))
            throw new Exception("Tempfile could not be created");
            
        if (!empty($str) && !file_put_contents($tempFilename, $str))
            throw new Exception("Could not write to tempfile");
        return $tempFilename;
    }


    /**
     * Signs a timestamp requestfile at a TSA using CURL
     *
     * @param string $requestfile_path: The path to the Timestamp Requestfile as created by createRequestfile
     * @param string $tsa_url: URL of a TSA
     * @param string $identifier: API Key Identifier
     * @param string $secret: API Key Secret
     * @return object
     */
    public function signRequestFile ($filePath, $hash) {
        //if (!file_exists($filePath))
        //    throw new Exception("The Requestfile was not found");
       // echo file_get_contents($filePath);

       $tempFile = $this->createRequestfile($filePath);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_BINARYTRANSFER, 1);
      //  curl_setopt($ch, CURLOPT_POSTFIELDS, file_get_contents($filePath));
        curl_setopt($ch, CURLOPT_POSTFIELDS, $hash);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/timestamp-query'));
        curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/4.0 (compatible; MSIE 5.01; Windows NT 5.0)");
		curl_setopt($ch, CURLOPT_USERPWD, $this->clientId . ":" . $this->clientSecret);
        $binaryResponseString = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($status != 200 || !strlen($binaryResponseString))
            throw new Exception("The request failed");
        
        //$base64ResponseString = base64_encode($binaryResponseString);
        //$responseTime = ""; //self::getTimestampFromAnswer($base64ResponseString);
        echo $binaryResponseString;
       // echo $base64ResponseString."<br>";
      //  echo $responseTime;
       // return (object) array("status" => true, "response_string" => $base64ResponseString, "timestamp" => $responseTime);
        return (object) array("status" => false);
    }



    /**
     * Extracts the unix timestamp from the base64-encoded response string as returned by signRequestfile
     *
     * @param string $base64_response_string: Response string as returned by signRequestfile
     * @return int: unix timestamp
     */
    public static function getTimestampFromAnswer ($base64ResponseString) {
        $binaryResponseString = base64_decode($base64ResponseString);
        $responseFile = self::createTempFile($binaryResponseString);
        $cmd = "openssl ts -reply -in ".escapeshellarg($responseFile)." -text";
        $retArray = array();
        exec($cmd." 2>&1", $retArray, $retCode);
        if ($retCode !== 0)
            throw new Exception("The reply failed: ".implode(", ", $retArray));
        
        $matches = array();
        $responseTime = 0;
        foreach ($retArray as $retLine) {
            if (preg_match("~^Time\sstamp\:\s(.*)~", $retLine, $matches)){
                $responseTime = $matches[1];
                break;      
            }   
        }
        if (!$responseTime)
            throw new Exception("The Timestamp was not found");   
        return $responseTime;
    }





    function generateTimeStampFile($filename) {
        $document = file_get_contents($filename);
        $documentB64 = base64_encode($document);
        $documentB64Decoded = utf8_decode($documentB64);
        $json = '{"nonce": "1",
                "hashAlgorithm": "SHA256",
                "format": "FILE", 
                "documents": [{"content": "' . $documentB64Decoded . '", 
                "nonce": "1"}]}';

        // CRIA A REQUISIÇÃO DA EMISSÃO
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $this->apiUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS =>$json,
            CURLOPT_HTTPHEADER => array(
                "Content-Type: application/json",
                "Authorization: Bearer " . $this->token
            ),
        ));

        // ENVIA A REQUISIÇÃO PARA O BRY FRAMEWORK
        $response = curl_exec($curl);
        $httpcode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $responseJson = json_decode($response);
        curl_close($curl);
        if($httpcode == 200) {
            echo "Resposta JSON da finalização:\n\n";
            echo $response;
            echo "\n\n__________________________________________________\n\n";
            echo "Nonce do Carimbo do Tempo: " . $responseJson->nonce . "\n\n";
            echo "Carimbo do Tempo em Base64: " . $responseJson->timeStamps[0]->content . "\n\n";
        } else {
            echo $response;
        }
    }



    /**
     * Gera o time stamp remoto a partir do hash do documento
     * 
     * @param string $documentHash
     * @return object
     */
    function generateTimeStampHash($documentHash) {
        $json = '{"nonce": "1",
                "hashAlgorithm": "SHA256",
                "format": "HASH", 
                "documents": [{"content": "' . $documentHash . '", 
                "nonce": "1"}]}';
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $this->apiUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS =>$json,
           /* CURLOPT_HTTPHEADER => array(
                "Content-Type: application/json",
                "Authorization: Bearer " . base64_encode($this->clientId . ":" . $this->clientSecret)
            ),*/
            CURLOPT_HTTPHEADER => array(
                "Content-Type: application/timestamp-query",
                "Authorization: Bearer " . base64_encode($this->clientId . ":" . $this->clientSecret)
            ),
        ));
        $response = curl_exec($curl);
        $httpcode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $responseJson = json_decode($response);
        curl_close($curl);
        echo (utf8_decode($response));
        if($httpcode == 200) {
            $result = ['status'=> true, "nonce" => $responseJson->nonce, "timestamp"=>$responseJson->timeStamps[0]->content];
            //echo "Resposta JSON da finalização:\n\n";
            var_dump($response);
           // echo "\n\n__________________________________________________\n\n";
           // echo "Nonce do Carimbo do Tempo: " . $response->nonce . "\n\n";
           // echo "Carimbo do Tempo em Base64: " . $response->timeStamps[0]->content . "\n\n";
        } else {
            $result = ["status" => false, "message" => "Não foi possível gerar o carimbo de tempo:<br>" . $response];
        }
        return (object) $result;
    }




}