<?php

namespace App\Helpers;

class AESHelper
{
    public static function encrypt($data, $key)
    {
        $decodedKey = base64_decode($key);
        $iv = random_bytes(16);

        $cipherText = openssl_encrypt(
            json_encode($data),
            'AES-256-CBC',
            $decodedKey,
            OPENSSL_RAW_DATA,
            $iv
        );

        return base64_encode($iv . $cipherText);
    }

    public static function decrypt($encryptedData, $key)
    {
        $decodedKey = base64_decode($key);
        $data = base64_decode($encryptedData);
        $iv = substr($data, 0, 16);
        $cipherText = substr($data, 16);

        $decrypted = openssl_decrypt(
            $cipherText,
            'AES-256-CBC',
            $decodedKey,
            OPENSSL_RAW_DATA,
            $iv
        );

        return json_decode(trim($decrypted), true);
    }
}
