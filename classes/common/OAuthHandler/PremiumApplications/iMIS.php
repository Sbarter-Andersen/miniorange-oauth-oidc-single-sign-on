<?php


namespace MoOauthClient\OAuthHandler\PremiumApplications;

use MoOauthClient\StorageManager;
class iMIS
{
    public $oauth_handler;
    public $login_handler;
    public function __construct($Zz, $kQ)
    {
        $this->oauth_handler = $Zz;
        $this->login_handler = $kQ;
    }
    public function handle_refresh_token_flow()
    {
        global $UY;
        try {
            if (isset($_COOKIE["\x73\164\x61\x74\145\x5f\x70\141\162\x61\x6d"])) {
                goto D3;
            }
            if (isset($_GET["\163\x74\141\x74\x65"])) {
                goto OX;
            }
            $N6 = new StorageManager();
            if (!is_multisite()) {
                goto KD;
            }
            $N6->add_replace_entry("\x62\154\157\x67\137\151\144", 1);
            KD:
            $yo = $UY->get_app_by_name();
            if (isset($_GET["\141\160\x70\137\156\141\x6d\145"])) {
                goto V4;
            }
            $N6->add_replace_entry("\x61\160\x70\x6e\141\x6d\145", $yo->get_app_name());
            goto AX;
            V4:
            $N6->add_replace_entry("\141\x70\x70\x6e\141\155\x65", sanitize_text_field(wp_unslash($_GET["\x61\x70\x70\x5f\156\x61\x6d\x65"])));
            AX:
            $N6->add_replace_entry("\164\145\x73\x74\x5f\x63\x6f\156\x66\151\147", false);
            $N6->add_replace_entry("\162\145\144\x69\x72\x65\143\164\x5f\165\162\x69", site_url());
            $Va = $N6->get_state();
            goto ez;
            D3:
            $Va = sanitize_text_field(wp_unslash($_COOKIE["\x73\164\141\164\x65\137\160\141\x72\x61\x6d"]));
            goto ez;
            OX:
            $Va = sanitize_text_field(wp_unslash($_GET["\163\164\x61\164\145"]));
            ez:
            $CW = new StorageManager($Va);
            if (!empty($CW->get_value("\x61\x70\x70\x6e\x61\x6d\145"))) {
                goto MA;
            }
            return;
            MA:
            $aV = $CW->get_value("\141\160\160\156\x61\x6d\145");
            $xd = $CW->get_value("\164\145\163\x74\x5f\x63\157\156\x66\x69\147");
            $FX = $aV ? $aV : '';
            $mI = $UY->mo_oauth_client_get_option("\155\157\x5f\157\141\x75\164\x68\x5f\x61\x70\160\163\137\x6c\151\163\x74");
            $Gv = '';
            $kr = '';
            $du = $UY->get_app_by_name($FX);
            if ($du) {
                goto x5;
            }
            $UY->handle_error("\x41\x70\x70\154\x69\x63\x61\164\x69\157\x6e\x20\156\157\164\x20\x63\157\156\x66\x69\147\165\162\x65\144\x2e");
            \MO_Oauth_Debug::mo_oauth_log("\101\x70\160\154\151\x63\141\x74\151\157\x6e\x20\x6e\x6f\164\x20\143\157\156\146\x69\x67\165\162\145\144\x2e");
            exit("\101\160\x70\154\x69\x63\x61\164\151\x6f\156\40\156\157\164\40\143\157\x6e\x66\151\147\x75\162\145\x64\56");
            x5:
            if (empty($du)) {
                goto Rn;
            }
            $UY->mo_oauth_client_update_option("\155\x6f\x5f\x6f\141\x75\164\x68\137\143\165\x72\x72\x65\x6e\x74\137\x61\160\x70\x6c\151\x63\141\164\151\x6f\x6e", $du);
            Rn:
            $k0 = $du->get_app_config();
            if (!(isset($k0["\x73\145\156\144\x5f\156\x6f\x6e\x63\145"]) && $k0["\163\x65\x6e\x64\137\x6e\157\x6e\x63\145"] === 1)) {
                goto tx;
            }
            if (!(isset($_REQUEST["\x6e\x6f\x6e\143\145"]) && !$UY->get_transient("\x6d\157\x5f\x6f\141\x75\x74\x68\x5f\156\x6f\x6e\143\145\x5f" . sanitize_text_field(wp_unslash($_REQUEST["\x6e\x6f\x6e\x63\x65"]))))) {
                goto cN;
            }
            $kC = "\116\157\x6e\143\145\x20\x76\x65\162\x69\146\x69\x63\x61\x74\151\157\156\40\151\x73\x20\x66\x61\151\154\x65\144\56\x20\120\154\x65\141\x73\145\x20\143\x6f\156\x74\x61\143\164\40\164\157\x20\171\x6f\165\162\40\x61\x64\x6d\x69\156\151\x73\x74\x72\x61\x74\157\162\56";
            $UY->handle_error($kC);
            \MO_Oauth_Debug::mo_oauth_log($kC);
            wp_die(esc_html($kC));
            cN:
            tx:
            $mE = array("\x67\x72\x61\156\164\137\x74\x79\160\x65" => "\x72\145\x66\x72\x65\163\x68\x5f\x74\157\x6b\145\156", "\x63\154\151\145\156\164\137\151\144" => $k0["\143\x6c\x69\x65\x6e\x74\137\x69\x64"], "\x72\x65\x64\151\x72\145\143\164\137\165\162\151" => $k0["\x72\145\x64\x69\x72\x65\x63\164\x5f\x75\x72\x69"], "\x72\145\x66\x72\x65\163\150\137\x74\157\x6b\x65\156" => $_POST["\162\145\x66\x72\145\163\x68\x5f\x74\157\153\x65\156"], "\x73\x63\157\x70\145" => $du->get_app_config("\x73\143\157\x70\145"), "\x63\x6c\x69\x65\x6e\x74\x5f\x73\x65\143\x72\145\164" => $k0["\x63\x6c\x69\145\x6e\x74\x5f\x73\145\x63\162\x65\164"]);
            $DL = isset($k0["\x73\145\156\x64\x5f\x68\145\141\144\145\x72\x73"]) ? $k0["\163\145\156\x64\x5f\150\145\x61\x64\145\162\163"] : 0;
            $Kh = isset($k0["\x73\145\156\x64\x5f\x62\157\x64\171"]) ? $k0["\x73\x65\156\x64\x5f\x62\157\144\x79"] : 0;
            $Sw = $k0["\141\x63\143\x65\x73\x73\164\x6f\x6b\145\156\165\162\x6c"];
            \MO_Oauth_Debug::mo_oauth_log("\x4f\x41\165\164\x68\40\146\x6c\x6f\167");
            $Jq = json_decode($this->oauth_handler->get_token($Sw, $mE, $DL, $Kh), true);
            $Cd = isset($Jq["\x61\x63\x63\145\x73\x73\x5f\164\x6f\153\x65\x6e"]) ? $Jq["\141\x63\143\x65\x73\x73\x5f\x74\x6f\x6b\x65\x6e"] : false;
            if (isset($Cd)) {
                goto Q3;
            }
            do_action("\x6d\157\137\x72\x65\144\x69\162\x65\143\164\137\164\157\137\143\x75\163\164\157\x6d\137\145\162\x72\x6f\162\137\x70\141\x67\x65");
            $UY->handle_error("\x49\156\166\x61\154\x69\144\40\164\x6f\153\145\156\40\x72\145\143\x65\x69\166\145\x64\x2e");
            \MO_Oauth_Debug::mo_oauth_log("\111\x6e\x76\141\x6c\x69\144\40\164\157\153\145\x6e\x20\x72\145\x63\145\151\166\x65\144\x2e");
            exit("\111\x6e\166\x61\x6c\151\x64\x20\164\x6f\x6b\x65\x6e\x20\162\145\143\145\151\x76\x65\x64\56");
            Q3:
            \MO_Oauth_Debug::mo_oauth_log("\124\x6f\x6b\x65\156\x20\122\145\x73\160\x6f\156\x73\x65\40\75\x3e\40");
            \MO_Oauth_Debug::mo_oauth_log($Jq);
            $AG = $k0["\162\145\163\157\165\x72\x63\x65\157\x77\156\145\x72\144\145\164\141\151\154\163\x75\x72\154"];
            if (!(substr($AG, -1) === "\x3d" && !empty($Jq["\165\163\x65\x72\x4e\141\x6d\145"]))) {
                goto u7;
            }
            $AG .= strtolower($Jq["\165\x73\145\x72\x4e\141\x6d\145"]);
            u7:
            \MO_Oauth_Debug::mo_oauth_log("\101\x63\x63\145\163\x73\x20\164\157\x6b\145\156\40\x72\x65\x63\145\151\x76\145\144\56");
            \MO_Oauth_Debug::mo_oauth_log("\x41\x63\143\x65\x73\x73\x20\124\157\x6b\x65\x6e\40\75\76\x20");
            \MO_Oauth_Debug::mo_oauth_log($Cd);
            $vw = false;
            if (!($vw === false)) {
                goto Ki;
            }
            $vw = $this->oauth_handler->get_resource_owner($AG, $Cd);
            Ki:
            \MO_Oauth_Debug::mo_oauth_log($vw);
            $uQ = array();
            $vw = apply_filters("\155\157\137\x6f\x61\x75\164\150\x5f\x66\x69\154\164\x65\162\x5f\x72\x65\163\157\x75\x72\x63\x65\x5f\157\167\156\x65\162", $vw);
            $lU = $this->login_handler->dropdownattrmapping('', $vw, $uQ);
            $UY->mo_oauth_client_update_option("\x6d\x6f\137\157\x61\165\164\x68\137\x61\164\x74\162\x5f\156\x61\155\145\137\154\x69\163\x74" . $FX, $lU);
            if (!($xd && '' !== $xd)) {
                goto bi;
            }
            $this->login_handler->handle_group_test_conf($vw, $k0, $Cd, false, $xd);
            exit;
            bi:
            if (!(isset($k0["\x67\162\x6f\165\160\144\x65\164\141\x69\x6c\x73\x75\x72\154"]) && !empty($k0["\147\x72\x6f\x75\x70\144\x65\164\141\x69\x6c\x73\165\x72\x6c"]))) {
                goto i2;
            }
            $vw = $this->login_handler->handle_group_user_info($vw, $k0, $Cd);
            $lU = $this->login_handler->dropdownattrmapping('', $vw, $uQ);
            $UY->mo_oauth_client_update_option("\x6d\x6f\137\157\x61\165\164\150\137\x61\x74\x74\x72\137\x6e\141\155\145\137\x6c\151\x73\x74" . $FX, $lU);
            \MO_Oauth_Debug::mo_oauth_log("\107\162\x6f\x75\160\x20\x44\x65\x74\x61\151\154\163\40\x4f\142\x74\x61\x69\156\145\x64\40\75\x3e\40");
            \MO_Oauth_Debug::mo_oauth_log($vw);
            i2:
            \MO_Oauth_Debug::mo_oauth_log("\x46\145\164\x63\150\145\x64\40\x72\145\x73\x6f\x75\162\x63\x65\x20\157\167\156\x65\162\40\x3a\40" . json_encode($vw));
            if (!has_filter("\167\157\x6f\143\x6f\155\x6d\145\x72\x63\145\137\143\x68\145\143\x6b\x6f\x75\164\x5f\147\145\x74\137\166\141\x6c\165\x65")) {
                goto tU;
            }
            $vw["\x61\160\x70\156\x61\155\x65"] = $FX;
            tU:
            do_action("\155\157\137\141\x62\162\x5f\146\x69\x6c\x74\x65\x72\x5f\x6c\157\x67\151\x6e", $vw);
            $this->login_handler->handle_sso($FX, $k0, $vw, $Va, $Jq);
        } catch (Exception $V0) {
            $UY->handle_error($V0->getMessage());
            \MO_Oauth_Debug::mo_oauth_log($V0->getMessage());
            do_action("\155\x6f\137\162\145\144\x69\162\145\143\x74\137\164\157\x5f\143\x75\163\x74\x6f\x6d\x5f\x65\162\162\157\x72\137\x70\x61\147\x65");
            exit(esc_html($V0->getMessage()));
        }
    }
}
