<?php

class ClientInfo {

    private function getUserIP() {
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            return $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            return $_SERVER['HTTP_X_FORWARDED_FOR'];
        } else {
            return $_SERVER['REMOTE_ADDR'];
        }
    }

    private function getBrowserInfo() {
        $userAgent = $_SERVER['HTTP_USER_AGENT'];
        
        if (strpos($userAgent, 'Firefox') !== false) {
            $browser = 'Mozilla Firefox';
        } elseif (strpos($userAgent, 'Chrome') !== false) {
            $browser = 'Google Chrome';
        } elseif (strpos($userAgent, 'Safari') !== false) {
            $browser = 'Apple Safari';
        } elseif (strpos($userAgent, 'MSIE') !== false || strpos($userAgent, 'Trident') !== false) {
            $browser = 'Internet Explorer';
        } else {
            $browser = 'Other browser';
        }

        return $browser;
    }

    private function getOperatingSystem() {
        $userAgent = $_SERVER['HTTP_USER_AGENT'];
        
        if (preg_match('/android/i', $userAgent)) {
            $os = 'Android';
        } elseif (preg_match('/iphone|ipad|ipod/i', $userAgent)) {
            $os = 'iOS';
        } elseif (preg_match('/linux/i', $userAgent)) {
            $os = 'Linux';
        } elseif (preg_match('/macintosh|mac os x/i', $userAgent)) {
            $os = 'Mac OS';
        } elseif (preg_match('/windows|win32/i', $userAgent)) {
            $os = 'Windows';
        } else {
            $os = 'Outro sistema operacional';
        }

        return $os;
    }

    private function getNetworkInfo() {
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? 'https' : 'http';
        $port = $_SERVER['SERVER_PORT'];

        return [
            'protocol' => $protocol,
            'port' => $port
        ];
    }

    public function getClientInfo() {
        $userIP = $this->getUserIP();
        $userAgent = $_SERVER['HTTP_USER_AGENT'];
        $browserInfo = $this->getBrowserInfo();
        $operatingSystem = $this->getOperatingSystem();
        $networkInfo = $this->getNetworkInfo();

        $data = [
            'ip' => $userIP,
            'browser' => $browserInfo,
            'operating_system' => $operatingSystem,
            'user_agent' => $userAgent,
            'protocol' => $networkInfo['protocol'],
            'port' => $networkInfo['port']
        ];

        return $data;
    }
}