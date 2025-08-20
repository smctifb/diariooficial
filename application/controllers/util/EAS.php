<?php
    /**
     * Classe de criptografia EAS
     * 
     * @author Rauany Esperandim <
     */

    class EAS{
        private $key = 'gjsHOndK937Wncd5LsTGFyolMeBBCMFbftVZf3Au9yA=';
        private $generateNewKey;

        function encrypt($data) {
            $iv = openssl_random_pseudo_bytes(16);
            $encrypted = openssl_encrypt($data, 'aes-256-cbc', $this->key, OPENSSL_RAW_DATA, $iv);
            return base64_encode($iv . $encrypted);
        }
          
        function decrypt($data) {     
            $data = base64_decode($data);
            
            if (strlen($data) < 16) {
                return null;
            }

            $iv = substr($data, 0, 16);
            $encrypted = substr($data, 16);

            try {
                $decryptedHash = openssl_decrypt($encrypted, 'aes-256-cbc', $this->key, OPENSSL_RAW_DATA, $iv);
                if ($decryptedHash === false) {
                    return null;
                }
            } catch (Exception $e) {
                return null;
            }

            return $decryptedHash;
        }
        
        function encryptForUrl($data) {
            $iv = openssl_random_pseudo_bytes(16);
            $encrypted = openssl_encrypt($data, 'aes-256-cbc', $this->key, OPENSSL_RAW_DATA, $iv);
            $encoded = base64_encode($iv . $encrypted);
            return strtr($encoded, '+/=', '-_~'); // Substituir caracteres problemáticos
        }

        function decryptFromUrl($data) {
            $decoded = strtr($data, '-_~', '+/=');
            $data = base64_decode($decoded);

            if (strlen($data) < 16) {
                return null;
            }

            $iv = substr($data, 0, 16);
            $encrypted = substr($data, 16);

            try {
                $decryptedHash = openssl_decrypt($encrypted, 'aes-256-cbc', $this->key, OPENSSL_RAW_DATA, $iv);
                if ($decryptedHash === false) {
                    return null;
                }
            } catch (Exception $e) {
                return null;
            }

            return $decryptedHash;
        }

        function generateKey($length = 32) {
            $this->generateNewKey = bin2hex(openssl_random_pseudo_bytes($length / 2));
            return 'Chave gerada: '.$this->generateNewKey. PHP_EOL;
        }
  
    }
?>