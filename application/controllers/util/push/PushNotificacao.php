<?php

class PushNotificacao {

    var $url = 'https://fcm.googleapis.com/fcm/send';
    var $serverApiKey = "AAAA0AEtpxM:APA91bEQgp_E0Rfaevbw7KSR5Qu7kDQo8L_AKGHgpn1ge-u4sFq_-PzW8h8ka0mIXMbGPt5RC2ew38hXfiStw-nSOSRN6tqMKKei8bhycGVlzhHs03ED2d_i4WY9W8yj6wpyIbzUl-Y_";

    /**
     * Envia a notificação
     * 
     * @param $message
     * @param $data
     */
    function send($device, $title, $message, $data = array()) {
        $fields = array(
            'registration_ids' => array($device),
            'notification' => array(
                'title' => $title,
                'body' => $message
            ),
            'data' => $data
        );
        
        if (is_array($data)) {
            foreach ($data as $key => $value) {
                $fields['data'][$key] = $value;
            }
        }
        $headers = array('Authorization: key=' . $this->serverApiKey, 'Content-Type: application/json');
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $result = curl_exec($ch);
        curl_close($ch);
        $result = json_decode($result);

        if (isset($result->failure) && $result->failure != null && $result->failure != '' && $result->failure > 0) {
            $result = false;
        } else {
            $result = true;
        }
        return $result;
    }

    /**
     * Exibe o erro
     * 
     * @param type $msg
     */
    function error($msg) {
        echo "Android send notification failed with error:";
        echo "\t" . $msg;
        exit(1);
    }

}
