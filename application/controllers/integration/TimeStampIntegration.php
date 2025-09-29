<?php

/**
 * Classe para integração e retorno do carimbo de tempo
 *  
 * @author Cledson Lodi <cledson@imaxis.com.br>
 * 
 */
class TimeStampIntegration {



    /** CREDENCIAIS PARA TESTE - AMBIENTE DE HOMOLOGAÇÃO */
    private $apiUrl = "https://hub2.bry.com.br/fw/v1/pdf/carimbar";
  //  private $apiUrl = "https://cloud-hom.bry.com.br/fw/v1/pdf/carimbar";
    private $clientId = "475b7feb-5e6b-4605-aa16-af6edb82428a";
    private $clientSecret = "SL5thiiWPLa8JJgsXXaASPPp70sET98eDMtuZW7FPupoBFoO0oBIug==";
    private $refreshToken = "eyJhbGciOiJIUzI1NiIsInR5cCIgOiAiSldUIiwia2lkIiA6ICI5NzQ5ZTgyYi1jNGVlLTQ3OGYtODUyMS1mM2RjMDg2NjNiYmIifQ.eyJleHAiOjE3NTgzMjA0OTEsImlhdCI6MTc1ODMxODY5MSwianRpIjoiYzRiYzA4ZmYtMTg4OC00NzZlLTkzODQtYmQ4ZmEyODY4YmIxIiwiaXNzIjoiaHR0cHM6Ly9jbG91ZC5icnkuY29tLmJyL2F1dGgvcmVhbG1zL2Nsb3VkIiwiYXVkIjoiaHR0cHM6Ly9jbG91ZC5icnkuY29tLmJyL2F1dGgvcmVhbG1zL2Nsb3VkIiwic3ViIjoiZjplYTFkODY0Zi03ODcxLTQzZDYtYmNiZi0xMTg3YzdmYjgxODY6cG1mYmNvbnQiLCJ0eXAiOiJSZWZyZXNoIiwiYXpwIjoidGVyY2Vpcm9zIiwic2Vzc2lvbl9zdGF0ZSI6IjJlNTg1YTk5LWY5NDMtNDNmNC1hMWRlLTI4NWE0YTdjN2VlMCIsInNjb3BlIjoicHJvZmlsZSBlbWFpbCIsInNpZCI6IjJlNTg1YTk5LWY5NDMtNDNmNC1hMWRlLTI4NWE0YTdjN2VlMCJ9.T3s3HpzO4G-WPJlpCJ7JYPNnheb9E2VeEhihSkN7mbs";
    private $accessToken =  "eyJhbGciOiJSUzI1NiIsInR5cCIgOiAiSldUIiwia2lkIiA6ICJFTjI1UTRjTnZEYW1XSjFuUUVIdmhzN1k0VDZEZlhxQnNGZ0N0WVBHS2Y4In0.eyJleHAiOjE3NTg2MjQzNjYsImlhdCI6MTc1ODYyMjU2NiwianRpIjoiN2I4MmU1ZTgtZTRmOC00Y2E1LTkwZGQtOGIxNzAzYzk5ZWRmIiwiaXNzIjoiaHR0cHM6Ly9jbG91ZC5icnkuY29tLmJyL2F1dGgvcmVhbG1zL2Nsb3VkIiwiYXVkIjoiYWNjb3VudCIsInN1YiI6ImY6ZWExZDg2NGYtNzg3MS00M2Q2LWJjYmYtMTE4N2M3ZmI4MTg2OnBtZmJjb250IiwidHlwIjoiQmVhcmVyIiwiYXpwIjoidGVyY2Vpcm9zIiwic2Vzc2lvbl9zdGF0ZSI6Ijg1YTBlZjdjLWI5MWMtNDk1NS1iNThmLWVkNzI4YTUwZTdiMiIsInJlYWxtX2FjY2VzcyI6eyJyb2xlcyI6WyJvZmZsaW5lX2FjY2VzcyIsImRlZmF1bHQtcm9sZXMtY2xvdWQiLCJ1c3VhcmlvIiwidW1hX2F1dGhvcml6YXRpb24iLCJ1c2VyIl19LCJyZXNvdXJjZV9hY2Nlc3MiOnsiYWNjb3VudCI6eyJyb2xlcyI6WyJtYW5hZ2UtYWNjb3VudCIsIm1hbmFnZS1hY2NvdW50LWxpbmtzIiwidmlldy1wcm9maWxlIl19fSwic2NvcGUiOiJwcm9maWxlIGVtYWlsIiwic2lkIjoiODVhMGVmN2MtYjkxYy00OTU1LWI1OGYtZWQ3MjhhNTBlN2IyIiwiY29kZSI6Ijc3ODE2NTEwMDAwMTY2IiwiY2xvdWRfYXBwX2tleSI6ImFwcC5wbWZiY29udC4xNzU4MzE4NjIyMTc0IiwiZW1haWxfdmVyaWZpZWQiOmZhbHNlLCJuYW1lIjoiTVVOSUNJUElPIERFIEZSQU5DSVNDTyBCRUxUUkFPIiwiY2xvdWRfdG9rZW4iOiI3TlRyZDBLeGhXRWRrOFlVanBKVTFXMGp3cG9Ga0NzYkFjNDhXUWcycXMyZFh5M3BDZkNqY1lMZFNBSjdYdkFsIiwicHJlZmVycmVkX3VzZXJuYW1lIjoicG1mYmNvbnQiLCJnaXZlbl9uYW1lIjoiTVVOSUNJUElPIiwiZmFtaWx5X25hbWUiOiJERSBGUkFOQ0lTQ08gQkVMVFJBTyJ9.iG07PlKqYURwHLsXA4tpgw9a67cVsVX9HDHognuIe8TlgHWTEsWOmapa7vWzjQVspoSpbLrewhhoM9q4sRp93nvPQI5fQ88NDbkEDrJQWV0NIWpeyjDBw7UvFALm4tGRRIkWk2iP2DxkJL5ExN6bX-9X3736WK6wy6HzvkzS9ShCnbHy-3KMswijFY4boe3cNIU-0VewMJD3DXigZxb-mWJ-_6akayLWIpNkKgxESCgs-nS99ua-eWJ7vE793QgSB8NBzJA0TEf38k1h8F5kQqPUvHDk33Pkgh0Pl04-3HuBleuAiCfd6Kw_6M70ZOAgp2c7DP_XUU9cP5nzDnE75Q";

    /**
     * Construtor principal - padrão
     *
     * @param array $arrayPermissions
     * @param boolean $form
     */
    public function __construct() {}


    public function stampDocument($filePath) {
        $result = [];
        try {
            $ch = curl_init();
            $curlFile = new \CURLFile($filePath, 'application/pdf', 'file.pdf');
            curl_setopt($ch, CURLOPT_URL, $this->apiUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 10);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, [
                'documento[0]' => $curlFile,
                'tipoRetorno' => "BASE64",
                'algoritmoHash' => "SHA256"
            ]);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
               // "Content-Type: application/json",
                "Authorization: Bearer " . $this->accessToken
            ));
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $responseJson = json_decode($response);
            curl_close($ch);
            if($httpCode == 200) {
                $result = ['status' => true, "base64" => $responseJson[0]]; //->documentos[0]->hash, "base64" => $responsejson->documentos[0]->hash]]
                echo "Resposta JSON da finalização:\n\n";
                echo $response;
            } else {
                echo "RESPONSE: >> " . $response;
                $result = ["status" => false, "message" => $responseJson['message']];
            }
        } catch (Exception $ex) {
            echo $ex->getMessage();
            $result = ["status" => false, "message" => $ex->getMessage()];
        }
        return (object) $result;
    }
}