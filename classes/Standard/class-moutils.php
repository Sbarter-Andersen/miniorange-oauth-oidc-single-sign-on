<?php


namespace MoOauthClient\Standard;

use MoOauthClient\MOUtils as CommonUtils;
use MoOauthClient\LicenseLibrary\Mo_License_Service;
class MOUtils extends CommonUtils
{
    private function manage_deactivate_cache()
    {
        global $UY;
        $Qj = $UY->mo_oauth_client_get_option("\x6d\157\137\x6f\x61\x75\164\150\x5f\x6c\x6b");
        if (!(!$UY->mo_oauth_is_customer_registered() || false === $Qj || empty($Qj))) {
            goto hgQ;
        }
        return;
        hgQ:
        $M2 = $UY->mo_oauth_client_get_option("\x68\157\x73\x74\137\156\141\155\x65");
        $Ry = $M2 . "\57\155\x6f\x61\x73\x2f\141\160\151\57\x62\x61\x63\153\165\x70\143\x6f\144\145\x2f\x75\x70\x64\x61\x74\x65\x73\x74\x61\164\x75\x73";
        $kW = $UY->mo_oauth_client_get_option("\155\x6f\137\x6f\x61\x75\164\150\137\x61\144\155\x69\x6e\137\x63\x75\163\164\157\155\x65\x72\x5f\153\x65\171");
        $XG = $UY->mo_oauth_client_get_option("\155\157\137\x6f\x61\x75\164\150\x5f\x61\x64\x6d\151\156\137\x61\x70\151\137\153\x65\x79");
        $KA = $UY->mooauthdecrypt($Qj);
        $nO = round(microtime(true) * 1000);
        $nO = number_format($nO, 0, '', '');
        $m6 = $kW . $nO . $XG;
        $TS = hash("\163\150\141\65\x31\x32", $m6);
        $VC = "\x43\x75\163\164\157\155\145\x72\55\113\145\x79\x3a\40" . $kW;
        $qS = "\124\151\155\145\x73\164\141\x6d\160\x3a\40" . $nO;
        $k8 = "\101\x75\x74\x68\x6f\162\151\x7a\141\x74\x69\157\156\x3a\40" . $TS;
        $Ip = '';
        $Ip = array("\143\x6f\144\x65" => $KA, "\143\165\x73\x74\157\x6d\145\x72\x4b\x65\171" => $kW, "\141\144\x64\151\x74\x69\x6f\156\141\x6c\x46\x69\x65\154\144\163" => array("\146\151\145\154\x64\x31" => site_url()));
        $WD = wp_json_encode($Ip);
        $gn = array("\103\x6f\156\164\145\156\x74\55\x54\171\x70\x65" => "\x61\x70\160\x6c\x69\x63\141\x74\x69\157\156\x2f\x6a\163\157\156");
        $gn["\103\x75\163\164\157\155\145\162\x2d\113\x65\x79"] = $kW;
        $gn["\x54\151\x6d\x65\x73\164\141\155\x70"] = $nO;
        $gn["\101\x75\164\150\157\162\151\172\141\164\x69\x6f\156"] = $TS;
        $mE = array("\155\145\x74\x68\x6f\144" => "\120\117\x53\x54", "\142\x6f\144\x79" => $WD, "\x74\151\155\x65\x6f\165\x74" => "\x31\x35", "\162\145\x64\151\x72\145\x63\164\151\157\x6e" => "\x35", "\x68\164\x74\x70\166\145\x72\163\151\x6f\x6e" => "\61\56\60", "\x62\x6c\x6f\x63\153\151\156\147" => true, "\150\x65\141\x64\x65\x72\163" => $gn);
        $dc = wp_remote_post($Ry, $mE);
        if (!is_wp_error($dc)) {
            goto n8B;
        }
        $ng = $dc->get_error_message();
        echo "\123\x6f\155\x65\x74\150\151\156\x67\x20\167\145\156\164\40\x77\x72\x6f\x6e\x67\72\40" . esc_attr($ng);
        exit;
        n8B:
        return wp_remote_retrieve_body($dc);
    }
    public function deactivate_plugin()
    {
        $this->manage_deactivate_cache();
        parent::deactivate_plugin();
        $this->mo_oauth_client_delete_option("\155\x6f\137\157\x61\165\164\150\137\154\x6b");
        $this->mo_oauth_client_delete_option("\x6d\157\137\157\141\x75\x74\x68\137\154\166");
        $this->mo_oauth_client_delete_option("\x6d\x6f\x5f\157\141\x75\164\150\137\154\144");
    }
    public function is_url($Ry)
    {
        $dc = [];
        if (empty($Ry)) {
            goto zRd;
        }
        $dc = @get_headers($Ry) ? @get_headers($Ry) : [];
        zRd:
        $Sp = preg_grep("\x2f\50\56\x2a\51\62\x30\x30\x20\x4f\113\57", $dc);
        return (bool) (sizeof($Sp) > 0);
    }
    public function mo_oauth_aemoutcrahsaphtn()
    {
        if (!class_exists("\x4d\157\x4f\x61\x75\x74\150\103\154\151\145\156\164\x5c\x4c\x69\x63\x65\156\x73\x65\114\x69\142\162\x61\x72\x79\x5c\115\157\137\114\x69\143\x65\x6e\163\145\137\123\145\162\x76\x69\143\145")) {
            goto S2f;
        }
        $rm = Mo_License_Service::is_license_expired();
        return !$rm["\123\x54\101\124\x55\123"] ? "\x64\x69\163\x61\142\x6c\x65\144" : "\145\156\141\x62\154\x65\x64";
        S2f:
        return "\x64\151\x73\141\142\154\145\144";
    }
}
