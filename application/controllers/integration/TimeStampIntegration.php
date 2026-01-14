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
    private $tokenUrl = "https://cloud.bry.com.br/token-service/jwt ";
  //  private $apiUrl = "https://cloud-hom.bry.com.br/fw/v1/pdf/carimbar";
    private $clientId = "c32c500c-3637-4f57-a377-028ecf79ff29";
    private $clientSecret = "gyC933wl+qFEW6WJtboIlHWIdzLJL98dnCdFjjRAnLQIy60I2T47qQ==";
    private $refreshToken = "eyJhbGciOiJIUzI1NiIsInR5cCIgOiAiSldUIiwia2lkIiA6ICI5NzQ5ZTgyYi1jNGVlLTQ3OGYtODUyMS1mM2RjMDg2NjNiYmIifQ.eyJleHAiOjE3NTk5NTUyMTMsImlhdCI6MTc1OTk1MzQxMywianRpIjoiMmIxMWRmZTgtNzU2Ni00NzZlLWJjZmMtNWMxZGQzZWI5ODliIiwiaXNzIjoiaHR0cHM6Ly9jbG91ZC5icnkuY29tLmJyL2F1dGgvcmVhbG1zL2Nsb3VkIiwiYXVkIjoiaHR0cHM6Ly9jbG91ZC5icnkuY29tLmJyL2F1dGgvcmVhbG1zL2Nsb3VkIiwic3ViIjoiZjplYTFkODY0Zi03ODcxLTQzZDYtYmNiZi0xMTg3YzdmYjgxODY6cG1mYmNvbnQiLCJ0eXAiOiJSZWZyZXNoIiwiYXpwIjoidGVyY2Vpcm9zIiwic2Vzc2lvbl9zdGF0ZSI6IjA4YTA1Y2E2LWY3ZWYtNDc4NC1iNDc1LWY4ZGE3YTEzMjY5OSIsInNjb3BlIjoicHJvZmlsZSBlbWFpbCIsInNpZCI6IjA4YTA1Y2E2LWY3ZWYtNDc4NC1iNDc1LWY4ZGE3YTEzMjY5OSJ9.WqAnQuDN8nM-d-6kP3gBNSujpnFdkxey-94PwuDVwGw";


    private $accessToken =  "eyJhbGciOiJSUzI1NiIsInR5cCIgOiAiSldUIiwia2lkIiA6ICJFTjI1UTRjTnZEYW1XSjFuUUVIdmhzN1k0VDZEZlhxQnNGZ0N0WVBHS2Y4In0.eyJleHAiOjE3NjA0NzUwODgsImlhdCI6MTc2MDQ3MzI4OCwianRpIjoiYmFhZDAyYzctY2RhNC00NmY3LWEyZjYtNzViMjA5NWY3OWIwIiwiaXNzIjoiaHR0cHM6Ly9jbG91ZC5icnkuY29tLmJyL2F1dGgvcmVhbG1zL2Nsb3VkIiwiYXVkIjoiYWNjb3VudCIsInN1YiI6ImY6ZWExZDg2NGYtNzg3MS00M2Q2LWJjYmYtMTE4N2M3ZmI4MTg2OnBtZmJjb250IiwidHlwIjoiQmVhcmVyIiwiYXpwIjoidGVyY2Vpcm9zIiwic2Vzc2lvbl9zdGF0ZSI6IjVhNGMxZWJlLWQ3YmMtNDU4NS04MDcyLTM2YzBjODMzMTdlMyIsInJlYWxtX2FjY2VzcyI6eyJyb2xlcyI6WyJvZmZsaW5lX2FjY2VzcyIsImRlZmF1bHQtcm9sZXMtY2xvdWQiLCJ1c3VhcmlvIiwidW1hX2F1dGhvcml6YXRpb24iLCJ1c2VyIl19LCJyZXNvdXJjZV9hY2Nlc3MiOnsiYWNjb3VudCI6eyJyb2xlcyI6WyJtYW5hZ2UtYWNjb3VudCIsIm1hbmFnZS1hY2NvdW50LWxpbmtzIiwidmlldy1wcm9maWxlIl19fSwic2NvcGUiOiJwcm9maWxlIGVtYWlsIiwic2lkIjoiNWE0YzFlYmUtZDdiYy00NTg1LTgwNzItMzZjMGM4MzMxN2UzIiwiY29kZSI6Ijc3ODE2NTEwMDAwMTY2IiwiY2xvdWRfYXBwX2tleSI6ImFwcC5wbWZiY29udC4xNzU5NDQxOTU5Nzg4IiwiZW1haWxfdmVyaWZpZWQiOmZhbHNlLCJuYW1lIjoiTVVOSUNJUElPIERFIEZSQU5DSVNDTyBCRUxUUkFPIiwiY2xvdWRfdG9rZW4iOiJEdkF0ZTRJWUhic2VkcmgxaG9lNDBjSnlKaU5aVU9JQWdKbjZYUGdpb0F5clpiS0NtbVZiNlQ2ek8wOGUwa1lOIiwicHJlZmVycmVkX3VzZXJuYW1lIjoicG1mYmNvbnQiLCJnaXZlbl9uYW1lIjoiTVVOSUNJUElPIiwiZmFtaWx5X25hbWUiOiJERSBGUkFOQ0lTQ08gQkVMVFJBTyJ9.P6Sz64itjOU0Ou9ZnXFBqtDzRW4YCkCcFcIB0dlq8FLcgSgnhcClh2L-xVtuHUERk9vqV9MrvUleWGpdEIB61LU3W4oi0ute3WRaM16WEKVULfQ7ZF73DkqizsXPxXCTGH-WFKo7nzd0x9AgEaBpkIPpIJbFnXFcAmdgJptgyN23XWsDEOMgyMxRkceRd0N1u6EpHE_P8JuN2lb0loDc8jvNSt9_-ZUVOJtgQf_cb_l0NFsf-LvzgXtkeO3pIQqK7bHxbDe4rBsRrDXKgubRZFRrCvAtc8TadCnRFojfUEE3U3eSAvS_0Q7yIBiw6qwoB4YZMcmSSt3UdfA63aMBoQ";

    /**
     * Construtor principal - padrão
     *
     * @param array $arrayPermissions
     * @param boolean $form
     */
    public function __construct() {}



    /**
     * Método para carimbar o documento via API
     * 
     * @param string $filePath Caminho do arquivo a ser carimbado
     * @return object Retorna um objeto com o status e o base64 do arquivo carimbado
     */
    public function stampDocument($filePath) {
        $result = [];
        try {
          //  echo $this->accessToken."<br><br>";
            $this->getTokens();
         //   echo $this->accessToken."<br>";
            $ch = curl_init();
            $curlFile = new \CURLFile($filePath, 'application/pdf', 'file.pdf');
            curl_setopt($ch, CURLOPT_URL, $this->apiUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 500);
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
             //   echo "Resposta JSON da finalização:\n\n";
            //    echo $response;
            } else {
                echo "RESPONSE: >> " . $response;
                $result = ["status" => false, "message" => $response];
            }
        } catch (Exception $ex) {
          //  echo $ex->getMessage();
            $result = ["status" => false, "message" => $ex->getMessage()];
        }
        return (object) $result;
    }



    /**
    * Função para obter os tokens de acesso
    * Seta os tokens para a próxima requisição
    */
    public function getTokens() {
        $result = [];
        try {
            $data = array('grant_type'=>'client_credentials','client_id'=> $this->clientId,'client_secret'=> $this->clientSecret);
            $query = http_build_query($data);
            $curlToken = curl_init();
            curl_setopt_array($curlToken, array(
                CURLOPT_URL => $this->tokenUrl,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "POST",
                CURLOPT_POSTFIELDS => $query,
                CURLOPT_HTTPHEADER => array(
                    "Content-Type: application/x-www-form-urlencoded"
                ),
            ));
            $respostaToken = curl_exec($curlToken);
            curl_close($curlToken);
            $respostaToken = json_decode($respostaToken);
            $this->accessToken = $respostaToken->access_token;
            $this->refreshToken = $respostaToken->refresh_token;
            $result = ["status" => true];
        } catch (Exception $ex) {
            $result = ["status" => false, "message" => $ex->getMessage()];
        }
        return (object) $result;
    }
}
