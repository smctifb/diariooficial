<?php

/**
 * Description of PushMessageIOS
 *
 * @author Rauany
 */
class PushIOS {

    //servidor de produção
    var $tHost = 'gateway.push.apple.com';
    //servidor de desenvolvimento
    //var $tHost = 'gateway.sandbox.push.apple.com';
    // porta padrão
    var $tPort = 2195;
    // o certificado deve ser individual para cada aplicação
    var $tCert = '';
    //senha opcional
    var $tPassphrase = 'ajx*45h';
    //token divices
    var $devices = null;

    function __construct() {
        $this->tCert = dirname(__FILE__) . '/smartq.pem';
    }

    function setDevices($deviceIds) {
        if (is_array($deviceIds)) {
            $this->devices = $deviceIds;
        } else {
            $this->devices = array($deviceIds);
        }
    }

    function send($title, $tAlert, $area, $id = null) {
        // The Badge Number for the Application Icon (integer >=0).
        $tBadge = 1;
        // Audible Notification Option.
        $tSound = 'default';
        // Create the message content that is to be sent to the device.
        $tBody['aps'] = array(
            'alert' => array('title' => $title, 'body' => $tAlert),
            'badge' => $tBadge,
            'sound' => $tSound,
        );
        $tBody ['area'] = $area;
        if ($id != null) {
            $tBody ['id'] = $id;
        }
        // $tBody ['objectId'] = $objectId;
        // Encode the body to JSON.
        $tBody = json_encode($tBody);
        // Create the Socket Stream.
        $tContext = stream_context_create();
        stream_context_set_option($tContext, 'ssl', 'local_cert', $this->tCert);
        // Remove this line if you would like to enter the Private Key Passphrase manually.
        stream_context_set_option($tContext, 'ssl', 'passphrase', $this->tPassphrase);
        // Open the Connection to the APNS Server.
        $tSocket = stream_socket_client('ssl://' . $this->tHost . ':' . $this->tPort, $error, $errstr, 60, STREAM_CLIENT_CONNECT | STREAM_CLIENT_PERSISTENT, $tContext);

        // Check if we were able to open a socket.
        if (!$tSocket)
            exit("APNS Connection Failed: $error $errstr" . PHP_EOL);

        foreach ($this->devices as $divice) {
            // Build the Binary Notification.
            $tMsg = chr(0) . chr(0) . chr(32) . pack('H*', $divice) . pack('n', strlen($tBody)) . $tBody;
        }

        // Send the Notification to the Server.
        $tResult = fwrite($tSocket, $tMsg, strlen($tMsg));
        if ($tResult)
            return 'Delivered Message to APNS' . PHP_EOL;
        else
            return 'Could not Deliver Message to APNS' . PHP_EOL;
        // Close the Connection to the Server.
        fclose($tSocket);
    }

}
