<?php


namespace MoOauthClient;

use MoOauthClient\MO_Oauth_Debug;
class MO_Custom_OAuth1
{
    public static function mo_oauth1_auth_request($aV)
    {
        global $UY;
        $k0 = $UY->get_app_by_name($aV)->get_app_config();
        $Pp = $k0["\143\x6c\x69\x65\156\x74\x5f\x69\144"];
        $by = $k0["\143\x6c\151\145\x6e\164\x5f\x73\x65\143\162\x65\x74"];
        $cq = $k0["\141\x75\164\150\157\x72\x69\172\145\x75\162\x6c"];
        $Iz = $k0["\162\145\x71\165\x65\x73\164\x75\162\x6c"];
        $Ih = $k0["\141\x63\143\x65\163\163\164\157\153\x65\x6e\x75\162\154"];
        $zt = $k0["\x72\x65\x73\x6f\165\162\143\145\x6f\167\x6e\x65\x72\x64\145\x74\x61\x69\154\163\x75\162\154"];
        $Xe = new MO_Custom_OAuth1_Flow($Pp, $by, $Iz, $Ih, $zt);
        $Zx = $Xe->mo_oauth1_get_request_token();
        if (!(strpos($cq, "\x3f") == false)) {
            goto lf;
        }
        $cq .= "\77";
        lf:
        $oJ = $cq . "\157\141\165\164\150\x5f\164\x6f\x6b\145\156\75" . $Zx;
        if (!($Zx == '' || $Zx == NULL)) {
            goto XF;
        }
        MO_Oauth_Debug::mo_oauth_log("\105\162\x72\x6f\162\40\x69\156\40\122\x65\161\165\145\163\x74\x20\x54\x6f\x6b\145\x6e\x20\x45\156\144\160\157\151\x6e\x74");
        $UY->handle_error("\x45\x72\162\x6f\x72\40\151\156\x20\x52\145\161\x75\x65\x73\164\40\124\157\x6b\x65\x6e\x20\x45\x6e\144\x70\157\151\x6e\164\x3a\40\111\156\x76\141\154\x69\144\x20\x74\x6f\x6b\145\x6e\40\162\145\143\x65\x69\166\145\144\x2e\40\103\x6f\156\164\141\143\x74\x20\164\157\x20\x79\157\x75\162\x20\x61\x64\155\x69\155\151\163\164\162\x61\x74\x6f\x72\x20\146\x6f\162\40\155\157\162\x65\x20\x69\156\x66\157\x72\x6d\141\x74\151\157\156\56");
        wp_die("\105\x72\x72\157\162\40\151\156\40\122\145\161\165\x65\x73\164\40\x54\x6f\153\x65\156\x20\105\156\144\160\157\151\156\x74\x3a\40\111\x6e\x76\141\154\151\144\x20\x74\157\x6b\x65\156\x20\162\x65\143\145\x69\x76\145\x64\56\x20\x43\x6f\156\164\x61\x63\x74\x20\164\157\x20\171\x6f\165\162\x20\x61\x64\155\151\155\151\163\x74\162\141\164\x6f\x72\40\x66\157\x72\40\155\x6f\x72\x65\40\x69\x6e\x66\x6f\162\x6d\141\164\151\x6f\x6e\x2e");
        XF:
        MO_Oauth_Debug::mo_oauth_log("\x52\x65\161\165\x65\163\x74\x20\124\x6f\x6b\145\x6e\x20\x72\145\143\x65\151\x76\145\x64\x2e");
        MO_Oauth_Debug::mo_oauth_log("\122\145\x71\x75\145\x73\x74\x20\x54\157\x6b\145\x6e\40\x3d\x3e\40");
        MO_Oauth_Debug::mo_oauth_log($Zx);
        header("\114\x6f\x63\141\x74\x69\157\x6e\x3a" . $oJ);
        exit;
    }
    static function mo_oidc1_get_access_token($aV)
    {
        $SZ = explode("\x26", isset($_SERVER["\x52\x45\121\x55\105\123\x54\137\x55\x52\111"]) ? sanitize_text_field(wp_unslash($_SERVER["\x52\105\x51\125\x45\123\124\x5f\125\122\111"])) : '');
        $H_ = explode("\75", $SZ[1]);
        $kS = explode("\75", $SZ[0]);
        $mI = get_option("\155\x6f\137\157\141\x75\x74\150\x5f\x61\160\x70\163\x5f\154\x69\163\164");
        $FX = $aV;
        $du = null;
        foreach ($mI as $hr => $pJ) {
            if (!($aV == $hr)) {
                goto VN;
            }
            $du = $pJ;
            goto JU;
            VN:
            r2:
        }
        JU:
        global $UY;
        $k0 = $UY->get_app_by_name($aV)->get_app_config();
        $Pp = $k0["\x63\x6c\x69\145\156\x74\137\151\x64"];
        $by = $k0["\x63\x6c\151\145\x6e\164\137\163\x65\x63\x72\145\164"];
        $cq = $k0["\x61\x75\164\150\157\162\x69\x7a\x65\x75\x72\x6c"];
        $Iz = $k0["\162\x65\x71\x75\145\163\x74\x75\x72\x6c"];
        $Ih = $k0["\141\143\143\x65\163\x73\x74\157\153\145\156\x75\162\154"];
        $zt = $k0["\162\x65\x73\x6f\x75\162\143\x65\x6f\x77\156\x65\162\144\145\x74\141\x69\x6c\163\x75\162\x6c"];
        $IP = new MO_Custom_OAuth1_Flow($Pp, $by, $Iz, $Ih, $zt);
        $BB = $IP->mo_oauth1_get_access_token($H_[1], $kS[1]);
        $Xn = explode("\46", $BB);
        $X7 = '';
        $S2 = '';
        foreach ($Xn as $hr) {
            $U3 = explode("\75", $hr);
            if ($U3[0] == "\x6f\141\165\164\150\x5f\x74\157\153\145\156") {
                goto rv;
            }
            if (!($U3[0] == "\x6f\141\x75\x74\x68\137\x74\x6f\x6b\145\156\x5f\163\145\143\162\x65\164")) {
                goto at;
            }
            $S2 = $U3[1];
            at:
            goto xt;
            rv:
            $X7 = $U3[1];
            xt:
            AF:
        }
        Gm:
        MO_Oauth_Debug::mo_oauth_log("\x41\143\x63\145\x73\x73\x20\124\x6f\x6b\145\x6e\x20\162\145\x63\145\x69\166\x65\144\x2e");
        MO_Oauth_Debug::mo_oauth_log("\x41\x63\143\145\x73\x73\40\x54\157\x6b\x65\x6e\x20\x3d\x3e\40");
        MO_Oauth_Debug::mo_oauth_log($X7);
        $LP = new MO_Custom_OAuth1_Flow($Pp, $by, $Iz, $Ih, $zt);
        $wO = isset($Ok[1]) ? $Ok[1] : '';
        $eT = isset($h9[1]) ? $h9[1] : '';
        $uL = isset($rb[1]) ? $rb[1] : '';
        $mF = $LP->mo_oauth1_get_profile_signature($X7, $S2);
        if (isset($mF)) {
            goto lF;
        }
        $UY->handle_error("\x49\156\166\x61\x6c\151\144\x20\x43\157\x6e\x66\x69\147\x75\162\141\164\151\x6f\156\163\56\x20\120\x6c\x65\x61\x73\145\40\x63\x6f\156\164\x61\143\164\x20\164\157\x20\164\150\145\40\141\x64\x6d\151\x6d\151\x73\x74\x72\x61\x74\x6f\x72\x20\x66\x6f\162\x20\x6d\x6f\x72\145\x20\151\156\x66\157\162\155\141\x74\151\x6f\x6e");
        wp_die("\111\156\166\x61\x6c\x69\x64\x20\x43\x6f\156\x66\x69\147\x75\x72\141\164\151\x6f\x6e\163\x2e\40\x50\x6c\x65\x61\163\x65\x20\143\x6f\156\164\x61\x63\x74\x20\x74\x6f\40\x74\150\145\x20\x61\x64\x6d\151\155\151\x73\x74\162\x61\164\157\162\x20\146\x6f\x72\40\155\x6f\x72\x65\40\x69\x6e\146\157\162\x6d\141\164\151\157\156");
        lF:
        return $mF;
    }
}
class MO_Custom_OAuth1_Flow
{
    var $key = '';
    var $secret = '';
    var $request_token_url = '';
    var $access_token_url = '';
    var $userinfo_url = '';
    function __construct($ZS, $by, $Iz, $Ih, $zt)
    {
        $this->key = $ZS;
        $this->secret = $by;
        $this->request_token_url = $Iz;
        $this->access_token_url = $Ih;
        $this->userinfo_url = $zt;
    }
    function mo_oauth1_get_request_token()
    {
        $Pd = array("\157\141\x75\x74\150\137\166\x65\162\163\151\157\156" => "\61\56\x30", "\157\x61\165\164\150\x5f\x6e\157\156\x63\x65" => time(), "\x6f\141\165\x74\x68\137\164\151\x6d\x65\163\x74\x61\x6d\x70" => time(), "\157\x61\165\x74\150\137\x63\x6f\x6e\x73\x75\x6d\145\162\137\153\145\171" => $this->key, "\157\x61\x75\164\150\137\163\151\x67\156\141\x74\x75\162\145\x5f\155\x65\x74\150\x6f\x64" => "\110\115\101\103\55\123\110\101\x31");
        if (!(strpos($this->request_token_url, "\77") != false)) {
            goto JV;
        }
        $uQ = explode("\x3f", $this->request_token_url);
        $this->request_token_url = $uQ[0];
        $eO = explode("\46", $uQ[1]);
        foreach ($eO as $IU) {
            $O6 = explode("\75", $IU);
            $Pd[$O6[0]] = $O6[1];
            Q1:
        }
        TP:
        JV:
        $VJ = array_keys($Pd);
        $Oz = array_values($Pd);
        $Pd = $this->mo_oauth1_url_encode_rfc3986(array_combine($VJ, $Oz));
        uksort($Pd, "\163\164\x72\x63\x6d\160");
        foreach ($Pd as $bk => $uR) {
            $J5[] = $this->mo_oauth1_url_encode_rfc3986($bk) . "\75" . $this->mo_oauth1_url_encode_rfc3986($uR);
            hN:
        }
        HZ:
        $gS = implode("\x26", $J5);
        $IW = $gS;
        $IW = str_replace("\x3d", "\45\x33\x44", $IW);
        $IW = str_replace("\46", "\x25\62\66", $IW);
        $IW = "\x47\x45\124\46" . $this->mo_oauth1_url_encode_rfc3986($this->request_token_url) . "\x26" . $IW;
        $Ht = $this->mo_oauth1_url_encode_rfc3986($this->secret) . "\x26";
        $Pd["\157\141\165\164\150\137\x73\151\147\156\x61\164\165\x72\145"] = $this->mo_oauth1_url_encode_rfc3986(base64_encode(hash_hmac("\163\150\141\x31", $IW, $Ht, TRUE)));
        uksort($Pd, "\x73\x74\x72\x63\155\160");
        foreach ($Pd as $bk => $uR) {
            $Bi[] = $bk . "\x3d" . $uR;
            DH:
        }
        VB:
        $WG = implode("\46", $Bi);
        $Ry = $this->request_token_url . "\77" . $WG;
        MO_Oauth_Debug::mo_oauth_log("\122\145\161\165\145\x73\x74\x20\x54\157\153\145\156\x20\x55\122\114\40\x3d\76\40" . $Ry);
        $dc = $this->mo_oauth1_https($Ry);
        MO_Oauth_Debug::mo_oauth_log("\122\x65\x71\165\x65\x73\164\40\124\157\153\145\156\x20\105\x6e\144\x70\x6f\151\156\164\40\x52\x65\163\160\x6f\156\163\x65\x20\75\76\40");
        MO_Oauth_Debug::mo_oauth_log($dc);
        $Nt = explode("\x26", $dc);
        $Ue = '';
        foreach ($Nt as $hr) {
            $U3 = explode("\75", $hr);
            if ($U3[0] == "\x6f\x61\x75\164\150\137\x74\157\153\145\x6e") {
                goto e1;
            }
            if (!($U3[0] == "\x6f\x61\x75\x74\150\x5f\x74\x6f\153\145\x6e\x5f\x73\x65\143\162\x65\164")) {
                goto jd;
            }
            setcookie("\155\157\x5f\164\163", $U3[1], time() + 30);
            jd:
            goto CA;
            e1:
            $Ue = $U3[1];
            CA:
            Vp:
        }
        kL:
        return $Ue;
    }
    function mo_oauth1_get_access_token($H_, $kS)
    {
        $Pd = array("\157\141\165\164\150\x5f\x76\145\162\x73\x69\157\156" => "\x31\56\60", "\x6f\141\165\164\150\x5f\x6e\x6f\156\x63\x65" => time(), "\x6f\x61\x75\x74\150\x5f\x74\x69\x6d\x65\x73\x74\x61\x6d\160" => time(), "\x6f\141\165\x74\150\x5f\143\x6f\x6e\x73\x75\155\145\x72\x5f\x6b\145\x79" => $this->key, "\x6f\141\x75\164\150\x5f\164\x6f\153\145\156" => $kS, "\157\x61\x75\x74\x68\x5f\163\151\x67\x6e\x61\x74\x75\x72\145\137\155\x65\164\150\x6f\x64" => "\110\x4d\101\103\55\x53\110\x41\61", "\x6f\141\165\x74\150\x5f\x76\145\162\151\x66\151\145\162" => $H_);
        $VJ = $this->mo_oauth1_url_encode_rfc3986(array_keys($Pd));
        $Oz = $this->mo_oauth1_url_encode_rfc3986(array_values($Pd));
        $Pd = array_combine($VJ, $Oz);
        uksort($Pd, "\x73\164\x72\143\155\x70");
        foreach ($Pd as $bk => $uR) {
            $J5[] = $this->mo_oauth1_url_encode_rfc3986($bk) . "\75" . $this->mo_oauth1_url_encode_rfc3986($uR);
            TI:
        }
        h5:
        $gS = implode("\46", $J5);
        $IW = $gS;
        $IW = str_replace("\75", "\45\63\x44", $IW);
        $IW = str_replace("\x26", "\x25\x32\66", $IW);
        $IW = "\107\x45\124\46" . $this->mo_oauth1_url_encode_rfc3986($this->access_token_url) . "\46" . $IW;
        $Dc = isset($_COOKIE["\155\x6f\x5f\x74\x73"]) ? $_COOKIE["\155\x6f\137\164\x73"] : '';
        $Ht = $this->mo_oauth1_url_encode_rfc3986($this->secret) . "\46" . $Dc;
        $Pd["\157\141\x75\x74\x68\x5f\163\x69\x67\x6e\x61\x74\x75\162\145"] = $this->mo_oauth1_url_encode_rfc3986(base64_encode(hash_hmac("\x73\x68\141\61", $IW, $Ht, TRUE)));
        uksort($Pd, "\163\x74\x72\143\x6d\160");
        foreach ($Pd as $bk => $uR) {
            $Bi[] = $bk . "\x3d" . $uR;
            qi:
        }
        oU:
        $WG = implode("\46", $Bi);
        $Ry = $this->access_token_url . "\77" . $WG;
        MO_Oauth_Debug::mo_oauth_log("\x41\x63\x63\145\x73\x73\40\x54\157\x6b\145\x6e\x20\x45\x6e\x64\x70\x6f\151\156\164\x20\125\x52\114\40\75\x3e\40" . $Ry);
        $dc = $this->mo_oauth1_https($Ry);
        MO_Oauth_Debug::mo_oauth_log("\101\x63\x63\145\x73\x73\40\x54\157\x6b\x65\x6e\x20\105\x6e\144\160\x6f\x69\x6e\x74\x20\x52\x65\x73\160\157\x6e\163\x65\40\75\x3e\40");
        MO_Oauth_Debug::mo_oauth_log($dc);
        return $dc;
    }
    function mo_oauth1_get_profile_signature($BB, $h9, $rb = '')
    {
        $Pd = array("\x6f\x61\165\164\150\x5f\166\145\x72\163\151\x6f\x6e" => "\61\56\60", "\x6f\x61\165\x74\150\x5f\156\x6f\x6e\143\145" => time(), "\157\x61\x75\x74\x68\x5f\x74\151\155\x65\163\164\141\155\x70" => time(), "\157\x61\x75\164\150\x5f\x63\157\156\x73\165\x6d\x65\x72\x5f\153\145\x79" => $this->key, "\x6f\141\x75\x74\150\137\164\157\153\x65\x6e" => $BB, "\x6f\x61\165\x74\x68\137\x73\151\x67\x6e\x61\x74\x75\162\x65\137\x6d\x65\x74\x68\157\144" => "\110\x4d\101\x43\x2d\123\x48\x41\x31");
        if (!(strpos($this->userinfo_url, "\77") != false)) {
            goto aX;
        }
        $uQ = explode("\77", $this->userinfo_url);
        $this->userinfo_url = $uQ[0];
        $eO = explode("\46", $uQ[1]);
        foreach ($eO as $IU) {
            $O6 = explode("\x3d", $IU);
            $Pd[$O6[0]] = $O6[1];
            qv:
        }
        pZ:
        aX:
        $VJ = $this->mo_oauth1_url_encode_rfc3986(array_keys($Pd));
        $Oz = $this->mo_oauth1_url_encode_rfc3986(array_values($Pd));
        $Pd = array_combine($VJ, $Oz);
        uksort($Pd, "\163\164\x72\143\x6d\160");
        foreach ($Pd as $bk => $uR) {
            $J5[] = $this->mo_oauth1_url_encode_rfc3986($bk) . "\75" . $this->mo_oauth1_url_encode_rfc3986($uR);
            TE:
        }
        yv:
        $gS = implode("\46", $J5);
        $IW = "\x47\105\124\x26" . $this->mo_oauth1_url_encode_rfc3986($this->userinfo_url) . "\46" . $this->mo_oauth1_url_encode_rfc3986($gS);
        $Ht = $this->mo_oauth1_url_encode_rfc3986($this->secret) . "\46" . $this->mo_oauth1_url_encode_rfc3986($h9);
        $Pd["\157\x61\165\x74\150\137\163\151\147\156\x61\164\165\162\145"] = $this->mo_oauth1_url_encode_rfc3986(base64_encode(hash_hmac("\x73\x68\141\61", $IW, $Ht, TRUE)));
        uksort($Pd, "\163\x74\x72\143\155\160");
        foreach ($Pd as $bk => $uR) {
            $Bi[] = $bk . "\75" . $uR;
            Kl:
        }
        Rr:
        $WG = implode("\x26", $Bi);
        $Ry = $this->userinfo_url . "\77" . $WG;
        MO_Oauth_Debug::mo_oauth_log("\122\x65\x73\x6f\x75\162\143\x65\40\105\x6e\144\x70\157\151\x6e\164\x20\x55\x52\114\x20\x3d\76\x20" . $Ry);
        $mE = array();
        MO_Oauth_Debug::mo_oauth_log("\x52\x65\163\157\x75\x72\143\145\x20\105\156\x64\x70\157\x69\x6e\x74\x20\151\156\146\157\40\x3d\76\40");
        MO_Oauth_Debug::mo_oauth_log($Pd);
        $gB = wp_remote_get($Ry, $mE);
        MO_Oauth_Debug::mo_oauth_log("\x52\145\163\157\165\x72\x63\x65\x20\105\x6e\x64\160\x6f\151\156\164\x20\x52\145\163\160\x6f\x6e\x73\x65\x20\x3d\x3e\40");
        MO_Oauth_Debug::mo_oauth_log($gB);
        $mF = json_decode($gB["\x62\x6f\x64\171"], true);
        return $mF;
    }
    function mo_oauth1_https($Ry, $fi = null)
    {
        if (!isset($fi)) {
            goto s8;
        }
        $mE = array("\155\x65\x74\150\x6f\x64" => "\x50\117\123\x54", "\142\x6f\x64\x79" => $fi, "\x74\151\155\145\x6f\165\x74" => "\61\x35", "\x72\145\x64\x69\162\x65\x63\164\x69\157\156" => "\x35", "\150\x74\164\x70\x76\145\162\163\151\x6f\156" => "\61\56\60", "\x62\x6c\x6f\x63\x6b\x69\x6e\x67" => true);
        MO_Oauth_Debug::mo_oauth_log("\x4f\x61\x75\x74\150\x31\x20\120\117\123\x54\40\x45\156\x64\x70\x6f\x69\x6e\164\x20\101\162\147\165\155\145\x6e\164\163\40\x3d\x3e\x20");
        MO_Oauth_Debug::mo_oauth_log($gB);
        $fZ = wp_remote_post($Ry, $mE);
        return $fZ["\142\157\x64\x79"];
        s8:
        $mE = array();
        $gB = wp_remote_get($Ry, $mE);
        if (!is_wp_error($gB)) {
            goto Gb;
        }
        $UY->handle_error($gB);
        wp_die($gB);
        Gb:
        $dc = $gB["\142\x6f\144\x79"];
        return $dc;
    }
    function mo_oauth1_url_encode_rfc3986($FL)
    {
        if (is_array($FL)) {
            goto acW;
        }
        if (is_scalar($FL)) {
            goto bP9;
        }
        return '';
        goto X9c;
        bP9:
        return str_replace("\53", "\40", str_replace("\45\x37\105", "\176", rawurlencode($FL)));
        X9c:
        goto GUk;
        acW:
        return array_map(array("\x4d\157\117\x61\165\164\x68\103\x6c\151\145\x6e\164\134\x4d\x4f\137\103\x75\163\164\x6f\x6d\137\x4f\x41\x75\164\x68\61\137\106\x6c\x6f\167", "\x6d\157\137\157\x61\x75\x74\150\x31\x5f\x75\x72\x6c\x5f\145\156\x63\x6f\x64\x65\x5f\162\x66\143\x33\71\x38\66"), $FL);
        GUk:
    }
}
