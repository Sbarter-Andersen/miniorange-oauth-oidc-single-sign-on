<?php


namespace MoOauthClient;

use MoOauthClient\OauthHandlerInterface;
class MO_Oauth_Debug
{
    public static function mo_oauth_log($bc)
    {
        global $UY;
        $bv = plugin_dir_path(__FILE__) . $UY->mo_oauth_client_get_option("\155\x6f\137\x6f\x61\165\164\150\x5f\144\x65\142\165\147") . "\x2e\x6c\x6f\x67";
        $y6 = time();
        $RU = "\x5b" . date("\131\55\x6d\55\144\40\110\72\x69\72\x73", $y6) . "\x20\x55\x54\x43\135\x20\x3a\40" . print_r($bc, true) . PHP_EOL;
        if (!$UY->mo_oauth_client_get_option("\155\x6f\137\144\x65\x62\165\x67\x5f\x65\x6e\x61\142\x6c\x65")) {
            goto L5;
        }
        if ($UY->mo_oauth_client_get_option("\155\157\137\x64\x65\x62\165\147\x5f\x63\150\x65\x63\153")) {
            goto g4;
        }
        error_log($RU, 3, $bv);
        goto CQ;
        g4:
        $bc = "\x54\x68\151\x73\x20\151\x73\40\155\151\156\x69\x4f\162\x61\x6e\x67\145\x20\117\x41\x75\164\150\40\160\154\x75\147\151\156\40\x44\145\x62\165\147\x20\114\x6f\147\x20\x66\x69\154\145" . PHP_EOL;
        error_log($bc, 3, $bv);
        CQ:
        L5:
    }
}
class OauthHandler implements OauthHandlerInterface
{
    public function get_token($Pm, $mE, $DL = true, $Kh = false)
    {
        MO_Oauth_Debug::mo_oauth_log("\124\157\x6b\x65\156\40\162\145\x71\165\x65\163\x74\40\143\157\156\164\x65\156\164\40\x3d\76\x20");
        global $UY;
        $kC = new \WP_Error();
        $O2 = isset($mE["\151\163\x5f\x77\160\x5f\154\157\147\x69\156"]) ? $mE["\x69\163\137\167\x70\137\x6c\157\147\151\156"] : false;
        unset($mE["\151\x73\x5f\x77\160\x5f\154\157\x67\151\156"]);
        foreach ($mE as $hr => $rj) {
            if (is_array($rj) && isset($rj[0])) {
                goto Wk;
            }
            $mE[$hr] = html_entity_decode($rj);
            goto qu;
            Wk:
            $mE[$hr] = html_entity_decode((string) $rj[0]);
            qu:
            Jm:
        }
        mx:
        $by = '';
        if (!isset($mE["\x63\154\x69\x65\x6e\164\x5f\x73\x65\143\x72\145\164"])) {
            goto id;
        }
        $by = $mE["\x63\154\151\145\156\164\137\x73\x65\x63\x72\x65\x74"];
        id:
        $gn = array("\101\143\x63\145\160\164" => "\141\x70\x70\154\151\x63\x61\x74\x69\x6f\156\57\x6a\163\x6f\156", "\x63\x68\x61\162\x73\145\x74" => "\125\x54\x46\x20\x2d\x20\70", "\x43\x6f\156\164\145\x6e\164\55\124\171\x70\x65" => "\x61\x70\x70\154\151\x63\x61\x74\x69\157\x6e\57\170\55\x77\x77\167\x2d\146\157\x72\x6d\55\165\162\x6c\145\156\x63\x6f\x64\145\x64", "\101\x75\164\150\157\162\x69\172\141\164\151\157\x6e" => "\x42\141\163\x69\143\x20" . base64_encode($mE["\x63\154\151\x65\x6e\x74\137\151\144"] . "\72" . $by));
        $gn = apply_filters("\x6d\x6f\x5f\157\x61\x75\164\x68\137\143\x6f\165\163\164\157\155\x5f\x65\x78\x74\145\x6e\x64\137\x74\157\153\145\156\145\x6e\144\160\x6f\x69\x6e\164\x5f\160\141\162\x61\155\163", $gn);
        if (!(isset($mE["\x63\157\144\x65\137\166\145\162\x69\x66\151\x65\x72"]) && !isset($mE["\143\154\151\145\156\x74\x5f\x73\145\143\x72\x65\x74"]))) {
            goto lu;
        }
        unset($gn["\x41\x75\164\x68\x6f\x72\x69\x7a\x61\164\151\157\x6e"]);
        lu:
        if (1 == $DL && 0 == $Kh) {
            goto d3;
        }
        if (0 == $DL && 1 == $Kh) {
            goto Dw;
        }
        goto rW;
        d3:
        unset($mE["\143\154\151\145\156\x74\x5f\x69\144"]);
        if (!isset($mE["\x63\x6c\151\145\156\x74\137\163\x65\x63\x72\x65\x74"])) {
            goto bT;
        }
        unset($mE["\x63\x6c\x69\145\x6e\164\x5f\163\x65\143\x72\x65\x74"]);
        bT:
        goto rW;
        Dw:
        if (!isset($gn["\101\165\x74\150\157\x72\151\172\141\x74\151\157\x6e"])) {
            goto dL;
        }
        unset($gn["\101\165\164\150\157\162\x69\172\141\164\x69\x6f\156"]);
        dL:
        rW:
        if (!has_filter("\x6d\x6f\137\157\x61\x75\164\150\137\165\160\144\141\164\145\137\x74\x6f\x6b\x65\156\137\145\x6e\144\x70\157\x69\x6e\x74\x5f\x62\x6f\x64\171\x5f\x70\141\162\141\x6d\145\164\x65\162\163")) {
            goto hv;
        }
        $mE = apply_filters("\155\x6f\137\x6f\x61\165\164\150\137\x75\x70\144\x61\164\x65\x5f\164\x6f\153\145\156\x5f\x65\x6e\x64\160\157\x69\156\x74\x5f\x62\x6f\x64\x79\137\160\x61\x72\x61\x6d\x65\x74\145\x72\x73", $mE);
        hv:
        MO_Oauth_Debug::mo_oauth_log("\x54\157\153\x65\x6e\40\145\x6e\x64\160\157\151\x6e\164\40\x55\122\x4c\x20\x3d\x3e\40" . $Pm);
        $mE = apply_filters("\155\x6f\137\x6f\141\x75\x74\150\x5f\x70\157\x6c\141\162\137\142\157\144\171\x5f\141\162\147\x75\x6d\x65\x6e\164\163", $mE);
        MO_Oauth_Debug::mo_oauth_log("\142\x6f\144\171\40\x3d\76");
        MO_Oauth_Debug::mo_oauth_log($mE);
        MO_Oauth_Debug::mo_oauth_log("\150\145\141\x64\x65\x72\163\x20\75\76");
        MO_Oauth_Debug::mo_oauth_log($gn);
        $dc = wp_remote_post($Pm, array("\x6d\145\164\x68\157\x64" => "\120\117\123\124", "\x74\151\x6d\145\x6f\165\x74" => 45, "\162\x65\x64\151\162\x65\143\x74\x69\x6f\156" => 5, "\x68\x74\164\160\166\x65\x72\163\x69\x6f\156" => "\61\x2e\60", "\142\154\157\143\153\x69\x6e\x67" => true, "\x68\145\x61\x64\x65\x72\x73" => $gn, "\142\x6f\144\x79" => $mE, "\x63\157\157\153\x69\145\163" => array(), "\163\x73\x6c\x76\x65\162\151\146\171" => false));
        if (!is_wp_error($dc)) {
            goto Ce;
        }
        $UY->handle_error($dc->get_error_message());
        MO_Oauth_Debug::mo_oauth_log("\105\x72\x72\x6f\x72\x20\x66\x72\157\x6d\40\124\x6f\x6b\145\156\40\x45\x6e\144\x70\x6f\151\156\x74\72\40" . $dc->get_error_message());
        wp_die(wp_kses($dc->get_error_message(), \mo_oauth_get_valid_html()));
        exit;
        Ce:
        $dc = $dc["\142\157\144\171"];
        if (is_array(json_decode($dc, true))) {
            goto Jz;
        }
        $UY->handle_error("\x49\x6e\166\141\154\x69\x64\x20\162\145\x73\x70\157\x6e\163\145\40\x72\x65\x63\x65\151\x76\145\144\x20\x3a\x20" . $dc);
        echo "\x3c\x73\164\x72\157\156\x67\x3e\122\x65\x73\160\x6f\x6e\163\x65\40\72\40\x3c\x2f\163\164\x72\157\156\147\x3e\x3c\142\x72\76";
        print_r($dc);
        echo "\x3c\142\162\76\74\142\162\76";
        MO_Oauth_Debug::mo_oauth_log("\x45\162\x72\157\162\x20\146\162\157\155\40\124\157\153\x65\x6e\x20\105\x6e\144\160\157\151\156\x74\x3d\x3e\x20\x49\156\x76\x61\154\151\144\x20\122\x65\x73\160\x6f\x6e\163\x65\x20\x72\145\143\145\151\x76\x65\144\56" . $dc);
        exit("\x49\156\166\141\154\x69\144\40\162\145\x73\160\x6f\156\163\145\x20\x72\x65\143\145\151\x76\145\x64\56");
        Jz:
        $Df = json_decode($dc, true);
        if (isset($Df["\x65\x72\162\x6f\162\x5f\144\145\x73\x63\162\x69\160\164\151\157\156"])) {
            goto Cu;
        }
        if (isset($Df["\x65\162\162\x6f\x72"])) {
            goto b2;
        }
        goto j2;
        Cu:
        do_action("\155\157\137\x72\145\x64\x69\162\x65\143\x74\x5f\164\x6f\137\x63\x75\163\164\157\155\137\x65\x72\162\157\x72\x5f\x70\x61\x67\145");
        if (!($mE["\x67\x72\x61\x6e\164\x5f\x74\x79\160\145"] == "\160\141\x73\x73\167\x6f\x72\144" && $O2)) {
            goto Cr;
        }
        $kC->add("\155\157\137\157\141\165\164\150\137\151\144\160\x5f\145\162\x72\x6f\x72", __("\x3c\163\x74\162\157\156\x67\x3e\x45\x52\x52\x4f\x52\x3c\57\163\164\x72\x6f\x6e\x67\x3e\x3a\40" . $Df["\x65\162\x72\157\x72\x5f\144\x65\x73\x63\162\151\160\164\151\157\x6e"]));
        MO_Oauth_Debug::mo_oauth_log("\x45\x72\162\157\x72\x20\146\x72\157\x6d\x20\111\x44\x50\x20\75\x3e\x20");
        MO_Oauth_Debug::mo_oauth_log($kC);
        return $kC;
        Cr:
        $UY->handle_error($Df["\145\x72\x72\157\x72\x5f\x64\145\163\143\162\x69\160\x74\151\157\x6e"]);
        $this->handle_error(json_encode($Df["\x65\162\162\157\x72\137\144\x65\x73\x63\162\x69\x70\164\151\x6f\x6e"]), $mE);
        return;
        goto j2;
        b2:
        do_action("\155\157\x5f\x72\x65\x64\151\x72\145\143\x74\137\x74\157\x5f\x63\x75\163\164\x6f\x6d\x5f\x65\x72\162\x6f\x72\137\160\x61\x67\x65");
        if (!($mE["\147\x72\x61\156\164\x5f\x74\x79\160\145"] == "\x70\x61\163\x73\167\x6f\x72\x64" && $O2)) {
            goto km;
        }
        $kC->add("\155\x6f\x5f\x6f\x61\x75\x74\x68\x5f\151\x64\160\x5f\145\x72\x72\157\162", __("\74\163\x74\x72\x6f\156\147\x3e\105\122\122\x4f\122\74\57\163\164\162\x6f\156\x67\x3e\72\40" . $Df["\145\162\162\x6f\162"]));
        return $kC;
        km:
        $UY->handle_error($Df["\145\x72\162\157\162"]);
        $this->handle_error(json_encode($Df["\145\x72\162\157\x72"]), $mE);
        return;
        j2:
        return $dc;
    }
    public function get_atoken($Pm, $mE, $KA, $DL = true, $Kh = false)
    {
        global $UY;
        foreach ($mE as $hr => $rj) {
            if (is_array($rj) && isset($rj[0])) {
                goto za;
            }
            $mE[$hr] = html_entity_decode($rj);
            goto ce;
            za:
            $mE[$hr] = html_entity_decode((string) $rj[0]);
            ce:
            Ew:
        }
        Du:
        $by = '';
        if (!isset($mE["\x63\154\151\x65\x6e\x74\x5f\x73\x65\143\x72\145\164"])) {
            goto mN;
        }
        $by = $mE["\x63\154\x69\x65\x6e\164\137\x73\x65\x63\162\x65\x74"];
        mN:
        $Pp = $mE["\143\154\x69\145\x6e\164\137\x69\x64"];
        $gn = array("\101\143\x63\145\x70\x74" => "\x61\160\160\154\x69\143\141\164\x69\157\156\57\152\x73\157\x6e", "\143\150\141\162\163\x65\164" => "\125\x54\x46\x20\55\40\x38", "\x43\157\x6e\164\x65\156\164\55\x54\x79\x70\145" => "\141\160\160\154\151\143\141\x74\151\x6f\x6e\x2f\x78\55\167\x77\167\55\146\x6f\162\x6d\55\165\162\154\x65\x6e\143\157\x64\145\144", "\x41\165\x74\150\x6f\162\151\172\x61\x74\x69\x6f\156" => "\x42\141\x73\x69\143\40" . base64_encode($Pp . "\x3a" . $by));
        $gn = apply_filters("\155\157\137\x6f\x61\165\164\150\137\143\157\x75\163\164\x6f\155\137\145\170\x74\145\x6e\144\137\x74\157\x6b\x65\156\145\x6e\144\160\x6f\151\x6e\164\137\160\x61\x72\x61\155\163", $gn);
        if (!isset($mE["\x63\157\144\x65\x5f\x76\145\162\x69\146\151\x65\162"])) {
            goto SU;
        }
        unset($gn["\101\165\164\x68\x6f\x72\151\x7a\141\164\151\157\x6e"]);
        SU:
        if (1 === $DL && 0 === $Kh) {
            goto a2;
        }
        if (0 === $DL && 1 === $Kh) {
            goto O9;
        }
        goto Z0;
        a2:
        unset($mE["\143\154\151\145\x6e\x74\x5f\151\144"]);
        if (!isset($mE["\x63\154\151\x65\x6e\164\137\163\x65\x63\162\x65\x74"])) {
            goto nV;
        }
        unset($mE["\143\x6c\x69\x65\x6e\164\137\x73\x65\x63\162\x65\164"]);
        nV:
        goto Z0;
        O9:
        if (!isset($gn["\101\165\164\x68\157\x72\x69\172\x61\x74\x69\157\x6e"])) {
            goto df;
        }
        unset($gn["\x41\165\164\x68\157\x72\151\172\x61\164\151\x6f\x6e"]);
        df:
        Z0:
        if (!has_filter("\155\157\x5f\x6f\x61\x75\164\150\x5f\x75\x70\x64\141\x74\145\137\164\157\x6b\x65\156\137\145\x6e\x64\x70\157\151\x6e\x74\x5f\142\157\144\171\x5f\x70\x61\162\x61\155\x65\164\145\162\x73")) {
            goto r1;
        }
        $mE = apply_filters("\155\x6f\x5f\157\x61\x75\164\150\x5f\x75\x70\144\141\x74\x65\137\164\x6f\153\145\156\137\x65\x6e\x64\x70\x6f\x69\156\x74\x5f\x62\x6f\144\x79\x5f\160\x61\x72\141\x6d\x65\164\x65\x72\x73", $mE);
        r1:
        MO_Oauth_Debug::mo_oauth_log("\142\157\144\x79\x20\75\x3e");
        MO_Oauth_Debug::mo_oauth_log($mE);
        MO_Oauth_Debug::mo_oauth_log("\150\x65\x61\144\x65\x72\163\40\75\76");
        MO_Oauth_Debug::mo_oauth_log($gn);
        $ij = curl_init($Pm);
        curl_setopt($ij, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ij, CURLOPT_ENCODING, '');
        curl_setopt($ij, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ij, CURLOPT_AUTOREFERER, true);
        curl_setopt($ij, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ij, CURLOPT_MAXREDIRS, 10);
        curl_setopt($ij, CURLOPT_POST, true);
        curl_setopt($ij, CURLOPT_HTTPHEADER, array("\x41\x75\164\150\157\162\x69\x7a\x61\x74\x69\x6f\x6e\72\40\102\141\163\151\143\x20" . base64_encode($Pp . "\72" . $by), "\101\143\x63\x65\160\164\x3a\40\141\x70\x70\x6c\x69\x63\141\x74\151\157\156\57\x6a\163\157\x6e"));
        curl_setopt($ij, CURLOPT_POSTFIELDS, "\162\x65\x64\x69\x72\x65\143\164\137\165\x72\x69\75" . $mE["\x72\x65\144\151\162\x65\143\x74\x5f\x75\x72\151"] . "\x26\x67\162\141\156\164\x5f\164\171\x70\x65\x3d" . "\x61\165\164\150\157\162\151\x7a\x61\164\151\157\x6e\137\x63\x6f\x64\145" . "\x26\143\154\151\145\x6e\164\x5f\151\x64\75" . $Pp . "\x26\143\154\x69\x65\156\164\x5f\x73\145\143\x72\x65\x74\x3d" . $by . "\x26\x63\157\x64\x65\75" . $KA);
        $Df = curl_exec($ij);
        if (!curl_error($ij)) {
            goto nA;
        }
        echo "\74\x62\x3e\x52\145\x73\x70\157\x6e\x73\145\40\72\40\x3c\x2f\142\x3e\x3c\142\162\76";
        print_r($Df);
        echo "\74\142\x72\x3e\74\x62\162\x3e";
        MO_Oauth_Debug::mo_oauth_log(curl_error($ij));
        exit(curl_error($ij));
        nA:
        if (isset($Df["\145\162\x72\157\162\x5f\144\x65\x73\143\x72\x69\x70\164\x69\x6f\156"])) {
            goto Yu;
        }
        if (isset($Df["\145\162\162\157\x72"])) {
            goto oy;
        }
        if (!isset($Df["\141\143\143\145\x73\x73\137\x74\x6f\x6b\145\x6e"])) {
            goto Cq;
        }
        $uX = $Df["\x61\x63\143\145\163\x73\137\x74\157\153\x65\x6e"];
        Cq:
        goto OL;
        oy:
        $ng = "\105\x72\x72\x6f\x72\x20\x66\162\x6f\155\40\124\x6f\x6b\145\x6e\40\x45\156\x64\x70\x6f\x69\x6e\164\72\x20" . $Df["\x65\162\162\157\162"];
        MO_Oauth_Debug::mo_oauth_log($ng);
        do_action("\155\x6f\x5f\x72\x65\144\x69\162\x65\x63\x74\x5f\164\x6f\x5f\143\165\163\x74\x6f\x6d\x5f\x65\162\162\157\x72\x5f\160\x61\x67\x65");
        exit($Df["\145\x72\162\x6f\x72\137\144\145\x73\x63\162\x69\160\x74\x69\157\156"]);
        OL:
        goto Ca;
        Yu:
        $ng = "\x45\162\x72\157\x72\x20\146\x72\x6f\155\40\124\157\153\145\156\x20\x45\156\x64\160\157\151\x6e\164\x3a\40" . $Df["\145\162\x72\157\x72\137\x64\145\163\143\162\x69\160\164\151\157\x6e"];
        MO_Oauth_Debug::mo_oauth_log($ng);
        do_action("\155\157\137\x72\x65\144\151\x72\x65\x63\164\137\x74\157\137\x63\165\x73\x74\157\x6d\137\145\162\162\x6f\x72\137\x70\x61\147\x65");
        exit($Df["\145\x72\162\157\x72\137\144\145\x73\143\x72\151\160\164\x69\157\x6e"]);
        Ca:
        return $Df;
    }
    public function get_access_token($Pm, $mE, $DL, $Kh)
    {
        global $UY;
        $dc = $this->get_token($Pm, $mE, $DL, $Kh);
        if (!is_wp_error($dc)) {
            goto aL;
        }
        return $dc;
        aL:
        $Df = json_decode($dc, true);
        if (!("\x70\x61\x73\x73\x77\x6f\162\144" === $mE["\147\162\141\x6e\164\x5f\x74\x79\x70\x65"])) {
            goto jY;
        }
        return $Df;
        jY:
        if (isset($Df["\141\x63\x63\145\x73\x73\137\164\157\153\145\156"])) {
            goto cb;
        }
        $kC = "\x49\156\x76\x61\x6c\151\x64\40\x72\x65\x73\x70\157\x6e\x73\x65\40\x72\145\143\145\151\x76\x65\144\40\x66\162\x6f\x6d\x20\117\101\x75\x74\150\x20\x50\162\x6f\166\151\x64\145\162\x2e\x20\x43\x6f\156\x74\x61\x63\164\40\x79\x6f\x75\x72\x20\x61\144\x6d\x69\156\151\163\164\x72\141\164\157\x72\x20\x66\x6f\162\x20\155\157\162\x65\x20\144\145\x74\141\x69\154\x73\x2e\74\142\162\x3e\74\x62\x72\x3e\74\163\x74\162\x6f\x6e\147\76\x52\145\163\160\157\x6e\x73\x65\40\x3a\x20\74\x2f\x73\164\x72\157\x6e\147\76\x3c\x62\162\76" . $dc;
        $UY->handle_error($kC);
        MO_Oauth_Debug::mo_oauth_log("\105\162\x72\157\x72\40\x77\150\x69\154\x65\40\x66\x65\164\x63\x68\x69\156\147\40\x74\157\153\x65\x6e\x3a\40" . $kC);
        echo esc_attr($kC);
        exit;
        goto ES;
        cb:
        return $Df["\141\x63\x63\x65\x73\x73\137\164\x6f\153\x65\156"];
        ES:
    }
    public function get_id_token($Pm, $mE, $DL, $Kh)
    {
        global $UY;
        $dc = $this->get_token($Pm, $mE, $DL, $Kh);
        $Df = json_decode($dc, true);
        if (isset($Df["\x69\x64\x5f\x74\x6f\153\x65\156"])) {
            goto XM;
        }
        $kC = "\x49\156\x76\141\x6c\151\144\x20\x72\145\163\x70\x6f\156\x73\x65\40\162\145\143\x65\x69\x76\x65\x64\x20\x66\x72\157\x6d\x20\x4f\160\x65\x6e\x49\144\40\x50\x72\x6f\x76\x69\144\145\x72\56\x20\103\157\156\x74\x61\143\x74\40\x79\x6f\x75\162\x20\141\144\155\x69\156\x69\163\x74\x72\x61\164\x6f\162\x20\146\157\x72\x20\x6d\x6f\162\145\40\x64\145\x74\x61\151\154\163\x2e\74\142\x72\x3e\x3c\x62\x72\76\74\163\164\162\x6f\156\x67\x3e\122\x65\163\160\157\x6e\x73\145\x20\x3a\x20\74\57\x73\164\x72\x6f\x6e\147\76\x3c\142\162\x3e" . $dc;
        $UY->handle_error($kC);
        MO_Oauth_Debug::mo_oauth_log("\x45\162\162\x6f\x72\x20\x77\150\151\154\145\x20\146\145\x74\143\x68\151\156\x67\40\x69\144\137\164\157\153\x65\156\72\40" . $kC);
        echo esc_attr($kC);
        exit;
        goto x6;
        XM:
        return $Df;
        x6:
    }
    public function get_resource_owner_from_id_token($Gx)
    {
        global $UY;
        $xF = explode("\x2e", $Gx);
        if (!isset($xF[1])) {
            goto yf;
        }
        $jE = $UY->base64url_decode($xF[1]);
        if (!is_array(json_decode($jE, true))) {
            goto c_;
        }
        return json_decode($jE, true);
        c_:
        yf:
        $kC = "\111\156\166\141\x6c\x69\x64\40\x72\145\x73\160\x6f\x6e\x73\x65\40\162\x65\143\145\151\166\x65\x64\x2e\x3c\142\x72\76\74\163\x74\x72\157\156\x67\76\151\x64\137\x74\x6f\153\x65\156\x20\72\x20\x3c\x2f\x73\x74\x72\x6f\x6e\x67\76" . $Gx;
        $UY->handle_error($kC);
        MO_Oauth_Debug::mo_oauth_log("\x45\x72\x72\157\x72\x20\167\150\151\x6c\145\x20\146\x65\x74\x63\150\151\x6e\x67\x20\162\x65\x73\157\165\x72\x63\x65\x20\x6f\167\x6e\145\162\x20\146\x72\x6f\x6d\x20\x69\144\40\164\x6f\x6b\x65\156\72" . $kC);
        echo esc_attr($kC);
        exit;
    }
    public function get_resource_owner($AG, $uX)
    {
        global $UY;
        $gn = array();
        $gn["\x41\165\164\150\x6f\x72\x69\172\x61\x74\151\x6f\x6e"] = "\102\145\141\162\x65\x72\40" . $uX;
        $gn = apply_filters("\155\157\137\x65\x78\x74\145\x6e\x64\137\x75\163\145\x72\151\156\x66\157\137\160\x61\162\141\155\163", $gn, $AG);
        MO_Oauth_Debug::mo_oauth_log("\x52\x65\163\157\x75\162\143\x65\x20\x4f\167\156\x65\162\40\105\x6e\x64\x70\157\151\x6e\164\40\75\76\x20" . $AG);
        MO_Oauth_Debug::mo_oauth_log("\x52\x65\x73\157\x75\x72\x63\145\40\x4f\x77\x6e\145\x72\x20\x72\145\x71\x75\x65\x73\x74\x20\143\157\x6e\x74\145\156\x74\x20\75\x3e\40");
        MO_Oauth_Debug::mo_oauth_log("\150\145\141\144\x65\162\x73\40\75\x3e");
        MO_Oauth_Debug::mo_oauth_log($gn);
        $AG = apply_filters("\155\x6f\x5f\x6f\x61\x75\164\150\x5f\165\163\x65\x72\x69\156\x66\157\x5f\151\156\164\145\162\156\141\154", $AG);
        $dc = wp_remote_post($AG, array("\155\145\x74\x68\157\144" => "\107\105\124", "\164\x69\x6d\x65\x6f\x75\x74" => 45, "\162\x65\144\x69\162\x65\x63\164\x69\x6f\156" => 5, "\150\164\x74\x70\166\x65\162\163\x69\x6f\x6e" => "\61\56\60", "\142\x6c\157\x63\x6b\x69\156\x67" => true, "\x68\x65\141\144\145\162\163" => $gn, "\143\157\157\x6b\x69\x65\x73" => array(), "\x73\163\x6c\166\145\x72\151\146\171" => false));
        $pJ = $UY->mo_oauth_client_get_option("\x6d\x6f\137\x6f\x61\165\164\150\x5f\143\x75\162\x72\x65\156\x74\137\x61\x70\x70\x6c\151\143\x61\164\151\x6f\156");
        if (!($pJ && is_object($pJ))) {
            goto gi;
        }
        $WK = $pJ->get_app_config("\x67\x72\x6f\x75\160\x64\145\164\x61\151\x6c\163\165\162\x6c");
        if (!(isset($WK) && !empty($WK))) {
            goto aP;
        }
        MO_Oauth_Debug::mo_oauth_log("\x6d\x6f\40\143\150\x65\x63\153\151\x6e\147\40\107\x72\x6f\x75\160\x20\165\163\x65\162\40\145\156\x64\160\x6f\151\156\164\x20\x63\x6f\x6e\x66\x69\147\165\162\145\144\x2e");
        if (!($AG === $WK && !isset($_COOKIE["\x74\x65\x73\x74\137\143\x6f\157\x6b\x69\145"]) || strpos($WK, "\141\160\x69\x2e\143\x6c\145\166\x65\x72\x2e\143\x6f\x6d\57\x76\63\x2e\x30\x2f\x75\x73\x65\162\163") !== false)) {
            goto s0;
        }
        $Df = json_decode($dc["\142\x6f\144\x79"], true);
        if (!(is_wp_error($dc) || isset($Df["\145\x72\162\157\162\137\144\x65\x73\x63\162\151\160\x74\x69\157\156"]) || isset($Df["\145\x72\162\x6f\x72"]) || isset($Df["\x6d\145\x73\163\141\x67\x65"]))) {
            goto xn;
        }
        $gq = array();
        $gq["\x45\162\x72\x6f\162\x5f\146\x72\x6f\x6d\x5f\164\150\145\137\147\x72\157\x75\160\137\x75\x73\x65\x72\x5f\145\156\144\x70\157\x69\156\x74"] = "\131\145\163";
        MO_Oauth_Debug::mo_oauth_log("\105\x72\162\x6f\162\x20\146\x72\157\x6d\x20\x47\162\x6f\x75\x70\40\165\x73\x65\x72\x20\105\156\x64\160\157\151\156\x74\72\40\x75\163\145\x72\x20\x64\157\x65\x73\x20\156\x6f\x74\x20\x68\x61\166\x65\x20\162\145\x71\165\151\162\x65\144\x20\x69\156\146\x6f\162\155\x61\164\x69\x6f\156\x2e");
        return $gq;
        xn:
        s0:
        aP:
        gi:
        if (!is_wp_error($dc)) {
            goto Li;
        }
        $UY->handle_error($dc->get_error_message());
        MO_Oauth_Debug::mo_oauth_log("\105\162\162\x6f\x72\x20\x66\x72\157\155\x20\122\145\163\157\165\x72\143\x65\x20\x45\x6e\x64\x70\x6f\x69\x6e\x74\x3a\x20" . $dc->get_error_message());
        wp_die(wp_kses($dc->get_error_message(), \mo_oauth_get_valid_html()));
        exit;
        Li:
        $dc = $dc["\142\157\x64\x79"];
        if (is_array(json_decode($dc, true))) {
            goto L_;
        }
        $UY->handle_error("\x49\x6e\x76\x61\154\151\144\x20\162\145\163\x70\157\156\x73\x65\x20\x72\x65\143\145\x69\x76\145\144\40\x3a\40" . $dc);
        echo "\74\163\x74\162\x6f\156\147\76\x52\x65\x73\x70\157\156\163\145\x20\x3a\x20\74\57\x73\x74\x72\157\156\x67\x3e\x3c\142\x72\76";
        print_r($dc);
        echo "\74\x62\162\76\74\x62\162\x3e";
        MO_Oauth_Debug::mo_oauth_log("\x49\x6e\166\141\154\x69\144\x20\x72\145\x73\160\157\x6e\x73\145\x20\162\145\x63\151\x65\x76\145\144\x20\x77\150\x69\154\145\40\x66\145\x74\143\150\x69\156\147\x20\162\145\163\x6f\165\x72\x63\145\40\157\x77\x6e\145\162\40\144\145\x74\141\151\x6c\163");
        exit("\111\x6e\x76\141\x6c\x69\x64\40\162\x65\x73\160\157\x6e\163\x65\x20\162\x65\143\145\151\166\x65\x64\56");
        L_:
        $Df = json_decode($dc, true);
        if (!(strpos($AG, "\x61\x70\x69\56\x63\x6c\145\x76\x65\x72\x2e\x63\157\155") != false && isset($Df["\x6c\x69\x6e\153\x73"][1]["\165\x72\x69"]) && strpos($AG, $Df["\154\151\156\x6b\x73"][1]["\x75\x72\151"]) === false)) {
            goto wE;
        }
        $x6 = $Df["\154\151\x6e\153\163"][1]["\x75\x72\x69"];
        $Lb = "\150\x74\x74\x70\163\72\57\x2f\141\x70\x69\x2e\x63\154\x65\166\145\x72\x2e\143\x6f\155" . $x6;
        $UY->mo_oauth_client_update_option("\x6d\x6f\x5f\157\141\x75\164\150\x5f\143\x6c\x69\145\156\164\x5f\143\154\x65\166\145\x72\x5f\165\x73\145\162\x5f\141\x70\x69", $Lb);
        $Df = $this->get_resource_owner($Lb, $uX);
        wE:
        if (isset($Df["\145\162\162\157\162\137\x64\145\x73\143\162\151\x70\x74\x69\157\x6e"])) {
            goto mR;
        }
        if (isset($Df["\x65\162\x72\157\x72"])) {
            goto DI;
        }
        goto Su;
        mR:
        $ng = "\x45\162\x72\157\x72\40\146\x72\x6f\155\40\122\x65\x73\x6f\165\x72\143\x65\40\x45\x6e\x64\160\157\x69\156\x74\x3a\40" . $Df["\x65\162\x72\157\162\137\x64\x65\x73\143\x72\x69\x70\x74\151\x6f\x6e"];
        $UY->handle_error($Df["\x65\162\x72\157\162\137\144\145\163\x63\162\x69\x70\x74\x69\x6f\156"]);
        MO_Oauth_Debug::mo_oauth_log($ng);
        do_action("\155\x6f\137\x72\x65\144\151\x72\145\143\164\137\164\x6f\137\x63\x75\163\164\157\155\137\145\162\162\157\162\137\x70\141\x67\x65");
        exit(json_encode($Df["\145\162\x72\x6f\162\137\x64\145\x73\x63\x72\151\x70\164\x69\x6f\x6e"]));
        goto Su;
        DI:
        $ng = "\105\162\162\x6f\x72\40\146\162\x6f\155\x20\x52\x65\x73\x6f\x75\162\143\145\x20\x45\x6e\144\x70\157\151\x6e\x74\x3a\40" . $Df["\145\162\x72\157\x72"];
        $UY->handle_error($Df["\145\x72\x72\157\x72"]);
        MO_Oauth_Debug::mo_oauth_log($ng);
        do_action("\x6d\157\x5f\x72\145\144\x69\162\x65\143\164\137\x74\157\137\x63\165\163\x74\157\155\x5f\145\x72\x72\x6f\x72\x5f\x70\141\147\145");
        exit(json_encode($Df["\x65\162\162\157\x72"]));
        Su:
        return $Df;
    }
    public function get_response($Ry)
    {
        $dc = wp_remote_get($Ry, array("\x6d\x65\x74\150\x6f\144" => "\107\105\124", "\x74\x69\155\x65\x6f\165\164" => 45, "\x72\x65\x64\151\x72\145\x63\164\151\x6f\x6e" => 5, "\x68\x74\x74\x70\x76\x65\x72\x73\151\157\156" => 1.0, "\142\154\x6f\x63\x6b\151\156\x67" => true, "\x68\145\141\144\145\162\163" => array(), "\143\157\x6f\x6b\x69\x65\x73" => array(), "\x73\163\x6c\x76\145\x72\151\146\171" => false));
        if (!is_wp_error($dc)) {
            goto kc;
        }
        MO_Oauth_Debug::mo_oauth_log($dc->get_error_message());
        wp_die(wp_kses($dc->get_error_message(), \mo_oauth_get_valid_html()));
        exit;
        kc:
        $dc = $dc["\x62\157\x64\x79"];
        $Df = json_decode($dc, true);
        if (isset($Df["\145\162\x72\157\162\137\144\145\x73\143\162\x69\x70\x74\151\x6f\x6e"])) {
            goto pp;
        }
        if (isset($Df["\145\x72\x72\157\162"])) {
            goto xJ;
        }
        goto z4;
        pp:
        $UY->handle_error($Df["\x65\x72\x72\x6f\x72\137\144\x65\x73\143\162\151\160\164\151\x6f\x6e"]);
        MO_Oauth_Debug::mo_oauth_log($ng);
        do_action("\155\x6f\137\x72\145\x64\x69\162\145\143\164\x5f\164\x6f\137\x63\165\x73\x74\x6f\x6d\x5f\145\x72\162\157\x72\137\x70\141\x67\145");
        goto z4;
        xJ:
        $UY->handle_error($Df["\x65\162\x72\157\162"]);
        MO_Oauth_Debug::mo_oauth_log($ng);
        do_action("\155\157\137\162\x65\144\x69\162\x65\143\164\x5f\164\x6f\137\143\165\163\164\157\155\137\x65\162\162\x6f\162\137\x70\141\x67\145");
        z4:
        return $Df;
    }
    private function handle_error($kC, $mE)
    {
        global $UY;
        if (!($mE["\147\x72\141\x6e\164\x5f\x74\x79\160\x65"] === "\x70\141\x73\163\167\157\162\x64")) {
            goto fi;
        }
        $eu = $UY->get_current_url();
        $eu = apply_filters("\155\x6f\x5f\x6f\141\x75\164\x68\137\167\157\x6f\143\157\x6d\155\145\x72\143\x65\137\143\150\145\x63\153\157\x75\x74\x5f\x63\x6f\155\160\x61\164\151\x62\151\x6c\151\164\171", $eu);
        if ($eu != '') {
            goto i6;
        }
        return;
        goto Nh;
        i6:
        $eu = "\x3f\x6f\x70\x74\151\x6f\156\75\x65\162\162\157\x72\x6d\x61\x6e\x61\x67\x65\162\x26\145\162\x72\x6f\162\75" . \base64_encode($kC);
        MO_Oauth_Debug::mo_oauth_log("\105\162\x72\157\x72\x3a\x20" . $kC);
        wp_die($kC);
        exit;
        Nh:
        fi:
        MO_Oauth_Debug::mo_oauth_log("\x45\x72\x72\x6f\x72\72\40" . $kC);
        exit($kC);
    }
}
