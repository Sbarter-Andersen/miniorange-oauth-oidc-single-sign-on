<?php


namespace MoOauthClient\LicenseLibrary\Utils;

use MoOauthClient\LicenseLibrary\Classes\Mo_License_API_Client;
use MoOauthClient\LicenseLibrary\Classes\Mo_License_Constants;
use MoOauthClient\LicenseLibrary\Classes\Mo_License_Library;
use MoOauthClient\LicenseLibrary\Mo_License_Config;
use MoOauthClient\LicenseLibrary\Classes\Mo_License_Dao;
if (defined("\x41\x42\123\x50\101\124\110")) {
    goto D2x;
}
exit;
D2x:
class Mo_License_Actions_Utility
{
    public static function fetch_license_expiry_date()
    {
        try {
            $PT = Mo_License_API_Client::fetch_license_info();
            if (!empty($PT)) {
                goto gXs;
            }
            return false;
            gXs:
            $PT = json_decode($PT, true);
            if (!(!empty($PT["\163\164\x61\x74\165\163"]) && strcasecmp($PT["\x73\164\x61\x74\x75\x73"], "\123\x55\x43\103\x45\123\123") === 0)) {
                goto OKc;
            }
            if (empty($PT["\x6c\151\143\145\156\x73\145\x45\170\x70\151\162\171"])) {
                goto CJI;
            }
            return $PT["\x6c\151\x63\145\x6e\x73\x65\105\170\160\151\x72\x79"];
            CJI:
            return false;
            OKc:
            return false;
        } catch (\Exception $V0) {
            return false;
        }
    }
    public static function get_current_environment_hook_name($Ga)
    {
        return Mo_License_Constants::ENVIRONMENT_SPECIFIC_HOOKS[$Ga][Mo_License_Library::$environment_type];
    }
    public static function get_environment_type()
    {
        if (!function_exists("\x69\x73\x5f\160\x6c\x75\147\151\x6e\x5f\x61\143\164\x69\x76\145\137\x66\157\162\137\156\x65\164\x77\x6f\x72\153")) {
            require_once ABSPATH . "\x2f\167\160\55\141\144\155\151\x6e\57\x69\x6e\x63\x6c\x75\x64\x65\x73\57\160\154\165\147\151\156\56\160\x68\x70";
        }
        $MI = explode("\57", Mo_License_Config::PLUGIN_FILE);
        $Eb = (array) Mo_License_Dao::mo_get_option("\141\x63\x74\x69\x76\145\137\x73\151\164\145\x77\151\144\x65\x5f\x70\154\165\147\151\156\x73", array());
        if (is_plugin_active_for_network(Mo_License_Config::PLUGIN_FILE)) {
            goto AEw;
        }
        if (!empty($Eb)) {
            goto usY;
        }
        goto L5q;
        AEw:
        return "\x6e\x65\164\x77\157\162\x6b";
        goto L5q;
        usY:
        foreach ($Eb as $HG => $rj) {
            if (!(strpos($HG, $MI[0]) !== false)) {
                goto I3F;
            }
            return "\x6e\x65\164\x77\x6f\162\153";
            I3F:
            fem:
        }
        HN6:
        L5q:
        return "\163\164\141\x6e\x64\x61\x6c\157\x6e\145";
    }
}
