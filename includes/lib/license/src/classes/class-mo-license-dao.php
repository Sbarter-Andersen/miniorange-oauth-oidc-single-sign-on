<?php


namespace MoOauthClient\LicenseLibrary\Classes;

use MoOauthClient\LicenseLibrary\Mo_License_Config;
if (defined("\x41\102\x53\x50\101\x54\110")) {
    goto Bbj;
}
exit;
Bbj:
class Mo_License_Dao
{
    public static function mo_get_option($c5, $AY = false, $EI = true)
    {
        switch (Mo_License_Config::PLUGIN_TYPE) {
            case "\127\120\137\123\x53":
                return get_option($c5, $AY);
            case "\127\120\x5f\x4d\x53":
                return get_site_option($c5, $AY, $EI);
        }
        M3U:
        Qnb:
    }
    public static function mo_update_option($c5, $rj)
    {
        switch (Mo_License_Config::PLUGIN_TYPE) {
            case "\127\x50\x5f\x53\123":
                return update_option($c5, $rj);
            case "\127\120\137\x4d\123":
                return update_site_option($c5, $rj);
        }
        dHG:
        Obe:
    }
    public static function mo_delete_option($c5)
    {
        switch (Mo_License_Config::PLUGIN_TYPE) {
            case "\127\120\137\x53\123":
                return delete_option($c5);
            case "\127\x50\x5f\x4d\x53":
                return delete_site_option($c5);
        }
        APk:
        wXp:
    }
}
