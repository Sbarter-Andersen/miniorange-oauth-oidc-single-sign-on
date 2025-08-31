<?php


namespace MoOauthClient\Free;

use MoOauthClient\App;
class AppSettings
{
    private $app_config;
    public function __construct()
    {
        $this->app_config = array("\143\x6c\151\145\x6e\164\137\x69\x64", "\143\154\x69\x65\x6e\x74\137\x73\145\143\x72\x65\x74", "\163\x63\157\160\x65", "\x72\x65\144\x69\x72\145\143\164\x5f\x75\x72\x69", "\x61\x70\x70\x5f\x74\x79\x70\145", "\x61\165\x74\x68\157\x72\151\x7a\145\x75\x72\154", "\x61\x63\143\145\163\x73\x74\157\x6b\x65\x6e\165\x72\x6c", "\162\145\163\157\165\162\143\145\157\167\156\x65\x72\144\145\164\141\151\x6c\163\x75\x72\x6c", "\x67\x72\x6f\165\160\x64\145\164\x61\x69\154\x73\x75\x72\154", "\152\167\153\x73\137\165\x72\151", "\x64\x69\x73\x70\154\141\171\141\x70\160\156\x61\x6d\145", "\141\160\160\x49\x64", "\155\x6f\137\157\x61\x75\x74\150\x5f\x72\145\163\160\x6f\x6e\x73\x65\137\164\171\160\145", "\x6e\145\x6f\156\137\x61\x70\x69\137\x6b\145\x79", "\x6e\x65\157\x6e\137\157\162\147\x5f\151\144");
    }
    public function save_app_settings()
    {
        global $UY;
        $gL = $UY->get_plugin_config()->get_current_config();
        $JF = "\x64\x69\x73\x61\x62\x6c\x65\x64";
        $JF = $UY->mo_oauth_aemoutcrahsaphtn();
        if (!($JF == "\x64\x69\163\x61\x62\x6c\x65\x64")) {
            goto k_r;
        }
        if (!(isset($_POST["\x6d\157\x5f\x6f\141\165\x74\150\137\x61\144\144\x5f\x61\160\x70\137\156\157\156\x63\145"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\x6d\x6f\x5f\157\x61\165\164\150\x5f\141\144\144\x5f\x61\x70\160\x5f\x6e\x6f\x6e\143\145"])), "\x6d\157\x5f\x6f\x61\x75\164\x68\137\141\144\144\x5f\x61\160\160") && isset($_POST[\MoOAuthConstants::OPTION]) && "\155\157\x5f\157\x61\165\x74\x68\x5f\141\144\144\137\x61\160\160" === sanitize_text_field(wp_unslash($_POST[\MoOAuthConstants::OPTION])))) {
            goto Jdw;
        }
        if (!current_user_can("\x61\x64\x6d\x69\x6e\x69\163\x74\x72\x61\164\x6f\162")) {
            goto De2;
        }
        if (!($UY->mo_oauth_check_empty_or_null($_POST["\x6d\x6f\137\x6f\141\x75\164\150\137\x63\154\x69\145\x6e\164\x5f\x69\144"]) || $UY->mo_oauth_check_empty_or_null($_POST["\155\157\x5f\x6f\141\165\x74\x68\137\143\x6c\x69\145\156\164\137\163\145\x63\162\145\164"]))) {
            goto TEp;
        }
        $UY->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\120\154\x65\141\x73\x65\40\145\x6e\164\x65\x72\40\166\141\x6c\x69\x64\40\103\154\151\x65\x6e\164\40\x49\104\x20\141\x6e\144\40\103\x6c\151\145\x6e\x74\x20\123\x65\143\162\x65\164\56");
        $UY->mo_oauth_show_error_message();
        return;
        TEp:
        $aV = isset($_POST["\155\157\137\157\141\165\x74\150\x5f\x63\x75\x73\164\157\x6d\137\x61\x70\x70\x5f\x6e\x61\155\145"]) ? sanitize_text_field(wp_unslash($_POST["\x6d\x6f\137\x6f\141\165\x74\150\x5f\x63\x75\163\164\157\155\x5f\x61\160\160\x5f\156\141\155\x65"])) : false;
        $kF = $UY->get_app_by_name($aV);
        $kF = false !== $kF ? $kF->get_app_config() : [];
        $ii = false !== $kF;
        $mI = $UY->get_app_list();
        if (!(!$ii && is_array($mI) && count($mI) > 0 && !$UY->check_versi(4))) {
            goto SMX;
        }
        $UY->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\131\x6f\165\40\x63\141\x6e\40\x6f\156\154\x79\x20\x61\144\144\40\x31\40\x61\160\x70\154\x69\143\x61\164\x69\x6f\156\40\167\151\164\x68\40\x66\162\145\145\40\x76\145\x72\163\x69\x6f\x6e\x2e\40\125\x70\147\x72\141\x64\x65\x20\x74\x6f\40\145\156\164\x65\x72\x70\x72\151\x73\x65\40\166\145\162\163\151\157\x6e\40\x69\146\40\171\x6f\x75\40\167\x61\156\x74\40\x74\157\x20\141\x64\144\x20\155\x6f\x72\x65\x20\141\x70\x70\x6c\151\x63\x61\x74\151\157\x6e\163\x2e");
        $UY->mo_oauth_show_error_message();
        return;
        SMX:
        $kF = !is_array($kF) || empty($kF) ? array() : $kF;
        $kF = $this->change_app_settings($_POST, $kF);
        $Yp = isset($_POST["\x6d\157\x5f\x6f\141\165\x74\150\137\x64\x69\163\x63\x6f\x76\145\x72\171"]) && isset($kF["\151\x73\137\144\151\163\143\x6f\166\145\162\x79\x5f\166\141\x6c\151\144"]) && $kF["\151\x73\x5f\x64\x69\163\143\x6f\166\x65\x72\171\137\x76\141\x6c\151\144"] == "\x74\x72\x75\x65";
        if (!$Yp) {
            goto d0e;
        }
        $UY->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\131\x6f\165\162\40\x73\x65\x74\x74\x69\156\x67\163\40\x61\162\x65\40\x73\x61\x76\x65\144\x20\163\165\143\x63\145\x73\163\146\165\x6c\x6c\x79\x2e");
        $kF["\155\157\x5f\144\x69\x73\x63\157\166\145\x72\x79\x5f\x76\141\154\x69\144\141\x74\151\157\x6e"] = "\x76\141\154\x69\144";
        $UY->mo_oauth_show_success_message();
        goto eSd;
        d0e:
        $UY->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\74\x73\x74\x72\157\156\147\x3e\105\162\x72\157\x72\72\40\74\x2f\163\x74\162\x6f\x6e\147\76\x20\111\156\143\x6f\x72\x72\145\x63\164\40\104\157\x6d\x61\x69\156\x2f\x54\145\x6e\x61\x6e\x74\x2f\x50\157\x6c\x69\143\x79\57\x52\145\141\x6c\x6d\56\40\120\x6c\145\141\x73\145\40\143\157\x6e\x66\x69\147\x75\162\145\x20\x77\x69\x74\x68\40\x63\x6f\x72\162\x65\x63\164\x20\x76\141\x6c\x75\145\163\40\x61\x6e\x64\x20\164\x72\171\40\x61\x67\141\151\156\56");
        $kF["\155\x6f\137\144\151\163\x63\x6f\x76\x65\x72\171\x5f\x76\141\x6c\151\x64\x61\164\151\157\x6e"] = "\151\156\x76\x61\154\151\x64";
        $UY->mo_oauth_show_error_message();
        eSd:
        $mI[$aV] = new App($kF);
        $mI[$aV]->set_app_name($aV);
        $mI = apply_filters("\x6d\157\x5f\157\141\165\x74\x68\137\x63\x6c\151\145\156\164\137\163\x61\x76\x65\137\x61\144\x64\x69\x74\151\x6f\156\141\x6c\x5f\146\x69\x65\x6c\144\137\163\145\164\x74\x69\156\x67\163\137\x69\156\164\145\162\156\x61\154", $mI);
        $UY->mo_oauth_client_update_option("\x6d\x6f\x5f\x6f\x61\165\164\150\137\141\x70\x70\x73\x5f\x6c\x69\x73\164", $mI);
        wp_redirect("\x61\x64\x6d\151\156\56\x70\x68\160\x3f\x70\141\x67\x65\75\155\x6f\x5f\x6f\141\x75\x74\150\137\x73\145\x74\164\x69\x6e\x67\163\x26\x74\141\142\75\x63\x6f\156\146\x69\147\x26\x61\143\164\151\157\x6e\75\x75\x70\144\x61\164\145\x26\141\x70\x70\75" . urlencode($aV));
        De2:
        Jdw:
        if (!(isset($_POST["\x6d\157\137\x6f\141\165\164\150\x5f\141\x74\164\162\x69\x62\165\x74\145\137\x6d\141\x70\x70\x69\156\x67\x5f\x6e\157\x6e\x63\x65"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\155\x6f\137\x6f\141\x75\164\x68\x5f\x61\164\164\x72\x69\x62\x75\x74\x65\137\x6d\141\x70\160\151\x6e\x67\137\x6e\157\x6e\x63\x65"])), "\x6d\157\137\157\141\165\164\x68\137\141\x74\x74\x72\x69\x62\x75\x74\x65\137\x6d\141\x70\x70\x69\x6e\x67") && isset($_POST[\MoOAuthConstants::OPTION]) && "\x6d\x6f\137\x6f\x61\165\x74\x68\x5f\141\x74\x74\162\x69\142\165\x74\x65\137\x6d\141\160\x70\x69\156\147" === sanitize_text_field(wp_unslash($_POST[\MoOAuthConstants::OPTION])))) {
            goto lxc;
        }
        if (!current_user_can("\x61\144\x6d\151\x6e\151\x73\164\x72\141\164\x6f\162")) {
            goto Jqs;
        }
        $aV = isset($_POST[\MoOAuthConstants::POST_APP_NAME]) ? sanitize_text_field(wp_unslash($_POST[\MoOAuthConstants::POST_APP_NAME])) : '';
        $pJ = $UY->get_app_by_name($aV);
        $k0 = $pJ->get_app_config('', false);
        $post = array_map("\x73\141\x6e\151\164\x69\x7a\145\x5f\x74\145\x78\x74\x5f\x66\x69\x65\154\144", $_POST);
        $k0 = $this->change_attribute_mapping($post, $k0);
        $k0 = apply_filters("\x6d\x6f\137\157\x61\165\x74\x68\137\143\154\151\145\156\x74\x5f\163\x61\x76\x65\x5f\141\144\x64\151\164\x69\157\x6e\141\x6c\x5f\x61\x74\164\162\x5f\x6d\141\160\160\151\x6e\x67\137\163\x65\164\x74\151\x6e\x67\x73\137\151\x6e\x74\145\162\156\141\154", $k0);
        $mj = $UY->set_app_by_name($aV, $k0);
        if (!$mj) {
            goto iMF;
        }
        $UY->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\131\157\x75\162\40\x73\x65\x74\164\151\x6e\x67\x73\40\141\x72\x65\40\x73\141\x76\x65\144\x20\163\x75\143\143\145\163\x73\x66\165\x6c\x6c\171\x2e");
        $UY->mo_oauth_show_success_message();
        goto Egm;
        iMF:
        $UY->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\124\150\145\x72\x65\40\167\141\163\40\141\x6e\x20\x65\162\162\x6f\x72\40\163\141\166\x69\x6e\x67\40\x73\145\164\x74\x69\156\x67\x73\x2e");
        $UY->mo_oauth_show_error_message();
        Egm:
        wp_safe_redirect("\141\x64\155\x69\156\56\x70\x68\x70\77\x70\141\147\x65\x3d\155\157\x5f\x6f\x61\165\164\150\x5f\x73\145\x74\x74\151\156\x67\163\46\x74\x61\142\x3d\143\157\x6e\146\151\147\x26\x61\x63\164\151\x6f\x6e\x3d\x75\160\x64\x61\164\145\46\x61\x70\160\75" . rawurlencode($aV));
        Jqs:
        lxc:
        k_r:
        do_action("\155\x6f\137\157\x61\x75\x74\150\137\x63\154\151\x65\x6e\x74\x5f\163\141\166\x65\x5f\x61\x70\x70\137\163\x65\x74\x74\151\156\147\163\x5f\x69\156\x74\x65\162\x6e\x61\154");
    }
    public function change_app_settings($post, $kF)
    {
        global $UY;
        $iA = '';
        $Sw = '';
        $AG = '';
        $aV = sanitize_text_field(wp_unslash(isset($post[\MoOAuthConstants::POST_APP_NAME]) ? $post[\MoOAuthConstants::POST_APP_NAME] : ''));
        if ("\x65\x76\x65\157\x6e\154\151\x6e\x65" === $aV) {
            goto Kmz;
        }
        $LB = isset($post["\155\x6f\137\157\141\165\164\x68\137\144\x69\163\x63\x6f\166\x65\x72\x79"]) ? $post["\155\157\x5f\x6f\x61\x75\164\150\x5f\x64\151\163\x63\x6f\166\145\162\171"] : null;
        if (!empty($LB)) {
            goto eRo;
        }
        $iA = isset($post["\155\x6f\137\157\x61\x75\164\150\137\x61\165\x74\150\x6f\162\151\172\x65\x75\162\154"]) ? stripslashes($post["\155\x6f\x5f\x6f\141\165\x74\150\137\141\x75\x74\x68\x6f\x72\151\x7a\145\165\x72\x6c"]) : '';
        $Sw = isset($post["\x6d\x6f\x5f\x6f\141\x75\x74\x68\137\141\x63\x63\x65\163\x73\x74\157\x6b\145\x6e\165\162\154"]) ? stripslashes($post["\155\157\x5f\x6f\141\165\x74\150\137\141\x63\x63\145\x73\163\164\157\x6b\145\156\x75\x72\154"]) : '';
        $AG = isset($post["\155\x6f\137\157\141\x75\164\150\137\162\145\x73\157\165\x72\143\145\x6f\167\x6e\x65\162\x64\145\x74\x61\151\154\163\x75\162\154"]) ? stripslashes($post["\155\x6f\137\157\x61\x75\164\x68\137\162\145\163\157\x75\162\x63\145\x6f\167\156\x65\x72\144\145\164\x61\x69\x6c\x73\165\162\x6c"]) : '';
        goto IZP;
        eRo:
        $kF["\145\170\151\x73\164\151\x6e\147\x5f\141\x70\160\137\146\154\x6f\167"] = true;
        if (isset($post["\155\157\x5f\x6f\x61\x75\164\150\x5f\160\x72\157\166\151\x64\x65\162\x5f\144\157\155\x61\x69\156"])) {
            goto jHc;
        }
        if (!isset($post["\155\157\x5f\x6f\141\x75\164\x68\x5f\x70\162\x6f\x76\x69\144\145\162\137\164\x65\x6e\141\x6e\164"])) {
            goto ZlI;
        }
        $C2 = stripslashes(trim($post["\155\157\x5f\x6f\141\165\164\150\137\x70\162\157\166\x69\144\x65\x72\x5f\164\145\x6e\141\x6e\x74"]));
        $LB = str_replace("\x74\145\x6e\141\156\x74", $C2, $LB);
        $kF["\x74\145\156\141\156\164"] = $C2;
        ZlI:
        goto G19;
        jHc:
        $Br = stripslashes(rtrim($post["\x6d\157\x5f\x6f\x61\165\164\x68\137\x70\x72\157\x76\x69\x64\x65\x72\137\x64\x6f\x6d\141\151\x6e"], "\57"));
        $LB = str_replace("\144\157\x6d\141\x69\x6e", $Br, $LB);
        $kF["\x64\157\x6d\141\151\x6e"] = $Br;
        G19:
        if (isset($post["\155\157\137\x6f\141\165\x74\x68\137\160\x72\157\x76\151\x64\145\162\137\x70\x6f\154\151\x63\x79"])) {
            goto EMS;
        }
        if (!isset($post["\155\157\137\157\141\x75\x74\150\137\x70\162\x6f\166\151\144\145\x72\137\162\145\141\154\155"])) {
            goto Rm0;
        }
        $GO = stripslashes(trim($post["\x6d\x6f\x5f\x6f\x61\165\x74\150\x5f\160\x72\x6f\166\151\144\x65\162\137\x72\145\x61\x6c\155"]));
        $LB = str_replace("\162\x65\141\x6c\155\156\x61\x6d\145", $GO, $LB);
        $kF["\x72\145\x61\x6c\155"] = $GO;
        Rm0:
        goto hj_;
        EMS:
        $rt = stripslashes(trim($post["\155\x6f\137\x6f\x61\165\164\150\x5f\x70\162\x6f\166\x69\x64\x65\162\x5f\x70\157\x6c\x69\143\171"]));
        $LB = str_replace("\160\157\x6c\x69\x63\x79", $rt, $LB);
        $kF["\160\x6f\x6c\151\x63\171"] = $rt;
        hj_:
        $SE = null;
        if (filter_var($LB, FILTER_VALIDATE_URL)) {
            goto bR_;
        }
        $kF["\151\x73\137\144\151\x73\143\157\166\x65\162\x79\x5f\x76\x61\x6c\x69\144"] = "\146\141\154\x73\x65";
        goto R5h;
        bR_:
        $UY->mo_oauth_client_update_option("\x6d\157\x5f\x6f\x63\137\166\x61\x6c\x69\x64\137\144\x69\163\x63\157\166\145\x72\x79\137\x65\160", true);
        $TC = array("\x73\x73\x6c" => array("\166\145\162\x69\x66\x79\x5f\160\x65\x65\x72" => false, "\x76\145\162\151\x66\171\x5f\160\x65\x65\x72\137\x6e\141\x6d\x65" => false));
        $Df = @file_get_contents($LB, false, stream_context_create($TC));
        $SE = array();
        if ($Df) {
            goto fO0;
        }
        $kF["\151\x73\x5f\144\x69\163\x63\157\x76\x65\162\x79\137\x76\x61\x6c\151\x64"] = "\x66\x61\x6c\163\145";
        goto fhU;
        fO0:
        $SE = json_decode($Df);
        $kF["\151\x73\x5f\x64\x69\163\x63\x6f\166\145\x72\171\137\166\141\154\x69\144"] = "\164\x72\165\145";
        fhU:
        $qa = isset($SE->scopes_supported[0]) ? $SE->scopes_supported[0] : '';
        $nE = isset($SE->scopes_supported[1]) ? $SE->scopes_supported[1] : '';
        $if = stripslashes($qa) . "\x20" . stripslashes($nE);
        $kF["\144\x69\x73\143\x6f\166\145\x72\x79"] = $LB;
        $kF["\x73\143\x6f\x70\x65"] = isset($ry) && !empty($ry) ? $ry : $if;
        $iA = isset($SE->authorization_endpoint) ? stripslashes($SE->authorization_endpoint) : '';
        $Sw = isset($SE->token_endpoint) ? stripslashes($SE->token_endpoint) : '';
        $AG = isset($SE->userinfo_endpoint) ? stripslashes($SE->userinfo_endpoint) : '';
        R5h:
        IZP:
        goto GwJ;
        Kmz:
        $UY->mo_oauth_client_update_option("\x6d\157\137\x6f\141\165\x74\x68\137\x65\x76\x65\157\156\x6c\151\x6e\145\x5f\145\x6e\141\x62\154\x65", 1);
        $UY->mo_oauth_client_update_option("\155\157\137\x6f\141\x75\x74\x68\x5f\145\x76\145\x6f\x6e\x6c\151\156\x65\137\143\x6c\x69\145\156\164\137\151\x64", $Mu);
        $UY->mo_oauth_client_update_option("\155\x6f\x5f\157\x61\165\164\150\137\145\x76\145\x6f\x6e\x6c\x69\156\x65\137\x63\154\151\145\x6e\164\x5f\x73\145\143\162\x65\164", $VQ);
        if (!($UY->mo_oauth_client_get_option("\155\x6f\x5f\157\141\x75\164\150\x5f\145\x76\145\157\156\x6c\x69\156\x65\x5f\143\x6c\x69\x65\156\x74\137\x69\x64") && $UY->mo_oauth_client_get_option("\x6d\x6f\137\x6f\x61\165\x74\x68\137\145\166\x65\157\x6e\x6c\x69\156\x65\x5f\143\x6c\151\x65\156\164\x5f\163\145\143\162\145\x74"))) {
            goto xeR;
        }
        $vo = new Customer();
        $mp = $vo->add_oauth_application("\x65\166\145\x6f\x6e\154\x69\156\x65", "\x45\126\x45\x20\117\156\x6c\151\156\x65\40\117\x41\x75\x74\150");
        if ("\x41\x70\160\x6c\x69\x63\141\x74\x69\157\x6e\x20\x43\x72\145\x61\164\145\x64" === $mp) {
            goto W_A;
        }
        $UY->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, $mp);
        $this->mo_oauth_show_error_message();
        goto t0p;
        W_A:
        $UY->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\x59\157\x75\x72\x20\163\x65\164\164\x69\x6e\x67\x73\40\167\145\162\145\x20\x73\141\166\145\144\x2e\40\x47\x6f\x20\x74\x6f\40\x41\144\166\141\x6e\143\145\x64\x20\105\x56\x45\x20\117\x6e\x6c\x69\156\145\40\x53\x65\x74\164\151\156\147\163\x20\146\x6f\162\x20\x63\x6f\x6e\x66\151\147\165\x72\x69\x6e\x67\40\x72\x65\163\x74\162\x69\x63\164\x69\x6f\156\163\x20\x6f\x6e\x20\x75\163\x65\x72\40\x73\x69\147\156\x20\151\156\56");
        $this->mo_oauth_show_success_message();
        t0p:
        xeR:
        GwJ:
        isset($post["\155\x6f\x5f\x6f\x61\165\x74\150\137\163\x63\157\x70\145"]) && !empty($post["\155\157\x5f\x6f\141\165\164\150\x5f\163\143\x6f\160\x65"]) ? $kF["\163\x63\x6f\x70\145"] = sanitize_text_field(wp_unslash($post["\155\157\x5f\157\141\165\164\x68\137\163\x63\x6f\x70\x65"])) : '';
        $kF["\x75\x6e\x69\161\x75\145\x5f\x61\160\160\151\x64"] = isset($post["\x6d\x6f\137\157\141\x75\x74\x68\x5f\143\x75\163\164\157\155\137\141\x70\x70\x5f\x6e\x61\x6d\145"]) ? stripslashes($post["\155\157\137\x6f\141\165\164\150\x5f\x63\x75\163\x74\157\155\137\141\160\x70\137\x6e\141\x6d\145"]) : '';
        $kF["\x63\154\151\145\156\164\x5f\x69\144"] = $UY->mooauthencrypt(sanitize_text_field(wp_unslash(isset($post["\x6d\157\x5f\x6f\x61\x75\164\150\x5f\143\x6c\x69\x65\x6e\x74\137\151\x64"]) ? $post["\x6d\x6f\137\x6f\x61\x75\164\150\137\x63\x6c\x69\145\156\164\137\x69\144"] : '')));
        $kF["\143\154\x69\x65\156\x74\x5f\163\x65\x63\162\145\x74"] = $UY->mooauthencrypt(wp_unslash(isset($post["\155\x6f\x5f\157\141\x75\164\150\x5f\x63\154\x69\145\156\164\137\x73\145\x63\162\x65\164"]) ? stripslashes(trim($post["\x6d\157\x5f\x6f\141\165\x74\x68\137\143\154\x69\145\x6e\164\x5f\x73\145\x63\162\145\x74"])) : ''));
        $kF["\143\x6c\151\145\x6e\x74\137\x63\162\145\144\x73\137\145\x6e\x63\x72\x70\x79\164\x65\x64"] = true;
        $kF["\x73\145\156\144\x5f\x68\x65\x61\144\x65\162\x73"] = isset($post["\x6d\157\x5f\157\141\165\164\x68\x5f\141\x75\164\150\x6f\162\x69\x7a\141\164\x69\157\x6e\137\x68\x65\x61\x64\x65\162"]) ? (int) filter_var($post["\155\157\x5f\157\x61\x75\164\150\137\141\x75\x74\x68\x6f\162\151\x7a\141\x74\151\x6f\156\x5f\150\x65\x61\144\x65\x72"], FILTER_SANITIZE_NUMBER_INT) : 0;
        $kF["\x73\x65\x6e\x64\x5f\142\x6f\x64\x79"] = isset($post["\x6d\x6f\x5f\157\141\165\x74\150\x5f\x62\x6f\x64\171"]) ? (int) filter_var($post["\155\x6f\x5f\x6f\x61\x75\x74\150\x5f\x62\x6f\144\x79"], FILTER_SANITIZE_NUMBER_INT) : 0;
        $kF["\163\x65\x6e\144\x5f\x73\164\141\164\145"] = isset($_POST["\155\157\x5f\x6f\141\x75\x74\x68\x5f\163\x74\141\x74\x65"]) ? (int) filter_var($_POST["\x6d\157\x5f\x6f\x61\165\164\x68\137\163\164\x61\164\145"], FILTER_SANITIZE_NUMBER_INT) : 0;
        $kF["\x73\145\156\144\x5f\x6e\x6f\156\x63\x65"] = isset($_POST["\155\157\x5f\x6f\141\x75\164\150\137\156\x6f\x6e\x63\x65"]) ? (int) filter_var($_POST["\x6d\x6f\137\157\x61\x75\x74\x68\x5f\x6e\157\156\143\145"], FILTER_SANITIZE_NUMBER_INT) : 0;
        $kF["\163\x65\x6e\144\137\x73\x63\x6f\x70\145"] = isset($_POST["\155\x6f\x5f\x6f\141\165\164\150\x5f\163\x65\156\144\x5f\163\x63\x6f\x70\x65"]) ? (int) filter_var($_POST["\155\x6f\137\157\141\x75\164\x68\137\163\145\x6e\x64\137\x73\143\x6f\x70\x65"], FILTER_SANITIZE_NUMBER_INT) : 0;
        $kF["\x73\x68\157\x77\x5f\157\x6e\x5f\154\157\x67\x69\x6e\137\x70\141\147\145"] = isset($post["\x6d\157\137\x6f\141\x75\x74\150\137\x73\150\x6f\x77\137\x6f\156\137\154\157\x67\x69\x6e\x5f\160\x61\x67\145"]) ? (int) filter_var($post["\x6d\x6f\137\x6f\141\x75\x74\x68\x5f\x73\150\x6f\167\137\157\156\x5f\154\157\147\151\156\x5f\160\141\147\x65"], FILTER_SANITIZE_NUMBER_INT) : 0;
        $kF["\x6e\145\157\156\x5f\141\x70\x69\x5f\x6b\x65\171"] = isset($post["\155\x6f\137\156\145\x6f\156\137\141\x70\x69\x6b\x65\x79"]) ? stripslashes($post["\155\x6f\x5f\x6e\145\157\156\137\x61\160\x69\153\145\171"]) : '';
        $kF["\x6e\x65\157\x6e\x5f\x6f\162\147\x5f\151\x64"] = isset($post["\x6d\x6f\137\x6e\x65\x6f\156\137\157\162\x67\x69\x64"]) ? stripslashes($post["\x6d\x6f\137\156\145\157\x6e\137\x6f\162\147\x69\144"]) : '';
        if (!(!empty($kF["\141\x70\160\137\164\171\x70\145"]) && $kF["\x61\160\160\x5f\164\x79\160\145"] === "\157\x61\165\x74\x68\x31")) {
            goto jIB;
        }
        $kF["\x72\x65\x71\x75\x65\163\x74\165\x72\x6c"] = isset($post["\155\x6f\137\157\x61\165\164\x68\x5f\162\x65\x71\165\x65\163\x74\165\162\154"]) ? stripslashes($post["\155\157\137\x6f\x61\165\x74\x68\x5f\162\x65\x71\x75\x65\163\x74\165\162\x6c"]) : '';
        jIB:
        if (isset($kF["\x61\x70\x70\111\x64"])) {
            goto EVN;
        }
        $kF["\x61\160\160\111\144"] = $aV;
        EVN:
        $kF["\x72\145\x64\x69\x72\145\x63\164\x5f\165\x72\x69"] = sanitize_text_field(wp_unslash(isset($post["\x6d\157\137\165\160\144\x61\x74\x65\x5f\165\x72\x6c"]) ? $post["\x6d\157\x5f\165\160\144\x61\164\145\x5f\x75\x72\x6c"] : site_url()));
        $kF["\x61\x75\164\x68\x6f\x72\x69\x7a\145\x75\x72\x6c"] = $iA;
        $kF["\x61\143\143\145\x73\x73\x74\x6f\153\145\x6e\x75\162\154"] = $Sw;
        $kF["\x61\160\160\x5f\164\171\x70\145"] = isset($post["\x6d\157\x5f\x6f\141\x75\164\x68\x5f\x61\x70\x70\x5f\x74\171\x70\145"]) ? stripslashes($post["\x6d\157\137\x6f\141\165\x74\x68\x5f\x61\x70\160\x5f\164\171\x70\x65"]) : stripslashes("\x6f\141\x75\x74\150");
        if (!($kF["\x61\160\x70\137\164\171\160\145"] == "\x6f\141\x75\164\150" || $kF["\x61\x70\160\x5f\x74\171\x70\145"] == "\x6f\x61\x75\164\x68\61" || isset($post["\155\x6f\137\157\x61\x75\164\x68\x5f\162\x65\163\x6f\165\162\143\x65\157\167\x6e\145\162\x64\x65\x74\x61\151\x6c\163\165\x72\x6c"]))) {
            goto EfZ;
        }
        $kF["\x72\x65\x73\157\165\162\143\145\x6f\x77\156\145\162\144\x65\164\141\151\154\163\165\162\154"] = $AG;
        EfZ:
        return $kF;
    }
    public function change_attribute_mapping($post, $kF)
    {
        $F9 = sanitize_text_field(wp_unslash($post["\155\157\137\157\141\x75\164\x68\137\165\x73\x65\x72\156\x61\x6d\x65\x5f\141\x74\164\162"]));
        $kF["\165\x73\145\162\x6e\141\x6d\x65\137\141\164\x74\162"] = $F9;
        return $kF;
    }
}
