<?php

final class ConnectionUtilities
{
    public static function curl(string $url): string|false
    {
         $options = [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => strtoupper('GET'),
            CURLOPT_TIMEOUT => 10,
            CURLOPT_SSL_VERIFYPEER => false, // Disable SSL verification for testing purposes; remove in production
        ];

        $curl = curl_init($url);
        if ($curl === false) {
            throw new RuntimeException('Unable to initialize cURL.');
        }

        curl_setopt_array($curl, $options);
        $content = curl_exec($curl);
        $error = curl_error($curl);
        unset($curl);
        
        return $content;
    }
}