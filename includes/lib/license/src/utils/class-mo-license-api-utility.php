<?php


namespace MoOauthClient\LicenseLibrary\Utils;

use MoOauthClient\LicenseLibrary\Classes\Mo_License_Dao;
use MoOauthClient\LicenseLibrary\Mo_License_Config;
if (defined("\101\102\x53\120\x41\124\110")) {
    goto MEM;
}
exit;
MEM:
class Mo_License_API_Utility
{
    public static function get_current_time_in_millis($kW)
    {
        $XG = Mo_License_Dao::mo_get_option(Mo_License_Config::API_KEY_OPTION);
        $nO = round(microtime(true) * 1000);
        $m6 = $kW . number_format($nO, 0, '', '') . $XG;
        $TS = hash("\x73\150\141\x35\x31\62", $m6);
        $nO = number_format($nO, 0, '', '');
        return array("\x6d\151\154\x6c\151\124\151\x6d\145" => $nO, "\150\141\163\150" => $TS);
    }
    public static function get_api_headers($kW, $jk, $TS)
    {
        return array("\103\157\156\x74\145\x6e\x74\x2d\124\171\x70\x65" => "\x61\x70\160\154\151\143\x61\x74\x69\x6f\x6e\57\x6a\x73\157\156", "\x43\x75\163\164\157\155\x65\162\x2d\113\x65\x79" => $kW, "\x54\151\x6d\x65\x73\x74\141\x6d\160" => $jk, "\101\165\x74\x68\x6f\162\x69\172\x61\x74\x69\x6f\x6e" => $TS);
    }
    public static function get_api_args($Ip, $gn)
    {
        $WD = wp_json_encode($Ip);
        return array("\155\x65\x74\x68\x6f\144" => "\120\x4f\x53\x54", "\142\157\144\171" => $WD, "\x74\x69\x6d\x65\157\165\164" => "\x31\60", "\x72\145\144\x69\x72\x65\x63\164\151\157\x6e" => "\65", "\150\x74\x74\160\x76\145\x72\x73\151\x6f\x6e" => "\61\56\x30", "\142\x6c\157\143\153\151\x6e\x67" => true, "\150\x65\141\x64\145\x72\x73" => $gn);
    }
    public static function mo_wp_remote_call($Ry, $mE = array(), $Ll = false)
    {
        if (!$Ll) {
            goto yoS;
        }
        $dc = wp_remote_get($Ry, $mE);
        goto MIs;
        yoS:
        $dc = wp_remote_post($Ry, $mE);
        MIs:
        if (!is_wp_error($dc)) {
            goto FWZ;
        }
        return false;
        goto pnv;
        FWZ:
        return $dc["\142\157\144\171"];
        pnv:
    }
}
