<?php


namespace MoOauthClient\LicenseLibrary\Utils;

use MoOauthClient\LicenseLibrary\Classes\Mo_License_Constants;
use MoOauthClient\LicenseLibrary\Classes\Mo_License_Dao;
use MoOauthClient\LicenseLibrary\Mo_License_Config;
use MoOauthClient\LicenseLibrary\Mo_License_Service;
if (defined("\101\x42\123\120\x41\124\x48")) {
    goto UG3;
}
exit;
UG3:
class Mo_License_View_Utility
{
    public static function get_expiry_admin_notice_class($Fd)
    {
        if ($Fd > 10) {
            goto wHX;
        }
        if ($Fd <= 10) {
            goto uD5;
        }
        goto uWg;
        wHX:
        return "\156\x6f\164\151\143\x65\55\x77\141\x72\x6e\x69\156\147";
        goto uWg;
        uD5:
        return "\x6e\x6f\164\x69\143\145\x2d\145\x72\x72\157\162";
        uWg:
        return '';
    }
    public static function get_admin_notice_html($s5, $d1)
    {
        $Lu = Mo_License_Config::$notice_html[$s5];
        $Lu["\x63\x6f\156\x74\145\x6e\x74"] = strtr($Lu["\x63\157\x6e\164\145\156\164"], $d1);
        return $Lu;
    }
    public static function get_notice_day_key($Fd)
    {
        if ($Fd <= 60 && $Fd > 30) {
            goto Yuq;
        }
        if ($Fd <= 30 && $Fd > 10) {
            goto Xet;
        }
        if ($Fd <= 10 && $Fd >= 0) {
            goto pGe;
        }
        if ($Fd < 0 && $Fd >= -Mo_License_Config::GRACE_PERIOD_DAYS) {
            goto SFA;
        }
        if ($Fd < -Mo_License_Config::GRACE_PERIOD_DAYS) {
            goto Cyw;
        }
        goto ezL;
        Yuq:
        return Mo_License_Constants::EXPIRY_IN_30_TO_60_DAYS;
        goto ezL;
        Xet:
        return Mo_License_Constants::EXPIRY_IN_10_TO_30_DAYS;
        goto ezL;
        pGe:
        return Mo_License_Constants::EXPIRY_IN_10_DAYS;
        goto ezL;
        SFA:
        return Mo_License_Constants::GRACE_PERIOD_STARTED;
        goto ezL;
        Cyw:
        return Mo_License_Constants::GRACE_PERIOD_EXPIRED;
        ezL:
        return false;
    }
    public static function get_widget_notice($d1)
    {
        $u6 = '';
        $R8 = Mo_License_Service::is_license_expired();
        if (true === $R8["\x53\x54\101\124\x55\123"]) {
            goto Nfr;
        }
        if (false === $R8["\123\124\101\x54\x55\x53"] && "\114\111\103\105\x4e\x53\105\x5f\111\x4e\x5f\107\x52\x41\x43\x45" === $R8["\x43\x4f\104\105"]) {
            goto e_o;
        }
        if ($d1["\x23\x23\x72\145\x6d\x61\151\156\151\x6e\x67\x5f\x64\x61\x79\x73\x23\43"] < 60) {
            goto Mfr;
        }
        goto V_c;
        Nfr:
        $u6 = "\131\x6f\165\x72\40\x70\154\165\147\x69\x6e\x20\x6c\151\143\x65\x6e\x73\x65\x20\x68\x61\163\x20\145\170\160\151\x72\145\144\x20\141\156\144\40\x74\150\x65\40\x70\154\x75\147\151\156\40\x68\141\163\x20\x73\x74\x6f\160\x70\x65\144\x20\167\x6f\x72\153\151\x6e\x67\x2e\40\x50\x6c\x65\141\x73\145\x20\x3c\141\40\150\x72\x65\x66\75\x22" . Mo_License_Config::RENEWAL_FAQ . "\42\x20\x74\141\162\147\145\x74\75\x22\x5f\x62\x6c\x61\x6e\153\x22\76\x72\x65\x6e\145\167\x20\171\x6f\165\162\40\x6c\x69\x63\145\156\163\145\x3c\x2f\x61\x3e\40\x69\155\x6d\145\x64\151\141\164\145\154\171\x2e";
        goto V_c;
        e_o:
        $u6 = "\x59\x6f\165\40\x61\x72\145\40\x63\165\x72\x72\145\156\x74\x6c\x79\x20\157\x6e\40\x67\162\x61\x63\x65\x20\x70\145\x72\151\157\144\x20\x66\157\162\40\x72\145\x6e\x65\167\x61\154\56\40" . esc_html($d1["\43\43\147\x72\141\143\145\137\x64\141\x79\163\137\154\x65\x66\164\x23\x23"]) . "\x20\x64\141\x79\163\40\154\x65\x66\164\x20\142\145\x66\x6f\x72\x65\40\x53\x53\117\40\x69\163\40\x64\151\x73\x61\x62\154\x65\144\40\157\x6e\40\171\157\x75\x72\40\163\151\x74\145\x2e";
        goto V_c;
        Mfr:
        $u6 = "\x59\157\165\162\x20\160\154\165\x67\x69\x6e\40\154\151\x63\x65\x6e\x73\x65\40\151\163\40\x67\x6f\x69\x6e\x67\x20\x74\x6f\x20\x65\170\x70\x69\x72\145\x20\x69\x6e\x20" . esc_html($d1["\x23\x23\x72\x65\x6d\141\x69\156\x69\x6e\147\x5f\144\x61\x79\x73\x23\x23"]) . "\x20\144\141\171\163";
        V_c:
        return $u6;
    }
    public static function show_expiry_notice($Fd)
    {
        $TY = Mo_License_Dao::mo_get_option(Mo_License_Constants::EXPIRY_NOTICE_CLOSE_OPTION);
        if (!isset($Fd) || $Fd > 60) {
            goto Mfm;
        }
        if ($Fd <= 10) {
            goto bER;
        }
        if (!$TY && $Fd <= 60) {
            goto INe;
        }
        if ($TY && $TY > 30 && $Fd <= 30) {
            goto FB6;
        }
        goto ReI;
        Mfm:
        return false;
        goto ReI;
        bER:
        return true;
        goto ReI;
        INe:
        return true;
        goto ReI;
        FB6:
        return true;
        ReI:
        return false;
    }
}
