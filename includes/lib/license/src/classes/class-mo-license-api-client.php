<?php


namespace MoOauthClient\LicenseLibrary\Classes;

use MoOauthClient\LicenseLibrary\Mo_License_Config;
use MoOauthClient\LicenseLibrary\Utils\Mo_License_API_Utility;
if (defined("\x41\x42\123\120\101\124\110")) {
    goto w5x;
}
exit;
w5x:
class Mo_License_API_Client
{
    public static function fetch_license_info()
    {
        $Ry = Mo_License_Constants::HOSTNAME . "\57\155\157\x61\x73\57\162\x65\x73\164\57\143\x75\163\164\157\x6d\145\x72\x2f\154\151\143\x65\x6e\163\x65";
        $kW = Mo_License_Dao::mo_get_option(Mo_License_Config::CUSTOMER_KEY_OPTION);
        if ($kW) {
            goto lTy;
        }
        return false;
        lTy:
        $cb = Mo_License_API_Utility::get_current_time_in_millis($kW);
        $Ip = array("\x63\165\x73\x74\x6f\155\145\162\111\x64" => $kW, "\x61\160\160\x6c\151\143\x61\164\x69\157\156\116\x61\x6d\145" => Mo_License_Config::APPLICATION);
        $gn = Mo_License_API_Utility::get_api_headers($kW, $cb["\x6d\151\154\x6c\x69\x54\151\x6d\x65"], $cb["\150\x61\x73\150"]);
        $mE = Mo_License_API_Utility::get_api_args($Ip, $gn);
        $dc = Mo_License_API_Utility::mo_wp_remote_call($Ry, $mE);
        return $dc;
    }
}
