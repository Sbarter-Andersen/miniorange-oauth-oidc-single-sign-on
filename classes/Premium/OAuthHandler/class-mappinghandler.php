<?php


namespace MoOauthClient\Premium;

use MoOauthClient\Mo_Oauth_Debug;
class MappingHandler
{
    private $user_id = 0;
    private $app_config = array();
    private $group_mapping_attr;
    private $group_name = '';
    private $is_new_user = false;
    public function __construct($gw = 0, $k0 = array(), $Wo = '', $TE = false)
    {
        if (!(!array($k0) || empty($k0))) {
            goto zyQ;
        }
        return;
        zyQ:
        $Uh = is_array($Wo) ? $Wo : $this->get_group_array($Wo);
        $this->group_name = $Uh;
        $this->user_id = $gw;
        $this->app_config = $k0;
        $this->is_new_user = $TE;
        $this->group_mapping_attr = array();
    }
    private function get_group_array($pN)
    {
        $Ub = json_decode($pN, true);
        return is_array($Ub) && json_last_error() === JSON_ERROR_NONE ? $Ub : explode("\x3b", $pN);
    }
    public function apply_custom_attribute_mapping($vw)
    {
        if (!(!isset($this->app_config["\x63\165\163\x74\157\155\x5f\x61\164\164\x72\163\137\x6d\141\x70\160\151\x6e\147"]) || empty($this->app_config["\143\x75\163\x74\x6f\x6d\137\x61\164\x74\x72\163\137\155\141\160\x70\151\x6e\147"]))) {
            goto N0E;
        }
        return;
        N0E:
        global $UY;
        $Jj = -1;
        $lo = $this->app_config["\143\165\x73\x74\x6f\155\x5f\x61\164\164\x72\163\x5f\x6d\141\160\x70\151\156\147"];
        $UL = array();
        $J1 = "\163\x74\x61\164\x69\143\137\x76\x61\154\165\145";
        $gX = array();
        $ZJ = get_user_meta($this->user_id, "\155\x6f\137\157\x61\165\164\150\x5f\143\x75\163\x74\157\x6d\x5f\x61\x74\164\x72\151\x62\165\164\145\163", true);
        foreach ($lo as $hr => $rj) {
            $q3 = array();
            $rz = '';
            if (strpos($rj, "\x3b") !== false) {
                goto to9;
            }
            $rz = $UY->getnestedattribute($vw, $rj);
            goto Wv7;
            to9:
            $q3 = array_map("\164\162\151\x6d", explode("\73", $rj));
            foreach ($q3 as $bk => $Hf) {
                $Ku = $UY->getnestedattribute($vw, $Hf);
                $rz .= "\40" . $Ku;
                cut:
            }
            pLt:
            Wv7:
            $UL[$hr] = $rz;
            update_user_meta($this->user_id, $hr, $rz);
            $gX = explode("\56", $rj);
            if (!(strpos($rj, $J1) !== false && isset($gX[1]) && $gX[1] !== '')) {
                goto Ry0;
            }
            $ne = $gX[1];
            $bG = get_user_meta($this->user_id, $hr, true);
            $DT = [];
            if (!(is_array($ZJ) && isset($ZJ[$hr]))) {
                goto c6J;
            }
            $DT = (array) $ZJ[$hr];
            c6J:
            if (empty($bG)) {
                goto jrB;
            }
            if (is_array($bG)) {
                goto Ob6;
            }
            $ko = $bG === $ne ? [$bG] : [$bG, $ne];
            goto WLf;
            jrB:
            if (!empty($DT)) {
                goto bHj;
            }
            $ko = [$ne];
            goto su5;
            bHj:
            $ko = $DT;
            if (in_array($ne, $ko, true)) {
                goto b9M;
            }
            $ko[] = $ne;
            b9M:
            su5:
            goto WLf;
            Ob6:
            $ko = $bG;
            if (in_array($ne, $ko, true)) {
                goto ncy;
            }
            $ko[] = $ne;
            ncy:
            WLf:
            $fb = is_array($bG) ? $bG : [$bG];
            if (!($ko !== $fb)) {
                goto KHP;
            }
            update_user_meta($this->user_id, $hr, $ko);
            KHP:
            $UL[$hr] = $ko;
            Ry0:
            Cd3:
        }
        hSB:
        update_user_meta($this->user_id, "\155\x6f\x5f\157\141\165\x74\x68\x5f\143\x75\163\164\x6f\x6d\x5f\141\164\x74\x72\x69\142\x75\x74\145\x73", $UL);
    }
    public function sent_attributes_to_integrator($vw, $fj)
    {
        MO_Oauth_Debug::mo_oauth_log("\123\145\x6e\144\x20\x61\164\x74\x72\x69\x62\165\164\145\x73\x20\164\x6f\x20\151\x6e\x74\x65\x67\x72\x61\164\x6f\162\56");
        $ZR = false;
        foreach ($this->group_name as $rj) {
            if (empty($rj)) {
                goto gEv;
            }
            $ZR = true;
            goto eht;
            gEv:
            aLi:
        }
        eht:
        if ($ZR) {
            goto dY0;
        }
        MO_Oauth_Debug::mo_oauth_log("\x47\162\x6f\165\x70\40\156\x61\x6d\x65\x20\x61\162\x72\x61\171\x20\151\x73\x20\145\155\x70\x74\x79\54\40\143\150\x65\143\x6b\40\164\150\x65\40\141\x74\x74\x72\151\142\x75\164\145\163\56");
        dY0:
        if (!$ZR) {
            goto ih9;
        }
        global $UY;
        MO_Oauth_Debug::mo_oauth_log("\107\x72\x6f\x75\160\40\156\141\155\145\40\x61\162\x72\141\x79\40\x69\163\x20\156\x6f\x74\x20\x65\x6d\160\x74\x79\x2e");
        $aV = '';
        $yN = $UY->mo_oauth_client_get_option("\x6d\x6f\x5f\x6f\x61\165\x74\x68\137\x61\160\160\163\x5f\x6c\x69\x73\164");
        $PJ = isset($this->app_config["\165\156\151\x71\165\x65\x5f\141\160\160\151\144"]) ? $this->app_config["\165\156\151\x71\x75\x65\137\141\x70\160\151\144"] : '';
        if (!is_array($yN)) {
            goto Sb0;
        }
        foreach ($yN as $zy => $gL) {
            $SC = $gL->get_app_config();
            if ($this->app_config["\141\x70\x70\x49\144"] == $SC["\141\160\x70\111\144"] && $PJ === $zy) {
                goto rxU;
            }
            $aV = isset($this->app_config["\141\160\x70\x49\144"]) ? $this->app_config["\141\x70\x70\x49\144"] : '';
            goto Jhm;
            rxU:
            MO_Oauth_Debug::mo_oauth_log("\x63\157\155\160\x61\162\145\x64\x20\x61\156\144\x20\x66\157\165\x6e\144\x20\x63\165\162\x72\x65\x6e\164\40\x61\160\160\x20\x2d\40" . $zy);
            $aV = $zy;
            Jhm:
            NEu:
        }
        uhE:
        Sb0:
        $F9 = isset($this->app_config["\x75\163\x65\162\156\x61\x6d\x65\137\x61\164\164\x72"]) ? $this->app_config["\x75\x73\145\x72\x6e\x61\x6d\x65\x5f\x61\164\164\x72"] : '';
        $kr = isset($this->app_config["\145\x6d\141\151\x6c\x5f\x61\164\x74\x72"]) ? $this->app_config["\x65\155\x61\x69\x6c\137\141\164\x74\162"] : '';
        $Ev = isset($this->app_config["\x66\151\162\163\164\156\141\155\x65\137\141\164\164\162"]) ? $this->app_config["\x66\x69\x72\163\164\x6e\x61\x6d\145\137\x61\x74\x74\162"] : '';
        $eQ = isset($this->app_config["\x6c\141\x73\164\x6e\x61\x6d\145\x5f\141\164\164\162"]) ? $this->app_config["\x6c\x61\x73\x74\x6e\141\155\x65\x5f\141\164\164\x72"] : '';
        $tu = $UY->getnestedattribute($vw, $F9);
        $sX = $UY->getnestedattribute($vw, $kr);
        $Gf = $UY->getnestedattribute($vw, $Ev);
        $Qa = $UY->getnestedattribute($vw, $eQ);
        Mo_Oauth_Debug::mo_oauth_log("\x53\145\x6e\x74\x20\144\145\x74\x61\151\154\x73\40\164\157\40\111\x6e\x74\145\147\162\x61\x74\157\x72\x3a\40");
        Mo_Oauth_Debug::mo_oauth_log($tu);
        Mo_Oauth_Debug::mo_oauth_log(json_encode($this->group_name));
        Mo_Oauth_Debug::mo_oauth_log($aV);
        $zN = apply_filters("\x6d\x6f\137\x75\x70\144\141\x74\x65\x5f\154\x65\x61\x72\156\144\x61\163\150\x5f\x67\162\157\165\160\137\155\141\x70\x70\151\156\147", $vw, true, $this->user_id);
        MO_Oauth_Debug::mo_oauth_log($zN ? "\120\x72\x6f\143\x65\x65\x64\x69\156\x67\40\167\x69\164\150\40\114\145\141\162\156\x44\x61\163\x68\40\x67\x72\x6f\x75\x70\40\155\141\x70\160\151\x6e\147\x20\165\x70\x64\141\164\145\x2e" : "\x53\153\x69\160\160\151\156\x67\x20\114\145\141\x72\156\x44\x61\x73\150\40\147\162\x6f\x75\x70\40\x6d\141\x70\x70\x69\x6e\x67\x20\165\x70\144\x61\164\145\x2e");
        if (!$zN) {
            goto IJH;
        }
        do_action("\x6d\157\x5f\x6f\141\165\164\x68\137\141\x74\164\x72\x69\x62\x75\164\145\163", $tu, $sX, $Gf, $Qa, $this->group_name, $aV, $fj);
        IJH:
        ih9:
    }
    public function apply_role_mapping($vw)
    {
        $gm = isset($this->app_config["\x72\x6f\154\145\x5f\155\141\160\x70\151\156\x67\137\x74\x79\x70\145"]) ? $this->app_config["\x72\157\x6c\x65\137\155\x61\160\160\151\x6e\147\137\164\171\160\145"] : 1;
        if ($gm == 1) {
            goto ft0;
        }
        if ($gm == 2) {
            goto U4A;
        }
        goto KR0;
        ft0:
        if (!has_filter("\x6d\157\137\x73\x75\142\163\151\x74\145\137\143\150\x65\x63\x6b\x5f\141\x6c\x6c\x6f\x77\137\154\x6f\147\x69\156")) {
            goto jL0;
        }
        $G2 = apply_filters("\155\x6f\137\x73\x75\142\x73\151\x74\145\137\x63\150\145\143\153\x5f\145\170\151\x73\164\151\x6e\147\x5f\162\x6f\x6c\x65\163", $this->app_config, $this->is_new_user);
        if (!($G2 === true)) {
            goto DkO;
        }
        return;
        DkO:
        goto k5Y;
        jL0:
        if (!(!$this->is_new_user && isset($this->app_config["\x6b\x65\x65\160\137\145\170\x69\163\x74\151\x6e\147\x5f\165\163\x65\162\137\162\157\x6c\145\x73"]) && 1 === intval($this->app_config["\153\x65\x65\x70\137\x65\x78\x69\163\x74\151\156\x67\137\165\x73\145\162\137\x72\x6f\154\145\163"]))) {
            goto KMy;
        }
        $this->sent_attributes_to_integrator($vw, $this->is_new_user);
        Mo_Oauth_Debug::mo_oauth_log("\x4b\x65\x65\160\x20\x65\x78\151\x73\x74\x69\156\x67\x20\165\x73\x65\x72\163\x20\x72\157\154\x65\54\40\x66\165\x6e\x63\x74\151\157\x6e\x61\x6c\151\164\x79\40\x65\x6e\x61\142\x6c\145\x64\56");
        Mo_Oauth_Debug::mo_oauth_log("\x52\x6f\x6c\x65\40\x77\157\156\47\x74\x20\142\x65\x20\x75\x70\144\x61\164\145\x64\x20\146\157\x72\x20\145\x78\x69\163\164\x69\x6e\147\40\x75\x73\145\x72\x2e");
        return;
        KMy:
        k5Y:
        $tB = new \WP_User($this->user_id);
        if (!(isset($this->app_config["\145\x6e\141\x62\154\145\137\x72\x6f\x6c\145\137\155\x61\x70\x70\x69\156\147"]) && !boolval($this->app_config["\x65\156\141\142\154\145\x5f\x72\157\x6c\x65\137\x6d\x61\x70\160\x69\x6e\x67"]))) {
            goto x3j;
        }
        Mo_Oauth_Debug::mo_oauth_log("\122\x6f\x6c\x65\x20\x6d\x61\160\160\151\156\147\40\151\x73\x20\x64\151\163\141\x62\x6c\x65\144");
        if ($this->is_new_user) {
            goto M5O;
        }
        if (is_multisite()) {
            goto QKE;
        }
        goto iqX;
        M5O:
        $tB->set_role("\163\x75\x62\163\x63\x72\x69\142\x65\x72");
        Mo_Oauth_Debug::mo_oauth_log("\x44\145\146\x61\x75\154\x74\40\x73\165\142\163\x63\162\x69\x62\x65\162\x20\x72\157\154\x65\40\141\x73\x73\151\147\156\x20\x74\157\40\156\x65\167\40\x75\163\x65\162\x2e");
        goto iqX;
        QKE:
        if ($tB && user_can($this->user_id, "\162\x65\141\x64")) {
            goto dKR;
        }
        $tB->set_role("\x73\165\x62\x73\143\x72\x69\142\145\x72");
        Mo_Oauth_Debug::mo_oauth_log("\x44\x65\x66\x61\165\x6c\164\x20\x73\x75\x62\x73\x63\162\x69\142\x65\162\x20\162\x6f\x6c\145\x20\141\x73\x73\151\147\x6e\x20\164\x6f\40\163\165\142\163\x69\164\x65\40\165\x73\145\162\x2e");
        dKR:
        iqX:
        return;
        x3j:
        if (!has_filter("\x6d\157\137\157\x61\x75\x74\x68\x5f\x72\141\166\x65\x6e\x5f\142\x79\137\160\141\x73\163\137\x72\x6f\154\145\137\x6d\141\160\160\151\156\147")) {
            goto kZ0;
        }
        $MP = apply_filters("\155\x6f\137\157\141\165\x74\x68\x5f\162\x61\x76\x65\156\x5f\x62\171\137\160\x61\x73\x73\x5f\162\x6f\x6c\145\x5f\x6d\x61\x70\160\x69\156\x67", $tB);
        if (!($MP === true)) {
            goto YLt;
        }
        return;
        YLt:
        kZ0:
        if (!(isset($this->app_config["\x65\x78\164\162\x61\x63\164\137\145\x6d\141\x69\154\137\x64\157\x6d\x61\151\x6e\137\146\157\162\x5f\x72\x6f\x6c\x65\155\141\x70\160\x69\156\x67"]) && boolval($this->app_config["\x65\170\x74\x72\x61\x63\164\137\145\155\x61\151\154\137\x64\157\155\141\151\x6e\137\146\157\162\137\162\157\x6c\145\x6d\x61\160\x70\151\x6e\x67"]))) {
            goto mxL;
        }
        Mo_Oauth_Debug::mo_oauth_log("\x45\x6e\141\142\x6c\x65\x64\x20\x74\x68\145\x20\x72\x6f\154\x65\x20\x6d\x61\x70\x70\151\x6e\x67\x20\142\x61\x73\x65\144\40\157\156\40\x64\x6f\x6d\141\x69\156\x2e");
        if (!empty($this->group_name)) {
            goto vhW;
        }
        MO_Oauth_Debug::mo_oauth_log("\107\162\x6f\165\x70\40\x6e\x61\x6d\x65\40\x61\x72\162\x61\x79\x20\151\163\40\x65\x6d\160\164\171\x2c\x20\143\x68\145\x63\x6b\40\162\x6f\x6c\x65\x20\155\x61\x70\160\151\156\x67\x20\x63\x6f\156\146\151\x67\x75\x72\x61\164\151\x6f\x6e\56");
        wp_die("\105\155\x61\x69\x6c\40\x64\157\155\141\151\x6e\x20\156\x6f\164\x20\162\x65\x63\145\151\x76\145\x64\x2e\40\x43\x68\x65\x63\x6b\40\x79\x6f\165\162\40\x3c\x73\164\x72\x6f\x6e\x67\x3e\122\157\154\145\40\115\141\160\160\151\156\147\74\x2f\163\x74\x72\157\x6e\x67\76\x20\143\157\x6e\x66\x69\x67\165\162\x61\164\x69\157\156\56");
        goto Op7;
        vhW:
        $this->group_mapping_attr = $this->group_name[0];
        Op7:
        if (!is_array($this->group_mapping_attr) && is_email($this->group_mapping_attr)) {
            goto IEA;
        }
        if (!$this->is_new_user) {
            goto NLJ;
        }
        require_once ABSPATH . "\167\x70\x2d\141\x64\155\151\156\57\x69\x6e\143\154\165\x64\145\163\57\x75\163\145\x72\56\x70\150\160";
        \wp_delete_user($this->user_id);
        NLJ:
        global $UY;
        MO_Oauth_Debug::mo_oauth_log("\105\155\141\x69\x6c\x20\141\144\144\x72\x65\163\163\x20\156\x6f\x74\x20\x72\x65\143\145\x69\166\x65\x64\40\151\156\x20\x74\150\x65\x20\x63\x6f\156\x66\151\147\165\x72\145\144\x20\147\x72\x6f\x75\160\40\141\164\x74\162\151\142\x75\164\145\40\156\x61\x6d\145\40\141\x73\40\164\150\145\x20\157\160\164\151\x6f\156\x20\151\163\x20\145\x6e\x61\142\154\x65\x64\40\164\x6f\40\145\x78\x74\x72\x61\143\x74\x20\x64\x6f\x6d\141\151\x6e\40\167\150\x65\x6e\40\145\155\x61\151\154\x20\x69\x73\x20\x6d\x61\x70\x70\x65\144\x20\x66\157\x72\x20\x72\157\154\145\x20\155\141\x70\160\x69\156\x67\56\40\103\x68\x65\143\x6b\x20\x79\157\165\x72\x20\122\x6f\154\x65\x20\115\141\160\x70\151\x6e\x67\40\x63\x6f\156\146\x69\147\x75\x72\141\x74\151\157\x6e\56");
        $UY->handle_error("\105\155\x61\151\154\40\x64\x6f\x6d\141\151\x6e\40\x6e\157\x74\40\x72\145\x63\x65\x69\166\145\144\x2e\40\103\x68\145\x63\x6b\40\x79\157\165\x72\x20\74\163\164\x72\x6f\x6e\147\76\122\157\154\x65\40\x4d\x61\160\x70\x69\156\147\74\57\x73\x74\x72\157\156\x67\x3e\40\143\157\x6e\146\151\147\165\x72\x61\164\151\157\156\x2e");
        wp_die("\x45\x6d\x61\x69\x6c\x20\x64\x6f\x6d\141\x69\x6e\x20\x6e\157\164\40\x72\x65\143\x65\x69\x76\145\144\x2e\x20\103\150\145\143\153\40\171\x6f\165\162\x20\x3c\x73\164\162\157\156\147\76\x52\x6f\154\145\40\x4d\x61\160\160\x69\x6e\147\x3c\x2f\163\x74\x72\x6f\156\x67\x3e\x20\143\x6f\156\146\151\147\165\162\x61\x74\x69\157\x6e\56");
        goto XOi;
        IEA:
        $this->group_mapping_attr = substr($this->group_mapping_attr, strpos($this->group_mapping_attr, "\x40") + 1);
        $this->group_name = explode("\x2c", $this->group_mapping_attr);
        XOi:
        mxL:
        $RG = 0;
        $PA = false;
        if (!has_filter("\x6d\x6f\137\163\x65\x74\x5f\x63\165\x72\162\x65\x6e\x74\137\163\x69\x74\x65\137\x72\x6f\x6c\145\x73")) {
            goto xsw;
        }
        $xg = apply_filters("\155\157\x5f\163\x65\x74\x5f\x63\165\x72\x72\x65\156\x74\x5f\x73\151\x74\x65\137\162\157\154\145\x73", $this->app_config, $this->group_name, $RG, $tB);
        goto l2j;
        xsw:
        $Et = isset($this->app_config["\x72\x6f\154\145\x5f\x6d\141\160\x70\x69\156\147\x5f\x63\x6f\165\x6e\164"]) ? intval($this->app_config["\x72\157\154\x65\x5f\x6d\141\x70\160\x69\x6e\x67\x5f\x63\x6f\165\x6e\x74"]) : 0;
        $uf = array();
        $Jj = 1;
        ZN3:
        if (!($Jj <= $Et)) {
            goto khR;
        }
        $QH = isset($this->app_config["\x5f\155\141\x70\x70\x69\156\147\x5f\153\x65\171\137" . $Jj]) ? $this->app_config["\x5f\x6d\141\160\160\x69\x6e\147\137\x6b\x65\x79\137" . $Jj] : '';
        if (!(isset($this->app_config["\145\x78\x74\x72\141\x63\164\x5f\145\155\x61\x69\154\x5f\x64\x6f\x6d\x61\151\x6e\x5f\x66\157\162\x5f\162\x6f\154\x65\155\141\160\160\x69\156\147"]) && boolval($this->app_config["\x65\170\x74\162\141\143\x74\137\145\x6d\x61\x69\x6c\137\144\x6f\155\141\151\156\137\x66\x6f\x72\137\x72\157\x6c\x65\155\x61\x70\x70\151\x6e\147"]))) {
            goto vVv;
        }
        if (!(strpos($QH, "\x40") === 0)) {
            goto gTf;
        }
        $QH = ltrim($QH, "\100");
        gTf:
        vVv:
        array_push($uf, $QH);
        foreach ($this->group_name as $EH) {
            $EH = is_bool($EH) ? $EH ? "\x74\x72\x75\x65" : "\x66\x61\154\163\145" : (is_int($EH) ? strval($EH) : $EH);
            $M8 = array_map("\x74\162\x69\x6d", explode("\73", $QH));
            $DN = isset($this->app_config["\137\155\x61\x70\160\151\156\x67\137\x76\141\154\165\145\137" . $Jj]) ? $this->app_config["\137\155\141\160\x70\151\x6e\147\x5f\166\x61\154\x75\x65\x5f" . $Jj] : '';
            $PA = apply_filters("\x6d\x6f\137\x6f\141\165\164\x68\x5f\143\154\151\x65\x6e\164\x5f\x64\171\156\141\155\x69\143\x5f\x76\141\154\x75\145\137\162\x6f\154\x65\x5f\155\x61\160\160\x69\x6e\x67", $M8, $EH, $DN);
            $w2 = array_map("\163\x74\162\166\141\154", $this->group_name);
            $so = empty(array_diff($M8, $w2));
            $sA = array_map("\164\x72\151\x6d", explode("\54", $EH));
            $ji = array_intersect($M8, $sA) == $M8;
            if (!($so || $ji || true === $PA)) {
                goto hib;
            }
            if (!$DN) {
                goto fqB;
            }
            if (!(0 === $RG)) {
                goto AW_;
            }
            $tB->set_role('');
            AW_:
            $tB->add_role($DN);
            $RG++;
            fqB:
            hib:
            kS1:
        }
        bBK:
        kUT:
        $Jj++;
        goto ZN3;
        khR:
        Mo_Oauth_Debug::mo_oauth_log("\125\x73\145\x72\40\x72\157\x6c\145\x20\165\160\144\x61\164\145\144\56");
        l2j:
        if (!has_filter("\x6d\157\x5f\x73\165\142\x73\151\x74\145\137\x63\x68\145\x63\x6b\x5f\x61\154\154\x6f\x77\137\154\157\x67\151\156")) {
            goto iKx;
        }
        $i_ = apply_filters("\x6d\x6f\x5f\x73\x75\x62\x73\151\x74\x65\x5f\x63\150\x65\143\x6b\137\141\x6c\154\157\167\137\154\x6f\147\151\x6e", $this->app_config, $this->group_name, $xg["\155\141\x70\160\145\x64\x5f\x72\157\154\x65\163"]);
        goto Xtu;
        iKx:
        if (!(isset($this->app_config["\162\x65\163\x74\162\x69\143\x74\137\154\x6f\x67\x69\x6e\x5f\146\157\x72\x5f\x6d\141\160\x70\145\144\137\162\157\x6c\145\163"]) && boolval($this->app_config["\x72\x65\x73\164\x72\151\x63\x74\137\154\157\x67\151\156\x5f\x66\157\162\x5f\x6d\x61\x70\x70\145\144\x5f\x72\x6f\154\x65\x73"]))) {
            goto QMs;
        }
        Mo_Oauth_Debug::mo_oauth_log("\x45\x6e\x61\142\x6c\x65\144\40\x66\145\141\x74\165\162\x65\72\x20\x44\x6f\x20\x4e\157\164\40\x61\x6c\x6c\157\x77\x20\154\x6f\x67\151\156\40\x69\146\40\x72\x6f\x6c\x65\x73\x20\141\162\x65\x20\x6e\157\x74\x20\155\141\x70\x70\145\144");
        if (!($RG === 0)) {
            goto GkD;
        }
        require_once ABSPATH . "\x77\160\x2d\x61\x64\x6d\x69\x6e\57\151\156\x63\154\165\144\145\163\x2f\165\163\145\162\56\x70\x68\x70";
        $n3 = !empty($this->app_config["\144\x6f\137\x6e\157\164\x5f\162\x65\155\157\166\145\x5f\x65\x78\x69\x73\164\151\x6e\147\x5f\x75\163\x65\162"]) && boolval($this->app_config["\144\157\x5f\156\157\164\x5f\x72\145\155\x6f\x76\x65\x5f\x65\170\151\x73\164\151\x6e\147\x5f\x75\163\x65\162"]);
        if (!$n3) {
            goto lj3;
        }
        Mo_Oauth_Debug::mo_oauth_log("\116\157\164\40\144\x65\154\145\164\151\x6e\147\x20\164\150\145\40\x75\163\145\x72\x20\x69\x66\x20\x74\x68\145\x69\162\x20\x72\157\154\145\141\x20\141\162\x65\x20\156\x6f\x74\x20\x6d\141\x70\160\145\144\56");
        lj3:
        if (!(!has_filter("\x6d\157\x5f\x72\145\x73\x74\162\x69\x63\x74\137\167\160\137\165\163\x65\x72\x5f\144\x65\x6c\145\164\x65") && ($this->is_new_user || !$n3))) {
            goto DWf;
        }
        \wp_delete_user($this->user_id);
        DWf:
        global $UY;
        $kC = "\x59\157\165\x20\144\157\x20\x6e\157\x74\40\x68\x61\166\145\x20\x70\145\162\155\151\163\x73\x69\x6f\x6e\x73\x20\x74\x6f\x20\154\x6f\x67\x69\156\x20\x77\151\x74\150\40\x79\157\x75\162\40\143\165\x72\162\x65\x6e\x74\40\x72\x6f\x6c\145\x73\x2e\40\120\x6c\145\x61\x73\x65\x20\143\x6f\x6e\x74\x61\x63\164\40\x74\150\x65\x20\101\144\x6d\x69\156\151\163\164\162\x61\164\157\x72\56";
        $UY->handle_error($kC);
        Mo_Oauth_Debug::mo_oauth_log("\x4f\156\154\171\40\165\x73\145\x72\x20\167\151\164\x68\40\155\x61\x70\x70\145\144\40\162\157\x6c\x65\40\167\151\154\x6c\40\x62\x65\40\x61\x6c\154\x6f\167\x20\164\157\x20\154\157\x67\151\x6e\54\40\143\150\145\143\153\40\162\157\x6c\x65\x20\x6d\141\x70\160\151\x6e\x67\x2e");
        wp_die($kC);
        GkD:
        QMs:
        Xtu:
        if (has_filter("\x6d\157\x5f\163\145\x74\x5f\x63\165\x72\162\145\x6e\x74\x5f\x73\x69\x74\145\x5f\x72\157\x6c\145\x73")) {
            goto nzO;
        }
        $this->sent_attributes_to_integrator($vw, $this->is_new_user);
        nzO:
        if (!empty($this->app_config["\162\x65\x73\x74\x72\x69\x63\164\137\x6c\x6f\147\151\156\x5f\x66\157\x72\x5f\155\141\x70\160\145\144\137\x72\157\154\145\163"])) {
            goto PD8;
        }
        if (!has_filter("\155\x6f\x5f\x73\145\164\137\143\x75\x72\162\x65\156\164\137\163\151\x74\145\137\162\157\154\x65\163")) {
            goto eJl;
        }
        $blog_id = get_current_blog_id();
        if (0 === $xg["\162\x6f\x6c\145\x73"] && isset($this->app_config["\155\x6f\x5f\x73\x75\x62\x73\151\164\145\137\162\157\x6c\x65\x5f\x6d\141\160\160\x69\x6e\x67"][$blog_id]["\137\x6d\141\160\160\x69\156\147\137\166\x61\x6c\x75\145\137\144\x65\146\x61\x75\154\164"]) && '' !== $this->app_config["\x6d\x6f\x5f\163\165\x62\163\x69\x74\145\x5f\162\157\154\x65\137\x6d\141\160\x70\151\x6e\x67"][$blog_id]["\137\155\x61\x70\x70\x69\x6e\147\137\x76\141\x6c\x75\145\137\x64\x65\x66\141\x75\154\x74"]) {
            goto VO1;
        }
        if (!(0 === $xg["\162\x6f\x6c\145\163"] && empty($this->app_config["\x6d\x6f\137\163\165\x62\163\151\164\145\x5f\162\157\x6c\x65\137\x6d\141\160\x70\x69\x6e\147"][$blog_id]["\137\155\141\160\160\x69\x6e\x67\137\166\141\154\x75\x65\x5f\144\145\x66\x61\x75\154\164"]))) {
            goto Lp0;
        }
        $tB->set_role("\x73\x75\x62\163\x63\x72\x69\x62\145\x72");
        Lp0:
        goto nEG;
        VO1:
        $tB->set_role($this->app_config["\x6d\x6f\x5f\x73\x75\142\163\x69\164\x65\x5f\162\157\x6c\145\137\155\x61\x70\160\151\156\x67"][$blog_id]["\137\x6d\141\x70\x70\151\156\x67\x5f\166\141\154\x75\x65\x5f\x64\145\x66\x61\x75\x6c\164"]);
        nEG:
        goto cwQ;
        eJl:
        if (!(0 === $RG && isset($this->app_config["\x5f\155\141\160\160\x69\156\x67\137\x76\141\x6c\165\x65\137\144\x65\146\141\165\x6c\x74"]) && '' !== $this->app_config["\137\x6d\141\x70\160\x69\x6e\x67\137\166\x61\154\165\x65\x5f\144\145\146\x61\x75\154\x74"])) {
            goto GTM;
        }
        $mN = explode("\54", $this->app_config["\137\155\141\x70\x70\151\x6e\x67\137\166\141\x6c\165\x65\x5f\144\x65\x66\x61\165\x6c\164"]);
        $RG = 0;
        foreach ($mN as $WR) {
            if (!(0 === $RG)) {
                goto uGg;
            }
            $tB->set_role('');
            uGg:
            $WR = trim($WR);
            $tB->add_role($WR);
            $RG++;
            Prb:
        }
        CM4:
        Mo_Oauth_Debug::mo_oauth_log("\104\x65\x66\141\165\154\x74\x20\x72\157\154\x65\40\141\x73\163\151\147\x6e\x65\144\40\x74\157\x20\x75\163\x65\x72");
        GTM:
        cwQ:
        PD8:
        goto KR0;
        U4A:
        Mo_Oauth_Debug::mo_oauth_log("\x53\x75\142\x73\x69\164\x65\x20\x62\141\163\x65\144\40\162\157\x6c\x65\40\155\141\160\160\151\156\147\40\x65\x6e\141\142\154\x65\x64\56");
        $blog_id = get_current_blog_id();
        if (!(user_can($this->user_id, "\x72\x65\x61\x64") && isset($this->app_config["\155\x6f\137\163\165\142\163\151\x74\x65\x5f\x72\x6f\x6c\145\137\x6d\141\160\160\x69\x6e\x67"][$blog_id]["\x6b\145\145\160\x5f\x65\170\x69\163\x74\x69\x6e\147\137\165\163\145\x72\x5f\x72\157\x6c\x65\x73"]) && 1 == intval($this->app_config["\155\x6f\x5f\x73\x75\142\x73\151\x74\x65\x5f\x72\157\154\x65\x5f\x6d\141\160\160\151\156\x67"][$blog_id]["\153\145\x65\160\x5f\145\170\151\163\x74\x69\x6e\147\x5f\x75\x73\x65\x72\x5f\x72\x6f\x6c\145\163"]))) {
            goto FZy;
        }
        $this->sent_attributes_to_integrator($vw, $this->is_new_user);
        Mo_Oauth_Debug::mo_oauth_log("\x4b\x65\x65\160\40\x65\x78\x69\163\164\x69\156\147\40\x75\163\145\162\163\40\x72\x6f\154\145\x2c\x20\x66\x75\x6e\143\x74\151\157\156\x61\x6c\x69\164\x79\x20\x65\x6e\141\x62\x6c\x65\144\x2e");
        Mo_Oauth_Debug::mo_oauth_log("\125\163\145\162\40\x69\x73\x20\141\x6c\x72\x65\x61\144\171\x20\145\170\151\163\164\x20\x6f\x6e\40\x74\150\x65\x20\163\x75\x62\x73\x69\x74\145\56");
        return true;
        FZy:
        $tB = new \WP_User($this->user_id);
        if (!(isset($this->app_config["\145\x6e\x61\142\x6c\145\137\162\x6f\154\x65\x5f\x6d\141\x70\x70\x69\x6e\147"]) && !boolval($this->app_config["\x65\x6e\x61\x62\154\x65\x5f\x72\x6f\154\x65\137\155\x61\x70\x70\x69\x6e\x67"]))) {
            goto Ed_;
        }
        Mo_Oauth_Debug::mo_oauth_log("\x52\157\154\x65\40\155\x61\x70\160\x69\x6e\147\x20\x69\x73\40\x64\151\163\141\x62\x6c\145\144");
        if ($this->is_new_user) {
            goto PBC;
        }
        if (is_multisite()) {
            goto dNj;
        }
        goto F2D;
        PBC:
        $tB->set_role("\163\x75\142\x73\x63\162\x69\142\145\162");
        Mo_Oauth_Debug::mo_oauth_log("\104\145\x66\141\165\x6c\x74\40\163\165\x62\x73\143\162\x69\x62\x65\162\x20\x72\157\154\x65\x20\x61\163\163\151\147\x6e\40\x74\157\x20\x6e\145\167\40\165\x73\145\x72\x2e");
        goto F2D;
        dNj:
        if ($tB && user_can($this->user_id, "\162\x65\x61\144")) {
            goto z8T;
        }
        $tB->set_role("\x73\165\142\x73\x63\162\151\x62\145\x72");
        Mo_Oauth_Debug::mo_oauth_log("\104\145\146\x61\x75\154\x74\x20\163\165\142\x73\x63\162\x69\x62\x65\x72\x20\162\x6f\154\145\40\141\163\163\151\147\156\x20\164\x6f\40\163\x75\142\163\x69\x74\x65\40\165\163\x65\162\56");
        z8T:
        F2D:
        return;
        Ed_:
        if (!(isset($this->app_config["\155\157\137\x73\x75\x62\163\x69\x74\145\137\162\157\x6c\x65\x5f\x6d\141\x70\160\151\156\147"][$blog_id]["\145\x78\164\162\x61\x63\x74\137\145\x6d\x61\151\154\x5f\144\x6f\x6d\x61\x69\x6e\x5f\146\x6f\162\137\162\157\154\145\155\141\x70\x70\151\x6e\147"]) && boolval($this->app_config["\x6d\x6f\137\x73\x75\142\163\x69\164\145\137\162\157\154\x65\x5f\155\141\160\160\x69\x6e\147"][$blog_id]["\145\x78\164\162\x61\x63\x74\137\x65\155\141\151\x6c\137\144\157\155\141\x69\156\137\146\157\162\x5f\162\x6f\x6c\145\155\141\160\160\151\x6e\x67"]))) {
            goto RM6;
        }
        Mo_Oauth_Debug::mo_oauth_log("\x45\156\141\142\x6c\x65\x64\40\164\150\x65\x20\x72\x6f\x6c\145\x20\x6d\x61\160\160\151\156\x67\x20\x62\x61\163\145\x64\x20\x6f\x6e\x20\x64\x6f\x6d\141\x69\x6e\x2e");
        if (!empty($this->group_name)) {
            goto z5w;
        }
        MO_Oauth_Debug::mo_oauth_log("\x47\x72\x6f\x75\x70\x20\156\141\155\145\40\x61\x72\x72\141\x79\40\151\x73\x20\x65\x6d\160\x74\x79\x2c\40\x63\150\145\143\153\x20\162\157\154\145\x20\155\x61\x70\x70\x69\156\x67\x20\x63\x6f\x6e\146\x69\x67\165\162\141\x74\151\x6f\156\x2e");
        wp_die("\x45\x6d\x61\x69\x6c\40\144\157\155\x61\151\x6e\40\x6e\157\164\40\x72\145\x63\x65\151\x76\x65\x64\x2e\40\103\x68\x65\143\153\x20\171\x6f\165\x72\40\74\x73\164\162\157\x6e\x67\x3e\x52\x6f\154\145\40\x4d\x61\x70\160\151\156\147\x3c\57\x73\x74\x72\157\x6e\x67\x3e\x20\143\x6f\x6e\x66\151\x67\x75\x72\x61\164\x69\157\156\x2e");
        goto gEi;
        z5w:
        $this->group_mapping_attr = $this->group_name[0];
        gEi:
        if (!is_array($this->group_mapping_attr) && is_email($this->group_mapping_attr)) {
            goto ecT;
        }
        if (!$this->is_new_user) {
            goto Zhg;
        }
        require_once ABSPATH . "\x77\160\x2d\x61\144\155\151\156\x2f\x69\156\143\154\165\144\145\163\57\x75\163\145\x72\56\160\x68\160";
        \wp_delete_user($this->user_id);
        Zhg:
        global $UY;
        MO_Oauth_Debug::mo_oauth_log("\x45\x6d\x61\151\x6c\40\141\144\x64\162\145\163\163\x20\156\x6f\x74\x20\162\x65\143\145\151\166\x65\x64\x20\x69\156\x20\x74\x68\x65\x20\x63\x6f\x6e\x66\151\x67\x75\x72\x65\x64\40\147\162\157\165\160\40\x61\164\x74\x72\151\x62\165\164\145\x20\x6e\x61\x6d\145\x20\141\163\40\x74\x68\145\40\x6f\x70\x74\151\157\156\x20\x69\163\x20\145\156\141\142\154\x65\144\40\164\x6f\x20\145\170\x74\162\141\x63\164\40\x64\157\155\x61\x69\x6e\x20\167\150\x65\x6e\x20\x65\x6d\141\151\154\x20\x69\x73\x20\155\141\160\160\x65\x64\40\146\x6f\x72\40\x72\x6f\154\145\40\x6d\x61\160\160\151\156\147\x2e\x20\x43\x68\145\143\x6b\40\x79\x6f\x75\162\40\x52\157\x6c\x65\x20\x4d\141\x70\x70\x69\156\x67\40\x63\x6f\156\146\151\147\x75\x72\141\x74\x69\157\156\x2e");
        $UY->handle_error("\105\155\x61\151\x6c\40\x64\157\155\141\151\x6e\x20\156\157\x74\x20\x72\x65\143\145\151\166\145\144\x2e\40\x43\x68\145\143\x6b\x20\x79\x6f\165\x72\x20\74\x73\164\x72\157\x6e\x67\76\122\157\x6c\145\x20\115\x61\x70\x70\151\156\x67\x3c\x2f\163\164\162\157\x6e\147\x3e\x20\x63\x6f\x6e\x66\151\x67\165\x72\141\164\x69\157\x6e\x2e");
        wp_die("\x45\155\141\x69\x6c\x20\144\x6f\x6d\x61\151\x6e\x20\x6e\x6f\164\40\162\145\x63\x65\151\166\145\144\x2e\x20\103\x68\145\143\x6b\40\171\157\x75\x72\x20\74\163\x74\x72\157\x6e\147\x3e\x52\157\x6c\x65\40\115\141\160\160\151\x6e\147\x3c\57\x73\x74\x72\157\156\x67\x3e\x20\x63\157\x6e\146\x69\x67\x75\x72\141\164\151\157\156\x2e");
        goto rCt;
        ecT:
        $this->group_mapping_attr = substr($this->group_mapping_attr, strpos($this->group_mapping_attr, "\x40") + 1);
        $this->group_name = explode("\54", $this->group_mapping_attr);
        rCt:
        RM6:
        $RG = 0;
        $Et = isset($this->app_config["\155\x6f\x5f\163\x75\x62\x73\151\164\145\x5f\x72\x6f\154\145\x5f\155\x61\x70\x70\151\156\x67"][$blog_id]["\162\x6f\154\x65\x5f\155\x61\160\160\x69\156\147\137\143\x6f\165\x6e\164"]) ? intval($this->app_config["\155\157\x5f\x73\165\142\163\151\164\x65\x5f\x72\157\x6c\x65\137\155\x61\160\160\151\156\147"][$blog_id]["\x72\157\154\145\x5f\x6d\x61\x70\160\151\156\x67\x5f\143\157\165\156\x74"]) : 0;
        $uf = array();
        $Jj = 1;
        P2A:
        if (!($Jj <= $Et)) {
            goto pyp;
        }
        $QH = isset($this->app_config["\x6d\x6f\x5f\x73\165\x62\x73\151\x74\145\x5f\162\x6f\x6c\x65\137\155\x61\x70\160\151\x6e\147"][$blog_id]["\x5f\x6d\141\x70\160\151\x6e\147\x5f\153\x65\171\x5f" . $Jj]) ? $this->app_config["\155\157\137\x73\165\x62\163\151\164\x65\137\162\157\154\145\x5f\x6d\141\x70\160\x69\x6e\x67"][$blog_id]["\x5f\155\x61\160\x70\151\156\147\x5f\x6b\145\x79\137" . $Jj] : '';
        if (!(isset($this->app_config["\x6d\157\x5f\x73\x75\x62\163\151\x74\x65\137\x72\157\154\x65\x5f\x6d\x61\160\160\x69\156\x67"][$blog_id]["\145\x78\x74\162\x61\x63\164\137\x65\155\141\x69\x6c\137\144\157\x6d\x61\151\156\137\x66\157\x72\137\x72\157\154\x65\155\141\160\160\151\156\x67"]) && boolval($this->app_config["\155\x6f\137\x73\165\x62\163\151\164\x65\x5f\x72\x6f\x6c\145\x5f\155\141\160\x70\151\x6e\147"][$blog_id]["\x65\x78\x74\162\x61\x63\x74\137\x65\x6d\x61\151\x6c\x5f\144\157\155\141\x69\156\x5f\x66\157\x72\137\162\x6f\x6c\145\x6d\141\x70\x70\151\156\147"]))) {
            goto msf;
        }
        if (!(strpos($QH, "\x40") === 0)) {
            goto LlA;
        }
        $QH = ltrim($QH, "\100");
        LlA:
        msf:
        array_push($uf, $QH);
        foreach ($this->group_name as $EH) {
            $EH = is_bool($EH) ? $EH ? "\164\x72\x75\145" : "\146\141\x6c\163\x65" : (is_int($EH) ? strval($EH) : $EH);
            $M8 = array_map("\x74\162\151\155", explode("\x3b", $QH));
            $DN = isset($this->app_config["\155\157\137\x73\x75\x62\x73\151\164\145\137\162\x6f\x6c\145\137\155\x61\160\160\x69\156\x67"][$blog_id]["\x5f\x6d\141\160\x70\151\156\147\137\x76\141\154\165\x65\x5f" . $Jj]) ? $this->app_config["\155\157\x5f\163\165\142\x73\x69\x74\x65\137\162\157\154\x65\137\155\141\x70\160\151\156\147"][$blog_id]["\x5f\x6d\x61\x70\x70\x69\156\x67\137\166\141\154\x75\145\137" . $Jj] : '';
            $w2 = array_map("\x73\x74\x72\x76\x61\x6c", $this->group_name);
            $so = empty(array_diff($M8, $w2));
            $sA = array_map("\x74\162\151\x6d", explode("\54", $EH));
            $ji = array_intersect($M8, $sA) == $M8;
            if (!($so || $ji)) {
                goto duj;
            }
            if (!$DN) {
                goto fcO;
            }
            if (!(0 === $RG)) {
                goto BB0;
            }
            $tB->set_role('');
            BB0:
            $tB->add_role($DN);
            $RG++;
            fcO:
            duj:
            KGi:
        }
        Or1:
        fAL:
        $Jj++;
        goto P2A;
        pyp:
        if (!(isset($this->app_config["\155\x6f\x5f\163\165\x62\x73\151\164\145\x5f\x72\157\154\145\x5f\x6d\x61\160\160\151\156\x67"][$blog_id]["\x72\145\x73\164\x72\151\x63\164\x5f\x6c\157\147\x69\x6e\137\146\157\162\137\x6d\x61\160\160\145\x64\137\162\157\x6c\145\x73"]) && 0 !== $this->app_config["\x6d\157\x5f\163\165\142\x73\x69\x74\145\137\x72\157\154\x65\x5f\155\141\x70\x70\x69\x6e\x67"][$blog_id]["\x72\145\163\x74\x72\x69\x63\164\137\x6c\157\x67\x69\x6e\x5f\x66\x6f\x72\137\155\141\160\x70\x65\144\137\162\157\154\145\x73"])) {
            goto KnD;
        }
        Mo_Oauth_Debug::mo_oauth_log("\x45\x6e\141\x62\x6c\x65\x64\40\146\x65\x61\164\165\x72\x65\72\40\x44\157\x20\116\157\164\40\x61\154\x6c\157\x77\x20\x6c\x6f\147\x69\x6e\40\151\x66\40\x72\157\154\x65\x73\x20\141\162\x65\40\x6e\157\164\x20\x6d\141\x70\160\145\144");
        if (!($RG === 0)) {
            goto oBu;
        }
        require_once ABSPATH . "\x77\x70\x2d\141\144\155\x69\x6e\57\x69\156\143\x6c\165\144\145\163\x2f\x75\163\145\162\x2e\x70\150\160";
        $n3 = !empty($this->app_config["\x6d\x6f\x5f\x73\165\x62\163\151\x74\145\137\x72\157\x6c\145\137\x6d\141\160\x70\x69\x6e\147"][$blog_id]["\x64\x6f\137\156\157\x74\x5f\x72\x65\155\157\x76\x65\137\145\170\x69\163\164\x69\156\x67\x5f\x75\x73\145\162"]) && boolval($this->app_config["\155\157\137\163\165\x62\163\x69\164\145\137\x72\157\x6c\x65\x5f\x6d\141\x70\160\x69\x6e\147"][$blog_id]["\144\x6f\x5f\x6e\x6f\164\137\x72\x65\x6d\157\166\145\x5f\x65\170\x69\163\x74\x69\156\x67\137\x75\x73\145\162"]);
        if (!$n3) {
            goto vrg;
        }
        Mo_Oauth_Debug::mo_oauth_log("\x4e\157\x74\x20\144\145\x6c\x65\164\x69\156\147\x20\164\x68\145\40\165\x73\x65\162\40\151\x66\40\x74\150\x65\x69\162\40\162\x6f\154\145\141\40\x61\162\145\40\x6e\x6f\x74\40\155\x61\x70\160\x65\x64\56");
        vrg:
        if (!(!has_filter("\155\157\x5f\x72\x65\163\164\x72\151\143\164\x5f\167\160\x5f\x75\163\145\162\137\x64\145\x6c\145\164\x65") && ($this->is_new_user || !$n3))) {
            goto FQs;
        }
        \wp_delete_user($this->user_id);
        FQs:
        global $UY;
        $kC = "\131\x6f\x75\40\144\x6f\40\156\157\164\40\x68\141\166\x65\40\160\x65\162\155\151\163\163\151\x6f\156\163\40\164\x6f\40\x6c\157\x67\151\156\x20\x77\x69\164\x68\x20\171\157\165\x72\x20\x63\x75\x72\162\145\156\x74\40\x72\x6f\x6c\x65\x73\56\40\x50\154\145\141\163\x65\40\x63\157\x6e\164\x61\x63\x74\40\x74\150\145\40\101\144\155\151\156\x69\x73\164\x72\x61\164\x6f\162\x2e";
        $UY->handle_error($kC);
        Mo_Oauth_Debug::mo_oauth_log("\117\x6e\154\171\x20\165\163\x65\x72\x20\x77\151\x74\x68\40\x6d\141\x70\160\x65\x64\40\x72\x6f\154\x65\x20\167\x69\154\154\40\142\x65\x20\x61\154\154\157\x77\40\x74\157\40\154\x6f\147\x69\156\x2c\40\x63\x68\x65\x63\x6b\40\162\157\x6c\145\x20\x6d\x61\x70\160\151\156\147\56");
        wp_die($kC);
        oBu:
        KnD:
        if (!empty($this->app_config["\155\x6f\137\163\x75\x62\x73\151\164\x65\137\162\157\154\x65\x5f\x6d\x61\160\x70\151\x6e\147"][$blog_id]["\162\145\163\x74\x72\151\x63\164\137\x6c\x6f\x67\x69\156\x5f\146\x6f\x72\137\x6d\x61\x70\x70\x65\144\137\162\157\x6c\x65\x73"])) {
            goto UR8;
        }
        if (0 === $RG && isset($this->app_config["\x6d\x6f\137\163\165\142\x73\x69\164\x65\x5f\x72\x6f\x6c\145\x5f\155\141\x70\160\x69\156\x67"][$blog_id]["\137\155\x61\160\x70\x69\156\147\x5f\x76\x61\154\x75\x65\x5f\x64\x65\146\141\165\154\x74"]) && "\146\141\154\x73\x65" !== $this->app_config["\155\157\137\163\165\142\x73\151\164\145\x5f\x72\x6f\x6c\145\137\x6d\141\x70\x70\x69\156\x67"][$blog_id]["\x5f\155\141\160\x70\151\156\x67\137\166\141\x6c\165\145\x5f\x64\145\x66\141\x75\154\164"]) {
            goto qzW;
        }
        if (0 === $RG && empty($this->app_config["\155\x6f\x5f\x73\165\142\163\x69\164\x65\x5f\162\157\154\145\137\x6d\x61\x70\160\x69\156\x67"][$blog_id]["\x5f\155\x61\160\x70\x69\156\147\x5f\166\141\154\x75\145\137\144\145\x66\x61\x75\154\164"])) {
            goto i9m;
        }
        goto A9T;
        qzW:
        $mN = explode("\54", $this->app_config["\155\x6f\x5f\x73\x75\x62\x73\151\164\x65\137\162\157\154\145\137\155\x61\x70\x70\x69\x6e\x67"][$blog_id]["\x5f\x6d\x61\160\160\151\x6e\x67\x5f\x76\x61\x6c\165\x65\137\x64\145\x66\x61\165\x6c\164"]);
        $RG = 0;
        foreach ($mN as $WR) {
            if (!(0 === $RG)) {
                goto V4S;
            }
            $tB->set_role('');
            V4S:
            $WR = strtolower($WR);
            $tB->add_role(trim($WR));
            $RG++;
            iTa:
        }
        hfM:
        Mo_Oauth_Debug::mo_oauth_log("\x44\145\x66\141\165\x6c\x74\40\162\157\154\x65\40\141\x73\x73\x69\x67\156\x65\144\40\164\157\40\x75\163\x65\162");
        goto A9T;
        i9m:
        $tB->set_role("\x73\165\142\x73\x63\162\151\x62\x65\x72");
        A9T:
        UR8:
        $this->sent_attributes_to_integrator($vw, $this->is_new_user);
        KR0:
    }
}
