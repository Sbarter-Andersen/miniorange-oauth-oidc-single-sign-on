<?php


namespace MoOauthClient\Backup;

use MoOauthClient\App;
use MoOauthClient\Config;
class BackupHandler
{
    private $plugin_config;
    private $apps_list;
    public static function restore_settings($o8 = '')
    {
        if (!(!is_array($o8) || empty($o8))) {
            goto n7;
        }
        return false;
        n7:
        $mj = false;
        $zI = isset($o8["\x70\154\165\x67\151\156\x5f\x63\157\x6e\146\151\x67"]) ? $o8["\x70\154\165\147\x69\156\137\x63\157\156\146\x69\x67"] : false;
        $yN = isset($o8["\x61\160\160\137\143\x6f\x6e\x66\151\x67\x73"]) ? $o8["\141\160\160\137\x63\157\x6e\146\151\147\163"] : false;
        if (!$zI) {
            goto rX;
        }
        $mj = self::restore_plugin_config($zI);
        rX:
        if (!$yN) {
            goto Xu;
        }
        return $mj && self::restore_apps_config($yN);
        Xu:
        return false;
    }
    private static function restore_plugin_config($zI)
    {
        global $UY;
        if (!empty($zI)) {
            goto ka;
        }
        return false;
        ka:
        $gL = new Config($zI);
        if (empty($gL)) {
            goto Wy;
        }
        $UY->mo_oauth_client_update_option("\x6d\x6f\x5f\x6f\141\x75\x74\150\x5f\143\x6c\x69\145\156\x74\x5f\143\157\156\x66\151\x67", $gL);
        return true;
        Wy:
        return false;
    }
    private static function restore_apps_config($yN)
    {
        global $UY;
        if (!(!is_array($yN) && empty($yN))) {
            goto WA;
        }
        return false;
        WA:
        $XF = [];
        foreach ($yN as $zy => $k0) {
            $pJ = new App($k0);
            $pJ->set_app_name($zy);
            $XF[$zy] = $pJ;
            FU:
        }
        iX:
        $UY->mo_oauth_client_update_option("\155\157\137\x6f\141\x75\x74\150\137\141\160\x70\163\x5f\154\151\163\164", $XF);
        return true;
    }
    public static function get_backup_json()
    {
        global $UY;
        $XR = $UY->export_plugin_config();
        return json_encode($XR, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }
}
