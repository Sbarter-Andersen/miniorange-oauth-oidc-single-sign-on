<?php


namespace MoOauthClient\LicenseLibrary\Classes;

if (defined("\x41\x42\x53\x50\x41\124\110")) {
    goto qYq;
}
exit;
qYq:
class Mo_AESEncryption
{
    public static function encrypt_data($Hi, $hr)
    {
        $hr = openssl_digest($hr, "\x73\150\141\62\x35\x36");
        $kG = "\x61\145\163\55\x31\x32\70\55\145\143\x62";
        $F2 = openssl_encrypt($Hi, $kG, $hr, OPENSSL_RAW_DATA || OPENSSL_ZERO_PADDING);
        return base64_encode($F2);
    }
    public static function decrypt_data($Hi, $hr)
    {
        $W6 = base64_decode($Hi);
        $hr = openssl_digest($hr, "\x73\150\x61\x32\65\66");
        $kG = "\101\x45\123\x2d\x31\62\70\55\105\103\x42";
        $P3 = openssl_cipher_iv_length($kG);
        $k1 = substr($W6, 0, $P3);
        $Hi = substr($W6, $P3);
        $Dq = openssl_decrypt($Hi, $kG, $hr, OPENSSL_RAW_DATA || OPENSSL_ZERO_PADDING, $k1);
        return $Dq;
    }
}
