<?php


namespace MoOauthClient;

use MoOauthClient\Backup\BackupHandler;
use MoOauthClient\mc_utils;
use MoOauthClient\Customer;
use MoOauthClient\Config;
class Settings
{
    public $config;
    public $util;
    public function __construct()
    {
        global $UY;
        $this->util = $UY;
        add_action("\x61\144\155\x69\x6e\137\x69\156\x69\164", array($this, "\155\151\x6e\x69\x6f\x72\x61\x6e\x67\x65\137\x6f\141\x75\x74\x68\x5f\x73\141\166\x65\x5f\x73\145\164\164\x69\156\x67\163"));
        add_action("\x61\x64\155\x69\156\x5f\x69\x6e\151\x74", array($this, "\155\157\137\157\x61\x75\x74\150\x5f\x64\145\142\165\147\x5f\154\157\147\137\x61\x6a\141\x78\x5f\150\157\157\153"));
        $this->config = $this->util->get_plugin_config();
    }
    function mo_oauth_debug_log_ajax_hook()
    {
        add_action("\x77\160\x5f\141\152\141\x78\x5f\155\x6f\x5f\x6f\x61\165\164\x68\x5f\x64\145\142\165\x67\137\x61\x6a\141\x78", array($this, "\x6d\157\x5f\x6f\x61\165\x74\150\137\x64\145\x62\165\147\x5f\x6c\x6f\x67\x5f\x61\x6a\141\x78"));
    }
    function mo_oauth_debug_log_ajax()
    {
        if (!isset($_POST["\x6d\157\x5f\157\x61\165\164\x68\137\x6e\x6f\156\143\x65"]) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\155\157\x5f\x6f\x61\x75\x74\x68\x5f\156\157\156\x63\x65"])), "\155\x6f\x2d\157\141\x75\164\150\55\x44\x65\142\x75\147\x2d\154\157\x67\163\x2d\x75\156\151\161\165\145\x2d\163\x74\162\151\156\x67\x2d\156\x6f\x6e\x63\145")) {
            goto yE;
        }
        switch (sanitize_text_field(wp_unslash($_POST["\x6d\x6f\137\x6f\x61\165\164\150\137\157\160\164\x69\x6f\156"]))) {
            case "\x6d\157\137\x6f\x61\x75\164\150\x5f\x72\145\x73\145\164\x5f\x64\x65\x62\165\147":
                $this->mo_oauth_reset_debug();
                goto Bh;
        }
        uA:
        Bh:
        goto fr;
        yE:
        wp_send_json("\x65\x72\x72\157\162");
        fr:
    }
    public function mo_oauth_reset_debug()
    {
        global $UY;
        if (!current_user_can("\x61\144\x6d\151\156\151\x73\164\162\141\x74\x6f\162")) {
            goto zY;
        }
        if (isset($_POST["\x6d\157\x5f\157\141\x75\x74\x68\137\157\160\164\151\x6f\156"]) and sanitize_text_field(wp_unslash($_POST["\155\157\x5f\157\x61\x75\x74\150\x5f\x6f\160\164\151\157\x6e"])) == "\x6d\157\x5f\157\141\165\164\x68\137\x72\x65\x73\x65\x74\x5f\144\145\142\165\147" && isset($_REQUEST["\x6d\x6f\137\x6f\x61\165\164\150\x5f\x6e\157\x6e\x63\x65"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_REQUEST["\x6d\157\137\157\141\x75\164\150\x5f\156\x6f\x6e\143\145"])), "\x6d\x6f\55\x6f\141\165\164\x68\55\104\145\x62\165\x67\55\154\x6f\x67\163\55\165\x6e\151\x71\x75\145\x2d\x73\x74\x72\x69\x6e\x67\x2d\x6e\x6f\x6e\143\145")) {
            goto RI;
        }
        echo "\145\162\x72\157\162";
        goto I3;
        RI:
        $tO = false;
        if (!isset($_POST["\x6d\157\137\157\x61\165\164\150\x5f\x6d\157\x5f\157\141\165\164\150\x5f\x64\145\x62\165\x67\137\x63\150\145\143\153"])) {
            goto FT;
        }
        $tO = sanitize_text_field(wp_unslash($_POST["\155\157\137\x6f\141\165\x74\150\x5f\155\x6f\x5f\157\141\x75\164\x68\137\144\x65\142\165\x67\137\x63\x68\145\143\153"]));
        FT:
        $y6 = current_time("\x74\x69\155\x65\x73\x74\x61\155\x70");
        $UY->mo_oauth_client_update_option("\x6d\x6f\137\144\145\x62\x75\x67\137\145\x6e\141\142\x6c\145", $tO);
        if (!$UY->mo_oauth_client_get_option("\x6d\x6f\x5f\144\x65\142\165\x67\x5f\x65\x6e\141\142\x6c\x65")) {
            goto uW;
        }
        $UY->mo_oauth_client_update_option("\155\x6f\137\x64\145\142\x75\147\x5f\x63\150\x65\143\x6b", 1);
        $UY->mo_oauth_client_update_option("\x6d\157\x5f\x64\145\x62\165\147\137\x74\x69\x6d\145", $y6);
        uW:
        if (!$UY->mo_oauth_client_get_option("\x6d\157\137\x64\145\x62\165\147\137\145\x6e\x61\x62\x6c\145")) {
            goto EQ;
        }
        $UY->mo_oauth_client_update_option("\155\157\x5f\157\x61\165\164\150\137\x64\x65\x62\165\147", "\x6d\x6f\137\157\141\x75\164\x68\x5f\x64\145\x62\165\x67" . uniqid());
        $Wq = $UY->mo_oauth_client_get_option("\155\157\137\x6f\141\165\164\x68\137\x64\145\142\165\x67");
        $Z6 = dirname(__DIR__) . DIRECTORY_SEPARATOR . "\x4f\x41\165\164\x68\110\141\156\x64\154\145\162" . DIRECTORY_SEPARATOR . $Wq . "\56\154\157\x67";
        $ni = fopen($Z6, "\167");
        chmod($Z6, 0644);
        $UY->mo_oauth_client_update_option("\x6d\x6f\137\144\145\x62\165\147\x5f\143\150\x65\143\153", 1);
        MO_Oauth_Debug::mo_oauth_log('');
        $UY->mo_oauth_client_update_option("\x6d\157\137\x64\x65\142\x75\147\137\143\x68\145\x63\x6b", 0);
        EQ:
        $Iw = $UY->mo_oauth_client_get_option("\x6d\157\x5f\144\x65\x62\x75\147\137\x65\156\x61\x62\154\x65");
        $dc["\x73\x77\x69\x74\x63\x68\x5f\x73\164\141\164\165\x73"] = $Iw;
        wp_send_json($dc);
        I3:
        zY:
    }
    public function miniorange_oauth_save_settings()
    {
        global $UY;
        $gL = $UY->get_plugin_config()->get_current_config();
        $JF = "\144\151\x73\x61\x62\x6c\145\144";
        $JF = $UY->mo_oauth_aemoutcrahsaphtn();
        if (!(isset($_POST["\x63\150\141\x6e\147\145\137\x6d\x69\156\151\x6f\x72\x61\x6e\147\x65\137\156\x6f\156\x63\x65"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\143\x68\x61\156\x67\x65\x5f\x6d\151\x6e\151\157\x72\141\x6e\x67\145\137\x6e\x6f\x6e\x63\145"])), "\143\x68\x61\156\147\145\137\155\x69\156\x69\157\162\x61\156\x67\145") && isset($_POST[\MoOAuthConstants::OPTION]) && "\143\x68\141\156\147\x65\x5f\155\151\156\x69\x6f\x72\141\x6e\x67\x65" === sanitize_text_field(wp_unslash($_POST[\MoOAuthConstants::OPTION])))) {
            goto im;
        }
        if (!current_user_can("\141\x64\x6d\151\156\x69\163\164\162\x61\x74\157\162")) {
            goto l5;
        }
        mo_oauth_deactivate();
        return;
        l5:
        im:
        if (!(isset($_POST["\155\x6f\x5f\157\141\165\x74\150\137\x65\x6e\141\x62\x6c\145\x5f\x64\x65\142\x75\147\137\x64\157\167\156\x6c\157\141\144\x5f\x6e\x6f\156\x63\x65"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\x6d\157\x5f\x6f\x61\165\164\x68\137\145\156\x61\142\154\145\x5f\144\x65\x62\165\147\x5f\x64\157\x77\156\x6c\157\x61\144\x5f\156\157\x6e\x63\x65"])), "\x6d\157\137\x6f\x61\165\164\x68\x5f\x65\156\141\x62\x6c\145\137\x64\145\142\165\147\x5f\144\157\167\156\154\x6f\x61\144") && isset($_POST[\MoOAuthConstants::OPTION]) && "\x6d\x6f\137\157\x61\x75\164\150\137\x65\x6e\x61\x62\154\x65\x5f\x64\145\x62\165\x67\137\144\x6f\167\x6e\x6c\x6f\x61\144" === sanitize_text_field(wp_unslash($_POST[\MoOAuthConstants::OPTION])))) {
            goto uE;
        }
        if (!current_user_can("\141\x64\155\151\x6e\x69\x73\x74\162\141\x74\157\x72")) {
            goto Gn;
        }
        $HV = plugin_dir_path(__FILE__) . "\57\x2e\56\57\117\101\x75\x74\150\110\141\x6e\144\x6c\145\162\x2f" . $UY->mo_oauth_client_get_option("\x6d\x6f\137\157\141\x75\x74\x68\x5f\x64\145\x62\165\147") . "\x2e\154\x6f\147";
        if (is_file($HV)) {
            goto XO;
        }
        echo "\64\x30\x34\40\106\x69\154\145\x20\156\x6f\164\40\146\157\x75\156\144\41";
        exit;
        XO:
        $xR = filesize($HV);
        $Xd = basename($HV);
        $VD = strtolower(pathinfo($Xd, PATHINFO_EXTENSION));
        $no = "\141\160\160\154\x69\x63\141\164\x69\157\x6e\57\146\x6f\x72\x63\x65\55\x64\157\167\x6e\x6c\157\x61\x64";
        if (!ob_get_contents()) {
            goto zl;
        }
        ob_clean();
        zl:
        header("\x50\162\x61\x67\x6d\x61\72\40\x70\165\x62\154\x69\x63");
        header("\x45\170\160\151\x72\x65\x73\x3a\x20\x30");
        header("\103\141\x63\150\x65\55\103\x6f\x6e\164\162\157\x6c\x3a\x20\x6d\165\x73\x74\55\162\x65\166\x61\154\151\x64\x61\164\145\54\40\x70\157\x73\x74\55\x63\x68\145\x63\x6b\75\60\54\x20\x70\162\145\x2d\143\x68\x65\143\x6b\x3d\x30");
        header("\103\x61\x63\x68\x65\55\103\157\x6e\164\x72\157\154\x3a\40\x70\x75\x62\154\151\x63");
        header("\103\x6f\x6e\x74\x65\x6e\x74\x2d\104\145\x73\143\x72\151\x70\164\x69\157\156\72\x20\x46\x69\x6c\x65\x20\124\162\x61\x6e\163\x66\145\162");
        header("\x43\x6f\x6e\x74\x65\156\x74\55\124\x79\160\x65\72\x20{$no}");
        $wV = "\103\x6f\x6e\x74\145\156\164\55\104\151\x73\x70\157\163\151\164\x69\157\156\72\40\x61\164\164\x61\x63\150\x6d\x65\156\164\x3b\40\146\x69\x6c\145\156\x61\155\x65\75" . $Xd . "\x3b";
        header($wV);
        header("\x43\157\x6e\x74\x65\156\x74\x2d\x54\162\141\156\x73\146\x65\162\x2d\105\x6e\143\157\144\x69\156\147\72\40\142\x69\156\141\162\171");
        header("\x43\x6f\156\x74\x65\156\x74\x2d\x4c\145\156\x67\164\x68\x3a\40" . $xR);
        @readfile($HV);
        exit;
        Gn:
        uE:
        if (!(isset($_POST["\x6d\x6f\x5f\157\141\165\x74\x68\137\143\154\145\x61\162\137\x6c\x6f\147\137\x6e\157\x6e\x63\145"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\x6d\157\137\x6f\x61\x75\164\150\x5f\143\154\x65\x61\162\x5f\154\157\x67\137\156\157\x6e\x63\x65"])), "\155\157\137\x6f\141\x75\x74\150\x5f\143\x6c\x65\x61\162\x5f\154\x6f\147") && isset($_POST[\MoOAuthConstants::OPTION]) && "\x6d\157\137\x6f\x61\x75\x74\150\x5f\143\154\x65\x61\162\x5f\x6c\x6f\x67" === sanitize_text_field(wp_unslash($_POST[\MoOAuthConstants::OPTION])))) {
            goto mf;
        }
        if (!current_user_can("\x61\x64\x6d\151\x6e\151\x73\x74\162\141\164\x6f\x72")) {
            goto IN;
        }
        $HV = plugin_dir_path(__FILE__) . "\x2f\56\56\57\117\101\x75\x74\150\110\141\x6e\144\x6c\x65\162\57" . $UY->mo_oauth_client_get_option("\155\x6f\137\x6f\141\165\164\150\x5f\x64\145\142\165\x67") . "\56\154\157\x67";
        if (is_file($HV)) {
            goto RG;
        }
        echo "\x34\60\x34\40\x46\x69\154\145\40\156\157\x74\40\x66\157\x75\156\144\41";
        exit;
        RG:
        file_put_contents($HV, '');
        file_put_contents($HV, "\124\150\x69\x73\x20\x69\x73\40\164\x68\145\40\x6d\151\x6e\x69\x4f\x72\x61\x6e\147\x65\40\x4f\101\x75\164\150\x20\160\154\165\147\x69\x6e\x20\104\145\x62\x75\147\40\114\x6f\147\x20\x66\x69\154\145");
        $this->util->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\104\145\142\x75\x67\x20\114\x6f\x67\x73\x20\143\154\x65\x61\x72\145\144\40\163\165\143\x63\x65\x73\163\x66\165\154\x6c\x79\56");
        $this->util->mo_oauth_show_success_message();
        IN:
        mf:
        if (!(isset($_POST["\x6d\157\137\x6f\x61\x75\x74\150\x5f\x72\x65\147\151\163\164\x65\162\x5f\143\165\163\164\157\155\x65\x72\x5f\156\x6f\156\143\x65"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\x6d\157\x5f\157\141\x75\x74\x68\137\x72\x65\x67\x69\163\x74\145\162\x5f\143\165\x73\x74\x6f\x6d\x65\x72\137\x6e\x6f\x6e\143\145"])), "\x6d\x6f\137\157\x61\165\x74\x68\137\x72\x65\x67\151\x73\164\x65\x72\137\x63\x75\x73\164\157\155\145\x72") && isset($_POST[\MoOAuthConstants::OPTION]) && "\155\x6f\137\157\x61\x75\164\150\x5f\x72\x65\147\151\x73\x74\145\162\137\143\165\x73\164\157\155\x65\x72" === sanitize_text_field(wp_unslash($_POST[\MoOAuthConstants::OPTION])))) {
            goto xI;
        }
        if (!current_user_can("\141\144\155\x69\156\x69\x73\x74\162\141\164\157\162")) {
            goto Hr;
        }
        $sX = '';
        $dC = '';
        $EW = '';
        $ZY = '';
        $I0 = '';
        $MB = '';
        $y3 = '';
        if (!($this->util->mo_oauth_check_empty_or_null($_POST["\x65\x6d\x61\151\154"]) || $this->util->mo_oauth_check_empty_or_null($_POST["\x70\x61\163\163\167\157\x72\144"]) || $this->util->mo_oauth_check_empty_or_null($_POST["\x63\x6f\156\x66\x69\162\x6d\120\x61\163\163\167\x6f\x72\x64"]))) {
            goto L0;
        }
        $this->util->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\x41\154\154\x20\164\150\x65\x20\146\x69\x65\154\x64\163\x20\141\162\145\40\162\145\x71\x75\151\162\145\x64\x2e\40\120\154\x65\x61\x73\145\40\x65\156\x74\x65\162\40\166\x61\x6c\x69\144\40\x65\x6e\x74\162\x69\x65\163\x2e");
        $this->util->mo_oauth_show_error_message();
        return;
        L0:
        if (strlen($_POST["\160\x61\x73\x73\x77\157\162\144"]) < 8 || strlen($_POST["\143\157\x6e\146\x69\162\x6d\x50\x61\x73\x73\x77\157\x72\144"]) < 8) {
            goto B3;
        }
        $sX = isset($_POST["\145\x6d\141\x69\154"]) ? sanitize_email(wp_unslash($_POST["\145\x6d\141\x69\154"])) : '';
        $dC = isset($_POST["\160\x68\x6f\156\x65"]) ? sanitize_text_field(wp_unslash($_POST["\160\x68\157\x6e\145"])) : '';
        $EW = isset($_POST["\x70\x61\x73\163\x77\157\162\x64"]) ? stripslashes($_POST["\160\x61\x73\163\167\157\162\x64"]) : '';
        $ZY = isset($_POST["\x66\156\141\x6d\145"]) ? sanitize_text_field(wp_unslash($_POST["\x66\x6e\141\x6d\145"])) : '';
        $I0 = isset($_POST["\x6c\x6e\x61\x6d\x65"]) ? sanitize_text_field(wp_unslash($_POST["\154\x6e\141\155\x65"])) : '';
        $MB = isset($_POST["\x63\157\x6d\160\141\x6e\x79"]) ? sanitize_text_field(wp_unslash($_POST["\x63\x6f\x6d\160\141\x6e\x79"])) : '';
        $y3 = isset($_POST["\143\x6f\x6e\146\151\x72\155\x50\x61\x73\163\x77\x6f\162\x64"]) ? stripslashes($_POST["\143\157\x6e\x66\x69\162\155\120\x61\163\x73\x77\x6f\x72\x64"]) : '';
        goto Lk;
        B3:
        $this->util->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\103\150\157\x6f\163\x65\40\x61\x20\160\x61\163\163\167\x6f\162\144\x20\x77\151\164\150\x20\155\x69\156\151\155\x75\x6d\x20\x6c\x65\156\147\x74\x68\40\x38\x2e");
        $this->util->mo_oauth_show_error_message();
        return;
        Lk:
        $this->util->mo_oauth_client_update_option("\155\x6f\137\x6f\141\165\x74\150\x5f\141\144\155\x69\156\x5f\x65\155\x61\151\x6c", $sX);
        $this->util->mo_oauth_client_update_option("\155\x6f\x5f\157\x61\x75\x74\150\x5f\x61\144\155\151\156\137\x70\150\x6f\156\x65", $dC);
        $this->util->mo_oauth_client_update_option("\155\157\137\x6f\x61\165\x74\x68\x5f\x61\x64\x6d\151\x6e\137\x66\156\x61\x6d\x65", $ZY);
        $this->util->mo_oauth_client_update_option("\155\157\137\x6f\x61\165\x74\x68\137\x61\x64\155\151\x6e\x5f\154\156\x61\x6d\x65", $I0);
        $this->util->mo_oauth_client_update_option("\x6d\157\x5f\157\x61\x75\x74\150\x5f\141\x64\x6d\x69\x6e\x5f\143\157\x6d\x70\141\156\171", $MB);
        if (!($this->util->mo_oauth_is_curl_installed() === 0)) {
            goto PQ;
        }
        return $this->util->mo_oauth_show_curl_error();
        PQ:
        if (strcmp($EW, $y3) === 0) {
            goto Sa;
        }
        $this->util->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\120\141\163\x73\x77\157\162\x64\x73\x20\x64\157\x20\156\x6f\164\40\155\x61\164\143\150\56");
        $this->util->mo_oauth_client_delete_option("\166\x65\162\x69\146\171\x5f\143\x75\163\164\157\x6d\145\162");
        $this->util->mo_oauth_show_error_message();
        goto pf;
        Sa:
        $vo = new Customer();
        $sX = $this->util->mo_oauth_client_get_option("\x6d\x6f\x5f\157\x61\165\x74\x68\x5f\141\144\155\x69\x6e\137\145\155\x61\151\154");
        $Df = json_decode($vo->check_customer($EW), true);
        if (strcasecmp($Df["\163\x74\141\x74\165\163"], "\x43\125\123\x54\x4f\115\105\122\x5f\116\117\124\x5f\x46\117\x55\x4e\104") === 0) {
            goto ao;
        }
        $this->mo_oauth_get_current_customer($EW);
        goto Md;
        ao:
        $this->create_customer($EW);
        Md:
        pf:
        Hr:
        xI:
        if (!(isset($_POST["\x6d\157\137\x6f\141\165\x74\150\137\x76\x65\x72\151\146\171\137\x63\x75\x73\x74\x6f\x6d\145\162\137\x6e\157\156\143\x65"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\x6d\x6f\137\157\x61\x75\x74\150\x5f\166\145\162\151\x66\x79\137\x63\165\x73\164\x6f\155\x65\x72\137\156\157\156\143\145"])), "\155\157\x5f\157\x61\165\164\x68\x5f\166\145\x72\x69\x66\171\137\143\x75\163\x74\x6f\x6d\x65\x72") && isset($_POST[\MoOAuthConstants::OPTION]) && "\155\x6f\137\157\141\x75\x74\150\137\x76\145\162\151\146\x79\137\143\165\163\164\x6f\x6d\145\162" === sanitize_text_field(wp_unslash($_POST[\MoOAuthConstants::OPTION])))) {
            goto iJ;
        }
        if (!($this->util->mo_oauth_is_curl_installed() === 0)) {
            goto I0;
        }
        return $this->util->mo_oauth_show_curl_error();
        I0:
        if (!current_user_can("\x61\x64\155\x69\156\151\163\x74\162\141\164\157\x72")) {
            goto Jk;
        }
        $sX = isset($_POST["\x65\155\x61\151\x6c"]) ? sanitize_email(wp_unslash($_POST["\145\x6d\141\151\154"])) : '';
        $EW = isset($_POST["\160\x61\x73\163\x77\157\162\144"]) ? stripslashes($_POST["\x70\141\163\x73\x77\157\x72\144"]) : '';
        if (!($this->util->mo_oauth_check_empty_or_null($sX) || $this->util->mo_oauth_check_empty_or_null($EW))) {
            goto yy;
        }
        $this->util->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\101\154\154\x20\164\150\x65\40\x66\x69\x65\x6c\x64\x73\x20\x61\162\145\x20\162\x65\x71\165\151\x72\x65\x64\56\40\x50\x6c\x65\141\x73\145\x20\x65\x6e\x74\x65\x72\40\166\x61\x6c\x69\x64\40\145\156\x74\x72\x69\145\163\56");
        $this->util->mo_oauth_show_error_message();
        return;
        yy:
        $this->util->mo_oauth_client_update_option("\155\157\x5f\x6f\141\x75\x74\x68\x5f\141\x64\155\x69\156\x5f\145\155\141\151\x6c", $sX);
        $vo = new Customer();
        $Df = $vo->get_customer_key($EW);
        $kW = json_decode($Df, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            goto FJ;
        }
        $this->util->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\111\156\x76\x61\x6c\x69\x64\40\165\x73\145\162\156\141\x6d\145\x20\x6f\x72\40\160\141\163\x73\167\157\x72\144\56\40\120\154\145\x61\163\145\40\x74\162\x79\x20\141\x67\141\151\156\x2e");
        $this->util->mo_oauth_show_error_message();
        goto A9;
        FJ:
        $this->util->mo_oauth_client_update_option("\155\x6f\137\x6f\141\165\164\x68\137\141\144\155\x69\156\x5f\143\165\163\x74\157\x6d\x65\162\x5f\153\x65\x79", $kW["\x69\144"]);
        $this->util->mo_oauth_client_update_option("\155\x6f\x5f\x6f\x61\x75\x74\150\137\x61\x64\155\x69\x6e\x5f\x61\160\151\x5f\x6b\145\171", $kW["\141\160\x69\113\x65\x79"]);
        $this->util->mo_oauth_client_update_option("\x63\x75\x73\x74\x6f\x6d\145\x72\x5f\164\157\153\145\156", $kW["\x74\157\153\145\x6e"]);
        if (!isset($UV["\160\150\x6f\156\x65"])) {
            goto TN;
        }
        $this->util->mo_oauth_client_update_option("\155\157\x5f\x6f\141\x75\x74\x68\x5f\141\x64\155\151\x6e\x5f\x70\150\157\156\x65", $kW["\x70\x68\157\156\145"]);
        TN:
        $this->util->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\x43\x75\x73\x74\157\155\145\162\x20\x72\x65\x74\162\x69\145\166\x65\x64\40\163\165\x63\143\x65\x73\x73\146\165\x6c\154\x79");
        $this->util->mo_oauth_client_delete_option("\166\x65\x72\x69\146\x79\x5f\x63\x75\x73\164\x6f\x6d\145\162");
        $this->util->mo_oauth_show_success_message();
        A9:
        Jk:
        iJ:
        if (!(isset($_POST["\x6d\x6f\137\157\x61\165\164\x68\137\x63\150\141\x6e\x67\145\137\x65\x6d\141\x69\154\x5f\x6e\157\x6e\x63\145"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\155\x6f\x5f\157\x61\x75\x74\x68\137\143\x68\141\156\x67\x65\137\145\155\x61\151\154\137\x6e\157\x6e\x63\145"])), "\155\157\137\157\x61\x75\164\150\x5f\143\150\141\x6e\147\x65\137\x65\155\141\151\x6c") && isset($_POST[\MoOAuthConstants::OPTION]) && "\155\x6f\x5f\x6f\x61\x75\164\x68\137\143\150\x61\x6e\147\145\137\145\155\x61\151\x6c" === sanitize_text_field(wp_unslash($_POST[\MoOAuthConstants::OPTION])))) {
            goto F4;
        }
        if (!current_user_can("\x61\x64\155\151\x6e\151\163\164\x72\x61\164\157\x72")) {
            goto QR;
        }
        $this->util->mo_oauth_client_update_option("\166\x65\162\151\x66\x79\x5f\143\x75\163\164\x6f\x6d\145\x72", '');
        $this->util->mo_oauth_client_update_option("\155\157\x5f\x6f\x61\165\x74\150\137\162\145\147\x69\x73\x74\162\141\164\151\x6f\156\x5f\x73\x74\x61\164\165\163", '');
        $this->util->mo_oauth_client_update_option("\x6e\x65\x77\x5f\x72\x65\x67\151\x73\164\162\x61\x74\x69\x6f\x6e", "\x74\x72\165\x65");
        QR:
        F4:
        if (!(isset($_POST["\x6d\x6f\x5f\x6f\x61\165\164\x68\137\x63\x6f\156\x74\141\143\x74\137\165\x73\x5f\x71\165\145\x72\171\137\x6f\x70\164\151\x6f\156\x5f\156\x6f\x6e\143\x65"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\155\x6f\x5f\x6f\141\x75\x74\150\137\x63\157\x6e\164\x61\x63\x74\137\165\163\x5f\x71\165\145\x72\x79\137\x6f\160\164\x69\157\156\137\x6e\x6f\x6e\x63\x65"])), "\x6d\x6f\137\x6f\x61\165\x74\x68\x5f\x63\157\x6e\164\141\x63\164\137\165\x73\x5f\x71\x75\x65\162\171\137\157\160\164\151\157\x6e") && isset($_POST[\MoOAuthConstants::OPTION]) && "\155\x6f\x5f\x6f\141\x75\x74\x68\137\143\157\156\x74\x61\x63\x74\137\x75\163\x5f\x71\x75\145\162\171\x5f\157\160\x74\151\x6f\156" === sanitize_text_field(wp_unslash($_POST[\MoOAuthConstants::OPTION])))) {
            goto Oi;
        }
        if (!($this->util->mo_oauth_is_curl_installed() === 0)) {
            goto RS;
        }
        return $this->util->mo_oauth_show_curl_error();
        RS:
        if (!current_user_can("\x61\144\155\151\156\x69\163\164\x72\141\164\157\x72")) {
            goto Er;
        }
        $sX = isset($_POST["\155\157\137\157\x61\165\164\150\x5f\x63\x6f\156\x74\141\143\x74\137\165\x73\x5f\145\x6d\x61\151\x6c"]) ? sanitize_email(wp_unslash($_POST["\155\157\x5f\157\x61\165\x74\x68\137\x63\x6f\156\164\x61\x63\164\137\x75\163\137\145\155\x61\x69\154"])) : '';
        $dC = isset($_POST["\155\157\x5f\157\x61\165\x74\150\137\143\157\x6e\164\x61\143\164\137\165\x73\x5f\x70\150\157\x6e\x65"]) ? sanitize_text_field(wp_unslash($_POST["\x6d\x6f\137\157\x61\165\164\150\137\143\157\x6e\x74\x61\x63\x74\x5f\165\163\x5f\x70\x68\157\156\145"])) : '';
        $UB = isset($_POST["\155\x6f\137\x6f\x61\x75\164\x68\x5f\143\157\x6e\x74\x61\143\164\137\x75\x73\x5f\161\165\145\x72\x79"]) ? sanitize_text_field(wp_unslash($_POST["\x6d\x6f\137\157\141\x75\164\150\137\x63\x6f\156\164\x61\x63\x74\x5f\165\163\x5f\161\165\x65\162\x79"])) : '';
        $VZ = isset($_POST["\155\157\137\157\141\165\164\150\x5f\x73\x65\x6e\x64\x5f\160\154\165\x67\151\x6e\137\143\157\x6e\146\151\x67"]);
        $vo = new Customer();
        if ($this->util->mo_oauth_check_empty_or_null($sX) || $this->util->mo_oauth_check_empty_or_null($UB)) {
            goto qd;
        }
        $VW = $vo->submit_contact_us($sX, $dC, $UB, $VZ);
        if (false === $VW) {
            goto fo;
        }
        $this->util->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\124\150\141\x6e\153\163\x20\146\157\162\x20\x67\x65\164\x74\151\x6e\147\x20\x69\156\40\164\157\165\143\150\41\40\127\x65\40\x73\x68\x61\x6c\154\40\x67\145\164\40\142\141\143\x6b\x20\164\x6f\40\x79\157\x75\x20\163\150\157\162\164\x6c\171\56");
        $this->util->mo_oauth_show_success_message();
        goto kH;
        fo:
        $this->util->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\131\157\x75\x72\x20\161\165\x65\x72\171\40\x63\157\x75\x6c\x64\x20\156\157\x74\40\142\145\x20\163\165\142\155\151\x74\x74\145\144\56\40\120\x6c\145\141\x73\x65\x20\x74\x72\x79\x20\141\147\141\x69\156\x2e");
        $this->util->mo_oauth_show_error_message();
        kH:
        goto kw;
        qd:
        $this->util->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\120\154\x65\x61\x73\145\x20\146\151\x6c\154\x20\165\160\40\x45\155\x61\x69\x6c\40\x61\156\x64\40\121\x75\145\162\171\x20\x66\151\x65\154\144\x73\40\x74\157\40\163\x75\142\x6d\x69\164\40\171\157\x75\x72\x20\161\x75\145\162\171\56");
        $this->util->mo_oauth_show_error_message();
        kw:
        Er:
        Oi:
        if (!(isset($_POST["\155\x6f\137\157\141\165\x74\x68\x5f\x63\x6f\156\164\x61\143\164\137\165\163\137\x71\165\145\162\171\137\157\x70\x74\x69\157\x6e\137\165\x70\x67\162\141\x64\x65\x5f\x6e\157\x6e\x63\x65"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\155\x6f\137\157\x61\165\164\150\137\143\157\156\x74\x61\143\164\137\x75\163\x5f\x71\165\145\x72\171\137\x6f\x70\x74\x69\x6f\156\137\165\160\147\162\x61\144\145\x5f\x6e\157\x6e\x63\x65"])), "\x6d\x6f\137\157\x61\165\x74\150\137\143\x6f\156\164\141\143\164\x5f\x75\x73\x5f\x71\x75\145\162\x79\x5f\157\160\x74\x69\x6f\x6e\x5f\x75\x70\147\x72\141\x64\145") && isset($_POST[\MoOAuthConstants::OPTION]) && "\155\157\x5f\x6f\141\165\x74\x68\137\143\x6f\156\164\x61\x63\x74\137\165\x73\137\161\165\145\x72\171\137\157\160\164\151\157\156\137\x75\x70\147\x72\141\x64\145" === sanitize_text_field(wp_unslash($_POST[\MoOAuthConstants::OPTION])))) {
            goto mj;
        }
        if (!($this->util->mo_oauth_is_curl_installed() === 0)) {
            goto ul;
        }
        return $this->util->mo_oauth_show_curl_error();
        ul:
        if (!current_user_can("\x61\144\155\151\156\151\163\164\x72\141\164\157\162")) {
            goto Bb;
        }
        $sX = isset($_POST["\155\x6f\x5f\x6f\141\x75\164\150\x5f\143\157\x6e\164\141\143\x74\137\165\x73\x5f\145\x6d\x61\151\154"]) ? sanitize_email(wp_unslash($_POST["\x6d\x6f\x5f\157\141\165\164\150\x5f\143\157\x6e\x74\141\x63\164\x5f\x75\x73\x5f\145\x6d\x61\x69\x6c"])) : '';
        $me = isset($_POST["\x6d\x6f\137\157\141\x75\x74\150\137\143\165\x72\162\x65\x6e\x74\x5f\x76\x65\162\163\151\157\156"]) ? sanitize_text_field(wp_unslash($_POST["\155\157\x5f\x6f\x61\165\164\150\137\143\x75\162\x72\x65\x6e\x74\x5f\x76\145\162\x73\x69\157\x6e"])) : '';
        $Wu = isset($_POST["\x6d\157\137\157\x61\165\164\x68\x5f\x75\160\x67\x72\141\144\151\156\147\137\x74\x6f\x5f\x76\145\x72\x73\x69\x6f\x6e"]) ? sanitize_text_field(wp_unslash($_POST["\x6d\157\x5f\157\141\165\x74\150\137\165\x70\x67\162\141\144\x69\x6e\x67\x5f\x74\x6f\x5f\x76\x65\162\163\x69\x6f\156"])) : '';
        $bi = isset($_POST["\155\x6f\x5f\x66\x65\x61\x74\x75\x72\145\x73\x5f\x72\x65\x71\x75\151\162\145\144"]) ? sanitize_text_field(wp_unslash($_POST["\155\157\x5f\x66\x65\141\x74\x75\x72\x65\163\137\162\145\x71\165\151\x72\x65\144"])) : '';
        $vo = new Customer();
        if ($this->util->mo_oauth_check_empty_or_null($sX)) {
            goto ho;
        }
        $VW = $vo->submit_contact_us_upgrade($sX, $me, $Wu, $bi);
        if (false === $VW) {
            goto RZ;
        }
        $this->util->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\x54\150\141\x6e\153\163\40\146\x6f\x72\40\x67\x65\164\x74\151\x6e\147\40\151\156\40\164\157\x75\x63\150\x21\40\127\145\40\x73\150\x61\x6c\154\x20\x67\145\164\40\142\x61\143\153\x20\164\157\x20\x79\157\x75\40\x73\x68\157\162\164\x6c\171\40\x77\x69\x74\150\x20\161\165\x6f\164\x61\164\151\157\156");
        $this->util->mo_oauth_show_success_message();
        goto hp;
        RZ:
        $this->util->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\131\157\165\x72\x20\x71\165\145\162\171\x20\x63\157\165\x6c\144\40\156\x6f\164\40\x62\145\40\x73\x75\142\155\151\x74\x74\145\144\x2e\x20\120\154\x65\x61\163\x65\x20\164\x72\171\40\x61\147\x61\x69\x6e\x2e");
        $this->util->mo_oauth_show_error_message();
        hp:
        goto P4;
        ho:
        $this->util->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\x50\x6c\x65\141\x73\145\40\x66\151\x6c\154\40\x75\x70\x20\x45\x6d\x61\151\x6c\40\x66\x69\x65\x6c\144\40\164\x6f\40\x73\x75\142\x6d\151\x74\40\171\157\x75\x72\x20\161\x75\x65\x72\x79\x2e");
        $this->util->mo_oauth_show_error_message();
        P4:
        Bb:
        mj:
        if (!($JF == "\144\x69\163\x61\142\154\145\144")) {
            goto W1;
        }
        if (!(isset($_POST["\155\x6f\x5f\157\x61\165\x74\150\137\x72\145\x73\x74\x6f\162\x65\137\142\x61\143\x6b\165\160\137\156\x6f\x6e\x63\145"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\x6d\157\137\157\x61\x75\164\150\x5f\162\145\163\x74\x6f\x72\145\137\142\141\x63\x6b\165\x70\x5f\x6e\x6f\x6e\143\145"])), "\155\x6f\x5f\157\x61\x75\x74\150\137\x72\145\163\164\157\x72\x65\x5f\142\x61\143\153\165\160") && isset($_POST[\MoOAuthConstants::OPTION]) && "\x6d\157\x5f\x6f\141\165\x74\150\x5f\162\145\x73\164\x6f\162\145\x5f\x62\141\x63\x6b\165\160" === sanitize_text_field(wp_unslash($_POST[\MoOAuthConstants::OPTION])))) {
            goto Mv;
        }
        if (!current_user_can("\141\144\x6d\151\156\x69\163\164\x72\141\x74\x6f\x72")) {
            goto Wt;
        }
        $va = "\124\x68\145\162\x65\x20\x77\x61\163\40\x61\x6e\x20\x65\162\x72\x6f\162\x20\x75\x70\x6c\x6f\141\144\151\156\x67\x20\x74\150\145\40\x66\151\154\145";
        if (isset($_FILES["\155\x6f\137\157\141\165\x74\x68\x5f\x63\154\151\x65\x6e\x74\137\142\141\143\x6b\165\x70"])) {
            goto gq;
        }
        $this->util->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, $va);
        $this->util->mo_oauth_show_error_message();
        return;
        gq:
        if (!function_exists("\167\x70\137\150\141\x6e\x64\x6c\x65\x5f\165\160\154\157\x61\x64")) {
            require_once ABSPATH . "\x77\x70\55\x61\144\x6d\x69\x6e\57\x69\156\143\154\x75\x64\145\163\57\x66\151\x6c\x65\56\x70\150\160";
        }
        $y0 = $_FILES["\x6d\157\x5f\x6f\x61\165\x74\x68\137\143\x6c\151\145\x6e\164\x5f\142\141\x63\x6b\x75\x70"];
        if (!(!isset($y0["\145\x72\162\x6f\x72"]) || is_array($y0["\145\162\x72\x6f\162"]) || UPLOAD_ERR_OK !== $y0["\x65\x72\162\x6f\162"])) {
            goto ed;
        }
        $this->util->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, $va . "\72\40" . json_encode($y0["\x65\x72\162\x6f\x72"], JSON_UNESCAPED_SLASHES));
        $this->util->mo_oauth_show_error_message();
        return;
        ed:
        $Y7 = new \finfo(FILEINFO_MIME_TYPE);
        $Rh = array_search($Y7->file($y0["\164\x6d\160\x5f\156\141\155\x65"]), array("\164\145\170\164" => "\x74\x65\x78\x74\x2f\x70\154\141\x69\x6e", "\152\x73\157\156" => "\141\160\160\154\x69\143\141\x74\x69\x6f\156\x2f\152\163\x6f\156"), true);
        $bo = explode("\x2e", $y0["\156\x61\x6d\145"]);
        $bo = $bo[count($bo) - 1];
        if (!(false === $Rh || $bo !== "\152\163\157\156")) {
            goto D2;
        }
        $this->util->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, $va . "\72\40\x49\156\166\141\154\x69\144\40\106\151\x6c\x65\40\x46\x6f\x72\155\141\164\56");
        $this->util->mo_oauth_show_error_message();
        return;
        D2:
        $Y9 = file_get_contents($y0["\164\155\x70\137\x6e\141\x6d\145"]);
        $gL = json_decode($Y9, true);
        if (!(json_last_error() !== JSON_ERROR_NONE)) {
            goto NE;
        }
        $this->util->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, $va . "\72\x20\111\x6e\x76\141\154\151\144\40\106\151\154\145\x20\106\x6f\162\155\141\x74\56");
        $this->util->mo_oauth_show_error_message();
        return;
        NE:
        $zA = BackupHandler::restore_settings($gL);
        if (!$zA) {
            goto pW;
        }
        $this->util->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\123\x65\x74\x74\151\x6e\x67\x73\x20\x72\145\163\164\157\162\145\x64\40\x73\165\x63\x63\x65\163\x73\x66\x75\x6c\x6c\171\56");
        $this->util->mo_oauth_show_success_message();
        return;
        pW:
        $this->util->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\124\150\x65\x72\x65\40\x77\141\163\x20\x61\x6e\40\x69\x73\x73\165\x65\40\167\150\151\x6c\145\x20\x72\145\163\x74\157\x72\151\x6e\147\40\164\x68\x65\x20\x63\x6f\156\146\151\x67\165\x72\x61\164\x69\x6f\156\56");
        $this->util->mo_oauth_show_error_message();
        return;
        Wt:
        Mv:
        if (!(isset($_POST["\x6d\157\137\x6f\x61\x75\x74\150\x5f\x64\x6f\167\x6e\154\157\x61\x64\137\x62\141\143\x6b\x75\x70\137\x6e\x6f\x6e\x63\145"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\x6d\157\x5f\x6f\141\165\x74\150\137\x64\x6f\x77\156\x6c\x6f\x61\x64\137\x62\x61\143\x6b\165\160\137\x6e\x6f\x6e\x63\145"])), "\155\157\x5f\x6f\x61\x75\x74\150\137\144\157\x77\156\x6c\157\141\x64\137\x62\x61\x63\x6b\x75\x70") && isset($_POST[\MoOAuthConstants::OPTION]) && "\x6d\157\x5f\157\x61\165\164\x68\137\x64\x6f\167\x6e\x6c\x6f\141\144\137\x62\141\143\153\165\160" === sanitize_text_field(wp_unslash($_POST[\MoOAuthConstants::OPTION])))) {
            goto B0;
        }
        if (!current_user_can("\x61\x64\x6d\x69\156\151\x73\x74\162\x61\164\157\162")) {
            goto Co;
        }
        $et = BackupHandler::get_backup_json();
        header("\103\157\156\164\145\x6e\x74\55\124\x79\x70\x65\72\40\x61\160\160\154\151\x63\141\x74\x69\x6f\156\57\x6a\163\157\x6e");
        header("\103\157\156\x74\145\156\x74\55\104\151\x73\x70\157\x73\x69\164\x69\157\156\x3a\40\141\164\164\x61\143\x68\155\x65\156\164\73\x20\x66\151\x6c\x65\x6e\141\x6d\x65\x3d\x22\x70\154\165\147\x69\x6e\x5f\x62\x61\143\x6b\165\160\56\152\163\x6f\x6e\x22");
        header("\103\x6f\x6e\x74\x65\156\164\55\x4c\x65\156\x67\164\x68\72\40" . strlen($et));
        header("\103\157\156\x6e\x65\143\x74\x69\x6f\156\72\40\143\154\157\x73\145");
        echo $et;
        $gA = isset($_POST["\x6d\157\x5f\x64\x65\x61\143\x74\x69\166\141\x74\x65\x5f\165\x72\154"]) ? sanitize_text_field(wp_unslash($_POST["\x6d\x6f\x5f\x64\x65\141\143\x74\151\166\x61\164\x65\137\x75\162\x6c"])) : '';
        exit;
        Co:
        B0:
        W1:
        do_action("\x64\157\137\x6d\x61\x69\156\x5f\163\145\x74\x74\151\156\x67\163\137\x69\156\164\145\162\156\x61\x6c", $_POST);
    }
    public function mo_oauth_get_current_customer($EW)
    {
        if (!current_user_can("\141\x64\155\151\156\151\163\x74\162\141\164\x6f\x72")) {
            goto Ib;
        }
        $vo = new Customer();
        $Df = $vo->get_customer_key($EW);
        $kW = json_decode($Df, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            goto nN;
        }
        $this->util->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\131\157\165\40\141\154\162\145\141\144\171\40\150\141\x76\x65\x20\x61\x6e\x20\141\x63\x63\157\x75\x6e\x74\x20\x77\x69\x74\150\x20\155\x69\x6e\x69\117\162\x61\156\x67\145\x2e\40\x50\154\x65\x61\163\145\40\145\156\164\x65\x72\x20\141\x20\x76\x61\154\x69\144\40\160\141\x73\x73\x77\157\x72\x64\56");
        $this->util->mo_oauth_client_update_option("\166\x65\162\151\146\171\x5f\x63\165\x73\x74\157\x6d\145\162", "\x74\x72\165\x65");
        $this->util->mo_oauth_show_error_message();
        goto q4;
        nN:
        $this->util->mo_oauth_client_update_option("\x6d\x6f\137\157\x61\x75\164\x68\137\141\144\x6d\x69\156\x5f\143\x75\163\164\x6f\155\x65\162\x5f\153\x65\171", $kW["\x69\x64"]);
        $this->util->mo_oauth_client_update_option("\155\x6f\x5f\157\141\x75\164\x68\137\x61\144\155\151\156\x5f\141\160\151\137\153\145\171", $kW["\141\160\151\113\145\x79"]);
        $this->util->mo_oauth_client_update_option("\x63\x75\163\x74\157\155\x65\162\137\164\157\153\145\156", $kW["\x74\x6f\153\145\x6e"]);
        $this->util->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\x43\x75\x73\164\x6f\x6d\145\x72\40\x72\x65\x74\162\x69\145\x76\x65\144\x20\x73\x75\143\x63\x65\x73\x73\146\165\154\x6c\171");
        $this->util->mo_oauth_client_delete_option("\166\x65\x72\151\146\171\137\x63\x75\163\164\x6f\155\x65\x72");
        $this->util->mo_oauth_client_delete_option("\x6e\x65\x77\x5f\162\145\x67\x69\x73\x74\162\x61\x74\151\157\156");
        $this->util->mo_oauth_show_success_message();
        q4:
        Ib:
    }
    public function create_customer($EW)
    {
        if (!current_user_can("\141\x64\x6d\151\x6e\151\163\x74\x72\x61\x74\x6f\x72")) {
            goto M9;
        }
        global $UY;
        $vo = new Customer();
        $kW = json_decode($vo->create_customer($EW), true);
        if (strcasecmp($kW["\163\164\x61\164\165\x73"], "\103\125\x53\124\x4f\115\x45\122\x5f\125\x53\x45\x52\116\x41\115\x45\x5f\x41\114\122\x45\x41\104\131\x5f\105\130\x49\x53\124\123") === 0) {
            goto ex;
        }
        if (strcasecmp($kW["\x73\164\x61\x74\x75\x73"], "\x53\x55\103\103\x45\x53\123") === 0) {
            goto L8;
        }
        goto yq;
        ex:
        $this->mo_oauth_get_current_customer($EW);
        $this->util->mo_oauth_client_delete_option("\x6d\157\x5f\x6f\141\x75\164\x68\137\156\145\x77\x5f\x63\x75\x73\164\157\155\145\162");
        goto yq;
        L8:
        $this->util->mo_oauth_client_update_option("\155\x6f\x5f\157\141\165\164\x68\x5f\x61\144\x6d\151\x6e\x5f\143\x75\163\164\157\x6d\145\x72\137\x6b\x65\x79", $kW["\x69\144"]);
        $this->util->mo_oauth_client_update_option("\155\157\137\x6f\x61\x75\164\150\x5f\x61\144\x6d\x69\x6e\x5f\141\160\x69\137\x6b\x65\x79", $kW["\x61\160\151\x4b\145\171"]);
        $this->util->mo_oauth_client_update_option("\x63\165\x73\164\x6f\x6d\145\x72\x5f\164\157\153\145\x6e", $kW["\x74\x6f\153\145\x6e"]);
        $this->util->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\x52\x65\x67\x69\x73\164\x65\x72\x65\x64\40\x73\x75\143\143\x65\x73\x73\x66\165\154\x6c\x79\56");
        $this->util->mo_oauth_client_update_option("\x6d\157\137\157\141\x75\164\150\x5f\162\x65\147\x69\163\164\x72\141\x74\x69\x6f\x6e\x5f\x73\164\141\x74\165\x73", "\x4d\x4f\137\117\x41\125\124\x48\x5f\x52\105\107\x49\123\x54\122\x41\124\111\117\116\x5f\103\x4f\115\x50\x4c\x45\x54\x45");
        $this->util->mo_oauth_client_update_option("\155\157\137\x6f\x61\165\x74\150\137\x6e\145\167\137\143\x75\x73\164\157\155\x65\162", 1);
        $this->util->mo_oauth_client_delete_option("\166\x65\x72\x69\146\171\137\143\165\x73\164\x6f\x6d\145\x72");
        $this->util->mo_oauth_client_delete_option("\156\x65\167\x5f\x72\x65\147\x69\163\x74\162\141\164\x69\x6f\156");
        $this->util->mo_oauth_show_success_message();
        yq:
        M9:
    }
}
