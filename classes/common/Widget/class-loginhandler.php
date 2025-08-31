<?php


namespace MoOauthClient;

use MoOauthClient\Base\InstanceHelper;
use MoOauthClient\MO_Custom_OAuth1;
use MoOauthClient\OauthHandler;
use MoOauthClient\StorageManager;
use MoOauthClient\OAuthHandler\PremiumApplications\NeonCRM;
use MoOauthClient\OAuthHandler\PremiumApplications\iMIS;
class LoginHandler
{
    public $oauth_handler;
    public function __construct()
    {
        $this->oauth_handler = new OauthHandler();
        add_action("\x69\156\x69\164", array($this, "\155\x6f\x5f\x6f\x61\165\164\150\137\x64\x65\143\151\x64\145\137\x66\x6c\x6f\167"));
        add_action("\155\157\137\157\x61\x75\x74\150\137\143\x6c\x69\x65\x6e\164\x5f\164\x69\x67\x68\164\x5f\x6c\x6f\x67\x69\156\137\x69\x6e\164\x65\162\x6e\x61\154", array($this, "\x68\141\156\x64\x6c\x65\x5f\163\x73\157"), 10, 4);
    }
    public function mo_oauth_decide_flow()
    {
        global $UY;
        if (!(isset($_REQUEST[\MoOAuthConstants::OPTION]) && "\x74\x65\x73\164\141\x74\164\162\x6d\x61\x70\160\151\x6e\147\143\x6f\156\146\151\x67" === $_REQUEST[\MoOAuthConstants::OPTION])) {
            goto Gz;
        }
        $wX = isset($_REQUEST["\x61\160\160"]) ? sanitize_text_field(wp_unslash($_REQUEST["\x61\160\x70"])) : '';
        wp_safe_redirect(site_url() . "\77\x6f\160\164\151\157\x6e\x3d\x6f\141\165\164\x68\x72\x65\x64\x69\x72\145\143\x74\x26\x61\160\160\x5f\156\141\x6d\145\75" . rawurlencode($wX) . "\46\164\x65\x73\x74\x3d\x74\162\x75\145");
        exit;
        Gz:
        if (!(current_user_can("\x61\x64\x6d\x69\x6e\151\163\164\162\141\x74\157\x72") && isset($_GET["\x61\x63\164\x69\157\x6e"]) && $_GET["\141\x63\164\151\157\156"] === "\141\143\164\151\166\x61\164\145" || isset($_GET["\160\154\x75\147\x69\x6e"]) && $_GET["\160\154\165\x67\151\156"] === "\x6c\x65\x61\x72\156\144\141\163\x68\55\150\x75\142\x2f\154\x65\x61\162\156\144\141\x73\150\55\150\165\x62\56\160\x68\x70")) {
            goto br;
        }
        return;
        br:
        $this->mo_oauth_login_validate();
    }
    public function mo_oauth_login_validate()
    {
        global $UY;
        $gL = $UY->get_plugin_config()->get_current_config();
        $mj = true;
        $mj = $UY->mo_oauth_aemoutcrahsaphtn() == "\x65\156\141\x62\x6c\145\x64" ? false : true;
        $CW = new StorageManager();
        if (!(isset($_REQUEST[\MoOAuthConstants::OPTION]) && !is_array($_REQUEST["\157\160\164\x69\157\x6e"]) && strpos(sanitize_text_field(wp_unslash($_REQUEST[\MoOAuthConstants::OPTION])), "\x6f\x61\x75\x74\150\x72\145\x64\151\162\x65\x63\164") !== false)) {
            goto s6;
        }
        if ($mj) {
            goto pd;
        }
        wp_safe_redirect(site_url() . "\x2f\167\x70\x2d\x61\144\x6d\x69\156");
        exit;
        pd:
        if (isset($_REQUEST["\x6d\x6f\137\x6c\157\x67\151\x6e\137\x70\157\x70\165\160"])) {
            goto aH;
        }
        if (!(isset($_REQUEST["\162\x65\x73\x6f\165\162\x63\145"]) && !empty($_REQUEST["\162\x65\163\157\165\x72\x63\145"]))) {
            goto Hu;
        }
        if (!empty($_REQUEST["\162\145\163\157\x75\162\143\x65"])) {
            goto EB;
        }
        $UY->handle_error("\x54\150\145\40\162\145\163\160\157\x6e\163\145\40\146\x72\x6f\x6d\40\165\x73\145\x72\x69\x6e\146\157\40\x77\141\163\x20\145\x6d\x70\x74\x79\x2e");
        MO_Oauth_Debug::mo_oauth_log("\x54\150\145\x20\162\x65\163\160\x6f\156\x73\145\40\146\162\157\155\40\x75\x73\x65\162\151\156\146\x6f\40\x77\141\163\x20\x65\x6d\x70\164\171\56");
        wp_die(wp_kses("\x54\x68\145\40\x72\145\x73\160\157\156\x73\x65\x20\x66\x72\157\155\x20\165\x73\x65\162\x69\x6e\146\x6f\x20\167\141\x73\x20\x65\x6d\160\x74\171\56", \mo_oauth_get_valid_html()));
        EB:
        $CW = new StorageManager(isset($_REQUEST["\x72\145\163\x6f\x75\162\143\145"]) ? sanitize_text_field(wp_unslash(urldecode($_REQUEST["\162\145\x73\157\x75\x72\x63\145"]))) : '');
        $vw = $CW->get_value("\x72\x65\163\157\x75\x72\143\x65");
        $FX = $CW->get_value("\x61\160\x70\156\x61\155\x65");
        $qi = $CW->get_value("\x72\145\x64\151\x72\x65\143\x74\137\x75\x72\x69");
        $uX = $CW->get_value("\x61\x63\x63\x65\163\x73\137\164\157\153\x65\156");
        $k0 = $UY->get_app_by_name($FX)->get_app_config();
        $xd = isset($_REQUEST["\x74\145\163\x74"]) && !empty($_REQUEST["\x74\145\163\x74"]);
        if (!($xd && '' !== $xd)) {
            goto rU;
        }
        $this->handle_group_test_conf($vw, $k0, $uX, false, $xd);
        exit;
        rU:
        $CW->remove_key("\162\x65\x73\157\165\x72\x63\145");
        $CW->add_replace_entry("\160\157\x70\165\x70", "\151\x67\156\x6f\162\x65");
        if (!has_filter("\x77\x6f\x6f\x63\157\155\155\145\162\143\x65\137\x63\150\145\x63\x6b\x6f\x75\x74\x5f\x67\145\164\x5f\166\141\x6c\x75\x65")) {
            goto Bo;
        }
        $vw["\x61\x70\160\156\x61\x6d\x65"] = $FX;
        Bo:
        do_action("\x6d\x6f\137\141\x62\162\x5f\146\x69\154\x74\145\162\137\154\157\147\x69\156", $vw);
        $this->handle_sso($FX, $k0, $vw, $CW->get_state(), ["\x61\x63\x63\x65\163\x73\137\x74\157\153\145\156" => $uX]);
        Hu:
        if (isset($_REQUEST["\141\x70\160\x5f\x6e\x61\155\145"])) {
            goto Iw;
        }
        $va = "\120\x6c\145\141\x73\145\x20\143\150\145\143\x6b\x20\151\x66\40\171\x6f\165\40\x61\x72\145\x20\x73\145\156\x64\151\x6e\147\x20\x74\150\145\x20\47\x61\160\x70\x5f\156\141\155\x65\x27\40\160\x61\x72\x61\x6d\x65\164\145\x72";
        $UY->handle_error($va);
        MO_Oauth_Debug::mo_oauth_log($va);
        wp_die(wp_kses($va, \mo_oauth_get_valid_html()));
        exit;
        Iw:
        $aV = isset($_REQUEST["\x61\160\160\x5f\156\141\x6d\x65"]) && !empty($_REQUEST["\x61\x70\160\137\156\x61\x6d\x65"]) ? sanitize_text_field(wp_unslash($_REQUEST["\141\160\x70\137\156\141\155\x65"])) : '';
        if (!($aV == '')) {
            goto gQ;
        }
        $va = "\116\157\40\163\165\143\x68\x20\x61\x70\x70\x20\146\157\165\x6e\144\40\143\x6f\156\x66\x69\147\165\162\x65\144\x2e\x20\x50\154\145\141\x73\x65\40\x63\x68\145\143\x6b\x20\x69\x66\x20\171\x6f\x75\40\141\x72\145\x20\163\145\156\x64\x69\x6e\x67\40\164\150\145\40\143\x6f\162\162\x65\143\x74\40\x61\160\160\x5f\156\141\155\145";
        MO_Oauth_Debug::mo_oauth_log($va);
        $UY->handle_error($va);
        wp_die(wp_kses($va, \mo_oauth_get_valid_html()));
        exit;
        gQ:
        $mI = $UY->mo_oauth_client_get_option("\155\157\137\x6f\141\165\x74\150\137\x61\160\x70\x73\x5f\x6c\x69\163\x74");
        if (is_array($mI) && isset($mI[$aV])) {
            goto Z2;
        }
        $va = "\x4e\x6f\40\163\x75\143\150\x20\141\x70\x70\x20\x66\157\x75\156\x64\x20\143\x6f\x6e\146\x69\x67\x75\x72\x65\144\x2e\x20\x50\154\x65\141\163\145\x20\x63\x68\x65\x63\x6b\x20\x69\146\x20\x79\157\x75\40\x61\x72\x65\x20\x73\145\x6e\144\151\156\147\x20\x74\150\145\x20\143\157\x72\162\x65\x63\x74\x20\x61\x70\160\137\156\141\x6d\x65";
        MO_Oauth_Debug::mo_oauth_log($va);
        $UY->handle_error($va);
        wp_die(wp_kses($va, \mo_oauth_get_valid_html()));
        exit;
        Z2:
        $ZN = "\57\57" . $_SERVER["\110\124\x54\x50\137\x48\x4f\123\x54"] . $_SERVER["\122\105\x51\125\x45\x53\124\x5f\x55\x52\111"];
        $ZN = strtok($ZN, "\77");
        $eu = isset($_REQUEST["\162\x65\x64\151\162\x65\143\x74\137\165\x72\154"]) ? sanitize_text_field(wp_unslash(urldecode($_REQUEST["\x72\145\x64\151\162\145\143\x74\x5f\x75\x72\x6c"]))) : $ZN;
        $xd = isset($_REQUEST["\164\x65\x73\x74"]) ? sanitize_text_field(wp_unslash(urldecode($_REQUEST["\164\145\x73\x74"]))) : false;
        $cj = isset($_REQUEST["\162\145\x73\x74\162\151\143\164\162\145\x64\151\x72\x65\143\x74"]) ? sanitize_text_field(wp_unslash(urldecode($_REQUEST["\x72\145\163\x74\162\x69\x63\x74\x72\145\144\151\162\145\x63\164"]))) : false;
        $pJ = $UY->get_app_by_name($aV);
        $iL = $pJ->get_app_config("\147\162\x61\x6e\164\137\164\171\x70\145");
        if (!is_multisite()) {
            goto HT;
        }
        $blog_id = get_current_blog_id();
        $jd = $UY->mo_oauth_client_get_option("\x6d\x6f\137\x6f\x61\x75\164\150\x5f\143\x33\x56\151\x63\62\x6c\x30\132\x58\x4e\172\132\x57\x78\x6c\x59\x33\122\154\132\101");
        $He = array();
        if (!isset($jd)) {
            goto YO;
        }
        $He = json_decode($UY->mooauthdecrypt($jd), true);
        YO:
        $lt = false;
        $Ec = $UY->mo_oauth_client_get_option("\155\x6f\137\157\141\x75\x74\150\137\151\163\x4d\165\x6c\x74\x69\123\151\x74\145\x50\x6c\x75\147\151\x6e\122\x65\x71\x75\x65\163\164\x65\x64");
        if (!(is_array($He) && in_array($blog_id, $He))) {
            goto dV;
        }
        $lt = true;
        dV:
        if (!(is_multisite() && $Ec && ($Ec && !$lt) && !$xd && $UY->mo_oauth_client_get_option("\x6e\157\117\146\x53\165\x62\x53\x69\x74\x65\x73") < 1000)) {
            goto vn;
        }
        $UY->handle_error("\x4c\157\147\x69\156\40\151\163\x20\x64\x69\x73\141\142\x6c\x65\x64\40\x66\157\162\x20\x74\150\151\163\40\x73\x69\164\x65\x2e\40\x50\154\145\141\163\x65\x20\143\x6f\x6e\164\141\143\164\40\x79\157\165\x72\x20\x61\144\155\151\x6e\151\x73\164\x72\x61\164\157\162\x2e");
        MO_Oauth_Debug::mo_oauth_log("\114\157\x67\151\x6e\40\151\x73\x20\x64\151\x73\x61\x62\154\x65\144\x20\x66\157\162\40\x74\x68\x69\163\x20\163\151\x74\145\x2e\x20\120\x6c\145\141\x73\x65\40\143\x6f\x6e\164\141\143\x74\x20\x79\157\x75\162\x20\141\144\x6d\151\x6e\x69\x73\164\x72\x61\164\x6f\x72\56");
        wp_die("\114\x6f\147\151\156\x20\151\163\40\x64\x69\163\x61\142\x6c\145\x64\x20\x66\157\x72\x20\x74\x68\151\163\40\x73\151\164\x65\x2e\40\x50\x6c\145\141\163\145\x20\x63\x6f\x6e\x74\x61\x63\164\40\171\157\165\x72\40\x61\x64\x6d\151\x6e\151\163\164\162\x61\x74\157\162\56");
        vn:
        $CW->add_replace_entry("\x62\x6c\x6f\147\137\151\144", $blog_id);
        HT:
        MO_Oauth_Debug::mo_oauth_log("\x47\162\141\156\164\72\40" . $iL);
        if ($iL && "\120\x61\x73\x73\167\157\162\144\x20\107\x72\141\156\x74" === $iL) {
            goto KE;
        }
        if (!($iL && "\103\x6c\x69\x65\156\x74\x20\x43\x72\145\x64\145\x6e\164\151\x61\x6c\163\40\107\x72\x61\x6e\164" === $iL)) {
            goto Mw;
        }
        do_action("\x6d\x6f\x5f\x6f\141\165\x74\x68\137\143\154\151\145\x6e\164\137\143\162\145\x64\x65\156\164\151\141\x6c\163\137\x67\x72\141\156\x74\x5f\x69\156\151\164\151\141\x74\145", $aV, $xd);
        exit;
        Mw:
        goto Z4;
        KE:
        do_action("\160\167\x64\137\x65\x73\x73\145\156\164\x69\141\154\x73\x5f\151\156\x74\x65\x72\x6e\141\154");
        do_action("\x6d\157\x5f\x6f\141\165\x74\150\137\143\154\x69\145\156\x74\137\141\x64\x64\x5f\x70\x77\x64\x5f\152\x73");
        echo "\x9\x9\x9\x9\74\x73\143\162\x69\x70\x74\x3e\xa\x9\x9\11\x9\11\166\x61\x72\x20\x6d\157\137\x6f\x61\x75\x74\150\x5f\141\x70\160\x5f\x6e\x61\155\145\40\x3d\x20\42";
        echo wp_kses($aV, \mo_oauth_get_valid_html());
        echo "\42\x3b\xa\11\11\11\11\11\x64\157\143\165\x6d\x65\156\164\x2e\x61\x64\144\105\x76\x65\156\x74\114\151\163\164\x65\x6e\x65\162\x28\x27\x44\x4f\115\103\157\156\164\145\156\164\114\x6f\x61\x64\145\x64\x27\54\x20\146\x75\x6e\x63\164\x69\157\156\50\x29\40\173\xa\11\11\x9\11\x9\x9";
        if ($xd) {
            goto nw;
        }
        echo "\11\x9\x9\x9\x9\x9\x9\155\157\117\x41\165\x74\x68\x4c\x6f\x67\151\x6e\x50\167\x64\x28\155\x6f\x5f\x6f\141\165\164\x68\x5f\x61\160\x70\137\x6e\x61\155\145\x2c\x20\x66\141\154\163\145\x2c\x20\x27";
        echo esc_url($eu);
        echo "\x27\51\73\xa\11\x9\x9\11\11\11";
        goto Ux;
        nw:
        echo "\x9\11\11\11\11\11\11\x6d\x6f\x4f\x41\x75\164\150\114\x6f\147\x69\x6e\120\167\144\50\x6d\x6f\137\x6f\141\165\164\x68\137\x61\x70\160\137\x6e\141\155\x65\54\x20\164\x72\x75\x65\x2c\x20\47";
        echo esc_url($eu);
        echo "\x27\x29\73\xa\11\x9\11\11\11\x9";
        Ux:
        echo "\x9\x9\11\x9\11\x7d\54\x20\x66\x61\154\163\x65\51\73\12\11\x9\x9\x9\74\57\x73\x63\162\151\x70\164\76\12\11\11\11\x9";
        exit;
        Z4:
        if (!($pJ->get_app_config("\x61\x70\160\111\x64") === "\164\167\151\164\x74\145\x72" || $pJ->get_app_config("\141\160\160\x49\x64") === "\x6f\x61\x75\164\x68\x31")) {
            goto VA;
        }
        MO_Oauth_Debug::mo_oauth_log("\117\x61\165\164\150\x31\x20\x66\154\x6f\167");
        $xd = isset($_REQUEST["\164\145\x73\x74"]) && !empty($_REQUEST["\x74\145\x73\164"]);
        if (!($xd && '' !== $xd)) {
            goto lz;
        }
        setcookie("\157\141\x75\x74\x68\61\137\164\x65\163\164", "\x31", time() + 20);
        lz:
        setcookie("\157\141\165\164\150\x31\x61\x70\x70\x6e\x61\155\145", $aV, time() + 60);
        $_COOKIE["\157\141\x75\x74\150\61\x61\x70\160\x6e\141\x6d\145"] = $aV;
        MO_Custom_OAuth1::mo_oauth1_auth_request($aV);
        exit;
        VA:
        $nV = md5(rand(0, 15));
        $CW->add_replace_entry("\141\x70\x70\156\x61\x6d\145", $aV);
        $CW->add_replace_entry("\x72\x65\144\x69\162\145\x63\164\137\x75\x72\x69", $eu);
        $CW->add_replace_entry("\164\145\x73\164\x5f\143\157\x6e\146\x69\x67", $xd);
        $CW->add_replace_entry("\x72\145\163\164\162\x69\x63\x74\162\145\x64\151\162\145\x63\164", $cj);
        $CW->add_replace_entry("\163\164\141\x74\x65\x5f\156\x6f\156\143\x65", $nV);
        $CW = apply_filters("\x6d\x6f\137\157\x61\165\x74\150\x5f\x73\x65\x74\137\x63\165\x73\x74\x6f\x6d\x5f\x73\164\x6f\x72\x61\x67\x65", $CW);
        $Va = $CW->get_state();
        $Va = apply_filters("\x73\164\x61\x74\x65\137\x69\x6e\x74\145\x72\156\141\154", $Va);
        $Sf = $pJ->get_app_config("\141\x75\x74\150\157\x72\x69\172\x65\x75\162\x6c");
        $UY->mo_oauth_client_update_option("\155\157\137\x73\150\x6f\x72\x74\x63\x6f\144\x65\137\162\145\144\x69\x72\145\x63\x74\151\157\x6e", $eu);
        if (!($pJ->get_app_config("\x73\145\156\x64\137\163\164\x61\164\x65") === false || $pJ->get_app_config("\x73\145\x6e\144\x5f\163\x74\x61\x74\x65") === '')) {
            goto Y_;
        }
        $pJ->update_app_config("\x73\x65\156\x64\x5f\x73\164\x61\x74\145", 1);
        $UY->set_app_by_name($aV, $pJ->get_app_config('', false));
        Y_:
        if ($pJ->get_app_config("\163\145\x6e\144\x5f\163\x74\141\x74\x65")) {
            goto bx;
        }
        setcookie("\163\164\141\x74\x65\x5f\x70\x61\x72\141\155", $Va, time() + 300);
        bx:
        $KR = $pJ->get_app_config("\x70\153\143\145\x5f\146\x6c\157\x77");
        $qi = $pJ->get_app_config("\x72\145\x64\x69\162\145\x63\x74\137\165\162\x69");
        $Pp = urlencode($pJ->get_app_config("\x63\154\x69\145\156\164\x5f\x69\144"));
        $qi = empty($qi) ? \site_url() : $qi;
        if ($KR && 1 === $KR) {
            goto wB;
        }
        $zU = $pJ->get_app_config("\x73\145\x6e\144\137\163\x74\x61\164\x65") ? "\46\x73\164\x61\164\145\x3d" . $Va : '';
        if ($pJ->get_app_config("\x73\145\x6e\x64\x5f\x73\x74\x61\x74\x65")) {
            goto YW;
        }
        setcookie("\163\x74\x61\x74\x65\137\160\141\162\141\x6d", $Va, time() + 300);
        MO_Oauth_Debug::mo_oauth_log("\x73\x74\141\164\145\40\160\x61\x72\x61\155\x65\164\x65\x72\x20\x6e\x6f\x74\x20\x73\145\x6e\x74");
        goto UC;
        YW:
        MO_Oauth_Debug::mo_oauth_log("\x73\x74\x61\x74\x65\x20\160\x61\162\141\x6d\145\164\145\162\40\163\145\156\164");
        UC:
        if (strpos($Sf, "\x3f") !== false) {
            goto mU;
        }
        $Sf = $Sf . "\x3f\x63\154\x69\x65\x6e\x74\137\151\x64\x3d" . $Pp . "\x26\163\x63\157\160\145\75" . $pJ->get_app_config("\x73\x63\157\160\145") . "\x26\x72\x65\x64\151\162\145\x63\164\137\x75\x72\x69\x3d" . urlencode($qi) . "\46\162\x65\x73\x70\157\156\163\145\x5f\164\171\160\x65\x3d\143\157\x64\x65" . $zU;
        goto xc;
        mU:
        $Sf = $Sf . "\46\143\154\151\145\x6e\x74\x5f\x69\x64\75" . $Pp . "\x26\x73\x63\x6f\160\145\75" . $pJ->get_app_config("\163\x63\157\160\145") . "\x26\x72\145\144\151\162\x65\143\x74\137\165\x72\x69\75" . urlencode($qi) . "\x26\162\145\163\x70\x6f\x6e\x73\145\x5f\x74\x79\160\x65\x3d\x63\x6f\x64\145" . $zU;
        xc:
        goto Gy;
        wB:
        MO_Oauth_Debug::mo_oauth_log("\120\113\x43\105\40\x66\x6c\157\167");
        $KA = bin2hex(openssl_random_pseudo_bytes(32));
        $av = $UY->base64url_encode(pack("\x48\52", $KA));
        $OW = $UY->base64url_encode(pack("\110\52", hash("\x73\150\x61\62\x35\66", $av)));
        $CW->add_replace_entry("\143\x6f\x64\145\x5f\166\145\x72\x69\146\x69\145\162", $av);
        $Va = $CW->get_state();
        $zU = $pJ->get_app_config("\163\145\x6e\x64\x5f\x73\164\141\164\145") ? "\x26\163\x74\x61\x74\x65\75" . $Va : '';
        if ($pJ->get_app_config("\x73\x65\x6e\144\x5f\x73\164\141\x74\x65")) {
            goto xE;
        }
        MO_Oauth_Debug::mo_oauth_log("\163\164\141\164\x65\40\160\141\x72\141\155\x65\164\145\x72\40\x6e\157\x74\40\163\145\x6e\x74");
        goto OB;
        xE:
        MO_Oauth_Debug::mo_oauth_log("\163\164\x61\x74\145\x20\x70\141\162\141\155\145\164\x65\162\40\163\145\156\x74");
        OB:
        if (strpos($Sf, "\77") !== false) {
            goto ZR;
        }
        $Sf = $Sf . "\77\143\x6c\151\x65\x6e\x74\x5f\151\x64\75" . $Pp . "\46\x73\143\x6f\160\145\x3d" . $pJ->get_app_config("\x73\x63\157\x70\145") . "\x26\x72\145\x64\151\162\145\x63\x74\x5f\x75\x72\151\75" . urlencode($qi) . "\x26\x72\x65\x73\160\157\156\163\145\137\164\171\x70\x65\x3d\x63\x6f\144\145" . $zU . "\46\143\x6f\x64\145\x5f\x63\150\x61\154\x6c\x65\156\147\x65\75" . $OW . "\x26\x63\157\144\x65\137\143\150\141\x6c\154\145\156\147\x65\x5f\x6d\x65\x74\x68\157\x64\75\x53\62\65\x36";
        goto AV;
        ZR:
        $Sf = $Sf . "\x26\143\x6c\x69\x65\x6e\164\137\x69\x64\x3d" . $Pp . "\46\163\x63\157\160\x65\x3d" . $pJ->get_app_config("\163\x63\157\x70\x65") . "\x26\162\145\x64\x69\x72\145\143\164\x5f\165\162\151\75" . urlencode($qi) . "\x26\162\145\x73\160\157\x6e\x73\x65\x5f\164\171\160\145\75\143\x6f\144\145" . $zU . "\46\x63\x6f\x64\145\x5f\143\x68\x61\x6c\x6c\145\x6e\x67\x65\x3d" . $OW . "\46\143\x6f\144\x65\137\143\x68\x61\x6c\x6c\145\156\x67\145\x5f\155\x65\164\150\x6f\x64\x3d\123\62\x35\66";
        AV:
        Gy:
        if (!(null !== $pJ->get_app_config("\163\x65\x6e\x64\137\x6e\x6f\156\x63\145") && $pJ->get_app_config("\x73\145\x6e\x64\x5f\x6e\157\x6e\x63\145"))) {
            goto BE;
        }
        $yT = md5(rand());
        $UY->set_transient("\x6d\x6f\137\x6f\x61\165\164\150\x5f\x6e\157\156\143\145\137" . $yT, $yT, 120);
        $Sf = $Sf . "\x26\x6e\x6f\156\x63\x65\75" . $yT;
        MO_Oauth_Debug::mo_oauth_log("\x6e\157\156\x63\x65\40\x70\141\x72\x61\155\x65\x74\145\x72\x20\163\145\156\164");
        BE:
        if (!(strpos($Sf, "\x61\x70\x70\x6c\x65") !== false)) {
            goto oh;
        }
        $Sf = $Sf . "\x26\x72\x65\x73\x70\x6f\x6e\x73\x65\137\x6d\157\144\145\75\146\157\162\155\x5f\160\x6f\163\x74";
        oh:
        if (!(isset($_SERVER["\122\x45\x51\125\105\123\124\x5f\125\122\x49"]) and strpos($_SERVER["\122\x45\121\125\x45\123\124\137\x55\x52\111"], "\155\157\x6f\x69\144\143\143\141\154\x6c\142\x61\x63\153") !== false)) {
            goto fX;
        }
        if (!($pJ->get_app_config("\x61\160\160\x49\144") == "\x56\145\x6e\x64\141\163\164\141" && isset($_REQUEST["\141\143\x63\x6f\x75\156\164\137\x69\x64"]))) {
            goto ah;
        }
        $Sf .= "\46\x61\x63\143\x6f\x75\156\x74\137\x69\x64\75" . $_REQUEST["\x61\143\x63\157\x75\x6e\164\137\x69\144"];
        ah:
        fX:
        $Sf = apply_filters("\155\157\x5f\x61\165\x74\150\x5f\165\162\154\137\151\x6e\x74\145\x72\x6e\141\154", $Sf, $aV);
        MO_Oauth_Debug::mo_oauth_log("\x41\x75\x74\x68\x6f\x72\x69\x7a\141\x69\x6f\x6e\x20\105\x6e\x64\x70\157\x69\156\164\x20\x3d\x3e\40" . $Sf);
        header("\114\x6f\143\x61\164\x69\157\156\x3a\40" . $Sf);
        exit;
        aH:
        s6:
        if (isset($_GET["\x65\162\x72\x6f\x72\x5f\x64\145\x73\x63\162\151\x70\x74\x69\157\156"])) {
            goto N9;
        }
        if (!isset($_GET["\145\x72\162\x6f\162"])) {
            goto tY;
        }
        if (!empty($_GET["\145\x72\162\157\x72"])) {
            goto qJ;
        }
        MO_Oauth_Debug::mo_oauth_log("\122\145\143\x65\151\166\145\144\54\40\x45\x6d\x70\164\x79\x20\105\162\x72\157\x72\40\146\162\x6f\155\40\101\165\164\x68\157\162\x69\x7a\145\x20\x45\156\144\160\x6f\x69\x6e\164");
        return;
        qJ:
        do_action("\x6d\x6f\137\162\x65\144\151\162\145\143\164\x5f\x74\157\x5f\x63\165\163\x74\x6f\155\137\145\162\162\x6f\162\x5f\160\141\147\145");
        $kC = "\x45\x72\x72\157\162\x20\146\x72\x6f\x6d\x20\x41\x75\x74\150\157\162\151\172\145\40\105\x6e\x64\x70\x6f\151\x6e\164\72\40" . sanitize_text_field(wp_unslash($_GET["\x65\x72\162\157\x72"]));
        MO_Oauth_Debug::mo_oauth_log($kC);
        $UY->handle_error($kC);
        wp_die($kC);
        tY:
        goto wF;
        N9:
        if (!(strpos($_GET["\x73\164\141\164\x65"], "\144\157\153\x61\156\x2d\163\x74\162\x69\x70\145\55\143\x6f\x6e\156\x65\x63\164") !== false)) {
            goto y3;
        }
        return;
        y3:
        do_action("\155\157\137\162\145\144\x69\x72\145\x63\x74\137\164\x6f\x5f\143\x75\163\164\x6f\x6d\137\x65\162\x72\x6f\x72\x5f\x70\141\147\145");
        $kY = "\105\162\x72\157\x72\x20\144\x65\x73\143\x72\x69\160\x74\x69\157\156\x20\146\x72\157\155\40\101\165\164\150\157\162\x69\x7a\x65\x20\x45\156\x64\x70\157\x69\156\x74\x3a\x20" . sanitize_text_field($_GET["\x65\162\162\x6f\x72\x5f\x64\x65\x73\x63\162\151\160\164\x69\x6f\156"]);
        MO_Oauth_Debug::mo_oauth_log($kY);
        $UY->handle_error($kY);
        wp_die($kY);
        wF:
        if (!(strpos($_SERVER["\122\x45\x51\x55\x45\x53\x54\137\125\122\111"], "\157\x70\x65\x6e\x69\144\143\x61\x6c\x6c\142\x61\143\153") !== false || strpos($_SERVER["\x52\105\x51\125\105\x53\x54\x5f\125\x52\x49"], "\157\x61\x75\164\x68\137\x74\x6f\x6b\145\156") !== false && strpos($_SERVER["\122\x45\x51\x55\105\x53\124\x5f\x55\x52\111"], "\157\141\x75\164\150\x5f\166\145\x72\151\x66\151\x65\162"))) {
            goto WF;
        }
        MO_Oauth_Debug::mo_oauth_log("\x4f\x61\165\x74\150\x31\x20\143\x61\154\x6c\x62\141\143\x6b\40\146\x6c\157\167");
        if (!empty($_COOKIE["\x6f\141\165\164\x68\61\x61\160\160\x6e\141\155\x65"])) {
            goto rk;
        }
        MO_Oauth_Debug::mo_oauth_log("\122\x65\x74\165\162\156\x69\x6e\x67\40\x66\162\157\155\x20\117\x41\165\164\150\x31");
        return;
        rk:
        MO_Oauth_Debug::mo_oauth_log("\x4f\101\165\164\x68\x31\x20\x61\160\x70\x20\x66\x6f\165\156\144");
        $aV = $_COOKIE["\x6f\x61\x75\164\x68\61\141\160\160\x6e\141\x6d\x65"];
        $vw = MO_Custom_OAuth1::mo_oidc1_get_access_token($_COOKIE["\x6f\x61\x75\x74\150\x31\141\160\160\x6e\x61\155\x65"]);
        $OI = apply_filters("\x6d\157\x5f\164\x72\x5f\141\x66\x74\x65\x72\x5f\x70\162\157\x66\x69\154\145\x5f\151\x6e\146\x6f\137\145\170\x74\x72\x61\x63\x74\151\157\156\x5f\146\162\157\x6d\x5f\x74\157\153\x65\x6e", $vw);
        $uQ = [];
        $lU = $this->dropdownattrmapping('', $vw, $uQ);
        $UY->mo_oauth_client_update_option("\x6d\x6f\x5f\157\x61\165\164\150\137\141\164\164\x72\x5f\156\141\155\145\x5f\x6c\151\163\x74" . $aV, $lU);
        $UY->update_test_config_result($aV, $vw);
        if (!(isset($_COOKIE["\x6f\x61\165\164\150\61\x5f\x74\x65\x73\x74"]) && $_COOKIE["\x6f\141\165\164\x68\61\x5f\x74\x65\163\x74"] == "\x31")) {
            goto Ks;
        }
        $pJ = $UY->get_app_by_name($aV);
        $OU = $pJ->get_app_config();
        $this->render_test_config_output($vw, false, $OU, $aV);
        exit;
        Ks:
        $pJ = $UY->get_app_by_name($aV);
        $Gv = $pJ->get_app_config("\165\x73\x65\x72\156\x61\x6d\x65\x5f\x61\164\x74\x72");
        $kr = isset($k0["\145\x6d\x61\x69\x6c\137\x61\164\x74\x72"]) ? $k0["\x65\x6d\x61\151\154\x5f\141\164\x74\x72"] : '';
        $sX = $UY->getnestedattribute($vw, $kr);
        $oK = $UY->getnestedattribute($vw, $Gv);
        if (!empty($oK)) {
            goto up;
        }
        MO_Oauth_Debug::mo_oauth_log("\125\163\x65\162\156\141\x6d\145\x20\x6e\157\164\x20\x72\145\143\x65\151\166\145\x64\x2e\120\154\x65\141\x73\145\40\143\x6f\156\146\x69\147\165\162\145\40\101\x74\164\x72\x69\142\x75\x74\x65\x20\115\141\x70\x70\x69\x6e\x67");
        $UY->handle_error("\x55\x73\145\162\x6e\x61\x6d\145\40\x6e\x6f\x74\40\162\145\x63\145\x69\166\145\x64\56\120\154\145\141\163\145\40\x63\x6f\156\x66\x69\x67\165\162\145\x20\x41\x74\x74\162\151\x62\x75\164\145\40\115\x61\160\x70\151\156\x67");
        wp_die("\125\163\x65\x72\156\x61\x6d\145\40\x6e\x6f\164\40\x72\145\143\145\151\x76\145\x64\56\120\154\145\141\163\145\x20\143\x6f\x6e\x66\151\x67\165\x72\x65\x20\x41\164\164\x72\x69\142\165\164\x65\40\x4d\141\160\x70\x69\156\147");
        up:
        if (!empty($sX)) {
            goto Tz;
        }
        $user = get_user_by("\154\157\147\x69\x6e", $oK);
        goto cT;
        Tz:
        $sX = $UY->getnestedattribute($vw, $kr);
        if (!(false === strpos($sX, "\100"))) {
            goto nu;
        }
        MO_Oauth_Debug::mo_oauth_log("\115\141\160\x70\x65\144\x20\x45\155\141\x69\154\40\x61\x74\164\162\151\x62\x75\164\x65\x20\144\x6f\x65\163\x20\x6e\x6f\164\x20\x63\157\x6e\x74\x61\x69\156\x20\x76\x61\154\x69\x64\x20\x65\155\141\151\154\x2e");
        $UY->handle_error("\115\141\x70\160\145\x64\x20\x45\155\141\x69\x6c\x20\x61\x74\164\162\151\x62\x75\164\x65\40\144\x6f\x65\x73\40\x6e\x6f\x74\x20\x63\157\156\164\x61\151\x6e\x20\166\x61\x6c\x69\144\40\x65\155\141\151\154\x2e");
        wp_die("\x4d\x61\x70\160\145\144\40\x45\155\141\151\154\40\x61\164\x74\162\151\x62\165\x74\145\x20\144\x6f\x65\163\40\x6e\x6f\x74\x20\x63\157\x6e\164\141\x69\x6e\40\166\141\154\151\144\x20\x65\155\141\151\154\x2e");
        nu:
        cT:
        if ($user) {
            goto Of;
        }
        $gw = 0;
        if ($UY->mo_oauth_hbca_xyake()) {
            goto Vy;
        }
        $user = $UY->mo_oauth_hjsguh_kiishuyauh878gs($sX, $oK);
        goto z1;
        Vy:
        if ($UY->mo_oauth_client_get_option("\x6d\x6f\137\157\x61\x75\164\150\137\146\x6c\x61\x67") !== true) {
            goto vJ;
        }
        $bc = base64_decode("\x50\107\122\x70\x64\x69\102\x7a\x64\x48\x6c\163\x5a\x54\x30\x6e\x64\x47\x56\x34\x64\x43\x31\x68\x62\x47\154\156\x62\x6a\x70\152\x5a\x57\x35\60\x5a\x58\x49\67\112\172\64\x38\x59\152\65\x56\x63\x32\x56\171\111\x45\106\x6a\131\62\x39\x31\x62\x6e\x51\147\x5a\x47\71\x6c\143\x79\102\165\x62\x33\121\147\132\130\x68\160\143\x33\x51\x75\x50\x43\x39\x69\120\152\x77\166\x5a\x47\154\x32\x50\152\x78\x69\x63\x6a\x34\70\143\62\61\150\x62\x47\167\x2b\x56\x47\x68\x70\143\x79\x42\62\132\x58\x4a\x7a\141\127\x39\165\111\x48\x4e\61\x63\x48\x42\166\143\x6e\x52\x7a\111\105\106\61\x64\x47\70\147\x51\x33\112\154\x59\130\x52\154\x49\106\126\x7a\x5a\x58\x49\x67\x5a\x6d\126\150\144\110\126\x79\132\123\x42\x31\x63\110\122\x76\x49\104\105\167\111\106\126\x7a\x5a\x58\x4a\x7a\114\151\102\121\x62\x47\126\x68\143\62\125\147\144\x58\x42\156\143\155\106\x6b\132\123\x42\60\142\171\x42\x30\141\107\125\147\141\x47\x6c\x6e\x61\107\x56\x79\111\x48\x5a\x6c\143\x6e\x4e\160\x62\62\x34\147\x62\x32\131\x67\144\x47\150\154\x49\110\102\x73\x64\127\x64\160\142\151\102\60\142\171\x42\154\142\x6d\x46\151\142\107\x55\147\131\x58\x56\60\142\171\102\x6a\143\155\126\x68\x64\107\125\147\144\x58\x4e\x6c\x63\x69\102\x6d\x62\x33\x49\x67\144\127\65\x73\x61\127\x31\160\x64\107\126\153\x49\110\x56\172\132\x58\112\172\x49\107\71\x79\x49\107\106\153\132\x43\x42\x31\143\x32\x56\x79\111\x47\x31\x68\x62\156\126\150\x62\107\x78\x35\x4c\152\167\x76\x63\x32\x31\150\142\107\167\53");
        $UY->handle_error($bc);
        MO_Oauth_Debug::mo_oauth_log($bc);
        wp_die($bc);
        goto wt;
        vJ:
        if (!empty($sX)) {
            goto qV;
        }
        $user = $UY->mo_oauth_jhuyn_jgsukaj($oK, $oK);
        goto Ip;
        qV:
        $user = $UY->mo_oauth_jhuyn_jgsukaj($sX, $oK);
        Ip:
        wt:
        z1:
        goto E3;
        Of:
        $gw = $user->ID;
        E3:
        if (!$user) {
            goto MF;
        }
        wp_set_current_user($user->ID);
        $yL = false;
        $yL = apply_filters("\x6d\157\x5f\162\145\x6d\145\x6d\x62\145\162\137\155\x65", $yL);
        wp_set_auth_cookie($user->ID, $yL);
        $user = get_user_by("\111\104", $user->ID);
        do_action("\167\160\137\x6c\157\147\x69\156", $user->user_login, $user);
        wp_safe_redirect(home_url());
        exit;
        MF:
        WF:
        if (!isset($_SERVER["\x48\124\124\120\137\130\x5f\122\x45\x51\x55\x45\x53\124\105\104\137\127\111\x54\x48"]) && (strpos($_SERVER["\122\x45\x51\x55\x45\123\x54\137\x55\122\x49"], "\57\x6f\x61\165\x74\x68\x63\141\x6c\x6c\x62\x61\x63\153") !== false || isset($_REQUEST["\x63\x6f\144\145"]) && !empty($_REQUEST["\x63\x6f\x64\x65"]) && !isset($_REQUEST["\151\x64\137\x74\x6f\153\x65\x6e"]))) {
            goto vk;
        }
        if (!empty($_POST["\162\145\x66\162\145\163\150\x5f\164\157\x6b\x65\x6e"])) {
            goto X1;
        }
        goto jj;
        vk:
        MO_Oauth_Debug::mo_oauth_log("\106\x6c\x6f\167\x20\x72\x65\x64\151\162\x65\143\164\145\144\40\x62\141\x63\x6b\40\164\157\x20\x4f\101\x75\x74\x68\x20\x70\154\x75\147\x69\x6e\56");
        MO_Oauth_Debug::mo_oauth_log($_REQUEST);
        if (!(isset($_REQUEST["\x70\x6f\163\x74\x5f\111\x44"]) || isset($_REQUEST["\x65\x64\x64\x2d\141\x63\164\151\x6f\156"]))) {
            goto Cx;
        }
        return;
        Cx:
        if (!(isset($_REQUEST["\x70\x61\147\x65"]) && strcmp($_REQUEST["\x70\x61\x67\145"], "\160\155\x70\162\x6f\x2d\144\x69\163\143\157\x75\156\164\143\157\x64\x65\163") !== false)) {
            goto Ly;
        }
        return;
        Ly:
        if (!(strpos($_SERVER["\122\105\121\125\x45\x53\x54\x5f\125\x52\111"], "\x2f\x77\160\55\x6a\x73\157\156\x2f\155\x6f\163\145\162\166\145\162\x2f\x74\x6f\153\145\156") !== false)) {
            goto Jx;
        }
        return;
        Jx:
        if (!($UY->mo_oauth_aemoutcrahsaphtn() == "\145\156\x61\142\x6c\x65\144")) {
            goto l3;
        }
        MO_Oauth_Debug::mo_oauth_log("\123\123\117\x20\104\151\x73\x61\x62\154\x65\x64\x2e\40\x50\x6c\x65\x61\163\x65\40\x63\157\156\x74\141\x63\164\x20\x74\150\145\x20\141\x64\x6d\x69\x6e\151\163\x74\x72\141\x74\157\x72");
        wp_die("\123\123\x4f\40\104\151\x73\141\142\154\x65\x64\x2e\40\x50\154\145\x61\x73\145\40\x63\157\156\x74\x61\143\x74\x20\x74\150\145\x20\x61\x64\155\x69\156\151\x73\164\x72\141\x74\x6f\162");
        return;
        l3:
        try {
            if (isset($_GET["\x73\164\x61\164\145"]) && !empty($_GET["\163\x74\141\x74\145"])) {
                goto R6;
            }
            if (isset($_COOKIE["\x73\164\141\x74\x65\x5f\x70\x61\x72\x61\155"])) {
                goto y4;
            }
            $N6 = new StorageManager();
            if (!is_multisite()) {
                goto J1;
            }
            $N6->add_replace_entry("\142\x6c\x6f\147\x5f\x69\144", 1);
            J1:
            $yo = $UY->get_app_by_name();
            if (isset($_GET["\141\160\x70\x5f\156\x61\x6d\x65"])) {
                goto SP;
            }
            $N6->add_replace_entry("\x61\160\x70\156\x61\x6d\145", $yo->get_app_name());
            goto XA;
            SP:
            $N6->add_replace_entry("\141\x70\x70\x6e\141\x6d\x65", sanitize_text_field(wp_unslash($_GET["\141\x70\x70\137\x6e\x61\155\x65"])));
            XA:
            $N6->add_replace_entry("\x74\x65\163\x74\x5f\143\x6f\x6e\x66\x69\x67", false);
            $N6->add_replace_entry("\162\145\x64\151\162\x65\143\164\137\165\x72\151", site_url());
            $Va = $N6->get_state();
            goto Se;
            R6:
            $Va = sanitize_text_field(wp_unslash($_GET["\163\164\x61\x74\x65"]));
            goto Se;
            y4:
            MO_Oauth_Debug::mo_oauth_log("\x46\x65\x74\x63\150\145\144\40\163\x74\141\164\145\40\x70\141\x72\x61\x6d\145\x74\145\x72\40\146\x72\157\x6d\40\143\157\x6f\x6b\151\x65");
            $Va = $_COOKIE["\x73\164\x61\164\145\137\x70\141\x72\x61\155"];
            Se:
            $CW = new StorageManager($Va);
            MO_Oauth_Debug::mo_oauth_log("\123\145\x74\x20\163\164\157\x72\141\x67\x65\x20\x6d\x61\156\x61\147\145\x72\x20\146\x72\157\155\x20\163\x74\x61\x74\x65");
            if (!empty($CW->get_value("\x61\x70\x70\156\x61\155\x65"))) {
                goto R8;
            }
            return;
            R8:
            $aV = $CW->get_value("\x61\160\x70\156\x61\x6d\x65");
            MO_Oauth_Debug::mo_oauth_log("\101\160\x70\154\151\143\141\164\x69\x6f\x6e\x20\103\157\x6e\146\x69\x67\165\x72\145\144\x3a\40" . $aV);
            $xd = $CW->get_value("\164\x65\163\164\137\x63\x6f\156\x66\x69\147");
            if (!(is_multisite() && $UY->is_multisite_versi())) {
                goto Wn;
            }
            if (!(empty($CW->get_value("\x72\145\x64\x69\162\x65\143\x74\145\144\x5f\x74\x6f\137\x73\165\x62\163\151\164\145")) || $CW->get_value("\162\x65\x64\151\162\145\143\x74\x65\144\137\x74\157\137\163\165\142\163\151\x74\145") !== "\162\x65\144\151\x72\x65\x63\x74")) {
                goto hI;
            }
            MO_Oauth_Debug::mo_oauth_log("\122\145\144\x69\162\x65\x63\164\x69\157\156\40\146\x6f\162\x20\x6d\x75\154\x74\151\163\151\x74\145\40\145\x6e\x76\151\162\x6f\156\x6d\145\156\x74\x2e");
            $blog_id = $CW->get_value("\x62\x6c\157\x67\137\151\x64");
            $EO = get_site_url($blog_id);
            $CW->add_replace_entry("\162\x65\x64\151\162\x65\143\164\145\144\137\x74\x6f\x5f\x73\x75\142\x73\151\x74\145", "\162\145\x64\x69\162\x65\143\x74");
            $lK = $CW->get_state();
            $EO = $EO . "\x3f\143\157\x64\x65\75" . $_REQUEST["\x63\157\x64\x65"] . "\x26\163\164\141\164\145\x3d" . $lK;
            MO_Oauth_Debug::mo_oauth_log("\x52\145\x64\151\x72\x65\143\x74\x69\156\x67\40\164\157\40\x73\x75\142\x73\151\x74\145\x20\75\76" . $EO);
            wp_redirect($EO);
            exit;
            hI:
            Wn:
            $FX = $aV ? $aV : '';
            $mI = $UY->mo_oauth_client_get_option("\x6d\x6f\137\x6f\141\x75\164\x68\x5f\x61\160\160\x73\137\x6c\151\x73\164");
            $Gv = '';
            $kr = '';
            $du = $UY->get_app_by_name($FX);
            if ($du) {
                goto EC;
            }
            $UY->handle_error("\101\160\x70\x6c\x69\143\x61\x74\x69\x6f\x6e\x20\156\x6f\164\x20\143\157\x6e\146\151\147\165\x72\145\144\x2e");
            MO_Oauth_Debug::mo_oauth_log("\101\160\160\x6c\151\x63\141\164\151\x6f\156\40\156\157\164\40\x63\x6f\156\x66\x69\x67\x75\162\145\144\x2e");
            exit("\x41\160\160\x6c\x69\143\x61\164\x69\157\156\x20\x6e\157\164\x20\143\x6f\x6e\x66\151\x67\165\x72\145\144\56");
            EC:
            if (empty($du)) {
                goto Qd;
            }
            $UY->mo_oauth_client_update_option("\155\157\137\x6f\141\165\164\150\137\x63\x75\162\x72\x65\x6e\x74\137\x61\160\160\154\151\143\141\x74\x69\x6f\156", $du);
            Qd:
            $k0 = $du->get_app_config();
            if (!(isset($k0["\x73\145\156\x64\x5f\x6e\157\156\143\x65"]) && $k0["\163\x65\156\144\x5f\156\157\156\x63\x65"] === 1)) {
                goto Bs;
            }
            if (!(isset($_REQUEST["\156\157\156\x63\x65"]) && !$UY->get_transient("\x6d\x6f\137\x6f\141\x75\x74\150\x5f\156\157\x6e\x63\x65\137" . $_REQUEST["\156\x6f\156\143\x65"]))) {
                goto kr;
            }
            $kC = "\116\157\x6e\143\145\40\166\x65\162\x69\146\x69\x63\x61\164\151\x6f\156\40\x69\163\40\x66\141\x69\154\x65\144\56\40\120\154\145\x61\x73\x65\40\143\x6f\x6e\164\141\x63\164\x20\x74\x6f\40\x79\157\x75\x72\x20\x61\x64\155\x69\156\x69\x73\x74\x72\x61\164\x6f\162\56";
            $UY->handle_error($kC);
            MO_Oauth_Debug::mo_oauth_log($kC);
            wp_die($kC);
            kr:
            Bs:
            $KR = $du->get_app_config("\160\x6b\x63\145\x5f\x66\x6c\x6f\x77");
            $Y4 = $du->get_app_config("\160\153\x63\145\x5f\143\x6c\x69\145\x6e\164\137\163\145\x63\162\x65\x74");
            $mE = array("\x67\162\141\x6e\x74\x5f\164\171\160\x65" => "\141\x75\x74\x68\157\x72\151\172\x61\164\151\x6f\156\x5f\x63\157\x64\x65", "\143\154\151\145\x6e\x74\x5f\151\x64" => $k0["\143\x6c\151\145\x6e\164\137\x69\144"], "\162\145\144\151\x72\x65\x63\164\137\165\162\x69" => $k0["\x72\145\x64\151\162\145\143\x74\137\x75\x72\151"], "\x63\157\x64\x65" => $_REQUEST["\143\x6f\144\x65"]);
            $HK = isset($k0["\x73\x65\156\x64\x5f\x73\143\x6f\160\x65"]) ? $k0["\x73\x65\156\x64\137\163\143\157\x70\x65"] : 0;
            if (!(strpos($k0["\x61\x63\143\145\x73\x73\164\x6f\153\145\x6e\165\162\x6c"], "\163\x65\x72\x76\x69\x63\145\163\x2f\157\x61\x75\x74\150\62\x2f\x74\x6f\x6b\145\156") === false && strpos($k0["\141\143\143\145\163\163\164\x6f\153\x65\x6e\165\162\x6c"], "\163\141\x6c\145\x73\146\157\162\x63\x65") === false && strpos($k0["\141\x63\x63\145\x73\163\164\157\153\145\x6e\x75\162\154"], "\x2f\x6f\x61\x6d\x2f\157\x61\165\x74\150\x32\57\x61\x63\143\145\163\163\137\164\157\x6b\x65\x6e") === false)) {
                goto dj;
            }
            if ($HK == 1) {
                goto oB;
            }
            unset($mE["\x73\x63\x6f\160\145"]);
            goto Wv;
            oB:
            $mE["\163\x63\157\x70\x65"] = $du->get_app_config("\163\x63\x6f\x70\145");
            Wv:
            dj:
            if ($KR && 1 === $KR) {
                goto Bt;
            }
            $mE["\x63\154\151\145\156\x74\x5f\x73\x65\143\162\145\x74"] = $k0["\143\x6c\151\x65\156\x74\x5f\163\x65\143\x72\x65\164"];
            goto lw;
            Bt:
            if (!($Y4 && 1 === $Y4)) {
                goto Dt;
            }
            $mE["\x63\x6c\x69\x65\x6e\x74\137\163\145\143\x72\145\x74"] = $k0["\143\154\151\145\156\164\x5f\163\145\143\x72\145\164"];
            Dt:
            $mE = apply_filters("\155\x6f\x5f\x6f\141\x75\x74\150\x5f\141\144\x64\x5f\x63\154\x69\x65\x6e\x74\137\x73\x65\x63\x72\145\164\x5f\x70\153\143\x65\x5f\146\x6c\157\x77", $mE, $k0);
            $mE["\143\x6f\x64\145\x5f\166\x65\x72\151\146\x69\145\162"] = $CW->get_value("\x63\x6f\144\145\137\166\145\x72\151\146\151\145\162");
            lw:
            $DL = isset($k0["\163\145\x6e\x64\x5f\150\145\141\x64\x65\162\x73"]) ? $k0["\163\145\156\144\x5f\x68\x65\x61\144\145\162\x73"] : 0;
            $Kh = isset($k0["\163\x65\156\x64\137\142\x6f\x64\171"]) ? $k0["\x73\x65\156\x64\x5f\x62\x6f\144\171"] : 0;
            if ("\x6f\160\x65\156\151\x64\143\x6f\156\x6e\x65\x63\x74" === $du->get_app_config("\141\x70\x70\137\164\171\x70\x65")) {
                goto hM;
            }
            $Sw = $k0["\x61\x63\143\x65\163\163\164\x6f\153\x65\156\165\x72\154"];
            MO_Oauth_Debug::mo_oauth_log("\117\101\x75\164\x68\x20\x66\x6c\x6f\167");
            if (strpos($k0["\x61\165\x74\x68\x6f\x72\x69\172\145\165\x72\154"], "\143\x6c\x65\x76\145\162\x2e\x63\157\x6d\x2f\157\141\x75\164\x68") != false || strpos($k0["\x61\x63\x63\x65\163\x73\164\157\x6b\145\x6e\x75\162\x6c"], "\142\151\x74\x72\151\170") != false) {
                goto iq;
            }
            $Jq = json_decode($this->oauth_handler->get_token($Sw, $mE, $DL, $Kh), true);
            goto Uu;
            iq:
            $Jq = json_decode($this->oauth_handler->get_atoken($Sw, $mE, $_GET["\x63\x6f\144\x65"], $DL, $Kh), true);
            Uu:
            if (!(get_current_user_id() && $xd != 1)) {
                goto GC;
            }
            if (has_filter("\155\x6f\x5f\x6f\x61\165\x74\150\137\x62\162\x65\x61\x6b\137\163\163\157\137\146\x6c\157\167")) {
                goto Zh;
            }
            wp_clear_auth_cookie();
            wp_set_current_user(0);
            Zh:
            GC:
            $_SESSION["\x70\x72\157\x63\x6f\162\x65\x5f\x61\x63\143\145\163\x73\x5f\164\x6f\x6b\145\156"] = isset($Jq["\141\x63\143\x65\x73\x73\137\164\x6f\153\145\156"]) ? $Jq["\x61\x63\x63\x65\163\163\x5f\x74\x6f\x6b\x65\x6e"] : false;
            if (isset($Jq["\141\143\x63\145\163\x73\x5f\164\157\x6b\x65\156"])) {
                goto Lx;
            }
            do_action("\x6d\157\x5f\162\x65\x64\151\162\145\x63\x74\137\164\x6f\x5f\x63\x75\163\x74\x6f\155\x5f\x65\162\x72\157\x72\137\x70\x61\x67\145");
            $UY->handle_error("\111\156\x76\141\x6c\151\144\40\x74\x6f\153\x65\x6e\40\162\145\x63\x65\x69\x76\x65\x64\56");
            MO_Oauth_Debug::mo_oauth_log("\111\156\166\x61\x6c\x69\144\40\x74\x6f\153\x65\156\40\x72\x65\143\x65\x69\166\145\x64\x2e");
            exit("\111\156\166\141\x6c\x69\x64\x20\x74\x6f\x6b\x65\156\x20\x72\x65\x63\x65\151\166\145\x64\56");
            Lx:
            MO_Oauth_Debug::mo_oauth_log("\x54\157\x6b\x65\x6e\x20\122\145\163\x70\157\156\x73\x65\40\x3d\76\40");
            MO_Oauth_Debug::mo_oauth_log($Jq);
            $AG = $k0["\162\x65\x73\x6f\165\162\x63\x65\x6f\167\156\x65\162\144\145\x74\141\x69\x6c\x73\x75\x72\154"];
            if (!(substr($AG, -1) === "\75")) {
                goto fA;
            }
            $AG .= $Jq["\x61\143\x63\145\x73\x73\x5f\x74\x6f\153\x65\x6e"];
            fA:
            if (!(strpos($du->get_app_config("\x61\x75\x74\150\x6f\x72\151\x7a\145\x75\x72\154"), "\x6e\x65\x6f\156\x63\162\155") !== false)) {
                goto rI;
            }
            $fD = $du->get_app_config("\156\145\157\x6e\137\x6f\162\147\137\x69\144");
            $yf = $du->get_app_config("\x6e\145\x6f\156\x5f\x61\160\x69\137\153\x65\x79");
            $hJ = new NeonCRM($AG, $fD, $yf);
            $AG = $hJ->append_session_id_to_userinfo_url();
            rI:
            MO_Oauth_Debug::mo_oauth_log("\x41\x63\x63\145\163\163\40\x74\157\x6b\x65\156\x20\x72\x65\143\x65\x69\166\145\144\x2e");
            MO_Oauth_Debug::mo_oauth_log("\x41\x63\143\145\163\163\40\124\x6f\153\x65\x6e\40\75\76\40" . $Jq["\141\143\x63\145\163\x73\137\x74\x6f\153\145\156"]);
            $vw = false;
            MO_Oauth_Debug::mo_oauth_log("\122\145\163\157\165\162\143\x65\x20\x4f\167\156\x65\162\40\x3d\x3e\x20");
            if (!has_filter("\155\x6f\x5f\x75\x73\x65\x72\151\x6e\146\157\137\146\x6c\157\167\x5f\146\x6f\x72\137\x77\141\x6c\155\x61\x72\x74")) {
                goto Jb;
            }
            $vw = apply_filters("\x6d\157\137\x75\x73\x65\162\151\156\146\157\137\146\154\x6f\x77\x5f\146\157\162\x5f\x77\141\x6c\x6d\x61\162\164", $AG, $Jq, $mE, $FX, $k0);
            Jb:
            if (!($vw === false)) {
                goto Xt;
            }
            $DU = null;
            $DU = apply_filters("\x6d\x6f\137\x70\x6f\154\141\162\137\162\x65\147\x69\x73\164\x65\x72\137\x75\x73\x65\x72", $Jq);
            if (!(!empty($DU) && !empty($Jq["\x78\137\165\x73\145\162\x5f\x69\x64"]))) {
                goto uv;
            }
            $AG .= "\57" . $Jq["\x78\x5f\165\x73\145\162\x5f\151\144"];
            uv:
            $vw = $this->oauth_handler->get_resource_owner($AG, $Jq["\141\143\143\x65\x73\163\x5f\164\x6f\153\145\156"]);
            $dh = array();
            if (!(strpos($du->get_app_config("\141\x75\164\x68\157\162\151\172\145\165\162\154"), "\x6c\151\156\153\145\144\x69\156") !== false && strpos($k0["\163\x63\x6f\x70\x65"], "\162\x5f\x65\x6d\141\x69\x6c\141\x64\144\162\x65\163\x73") != false)) {
                goto X5;
            }
            $zm = "\x68\164\x74\160\163\x3a\x2f\57\x61\160\151\x2e\154\x69\156\x6b\145\x64\x69\156\x2e\x63\157\x6d\57\166\62\57\145\155\x61\x69\154\x41\144\x64\162\145\x73\x73\77\161\x3d\155\145\x6d\142\x65\x72\163\46\x70\x72\x6f\152\145\x63\x74\151\x6f\x6e\x3d\50\x65\154\145\155\x65\156\x74\x73\52\x28\x68\141\156\144\x6c\145\176\x29\51";
            $dh = $this->oauth_handler->get_resource_owner($zm, $Jq["\x61\143\x63\145\x73\163\137\164\x6f\x6b\x65\156"]);
            X5:
            $vw = array_merge($vw, $dh);
            Xt:
            if (!has_filter("\155\x6f\137\x63\150\x65\x63\x6b\137\164\157\x5f\145\170\x65\x63\165\164\145\137\160\x6f\x73\164\x5f\165\163\145\x72\151\156\x66\157\137\146\x6c\157\x77\x5f\146\x6f\x72\137\x77\x61\154\155\x61\162\x74")) {
                goto AG;
            }
            $vw = apply_filters("\155\157\x5f\143\x68\145\143\153\x5f\x74\157\x5f\x65\x78\x65\x63\165\x74\145\x5f\x70\157\x73\164\137\165\x73\x65\162\151\156\x66\x6f\x5f\146\154\157\x77\x5f\146\157\162\137\167\141\154\x6d\141\x72\164", $vw, $FX, $k0);
            AG:
            MO_Oauth_Debug::mo_oauth_log($vw);
            if (has_filter("\x6d\157\x5f\147\145\x74\x5f\x74\x6f\153\145\156\137\146\157\162\x5f\x6e\145\157\156\137\x6d\145\155\142\x65\x72\x73\x68\x69\x70")) {
                goto hH;
            }
            $OI = apply_filters("\x6d\157\137\164\x72\x5f\141\146\x74\x65\x72\137\x70\162\x6f\146\151\154\x65\137\x69\156\x66\157\x5f\145\170\x74\x72\141\x63\164\151\157\x6e\137\x66\162\x6f\x6d\137\164\x6f\153\x65\x6e", $vw);
            goto yS;
            hH:
            $OI = apply_filters("\x6d\157\x5f\x67\145\164\x5f\164\x6f\153\145\156\137\146\x6f\x72\x5f\156\x65\157\156\x5f\155\145\155\142\x65\x72\163\150\151\x70", $vw, $Jq["\141\143\143\145\163\163\137\164\157\x6b\145\156"]);
            yS:
            if (!($OI != '' && is_array($OI))) {
                goto uO;
            }
            $vw = array_merge($vw, $OI);
            uO:
            $nR = apply_filters("\x61\x63\x63\x72\145\144\x69\x74\x69\x6f\156\163\137\x65\156\144\160\x6f\x69\156\x74", $Jq["\141\x63\x63\145\163\x73\x5f\164\x6f\153\145\x6e"]);
            if (!($nR !== '' && is_array($nR))) {
                goto ps;
            }
            $vw = array_merge($vw, $nR);
            ps:
            if (!has_filter("\155\x6f\x5f\x70\x6f\154\x61\162\x5f\x72\x65\147\x69\x73\x74\x65\162\137\x75\163\x65\162")) {
                goto Um;
            }
            $wU = array();
            $wU["\164\157\153\145\x6e"] = $Jq["\x61\x63\143\x65\x73\x73\x5f\x74\157\x6b\x65\156"];
            $vw = array_merge($vw, $wU);
            Um:
            if (!(strpos($du->get_app_config("\141\x75\164\x68\x6f\x72\151\172\145\x75\x72\154"), "\x64\x69\163\143\x6f\x72\144") !== false)) {
                goto j5;
            }
            apply_filters("\x6d\x6f\x5f\x64\x69\x73\137\165\163\x65\x72\137\x61\164\164\x65\x6e\x64\x61\x6e\143\145", $vw["\x69\x64"]);
            $Uv = apply_filters("\x6d\x6f\x5f\144\x72\x6d\x5f\147\x65\x74\137\165\163\x65\x72\137\x72\x6f\154\x65\x73", array_key_exists("\151\x64", $vw) ? $vw["\x69\144"] : '');
            if (!(false !== $Uv)) {
                goto yd;
            }
            MO_Oauth_Debug::mo_oauth_log("\x44\151\163\143\157\162\144\x20\x52\x6f\154\x65\163\40\75\x3e\40");
            MO_Oauth_Debug::mo_oauth_log($Uv);
            $vw["\x72\x6f\x6c\145\163"] = $Uv;
            yd:
            if (!(!$xd && '' == $xd)) {
                goto Ri;
            }
            do_action("\x6d\x6f\137\x6f\x61\165\164\x68\137\141\144\x64\137\144\151\163\x5f\x75\163\x65\x72\137\163\x65\162\166\x65\x72", get_current_user_id(), $Jq, $vw);
            Ri:
            j5:
            if (!(isset($k0["\x73\145\156\144\x5f\156\157\x6e\x63\145"]) && $k0["\163\x65\x6e\144\x5f\x6e\157\156\x63\x65"] === 1)) {
                goto CN;
            }
            if (!(isset($vw["\156\157\x6e\143\145"]) && $vw["\x6e\157\156\143\145"] != NULL)) {
                goto w1;
            }
            if ($UY->get_transient("\x6d\x6f\x5f\x6f\x61\x75\x74\150\x5f\x6e\x6f\x6e\x63\145\137" . $vw["\156\157\x6e\143\x65"])) {
                goto wQ;
            }
            $kC = "\116\157\156\143\145\x20\166\145\162\x69\x66\151\x63\141\x74\151\157\x6e\40\x69\x73\x20\x66\x61\x69\154\145\144\x2e\x20\120\154\145\141\163\145\40\143\x6f\156\164\141\143\164\x20\x74\x6f\x20\171\157\165\162\x20\x61\144\x6d\151\156\151\163\164\x72\x61\164\157\162\56";
            $UY->handle_error($kC);
            MO_Oauth_Debug::mo_oauth_log($kC);
            wp_die($kC);
            goto og;
            wQ:
            $UY->delete_transient("\155\157\x5f\x6f\141\165\164\x68\137\x6e\157\156\x63\x65\137" . $vw["\x6e\157\156\x63\145"]);
            og:
            w1:
            CN:
            $uQ = [];
            $vw = apply_filters("\x6d\157\x5f\157\x61\165\164\150\x5f\x66\151\x6c\164\x65\162\x5f\x72\145\163\157\x75\x72\143\x65\x5f\x6f\167\x6e\145\162", $vw);
            $lU = $this->dropdownattrmapping('', $vw, $uQ);
            $UY->mo_oauth_client_update_option("\x6d\157\137\157\x61\165\x74\x68\x5f\141\x74\164\x72\137\x6e\141\x6d\x65\x5f\154\151\x73\164" . $FX, $lU);
            if (!($xd && '' !== $xd)) {
                goto wp;
            }
            $this->handle_group_test_conf($vw, $k0, $Jq["\141\143\x63\x65\x73\163\137\x74\x6f\153\x65\x6e"], false, $xd);
            exit;
            wp:
            goto wW;
            hM:
            MO_Oauth_Debug::mo_oauth_log("\117\160\x65\x6e\111\x44\40\103\157\156\156\145\x63\x74\40\146\x6c\157\167");
            $Jq = json_decode($this->oauth_handler->get_token($k0["\x61\143\x63\145\163\163\x74\157\x6b\x65\x6e\165\162\x6c"], $mE, $DL, $Kh), true);
            MO_Oauth_Debug::mo_oauth_log("\124\157\153\145\156\40\122\145\x73\x70\157\x6e\x73\x65\x20\75\x3e\40");
            MO_Oauth_Debug::mo_oauth_log($Jq);
            $s8 = [];
            try {
                $Sh = apply_filters("\155\x6f\x5f\x6f\x61\x75\164\x68\x5f\x70\162\145\146\x65\x72\x5f\151\x64\137\x74\157\153\x65\156", true);
                $s8 = $this->resolve_and_get_oidc_response($Jq, $Sh);
            } catch (\Exception $V0) {
                $UY->handle_error($V0->getMessage());
                MO_Oauth_Debug::mo_oauth_log("\111\156\x76\141\x6c\151\144\x20\x52\x65\163\x70\x6f\x6e\x73\x65\40\162\x65\x63\x65\151\x76\145\x64\x2e");
                do_action("\155\x6f\x5f\162\145\x64\x69\162\145\143\x74\137\x74\157\x5f\x63\x75\163\164\157\155\137\x65\162\162\157\x72\x5f\160\141\x67\x65");
                wp_die("\111\156\x76\x61\x6c\x69\x64\40\x52\x65\x73\160\157\x6e\163\x65\40\x72\x65\x63\145\x69\166\x65\144\56");
                exit;
            }
            if (!has_action("\155\x6f\x5f\x6f\141\x75\164\x68\137\163\141\x76\x65\137\x61\x63\x63\145\163\x73\x5f\164\x6f\153\145\x6e\x5f\151\156\x5f\x63\157\x6f\153\x69\145")) {
                goto xu;
            }
            do_action("\x6d\x6f\137\x6f\141\x75\x74\150\137\x73\x61\166\x65\137\141\x63\143\x65\x73\163\x5f\x74\157\x6b\x65\156\137\151\x6e\137\143\x6f\x6f\153\x69\145", $Jq["\141\x63\143\x65\x73\x73\x5f\x74\157\x6b\x65\156"]);
            xu:
            MO_Oauth_Debug::mo_oauth_log("\x49\x44\40\124\157\153\x65\x6e\40\162\145\143\145\x69\x76\x65\x64\x20\x53\x75\143\143\x65\x73\x73\x66\x75\154\x6c\171");
            MO_Oauth_Debug::mo_oauth_log("\111\104\40\x54\x6f\153\145\x6e\x20\75\76\x20");
            MO_Oauth_Debug::mo_oauth_log($s8);
            $vw = $this->get_resource_owner_from_app($s8, $FX);
            MO_Oauth_Debug::mo_oauth_log("\x52\145\x73\157\165\162\x63\145\x20\117\167\x6e\x65\162\x20\x3d\x3e\40");
            MO_Oauth_Debug::mo_oauth_log($vw);
            if (!(strpos($du->get_app_config("\x61\x75\164\150\x6f\162\151\x7a\145\x75\x72\154"), "\x74\x77\x69\x74\143\150") !== false)) {
                goto C6;
            }
            $Jb = apply_filters("\x6d\x6f\x5f\x74\163\155\x5f\147\x65\x74\137\x75\163\145\162\x5f\x73\165\142\163\x63\162\x69\x70\x74\151\157\156", $vw["\163\x75\x62"], $k0["\143\154\x69\145\x6e\164\137\x69\144"], $Jq["\x61\143\x63\145\x73\x73\137\164\x6f\x6b\145\156"]);
            if (!(false !== $Jb)) {
                goto De;
            }
            MO_Oauth_Debug::mo_oauth_log("\124\167\151\164\143\150\40\123\x75\x62\163\x63\x72\151\x70\x74\151\x6f\x6e\40\75\x3e\40");
            MO_Oauth_Debug::mo_oauth_log($Jb);
            $vw["\x73\165\142\163\143\162\151\x70\164\151\157\x6e"] = $Jb;
            De:
            C6:
            if (!($du->get_app_config("\x61\160\160\x49\144") === "\x6b\145\x79\x63\x6c\x6f\x61\153")) {
                goto TM;
            }
            $Qs = apply_filters("\155\x6f\x5f\x6b\162\x6d\x5f\x67\x65\x74\137\x75\163\x65\162\x5f\x72\157\154\145\163", $vw, $Jq);
            if (!(false !== $Qs)) {
                goto TR;
            }
            $vw["\x72\x6f\154\145\x73"] = $Qs;
            TR:
            TM:
            $vw = apply_filters("\155\x6f\137\141\172\x75\162\x65\142\62\143\137\x67\x65\164\x5f\x75\x73\145\x72\x5f\x67\162\x6f\x75\160\137\151\x64\163", $vw, $k0);
            $OI = apply_filters("\155\x6f\x5f\164\x72\x5f\x61\146\x74\x65\x72\137\x70\x72\157\x66\x69\x6c\145\x5f\151\156\x66\157\137\145\x78\x74\x72\x61\143\164\x69\157\156\137\x66\162\157\155\137\x74\x6f\x6b\145\156", $vw);
            if (!($OI != '' && is_array($OI))) {
                goto u_;
            }
            $vw = array_merge($vw, $OI);
            u_:
            if (!(isset($k0["\163\x65\x6e\144\137\x6e\x6f\x6e\143\x65"]) && $k0["\163\145\156\144\137\x6e\x6f\156\143\145"] === 1)) {
                goto xk;
            }
            if (!(isset($vw["\x6e\x6f\156\143\145"]) && $vw["\156\x6f\156\x63\145"] != NULL)) {
                goto BA;
            }
            if ($UY->get_transient("\x6d\157\x5f\157\141\165\164\150\x5f\156\x6f\x6e\143\x65\137" . $vw["\x6e\x6f\156\x63\x65"])) {
                goto wg;
            }
            $kC = "\x4e\x6f\156\143\x65\x20\x76\x65\162\x69\x66\x69\x63\141\x74\151\x6f\156\40\151\x73\40\146\141\x69\x6c\145\144\x2e\40\x50\x6c\145\141\x73\x65\40\143\157\156\x74\x61\x63\164\40\x74\157\40\x79\x6f\165\162\x20\141\x64\155\151\156\x69\163\x74\162\x61\164\x6f\x72\56";
            $UY->handle_error($kC);
            MO_Oauth_Debug::mo_oauth_log($kC);
            wp_die($kC);
            goto yI;
            wg:
            $UY->delete_transient("\155\x6f\x5f\x6f\x61\165\x74\150\x5f\156\x6f\156\x63\145\137" . $vw["\x6e\157\x6e\143\x65"]);
            yI:
            BA:
            xk:
            $uQ = [];
            $vw = apply_filters("\155\157\x5f\x6f\141\165\x74\x68\x5f\146\x69\154\164\145\x72\137\162\x65\163\157\165\x72\143\x65\x5f\157\167\156\145\162", $vw);
            $lU = $this->dropdownattrmapping('', $vw, $uQ);
            $UY->mo_oauth_client_update_option("\155\157\x5f\x6f\x61\165\x74\150\137\x61\x74\164\162\137\156\x61\155\x65\137\x6c\151\163\164" . $FX, $lU);
            if (!($xd && '' !== $xd)) {
                goto YQ;
            }
            $Jq["\x72\x65\x66\162\145\x73\150\137\164\x6f\153\145\156"] = isset($Jq["\x72\145\x66\x72\x65\163\x68\137\x74\157\153\x65\156"]) ? $Jq["\162\145\146\162\x65\x73\x68\x5f\x74\x6f\153\145\156"] : '';
            $_SESSION["\x70\162\x6f\143\157\162\x65\x5f\162\145\146\162\x65\163\x68\137\x74\157\153\x65\156"] = $Jq["\162\x65\146\x72\145\163\150\137\164\157\x6b\x65\x6e"];
            $Do = isset($Jq["\x61\143\x63\145\x73\x73\x5f\164\157\x6b\x65\156"]) ? $Jq["\141\x63\x63\x65\x73\x73\137\x74\x6f\153\145\156"] : '';
            $this->handle_group_test_conf($vw, $k0, $Do, false, $xd);
            MO_Oauth_Debug::mo_oauth_log("\101\x74\164\162\151\142\165\164\x65\x20\x52\x65\x63\145\x69\166\145\144\x20\x53\x75\143\x63\145\163\163\146\165\x6c\x6c\x79");
            exit;
            YQ:
            wW:
            if (!(isset($k0["\147\162\x6f\x75\160\x64\x65\164\141\151\x6c\x73\165\162\154"]) && !empty($k0["\147\162\x6f\165\x70\144\145\x74\141\x69\154\163\165\x72\154"]))) {
                goto RL;
            }
            $J_ = true;
            if (!(isset($vw["\144\141\x74\x61"]["\x72\x6f\x6c\x65\163"]["\x64\x69\163\164\162\151\143\164\137\x61\144\155\151\x6e"]) && isset($vw["\144\141\x74\141"]["\x72\157\x6c\145\163"]["\x73\143\x68\157\x6f\x6c\137\141\144\155\151\x6e"]) && isset($vw["\144\141\x74\x61"]["\162\x6f\154\145\163"]["\163\164\141\x66\x66"]) && $vw["\x52\157\x6c\145"] == "\x53\143\x68\x6f\x6f\x6c\x20\101\144\x6d\x69\x6e\151\x73\164\x72\x61\164\157\162")) {
                goto ro;
            }
            MO_Oauth_Debug::mo_oauth_log("\125\x73\x65\x72\x20\x69\163\x20\x61\144\155\151\x6e\40\144\157\x20\x6e\157\x74\40\146\145\x74\x63\x68\40\164\x68\x65\x20\x67\162\x6f\x75\160\40\165\x73\145\x72\x69\x6e\146\x6f\56");
            $J_ = false;
            ro:
            $J_ = apply_filters("\x66\145\164\143\150\x5f\147\x72\157\165\160\x5f\165\163\145\162\151\156\146\157", $J_);
            if (!$J_) {
                goto vj;
            }
            $vw = $this->handle_group_user_info($vw, $k0, $Jq["\141\x63\x63\145\x73\163\x5f\164\157\x6b\145\x6e"]);
            $lU = $this->dropdownattrmapping('', $vw, $uQ);
            $UY->mo_oauth_client_update_option("\155\x6f\x5f\x6f\141\x75\x74\150\137\141\164\164\x72\x5f\156\141\155\x65\x5f\154\x69\163\164" . $FX, $lU);
            MO_Oauth_Debug::mo_oauth_log("\107\162\157\x75\x70\x20\104\x65\164\141\x69\x6c\163\40\x4f\x62\164\x61\x69\156\x65\x64\x20\75\x3e\40");
            MO_Oauth_Debug::mo_oauth_log($vw);
            vj:
            RL:
            MO_Oauth_Debug::mo_oauth_log("\x46\x65\164\143\x68\x65\x64\x20\x72\145\163\x6f\x75\x72\x63\x65\40\157\167\156\x65\162\40\x3a\40" . json_encode($vw));
            if (!has_filter("\167\157\x6f\143\x6f\x6d\x6d\145\162\x63\x65\x5f\143\150\x65\143\153\157\165\x74\137\x67\x65\x74\x5f\166\x61\154\165\145")) {
                goto d6;
            }
            $vw["\x61\160\x70\x6e\141\155\x65"] = $FX;
            d6:
            do_action("\155\x6f\x5f\x61\x62\x72\x5f\146\x69\x6c\x74\x65\x72\x5f\154\157\x67\151\x6e", $vw);
            $this->handle_sso($FX, $k0, $vw, $Va, $Jq);
        } catch (Exception $V0) {
            $UY->handle_error($V0->getMessage());
            MO_Oauth_Debug::mo_oauth_log($V0->getMessage());
            do_action("\155\x6f\x5f\162\x65\x64\151\x72\x65\x63\x74\x5f\x74\x6f\x5f\143\x75\x73\164\157\155\x5f\145\x72\x72\x6f\162\x5f\x70\x61\147\145");
            exit(esc_html($V0->getMessage()));
        }
        goto jj;
        X1:
        $QE = new iMIS($this->oauth_handler, $this);
        $QE->handle_refresh_token_flow();
        jj:
    }
    public function dropdownattrmapping($xx, $yc, $uQ)
    {
        global $UY;
        foreach ($yc as $hr => $WL) {
            if (is_array($WL)) {
                goto cs;
            }
            if (!empty($xx)) {
                goto Mu;
            }
            array_push($uQ, $hr);
            goto O0;
            Mu:
            array_push($uQ, $xx . "\56" . $hr);
            O0:
            goto dh;
            cs:
            if (empty($xx)) {
                goto wS;
            }
            $xx .= "\56";
            wS:
            $uQ = $this->dropdownattrmapping($xx . $hr, $WL, $uQ);
            $xx = rtrim($xx, "\x2e");
            dh:
            Z6:
        }
        Cn:
        return $uQ;
    }
    public function resolve_and_get_oidc_response($Jq = array(), $Sh = true)
    {
        if (!empty($Jq)) {
            goto Q2;
        }
        throw new \Exception("\124\157\x6b\145\x6e\40\162\145\x73\160\157\x6e\163\x65\40\x69\x73\40\145\155\160\164\171", "\x69\156\166\x61\x6c\x69\144\x5f\162\x65\163\160\157\156\x73\x65");
        Q2:
        global $UY;
        $Gx = isset($Jq["\151\x64\x5f\x74\157\153\145\x6e"]) ? $Jq["\151\x64\137\x74\x6f\x6b\x65\156"] : false;
        $uX = isset($Jq["\x61\143\143\x65\x73\x73\137\x74\157\x6b\x65\x6e"]) ? $Jq["\x61\143\143\145\163\x73\137\x74\157\x6b\145\x6e"] : false;
        $_SESSION["\x70\162\x6f\143\x6f\x72\x65\x5f\141\x63\143\145\163\163\x5f\x74\x6f\153\x65\x6e"] = $uX;
        $bA = $Sh ? [$Gx, $uX] : [$uX, $Gx];
        foreach ($bA as $s8) {
            if (!$UY->is_valid_jwt($s8)) {
                goto gI;
            }
            return $s8;
            gI:
            au:
        }
        vP:
        MO_Oauth_Debug::mo_oauth_log("\x4e\145\x69\x74\150\x65\x72\40\x69\x64\137\164\157\153\x65\156\40\x6e\157\x72\40\x61\143\143\145\x73\163\137\x74\157\153\x65\x6e\40\x69\x73\x20\x61\x20\x76\x61\154\151\144\x20\112\127\x54\x2e");
        throw new \Exception("\124\x6f\x6b\x65\156\x20\x69\163\40\156\157\x74\x20\x61\40\x76\141\154\151\x64\x20\x4a\x57\x54\x2e");
    }
    public function handle_group_test_conf($vw = array(), $k0 = array(), $uX = '', $pN = false, $xd = false)
    {
        $this->render_test_config_output($vw, false);
    }
    public function testattrmappingconfig($xx, $yc)
    {
        foreach ($yc as $hr => $WL) {
            if (is_array($WL) || is_object($WL)) {
                goto xe;
            }
            echo "\x3c\164\x72\76\x3c\x74\x64\76";
            if (empty($xx)) {
                goto Lw;
            }
            echo esc_attr($xx) . "\56";
            Lw:
            echo esc_attr($hr) . "\74\x2f\164\x64\76\74\x74\x64\76" . esc_attr($WL) . "\74\57\x74\144\76\x3c\57\x74\x72\76";
            goto ar;
            xe:
            if (empty($xx)) {
                goto v2;
            }
            $xx .= "\56";
            v2:
            $this->testattrmappingconfig($xx . $hr, $WL);
            $xx = rtrim($xx, "\x2e");
            ar:
            ly:
        }
        qP:
    }
    public function render_test_config_output($vw, $pN = false)
    {
        MO_Oauth_Debug::mo_oauth_log("\x54\x68\x69\163\x20\x69\163\x20\x74\145\x73\x74\x20\x63\x6f\156\x66\151\x67\x75\162\x61\164\151\x6f\156\40\146\x6c\157\x77\x20\x3d\76\40");
        echo "\74\x64\x69\x76\40\163\x74\x79\154\x65\x3d\42\146\x6f\156\x74\x2d\146\141\155\x69\154\x79\72\x43\141\x6c\x69\x62\x72\x69\73\x70\x61\144\144\151\x6e\x67\72\x30\40\63\45\73\x22\x3e";
        echo "\x3c\x73\164\171\x6c\x65\x3e\40\56\155\157\55\x6f\141\x75\x74\x68\x2d\164\x65\x73\164\55\x63\157\x6e\146\151\x67\x2d\x74\x61\x62\x6c\x65\173\142\157\x72\x64\x65\162\x2d\143\x6f\x6c\154\141\x70\x73\145\72\x63\157\154\x6c\x61\x70\x73\x65\73\x7d\x20\x2e\155\x6f\55\157\x61\165\x74\150\x2d\164\x65\163\164\55\x63\157\156\146\x69\147\x2d\164\x61\x62\154\145\x20\x74\150\40\173\x62\x61\x63\x6b\x67\162\x6f\x75\156\144\55\x63\x6f\154\157\162\x3a\40\43\145\145\x65\x3b\40\164\x65\x78\164\x2d\x61\154\x69\x67\x6e\x3a\40\x63\145\x6e\164\145\x72\73\x20\160\141\144\144\x69\x6e\147\72\x20\x38\x70\x78\x3b\40\142\x6f\x72\x64\145\x72\55\x77\151\144\x74\x68\x3a\61\160\170\x3b\40\142\157\162\144\145\162\x2d\163\x74\171\154\145\72\x73\157\x6c\151\144\x3b\40\142\157\x72\144\145\x72\55\143\x6f\154\x6f\162\72\x23\62\61\x32\61\x32\61\73\x7d\x20\x2e\155\x6f\55\157\x61\x75\164\150\55\x74\x65\163\x74\55\143\x6f\x6e\x66\x69\147\x2d\164\x61\142\154\x65\40\164\162\72\156\164\150\55\x63\x68\151\154\144\x28\x6f\144\144\51\x20\x7b\142\x61\x63\153\x67\x72\x6f\165\156\x64\55\x63\157\154\x6f\x72\x3a\40\x23\146\62\146\62\146\x32\73\x7d\x20\x2e\x6d\157\55\157\x61\165\x74\x68\x2d\x74\x65\x73\164\55\x63\157\x6e\146\151\x67\55\x74\141\x62\x6c\145\40\164\144\173\x70\x61\x64\144\x69\156\x67\x3a\x38\x70\170\73\x62\157\162\x64\145\162\x2d\x77\151\144\164\150\72\x31\160\x78\x3b\x20\x62\x6f\x72\144\145\162\x2d\163\x74\x79\x6c\x65\72\163\157\x6c\x69\x64\x3b\40\142\x6f\162\144\145\162\55\143\157\154\x6f\162\x3a\x23\62\61\x32\x31\x32\61\73\175\x3c\x2f\163\x74\x79\154\145\76";
        echo "\74\x68\62\x3e";
        echo $pN ? "\107\x72\x6f\x75\160\x20\111\156\x66\x6f" : "\124\145\163\164\x20\103\157\x6e\x66\151\147\165\162\141\x74\151\157\156";
        echo "\74\57\150\x32\76\74\164\x61\x62\x6c\145\x20\x63\x6c\x61\163\163\75\42\x6d\157\x2d\x6f\141\x75\164\x68\x2d\x74\x65\163\164\x2d\143\x6f\156\146\151\x67\x2d\x74\x61\142\x6c\145\42\x3e\x3c\164\x72\76\x3c\164\150\x3e\x41\164\x74\162\151\142\165\x74\x65\40\116\141\155\145\74\x2f\164\150\x3e\x3c\164\150\x3e\x41\x74\x74\162\151\142\x75\x74\145\40\x56\141\154\x75\145\74\x2f\164\x68\76\x3c\57\164\x72\x3e";
        $this->testattrmappingconfig('', $vw);
        echo "\74\x2f\164\141\142\154\145\76";
        if ($pN) {
            goto DY;
        }
        echo "\x3c\144\151\166\40\x73\x74\171\x6c\145\75\42\160\141\144\x64\x69\x6e\147\x3a\x20\x31\60\x70\x78\73\42\x3e\x3c\x2f\x64\151\x76\x3e\74\x69\x6e\160\x75\164\40\163\164\x79\x6c\x65\75\x22\x70\x61\x64\144\x69\156\147\72\61\45\x3b\167\151\144\x74\150\72\61\60\x30\160\x78\73\x62\141\x63\x6b\147\162\x6f\x75\x6e\x64\x3a\x20\x23\x30\x30\x39\x31\103\x44\x20\156\157\x6e\145\x20\162\145\160\x65\141\164\x20\163\143\x72\157\x6c\x6c\40\60\x25\x20\x30\45\x3b\143\x75\x72\163\157\162\72\40\160\157\151\156\164\x65\x72\x3b\x66\157\x6e\164\x2d\163\x69\x7a\145\x3a\61\x35\160\x78\73\142\157\x72\x64\x65\x72\55\x77\x69\144\164\150\72\x20\61\160\x78\73\x62\157\x72\144\x65\x72\x2d\x73\164\171\154\145\72\40\x73\157\x6c\x69\x64\x3b\142\157\162\x64\145\x72\x2d\x72\141\x64\x69\165\163\72\40\63\x70\170\x3b\x77\150\151\164\x65\55\x73\x70\x61\143\x65\x3a\40\x6e\x6f\x77\162\x61\x70\x3b\x62\x6f\x78\x2d\x73\x69\172\x69\156\x67\x3a\40\142\x6f\162\144\145\x72\x2d\x62\x6f\x78\73\142\x6f\162\144\x65\x72\55\x63\157\154\x6f\162\72\40\x23\60\x30\x37\x33\101\101\x3b\x62\x6f\170\55\163\150\141\x64\157\167\x3a\x20\60\x70\x78\x20\x31\x70\170\40\60\x70\x78\40\x72\147\x62\x61\x28\x31\62\x30\x2c\x20\x32\x30\x30\54\40\x32\x33\60\54\x20\60\x2e\x36\51\x20\x69\x6e\163\x65\x74\73\x63\157\154\x6f\x72\x3a\40\x23\x46\106\x46\x3b\42\164\171\x70\145\75\42\x62\165\x74\x74\157\x6e\x22\x20\166\x61\154\x75\x65\x3d\x22\x44\x6f\x6e\x65\x22\40\157\156\103\x6c\x69\x63\x6b\75\42\163\145\154\x66\x2e\143\x6c\x6f\x73\145\x28\51\x3b\x22\76\x3c\x2f\x64\151\166\76";
        DY:
    }
    public function handle_sso($FX, $k0, $vw, $Va, $Jq, $O2 = false)
    {
        MO_Oauth_Debug::mo_oauth_log("\123\123\x4f\40\x68\x61\156\144\x6c\151\x6e\x67\40\146\x6c\157\167");
        global $UY;
        if (!(get_class($this) === "\115\x6f\x4f\x61\165\164\x68\x43\154\x69\145\x6e\164\134\x4c\157\147\151\x6e\110\x61\x6e\144\x6c\145\162" && $UY->check_versi(1))) {
            goto Sq;
        }
        $Lx = new InstanceHelper();
        $kQ = $Lx->get_login_handler_instance();
        $kQ->handle_sso($FX, $k0, $vw, $Va, $Jq, $O2);
        Sq:
        $Gv = isset($k0["\156\141\155\145\137\141\164\x74\162"]) ? $k0["\156\x61\155\145\137\x61\164\x74\x72"] : '';
        $kr = isset($k0["\145\x6d\141\151\154\137\x61\x74\164\162"]) ? $k0["\x65\155\141\151\x6c\137\141\x74\x74\162"] : '';
        $sX = $UY->getnestedattribute($vw, $kr);
        $oK = $UY->getnestedattribute($vw, $Gv);
        if (!empty($sX)) {
            goto W5;
        }
        MO_Oauth_Debug::mo_oauth_log("\x45\x6d\141\x69\154\40\x61\x64\144\x72\x65\163\x73\x20\x6e\157\164\40\x72\145\143\x65\x69\x76\x65\x64\56\x20\x43\x68\145\x63\153\x20\x79\157\165\162\40\x41\164\x74\162\x69\x62\x75\164\145\40\115\x61\x70\x70\x69\x6e\147\x20\143\157\x6e\146\x69\x67\165\162\141\164\x69\157\156\56");
        $UY->handle_error("\105\155\x61\x69\x6c\40\x61\144\x64\x72\x65\163\x73\40\x6e\157\164\x20\x72\x65\x63\145\151\x76\x65\x64\56\x20\x43\x68\145\143\153\x20\171\157\x75\x72\x20\x3c\x73\164\162\x6f\156\147\76\101\164\x74\x72\x69\x62\x75\164\145\x20\x4d\x61\x70\160\151\x6e\147\x3c\x2f\163\164\x72\157\x6e\147\76\40\143\x6f\156\x66\151\x67\165\x72\141\164\x69\x6f\156\56");
        wp_die("\x45\x6d\x61\x69\154\x20\141\144\144\162\x65\x73\163\x20\156\x6f\x74\x20\162\x65\x63\145\151\x76\145\x64\x2e\40\103\x68\x65\143\153\x20\x79\157\165\x72\40\74\x73\164\162\x6f\156\x67\x3e\x41\x74\164\162\x69\x62\x75\x74\x65\40\115\141\160\160\x69\156\x67\x3c\57\163\x74\162\157\156\x67\x3e\x20\x63\x6f\156\146\x69\147\x75\162\141\x74\151\157\156\x2e");
        W5:
        if (!(false === strpos($sX, "\x40"))) {
            goto cG;
        }
        MO_Oauth_Debug::mo_oauth_log("\x4d\141\160\160\x65\x64\x20\x45\155\x61\151\x6c\40\141\164\x74\162\x69\x62\x75\164\x65\40\x64\x6f\x65\163\40\x6e\157\164\40\x63\157\x6e\x74\x61\151\x6e\x20\166\141\154\x69\144\x20\x65\155\x61\x69\x6c\x2e");
        $UY->handle_error("\x4d\141\160\160\145\144\40\105\x6d\141\151\x6c\x20\x61\x74\x74\x72\x69\x62\x75\164\x65\40\144\157\x65\x73\x20\x6e\157\x74\x20\x63\157\156\164\x61\x69\156\40\166\141\154\151\144\40\x65\155\141\x69\154\56");
        wp_die("\x4d\x61\160\160\145\x64\40\105\x6d\141\x69\154\x20\141\x74\x74\162\151\142\x75\x74\145\40\144\x6f\145\x73\40\156\157\164\40\143\157\156\x74\141\x69\x6e\40\166\141\154\x69\144\x20\x65\155\141\x69\154\56");
        cG:
        $user = get_user_by("\154\157\147\151\156", $sX);
        if ($user) {
            goto go;
        }
        $user = get_user_by("\x65\x6d\141\x69\x6c", $sX);
        go:
        if ($user) {
            goto pu;
        }
        $gw = 0;
        if ($UY->mo_oauth_hbca_xyake()) {
            goto d0;
        }
        $user = $UY->mo_oauth_hjsguh_kiishuyauh878gs($sX, $oK);
        goto vD;
        d0:
        if ($UY->mo_oauth_client_get_option("\x6d\157\137\x6f\x61\165\x74\150\x5f\x66\154\x61\x67") !== true) {
            goto yV;
        }
        $bc = base64_decode("\120\x47\122\160\144\151\x42\172\x64\x48\154\x73\132\x54\60\156\144\x47\126\64\144\x43\61\x68\142\x47\154\x6e\x62\x6a\x70\152\x5a\x57\65\60\x5a\x58\111\67\112\x7a\64\x38\x59\x6a\x35\x56\143\x32\x56\x79\x49\x45\106\152\131\62\71\x31\142\156\x51\x67\132\107\71\x6c\x63\171\102\x75\x62\x33\121\x67\132\130\x68\160\x63\x33\x51\x75\120\103\71\x69\120\x6a\x77\x76\x5a\107\x6c\62\x50\x6a\x78\151\143\x6a\x34\70\143\62\61\150\x62\107\x77\53\126\x47\150\x70\x63\171\102\x32\132\130\112\172\141\x57\x39\165\111\110\116\x31\x63\110\x42\x76\143\156\x52\172\x49\105\106\x31\144\107\x38\x67\x51\x33\112\x6c\x59\x58\x52\154\111\106\126\x7a\132\x58\111\x67\132\x6d\x56\x68\x64\110\126\171\x5a\x53\102\x31\143\110\122\x76\x49\104\105\x77\111\x46\126\172\x5a\x58\112\x7a\x4c\151\102\x51\142\x47\x56\x68\143\62\125\147\144\130\x42\156\143\155\106\153\x5a\123\102\60\142\x79\x42\60\x61\x47\x55\x67\141\x47\154\156\x61\x47\126\x79\x49\x48\132\154\143\156\x4e\160\142\62\64\x67\142\62\131\x67\x64\107\150\x6c\x49\x48\102\163\144\127\x64\x70\142\x69\x42\60\142\171\x42\x6c\x62\x6d\x46\x69\142\x47\x55\x67\131\130\126\60\142\x79\x42\x6a\x63\155\126\x68\144\x47\x55\x67\x64\130\116\154\x63\x69\x42\155\142\63\x49\x67\x64\x57\65\163\x61\x57\61\x70\144\107\x56\x6b\x49\x48\x56\x7a\132\130\x4a\172\111\107\x39\x79\x49\x47\x46\x6b\x5a\x43\102\61\143\x32\126\171\x49\x47\x31\150\142\156\x56\x68\142\x47\170\x35\114\x6a\167\x76\x63\62\61\150\x62\107\x77\53");
        $UY->handle_error($bc);
        MO_Oauth_Debug::mo_oauth_log($bc);
        wp_die($bc);
        goto iA;
        yV:
        $user = $UY->mo_oauth_jhuyn_jgsukaj($sX, $oK);
        iA:
        vD:
        goto um;
        pu:
        $gw = $user->ID;
        um:
        if (!$user) {
            goto Q0;
        }
        wp_set_current_user($user->ID);
        MO_Oauth_Debug::mo_oauth_log("\x55\x73\x65\x72\x20\x46\x6f\165\156\144");
        $yL = false;
        $yL = apply_filters("\155\x6f\x5f\x72\145\155\x65\155\142\x65\162\137\155\145", $yL);
        if (!$yL) {
            goto LD;
        }
        MO_Oauth_Debug::mo_oauth_log("\x52\145\155\145\155\142\x65\162\x20\101\144\144\x6f\156\x20\x61\143\x74\151\166\141\164\145\x64");
        LD:
        wp_set_auth_cookie($user->ID, $yL);
        MO_Oauth_Debug::mo_oauth_log("\x55\163\145\162\x20\x63\157\157\x6b\x69\x65\x20\x73\x65\164");
        $user = get_user_by("\111\104", $user->ID);
        do_action("\167\160\x5f\154\157\147\x69\x6e", $user->user_login, $user);
        wp_safe_redirect(home_url());
        MO_Oauth_Debug::mo_oauth_log("\x55\163\145\162\40\122\x65\x64\x69\162\145\143\x74\x65\x64\x20\x74\x6f\x20\x68\x6f\x6d\145\40\165\162\154");
        exit;
        Q0:
    }
    public function get_resource_owner_from_app($Gx, $zy)
    {
        return $this->oauth_handler->get_resource_owner_from_id_token($Gx);
    }
}
