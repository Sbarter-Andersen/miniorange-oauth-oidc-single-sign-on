<?php


namespace MoOauthClient\GrantTypes;

use MoOauthClient\GrantTypes\Implicit;
use MoOauthClient\OauthHandler;
use MoOauthClient\StorageManager;
use MoOauthClient\Base\InstanceHelper;
use MoOauthClient\LoginHandler;
use MoOauthClient\MO_Oauth_Debug;
class Password
{
    const CSS_URL = MOC_URL . "\x63\154\141\163\163\145\x73\x2f\x50\162\145\155\151\x75\155\57\x72\145\x73\157\165\x72\143\x65\x73\x2f\160\167\144\x73\164\x79\x6c\x65\x2e\143\163\x73";
    const JS_URL = MOC_URL . "\x63\154\141\x73\163\x65\x73\57\120\x72\145\x6d\151\165\155\x2f\162\145\x73\157\x75\162\143\145\x73\x2f\x70\x77\x64\x2e\x6a\x73";
    public function __construct($O2 = false)
    {
        if (!$O2) {
            goto AXi;
        }
        return;
        AXi:
        add_action("\x69\156\151\x74", array($this, "\x62\x65\x68\x61\x76\x65"));
    }
    public function inject_ui()
    {
        global $UY;
        wp_enqueue_style("\167\x70\55\x6d\157\x2d\157\x63\x2d\160\167\x64\x2d\x63\163\163", self::CSS_URL, array(), $bB = null, $UC = false);
        $nu = $UY->parse_url($UY->get_current_url());
        $Gt = "\x62\x75\164\164\x6f\x6e";
        if (!isset($nu["\x71\165\x65\162\x79"]["\154\x6f\147\x69\x6e"])) {
            goto WiP;
        }
        return;
        WiP:
        echo "\11\x9\74\144\x69\166\40\x69\144\x3d\x22\160\x61\163\x73\x77\157\x72\x64\x2d\147\x72\x61\x6e\164\55\x6d\x6f\144\x61\x6c\x22\40\143\x6c\141\x73\x73\x3d\x22\160\141\x73\x73\167\x6f\162\x64\55\155\x6f\144\x61\154\40\x6d\157\137\164\x61\142\154\145\x5f\154\x61\x79\157\165\164\x22\x3e\xa\x9\x9\11\x3c\x64\151\x76\40\143\154\x61\x73\163\75\x22\x70\141\x73\x73\x77\157\x72\144\55\x6d\x6f\x64\141\x6c\x2d\x63\157\x6e\164\x65\x6e\x74\x22\76\12\11\x9\x9\11\x3c\x64\x69\166\40\x63\x6c\141\x73\163\x3d\42\x70\x61\163\x73\x77\157\x72\x64\x2d\x6d\x6f\144\x61\x6c\55\150\x65\141\x64\x65\x72\x22\x3e\12\x9\11\11\11\x9\74\144\x69\166\40\143\154\x61\163\x73\75\x22\160\141\163\163\x77\157\162\144\x2d\155\157\144\141\x6c\x2d\x68\145\x61\144\x65\x72\x2d\164\151\x74\154\145\42\76\12\11\x9\11\11\x9\x9\x3c\163\160\141\156\40\x63\x6c\141\x73\163\75\42\160\141\163\163\167\x6f\162\144\55\x6d\x6f\144\141\154\55\143\x6c\x6f\x73\145\42\76\46\164\151\x6d\145\x73\73\74\57\163\160\141\x6e\x3e\12\x9\x9\11\11\x9\x9\x3c\163\x70\141\156\40\x69\x64\75\x22\x70\141\x73\163\167\157\162\x64\x2d\x6d\x6f\144\x61\x6c\x2d\x68\x65\x61\x64\x65\162\x2d\164\x69\x74\x6c\145\55\164\145\170\x74\x22\76\74\57\x73\x70\141\156\76\12\x9\11\x9\x9\11\x3c\x2f\x64\x69\166\x3e\12\x9\x9\11\11\x3c\x2f\x64\151\x76\76\xa\x9\11\x9\x9\74\x66\x6f\x72\x6d\40\x69\x64\x3d\x22\x70\167\x64\147\162\x6e\x74\146\162\x6d\42\76\12\11\x9\11\x9\11\x3c\x69\156\160\x75\x74\40\164\x79\x70\x65\75\42\150\x69\x64\x64\x65\156\42\40\156\x61\x6d\x65\x3d\x22\154\157\147\151\x6e\x22\x20\x76\x61\x6c\x75\x65\75\42\160\167\144\x67\x72\x6e\164\x66\x72\155\x22\76\xa\x9\x9\11\11\x9\x3c\151\x6e\160\x75\164\x20\x74\x79\160\x65\x3d\42\164\145\170\x74\42\x20\143\x6c\x61\163\163\75\42\155\157\x5f\164\x61\x62\154\145\x5f\164\x65\x78\164\142\157\170\42\40\151\144\x3d\42\160\x77\144\147\162\x6e\164\x66\162\x6d\55\x75\156\x6d\146\154\x64\x22\x20\156\141\155\x65\x3d\42\143\141\154\154\x65\162\42\40\160\154\x61\143\x65\150\157\154\144\x65\162\75\x22\125\163\x65\162\x6e\x61\155\x65\x22\76\12\x9\x9\11\11\x9\x3c\151\156\x70\165\164\40\x74\171\160\x65\75\x22\x70\x61\163\x73\x77\x6f\x72\144\42\x20\143\154\141\163\163\x3d\42\155\157\x5f\164\141\x62\x6c\145\x5f\164\145\x78\x74\x62\157\x78\x22\40\x69\x64\75\42\x70\167\144\147\x72\156\164\x66\x72\155\x2d\x70\146\x6c\144\42\x20\x6e\x61\155\x65\x3d\42\x74\x6f\157\154\42\x20\x70\154\x61\x63\145\150\157\x6c\x64\x65\x72\x3d\x22\120\141\x73\163\x77\157\162\x64\x22\76\12\x9\11\11\x9\x9\x3c\151\156\x70\165\x74\x20\x74\x79\x70\x65\x3d\42";
        echo esc_attr($Gt);
        echo "\x22\40\x63\x6c\141\x73\163\x3d\42\x62\165\164\x74\157\156\x20\142\x75\164\x74\x6f\156\55\160\162\x69\155\x61\162\171\40\x62\165\164\164\x6f\156\x2d\154\x61\162\x67\x65\x22\40\x69\144\75\x22\x70\167\x64\x67\162\156\164\146\x72\x6d\55\154\157\x67\x69\156\x22\40\166\x61\154\165\x65\75\x22\x4c\x6f\x67\x69\x6e\42\76\xa\x9\x9\x9\x9\74\x2f\146\157\162\x6d\76\12\x9\x9\x9\74\x2f\x64\151\166\x3e\xa\x9\x9\x3c\x2f\144\151\x76\76\xa\11\11";
    }
    public function inject_behaviour()
    {
        wp_enqueue_script("\x77\160\55\155\x6f\55\157\x63\55\x70\x77\144\55\x6a\163", self::JS_URL, ["\x6a\161\x75\145\162\x79"], $bB = null, $UC = true);
    }
    public function behave($H4 = '', $Rg = '', $zy = '', $Gw = '', $xe = false, $O2 = false, $vd = false)
    {
        global $UY;
        $H4 = !empty($H4) && ctype_xdigit($H4) && strlen($H4) % 2 == 0 ? hex2bin($H4) : false;
        $Rg = !empty($Rg) && ctype_xdigit($Rg) && strlen($Rg) % 2 == 0 ? hex2bin($Rg) : false;
        $zy = !empty($zy) ? $zy : false;
        $Gw = !empty($Gw) ? $Gw : site_url();
        if (!($Rg && !$xe)) {
            goto so6;
        }
        $Rg = wp_unslash($Rg);
        so6:
        if (!(!$H4 || !$Rg || !$zy)) {
            goto uhi;
        }
        $UY->redirect_user(urldecode($Gw));
        exit;
        uhi:
        $pJ = $UY->get_app_by_name($zy);
        if ($pJ) {
            goto btT;
        }
        $gg = $UY->parse_url(urldecode(site_url()));
        $gg["\x71\165\145\162\x79"]["\x65\x72\x72\157\162"] = "\x54\x68\145\162\145\40\151\163\40\156\157\x20\x61\x70\160\x6c\x69\143\x61\164\x69\157\x6e\x20\x63\x6f\x6e\146\x69\147\x75\x72\145\144\40\x66\157\162\40\x74\150\x69\x73\x20\x72\x65\x71\x75\x65\x73\x74";
        $UY->redirect_user($UY->generate_url($gg));
        btT:
        $k0 = $pJ->get_app_config();
        $mE = array("\x67\x72\x61\x6e\164\x5f\x74\x79\160\145" => "\x70\x61\x73\x73\x77\157\x72\x64", "\x63\x6c\151\145\156\x74\137\x69\x64" => $k0["\143\x6c\151\x65\x6e\x74\137\x69\144"], "\x63\154\x69\145\x6e\x74\x5f\x73\145\143\x72\x65\164" => $k0["\143\154\x69\x65\x6e\164\x5f\163\145\143\162\x65\164"], "\x75\x73\145\x72\x6e\x61\x6d\145" => $H4, "\x70\141\x73\x73\167\157\162\144" => $Rg, "\x69\163\137\167\x70\x5f\154\157\x67\151\156" => $O2);
        $Zz = new OauthHandler();
        $Sw = $k0["\141\143\x63\x65\x73\x73\x74\157\153\x65\156\165\x72\x6c"];
        if (!(strpos($Sw, "\147\x6f\x6f\x67\154\145") !== false)) {
            goto yV9;
        }
        $Sw = "\x68\164\x74\160\x73\x3a\57\57\x77\x77\x77\x2e\147\157\x6f\x67\x6c\x65\141\x70\151\163\x2e\x63\157\x6d\x2f\x6f\x61\165\x74\150\62\x2f\166\64\57\164\157\153\x65\156";
        yV9:
        if (!(strpos($Sw, "\163\145\x72\166\151\x63\x65\x73\x2f\x6f\x61\x75\164\x68\x32\57\x74\157\153\x65\156") === false && strpos($Sw, "\x73\141\154\x65\163\146\x6f\x72\143\x65") === false && strpos($k0["\x61\x63\x63\x65\x73\x73\x74\x6f\153\145\156\x75\162\x6c"], "\57\157\141\x6d\57\x6f\x61\x75\164\150\62\x2f\141\x63\x63\x65\163\163\137\x74\157\153\145\x6e") === false)) {
            goto lNh;
        }
        $mE["\x73\x63\x6f\x70\145"] = $pJ->get_app_config("\x73\x63\157\160\145");
        lNh:
        $DL = isset($k0["\x73\145\156\144\137\x68\x65\141\144\145\162\x73"]) ? $k0["\x73\145\156\144\137\150\145\141\x64\x65\162\x73"] : 0;
        $Kh = isset($k0["\x73\x65\156\x64\x5f\x62\157\144\x79"]) ? $k0["\163\x65\x6e\x64\137\142\x6f\144\x79"] : 0;
        do_action("\155\157\137\x67\145\x73\x63\157\154\137\x68\x61\x6e\x64\x6c\145\162", $H4, $Rg, $zy);
        $Jq = $Zz->get_access_token($Sw, $mE, $DL, $Kh);
        if (!is_wp_error($Jq)) {
            goto h55;
        }
        return $Jq;
        h55:
        MO_Oauth_Debug::mo_oauth_log("\124\x6f\x6b\x65\156\40\122\x65\x73\160\x6f\156\163\145\x20\122\x65\143\x65\151\x76\145\144\40\75\76\40");
        MO_Oauth_Debug::mo_oauth_log($Jq);
        if ($Jq) {
            goto LED;
        }
        $kC = new \WP_Error();
        $kC->add("\x69\156\x76\x61\x6c\x69\144\137\x70\x61\x73\163\x77\157\x72\x64", __("\74\x73\x74\x72\x6f\x6e\x67\76\105\122\122\x4f\122\x3c\57\x73\x74\162\157\x6e\147\76\72\x20\111\156\143\x6f\x72\x72\x65\143\164\40\105\155\x61\x69\x6c\x20\x61\144\x64\162\x65\x73\163\40\157\x72\x20\x50\x61\163\x73\167\157\162\144\56"));
        return $kC;
        LED:
        $uX = isset($Jq["\x61\143\x63\x65\x73\x73\x5f\164\157\x6b\145\x6e"]) ? $Jq["\141\x63\143\x65\163\x73\x5f\x74\x6f\x6b\145\156"] : false;
        $Gx = isset($Jq["\x69\144\137\164\x6f\153\x65\156"]) ? $Jq["\x69\144\x5f\164\157\153\x65\x6e"] : false;
        $s8 = isset($Jq["\164\x6f\153\145\x6e"]) ? $Jq["\164\x6f\153\145\156"] : false;
        $vw = [];
        if (false !== $Gx || false !== $s8) {
            goto T1Z;
        }
        if ($uX) {
            goto a4x;
        }
        $UY->handle_error("\111\156\x76\141\154\151\144\40\x74\157\x6b\145\x6e\40\x72\145\x63\145\x69\166\145\144\56");
        MO_Oauth_Debug::mo_oauth_log("\105\162\162\x6f\162\x20\x66\162\x6f\155\x20\x54\x6f\153\145\156\x20\105\x6e\x64\x70\x6f\x69\156\x74\x20\x3d\x3e\x20\111\156\x76\141\x6c\x69\144\x20\x74\157\x6b\145\x6e\x20\162\x65\143\145\x69\166\x65\x64");
        exit("\x49\x6e\166\x61\154\x69\x64\x20\164\157\153\145\x6e\x20\162\145\x63\x65\x69\x76\x65\144\56");
        a4x:
        goto l0p;
        T1Z:
        $tw = '';
        if (!(false !== $s8)) {
            goto rJM;
        }
        $tw = "\164\157\153\145\x6e\x3d" . $s8;
        rJM:
        if (!(false !== $Gx)) {
            goto buZ;
        }
        $tw = "\x69\x64\x5f\164\x6f\x6b\x65\156\x3d" . $Gx;
        buZ:
        $Zj = new Implicit($tw);
        if (!is_wp_error($Zj)) {
            goto TD9;
        }
        $UY->handle_error($Zj->get_error_message());
        MO_Oauth_Debug::mo_oauth_log($Zj->get_error_message());
        wp_die(wp_kses($Zj->get_error_message(), \mo_oauth_get_valid_html()));
        exit("\x50\x6c\x65\x61\x73\x65\40\x74\x72\x79\40\x4c\157\x67\x67\151\x6e\147\x20\151\156\x20\x61\147\x61\151\x6e\56");
        TD9:
        $dx = $Zj->get_jwt_from_query_param();
        $vw = $dx->get_decoded_payload();
        l0p:
        $AG = $k0["\x72\x65\163\x6f\x75\x72\143\x65\157\167\x6e\145\x72\144\x65\x74\x61\x69\154\163\x75\162\x6c"];
        if (!(substr($AG, -1) === "\75")) {
            goto l8D;
        }
        $AG .= $uX;
        l8D:
        if (!(strpos($AG, "\147\157\157\147\154\x65") !== false)) {
            goto Z2w;
        }
        $AG = "\150\x74\x74\160\163\x3a\x2f\x2f\x77\x77\167\56\x67\x6f\157\147\154\x65\x61\160\x69\163\56\143\157\x6d\x2f\x6f\x61\x75\164\x68\x32\57\166\x31\x2f\165\163\145\162\x69\156\146\x6f";
        Z2w:
        if (empty($zy)) {
            goto DpF;
        }
        $pJ = $UY->get_app_by_name($zy);
        $UY->mo_oauth_client_update_option("\x6d\157\x5f\157\141\165\x74\x68\137\x63\165\162\162\x65\x6e\164\x5f\141\160\x70\x6c\x69\143\141\164\x69\157\x6e", $pJ);
        DpF:
        if (empty($AG)) {
            goto ITr;
        }
        $vw = $Zz->get_resource_owner($AG, $uX);
        ITr:
        MO_Oauth_Debug::mo_oauth_log("\x52\x65\x73\157\x75\x72\143\145\x20\117\x77\x6e\145\x72\x20\x3d\76\40");
        MO_Oauth_Debug::mo_oauth_log($vw);
        $Lx = new InstanceHelper();
        $kQ = $Lx->get_login_handler_instance();
        $uQ = [];
        $rG = new LoginHandler();
        $lU = $rG->dropdownattrmapping('', $vw, $uQ);
        $UY->mo_oauth_client_update_option("\155\x6f\x5f\x6f\141\x75\164\x68\137\141\164\164\162\x5f\156\141\155\145\x5f\x6c\x69\x73\164" . $zy, $lU);
        if (!$xe) {
            goto Aaa;
        }
        $kQ->handle_group_test_conf($vw, $k0, $uX, false, $xe);
        exit;
        Aaa:
        $blog_id = get_current_blog_id();
        $CW = new StorageManager();
        $CW->add_replace_entry("\x72\145\x64\x69\x72\145\143\164\x5f\x75\x72\x69", $Gw);
        $CW->add_replace_entry("\x62\154\157\x67\137\151\x64", $blog_id);
        $Va = $CW->get_state();
        $user = $kQ->handle_sso($k0["\x61\160\x70\111\x64"], $k0, $vw, $Va, $Jq, $O2);
        if (!$vd) {
            goto dSA;
        }
        $dc = array("\x61\x63\x63\x65\163\163\137\164\157\x6b\145\156" => $Jq["\141\143\x63\145\163\x73\x5f\x74\x6f\x6b\145\x6e"], "\x72\x65\146\x72\145\163\x68\x5f\x74\157\x6b\x65\156" => $Jq["\x72\x65\x66\x72\x65\163\150\x5f\x74\x6f\x6b\x65\156"], "\x75\x73\x65\x72\x5f\x64\151\163\160\154\x61\x79\x5f\x6e\x61\x6d\x65" => $user->data->display_name, "\165\x73\x65\162\x5f\156\151\x63\x65\156\141\155\145" => $user->data->user_nicename, "\x75\x73\x65\162\137\x65\x6d\141\x69\x6c" => $user->data->user_email, "\165\163\x65\x72\x5f\x69\144" => $user->data->ID);
        error_log("\x72\145\164\165\x72\156\x69\156\x67\x20\162\145\163\x70\157\x6e\163\145\x20\164\x6f\40\102\165\x64\x64\x79\x42\157\163\163\x20\x41\160\x70\x20\72\x20" . print_r($dc, 1));
        return rest_ensure_response($dc);
        dSA:
        if (!$O2) {
            goto UnX;
        }
        return $user;
        UnX:
    }
    public function mo_oauth_wp_login($user, $tu, $EW, $vd = false)
    {
        global $UY;
        $kC = new \WP_Error();
        if (!(empty($tu) || empty($EW))) {
            goto Bpm;
        }
        if (!empty($tu)) {
            goto XuV;
        }
        $kC->add("\145\x6d\160\164\x79\x5f\x75\x73\145\x72\156\141\x6d\145", __("\x3c\x73\164\162\x6f\x6e\x67\76\105\x52\x52\117\122\x3c\57\x73\x74\162\157\x6e\147\x3e\x3a\40\105\x6d\141\151\154\x20\x66\151\x65\154\144\40\x69\x73\40\x65\155\x70\x74\x79\56"));
        XuV:
        if (!empty($EW)) {
            goto FfS;
        }
        $kC->add("\x65\x6d\160\x74\x79\137\160\x61\x73\x73\x77\157\162\144", __("\74\163\164\162\157\156\x67\x3e\x45\x52\x52\117\x52\x3c\57\x73\x74\x72\x6f\156\x67\76\x3a\x20\x50\141\163\x73\167\157\162\x64\x20\146\151\x65\154\x64\x20\x69\x73\40\x65\155\x70\164\171\x2e"));
        FfS:
        return $kC;
        Bpm:
        $zy = $UY->mo_oauth_client_get_option("\x6d\157\x5f\157\x61\165\x74\150\x5f\x65\156\141\x62\x6c\x65\x5f\157\141\165\x74\x68\x5f\x77\x70\x5f\154\157\x67\x69\x6e");
        $user = false;
        if (\username_exists($tu)) {
            goto TPp;
        }
        if (!email_exists($tu)) {
            goto w62;
        }
        $user = get_user_by("\x65\155\x61\151\x6c", $tu);
        w62:
        goto h2o;
        TPp:
        $user = \get_user_by("\x6c\x6f\x67\x69\156", $tu);
        h2o:
        if (!($user && wp_check_password($EW, $user->data->user_pass, $user->ID))) {
            goto gUF;
        }
        return $user;
        gUF:
        if (!(false !== $zy)) {
            goto Oqb;
        }
        if (!($UY->mo_oauth_aemoutcrahsaphtn() == "\x65\x6e\141\x62\154\145\x64")) {
            goto tRh;
        }
        wp_die("\x53\x53\117\40\151\163\x20\156\x6f\x74\40\167\157\162\153\x69\x6e\147\x2e\x20\120\154\x65\x61\x73\x65\x20\143\x6f\x6e\164\x61\143\164\40\x74\x68\x65\40\x61\144\x6d\x69\x6e\151\x73\x74\x72\x61\164\x6f\x72\x2e");
        tRh:
        $WW = '';
        $WW = do_action("\x6d\157\x5f\157\141\x75\164\x68\137\x63\x75\x73\x74\x6f\155\137\x73\x73\x6f", \bin2hex($tu), \bin2hex($EW), $zy, site_url(), false, true, $vd);
        if (empty($WW)) {
            goto KW0;
        }
        return $WW;
        KW0:
        return $this->behave(\bin2hex($tu), \bin2hex($EW), $zy, site_url(), false, true);
        Oqb:
        $kC->add("\x69\156\166\141\154\151\x64\137\160\141\x73\x73\x77\157\162\144", __("\74\x73\164\x72\x6f\156\147\76\105\122\x52\x4f\122\x3c\57\163\164\162\x6f\x6e\147\x3e\x3a\x20\125\163\145\162\x6e\141\x6d\x65\40\157\x72\x20\x50\x61\x73\x73\167\x6f\x72\144\40\151\163\x20\151\156\x76\x61\x6c\x69\144\56"));
        MO_Oauth_Debug::mo_oauth_log($kC);
        return $kC;
    }
}
