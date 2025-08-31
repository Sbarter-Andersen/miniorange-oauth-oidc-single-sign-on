<?php


namespace MoOauthClient\Premium;

use MoOauthClient\Standard\LoginHandler as StandardLoginHandler;
use MoOauthClient\GrantTypes\Implicit;
use MoOauthClient\GrantTypes\Password;
use MoOauthClient\GrantTypes\JWSVerify;
use MoOauthClient\GrantTypes\JWTUtils;
use MoOauthClient\LicenseLibrary\Mo_License_Service;
use MoOauthClient\Premium\MappingHandler;
use MoOauthClient\StorageManager;
use MoOauthClient\MO_Oauth_Debug;
class LoginHandler extends StandardLoginHandler
{
    private $implicit_handler;
    private $app_name = '';
    private $group_mapping_attr = false;
    private $resource_owner = false;
    public function __construct()
    {
        global $UY;
        parent::__construct();
        add_filter("\155\x6f\137\141\x75\164\150\137\x75\x72\x6c\x5f\151\156\164\x65\162\156\x61\x6c", array($this, "\x6d\157\x5f\x6f\141\x75\164\x68\137\143\154\x69\145\x6e\164\137\x67\145\156\145\x72\x61\164\145\x5f\x61\165\164\150\157\x72\x69\172\141\x74\x69\157\x6e\x5f\165\162\x6c"), 5, 2);
        add_action("\167\x70\137\x66\157\x6f\164\x65\x72", array($this, "\x6d\157\x5f\x6f\141\165\164\150\137\x63\154\x69\x65\156\x74\x5f\x69\155\x70\x6c\151\x63\151\164\137\x66\x72\141\x67\155\x65\156\x74\x5f\x68\141\156\x64\154\145\162"));
        add_action("\155\157\137\x6f\x61\x75\x74\x68\137\x72\x65\x73\x74\162\151\x63\x74\137\145\155\x61\x69\154\x73", array($this, "\x6d\157\x5f\x6f\x61\x75\x74\150\137\143\154\151\145\x6e\x74\137\162\145\163\164\162\x69\143\x74\137\145\x6d\x61\x69\154\x73"), 10, 2);
        add_action("\x6d\157\x5f\x6f\x61\165\x74\x68\x5f\x63\x6c\151\x65\x6e\164\137\x6d\x61\160\137\162\157\154\x65\x73", array($this, "\x6d\x6f\x5f\157\141\x75\164\x68\x5f\x63\x6c\151\x65\156\164\137\x6d\141\x70\x5f\x72\x6f\x6c\145\163"), 10, 1);
        add_action("\151\156\151\x74", array($this, "\x64\151\163\141\x62\x6c\x65\137\141\x64\x6d\x69\x6e\137\142\141\x72"));
        $XL = $UY->mo_oauth_client_get_option("\155\157\x5f\157\141\165\x74\150\137\x65\156\x61\142\154\x65\x5f\x6f\141\x75\164\150\x5f\x77\160\x5f\x6c\x6f\147\x69\156");
        if (!$XL) {
            goto yno;
        }
        remove_filter("\141\x75\x74\150\x65\x6e\x74\151\x63\x61\164\x65", "\x77\160\137\x61\165\x74\x68\145\x6e\x74\151\143\141\x74\145\x5f\165\163\145\162\156\x61\x6d\x65\137\x70\x61\163\x73\167\x6f\x72\x64", 20, 3);
        $lz = new Password(true);
        add_filter("\141\165\x74\x68\x65\156\164\151\143\x61\x74\x65", array($lz, "\155\157\x5f\157\141\165\164\150\x5f\x77\160\x5f\154\157\147\151\x6e"), 20, 3);
        yno:
    }
    public function mo_oauth_client_restrict_emails($sX, $gL)
    {
        global $UY;
        $qI = isset($gL["\x72\145\163\164\x72\151\x63\164\145\x64\137\x64\x6f\155\141\x69\156\163"]) ? $gL["\x72\145\163\x74\x72\151\x63\x74\x65\144\137\x64\157\x6d\141\151\156\x73"] : '';
        if (!empty($qI)) {
            goto CU3;
        }
        return;
        CU3:
        MO_Oauth_Debug::mo_oauth_log("\122\x65\163\164\x72\x69\143\164\x65\144\40\x64\x6f\x6d\x61\151\x6e\163\x20\141\x72\145\40\x3d\x3e" . $qI);
        $CR = isset($gL["\141\x6c\154\x6f\x77\x5f\x72\x65\x73\x74\x72\x69\x63\x74\x65\x64\137\144\157\155\141\x69\x6e\x73"]) ? $gL["\x61\x6c\x6c\x6f\167\x5f\162\145\x73\164\x72\151\143\164\x65\144\137\144\157\x6d\x61\x69\x6e\163"] : '';
        if (!empty($CR)) {
            goto tMc;
        }
        $CR = false;
        tMc:
        if (!($CR !== false)) {
            goto zW4;
        }
        MO_Oauth_Debug::mo_oauth_log("\x4f\156\x6c\171\x20\162\x65\x73\164\x72\x69\143\164\145\x64\x20\144\x6f\155\x61\151\x6e\163\x20\141\162\145\40\x61\x6c\154\157\x77\x65\x64\x2e");
        zW4:
        $CR = intval($CR);
        $qI = array_map(function ($Br) {
            return ltrim(trim(strtolower($Br)), "\x40");
        }, explode("\54", $qI));
        $Br = strtolower(substr($sX, strpos($sX, "\x40") + 1));
        $bd = in_array($Br, $qI, false);
        $bd = $CR ? !$bd : $bd;
        $S0 = !empty($qI) && $bd;
        if (!$S0) {
            goto mwC;
        }
        $kC = "\131\x6f\165\x72\40\x65\155\141\151\x6c\x20\144\157\155\141\151\x6e\x20\x69\163\x20\x72\x65\163\164\x72\x69\x63\x74\145\x64\x20\164\157\x20\141\x63\143\145\163\163\40\x74\150\x65\x20\167\x65\x62\x73\x69\x74\x65";
        $UY->handle_error($kC);
        MO_Oauth_Debug::mo_oauth_log("\x45\x6d\141\x69\154\x20\x64\157\155\141\x69\156\x20\151\163\x20\x72\x65\163\164\x72\151\143\x74\145\144\x2c\40\160\x6c\145\141\x73\145\40\x63\157\x6e\x74\141\143\x74\40\x61\x64\155\x69\156\56");
        wp_die($kC);
        mwC:
    }
    public function mo_oauth_client_generate_authorization_url($Sf, $zy)
    {
        global $UY;
        $sk = $UY->parse_url($Sf);
        $gL = $UY->get_app_by_name($zy)->get_app_config();
        $yT = md5(rand());
        setcookie("\x6d\157\137\x6f\141\165\x74\x68\x5f\x6e\x6f\x6e\143\x65", $yT, time() + 120, "\x2f", '', true, true);
        if (isset($gL["\x67\162\141\x6e\164\x5f\164\x79\160\x65"]) && "\111\x6d\160\154\151\143\151\164\x20\107\x72\x61\156\x74" === $gL["\147\162\141\x6e\x74\x5f\164\x79\x70\145"]) {
            goto ICU;
        }
        if (!(isset($gL["\147\x72\x61\x6e\164\x5f\164\171\160\x65"]) && "\x48\171\x62\x72\151\x64\40\x47\x72\141\156\164" === $gL["\147\162\x61\x6e\164\x5f\x74\x79\x70\x65"])) {
            goto RA3;
        }
        MO_Oauth_Debug::mo_oauth_log("\107\x72\x61\x6e\164\x3a\x20\x48\171\142\162\x69\144\x20\107\162\141\x6e\164");
        $dA = isset($gL["\x6d\x6f\x5f\x6f\x61\165\x74\150\x5f\162\145\x73\160\x6f\x6e\163\145\x5f\164\x79\160\x65"]) && !empty($gL["\x6d\157\x5f\157\141\165\x74\x68\137\162\x65\x73\x70\157\x6e\163\145\137\164\171\x70\145"]) ? $gL["\155\x6f\x5f\157\x61\x75\x74\150\x5f\162\x65\x73\160\157\x6e\163\145\137\x74\x79\x70\x65"] : "\x74\157\153\145\156\45\62\x30\151\x64\137\164\157\x6b\145\156\x25\x32\x30\x63\x6f\x64\145";
        $sk["\161\165\145\x72\171"]["\x72\x65\163\160\x6f\156\163\x65\x5f\x74\171\x70\x65"] = $dA;
        return $UY->generate_url($sk);
        RA3:
        goto CSw;
        ICU:
        MO_Oauth_Debug::mo_oauth_log("\x47\x72\141\x6e\164\72\x20\111\x6d\x70\x6c\151\143\151\164\x20\x47\162\x61\156\164");
        $sk["\x71\165\x65\x72\171"]["\156\x6f\156\143\x65"] = $yT;
        $sk["\x71\x75\x65\162\171"]["\162\x65\163\x70\x6f\156\x73\145\137\x74\171\160\145"] = "\164\x6f\x6b\145\x6e";
        $dA = isset($gL["\155\x6f\x5f\157\x61\x75\x74\x68\137\162\x65\163\160\157\156\163\145\x5f\164\x79\x70\x65"]) && !empty($gL["\155\157\137\157\141\165\164\x68\x5f\x72\145\x73\160\157\x6e\163\145\137\x74\171\160\145"]) ? $gL["\155\157\137\157\x61\165\164\x68\137\x72\145\163\160\x6f\x6e\x73\145\137\x74\x79\x70\145"] : "\x74\x6f\x6b\145\156";
        $sk["\161\x75\x65\162\171"]["\x72\x65\x73\x70\x6f\x6e\x73\x65\x5f\164\171\x70\x65"] = $dA;
        return $UY->generate_url($sk);
        CSw:
        return $Sf;
    }
    public function disable_admin_bar()
    {
        global $UY;
        $current_user = wp_get_current_user();
        $gL = $UY->get_plugin_config();
        $t8 = $gL->get_config("\150\x69\144\x65\x5f\141\144\x6d\151\156\x5f\x62\141\162");
        if (!($t8 == "\x31")) {
            goto KPO;
        }
        if (!$current_user->exists()) {
            goto R0k;
        }
        $Le = $current_user->roles;
        if (in_array("\141\x64\155\x69\x6e\151\163\164\x72\x61\x74\157\162", $Le)) {
            goto I5x;
        }
        show_admin_bar(false);
        I5x:
        R0k:
        KPO:
    }
    public function mo_oauth_client_map_roles($mE)
    {
        $k0 = isset($mE["\141\160\160\137\x63\157\156\146\151\x67"]) && !empty($mE["\141\x70\160\x5f\143\157\x6e\x66\x69\x67"]) ? $mE["\141\160\160\x5f\143\157\156\146\151\x67"] : [];
        $gm = isset($k0["\162\x6f\x6c\145\137\155\x61\160\160\151\x6e\x67\x5f\164\x79\x70\145"]) ? $k0["\x72\157\154\145\x5f\155\x61\x70\160\x69\156\x67\137\x74\171\160\145"] : 1;
        $blog_id = get_current_blog_id();
        if ($gm == 1) {
            goto iZ7;
        }
        $UJ = isset($k0["\x6d\157\x5f\x73\x75\142\163\x69\164\x65\137\x72\157\x6c\x65\137\155\141\160\x70\151\156\x67"][$blog_id]["\147\x72\x6f\165\x70\x6e\141\155\x65\x5f\141\x74\164\x72\151\142\165\x74\x65"]) && '' !== $k0["\x6d\x6f\137\x73\x75\x62\x73\151\164\145\x5f\x72\157\154\x65\x5f\155\141\160\160\x69\156\147"][$blog_id]["\x67\162\x6f\165\160\156\x61\155\x65\x5f\x61\x74\164\162\151\x62\x75\164\145"] ? $k0["\x6d\157\x5f\163\x75\x62\x73\151\164\145\x5f\162\x6f\x6c\145\137\155\x61\x70\x70\151\x6e\x67"][$blog_id]["\x67\162\x6f\x75\x70\156\x61\x6d\x65\x5f\141\164\x74\x72\151\142\165\164\x65"] : false;
        goto rBa;
        iZ7:
        $UJ = isset($k0["\x67\162\157\x75\160\x6e\141\x6d\x65\x5f\141\164\164\x72\151\142\x75\x74\x65"]) && '' !== $k0["\147\162\157\x75\x70\x6e\141\x6d\x65\137\141\164\164\x72\x69\142\x75\164\145"] ? $k0["\147\x72\x6f\x75\x70\x6e\x61\x6d\145\x5f\141\x74\x74\x72\151\142\x75\164\x65"] : false;
        rBa:
        $fj = isset($mE["\156\145\167\137\165\x73\145\x72"]) && !empty($mE["\156\x65\167\x5f\165\163\145\x72"]) ? $mE["\156\x65\167\137\x75\163\x65\162"] : 0;
        global $UY;
        $lt = false;
        if (isset($k0["\x65\156\x61\x62\x6c\x65\x5f\162\157\x6c\x65\137\155\141\x70\160\151\156\x67"])) {
            goto f2x;
        }
        $k0["\x65\x6e\141\x62\x6c\x65\137\162\157\154\145\x5f\155\141\160\x70\151\156\147"] = true;
        $lt = true;
        f2x:
        if (isset($k0["\137\155\x61\160\x70\x69\156\x67\x5f\166\141\154\x75\145\137\x64\145\x66\141\165\154\164"])) {
            goto Ey2;
        }
        $k0["\x5f\155\141\160\x70\x69\156\147\137\166\141\154\165\145\x5f\x64\x65\x66\141\x75\x6c\x74"] = "\x73\x75\x62\163\x63\x72\151\142\145\x72";
        $lt = true;
        Ey2:
        if (!boolval($lt)) {
            goto X60;
        }
        if (!(isset($k0["\x63\154\151\145\156\164\137\x63\x72\145\x64\163\x5f\x65\x6e\x63\x72\x70\171\164\145\x64"]) && boolval($k0["\x63\154\x69\145\156\164\x5f\143\x72\x65\144\x73\x5f\145\156\143\162\160\x79\164\x65\x64"]))) {
            goto Vyl;
        }
        $k0["\x63\154\x69\x65\x6e\164\137\x69\x64"] = $UY->mooauthencrypt($k0["\x63\x6c\151\x65\156\x74\x5f\x69\x64"]);
        $k0["\x63\x6c\x69\145\156\x74\137\x73\x65\143\162\x65\x74"] = $UY->mooauthencrypt($k0["\x63\154\x69\145\x6e\x74\x5f\163\x65\x63\162\145\x74"]);
        Vyl:
        $UY->set_app_by_name($mE["\141\160\160\x5f\156\x61\x6d\145"], $k0);
        X60:
        $this->resource_owner = isset($mE["\162\145\163\157\165\x72\x63\x65\137\157\167\156\145\x72"]) && !empty($mE["\162\145\x73\157\165\x72\143\145\137\157\x77\x6e\x65\x72"]) ? $mE["\x72\x65\163\x6f\165\162\143\145\x5f\157\x77\x6e\145\x72"] : [];
        $Tz = array_map("\x74\x72\x69\x6d", explode("\73", $UJ));
        MO_Oauth_Debug::mo_oauth_log("\x47\162\157\x75\160\x20\x6d\141\x70\160\x69\156\147\40\x61\162\162\141\171\40\75\76\40");
        MO_Oauth_Debug::mo_oauth_log($Tz);
        $hq = array();
        foreach ($Tz as $DN) {
            $LF = $this->get_group_mapping_attribute($this->resource_owner, false, $DN);
            if (!(!is_array($LF) && !empty($LF))) {
                goto VXQ;
            }
            $LF = strval($LF);
            if (strpos($LF, "\x3b") !== false) {
                goto cHR;
            }
            $M9 = json_decode($LF, true);
            if (is_array($M9)) {
                goto mKB;
            }
            if ($M9 === NULL || is_numeric($M9)) {
                goto keY;
            }
            $LF = [$M9];
            goto UQj;
            mKB:
            $LF = $M9;
            goto UQj;
            keY:
            $LF = [$LF];
            UQj:
            goto erB;
            cHR:
            $LF = explode("\73", $LF);
            erB:
            VXQ:
            array_push($hq, $LF);
            he2:
        }
        Mrm:
        $hq = array_filter($hq);
        $this->group_mapping_attr = call_user_func_array("\141\x72\x72\x61\x79\137\x6d\145\162\x67\x65", $hq);
        MO_Oauth_Debug::mo_oauth_log("\107\x72\157\x75\160\x20\x6d\141\160\160\151\156\x67\x20\141\164\x74\162\40\x76\141\x6c\x75\145\40\75\76\40");
        MO_Oauth_Debug::mo_oauth_log($this->group_mapping_attr);
        $cl = new MappingHandler(isset($mE["\165\x73\145\x72\137\x69\x64"]) && is_numeric($mE["\x75\x73\145\x72\x5f\x69\144"]) ? intval($mE["\165\163\x65\x72\x5f\x69\144"]) : 0, $k0, isset($this->group_mapping_attr) ? $this->group_mapping_attr : '', isset($mE["\156\145\x77\x5f\x75\163\145\162"]) ? \boolval($mE["\156\145\x77\137\165\x73\145\x72"]) : true);
        $gL = $mE["\x63\157\156\146\x69\x67"];
        if (!($fj || (!isset($gL["\x6b\x65\145\x70\x5f\x65\170\151\163\164\x69\x6e\147\137\x75\x73\145\162\163"]) || 1 !== intval($gL["\153\145\145\160\x5f\145\170\x69\163\164\x69\x6e\x67\x5f\x75\163\145\162\x73"])))) {
            goto YgP;
        }
        $cl->apply_custom_attribute_mapping(is_array($this->resource_owner) ? $this->resource_owner : []);
        MO_Oauth_Debug::mo_oauth_log("\143\165\x73\x74\x6f\155\40\x61\x74\164\x72\x69\x62\x75\x74\x65\x20\155\141\x70\160\151\156\x67\x20\x64\x6f\x6e\145\x2e");
        YgP:
        $yk = false;
        $yk = apply_filters("\155\x6f\x5f\157\141\x75\164\150\137\x63\x6c\x69\x65\156\x74\137\x75\160\144\x61\164\x65\x5f\141\x64\155\151\x6e\137\162\157\154\145", $yk);
        if (!$yk) {
            goto Tp9;
        }
        MO_Oauth_Debug::mo_oauth_log("\101\x64\x6d\151\x6e\40\x52\157\x6c\x65\40\x77\151\154\x6c\40\x62\x65\40\165\x70\144\x61\164\x65\144");
        Tp9:
        if (!(user_can($mE["\165\x73\x65\162\x5f\x69\144"], "\141\144\155\x69\156\151\x73\x74\x72\141\x74\x6f\162") && !$yk)) {
            goto Zq9;
        }
        MO_Oauth_Debug::mo_oauth_log("\101\144\155\151\x6e\40\x52\x6f\154\x65\x20\143\x61\x6e\x20\x6e\x6f\x74\x20\x62\145\40\165\160\x64\141\164\x65\x64");
        return;
        Zq9:
        if ($gm == 1) {
            goto Oxp;
        }
        if (!($fj || !user_can($mE["\x75\x73\x65\162\x5f\151\x64"], "\162\x65\141\144") || !(isset($k0["\x6d\157\137\x73\165\142\x73\151\x74\x65\x5f\x72\157\x6c\145\137\155\141\160\x70\151\x6e\147"][$blog_id]["\153\x65\145\160\137\145\x78\x69\163\164\x69\x6e\x67\137\165\x73\x65\162\137\x72\x6f\154\145\163"]) && 1 === intval($k0["\155\157\x5f\163\x75\x62\x73\151\164\145\137\x72\157\154\145\137\155\x61\x70\160\x69\x6e\x67"][$blog_id]["\x6b\x65\145\x70\137\145\x78\x69\163\164\151\156\x67\x5f\x75\x73\145\162\x5f\162\x6f\154\145\x73"])))) {
            goto D8E;
        }
        $cl->apply_role_mapping(is_array($this->resource_owner) ? $this->resource_owner : []);
        if (!(has_action("\143\165\163\164\157\155\x5f\143\x68\x65\x63\153\x5f\163\165\x70\x65\x72\137\x61\x64\x6d\x69\156") && ($fj || !(isset($k0["\153\145\145\x70\137\x65\170\x69\163\x74\151\156\x67\137\x75\x73\x65\162\x5f\x72\x6f\154\x65\163"][$blog_id]) && 1 === intval($k0["\153\x65\x65\x70\x5f\x65\170\x69\163\164\x69\x6e\x67\x5f\165\x73\x65\x72\x5f\x72\157\154\145\x73"][$blog_id]))))) {
            goto Bsi;
        }
        do_action("\143\165\163\164\x6f\155\x5f\x63\150\x65\x63\x6b\137\163\165\160\x65\x72\x5f\x61\x64\x6d\x69\x6e", $mE["\165\x73\145\162\x5f\x69\144"], $k0["\x6d\157\137\163\165\142\163\x69\164\x65\137\162\x6f\x6c\x65\137\155\141\160\x70\151\x6e\147"][$blog_id]);
        Bsi:
        D8E:
        goto rNt;
        Oxp:
        $cl->apply_role_mapping(is_array($this->resource_owner) ? $this->resource_owner : []);
        if (!(has_action("\x63\x75\163\164\x6f\155\137\x63\150\145\143\153\137\x73\x75\x70\145\x72\x5f\x61\144\155\151\x6e") && ($fj || !(isset($k0["\x6b\145\x65\160\x5f\x65\170\151\163\164\x69\x6e\147\137\165\x73\x65\162\137\x72\x6f\x6c\x65\163"]) && 1 === intval($k0["\x6b\145\x65\x70\137\x65\170\151\163\164\151\x6e\147\137\x75\x73\x65\162\x5f\162\x6f\x6c\145\163"]))))) {
            goto uXP;
        }
        do_action("\x63\165\163\x74\x6f\x6d\137\x63\150\x65\143\x6b\137\163\165\x70\145\162\137\141\144\x6d\151\x6e", $mE["\x75\x73\x65\x72\x5f\151\144"], $k0);
        uXP:
        rNt:
    }
    public function mo_oauth_client_implicit_fragment_handler()
    {
        echo "\11\x9\11\74\x73\x63\162\151\x70\164\x3e\12\11\11\x9\x9\146\165\156\x63\x74\x69\157\x6e\40\x63\157\x6e\166\x65\162\164\137\164\x6f\137\x75\162\x6c\50\x6f\142\152\x29\x20\x7b\xa\11\x9\11\11\11\x72\145\x74\165\162\156\40\x4f\x62\152\145\x63\x74\12\x9\11\11\x9\11\56\153\x65\171\163\x28\x6f\x62\152\x29\12\11\x9\x9\11\11\x2e\x6d\x61\x70\x28\x6b\40\x3d\x3e\40\x60\x24\x7b\x65\156\x63\157\144\145\125\122\111\x43\157\155\160\157\156\x65\x6e\x74\x28\153\51\x7d\x3d\44\x7b\145\156\x63\157\144\x65\x55\122\x49\103\157\x6d\x70\157\x6e\x65\156\164\50\x6f\142\x6a\x5b\153\x5d\x29\175\x60\x29\12\11\11\11\x9\11\56\x6a\157\x69\x6e\x28\x27\46\47\x29\x3b\xa\11\11\x9\x9\x7d\12\xa\11\11\11\11\x66\165\x6e\x63\164\x69\157\156\40\160\141\163\163\137\164\157\137\x62\x61\143\x6b\145\156\x64\50\51\x20\173\12\x9\x9\x9\11\x9\x69\146\x28\x77\151\156\x64\x6f\x77\56\154\157\x63\x61\164\x69\157\156\56\150\x61\163\150\x29\x20\x7b\xa\x9\11\x9\x9\11\11\x76\141\x72\40\150\x61\163\150\40\75\40\167\x69\x6e\144\157\167\x2e\154\157\x63\141\164\x69\157\x6e\56\150\141\x73\150\73\12\x9\x9\11\x9\x9\11\166\141\162\40\145\154\145\x6d\145\x6e\164\163\40\75\x20\x7b\x7d\x3b\xa\11\x9\x9\x9\x9\11\150\x61\x73\x68\56\x73\x70\x6c\x69\x74\50\x22\43\x22\x29\133\61\135\56\x73\x70\154\151\164\50\42\46\42\51\x2e\x66\157\x72\105\x61\x63\150\50\x65\154\145\155\x65\156\164\x20\75\76\x20\x7b\12\11\x9\11\11\11\11\11\166\x61\162\40\x76\141\x72\163\x20\x3d\x20\145\x6c\145\155\x65\x6e\x74\x2e\163\160\154\x69\x74\50\42\75\42\x29\x3b\xa\x9\11\x9\x9\x9\x9\11\x65\154\x65\x6d\x65\x6e\x74\x73\133\166\141\162\x73\x5b\x30\135\x5d\x20\75\x20\x76\x61\x72\163\x5b\61\135\73\xa\x9\11\11\x9\x9\11\175\51\73\12\x9\11\11\11\11\11\x69\146\x28\x28\x22\141\x63\x63\x65\x73\163\x5f\164\x6f\153\x65\156\x22\40\x69\156\x20\x65\x6c\145\x6d\145\156\164\x73\x29\x20\174\174\x20\50\42\151\x64\x5f\x74\x6f\153\145\x6e\x22\x20\151\x6e\40\145\x6c\x65\x6d\x65\156\164\163\51\40\x7c\174\x20\x28\x22\164\157\153\145\x6e\x22\40\x69\x6e\40\145\x6c\x65\x6d\x65\x6e\x74\163\x29\51\40\173\12\11\11\x9\x9\11\11\11\x69\x66\x28\x77\151\x6e\x64\x6f\x77\x2e\x6c\157\x63\141\164\x69\157\156\56\x68\x72\145\146\56\151\156\x64\x65\x78\117\x66\x28\x22\77\42\x29\x20\41\x3d\x3d\40\55\x31\51\40\173\xa\x9\x9\x9\x9\x9\11\x9\x9\167\x69\x6e\x64\x6f\167\x2e\x6c\x6f\x63\141\164\x69\x6f\156\x20\75\40\x28\x77\151\156\x64\157\167\56\154\x6f\x63\x61\x74\x69\x6f\156\56\150\162\145\x66\56\163\x70\154\x69\x74\50\x22\77\x22\x29\x5b\60\x5d\x20\53\40\167\x69\156\144\x6f\167\56\154\157\x63\141\164\151\157\156\56\150\141\163\x68\51\56\x73\160\154\x69\164\x28\47\43\x27\51\133\60\x5d\40\53\x20\42\77\x22\x20\53\40\x63\157\x6e\x76\145\162\x74\x5f\164\157\137\x75\x72\x6c\50\145\x6c\145\x6d\145\x6e\x74\x73\x29\73\xa\11\x9\11\11\x9\11\x9\175\x20\x65\x6c\x73\145\x20\x7b\xa\x9\11\x9\11\11\x9\x9\11\x77\x69\156\144\x6f\167\56\x6c\157\143\x61\x74\x69\157\156\40\75\40\167\151\x6e\144\x6f\167\x2e\154\157\143\x61\x74\151\x6f\x6e\x2e\150\162\x65\x66\56\163\160\x6c\151\164\50\47\x23\x27\51\x5b\x30\x5d\x20\x2b\x20\x22\x3f\42\40\x2b\40\x63\x6f\156\166\x65\162\164\137\164\157\x5f\x75\162\154\50\x65\x6c\x65\155\145\156\x74\163\51\x3b\xa\11\x9\11\11\11\11\x9\x7d\12\x9\11\11\x9\x9\x9\x7d\xa\11\x9\11\11\11\175\12\11\11\11\11\x7d\xa\xa\11\11\x9\11\x70\141\x73\x73\137\164\x6f\137\142\x61\x63\153\145\156\144\50\x29\x3b\xa\x9\x9\11\74\x2f\x73\x63\x72\x69\x70\x74\76\xa\xa\11\x9";
    }
    private function check_state($Zj)
    {
        global $UY;
        $Va = urldecode($Zj->get_query_param("\163\164\141\x74\x65"));
        $Va = str_replace("\45\63\x64", "\75", $Va);
        if (!empty($Va)) {
            goto pTp;
        }
        if (isset($_COOKIE["\x73\x74\141\164\145\137\x70\x61\x72\x61\x6d"])) {
            goto EF0;
        }
        if (isset($_GET["\163\x74\141\164\145"]) && !empty($_GET["\163\x74\x61\164\x65"])) {
            goto Get;
        }
        $N6 = new StorageManager();
        if (!is_multisite()) {
            goto XyC;
        }
        $N6->add_replace_entry("\142\x6c\x6f\x67\137\x69\x64", 1);
        XyC:
        $pJ = $UY->get_app_by_name();
        $zy = isset($_GET["\x61\160\x70\137\156\141\x6d\x65"]) ? sanitize_text_field(wp_unslash($_GET["\141\160\x70\137\156\x61\x6d\x65"])) : $pJ->get_app_name();
        $gL = $pJ->get_app_config();
        $eu = $gL["\162\x65\144\x69\162\145\143\x74\x5f\x75\162\x69"];
        $U7 = parse_url($eu);
        if (!(isset($gL["\x67\162\x61\x6e\164\137\x74\x79\x70\145"]) && $gL["\x67\162\x61\156\164\137\x74\x79\160\145"] === "\x41\165\164\150\157\162\x69\172\x61\164\x69\157\156\x20\103\157\x64\x65\40\x47\162\x61\x6e\x74" && isset($_SERVER["\122\105\121\x55\x45\x53\x54\x5f\x55\x52\x49"]) && strpos(trim($U7["\160\x61\x74\150"]), urldecode($_SERVER["\122\x45\x51\125\105\x53\x54\137\125\122\111"])) === false)) {
            goto vNB;
        }
        return;
        vNB:
        $N6->add_replace_entry("\141\160\x70\156\x61\x6d\145", $zy);
        $Va = $N6->get_state();
        goto a9c;
        EF0:
        $Va = sanitize_text_field(wp_unslash($_COOKIE["\x73\x74\x61\x74\145\x5f\x70\141\x72\141\155"]));
        goto a9c;
        Get:
        $Va = sanitize_text_field(wp_unslash($_GET["\x73\164\141\164\x65"]));
        a9c:
        pTp:
        $CW = new StorageManager($Va);
        if (!is_wp_error($CW)) {
            goto GZV;
        }
        $UY->handle_error($CW->get_error_message());
        wp_die(wp_kses($CW->get_error_message(), \mo_oauth_get_valid_html()));
        GZV:
        $pF = $CW->get_value("\x75\151\x64");
        if (!($pF && MO_UID === $pF)) {
            goto iLL;
        }
        $this->app_name = $CW->get_value("\x61\x70\160\156\x61\x6d\145");
        return $CW;
        iLL:
        return false;
    }
    public function mo_oauth_login_validate()
    {
        if (isset($_REQUEST["\x6d\x6f\137\154\x6f\x67\151\156\137\160\x6f\x70\165\160"]) && 1 == sanitize_text_field(wp_unslash($_REQUEST["\x6d\157\137\154\157\x67\151\x6e\x5f\x70\157\160\165\x70"]))) {
            goto QGU;
        }
        parent::mo_oauth_login_validate();
        global $UY;
        if (!(isset($_REQUEST["\x74\x6f\x6b\145\156"]) && !empty($_REQUEST["\x74\x6f\153\x65\x6e"]) || isset($_REQUEST["\151\144\x5f\x74\x6f\153\x65\156"]) && !empty($_REQUEST["\151\144\137\164\157\x6b\145\x6e"]))) {
            goto ykb;
        }
        if (!(isset($_REQUEST["\x74\x6f\153\145\x6e"]) && !empty($_REQUEST["\x74\x6f\x6b\145\x6e"]))) {
            goto NRl;
        }
        $QK = $UY->is_valid_jwt(sanitize_text_field(wp_unslash(urldecode($_REQUEST["\164\x6f\153\145\156"]))));
        if ($QK) {
            goto mdm;
        }
        return;
        mdm:
        NRl:
        if (!(isset($_REQUEST["\156\157\156\143\145"]) && (isset($_COOKIE["\x6d\x6f\137\x6f\141\165\164\150\x5f\156\157\156\143\145"]) && sanitize_text_field(wp_unslash($_COOKIE["\155\x6f\137\157\x61\165\x74\150\x5f\x6e\157\x6e\x63\x65"])) != sanitize_text_field(wp_unslash($_REQUEST["\x6e\157\x6e\x63\145"]))))) {
            goto v1m;
        }
        $UY->handle_error("\x4e\x6f\x6e\143\x65\40\x76\145\162\x69\146\151\143\141\164\151\157\156\40\x69\163\40\x66\x61\x69\154\x65\x64\x2e\40\120\x6c\x65\x61\163\145\x20\x63\157\x6e\x74\x61\x63\164\40\164\x6f\40\171\x6f\165\x72\x20\141\144\155\151\x6e\151\x73\164\x72\141\164\157\x72\56");
        wp_die("\x4e\x6f\156\x63\145\x20\x76\145\162\151\146\x69\143\141\x74\x69\157\x6e\40\151\x73\x20\x66\x61\151\x6c\x65\144\56\40\x50\154\145\141\163\145\40\143\157\156\x74\141\x63\x74\x20\164\157\x20\x79\x6f\x75\x72\40\141\x64\155\x69\x6e\x69\163\x74\x72\141\x74\x6f\162\x2e");
        exit;
        v1m:
        $Zj = new Implicit(isset($_SERVER["\x51\125\x45\122\131\137\x53\124\x52\111\x4e\107"]) ? sanitize_text_field(wp_unslash($_SERVER["\121\125\105\122\131\x5f\x53\x54\x52\111\x4e\x47"])) : '');
        $CW = $this->check_state($Zj);
        if (!(!$CW || !method_exists($CW, "\147\145\164\137\x76\141\154\165\x65"))) {
            goto Csk;
        }
        return new \WP_Error("\x73\164\157\162\141\x67\145\137\155\141\156\141\x67\x65\x72\137\145\162\x72\x6f\162", "\123\x74\157\x72\x61\x67\145\x20\x6d\x61\x6e\x61\147\x65\162\x20\156\x6f\164\x20\141\166\x61\151\x6c\141\142\x6c\145\40\x6f\x72\40\x69\x6e\x76\x61\154\x69\144\56");
        Csk:
        $k0 = $UY->get_app_by_name($CW->get_value("\141\160\x70\x6e\141\x6d\145"));
        $k0 = $k0 ? $k0->get_app_config() : false;
        if ($CW) {
            goto q56;
        }
        $pt = "\x53\x74\x61\164\x65\x20\120\141\x72\x61\x6d\145\x74\x65\162\40\144\151\144\x20\x6e\x6f\x74\x20\166\x65\162\x69\146\x79\56\x20\x50\x6c\145\141\163\x65\x20\x54\162\x79\x20\x4c\157\147\147\x69\156\x67\40\151\x6e\40\x61\x67\x61\x69\156\x2e";
        $UY->handle_error($pt);
        MO_Oauth_Debug::mo_oauth_log("\x53\164\141\164\x65\x20\120\x61\x72\141\x6d\x65\x74\x65\x72\x20\144\151\144\x20\x6e\157\164\40\x76\x65\x72\151\146\171\56\x20\120\154\145\x61\x73\145\40\124\162\171\40\114\157\147\147\x69\x6e\x67\x20\151\156\40\141\x67\141\x69\x6e\x31\x2e");
        wp_die($pt);
        q56:
        if (!is_wp_error($Zj)) {
            goto LG1;
        }
        $UY->handle_error($Zj->get_error_message());
        wp_die(wp_kses($Zj->get_error_message(), \mo_oauth_get_valid_html()));
        MO_Oauth_Debug::mo_oauth_log("\x50\154\x65\x61\x73\x65\x20\x74\x72\x79\x20\x4c\157\147\147\151\x6e\x67\x20\151\156\x20\141\147\141\151\x6e\x2e");
        exit("\120\154\145\141\x73\x65\40\x74\x72\x79\40\x4c\157\x67\x67\x69\x6e\x67\40\x69\156\x20\141\147\x61\x69\156\x2e");
        LG1:
        if (!($Zj->get_query_param("\x61\x63\143\x65\x73\163\137\164\157\x6b\x65\x6e") && $k0["\x61\160\160\137\x74\171\x70\145"] == "\157\141\x75\164\x68")) {
            goto E2V;
        }
        $aa = isset($_COOKIE["\x73\x74\141\x74\145\x5f\x70\141\x72\141\155"]) ? sanitize_text_field(wp_unslash($_COOKIE["\x73\x74\141\x74\145\137\160\x61\x72\x61\155"])) : '';
        $JX = isset($_REQUEST["\163\164\141\164\145"]) ? sanitize_text_field(wp_unslash($_REQUEST["\x73\x74\x61\x74\x65"])) : '';
        $Va = !empty($aa) ? $aa : $JX;
        if (!empty($Va)) {
            goto cpE;
        }
        return;
        cpE:
        $CW = new StorageManager($Va);
        if (!empty($CW->get_value("\141\160\160\156\141\155\145"))) {
            goto kym;
        }
        return;
        kym:
        $this->check_access_token();
        return;
        E2V:
        $dx = $Zj->get_jwt_from_query_param();
        if (!is_wp_error($dx)) {
            goto OeA;
        }
        $UY->handle_error($dx->get_error_message());
        MO_Oauth_Debug::mo_oauth_log($dx->get_error_message());
        wp_die(wp_kses($dx->get_error_message(), \mo_oauth_get_valid_html()));
        OeA:
        MO_Oauth_Debug::mo_oauth_log("\x4a\x57\x54\x20\x54\157\x6b\x65\156\40\x75\x73\x65\x64\x20\x66\x6f\x72\40\x6f\x62\x74\141\x69\156\151\156\x67\x20\x72\x65\x73\157\x75\162\143\145\40\x6f\x77\156\x65\x72\40\75\76\x20");
        MO_Oauth_Debug::mo_oauth_log($dx);
        $vw = $this->handle_jwt($dx);
        MO_Oauth_Debug::mo_oauth_log("\122\145\x73\157\165\x72\x63\x65\x20\117\167\x6e\145\162\x20\75\76\x20");
        MO_Oauth_Debug::mo_oauth_log($vw);
        if (!is_wp_error($vw)) {
            goto vkx;
        }
        $UY->handle_error($vw->get_error_message());
        wp_die(wp_kses($vw->get_error_message(), \mo_oauth_get_valid_html()));
        vkx:
        if ($k0) {
            goto EUD;
        }
        $s0 = "\123\164\x61\x74\145\x20\x50\x61\x72\141\x6d\x65\x74\145\x72\40\x64\x69\144\x20\156\157\x74\40\x76\145\162\x69\x66\x79\x2e\40\120\154\x65\141\163\x65\x20\x54\162\171\x20\114\157\x67\147\x69\x6e\x67\x20\151\156\40\x61\x67\x61\151\156\62\56";
        $UY->handle_error($s0);
        MO_Oauth_Debug::mo_oauth_log("\123\x74\141\x74\145\x20\120\141\162\141\x6d\145\164\145\162\x20\x64\x69\144\40\156\157\x74\x20\x76\x65\162\151\x66\171\x2e\x20\120\154\145\141\163\x65\40\124\x72\x79\40\114\157\147\147\x69\x6e\x67\40\151\156\x20\141\147\x61\151\x6e\56");
        wp_die($s0);
        EUD:
        if ($vw) {
            goto D33;
        }
        $Ln = "\x4a\127\124\x20\x53\x69\x67\x6e\141\x74\165\162\145\40\x64\x69\x64\40\x6e\x6f\164\40\166\x65\x72\x69\146\x79\56\x20\120\x6c\x65\141\163\x65\40\124\x72\x79\x20\114\x6f\x67\147\151\x6e\147\40\x69\x6e\40\141\147\141\x69\x6e\x2e";
        $UY->handle_error($Ln);
        MO_Oauth_Debug::mo_oauth_log("\x4a\x57\124\x20\123\151\x67\x6e\x61\x74\165\162\145\x20\144\x69\x64\x20\156\157\164\40\x76\145\162\151\146\x79\x2e\40\120\x6c\145\x61\163\145\40\124\x72\171\x20\x4c\x6f\147\147\x69\x6e\x67\40\x69\x6e\x20\141\x67\x61\151\x6e\56");
        wp_die($Ln);
        D33:
        $xd = $CW->get_value("\x74\145\163\164\137\x63\157\156\x66\x69\x67");
        $this->resource_owner = $vw;
        $this->handle_group_details($Zj->get_query_param("\141\x63\x63\145\163\x73\137\x74\157\153\145\x6e"), isset($k0["\x67\162\x6f\165\160\144\x65\x74\x61\151\154\163\x75\x72\154"]) ? $k0["\147\x72\157\165\x70\x64\x65\164\141\151\154\x73\165\162\154"] : '', isset($k0["\147\x72\157\x75\x70\156\141\155\145\137\x61\164\x74\x72\x69\142\x75\164\x65"]) ? $k0["\x67\x72\157\x75\160\x6e\141\155\x65\137\x61\164\164\x72\151\x62\x75\164\x65"] : '', $xd);
        $uQ = [];
        $lU = $this->dropdownattrmapping('', $vw, $uQ);
        $UY->mo_oauth_client_update_option("\155\x6f\x5f\157\141\165\x74\x68\137\x61\x74\x74\162\137\x6e\141\155\145\137\154\151\x73\x74" . $k0["\165\x6e\151\x71\165\x65\137\x61\160\x70\x69\144"], $lU);
        $UY->update_test_config_result($k0["\165\x6e\151\161\165\145\137\141\x70\160\151\x64"], $vw);
        if (!($xd && '' !== $xd)) {
            goto kaQ;
        }
        $this->render_test_config_output($vw);
        exit;
        kaQ:
        MO_Oauth_Debug::mo_oauth_log("\102\x65\146\x6f\162\145\x20\150\x61\156\x64\x6c\145\x20\x73\163\157\x31");
        $this->handle_sso($k0["\165\x6e\x69\x71\165\x65\x5f\x61\160\160\151\x64"], $k0, $vw, $CW->get_state(), $Zj->get_query_param());
        ykb:
        if (!(isset($_REQUEST["\150\165\x62\x6c\145\x74"]) || isset($_REQUEST["\160\x6f\162\164\x61\154\x5f\144\x6f\155\141\x69\156"]))) {
            goto CPJ;
        }
        return;
        CPJ:
        if (!(isset($_REQUEST["\141\143\143\145\163\163\137\x74\x6f\153\145\x6e"]) && '' !== $_REQUEST["\141\143\x63\145\x73\x73\137\x74\157\x6b\145\156"])) {
            goto Kuz;
        }
        $aa = isset($_COOKIE["\x73\x74\x61\x74\x65\137\160\141\162\x61\x6d"]) ? sanitize_text_field(wp_unslash($_COOKIE["\163\x74\x61\x74\145\x5f\x70\x61\x72\x61\155"])) : '';
        $JX = isset($_REQUEST["\x73\x74\x61\164\x65"]) ? sanitize_text_field(wp_unslash($_REQUEST["\x73\x74\x61\164\145"])) : '';
        $Va = !empty($aa) ? $aa : $JX;
        if (!empty($Va)) {
            goto xOB;
        }
        return;
        xOB:
        $CW = new StorageManager($Va);
        if (!empty($CW->get_value("\141\x70\x70\x6e\141\155\145"))) {
            goto xNZ;
        }
        return;
        xNZ:
        $this->check_access_token();
        Kuz:
        if (!(isset($_REQUEST["\x6c\x6f\x67\x69\156"]) && "\x70\167\144\x67\x72\x6e\x74\x66\x72\155" === sanitize_text_field(wp_unslash($_REQUEST["\154\157\147\x69\156"])))) {
            goto vAp;
        }
        $lz = new Password();
        $H4 = isset($_REQUEST["\x63\x61\x6c\154\x65\x72"]) && !empty($_REQUEST["\143\141\154\154\145\x72"]) ? sanitize_text_field(wp_unslash($_REQUEST["\143\141\x6c\x6c\x65\162"])) : false;
        $Rg = isset($_REQUEST["\x74\x6f\157\154"]) && !empty($_REQUEST["\x74\x6f\x6f\x6c"]) ? sanitize_text_field(wp_unslash($_REQUEST["\164\x6f\x6f\154"])) : false;
        $zy = isset($_REQUEST["\x61\x70\160\x5f\156\x61\155\x65"]) && !empty($_REQUEST["\x61\160\x70\x5f\x6e\x61\155\x65"]) ? sanitize_text_field(wp_unslash($_REQUEST["\x61\160\160\x5f\156\x61\x6d\145"])) : '';
        if (!($zy == '')) {
            goto kdF;
        }
        $va = "\x4e\157\x20\x73\x75\x63\150\x20\141\160\160\x20\x66\x6f\x75\x6e\x64\x20\x63\157\x6e\x66\151\x67\x75\162\145\144\56\x20\120\x6c\x65\x61\163\x65\40\x63\150\145\x63\153\x20\151\146\40\171\157\165\x20\x61\x72\145\x20\x73\145\156\x64\x69\x6e\x67\40\x74\x68\145\x20\x63\x6f\162\162\145\143\164\x20\141\160\160\x6c\x69\x63\x61\164\151\x6f\156\40\x6e\141\x6d\x65";
        $UY->handle_error($va);
        wp_die(wp_kses($va, \mo_oauth_get_valid_html()));
        exit;
        kdF:
        $mI = $UY->mo_oauth_client_get_option("\155\x6f\137\x6f\141\x75\x74\150\x5f\141\160\160\163\137\x6c\151\x73\x74");
        if (is_array($mI) && isset($mI[$zy])) {
            goto m8v;
        }
        $va = "\116\157\x20\x73\165\x63\x68\40\141\160\x70\40\146\x6f\x75\156\144\x20\143\157\x6e\x66\151\147\x75\162\145\144\x2e\40\x50\154\x65\141\x73\145\40\143\x68\x65\x63\153\40\151\146\40\x79\x6f\165\x20\141\162\x65\40\x73\x65\x6e\144\151\156\x67\x20\164\x68\x65\x20\x63\157\x72\x72\x65\143\x74\x20\141\160\160\137\156\x61\155\x65";
        $UY->handle_error($va);
        wp_die(wp_kses($va, \mo_oauth_get_valid_html()));
        exit;
        m8v:
        $Gw = isset($_REQUEST["\154\x6f\143\x61\x74\151\x6f\156"]) && !empty($_REQUEST["\154\x6f\x63\x61\164\x69\157\156"]) ? $_REQUEST["\154\x6f\x63\141\164\151\157\x6e"] : site_url();
        $xe = isset($_REQUEST["\164\x65\163\x74"]) && !empty($_REQUEST["\164\145\163\x74"]);
        if (!(!$H4 || !$Rg || !$zy)) {
            goto wis;
        }
        $UY->redirect_user(urldecode($Gw));
        wis:
        do_action("\x6d\x6f\137\x6f\x61\x75\164\150\137\x63\x75\x73\164\x6f\155\x5f\x73\163\x6f", $H4, $Rg, $zy, $Gw, $xe);
        $lz->behave($H4, $Rg, $zy, $Gw, $xe);
        vAp:
        goto O0i;
        QGU:
        echo "\11\x9\11\74\x73\143\162\151\160\164\40\164\171\160\x65\x3d\42\164\x65\x78\164\57\x6a\x61\x76\x61\x73\x63\162\x69\160\x74\x22\x3e\xa\11\11\11\166\141\162\x20\x62\141\x73\x65\137\165\162\154\40\75\x20\42";
        echo esc_url(site_url());
        echo "\42\x3b\12\x9\11\11\x76\x61\162\x20\x61\x70\160\x5f\x6e\x61\x6d\145\40\75\x20\42";
        echo esc_attr(sanitize_text_field(wp_unslash($_REQUEST["\x61\160\160\x5f\x6e\141\155\x65"])));
        echo "\42\x3b\xa\x9\x9\11\11\x76\x61\x72\40\155\171\x57\x69\156\x64\157\167\40\x3d\40\167\151\156\144\x6f\167\x2e\157\x70\145\156\50\x20\x62\x61\163\x65\x5f\165\162\x6c\x20\x2b\40\x27\x2f\77\157\x70\164\x69\157\x6e\75\157\x61\x75\x74\x68\162\145\x64\151\x72\145\x63\x74\46\x61\160\160\137\x6e\x61\155\x65\75\x27\x20\53\x20\x61\x70\160\x5f\156\x61\155\x65\54\x20\47\47\x2c\x20\47\x77\x69\x64\x74\150\x3d\x35\60\x30\x2c\150\x65\x69\147\150\164\x3d\65\60\60\x27\x29\x3b\12\x9\11\x9\11\x3c\57\x73\143\162\x69\160\164\x3e\xa\x9\x9\11\11";
        O0i:
    }
    public function check_access_token()
    {
        global $UY;
        do_action("\155\x6f\x5f\157\x61\165\164\150\x5f\143\x68\x65\143\x6b\137\143\x75\163\x74\x6f\155\x5f\141\143\x63\145\x73\163\137\164\x6f\x6b\145\156", $_REQUEST);
        $Zj = new Implicit(isset($_SERVER["\121\125\x45\x52\x59\x5f\x53\124\x52\111\x4e\x47"]) ? sanitize_text_field(wp_unslash($_SERVER["\121\x55\105\x52\131\x5f\123\x54\122\x49\x4e\107"])) : '');
        $CW = $this->check_state($Zj);
        if (!(!$CW || !method_exists($CW, "\147\x65\164\137\x76\x61\154\165\x65"))) {
            goto jXy;
        }
        return new \WP_Error("\163\x74\157\162\x61\x67\145\x5f\155\141\156\x61\x67\x65\x72\x5f\x65\x72\x72\x6f\162", "\x53\x74\157\162\x61\147\145\x20\x6d\141\x6e\x61\147\145\162\40\156\157\x74\x20\x61\x76\141\151\x6c\141\x62\154\145\40\x6f\x72\x20\151\156\x76\141\154\x69\144\x2e");
        jXy:
        $k0 = $UY->get_app_by_name($CW->get_value("\141\160\160\x6e\x61\x6d\x65"));
        $k0 = $k0 ? $k0->get_app_config() : false;
        $vw = [];
        if (empty($k0["\x75\156\x69\161\165\145\x5f\x61\x70\160\151\144"])) {
            goto Se2;
        }
        $zy = $k0["\x75\x6e\x69\161\x75\x65\x5f\x61\x70\160\151\144"];
        $pJ = $UY->get_app_by_name($zy);
        $UY->mo_oauth_client_update_option("\155\x6f\137\157\x61\165\x74\x68\137\x63\165\162\x72\x65\156\x74\137\141\160\x70\x6c\x69\143\141\x74\151\157\x6e", $pJ);
        Se2:
        if (!(isset($k0["\x72\145\x73\x6f\165\x72\x63\x65\x6f\x77\x6e\145\162\x64\145\164\x61\x69\x6c\x73\x75\162\x6c"]) && !empty($k0["\x72\145\x73\x6f\x75\162\143\x65\157\167\x6e\145\162\x64\145\164\x61\x69\x6c\163\165\x72\x6c"]))) {
            goto i9R;
        }
        $vw = $this->oauth_handler->get_resource_owner($k0["\162\x65\x73\157\165\x72\143\145\157\x77\x6e\145\x72\144\x65\x74\x61\x69\154\163\x75\162\x6c"], $Zj->get_query_param("\x61\143\143\x65\163\163\137\164\x6f\x6b\x65\156"));
        i9R:
        MO_Oauth_Debug::mo_oauth_log("\101\x63\x63\145\163\x73\40\x54\x6f\x6b\145\156\x20\75\76\x20");
        MO_Oauth_Debug::mo_oauth_log($Zj->get_query_param("\141\x63\x63\145\x73\163\x5f\x74\x6f\x6b\145\x6e"));
        $FW = [];
        if (!$UY->is_valid_jwt($Zj->get_query_param("\x61\143\x63\145\163\163\x5f\x74\157\x6b\x65\156"))) {
            goto UaF;
        }
        $dx = $Zj->get_jwt_from_query_param();
        $FW = $this->handle_jwt($dx);
        UaF:
        if (empty($FW)) {
            goto ExF;
        }
        $vw = array_merge($vw, $FW);
        ExF:
        if (!(empty($vw) && !$UY->is_valid_jwt($Zj->get_query_param("\x61\143\x63\x65\x73\163\137\164\157\153\x65\x6e")))) {
            goto RRC;
        }
        $UY->handle_error("\111\156\x76\x61\x6c\151\x64\40\x52\x65\163\160\x6f\156\x73\145\40\122\145\x63\145\x69\x76\145\144\56");
        MO_Oauth_Debug::mo_oauth_log("\111\x6e\x76\141\154\151\x64\x20\122\x65\163\160\x6f\156\163\x65\40\122\x65\143\145\x69\166\x65\x64");
        wp_die("\x49\x6e\166\141\x6c\x69\144\x20\x52\145\163\x70\157\156\163\145\40\122\x65\x63\145\x69\x76\145\144\x2e");
        exit;
        RRC:
        $this->resource_owner = $vw;
        MO_Oauth_Debug::mo_oauth_log("\122\145\163\x6f\165\x72\x63\145\40\117\167\156\145\x72\x20\x3d\x3e\x20");
        MO_Oauth_Debug::mo_oauth_log($this->resource_owner);
        $xd = $CW->get_value("\164\145\x73\164\137\143\x6f\x6e\146\151\147");
        $this->handle_group_details($Zj->get_query_param("\x61\143\143\145\x73\163\x5f\164\x6f\153\x65\156"), isset($k0["\147\x72\x6f\165\x70\x64\x65\x74\x61\151\154\163\x75\x72\154"]) ? $k0["\x67\x72\x6f\165\x70\144\145\164\x61\151\154\x73\165\162\154"] : '', isset($k0["\x67\162\x6f\x75\160\x6e\141\x6d\x65\x5f\141\x74\164\162\151\142\165\164\x65"]) ? $k0["\147\162\x6f\165\160\x6e\141\155\x65\137\x61\164\x74\x72\x69\x62\x75\x74\x65"] : '', $xd);
        $uQ = [];
        $lU = $this->dropdownattrmapping('', $vw, $uQ);
        $UY->mo_oauth_client_update_option("\x6d\x6f\x5f\x6f\141\x75\164\x68\137\141\x74\164\162\137\156\141\155\145\137\x6c\x69\x73\164" . $k0["\165\156\151\161\165\x65\x5f\x61\160\160\x69\x64"], $lU);
        $UY->update_test_config_result($k0["\165\156\x69\161\165\x65\137\x61\x70\160\x69\x64"], $vw);
        if (!($xd && '' !== $xd)) {
            goto NH7;
        }
        $this->render_test_config_output($vw);
        exit;
        NH7:
        $Va = str_replace("\x25\63\104", "\x3d", rawurldecode($Zj->get_query_param("\163\x74\x61\x74\145")));
        $this->handle_sso($this->app_name, $k0, $vw, $Va, $Zj->get_query_param());
    }
    public function handle_group_details($uX = '', $xn = '', $Wo = '', $xd = false)
    {
        $fu = [];
        if (!('' === $uX || '' === $Wo)) {
            goto hBK;
        }
        return;
        hBK:
        if (!('' !== $xn)) {
            goto Ww0;
        }
        $fu = $this->oauth_handler->get_resource_owner($xn, $uX);
        if (!(isset($_COOKIE["\x6d\x6f\x5f\x6f\x61\x75\164\x68\137\x74\145\x73\164"]) && sanitize_text_field(wp_unslash($_COOKIE["\x6d\157\137\x6f\x61\165\164\x68\137\x74\x65\x73\164"])))) {
            goto CCT;
        }
        if (!(is_array($fu) && !empty($fu))) {
            goto eEA;
        }
        $this->render_test_config_output($fu, true);
        eEA:
        return;
        CCT:
        Ww0:
        $UJ = $this->get_group_mapping_attribute($this->resource_owner, $fu, $Wo);
        $this->group_mapping_attr = '' !== $UJ ? false : $UJ;
    }
    public function get_group_mapping_attribute($vw = array(), $fu = array(), $Wo = '')
    {
        global $UY;
        $u9 = '';
        if (!('' === $Wo)) {
            goto XKl;
        }
        return '';
        XKl:
        $DN = true;
        if (isset($fu) && !empty($fu)) {
            goto txw;
        }
        if (isset($vw) && !empty($vw)) {
            goto bGz;
        }
        goto rhK;
        txw:
        $u9 = $UY->getnestedattribute($fu, $Wo);
        goto rhK;
        bGz:
        $u9 = $UY->getnestedattribute($vw, $Wo, $DN);
        rhK:
        if (!($u9 === 0 || $u9 === "\x30")) {
            goto sMV;
        }
        return $u9;
        sMV:
        return !empty($u9) ? $u9 : '';
    }
    public function handle_jwt($dx)
    {
        global $UY;
        $pJ = $UY->get_app_by_name($this->app_name);
        $Jw = $pJ->get_app_config("\152\x77\164\x5f\x73\x75\160\160\157\162\x74");
        if ($Jw) {
            goto eO_;
        }
        return $dx->get_decoded_payload();
        eO_:
        MO_Oauth_Debug::mo_oauth_log("\112\127\124\40\x76\x65\x72\151\x66\151\x63\x61\x74\151\157\156\x20\145\x6e\x61\142\154\x65\144\56");
        MO_Oauth_Debug::mo_oauth_log("\x64\x65\143\157\144\x65\144\x20\160\141\171\x6c\157\141\144\x2e");
        MO_Oauth_Debug::mo_oauth_log($dx->get_decoded_payload());
        $GK = $pJ->get_app_config("\152\167\164\x5f\141\x6c\147\157");
        if ($dx->check_algo($GK)) {
            goto T4g;
        }
        return new \WP_Error("\x69\156\166\141\x6c\151\x64\x5f\163\x69\x67\x6e", __("\x4a\x57\124\x20\x53\x69\x67\156\151\156\147\40\141\154\x67\157\162\x69\x74\150\x6d\x20\151\163\x20\x6e\x6f\164\40\141\x6c\x6c\x6f\167\145\144\40\x6f\162\x20\x75\x6e\x73\x75\x70\160\x6f\162\x74\145\144\56"));
        T4g:
        $Ht = "\x52\x53\x41" === $GK ? $pJ->get_app_config("\x78\65\60\x39\137\x63\x65\162\164") : $pJ->get_app_config("\143\154\x69\145\156\x74\137\x73\145\143\162\x65\x74");
        $dr = $pJ->get_app_config("\x6a\167\x6b\163\x75\x72\x6c");
        $rf = $dr ? $dx->verify_from_jwks($dr) : $dx->verify($Ht);
        return !$rf ? $rf : $dx->get_decoded_payload();
    }
    public function get_resource_owner_from_app($Gx, $pJ)
    {
        global $UY;
        $this->app_name = $pJ;
        $dx = new JWTUtils($Gx);
        if (!is_wp_error($dx)) {
            goto S0_;
        }
        $UY->handle_error($dx->get_error_message());
        MO_Oauth_Debug::mo_oauth_log("\x49\156\x76\x61\154\x69\x64\x20\112\127\x74\40\164\157\x6b\145\x6e\x2c\40\x70\154\145\x61\x73\x65\x20\x63\150\145\143\153\40\x49\x44\x20\164\x6f\x6b\x65\x6e");
        wp_die($dx);
        S0_:
        MO_Oauth_Debug::mo_oauth_log("\112\x57\124\x20\124\x6f\x6b\x65\x6e\40\165\163\x65\144\40\x66\x6f\162\x20\x6f\142\164\141\151\156\151\156\x67\40\x72\145\x73\157\x75\162\143\x65\x20\x6f\167\156\x65\x72\x20\x66\x72\157\x6d\40\141\x70\x70\x20\x3d\x3e\40");
        MO_Oauth_Debug::mo_oauth_log("\x64\145\x63\x6f\144\x65\144\40\150\145\x61\x64\x65\162\56");
        MO_Oauth_Debug::mo_oauth_log($dx->get_decoded_header());
        $vw = $this->handle_jwt($dx);
        if (!is_wp_error($vw)) {
            goto UTs;
        }
        $UY->handle_error($vw->get_error_message());
        MO_Oauth_Debug::mo_oauth_log("\106\141\x69\x6c\x65\144\40\164\x6f\40\166\x65\162\x69\x66\171\x20\112\x57\124\x20\124\157\x6b\145\x6e\56\40" . $vw);
        wp_die($vw);
        UTs:
        if (!(false === $vw)) {
            goto XEY;
        }
        $kC = "\106\141\151\154\145\x64\40\x74\x6f\40\166\145\x72\x69\x66\171\x20\112\x57\x54\40\124\x6f\x6b\145\156\x2e\40\120\x6c\145\x61\x73\x65\40\143\150\x65\143\153\40\171\x6f\x75\x72\x20\143\157\156\146\x69\x67\165\162\x61\164\x69\157\156\x20\x6f\162\x20\x63\x6f\x6e\x74\141\x63\164\40\x79\157\165\x72\x20\x41\144\155\151\x6e\151\163\x74\x72\x61\164\x6f\x72\56";
        $UY->handle_error($kC);
        MO_Oauth_Debug::mo_oauth_log("\x46\x61\x69\154\145\144\40\x74\x6f\x20\x76\x65\162\151\146\171\40\112\127\x54\x20\x54\x6f\153\145\156\x2e\40\120\154\145\x61\x73\145\40\143\x68\x65\x63\x6b\x20\171\x6f\165\162\40\x63\157\156\x66\x69\147\x75\x72\x61\164\x69\157\x6e\x20\x6f\x72\40\143\157\156\164\141\143\164\x20\171\157\165\162\40\101\144\155\151\156\x69\163\x74\162\141\164\x6f\162\x2e");
        wp_die($kC);
        XEY:
        return $vw;
    }
}
