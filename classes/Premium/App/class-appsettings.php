<?php


namespace MoOauthClient\Premium;

use MoOauthClient\App;
use MoOauthClient\Standard\AppSettings as StandardAppSettings;
class AppSettings extends StandardAppSettings
{
    public function __construct()
    {
        parent::__construct();
        add_action("\155\157\x5f\157\141\x75\164\x68\137\143\x6c\151\145\x6e\164\137\163\141\166\145\x5f\x61\160\160\x5f\x73\x65\x74\164\151\156\x67\x73\137\151\156\x74\x65\x72\x6e\x61\154", array($this, "\x73\x61\x76\x65\137\162\157\x6c\x65\137\155\141\x70\x70\151\x6e\147"));
    }
    public function change_app_settings($post, $kF)
    {
        global $UY;
        $kF = parent::change_app_settings($post, $kF);
        $kF["\147\162\x6f\x75\x70\144\x65\164\x61\x69\x6c\163\x75\162\x6c"] = isset($post["\x6d\157\x5f\x6f\x61\165\x74\150\137\147\x72\x6f\x75\160\x64\x65\164\x61\151\154\x73\165\x72\154"]) ? trim(stripslashes($post["\x6d\157\x5f\157\x61\x75\x74\150\x5f\x67\162\x6f\165\160\x64\145\164\141\x69\154\x73\165\x72\x6c"])) : '';
        $kF["\147\x72\x61\156\164\x5f\164\171\160\145"] = isset($post["\147\162\x61\156\164\x5f\x74\171\160\145"]) ? stripslashes($post["\147\162\141\156\x74\137\164\171\160\145"]) : "\101\165\x74\150\x6f\x72\151\172\141\x74\151\157\156\40\x43\157\144\145\x20\107\x72\141\x6e\x74";
        if (isset($post["\145\x6e\141\x62\x6c\145\x5f\x6f\x61\165\x74\150\137\167\x70\x5f\154\157\147\151\x6e"]) && "\x6f\156" === $post["\145\x6e\x61\142\x6c\x65\137\x6f\x61\165\164\150\x5f\x77\160\137\x6c\x6f\147\151\x6e"]) {
            goto iDX;
        }
        $UY->mo_oauth_client_delete_option("\x6d\157\x5f\157\x61\x75\x74\x68\137\x65\x6e\141\x62\x6c\x65\137\x6f\141\165\164\x68\137\x77\160\x5f\154\157\147\151\x6e");
        goto pUl;
        iDX:
        $UY->mo_oauth_client_update_option("\155\157\137\x6f\x61\165\164\150\x5f\x65\x6e\x61\x62\154\x65\137\x6f\x61\165\164\x68\137\x77\x70\x5f\154\157\147\151\x6e", isset($_GET["\x61\160\160"]) ? sanitize_text_field(wp_unslash($_GET["\x61\160\x70"])) : '');
        pUl:
        return $kF;
    }
    public function save_advanced_grant_settings()
    {
        if (!(!isset($_POST["\x6d\157\x5f\x6f\x61\165\x74\150\137\147\x72\141\x6e\164\x5f\x73\145\x74\164\x69\x6e\x67\163\x5f\156\157\x6e\143\145"]) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\x6d\157\x5f\x6f\x61\x75\x74\150\x5f\x67\162\141\x6e\x74\137\163\x65\x74\x74\x69\156\x67\163\x5f\156\x6f\x6e\143\145"])), "\155\x6f\137\157\x61\165\x74\x68\137\x67\x72\141\156\x74\x5f\x73\145\164\x74\x69\156\x67\163"))) {
            goto VBN;
        }
        return;
        VBN:
        $post = $_POST;
        if (!(!isset($post[\MoOAuthConstants::OPTION]) || "\x6d\x6f\137\157\x61\165\164\x68\137\x67\162\141\x6e\164\x5f\163\x65\x74\164\151\x6e\147\x73" !== $post[\MoOAuthConstants::OPTION])) {
            goto vUn;
        }
        return;
        vUn:
        if (!(!isset($post[\MoOAuthConstants::POST_APP_NAME]) || empty($post[\MoOAuthConstants::POST_APP_NAME]))) {
            goto SHY;
        }
        return;
        SHY:
        global $UY;
        $gL = $UY->get_plugin_config()->get_current_config();
        $JF = "\x64\151\x73\141\142\154\x65\144";
        $JF = $UY->mo_oauth_aemoutcrahsaphtn();
        if (!($JF == "\144\151\163\141\142\x6c\x65\144")) {
            goto Ui0;
        }
        if (!current_user_can("\x61\x64\x6d\151\x6e\x69\163\x74\162\x61\164\x6f\x72")) {
            goto Dqp;
        }
        $zy = $post[\MoOAuthConstants::POST_APP_NAME];
        $kF = $UY->get_app_by_name($zy);
        $kF = $kF->get_app_config('', false);
        $kF = $this->save_grant_settings($post, $kF);
        $UY->set_app_by_name($zy, $kF);
        $UY->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\x59\x6f\x75\162\x20\123\145\x74\164\x69\x6e\x67\x73\40\x68\x61\x76\145\40\x62\x65\x65\x6e\40\x73\141\x76\x65\x64\x20\x73\x75\143\143\145\163\163\x66\x75\x6c\x6c\x79\56");
        $UY->mo_oauth_show_success_message();
        wp_safe_redirect("\141\x64\x6d\x69\x6e\x2e\160\150\160\x3f\x70\141\x67\145\75\155\157\x5f\x6f\141\165\x74\150\x5f\x73\145\x74\x74\151\x6e\147\163\x26\x74\x61\142\x3d\143\x6f\156\146\151\x67\x26\141\143\x74\151\157\x6e\75\x75\x70\x64\x61\x74\x65\x26\x61\x70\x70\x3d" . rawurlencode($zy));
        Dqp:
        Ui0:
    }
    public function save_grant_settings($post, $kF)
    {
        global $UY;
        $kF["\155\157\x5f\157\141\165\x74\150\x5f\162\145\163\x70\x6f\156\163\145\x5f\x74\171\x70\145"] = isset($post["\x6d\157\x5f\x6f\x61\165\x74\x68\137\162\145\163\160\x6f\x6e\x73\145\x5f\164\x79\160\145"]) ? sanitize_text_field(wp_unslash($post["\155\x6f\x5f\x6f\141\165\x74\150\x5f\162\145\163\x70\157\x6e\163\145\x5f\x74\171\x70\145"])) : '';
        $kF["\152\167\164\x5f\163\x75\160\x70\x6f\162\x74"] = isset($post["\152\x77\164\x5f\x73\165\x70\160\x6f\162\164"]) ? 1 : 0;
        $kF["\x72\163\x61\x5f\143\145\x72\x74\137\164\171\160\x65"] = isset($post["\x72\x73\141\137\x63\x65\x72\x74\137\x74\x79\x70\145"]) ? stripslashes($post["\x72\163\x61\137\143\145\162\164\137\x74\171\x70\x65"]) : "\112\x57\113\123";
        $kF["\x6a\x77\x74\x5f\x61\154\x67\x6f"] = isset($post["\x6a\167\164\x5f\141\154\147\157"]) ? stripslashes($post["\152\167\x74\137\x61\154\x67\x6f"]) : "\110\x53\x41";
        if ("\x52\x53\x41" === $kF["\x6a\x77\164\137\141\154\x67\157"] && "\x4a\127\x4b\x53" === $kF["\162\x73\141\x5f\x63\145\x72\x74\137\x74\171\x70\145"]) {
            goto Q1u;
        }
        if ("\122\123\101" === $kF["\152\167\164\x5f\x61\x6c\x67\x6f"] && "\x58\x35\60\x39" === $kF["\162\163\141\137\x63\x65\x72\x74\x5f\164\x79\x70\145"]) {
            goto UAX;
        }
        if (!(isset($kF["\170\x35\x30\71\x5f\143\x65\162\x74"]) || isset($kF["\152\x77\153\163\x75\x72\154"]))) {
            goto PaP;
        }
        unset($kF["\170\x35\60\71\137\143\145\162\x74"]);
        unset($kF["\152\x77\153\163\x75\x72\x6c"]);
        PaP:
        goto pWc;
        UAX:
        $kF["\x78\x35\60\x39\137\143\145\162\164"] = isset($post["\x6d\x6f\x5f\157\141\165\164\x68\137\x78\65\60\71\137\143\145\x72\164"]) ? stripslashes($post["\x6d\x6f\137\x6f\x61\x75\164\x68\137\x78\x35\x30\x39\137\x63\x65\x72\x74"]) : '';
        unset($kF["\152\167\x6b\163\x75\x72\154"]);
        pWc:
        goto U2V;
        Q1u:
        $kF["\152\x77\153\x73\165\162\x6c"] = isset($post["\x6d\157\x5f\157\x61\165\164\x68\x5f\152\167\x6b\163\x75\x72\x6c"]) ? trim(stripslashes($post["\x6d\x6f\137\x6f\141\165\164\x68\137\152\x77\x6b\163\x75\162\x6c"])) : '';
        unset($kF["\x78\65\60\71\x5f\x63\x65\x72\164"]);
        U2V:
        return $kF;
    }
    public function change_attribute_mapping($post, $kF)
    {
        $kF = parent::change_attribute_mapping($post, $kF);
        $lo = array();
        $Jj = 0;
        foreach ($post as $hr => $rj) {
            if (!(strpos($hr, "\155\157\137\x6f\x61\165\x74\x68\137\143\154\151\x65\x6e\x74\x5f\x63\165\x73\x74\157\x6d\x5f\141\164\164\x72\x69\142\165\164\x65\x5f\x6b\x65\171") !== false && !empty($post[$hr]))) {
                goto UfB;
            }
            $CZ = strrpos($hr, "\137", -1);
            $Jj = substr($hr, $CZ + 1);
            $rz = "\x6d\157\x5f\157\x61\x75\164\150\x5f\x63\154\151\x65\x6e\164\x5f\x63\165\163\x74\157\155\x5f\141\x74\x74\162\x69\x62\x75\x74\x65\137\166\141\x6c\165\x65\137" . $Jj;
            if (!($post[$rz] == '')) {
                goto Cmd;
            }
            goto Nt7;
            Cmd:
            $lo[$rj] = sanitize_text_field(wp_unslash($post[$rz]));
            UfB:
            Nt7:
        }
        Gao:
        $kF["\x63\165\163\x74\x6f\x6d\x5f\141\x74\164\x72\163\137\155\x61\160\x70\151\x6e\x67"] = $lo;
        return $kF;
    }
    public function save_role_mapping()
    {
        global $UY;
        $gL = $UY->get_plugin_config()->get_current_config();
        $JF = "\144\x69\x73\141\x62\x6c\x65\x64";
        $JF = $UY->mo_oauth_aemoutcrahsaphtn();
        if (!($JF == "\x64\151\x73\x61\142\154\145\x64")) {
            goto Kqv;
        }
        if (!(isset($_POST["\155\x6f\x5f\157\x61\165\x74\150\137\x63\x6c\x69\x65\156\x74\x5f\x73\141\x76\145\137\162\x6f\154\x65\x5f\x6d\141\160\x70\x69\156\147\x5f\156\157\156\143\145"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\155\157\137\157\x61\165\164\150\137\x63\x6c\x69\145\156\164\x5f\163\141\x76\x65\137\x72\x6f\154\x65\137\x6d\x61\160\x70\x69\x6e\x67\x5f\156\x6f\x6e\x63\x65"])), "\x6d\157\137\157\141\165\x74\150\137\143\x6c\x69\x65\156\164\x5f\x73\141\x76\145\137\x72\157\x6c\145\x5f\x6d\141\160\x70\151\156\x67") && isset($_POST[\MoOAuthConstants::OPTION]) && "\155\157\x5f\157\x61\x75\164\150\x5f\143\154\151\145\156\164\x5f\163\141\166\145\x5f\162\x6f\154\x65\x5f\155\x61\160\x70\x69\156\x67" === sanitize_text_field(wp_unslash($_POST[\MoOAuthConstants::OPTION])))) {
            goto IrD;
        }
        if (!current_user_can("\141\x64\155\x69\156\x69\163\164\162\141\x74\157\x72")) {
            goto Brt;
        }
        $aV = sanitize_text_field(wp_unslash(isset($_POST[\MoOAuthConstants::POST_APP_NAME]) ? $_POST[\MoOAuthConstants::POST_APP_NAME] : ''));
        $pJ = $UY->get_app_by_name($aV);
        $k0 = $pJ->get_app_config('', false);
        $blog_id = !empty($_GET["\142\x6c\157\x67\x5f\x69\144"]) && isset($_GET["\x62\154\157\x67\137\x69\x64"]) ? $_GET["\x62\x6c\x6f\x67\137\151\x64"] : 1;
        if (!empty($k0["\155\157\x5f\x73\x75\x62\163\x69\164\145\137\x72\x6f\154\x65\x5f\x6d\x61\160\160\x69\x6e\x67"])) {
            goto h3p;
        }
        $k0["\x6d\157\137\x73\165\142\163\x69\164\145\137\162\157\154\x65\137\155\141\x70\160\x69\x6e\147"] = array();
        h3p:
        $k0["\x72\157\154\145\137\x6d\x61\160\160\151\156\x67\x5f\164\171\160\145"] = isset($_POST["\x72\157\154\145\x5f\x6d\x61\160\160\x69\156\147\137\164\171\160\x65"]) ? sanitize_text_field($_POST["\x72\157\x6c\x65\137\x6d\141\x70\160\x69\x6e\147\137\x74\171\160\145"]) : 1;
        if ($k0["\162\x6f\x6c\x65\137\x6d\141\160\x70\151\156\x67\x5f\164\171\160\x65"] == 1) {
            goto tx1;
        }
        $k0["\155\x6f\137\x73\165\142\x73\x69\164\x65\137\x72\x6f\154\145\137\155\x61\160\160\151\x6e\147"][$blog_id]["\x6b\x65\145\x70\x5f\145\170\151\x73\164\151\156\147\137\x75\163\x65\162\137\162\157\154\x65\163"] = isset($_POST["\x6b\145\145\160\137\x65\170\151\163\164\x69\156\x67\x5f\165\163\x65\x72\x5f\162\157\x6c\145\x73"]) ? sanitize_text_field(wp_unslash($_POST["\x6b\145\x65\160\x5f\x65\170\151\x73\x74\151\x6e\147\137\x75\163\145\x72\137\x72\x6f\154\145\x73"])) : 0;
        $k0["\155\157\137\163\165\x62\x73\151\164\145\137\x72\x6f\154\x65\137\155\x61\x70\x70\x69\156\x67"][$blog_id]["\162\145\163\x74\x72\x69\x63\164\137\x6c\x6f\147\x69\156\137\x66\x6f\x72\x5f\x6d\141\160\160\x65\x64\137\x72\157\x6c\145\163"] = isset($_POST["\162\145\x73\164\162\x69\x63\x74\x5f\x6c\157\x67\151\x6e\137\x66\x6f\x72\x5f\x6d\141\160\160\x65\x64\137\162\x6f\154\x65\163"]) ? sanitize_text_field(wp_unslash($_POST["\x72\x65\163\164\162\x69\143\164\x5f\x6c\157\147\151\156\137\146\x6f\162\x5f\x6d\x61\x70\160\145\144\137\x72\x6f\154\145\x73"])) : 0;
        $k0["\155\157\x5f\x73\x75\142\163\x69\164\x65\137\162\157\154\x65\x5f\155\141\x70\x70\151\156\147"][$blog_id]["\144\x6f\x5f\x6e\x6f\164\137\x72\145\x6d\x6f\166\x65\x5f\145\x78\151\x73\x74\151\x6e\x67\x5f\x75\x73\145\x72"] = isset($_POST["\144\x6f\137\156\x6f\164\x5f\162\x65\155\157\166\145\x5f\145\x78\151\163\x74\x69\156\x67\x5f\x75\163\x65\x72"]) ? sanitize_text_field(wp_unslash($_POST["\x64\157\137\156\157\x74\x5f\162\145\x6d\x6f\x76\145\x5f\145\170\x69\x73\x74\x69\x6e\147\137\x75\x73\145\x72"])) : 0;
        $k0["\155\157\137\x73\x75\x62\163\x69\164\x65\137\x72\157\x6c\x65\x5f\x6d\141\160\160\x69\156\147"][$blog_id]["\x65\x78\164\x72\x61\x63\x74\137\x65\x6d\141\x69\154\x5f\x64\157\x6d\141\151\x6e\137\146\157\162\137\x72\x6f\x6c\145\155\x61\160\x70\151\x6e\x67"] = isset($_POST["\145\170\x74\x72\x61\x63\164\x5f\145\x6d\x61\151\154\x5f\144\157\155\x61\151\x6e\x5f\146\x6f\162\137\162\157\x6c\x65\x6d\141\x70\160\151\x6e\x67"]) ? sanitize_text_field(wp_unslash($_POST["\145\x78\x74\x72\141\143\x74\137\x65\x6d\x61\x69\x6c\137\x64\x6f\x6d\141\x69\x6e\137\x66\x6f\162\x5f\162\157\154\x65\x6d\141\160\160\x69\156\147"])) : 0;
        $k0["\155\x6f\x5f\163\x75\142\163\151\x74\145\137\x72\157\x6c\x65\137\x6d\x61\x70\x70\151\x6e\x67"][$blog_id]["\x5f\x6d\x61\x70\160\151\156\147\x5f\x76\x61\154\165\145\137\144\145\146\x61\x75\x6c\x74"] = isset($_POST["\155\x61\x70\160\x69\x6e\147\137\x76\141\x6c\x75\x65\x5f\x64\x65\x66\141\x75\154\x74"]) ? $_POST["\155\141\x70\160\x69\156\147\137\166\x61\x6c\165\x65\137\144\x65\146\141\165\154\164"] : 0;
        $k0["\x6d\157\137\163\x75\142\x73\x69\164\145\137\162\157\154\x65\137\x6d\141\x70\x70\x69\x6e\147"][$blog_id]["\x67\162\157\x75\160\156\141\x6d\145\x5f\141\164\x74\162\x69\142\165\164\x65"] = isset($_POST["\155\141\160\160\151\x6e\147\x5f\x67\162\157\165\x70\156\141\155\x65\137\x61\x74\164\162\151\x62\165\164\x65"]) ? trim(stripslashes($_POST["\155\141\160\160\151\x6e\147\137\147\x72\157\165\160\156\x61\x6d\x65\137\x61\x74\x74\162\x69\x62\x75\x74\145"])) : '';
        $Z3 = 100;
        $Wg = 0;
        $Jr = [];
        if (!isset($_POST["\155\x61\x70\x70\151\x6e\147\x5f\153\x65\x79\x5f"])) {
            goto t5S;
        }
        $Jr = array_map("\x73\x61\156\151\x74\x69\172\145\x5f\x74\x65\170\164\x5f\x66\x69\x65\x6c\144", wp_unslash($_POST["\x6d\141\160\x70\x69\x6e\x67\137\153\x65\171\137"]));
        t5S:
        $As = count($Jr);
        $vi = 1;
        $vf = 1;
        gGJ:
        if (!($vf <= $As)) {
            goto AKn;
        }
        if (isset($_POST["\x6d\141\160\160\151\x6e\x67\137\x6b\x65\171\x5f"][$vi])) {
            goto I16;
        }
        DSD:
        if (!($vi < 100)) {
            goto HaA;
        }
        if (!isset($_POST["\155\x61\160\x70\x69\156\x67\x5f\153\145\x79\x5f"][$vi])) {
            goto FEW;
        }
        if (!('' === $_POST["\x6d\x61\160\160\151\x6e\147\x5f\153\x65\171\x5f"][$vi]["\166\x61\x6c\x75\145"])) {
            goto J42;
        }
        $vi++;
        goto DSD;
        J42:
        $k0["\155\157\137\x73\165\x62\163\x69\164\x65\137\162\x6f\154\145\137\x6d\x61\x70\160\151\156\x67"][$blog_id]["\x5f\155\141\160\160\x69\x6e\x67\137\x6b\x65\171\137" . $vf] = sanitize_text_field(wp_unslash(isset($_POST["\x6d\x61\160\x70\x69\156\x67\137\x6b\x65\x79\137"][$vi]) ? $_POST["\x6d\x61\x70\x70\x69\x6e\x67\137\x6b\145\x79\x5f"][$vi]["\x76\x61\x6c\165\145"] : ''));
        $k0["\x6d\157\x5f\163\165\142\x73\151\164\145\137\162\x6f\x6c\145\x5f\x6d\141\x70\x70\151\156\x67"][$blog_id]["\137\x6d\141\160\160\x69\x6e\x67\137\166\x61\x6c\165\145\137" . $vf] = sanitize_text_field(wp_unslash(isset($_POST["\x6d\x61\x70\160\x69\x6e\x67\137\x6b\145\171\x5f"][$vi]) ? $_POST["\x6d\x61\x70\160\151\156\x67\137\153\x65\171\x5f"][$vi]["\x72\157\154\x65"] : ''));
        $Wg++;
        $vi++;
        goto HaA;
        FEW:
        $vi++;
        goto DSD;
        HaA:
        goto oeP;
        I16:
        if (!('' === $_POST["\x6d\141\x70\160\x69\156\147\x5f\x6b\x65\171\x5f"][$vi]["\166\141\x6c\165\145"])) {
            goto wLR;
        }
        $vi++;
        goto OnX;
        wLR:
        $k0["\x6d\x6f\137\163\165\x62\x73\151\164\145\137\162\x6f\x6c\145\x5f\x6d\141\x70\x70\x69\x6e\147"][$blog_id]["\137\x6d\141\160\160\x69\x6e\147\137\x6b\145\171\137" . $vf] = sanitize_text_field(wp_unslash(isset($_POST["\155\141\x70\160\x69\156\147\x5f\153\x65\171\137"][$vi]) ? $_POST["\x6d\x61\160\x70\x69\x6e\147\x5f\153\x65\x79\137"][$vi]["\x76\x61\154\165\145"] : ''));
        $k0["\155\157\x5f\163\x75\x62\163\x69\164\145\137\x72\157\154\145\137\155\141\160\x70\151\x6e\147"][$blog_id]["\137\x6d\141\x70\x70\x69\x6e\x67\137\x76\141\x6c\165\x65\137" . $vf] = sanitize_text_field(wp_unslash(isset($_POST["\x6d\141\160\160\151\x6e\x67\x5f\153\x65\x79\x5f"][$vi]) ? $_POST["\x6d\141\x70\160\151\156\147\137\153\x65\x79\137"][$vi]["\x72\157\154\x65"] : ''));
        $vi++;
        $Wg++;
        oeP:
        OnX:
        $vf++;
        goto gGJ;
        AKn:
        $k0["\155\x6f\x5f\163\x75\x62\x73\x69\x74\145\x5f\162\157\154\x65\x5f\x6d\141\x70\160\151\x6e\x67"][$blog_id]["\162\x6f\154\x65\x5f\x6d\x61\160\x70\151\156\x67\137\x63\157\x75\156\164"] = $Wg;
        goto HM2;
        tx1:
        $k0["\153\145\x65\160\137\145\x78\151\163\x74\151\x6e\x67\x5f\165\x73\x65\x72\x5f\162\x6f\154\145\x73"] = isset($_POST["\153\x65\x65\x70\x5f\145\170\151\163\x74\151\156\147\137\x75\163\x65\162\137\x72\157\x6c\x65\163"]) ? sanitize_text_field(wp_unslash($_POST["\x6b\x65\x65\x70\137\x65\170\x69\163\x74\151\x6e\147\137\x75\163\x65\162\137\162\x6f\154\145\163"])) : 0;
        $k0["\162\x65\163\164\x72\151\x63\164\x5f\154\157\x67\151\x6e\x5f\146\x6f\162\137\155\141\160\160\145\x64\x5f\x72\x6f\154\145\x73"] = isset($_POST["\x72\145\x73\164\162\x69\143\164\137\x6c\157\147\x69\156\137\x66\157\x72\137\155\x61\160\x70\145\144\x5f\x72\x6f\154\x65\163"]) ? sanitize_text_field(wp_unslash($_POST["\x72\145\163\x74\162\x69\x63\x74\137\x6c\x6f\147\x69\156\137\x66\157\162\137\155\x61\160\x70\x65\144\137\x72\157\154\145\x73"])) : 0;
        $k0["\x64\x6f\x5f\156\157\164\137\x72\x65\155\157\166\145\x5f\145\x78\x69\163\x74\151\156\x67\x5f\x75\163\145\x72"] = isset($_POST["\144\x6f\x5f\156\x6f\x74\137\x72\145\155\x6f\166\145\137\145\x78\151\163\x74\151\156\x67\137\165\163\x65\162"]) ? sanitize_text_field(wp_unslash($_POST["\144\x6f\x5f\x6e\x6f\x74\x5f\x72\145\x6d\157\x76\145\x5f\145\x78\x69\163\164\x69\x6e\147\x5f\165\x73\145\162"])) : 0;
        $k0["\145\170\x74\162\x61\143\x74\137\x65\x6d\141\x69\x6c\137\x64\x6f\155\x61\x69\156\137\146\x6f\x72\137\x72\x6f\x6c\145\x6d\x61\160\x70\151\x6e\147"] = isset($_POST["\x65\170\x74\162\x61\143\164\x5f\145\155\141\x69\x6c\137\x64\157\155\141\151\x6e\137\x66\x6f\x72\x5f\162\x6f\x6c\x65\x6d\141\x70\x70\x69\x6e\147"]) ? sanitize_text_field(wp_unslash($_POST["\145\170\x74\162\x61\x63\164\x5f\x65\x6d\x61\151\x6c\x5f\x64\157\x6d\x61\151\156\137\146\x6f\162\137\162\157\154\x65\155\x61\160\x70\x69\156\x67"])) : 0;
        $k0["\147\162\x6f\x75\160\x6e\x61\x6d\145\x5f\141\x74\164\x72\x69\142\165\x74\x65"] = isset($_POST["\155\141\x70\x70\x69\156\147\137\x67\162\157\165\160\x6e\x61\x6d\x65\137\x61\164\x74\x72\x69\x62\165\164\x65"]) ? trim(stripslashes($_POST["\155\141\160\160\x69\156\147\137\x67\x72\157\x75\160\x6e\x61\x6d\145\x5f\141\164\x74\x72\x69\x62\x75\x74\145"])) : '';
        $k0["\x5f\155\141\160\x70\151\x6e\147\137\166\141\x6c\x75\x65\x5f\144\x65\x66\141\x75\154\164"] = isset($_POST["\155\x61\160\160\151\156\x67\x5f\x76\141\x6c\x75\x65\137\144\x65\x66\x61\x75\x6c\164"]) ? $_POST["\155\x61\160\160\151\x6e\x67\x5f\x76\141\154\165\145\137\x64\145\x66\141\165\154\x74"] : 0;
        $Z3 = 100;
        $Wg = 0;
        $Jr = [];
        if (!isset($_POST["\x6d\x61\160\x70\x69\x6e\147\x5f\153\145\171\137"])) {
            goto fhN;
        }
        $Jr = array_map("\163\x61\156\x69\164\x69\172\x65\137\164\145\x78\x74\137\x66\x69\145\x6c\144", wp_unslash($_POST["\x6d\x61\x70\x70\151\x6e\147\137\153\x65\x79\x5f"]));
        fhN:
        $As = count($Jr);
        $vi = 1;
        $vf = 1;
        BQ5:
        if (!($vf <= $As)) {
            goto HgZ;
        }
        if (isset($_POST["\x6d\x61\160\x70\151\156\147\137\x6b\x65\x79\x5f"][$vi])) {
            goto boJ;
        }
        vJb:
        if (!($vi < 100)) {
            goto ENf;
        }
        if (!isset($_POST["\155\x61\160\160\x69\x6e\147\137\x6b\x65\x79\137"][$vi])) {
            goto BvO;
        }
        if (!('' === $_POST["\x6d\x61\160\x70\151\156\x67\137\153\x65\171\137"][$vi]["\x76\141\154\165\x65"])) {
            goto tdV;
        }
        $vi++;
        goto vJb;
        tdV:
        $k0["\137\x6d\141\x70\160\x69\x6e\x67\137\153\x65\x79\137" . $vf] = sanitize_text_field(wp_unslash(isset($_POST["\155\x61\160\x70\x69\156\147\137\x6b\x65\171\137"][$vi]) ? $_POST["\155\x61\160\160\x69\x6e\x67\137\x6b\145\x79\137"][$vi]["\166\141\154\x75\145"] : ''));
        $k0["\x5f\x6d\141\x70\x70\x69\156\x67\137\166\141\x6c\165\145\x5f" . $vf] = sanitize_text_field(wp_unslash(isset($_POST["\x6d\x61\x70\x70\151\x6e\147\x5f\153\145\171\x5f"][$vi]) ? $_POST["\x6d\141\160\x70\x69\156\147\x5f\153\145\x79\x5f"][$vi]["\162\157\154\x65"] : ''));
        $Wg++;
        $vi++;
        goto ENf;
        BvO:
        $vi++;
        goto vJb;
        ENf:
        goto Mso;
        boJ:
        if (!('' === $_POST["\155\x61\x70\160\151\156\147\137\153\145\171\x5f"][$vi]["\x76\x61\154\x75\145"])) {
            goto zvK;
        }
        $vi++;
        goto utn;
        zvK:
        $k0["\x5f\155\x61\x70\x70\x69\156\x67\137\153\x65\171\137" . $vf] = sanitize_text_field(wp_unslash(isset($_POST["\x6d\x61\160\160\x69\x6e\x67\x5f\x6b\x65\171\137"][$vi]) ? $_POST["\155\x61\160\160\x69\156\x67\137\x6b\145\x79\137"][$vi]["\x76\141\x6c\x75\x65"] : ''));
        $k0["\x5f\x6d\x61\160\x70\x69\156\147\137\x76\141\x6c\165\x65\137" . $vf] = sanitize_text_field(wp_unslash(isset($_POST["\x6d\x61\160\160\x69\x6e\x67\x5f\153\x65\x79\x5f"][$vi]) ? $_POST["\155\x61\160\160\x69\x6e\147\137\x6b\145\171\137"][$vi]["\x72\157\154\x65"] : ''));
        $vi++;
        $Wg++;
        Mso:
        utn:
        $vf++;
        goto BQ5;
        HgZ:
        $k0["\x72\x6f\x6c\145\137\x6d\x61\x70\x70\x69\156\147\x5f\x63\x6f\x75\x6e\164"] = $Wg;
        HM2:
        $mj = $UY->set_app_by_name($aV, $k0);
        if (!$mj) {
            goto Ewo;
        }
        $UY->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\131\157\165\162\x20\163\x65\x74\164\x69\156\147\x73\40\141\162\145\40\x73\x61\x76\145\144\40\163\165\143\143\x65\163\163\x66\165\x6c\x6c\x79\x2e");
        $UY->mo_oauth_show_success_message();
        goto YP1;
        Ewo:
        $UY->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\124\150\145\162\145\x20\x77\x61\163\x20\x61\156\40\x65\x72\162\x6f\x72\40\x73\x61\x76\151\156\147\40\x73\x65\164\x74\x69\x6e\x67\x73\x2e");
        $UY->mo_oauth_show_error_message();
        YP1:
        Brt:
        IrD:
        Kqv:
    }
}
