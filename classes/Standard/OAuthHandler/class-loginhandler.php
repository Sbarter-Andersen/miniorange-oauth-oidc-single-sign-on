<?php


namespace MoOauthClient\Standard;

use MoOauthClient\LoginHandler as FreeLoginHandler;
use MoOauthClient\Config;
use MoOauthClient\StorageManager;
use MoOauthClient\MO_Oauth_Debug;
class LoginHandler extends FreeLoginHandler
{
    public $config;
    public function handle_group_test_conf($vw = array(), $k0 = array(), $uX = '', $pN = false, $xd = false)
    {
        global $UY;
        MO_Oauth_Debug::mo_oauth_log("\x47\162\157\165\160\40\x75\163\145\162\40\x65\156\x64\x70\157\151\156\164\40\143\x6f\156\x66\x69\147\x75\x72\145\x64\x2e");
        $UY->update_test_config_result($k0["\x75\156\151\161\x75\x65\x5f\141\x70\x70\151\144"], $vw);
        $this->render_test_config_output($vw, false);
        if (!(!isset($k0["\147\x72\157\165\160\144\145\164\141\x69\154\163\x75\x72\154"]) || '' === $k0["\147\162\x6f\165\x70\x64\x65\x74\141\x69\154\x73\x75\162\154"])) {
            goto oL6;
        }
        return;
        oL6:
        $fu = [];
        $xn = $k0["\x67\x72\157\165\x70\144\145\x74\141\x69\154\163\165\162\154"];
        if (!($xd === true)) {
            goto tSa;
        }
        setcookie("\x74\x65\163\x74\137\x63\x6f\x6f\x6b\x69\x65", true, time() + 3600, "\57");
        tSa:
        if (!(strpos($xn, "\141\x70\x69\x2e\143\154\145\x76\145\x72\56\x63\x6f\155") != false && isset($vw["\x64\x61\x74\141"]["\x69\x64"]))) {
            goto RZj;
        }
        $xn = str_replace("\165\x73\145\x72\151\x64", $vw["\144\x61\164\141"]["\151\x64"], $xn);
        RZj:
        if (!(strpos($xn, "\x65\x6e\x72\157\154\154\x6d\145\x6e\x74\163") !== false)) {
            goto pZI;
        }
        if (!has_filter("\155\157\137\x67\145\164\x5f\x63\154\x61\x73\x73\x6c\151\x6e\153\x5f\147\162\x6f\x75\x70\x5f\x75\162\154")) {
            goto Tfg;
        }
        MO_Oauth_Debug::mo_oauth_log("\106\157\x75\x6e\144\x20\143\x6c\x61\163\163\x6c\151\156\153\40\x41\144\x64\55\x6f\x6e\x20" . $xn);
        $xn = apply_filters("\155\x6f\137\147\x65\x74\137\x63\x6c\141\163\163\154\x69\x6e\153\137\x67\162\157\x75\x70\137\x75\162\154", $vw);
        $uX = apply_filters("\x6d\x6f\137\x67\x65\164\137\x63\x6c\141\163\163\154\x69\x6e\153\x5f\x61\x63\143\x65\163\x73\x5f\164\x6f\x6b\x65\x6e", $vw);
        Tfg:
        pZI:
        if (!has_filter("\x6d\x6f\137\157\x61\165\164\150\x5f\x6d\157\144\x69\x66\x79\137\x67\x72\157\x75\x70\x75\163\145\162\151\x6e\x66\157\137\144\x79\x61\155\151\x63\141\154\154\171")) {
            goto yR8;
        }
        $xn = apply_filters("\x6d\157\x5f\x6f\x61\x75\x74\150\x5f\155\x6f\144\x69\x66\x79\137\147\162\157\x75\160\x75\x73\145\x72\151\x6e\146\157\137\x64\171\x61\x6d\151\143\141\154\x6c\x79", $vw, $k0, $xn);
        yR8:
        MO_Oauth_Debug::mo_oauth_log("\x47\162\x6f\x75\x70\x20\x44\145\164\141\151\154\163\x20\125\122\x4c\x3a\x20" . $xn);
        if (!('' === $uX)) {
            goto XPL;
        }
        if (has_filter("\x6d\x6f\x5f\x6f\141\165\164\150\x5f\x63\146\141\x5f\x67\x72\157\x75\x70\x5f\x64\145\164\141\x69\x6c\163")) {
            goto EsC;
        }
        MO_Oauth_Debug::mo_oauth_log("\x41\x63\143\x65\x73\x73\40\x54\157\x6b\145\x6e\x20\x45\155\x70\x74\171");
        return;
        EsC:
        XPL:
        if (!('' !== $xn)) {
            goto ZUb;
        }
        if (has_filter("\155\x6f\137\x6f\x61\165\x74\x68\x5f\143\146\141\x5f\x67\x72\x6f\165\x70\137\x64\x65\164\x61\151\154\x73")) {
            goto spt;
        }
        if (has_filter("\x6d\x6f\137\x6f\141\x75\x74\150\x5f\x67\x72\157\165\160\137\144\x65\164\141\151\x6c\x73")) {
            goto Ta2;
        }
        if (has_filter("\x6d\x6f\x5f\x6f\141\x75\164\150\x5f\162\141\x76\x65\x6e\137\147\162\157\x75\x70\x5f\144\145\164\x61\x69\x6c\163")) {
            goto cbu;
        }
        if (has_filter("\x6d\x6f\137\157\141\165\x74\150\137\156\x6f\x76\x69\141\x6d\163\x5f\147\x72\x6f\x75\x70\137\x64\145\x74\x61\151\154\x73")) {
            goto Z0U;
        }
        $fu = $this->oauth_handler->get_resource_owner($xn, $uX);
        goto Mec;
        Z0U:
        $fu = apply_filters("\155\157\137\x6f\x61\165\164\150\x5f\x6e\157\166\151\141\x6d\x73\137\147\162\157\x75\x70\x5f\x64\145\164\x61\x69\154\163", $vw, $xn);
        Mec:
        goto dir;
        cbu:
        $fu = apply_filters("\155\x6f\x5f\157\x61\165\164\150\137\x72\141\x76\x65\156\x5f\x67\162\x6f\165\x70\137\144\145\x74\141\151\154\163", $vw["\x65\x6d\141\x69\x6c"], $xn, $uX, $k0, $pN);
        dir:
        goto bBf;
        Ta2:
        $fu = apply_filters("\155\x6f\137\157\141\165\x74\150\137\147\x72\157\165\160\137\x64\145\164\x61\151\154\163", $xn, $uX, $k0, $pN);
        bBf:
        goto N8r;
        spt:
        MO_Oauth_Debug::mo_oauth_log("\x46\145\164\x63\x68\x69\x6e\147\40\x43\x46\101\40\x47\x72\x6f\165\160\x2e\56");
        $fu = apply_filters("\x6d\157\x5f\x6f\x61\165\x74\150\x5f\x63\146\x61\137\x67\x72\x6f\165\160\137\x64\x65\164\141\151\154\163", $vw, $xn, $uX, $k0, $pN);
        N8r:
        MO_Oauth_Debug::mo_oauth_log("\x47\162\157\x75\x70\x20\x44\145\x74\141\151\154\163\x20\75\76\x20");
        MO_Oauth_Debug::mo_oauth_log($fu);
        $uQ = $UY->mo_oauth_client_get_option("\x6d\x6f\x5f\x6f\141\x75\x74\x68\x5f\x61\164\x74\162\137\156\141\x6d\x65\x5f\154\x69\x73\x74" . $k0["\x61\160\x70\x49\x64"]);
        $NW = [];
        $Hs = $this->custom_merge_recursive_array($vw, $fu);
        $lU = $this->dropdownattrmapping('', $Hs, $NW);
        $UY->mo_oauth_client_update_option("\x6d\x6f\137\157\141\x75\164\150\137\x61\x74\164\x72\137\x6e\141\155\x65\x5f\x6c\x69\163\x74" . $k0["\165\156\x69\161\x75\145\137\141\x70\160\151\144"], $lU);
        $UY->update_test_config_result($k0["\165\x6e\151\x71\165\x65\x5f\x61\160\160\x69\x64"], $Hs);
        if (!($xd && '' !== $xd)) {
            goto J9x;
        }
        if (!(is_array($fu) && !empty($fu))) {
            goto Hf_;
        }
        $this->render_test_config_output($fu, true);
        Hf_:
        return;
        J9x:
        ZUb:
    }
    public function handle_group_user_info($vw, $k0, $uX)
    {
        MO_Oauth_Debug::mo_oauth_log("\x47\x72\157\x75\x70\x20\165\x73\x65\x72\x20\x65\156\x64\x70\x6f\x69\156\x74\x20\143\157\x6e\x66\151\x67\x75\162\145\x64\56");
        if (!(!isset($k0["\x67\x72\157\165\x70\144\145\164\x61\x69\x6c\163\x75\x72\154"]) || '' === $k0["\x67\x72\157\x75\x70\x64\x65\x74\x61\x69\154\x73\x75\162\x6c"])) {
            goto wXZ;
        }
        return $vw;
        wXZ:
        $xn = $k0["\x67\162\157\x75\x70\144\x65\x74\141\151\154\x73\x75\x72\154"];
        if (!(strpos($xn, "\141\160\151\x2e\143\154\x65\x76\145\162\x2e\143\157\x6d") != false && isset($vw["\x64\x61\164\x61"]["\x69\144"]))) {
            goto iSB;
        }
        $xn = str_replace("\x75\163\145\162\x69\x64", $vw["\144\141\x74\141"]["\151\144"], $xn);
        iSB:
        if (!(strpos($xn, "\x65\156\x72\157\154\154\155\x65\156\x74\163") !== false)) {
            goto QQS;
        }
        if (!has_filter("\155\x6f\x5f\x67\x65\x74\x5f\143\154\141\x73\x73\x6c\x69\x6e\153\x5f\147\x72\157\x75\x70\137\165\x72\x6c")) {
            goto UaR;
        }
        MO_Oauth_Debug::mo_oauth_log("\x46\157\165\x6e\x64\x20\x63\154\141\x73\x73\154\x69\x6e\153\x20\x41\144\144\55\x6f\x6e\x20" . $xn);
        $xn = apply_filters("\155\x6f\x5f\147\145\164\x5f\143\154\x61\163\163\x6c\x69\156\x6b\137\x67\162\x6f\165\160\x5f\x75\x72\154", $vw);
        $uX = apply_filters("\155\157\x5f\147\145\x74\x5f\143\154\141\163\x73\154\x69\156\153\x5f\141\x63\x63\145\163\163\137\x74\x6f\x6b\145\156", $vw);
        UaR:
        QQS:
        if (!has_filter("\x6d\x6f\137\157\141\x75\164\x68\x5f\155\x6f\x64\x69\146\171\137\147\162\157\165\160\x75\x73\145\x72\x69\x6e\x66\157\137\144\x79\x61\x6d\x69\x63\141\154\x6c\171")) {
            goto pjA;
        }
        $xn = apply_filters("\155\x6f\137\x6f\141\x75\164\150\137\x6d\157\144\151\146\171\137\147\x72\157\x75\160\165\x73\x65\162\x69\156\x66\157\137\144\x79\x61\155\151\x63\141\154\x6c\171", $vw, $k0, $xn);
        pjA:
        if (!('' === $uX)) {
            goto uwO;
        }
        return $vw;
        uwO:
        $fu = array();
        if (!('' !== $xn)) {
            goto qTz;
        }
        if (has_filter("\155\x6f\x5f\x6f\x61\165\164\150\137\143\x66\x61\137\x67\162\157\165\x70\137\144\145\x74\141\x69\154\x73")) {
            goto bW1;
        }
        if (has_filter("\x6d\157\x5f\x6f\141\165\x74\150\137\x67\x72\x6f\x75\x70\137\x64\145\164\141\x69\154\x73")) {
            goto c6T;
        }
        if (has_filter("\155\157\137\x6f\141\x75\x74\x68\x5f\x72\141\x76\x65\156\x5f\x67\x72\x6f\x75\160\x5f\x64\x65\164\141\x69\154\x73")) {
            goto kMt;
        }
        if (has_filter("\155\157\x5f\157\141\x75\x74\150\137\156\x6f\166\x69\x61\155\x73\137\x67\x72\x6f\165\160\x5f\144\x65\164\x61\x69\x6c\x73")) {
            goto JI9;
        }
        $fu = $this->oauth_handler->get_resource_owner($xn, $uX);
        goto hX3;
        JI9:
        $fu = apply_filters("\x6d\x6f\137\157\x61\165\x74\150\137\156\157\x76\151\141\x6d\163\137\147\x72\157\x75\x70\x5f\x64\145\164\x61\151\154\163", $vw, $xn);
        hX3:
        goto vZH;
        kMt:
        $fu = apply_filters("\155\x6f\x5f\157\x61\165\164\150\137\x72\141\166\x65\156\x5f\147\162\x6f\165\160\137\x64\145\x74\141\151\154\163", $vw["\x65\155\x61\151\154"], $xn, $uX, $k0, $pN);
        vZH:
        goto jz8;
        c6T:
        $fu = apply_filters("\x6d\157\137\157\141\165\x74\150\137\147\162\157\165\160\x5f\x64\145\x74\141\151\x6c\163", $xn, $uX, $k0);
        jz8:
        goto qS3;
        bW1:
        MO_Oauth_Debug::mo_oauth_log("\106\145\164\x63\x68\151\x6e\147\40\x43\106\101\x20\107\x72\x6f\x75\x70\56\56");
        $fu = apply_filters("\155\157\137\x6f\141\165\164\x68\137\143\x66\141\x5f\x67\x72\x6f\x75\x70\x5f\144\145\164\x61\151\x6c\163", $vw, $xn, $uX, $k0, $pN);
        qS3:
        qTz:
        MO_Oauth_Debug::mo_oauth_log("\x47\x72\157\x75\x70\40\104\x65\x74\141\x69\154\x73\x20\75\76\x20");
        MO_Oauth_Debug::mo_oauth_log($fu);
        if (!(is_array($fu) && count($fu) > 0)) {
            goto UrK;
        }
        $vw = $this->custom_merge_recursive_array($vw, $fu);
        UrK:
        MO_Oauth_Debug::mo_oauth_log("\122\x65\163\157\165\162\x63\x65\x20\117\x77\156\x65\162\x20\101\146\164\145\162\40\x6d\145\162\x67\x69\x6e\147\x20\167\x69\x74\x68\x20\x47\x72\157\x75\x70\40\x64\145\164\x69\141\154\163\40\x3d\x3e\40");
        MO_Oauth_Debug::mo_oauth_log($vw);
        return $vw;
    }
    function custom_merge_recursive_array($gN, $Yy)
    {
        function merge_recursive_unique($gN, $Yy)
        {
            $MS = [];
            $VJ = array_unique(array_merge(array_keys($gN), array_keys($Yy)));
            foreach ($VJ as $hr) {
                if (isset($gN[$hr]) && isset($Yy[$hr])) {
                    goto aW7;
                }
                if (isset($gN[$hr])) {
                    goto ucZ;
                }
                $MS[$hr] = $Yy[$hr];
                goto dfE;
                aW7:
                if (is_array($gN[$hr]) || is_array($Yy[$hr])) {
                    goto gEQ;
                }
                if ($gN[$hr] === $Yy[$hr]) {
                    goto ONx;
                }
                $MS[$hr] = array_unique([$gN[$hr], $Yy[$hr]]);
                if (!(count($MS[$hr]) === 1)) {
                    goto bt2;
                }
                $MS[$hr] = $MS[$hr][0];
                bt2:
                goto Ftl;
                ONx:
                $MS[$hr] = $gN[$hr];
                Ftl:
                goto dUw;
                gEQ:
                $MS[$hr] = merge_recursive_unique((array) $gN[$hr], (array) $Yy[$hr]);
                dUw:
                goto dfE;
                ucZ:
                $MS[$hr] = $gN[$hr];
                dfE:
                Umo:
            }
            s6O:
            return $MS;
        }
        return merge_recursive_unique($gN, $Yy);
    }
    public function mo_oauth_client_map_default_role($gw, $k0)
    {
        MO_Oauth_Debug::mo_oauth_log("\x4f\156\154\x79\x20\144\x65\146\141\165\154\164\40\x72\157\154\x65\x20\x6d\141\x70\x70\x65\144");
        $tB = new \WP_User($gw);
        if (!(isset($k0["\x65\156\141\x62\154\x65\137\x72\x6f\x6c\x65\x5f\155\x61\x70\x70\x69\x6e\147"]) && !boolval($k0["\145\x6e\141\142\x6c\x65\x5f\x72\x6f\x6c\x65\x5f\155\x61\x70\x70\x69\x6e\147"]))) {
            goto XQI;
        }
        $tB->set_role('');
        return;
        XQI:
        if (!(isset($k0["\137\x6d\141\x70\160\x69\156\147\137\166\x61\x6c\165\x65\x5f\x64\x65\x66\141\165\x6c\164"]) && '' !== $k0["\x5f\155\x61\160\x70\151\156\147\x5f\166\x61\x6c\165\145\137\144\145\x66\x61\165\154\x74"])) {
            goto FXT;
        }
        $mN = explode("\x2c", $k0["\137\x6d\141\160\160\x69\156\x67\137\166\141\154\x75\x65\137\144\x65\x66\141\x75\154\x74"]);
        $RG = 0;
        foreach ($mN as $WR) {
            if (!(0 === $RG)) {
                goto Sad;
            }
            $tB->set_role('');
            Sad:
            $WR = trim($WR);
            $tB->add_role($WR);
            $RG++;
            k5U:
        }
        rZB:
        FXT:
    }
    public function handle_sso($FX, $k0, $vw, $Va, $Jq, $O2 = false)
    {
        global $UY;
        $CW = new StorageManager($Va);
        do_action("\155\x6f\137\x6f\141\165\x74\150\137\154\151\x6e\x6b\x5f\x64\151\x73\x63\157\x72\x64\137\141\x63\x63\157\x75\x6e\164", $CW, $vw);
        $F9 = isset($k0["\165\163\145\x72\x6e\x61\x6d\145\x5f\141\x74\x74\162"]) ? $k0["\165\x73\x65\x72\x6e\x61\155\x65\x5f\141\x74\x74\162"] : '';
        $kr = isset($k0["\x65\x6d\141\151\x6c\137\141\164\164\x72"]) ? $k0["\145\155\141\151\x6c\x5f\x61\164\164\x72"] : '';
        $Ev = isset($k0["\x66\x69\162\x73\x74\156\141\x6d\145\x5f\x61\164\x74\x72"]) ? $k0["\x66\151\162\163\x74\x6e\x61\155\x65\137\141\x74\x74\162"] : '';
        $eQ = isset($k0["\154\x61\163\164\156\141\155\x65\137\x61\164\164\x72"]) ? $k0["\154\x61\163\x74\156\x61\x6d\145\x5f\141\164\x74\x72"] : '';
        $JL = isset($k0["\144\x69\163\x70\154\x61\171\137\141\x74\x74\162"]) ? $k0["\144\151\163\x70\x6c\x61\171\x5f\141\164\164\162"] : '';
        $tu = $UY->getnestedattribute($vw, $F9);
        $sX = $UY->getnestedattribute($vw, $kr);
        $Gf = $UY->getnestedattribute($vw, $Ev);
        $Qa = $UY->getnestedattribute($vw, $eQ);
        $Yw = $tu;
        $this->config = $UY->mo_oauth_client_get_option("\x6d\157\x5f\157\141\165\164\150\x5f\x63\154\151\x65\x6e\x74\x5f\143\157\x6e\x66\x69\x67");
        $this->config = !$this->config || empty($this->config) ? array() : $this->config->get_current_config();
        $An = isset($this->config["\141\x63\164\x69\166\141\x74\145\137\x75\x73\145\162\137\141\156\141\154\x79\164\151\143\163"]) ? $this->config["\x61\143\164\151\x76\141\164\145\x5f\x75\x73\145\x72\x5f\141\x6e\x61\x6c\x79\164\151\143\x73"] : 0;
        $current_user = wp_get_current_user();
        if (!($current_user->ID !== 0)) {
            goto hk2;
        }
        do_action("\x6d\x6f\x5f\x6f\x61\165\x74\x68\x5f\144\x69\163\143\157\x72\144\x5f\146\154\x6f\167\x5f\150\141\156\144\154\x65", $current_user, $Jq, $vw);
        do_action("\155\x6f\137\157\x61\165\164\150\137\x6c\x6f\x67\147\145\x64\137\151\156\137\x75\163\145\162\137\x74\x61\147\137\165\160\144\x61\x74\x65", $current_user, $Jq, $vw);
        $m4 = get_option("\155\157\137\x64\162\x6d\137\163\171\x6e\143\137\162\145\144\x69\162\145\143\x74");
        if (!(isset($m4) && $m4)) {
            goto puw;
        }
        wp_redirect($m4);
        exit;
        puw:
        hk2:
        if (empty($JL)) {
            goto sHw;
        }
        switch ($JL) {
            case "\106\116\101\115\105":
                $Yw = $Gf;
                goto gv9;
            case "\114\116\101\x4d\x45":
                $Yw = $Qa;
                goto gv9;
            case "\125\123\x45\122\x4e\x41\115\x45":
                $Yw = $tu;
                goto gv9;
            case "\x46\116\x41\115\105\137\114\x4e\101\x4d\105":
                $Yw = $Gf . "\x20" . $Qa;
                goto gv9;
            case "\114\x4e\101\x4d\105\x5f\106\x4e\101\x4d\x45":
                $Yw = $Qa . "\40" . $Gf;
            default:
                goto gv9;
        }
        ced:
        gv9:
        sHw:
        if (!empty($tu)) {
            goto ZWZ;
        }
        MO_Oauth_Debug::mo_oauth_log("\125\163\145\162\156\x61\x6d\145\x20\72\40" . $tu);
        $this->check_status(array("\x6d\x73\147" => "\125\x73\145\162\156\x61\155\x65\40\x6e\157\x74\40\162\x65\x63\x65\x69\x76\145\x64\56\40\x43\150\x65\x63\153\x20\171\157\165\162\40\74\163\x74\x72\x6f\156\147\76\x41\x74\x74\x72\151\x62\x75\164\x65\40\x4d\x61\160\x70\151\x6e\x67\74\57\x73\x74\162\157\156\x67\76\x20\x63\157\x6e\x66\x69\x67\165\162\x61\x74\151\157\x6e\x2e", "\x63\157\x64\x65" => "\x55\116\x41\115\x45", "\163\164\141\164\x75\163" => false, "\141\x70\160\154\151\143\x61\x74\151\x6f\156" => $FX, "\145\155\141\151\154" => '', "\165\x73\145\x72\156\x61\155\145" => ''), $An);
        ZWZ:
        if (!(!empty($sX) && false === strpos($sX, "\x40"))) {
            goto qqd;
        }
        $this->check_status(array("\x6d\163\147" => "\x4d\x61\160\x70\x65\x64\40\x45\x6d\x61\151\154\40\x61\x74\164\x72\151\142\165\164\145\x20\x64\157\145\163\40\156\157\x74\x20\x63\x6f\156\x74\x61\151\x6e\x20\166\141\154\151\x64\x20\x65\155\x61\x69\x6c\56", "\143\x6f\144\x65" => "\105\x4d\x41\111\114", "\x73\164\141\x74\x75\163" => false, "\141\160\x70\x6c\x69\143\141\x74\x69\157\156" => $FX, "\x63\154\151\145\156\164\137\x69\160" => $UY->get_client_ip(), "\145\155\x61\x69\154" => $sX, "\165\163\145\162\156\141\155\145" => $tu), $An);
        qqd:
        if (!is_multisite()) {
            goto vB1;
        }
        $blog_id = $CW->get_value("\x62\x6c\157\147\137\151\x64");
        switch_to_blog($blog_id);
        do_action("\x6d\157\137\157\x61\x75\164\150\x5f\x63\154\x69\x65\x6e\x74\x5f\x63\157\156\143\x6f\x72\x64\x5f\x72\x65\163\164\x72\x69\143\x74\x5f\154\x6f\147\x69\156", $k0, $vw, $blog_id);
        vB1:
        if (!has_action("\x6d\x6f\x5f\x6f\x61\165\x74\150\137\x63\154\x69\x65\x6e\x74\x5f\163\141\x76\x65\x5f\165\x73\x65\162\137\151\x6e\137\163\145\163\x73\x69\x6f\x6e")) {
            goto zGz;
        }
        do_action("\155\x6f\x5f\x6f\x61\x75\164\x68\x5f\143\154\151\145\x6e\164\x5f\x73\141\x76\145\x5f\165\163\145\x72\x5f\151\x6e\137\163\x65\x73\163\151\x6f\156", array("\141\160\160\x5f\143\157\x6e\x66\x69\x67" => $k0, "\163\164\x6f\162\x61\147\x65\x5f\x6d\x61\156\141\147\x65\162" => $CW, "\162\145\163\x6f\165\x72\143\145\137\x6f\x77\x6e\x65\162" => $vw, "\x75\x73\145\162\x6e\141\x6d\145" => $tu));
        zGz:
        do_action("\155\x6f\x5f\x6f\141\x75\164\x68\x5f\162\145\x73\164\162\151\x63\x74\x5f\145\155\x61\151\x6c\x73", $sX, $this->config);
        if (!has_filter("\155\157\x5f\157\x61\x75\164\x68\x5f\x6d\x6f\144\151\146\171\137\165\163\x65\x72\156\x61\x6d\145\x5f\141\164\164\x72")) {
            goto QY0;
        }
        $tu = apply_filters("\x6d\157\x5f\x6f\x61\x75\x74\x68\x5f\155\157\144\x69\x66\171\x5f\x75\x73\x65\x72\x6e\141\x6d\145\137\141\x74\164\162", $vw);
        QY0:
        if (!has_filter("\x6d\157\137\x6f\141\x75\164\150\137\x63\x68\145\x63\x6b\137\x75\x73\145\x72\x5f\141\165\164\x68\157\x72\151\163\x65\x64")) {
            goto JsS;
        }
        $tu = apply_filters("\x6d\157\137\x6f\x61\165\164\x68\137\143\150\145\143\x6b\x5f\165\x73\x65\162\x5f\x61\x75\x74\x68\x6f\x72\x69\x73\x65\x64", $vw, $tu);
        JsS:
        if (!has_action("\155\x6f\x5f\147\165\145\163\164\137\x6c\x6f\147\151\156")) {
            goto T80;
        }
        $fr = '';
        $Tx["\151\144\x70\x5f\156\141\x6d\x65"] = $FX;
        $Tx["\144\x69\x73\160\x6c\141\x79\137\x6e\x61\155\145"] = $Yw;
        $Tx["\x65\x6d\x61\x69\154"] = $sX;
        do_action("\x6d\157\137\147\x75\145\x73\164\x5f\x6c\x6f\147\151\x6e", $tu, $fr, $Tx);
        T80:
        $user = get_user_by("\154\157\x67\x69\156", $tu);
        $Am = isset($k0["\x61\154\x6c\157\x77\x5f\144\x75\160\154\x69\x63\x61\x74\x65\137\145\x6d\141\x69\154\163"]) ? true : false;
        if ($user) {
            goto ZqZ;
        }
        if (!(!$Am || $Am && !$k0["\x61\x6c\x6c\157\167\137\x64\165\160\x6c\151\143\141\x74\145\x5f\x65\x6d\141\151\154\x73"])) {
            goto dqb;
        }
        $user = get_user_by("\145\x6d\141\151\x6c", $sX);
        dqb:
        ZqZ:
        $gw = $user ? $user->ID : 0;
        $TE = 0 === $gw;
        if (!has_filter("\x6d\x6f\x5f\x6f\141\x75\x74\x68\137\147\x65\x74\137\165\163\145\x72\137\x62\x79\x5f\x65\155\x61\151\154")) {
            goto Ky_;
        }
        $user = apply_filters("\x6d\x6f\137\157\x61\165\164\150\x5f\x67\x65\164\x5f\x75\x73\x65\162\x5f\x62\x79\137\145\x6d\x61\151\x6c", $tu, $sX);
        Ky_:
        if (!has_filter("\x6d\157\137\157\141\165\x74\x68\137\143\150\x65\143\x6b\137\165\x73\x65\162\137\x62\x79\x5f\145\x6d\141\151\154")) {
            goto oBb;
        }
        $TE = apply_filters("\x6d\x6f\x5f\157\x61\x75\164\150\x5f\143\150\x65\x63\153\x5f\165\x73\x65\x72\x5f\142\171\x5f\145\x6d\141\x69\154", $tu, $sX);
        oBb:
        $gw = $user ? $user->ID : 0;
        if (!(isset($k0["\141\165\x74\157\x63\x72\145\141\x74\145\165\163\x65\162\x73"]) && 1 !== intval($k0["\x61\x75\x74\x6f\143\x72\145\x61\164\145\165\x73\x65\162\163"]))) {
            goto gOZ;
        }
        $blog_id = 1;
        $W8 = apply_filters("\155\x6f\137\x6f\141\x75\x74\150\137\143\154\151\x65\156\x74\x5f\x64\151\163\141\142\x6c\x65\137\x61\165\x74\157\137\143\x72\x65\141\x74\145\137\x75\163\x65\162\x73\137\146\x6f\x72\137\x73\x70\145\x63\x69\x66\x69\143\x5f\151\144\160", $gw, $blog_id, $this->config, $k0);
        $this->config = $W8[0];
        $k0 = $W8[1];
        gOZ:
        if (!(!(isset($this->config["\x61\x75\x74\x6f\x5f\x72\x65\147\151\163\164\145\x72"]) && 1 === intval($this->config["\x61\165\x74\157\x5f\162\145\147\151\163\164\x65\x72"])) && $TE)) {
            goto scH;
        }
        MO_Oauth_Debug::mo_oauth_log("\122\145\x67\x69\163\164\162\141\164\x69\157\x6e\x20\x69\163\x20\x64\x69\163\141\x62\x6c\145\x64\x20\146\157\162\x20\x74\150\151\x73\x20\163\x69\164\x65\56\x20\120\154\145\x61\163\x65\40\x63\x68\145\143\153\40\101\165\x74\157\40\162\145\147\151\163\x74\145\x72\40\x75\x73\x65\x72\x20\163\x65\164\164\151\156\147\163\x2e\x20");
        $this->check_status(array("\x6d\163\x67" => "\x52\145\147\x69\x73\x74\x72\x61\x74\151\157\156\x20\x69\163\x20\x64\151\163\141\x62\x6c\145\x64\x20\x66\157\x72\x20\x74\x68\x69\163\40\x73\151\x74\x65\56\x20\120\154\x65\x61\x73\145\40\143\x6f\156\x74\x61\143\164\x20\171\x6f\165\162\x20\x61\144\155\x69\x6e\x69\x73\x74\x72\141\164\x6f\162", "\x63\157\x64\145" => "\x52\x45\107\111\123\x54\122\x41\124\x49\117\x4e\137\104\111\123\101\x42\114\105\104", "\x73\x74\x61\164\x75\x73" => false, "\x61\160\x70\x6c\x69\143\x61\x74\x69\x6f\x6e" => $FX, "\x63\154\151\145\x6e\x74\137\151\x70" => $UY->get_client_ip(), "\145\155\x61\x69\154" => $sX, "\165\163\x65\162\156\141\155\x65" => $tu), $An);
        scH:
        if (!$TE) {
            goto Y5J;
        }
        $Mq = 10;
        $l_ = false;
        $Fr = false;
        $gL = apply_filters("\x6d\x6f\x5f\157\x61\x75\x74\150\x5f\x70\x61\163\163\x77\x6f\x72\144\x5f\160\x6f\x6c\151\143\171\137\x6d\141\156\141\147\145\x72", $Mq);
        if (!is_array($gL)) {
            goto z4G;
        }
        $Mq = intval($gL["\160\141\163\x73\x77\x6f\x72\144\137\x6c\x65\156\x67\x74\150"]);
        $l_ = $gL["\x73\x70\145\143\x69\x61\x6c\x5f\143\x68\141\162\x61\x63\164\x65\x72\x73"];
        $Fr = $gL["\145\170\164\162\x61\137\x73\x70\x65\x63\151\x61\154\137\x63\150\141\x72\141\143\164\145\162\163"];
        z4G:
        $Hr = wp_generate_password($Mq, $l_, $Fr);
        $se = get_user_by("\x65\x6d\x61\151\x6c", $sX);
        if (!$se) {
            goto pHQ;
        }
        add_filter("\160\162\145\137\x75\163\145\x72\137\x65\155\x61\151\x6c", array($this, "\x73\153\x69\x70\137\x65\x6d\141\151\154\137\x65\x78\151\163\x74"), 30);
        pHQ:
        $tu = apply_filters("\x6d\x6f\137\157\141\x75\x74\x68\137\147\x65\164\x5f\165\x73\x65\x72\156\x61\x6d\x65\137\x77\151\164\x68\x5f\160\157\x73\164\146\x69\x78\x5f\141\x64\144\145\144", $tu, $sX);
        $gw = wp_create_user($tu, $Hr, $sX);
        if (!is_wp_error($gw)) {
            goto IID;
        }
        MO_Oauth_Debug::mo_oauth_log("\105\162\162\x6f\x72\x20\x63\x72\x65\141\x74\151\x6e\147\x20\x57\x50\x20\x75\163\x65\x72");
        wp_die("\x3c\142\x3e\x45\x72\162\x6f\x72\x3a\74\57\142\76\40\125\x73\x65\x72\x6e\x61\x6d\145\40\143\x6f\156\164\141\x69\156\163\x20\163\160\145\143\151\x61\154\40\x63\150\141\162\141\x63\x74\x65\162\x73\x2e\40\x50\154\145\x61\x73\145\x20\143\x6f\x6e\164\141\143\164\40\x79\x6f\165\x72\x20\x61\144\x6d\x69\x6e\151\x73\x74\x72\x61\164\157\x72\x2e");
        goto fNM;
        IID:
        MO_Oauth_Debug::mo_oauth_log("\116\x65\167\40\x75\x73\x65\162\40\143\x72\x65\x61\164\145\144\x20\75\76");
        MO_Oauth_Debug::mo_oauth_log("\125\x73\145\x72\40\x49\x44\x20\x3d\x3e\40" . $gw);
        fNM:
        if (!(get_option("\155\157\x5f\x6f\141\165\164\x68\137\x63\x75\163\164\157\x6d\151\163\x65\144\x5f\x66\x69\145\x6c\x64\137\x65\x6e\141\x62\154\145") == 1 && get_user_meta($gw, "\x6d\157\x5f\157\x61\x75\x74\x68\x5f\143\165\163\164\x6f\155\137\162\x65\147\151\163\164\x65\162\x61\x74\x69\x6f\156") !== true)) {
            goto vvK;
        }
        do_action("\x6d\x6f\x5f\157\x61\x75\x74\150\137\x73\x68\x6f\x77\x5f\x63\x75\163\164\137\146\157\162\155", $gw);
        vvK:
        $Q7 = array("\x49\104" => $gw, "\x75\x73\x65\x72\x5f\x65\155\141\x69\x6c" => $sX, "\x75\x73\x65\x72\x5f\x6c\157\147\151\156" => $tu, "\x75\x73\145\x72\x5f\x6e\151\143\145\156\141\155\145" => $tu);
        do_action("\x75\163\145\x72\x5f\162\x65\x67\x69\163\x74\x65\162", $gw, $Q7);
        $KH = apply_filters("\155\x6f\137\x6f\141\x75\164\x68\x5f\165\163\145\162\x5f\x6d\x6f\x64\x65\162\141\x74\151\157\x6e\x5f\163\x69\147\x6e\165\160", $Q7);
        Y5J:
        if (!($TE || (!isset($this->config["\x6b\145\x65\x70\x5f\x65\x78\x69\x73\x74\x69\156\x67\x5f\165\x73\145\x72\x73"]) || 1 !== intval($this->config["\153\x65\145\x70\x5f\145\170\151\163\x74\x69\156\x67\137\x75\x73\145\162\163"])))) {
            goto gSg;
        }
        if (!is_wp_error($gw)) {
            goto w6M;
        }
        if (!get_user_by("\x6c\x6f\147\151\x6e", $tu)) {
            goto qsw;
        }
        $gw = get_user_by("\154\x6f\x67\151\x6e", $tu)->ID;
        qsw:
        w6M:
        $d3 = array("\111\104" => $gw, "\x66\x69\x72\163\x74\137\156\141\155\145" => $Gf, "\x6c\141\x73\x74\137\x6e\141\155\x65" => $Qa, "\144\151\163\160\x6c\x61\171\x5f\156\x61\155\x65" => $Yw, "\x75\163\x65\162\137\154\x6f\147\151\156" => $tu, "\x75\x73\145\162\x5f\156\151\143\x65\156\x61\x6d\145" => $tu);
        if (isset($this->config["\153\145\145\x70\137\145\x78\x69\163\x74\x69\156\x67\x5f\145\155\x61\151\154\137\141\x74\164\162"]) && 1 === intval($this->config["\153\145\x65\160\137\x65\x78\151\163\164\151\156\x67\x5f\145\x6d\141\151\x6c\x5f\x61\164\164\x72"])) {
            goto jok;
        }
        $d3["\165\163\145\162\137\145\x6d\141\151\154"] = $sX;
        wp_update_user($d3);
        MO_Oauth_Debug::mo_oauth_log("\x41\164\164\x72\x69\x62\165\x74\145\x20\x4d\141\160\160\x69\x6e\x67\x20\104\x6f\x6e\145");
        goto aom;
        jok:
        wp_update_user($d3);
        MO_Oauth_Debug::mo_oauth_log("\x41\164\x74\x72\151\x62\165\x74\x65\40\x4d\141\160\160\x69\156\147\x20\165\160\x64\x61\164\145\144\40\145\x78\143\145\x70\x74\40\145\x6d\x61\151\154\56");
        aom:
        if (is_user_member_of_blog($gw, get_current_blog_id())) {
            goto QFE;
        }
        MO_Oauth_Debug::mo_oauth_log("\x55\163\145\x72\x20\x69\x73\40\x6e\157\x74\40\160\x72\145\x73\x65\156\x74\x20\x6f\156\40\164\x68\145\40\x63\x75\162\x72\x65\156\164\40\163\x75\142\x73\151\164\145\56");
        $TE = true;
        goto Mjw;
        QFE:
        MO_Oauth_Debug::mo_oauth_log("\125\x73\x65\x72\x20\x69\163\x20\x70\x72\x65\163\145\x6e\x74\40\x6f\156\x20\164\150\145\40\143\x75\162\x72\x65\156\x74\40\163\x75\x62\x73\x69\164\x65\56");
        Mjw:
        if (!isset($vw["\x73\165\142"])) {
            goto RCk;
        }
        update_user_meta($gw, "\x6d\157\x5f\142\141\x63\153\x63\150\x61\x6e\156\x65\154\x5f\x61\164\164\162\137\x73\165\142", $vw["\163\165\142"]);
        RCk:
        if (!isset($vw["\x73\x69\x64"])) {
            goto PDm;
        }
        update_user_meta($gw, "\x6d\x6f\137\x62\141\x63\153\143\x68\x61\156\x6e\145\154\137\x61\164\x74\162\137\163\x69\x64", $vw["\x73\151\x64"]);
        PDm:
        update_user_meta($gw, "\155\x6f\137\157\x61\x75\164\x68\137\x62\165\144\x64\x79\160\162\145\163\163\137\141\164\164\x72\x69\x62\165\x74\145\x73", $vw);
        MO_Oauth_Debug::mo_oauth_log("\x42\165\144\x64\x79\x50\x72\145\x73\x73\40\x61\x74\164\162\151\x62\165\x74\145\163\x20\165\x70\x64\141\x74\145\144\40\x73\165\x63\x63\145\x73\x73\x66\x75\154\x6c\171");
        gSg:
        $user = get_user_by("\x49\x44", $gw);
        MO_Oauth_Debug::mo_oauth_log("\x55\163\x65\162\x20\x46\157\x75\156\x64");
        MO_Oauth_Debug::mo_oauth_log("\125\163\145\x72\40\x49\104\40\75\76\40" . $gw);
        $Ec = $UY->is_multisite_plan();
        if (!(is_multisite() && $UY->is_multisite_versi())) {
            goto EbT;
        }
        MO_Oauth_Debug::mo_oauth_log("\115\x75\154\x74\x69\163\151\164\x65\40\120\x6c\141\x6e");
        $jd = $UY->mo_oauth_client_get_option("\155\x6f\x5f\157\141\165\164\150\137\x63\x33\x56\x69\143\62\154\60\x5a\x58\x4e\x7a\x5a\x57\170\x6c\131\63\x52\x6c\132\x41");
        $He = array();
        if (!isset($jd)) {
            goto Jeq;
        }
        $He = json_decode($UY->mooauthdecrypt($jd), true);
        Jeq:
        $lt = false;
        if (!(is_array($He) && in_array($blog_id, $He))) {
            goto Kme;
        }
        $lt = true;
        Kme:
        $hg = intval($UY->mo_oauth_client_get_option("\156\157\x4f\146\x53\165\x62\x53\x69\x74\x65\x73"));
        $A7 = get_sites(["\x6e\165\155\x62\145\x72" => 1000]);
        if (!(is_multisite() && $Ec && ($Ec && !$lt && $hg < 1000))) {
            goto Ni2;
        }
        $kC = "\131\x6f\x75\x20\150\141\x76\145\x20\x6e\x6f\x74\40\165\x70\147\x72\x61\144\145\144\x20\x74\157\x20\164\150\x65\x20\x63\x6f\162\x72\x65\143\x74\x20\154\x69\143\x65\156\x73\145\x20\x70\x6c\x61\x6e\x2e\40\x45\x69\164\x68\145\x72\x20\171\157\x75\x20\x68\141\166\145\40\x70\165\162\x63\150\141\163\145\144\x20\x66\157\x72\40\151\x6e\143\x6f\162\x72\x65\143\164\x20\156\157\x2e\x20\157\146\x20\163\x69\164\x65\x73\40\x6f\162\x20\171\157\165\x20\150\x61\166\145\x20\x63\x72\x65\141\164\145\x64\40\x61\x20\156\x65\x77\x20\x73\165\142\x73\151\x74\145\56\40\x43\x6f\156\164\141\x63\164\40\164\x6f\40\171\157\165\x72\40\x61\x64\155\151\156\151\x73\164\x72\141\164\157\x72\40\164\x6f\40\165\x70\147\162\141\x64\x65\x20\171\157\165\x72\x20\x73\165\142\x73\151\x74\145\x2e";
        MO_Oauth_Debug::mo_oauth_log($kC);
        $UY->handle_error($kC);
        wp_die($kC);
        Ni2:
        EbT:
        if ($user) {
            goto TJx;
        }
        return;
        TJx:
        $Pc = '';
        if (isset($this->config["\156\x65\167\x5f\x72\x65\147\151\163\164\x65\162\x5f\165\163\x65\162\x5f\x75\162\154"]) && '' !== $this->config["\x6e\145\x77\137\x72\145\147\x69\x73\x74\x65\162\x5f\x75\x73\x65\x72\137\165\x72\x6c"] && $TE) {
            goto MTv;
        }
        if (isset($this->config["\x61\146\x74\x65\162\137\x6c\157\147\151\x6e\x5f\x75\x72\x6c"]) && '' !== $this->config["\141\146\x74\x65\162\x5f\154\157\147\x69\x6e\137\x75\162\154"]) {
            goto a_s;
        }
        $EO = $CW->get_value("\162\x65\x64\151\x72\x65\x63\164\x5f\x75\162\151");
        $AK = $EO;
        $U7 = parse_url($EO);
        MO_Oauth_Debug::mo_oauth_log("\122\x65\144\151\x72\145\143\x74\x20\x55\x72\154\x20\x63\157\x6d\x70\x6f\156\x65\x6e\164\163\40\x3d\76");
        MO_Oauth_Debug::mo_oauth_log($U7);
        if (!(isset($U7["\x70\x61\164\150"]) && strpos($U7["\160\141\x74\150"], "\167\x70\55\154\157\x67\151\x6e\x2e\x70\150\x70") !== false)) {
            goto Sux;
        }
        $EO = site_url();
        Sux:
        if (!isset($U7["\x71\165\145\162\171"])) {
            goto JNP;
        }
        parse_str($U7["\161\165\145\162\171"], $tw);
        if (!isset($tw["\x72\145\x64\x69\x72\145\143\x74\x5f\x74\157"])) {
            goto qO3;
        }
        if (preg_match("\57\x72\145\144\x69\162\x65\x63\164\x5f\x74\x6f\75\x28\x2e\52\x29\x2f\x69", $AK, $Bz)) {
            goto Izl;
        }
        $EO = $tw["\162\145\144\x69\162\145\x63\164\x5f\164\157"];
        goto C3W;
        Izl:
        $EO = urldecode($Bz[1]);
        C3W:
        qO3:
        JNP:
        $Pc = rawurldecode($EO && '' !== $EO ? $EO : site_url());
        MO_Oauth_Debug::mo_oauth_log("\103\165\x73\164\x6f\155\40\125\x52\x4c\x20\x61\146\164\145\x72\40\154\x6f\147\151\x6e\40\144\x65\146\x61\x75\154\164\x20\75\x3e" . $Pc);
        $kV = isset($this->config["\x77\150\151\164\x65\154\151\x73\164\x5f\x72\145\x64\x69\x72\x65\143\x74\x5f\165\162\x6c"]) ? $this->config["\167\x68\151\x74\x65\154\151\163\x74\137\162\145\x64\x69\x72\145\x63\x74\137\x75\x72\x6c"] : '';
        $lt = false;
        $tW = isset($this->config["\167\150\151\x74\145\x6c\x69\163\x74\x5f\x72\x65\x64\x69\162\x65\x63\164\x5f\165\162\x6c\163"]) ? $this->config["\167\150\151\164\x65\x6c\x69\163\x74\137\162\145\x64\x69\x72\145\143\x74\x5f\x75\162\x6c\x73"] : '';
        if (!(!empty($tW) && isset($tW) && isset($kV) && !empty($kV))) {
            goto eTx;
        }
        $pr = explode("\x3b", $tW);
        MO_Oauth_Debug::mo_oauth_log("\x57\150\x69\x74\145\154\x69\163\x74\x20\x52\x65\144\x69\162\145\143\164\40\125\162\154\163\40\75\76");
        MO_Oauth_Debug::mo_oauth_log($pr);
        $Pc = strtolower($Pc);
        $Pc = trim(trim($Pc), "\57");
        MO_Oauth_Debug::mo_oauth_log("\x53\x53\117\x20\x52\145\144\x69\x72\145\143\x74\40\x55\x72\154\75\76");
        MO_Oauth_Debug::mo_oauth_log($Pc);
        foreach ($pr as $FZ) {
            $FZ = strtolower($FZ);
            if (!ctype_space(substr($FZ, -1))) {
                goto N3e;
            }
            $FZ = substr_replace($FZ, '', -1);
            N3e:
            $FZ = trim(trim($FZ), "\57");
            if (!(substr($FZ, -1) == "\x2a")) {
                goto y9B;
            }
            $FZ = substr_replace($FZ, '', -1);
            if (!(strpos($Pc, $FZ) !== false)) {
                goto uJC;
            }
            $lt = true;
            goto Bk9;
            uJC:
            y9B:
            if (!(strcmp($Pc, $FZ) == 0)) {
                goto iwR;
            }
            $lt = true;
            goto Bk9;
            iwR:
            aQm:
        }
        Bk9:
        if ($lt) {
            goto R9b;
        }
        $Pc = home_url();
        R9b:
        eTx:
        if (!(strpos($Pc, "\x6d\x6f\x5f\x63\x68\x61\x6e\147\x65\137\x74\157\x5f\150\x61\x73\x68") !== false)) {
            goto wCr;
        }
        $Pc = str_replace("\x6d\x6f\x5f\143\150\x61\x6e\x67\145\137\164\x6f\x5f\x68\x61\163\x68", "\x23", $Pc);
        wCr:
        if (!has_filter("\x6d\x6f\x5f\157\141\165\x74\x68\137\x64\151\163\137\x75\x70\x64\x61\164\145\137\141\x63\164\x75\x61\x6c\x5f\x6c\x69\x6e\x6b")) {
            goto g2W;
        }
        $Pc = apply_filters("\x6d\157\137\x6f\141\x75\x74\x68\137\x64\x69\x73\x5f\165\160\144\141\x74\x65\x5f\141\x63\164\165\141\x6c\137\154\x69\156\153", $Pc, $tu);
        g2W:
        goto hWM;
        a_s:
        $Pc = $this->config["\141\146\164\145\x72\x5f\x6c\x6f\147\x69\x6e\x5f\165\x72\x6c"];
        MO_Oauth_Debug::mo_oauth_log("\x43\165\163\164\157\x6d\40\x55\122\114\x20\141\146\164\145\162\40\154\157\x67\x69\x6e\40\143\x6f\156\146\x69\147\165\x72\x65\144\56\x20\75\x3e" . $Pc);
        hWM:
        goto fcl;
        MTv:
        $Pc = $this->config["\156\145\167\137\x72\x65\x67\151\163\x74\145\x72\137\165\x73\145\x72\137\165\x72\x6c"];
        MO_Oauth_Debug::mo_oauth_log("\103\165\x73\164\157\155\x20\125\x52\x4c\40\141\146\x74\x65\x72\x20\156\x65\167\x20\x72\145\147\151\163\164\x65\x72\x20\x75\x73\x65\x72\x20\x63\157\156\x66\151\x67\165\x72\x65\x64\x2e\x20\75\x3e" . $Pc);
        fcl:
        if (!($UY->get_versi() === 1)) {
            goto qaV;
        }
        if (isset($k0["\145\x6e\141\142\x6c\145\x5f\x72\x6f\x6c\145\x5f\155\x61\160\160\151\x6e\147"])) {
            goto p8u;
        }
        $k0["\x65\156\x61\142\154\x65\x5f\x72\x6f\x6c\x65\x5f\x6d\x61\x70\x70\151\156\147"] = true;
        if (!(isset($k0["\143\154\151\x65\x6e\x74\x5f\143\x72\x65\144\x73\137\145\x6e\143\162\x70\x79\164\x65\x64"]) && boolval($k0["\x63\x6c\151\145\x6e\x74\x5f\x63\162\145\x64\163\137\145\x6e\143\x72\160\x79\x74\x65\x64"]))) {
            goto bvL;
        }
        $k0["\143\154\x69\145\x6e\x74\x5f\151\144"] = $UY->mooauthencrypt($k0["\x63\x6c\x69\145\x6e\x74\x5f\x69\144"]);
        $k0["\143\x6c\151\x65\156\x74\x5f\163\145\143\x72\x65\x74"] = $UY->mooauthencrypt($k0["\x63\154\151\x65\156\x74\137\x73\x65\x63\x72\x65\x74"]);
        bvL:
        $UY->set_app_by_name($mE["\x61\x70\160\x5f\156\141\x6d\145"], $k0);
        p8u:
        if (!(!user_can($gw, "\141\x64\x6d\x69\156\x69\163\x74\x72\141\x74\x6f\x72") && $TE || !isset($k0["\x6b\x65\145\x70\x5f\x65\x78\x69\x73\164\x69\156\x67\x5f\x75\x73\x65\x72\x5f\162\x6f\x6c\x65\x73"]) || 1 !== intval($k0["\153\x65\x65\x70\137\x65\170\151\163\164\x69\x6e\x67\x5f\165\x73\145\x72\137\162\x6f\x6c\x65\163"]))) {
            goto RZO;
        }
        $this->mo_oauth_client_map_default_role($gw, $k0);
        MO_Oauth_Debug::mo_oauth_log("\x52\157\154\x65\x20\x4d\141\160\x70\x69\x6e\147\x20\104\157\156\x65");
        RZO:
        qaV:
        do_action("\x6d\157\x5f\157\x61\165\164\150\x5f\x63\x6c\151\x65\156\164\x5f\155\x61\x70\137\162\157\x6c\145\163", array("\x75\x73\145\x72\x5f\151\144" => $gw, "\x61\x70\x70\x5f\143\x6f\x6e\146\151\147" => $k0, "\x6e\x65\x77\137\x75\x73\145\x72" => $TE, "\162\x65\x73\x6f\x75\162\143\x65\137\157\x77\x6e\x65\162" => $vw, "\x61\160\160\137\156\x61\x6d\x65" => $FX, "\143\x6f\156\146\x69\x67" => $this->config));
        MO_Oauth_Debug::mo_oauth_log("\122\x6f\x6c\145\x20\115\x61\160\x70\151\156\x67\x20\x44\x6f\x6e\145");
        do_action("\x6d\x6f\137\157\x61\165\164\150\137\154\x6f\147\147\145\144\x5f\x69\x6e\x5f\165\163\145\162\x5f\164\x6f\x6b\145\x6e", $user, $Jq);
        do_action("\155\157\137\x6f\141\165\x74\150\x5f\x61\144\x64\x5f\144\x69\163\137\165\x73\x65\162\137\163\145\162\x76\x65\x72", $gw, $Jq, $vw);
        $this->check_status(array("\x6d\x73\x67" => "\x4c\157\x67\x69\x6e\40\123\165\143\143\145\x73\163\146\x75\154\41", "\x63\157\x64\x65" => "\x4c\117\107\x49\x4e\x5f\x53\125\x43\103\105\123\123", "\x73\x74\141\x74\165\x73" => true, "\x61\x70\x70\154\x69\143\141\x74\151\157\x6e" => $FX, "\143\x6c\x69\x65\156\x74\137\151\x70" => $UY->get_client_ip(), "\156\141\x76\151\x67\x61\164\151\157\156\165\162\154" => $Pc, "\x65\x6d\141\x69\x6c" => $sX, "\165\163\x65\x72\x6e\141\155\x65" => $tu, "\x72\x65\163\157\165\162\x63\145\x5f\157\x77\156\145\x72" => $vw), $An);
        if (!$O2) {
            goto HsU;
        }
        return $user;
        HsU:
        do_action("\155\x6f\x5f\x6f\141\165\164\150\137\163\145\x74\137\x6c\x6f\147\151\156\137\143\x6f\157\x6b\151\x65");
        do_action("\x6d\x6f\137\157\x61\165\x74\x68\x5f\x67\145\x74\x5f\x75\x73\x65\x72\137\x61\x74\164\162\x73", $user, $vw);
        update_user_meta($user->ID, "\x6d\157\x5f\x6f\x61\165\x74\x68\x5f\x63\154\x69\145\156\164\137\x6c\141\163\x74\137\151\144\x5f\x74\157\x6b\145\x6e", isset($Jq["\x69\144\137\x74\157\153\145\x6e"]) ? $Jq["\x69\x64\x5f\164\157\153\x65\156"] : $Jq["\141\x63\143\x65\x73\x73\137\x74\157\x6b\145\156"]);
        wp_set_current_user($user->ID);
        $yL = false;
        $yL = apply_filters("\155\157\137\162\x65\155\145\x6d\x62\x65\x72\137\x6d\x65", $yL);
        wp_set_auth_cookie($user->ID, $yL);
        MO_Oauth_Debug::mo_oauth_log("\x57\120\x20\117\101\165\164\150\x20\143\157\157\x6b\x69\x65\40\163\145\x74\x74\x65\x64\56");
        if (!isset($vw["\162\157\154\145\163"])) {
            goto mBF;
        }
        apply_filters("\x6d\157\x5f\157\x61\165\x74\150\x5f\165\x70\144\x61\164\x65\x5f\142\142\x70\x5f\162\157\154\x65", $user->ID, $vw["\162\x6f\x6c\x65\x73"]);
        mBF:
        do_action("\x6d\x6f\137\167\160\x5f\165\163\x65\x72\x5f\141\x74\x74\162\151\142\165\x74\x65\x73", $gw, $vw, $FX, "\x4f\x41\x55\124\x48", $TE);
        if (!has_action("\155\x6f\x5f\150\x61\143\153\x5f\154\x6f\x67\151\x6e\x5f\x73\145\163\x73\151\x6f\x6e\137\162\145\x64\151\162\x65\143\164")) {
            goto Fdj;
        }
        $s8 = $UY->gen_rand_str();
        $EW = $UY->gen_rand_str();
        $gL = array("\165\163\x65\162\x5f\151\x64" => $user->ID, "\x75\x73\145\x72\137\160\x61\163\163\167\x6f\x72\144" => $EW);
        set_transient($s8, $gL);
        do_action("\x6d\157\137\150\x61\143\153\x5f\154\157\147\x69\x6e\137\x73\145\163\x73\x69\157\156\x5f\x72\145\144\151\162\x65\x63\164", $user, $EW, $s8, $Pc);
        Fdj:
        do_action("\167\x70\x5f\x6c\x6f\x67\151\x6e", $user->user_login, $user);
        MO_Oauth_Debug::mo_oauth_log("\125\163\x65\x72\40\x6c\x6f\x67\x67\145\144\x20\151\156");
        setcookie("\x6d\x6f\137\x6f\141\165\x74\150\x5f\x6c\157\147\x69\156\137\141\160\x70\137\163\x65\x73\x73\x69\157\x6e", $FX, time() + 43200, "\x2f", '', true, true);
        do_action("\155\x6f\137\157\x61\165\164\150\137\x67\x65\x74\x5f\164\157\x6b\145\156\x5f\x66\157\162\x5f\150\x65\141\144\154\x65\x73\163", $user, $Jq, $Pc);
        do_action("\155\157\x5f\x6f\141\165\x74\x68\137\147\145\x74\x5f\143\165\x72\162\x65\156\164\x5f\x61\160\160\x6e\141\155\145", $FX);
        $zK = $CW->get_value("\162\x65\163\164\x72\151\143\x74\x72\145\144\x69\162\x65\143\164") !== false;
        $Ri = $CW->get_value("\x70\x6f\x70\165\160") === "\151\x67\156\157\x72\145";
        if (isset($this->config["\160\x6f\160\165\160\137\154\x6f\x67\151\156"]) && 1 === intval($this->config["\x70\x6f\x70\x75\160\x5f\154\157\x67\151\x6e"]) && !$Ri && !boolval($zK)) {
            goto gXq;
        }
        do_action("\155\x6f\x5f\x6f\141\x75\164\150\137\162\x65\x64\x69\x72\x65\143\164\x5f\157\x61\165\164\x68\137\165\x73\145\162\163", $user, $Pc);
        MO_Oauth_Debug::mo_oauth_log("\125\163\145\x72\x20\x72\x65\144\151\x72\145\x63\x74\145\x64\40\x74\x6f\x20\x3d\76" . $Pc);
        wp_redirect($Pc);
        goto IHR;
        gXq:
        MO_Oauth_Debug::mo_oauth_log("\x4f\x70\x65\156\x65\x64\40\154\x6f\147\151\x6e\40\x77\151\x6e\x64\157\x77\40\151\x6e\40\160\x6f\160\x75\x70\x2e");
        if (!has_filter("\x6d\157\x5f\x6f\141\x75\x74\150\137\x72\145\x64\151\162\x65\x63\x74\137\157\x61\x75\164\x68\137\165\x73\x65\162\163")) {
            goto UHX;
        }
        $Pc = apply_filters("\155\157\137\x6f\x61\165\164\150\137\162\x65\144\x69\162\145\143\x74\137\157\x61\x75\164\x68\x5f\165\163\x65\162\163", $user, $Pc);
        UHX:
        MO_Oauth_Debug::mo_oauth_log("\x55\163\x65\x72\40\162\145\x64\x69\162\x65\143\x74\145\144\x20\x74\x6f\x20\x3d\x3e" . $Pc);
        echo "\x3c\x73\x63\x72\151\160\x74\x3e\12\x9\x9\11\50\146\165\156\x63\x74\151\x6f\x6e\x28\x29\x20\173\xa\x9\11\x9\x9\x76\x61\162\x20\x72\x65\x64\x69\162\x65\x63\x74\125\162\154\40\x3d\x20\x22" . esc_js($Pc) . "\42\73\xa\12\11\x9\x9\x9\57\57\x20\124\x72\x79\40\x6c\157\x63\141\x6c\x53\164\157\162\141\147\x65\xa\11\11\x9\x9\151\x66\x20\50\164\171\x70\x65\x6f\x66\x20\154\157\143\141\x6c\x53\164\157\x72\141\147\x65\40\41\75\x3d\40\x22\165\x6e\x64\x65\x66\151\156\x65\x64\42\x20\x26\x26\x20\x6c\157\x63\141\154\123\164\157\162\x61\147\145\x2e\147\145\164\x49\164\145\155\50\42\163\145\164\x4c\157\143\141\x6c\x53\164\157\162\x61\147\145\x22\51\12\51\x20\173\12\11\11\11\11\x9\11\x9\x9\11\x9\11\x6c\x6f\x63\x61\x6c\x53\x74\157\x72\141\x67\145\x2e\x72\x65\x6d\157\166\145\111\164\x65\155\x28\42\x73\x65\164\x4c\x6f\143\141\x6c\123\164\x6f\162\x61\147\145\x22\x29\x3b\12\12\11\11\11\11\x9\x74\x72\171\x20\173\xa\11\x9\x9\11\x9\x9\57\x2f\40\x53\x65\164\x20\141\154\x6c\x20\x72\145\161\165\151\x72\x65\144\40\144\x61\164\x61\40\x69\156\x20\x6c\157\143\x61\x6c\x53\164\157\162\141\x67\x65\xa\x9\x9\11\x9\x9\x9\x6c\157\143\141\x6c\x53\164\157\x72\x61\147\145\x2e\x73\x65\164\x49\164\145\x6d\x28\42\157\141\165\x74\150\137\x72\x65\x64\x69\x72\x65\x63\x74\137\165\162\x6c\x22\54\x20\x72\x65\144\151\162\x65\143\164\x55\x72\x6c\51\x3b\xa\11\x9\x9\11\11\x9\x6c\x6f\143\x61\x6c\x53\164\x6f\x72\141\x67\x65\x2e\x73\x65\x74\x49\x74\145\x6d\x28\42\x6f\141\x75\164\150\x5f\x72\x65\x73\x75\x6c\x74\x5f\x66\x6c\x61\147\x22\x2c\x20\42\x74\162\x75\x65\42\51\73\12\x9\x9\11\11\11\x9\167\151\156\144\x6f\167\x2e\x63\154\157\x73\145\50\x29\x3b\xa\11\11\x9\x9\x9\175\40\143\141\164\143\150\x28\145\51\x20\x7b\12\x9\x9\11\11\11\x9\167\151\156\144\157\167\56\x6c\157\x63\141\x74\x69\x6f\x6e\56\150\x72\x65\146\40\75\40\162\145\144\x69\x72\145\143\x74\125\x72\154\x3b\12\11\11\11\11\x9\175\12\11\11\11\11\x7d\40\x65\x6c\163\x65\x20\x7b\12\x9\x9\11\x9\x9\151\146\40\50\x77\151\x6e\x64\x6f\x77\56\x6f\160\x65\x6e\145\162\x20\x26\46\40\x74\x79\160\145\x6f\146\x20\167\x69\156\x64\157\x77\x2e\157\160\145\156\145\x72\56\110\141\x6e\144\x6c\145\120\x6f\x70\165\x70\x52\x65\163\x75\154\164\40\75\75\75\40\42\x66\165\x6e\143\164\x69\157\156\42\51\x20\x7b\xa\11\x9\x9\11\167\x69\x6e\144\x6f\167\x2e\157\160\145\156\x65\162\x2e\x48\141\x6e\x64\154\x65\x50\157\x70\165\160\122\x65\163\x75\154\x74\50\x22" . $Pc . "\42\x29\x3b\x77\151\156\144\x6f\167\x2e\x63\x6c\x6f\163\x65\x28\x29\73\12\x9\11\x9\x7d\40\145\x6c\163\x65\x20\x7b\xa\11\11\11\x9\167\x69\x6e\x64\157\x77\x2e\x6c\x6f\x63\x61\x74\x69\x6f\x6e\56\x72\145\160\154\x61\x63\x65\50\42" . $Pc . "\42\51\73\xa\11\x9\11\175\xa\11\11\x9\11\x7d\12\11\x9\11\x7d\x29\x28\x29\x3b\xa\11\x9\x9\x3c\57\163\143\162\x69\x70\x74\x3e";
        IHR:
        exit;
    }
    public function check_status($mE, $An)
    {
        global $UY;
        if (isset($mE["\163\164\x61\164\x75\x73"])) {
            goto tnb;
        }
        MO_Oauth_Debug::mo_oauth_log("\x53\x6f\x6d\145\164\150\x69\x6e\x67\x20\167\145\156\164\x20\x77\162\157\x6e\147\56\40\x50\x6c\145\x61\x73\x65\x20\x74\x72\x79\x20\114\x6f\x67\147\151\156\147\x20\x69\156\x20\x61\x67\x61\x69\x6e\x2e");
        $UY->handle_error("\x53\x6f\x6d\x65\x74\x68\151\x6e\x67\x20\x77\145\x6e\x74\40\167\162\x6f\156\147\x2e\40\x50\154\x65\141\163\x65\40\164\x72\171\x20\x4c\157\x67\147\x69\156\x67\40\x69\156\x20\141\x67\141\151\x6e\56");
        wp_die(wp_kses("\123\157\x6d\x65\x74\x68\151\x6e\x67\x20\167\145\156\164\40\167\x72\x6f\x6e\x67\x2e\x20\x50\x6c\145\141\x73\145\40\x74\x72\x79\40\x4c\x6f\147\147\x69\156\x67\x20\151\156\x20\x61\147\x61\x69\x6e\56", \mo_oauth_get_valid_html()));
        tnb:
        if (!(isset($mE["\163\x74\x61\164\165\x73"]) && true === $mE["\163\x74\141\x74\165\x73"] && (isset($mE["\143\157\x64\145"]) && "\114\117\x47\x49\x4e\137\x53\125\103\x43\105\x53\123" === $mE["\x63\157\x64\145"]))) {
            goto euS;
        }
        return true;
        euS:
        if (!(true !== $mE["\163\164\x61\x74\x75\163"])) {
            goto Wrd;
        }
        $va = isset($mE["\x6d\163\147"]) && !empty($mE["\x6d\163\147"]) ? $mE["\x6d\163\x67"] : "\x53\x6f\x6d\x65\x74\x68\151\x6e\x67\40\167\x65\x6e\164\40\x77\162\x6f\156\x67\56\40\x50\154\x65\x61\163\145\40\164\x72\x79\40\x4c\x6f\x67\147\x69\x6e\x67\40\x69\x6e\40\141\x67\x61\x69\x6e\56";
        MO_Oauth_Debug::mo_oauth_log($va);
        $UY->handle_error($va);
        wp_die(wp_kses($va, \mo_oauth_get_valid_html()));
        exit;
        Wrd:
    }
    public function skip_email_exist($L6)
    {
        define("\x57\120\137\x49\115\x50\117\x52\124\111\116\107", "\123\x4b\111\120\x5f\105\x4d\101\111\114\x5f\105\x58\x49\x53\x54");
        return $L6;
    }
}
