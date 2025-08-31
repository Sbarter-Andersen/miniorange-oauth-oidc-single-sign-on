<?php


namespace MoOauthClient\LicenseLibrary\Utils;

use MoOauthClient\LicenseLibrary\Classes\Mo_AESEncryption;
use MoOauthClient\LicenseLibrary\Classes\Mo_License_Dao;
use MoOauthClient\LicenseLibrary\Exceptions\Mo_License_Grace_Expired_Exception;
use MoOauthClient\LicenseLibrary\Exceptions\Mo_License_Invalid_Expiry_Date_Exception;
use MoOauthClient\LicenseLibrary\Exceptions\Mo_License_Missing_Customer_Email_Exception;
use MoOauthClient\LicenseLibrary\Exceptions\Mo_License_Missing_License_Key_Exception;
use MoOauthClient\LicenseLibrary\Exceptions\Mo_License_Missing_Or_Invalid_Customer_Key_Exception;
use MoOauthClient\LicenseLibrary\Exceptions\Mo_License_Unknown_Error_Exception;
use MoOauthClient\LicenseLibrary\Classes\Mo_License_Constants;
use MoOauthClient\LicenseLibrary\Mo_License_Config;
use MoOauthClient\LicenseLibrary\Mo_License_Service;
if (defined("\101\102\123\x50\x41\124\x48")) {
    goto v80;
}
exit;
v80:
class Mo_License_Service_Utility
{
    public static function check_customer_login()
    {
        $sX = Mo_License_Dao::mo_get_option(Mo_License_Config::CUSTOMER_EMAIL_OPTION);
        $kW = Mo_License_Dao::mo_get_option(Mo_License_Config::CUSTOMER_KEY_OPTION);
        if (!$sX) {
            goto Jjk;
        }
        if (!$kW || !is_numeric(trim($kW))) {
            goto zuX;
        }
        goto P9A;
        Jjk:
        throw new Mo_License_Missing_Customer_Email_Exception();
        goto P9A;
        zuX:
        throw new Mo_License_Missing_Or_Invalid_Customer_Key_Exception();
        P9A:
    }
    public static function check_customer_login_and_license()
    {
        self::check_customer_login();
        $e5 = Mo_License_Dao::mo_get_option(Mo_License_Config::LICENSE_KEY_OPTION);
        if ($e5) {
            goto pjn;
        }
        throw new Mo_License_Missing_License_Key_Exception();
        pjn:
    }
    public static function is_license_grace_expired()
    {
        $p3 = self::mo_decrypt_data(Mo_License_Dao::mo_get_option(Mo_License_Constants::LICENSE_EXPIRY_DATE_OPTION));
        if ($p3) {
            goto cog;
        }
        throw new Mo_License_Invalid_Expiry_Date_Exception();
        cog:
        try {
            $bx = gmdate("\x59\x2d\x6d\55\144", strtotime($p3));
            $TP = strtotime("\53" . Mo_License_Config::GRACE_PERIOD_DAYS . "\x20\144\x61\171\x73", strtotime($p3));
            $h7 = gmdate("\131\x2d\155\x2d\x64", $TP);
            $T4 = new \DateTime();
            $T4 = $T4->format("\131\x2d\x6d\55\144");
        } catch (\Exception $V0) {
            throw new Mo_License_Unknown_Error_Exception();
        }
        if ($T4 > $h7) {
            goto FBO;
        }
        if ($T4 > $bx) {
            goto LLV;
        }
        goto YjE;
        FBO:
        throw new Mo_License_Grace_Expired_Exception();
        goto YjE;
        LLV:
        return self::return_false_with_code("\x4c\x49\103\x45\116\x53\105\137\x49\x4e\x5f\x47\x52\x41\103\105");
        YjE:
        return self::return_false_with_code("\x4c\111\103\105\116\123\105\x5f\126\x41\114\111\104");
    }
    public static function return_true_with_code($KA)
    {
        return array("\x53\x54\x41\x54\x55\123" => true, "\x43\117\104\x45" => $KA);
    }
    public static function return_false_with_code($KA)
    {
        return array("\123\124\x41\x54\x55\123" => false, "\x43\117\104\x45" => $KA);
    }
    public static function mo_decrypt_data($Hi)
    {
        $hr = Mo_License_Dao::mo_get_option(Mo_License_Config::CUSTOMER_TOKEN_OPTION);
        $E3 = Mo_AESEncryption::decrypt_data($Hi, $hr);
        return $E3;
    }
    public static function mo_encrypt_data($Hi)
    {
        $hr = Mo_License_Dao::mo_get_option(Mo_License_Config::CUSTOMER_TOKEN_OPTION);
        $mf = Mo_AESEncryption::encrypt_data($Hi, $hr);
        return $mf;
    }
}
