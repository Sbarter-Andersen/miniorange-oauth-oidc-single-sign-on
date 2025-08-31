<?php


namespace MoOauthClient;

use MoOauthClient\App;
use MoOauthClient\Backup\EnvVarResolver;
class MOUtils
{
    const FREE = 0;
    const STANDARD = 1;
    const PREMIUM = 2;
    const MULTISITE_PREMIUM = 3;
    const ENTERPRISE = 4;
    const ALL_INCLUSIVE_SINGLE_SITE = 5;
    const MULTISITE_ENTERPRISE = 6;
    const ALL_INCLUSIVE_MULTISITE = 7;
    private $is_multisite = false;
    public function __construct()
    {
        remove_action("\141\144\155\151\156\137\156\157\164\151\x63\145\x73", array($this, "\155\x6f\137\x6f\141\165\164\x68\x5f\163\165\x63\143\145\163\x73\137\x6d\x65\163\163\x61\147\145"));
        remove_action("\141\144\155\151\156\137\156\x6f\x74\151\143\x65\x73", array($this, "\155\x6f\137\x6f\141\x75\164\150\x5f\145\x72\x72\157\162\x5f\155\145\x73\x73\x61\147\x65"));
        $this->is_multisite = boolval(get_site_option("\155\x6f\x5f\x6f\141\165\x74\150\137\x69\163\115\x75\154\x74\x69\123\x69\x74\x65\x50\x6c\x75\147\x69\x6e\x52\145\161\x75\x65\163\164\145\144")) ? true : ($this->is_multisite_versi() ? true : false);
    }
    public function mo_oauth_success_message()
    {
        $fU = "\145\x72\162\157\x72";
        $mp = $this->mo_oauth_client_get_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION);
        $ow = array("\141" => array("\150\162\x65\x66" => array(), "\164\x61\x72\x67\145\164" => array()));
        echo "\x3c\144\151\166\40\143\154\141\x73\163\x3d\47" . esc_attr($fU) . "\x27\76\x20\74\160\76" . wp_kses($mp, $ow) . "\74\x2f\160\x3e\x3c\x2f\x64\151\x76\x3e";
    }
    public function mo_oauth_error_message()
    {
        $fU = "\165\160\x64\141\x74\145\x64";
        $mp = $this->mo_oauth_client_get_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION);
        $ow = array("\141" => array("\x68\x72\x65\146" => array(), "\164\141\x72\147\145\x74" => array()));
        echo "\x3c\x64\151\166\40\x63\x6c\141\x73\163\75\x27" . esc_attr($fU) . "\x27\x3e\74\160\x3e" . wp_kses($mp, $ow) . "\74\57\160\x3e\x3c\x2f\x64\151\x76\76";
    }
    public function mo_oauth_show_success_message()
    {
        $Ga = is_multisite() && $this->is_multisite_versi() ? "\x6e\x65\164\167\157\x72\x6b\x5f" : '';
        remove_action("{$Ga}\141\144\x6d\x69\156\x5f\156\157\x74\151\x63\145\x73", array($this, "\x6d\157\137\157\x61\165\x74\150\137\163\165\x63\x63\x65\163\163\137\155\x65\x73\x73\141\147\x65"));
        add_action("{$Ga}\x61\x64\x6d\x69\156\x5f\x6e\157\164\x69\143\x65\163", array($this, "\155\157\137\157\141\165\x74\150\137\x65\162\162\157\162\137\x6d\145\163\163\141\147\145"));
    }
    public function mo_oauth_show_error_message()
    {
        $Ga = is_multisite() && $this->is_multisite_versi() ? "\x6e\x65\x74\x77\x6f\x72\x6b\137" : '';
        remove_action("{$Ga}\x61\144\155\151\x6e\x5f\x6e\157\164\151\x63\x65\163", array($this, "\x6d\157\x5f\x6f\141\165\164\x68\137\145\162\x72\x6f\162\137\155\145\x73\x73\141\x67\145"));
        add_action("{$Ga}\141\144\x6d\x69\x6e\137\156\x6f\x74\151\x63\x65\163", array($this, "\155\157\137\x6f\x61\165\164\150\x5f\163\x75\x63\x63\145\x73\163\137\x6d\x65\x73\163\x61\x67\145"));
    }
    public function mo_oauth_client_filter_error($kC)
    {
        $kC = apply_filters("\x6d\x6f\x5f\x6f\x61\165\x74\x68\x5f\155\157\x64\151\x66\171\137\x65\x72\162\157\162", $kC);
        return $kC;
    }
    public function mo_oauth_is_customer_registered()
    {
        $sX = $this->mo_oauth_client_get_option("\155\157\x5f\157\141\x75\x74\150\137\141\x64\x6d\x69\156\x5f\145\x6d\x61\151\x6c");
        $kW = $this->mo_oauth_client_get_option("\x6d\157\x5f\x6f\141\x75\x74\x68\137\141\x64\155\151\x6e\x5f\143\x75\x73\x74\157\155\x65\x72\137\x6b\x65\x79");
        if (!$sX || !$kW || !is_numeric(trim($kW))) {
            goto iw;
        }
        return 1;
        goto W_;
        iw:
        return 0;
        W_:
    }
    public function mooauthencrypt($ld)
    {
        $QU = $this->mo_oauth_client_get_option("\143\165\163\164\157\155\145\162\x5f\x74\x6f\x6b\145\x6e");
        if ($QU) {
            goto zf;
        }
        return "\146\x61\154\163\145";
        zf:
        $QU = str_split(str_pad('', strlen($ld), $QU, STR_PAD_RIGHT));
        $zE = str_split($ld);
        foreach ($zE as $bk => $uR) {
            $Fs = ord($uR) + ord($QU[$bk]);
            $zE[$bk] = chr($Fs > 255 ? $Fs - 256 : $Fs);
            nd:
        }
        Sl:
        return base64_encode(join('', $zE));
    }
    public function mooauthdecrypt($ld)
    {
        $ld = base64_decode($ld);
        $QU = $this->mo_oauth_client_get_option("\x63\x75\x73\x74\x6f\x6d\x65\x72\137\164\x6f\x6b\x65\x6e");
        if ($QU) {
            goto uD;
        }
        return "\146\x61\x6c\x73\145";
        uD:
        $QU = str_split(str_pad('', strlen($ld), $QU, STR_PAD_RIGHT));
        $zE = str_split($ld);
        foreach ($zE as $bk => $uR) {
            $Fs = ord($uR) - ord($QU[$bk]);
            $zE[$bk] = chr($Fs < 0 ? $Fs + 256 : $Fs);
            a_:
        }
        QA:
        return join('', $zE);
    }
    public function mo_oauth_check_empty_or_null($rj)
    {
        if (!(!isset($rj) || empty($rj))) {
            goto kF;
        }
        return true;
        kF:
        return false;
    }
    public function is_multisite_plan()
    {
        return $this->is_multisite;
    }
    public function mo_oauth_is_curl_installed()
    {
        if (in_array("\x63\x75\162\x6c", get_loaded_extensions())) {
            goto zL;
        }
        return 0;
        goto o6;
        zL:
        return 1;
        o6:
    }
    public function mo_oauth_show_curl_error()
    {
        if (!($this->mo_oauth_is_curl_installed() === 0)) {
            goto x9;
        }
        $this->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\74\141\40\150\x72\x65\x66\x3d\x22\x68\x74\164\160\x3a\x2f\57\x70\x68\160\56\156\x65\164\57\155\x61\x6e\165\x61\x6c\57\145\x6e\57\143\165\x72\x6c\x2e\151\156\x73\164\x61\x6c\x6c\x61\164\x69\157\x6e\56\160\x68\x70\x22\40\164\x61\x72\x67\x65\164\x3d\42\137\142\x6c\x61\156\153\42\x3e\x50\x48\120\x20\x43\125\122\x4c\x20\x65\x78\164\x65\x6e\x73\x69\157\156\x3c\x2f\x61\76\40\x69\163\x20\156\157\164\40\x69\156\x73\x74\141\x6c\x6c\145\144\40\157\x72\x20\144\x69\163\x61\142\154\145\x64\56\x20\x50\x6c\x65\x61\163\x65\x20\x65\x6e\141\142\154\x65\x20\151\164\40\x74\157\40\143\157\156\x74\x69\156\x75\145\x2e");
        $this->mo_oauth_show_error_message();
        return;
        x9:
    }
    public function mo_oauth_is_clv()
    {
        $VT = $this->mo_oauth_client_get_option("\x6d\157\137\157\x61\x75\x74\150\x5f\x6c\x76");
        $VT = boolval($VT) ? $this->mooauthdecrypt($VT) : "\146\141\154\163\145";
        $VT = !empty($this->mo_oauth_client_get_option("\155\157\137\x6f\141\x75\164\150\137\x6c\153")) && "\x74\162\x75\x65" === $VT ? 1 : 0;
        if (!($VT === 0)) {
            goto l1;
        }
        return $this->verify_lk();
        l1:
        return $VT;
    }
    public function mo_oauth_is_cld()
    {
        if (!(empty($this->mo_oauth_client_get_option("\155\157\137\x6f\141\165\164\150\137\x6c\x64")) || empty($this->mo_oauth_client_get_option("\143\165\x73\164\x6f\x6d\x65\x72\x5f\x74\x6f\153\145\x6e")))) {
            goto uu;
        }
        return 1;
        uu:
        $VT = $this->mo_oauth_client_get_option("\x6d\x6f\137\x6f\141\165\164\x68\137\x6c\144");
        $VT = "\164\162\165\x65" === $this->mooauthdecrypt($VT) ? 1 : 0;
        return $VT;
    }
    public function mo_oauth_hbca_xyake()
    {
        if ($this->mo_oauth_is_customer_registered()) {
            goto Y4;
        }
        return false;
        Y4:
        if ($this->mo_oauth_client_get_option("\x6d\157\137\x6f\141\x75\164\x68\137\141\x64\x6d\x69\156\137\143\165\x73\164\157\155\145\162\x5f\x6b\145\171") > 138200) {
            goto cx;
        }
        return false;
        goto V2;
        cx:
        return true;
        V2:
    }
    public function get_default_app($R2, $KK = false)
    {
        if ($R2) {
            goto lT;
        }
        return false;
        lT:
        $F3 = false;
        $is = file_get_contents(MOC_DIR . "\x72\145\163\157\x75\x72\x63\145\163\57\141\160\160\137\143\157\x6d\160\157\x6e\x65\x6e\164\163\57\144\145\146\x61\165\x6c\164\x61\x70\x70\163\56\152\163\x6f\x6e", true);
        $Pu = json_decode($is, $KK);
        foreach ($Pu as $h5 => $Vl) {
            if (!($h5 === $R2)) {
                goto An;
            }
            if ($KK) {
                goto ui;
            }
            $Vl->appId = $h5;
            goto s1;
            ui:
            $Vl["\141\160\160\111\144"] = $h5;
            s1:
            return $Vl;
            An:
            Kb:
        }
        Im:
        return false;
    }
    public function get_plugin_config()
    {
        $gL = $this->mo_oauth_client_get_option("\155\157\x5f\x6f\141\165\x74\150\x5f\x63\x6c\151\x65\x6e\164\x5f\143\157\x6e\x66\x69\x67");
        return !$gL || empty($gL) ? new Config(array()) : $gL;
    }
    public function get_app_list()
    {
        return $this->mo_oauth_client_get_option("\x6d\157\x5f\x6f\141\165\x74\150\137\x61\160\x70\x73\x5f\x6c\x69\x73\164") ? $this->mo_oauth_client_get_option("\x6d\x6f\x5f\157\141\165\164\150\x5f\141\160\160\x73\137\154\x69\163\164") : false;
    }
    public function get_app_by_name($aV = '')
    {
        $mI = $this->get_app_list();
        if ($mI) {
            goto JA;
        }
        return false;
        JA:
        if (!('' === $aV || false === $aV)) {
            goto Gp;
        }
        $aM = array_values($mI);
        return isset($aM[0]) ? $aM[0] : false;
        Gp:
        foreach ($mI as $hr => $pJ) {
            if (!($aV === $hr)) {
                goto x0;
            }
            return $pJ;
            x0:
            if (!((int) $aV === $hr)) {
                goto Xv;
            }
            return $pJ;
            Xv:
            yO:
        }
        Dq:
        return false;
    }
    public function get_default_app_by_code_name($aV = '')
    {
        $mI = $this->mo_oauth_client_get_option("\155\157\x5f\x6f\x61\x75\x74\x68\137\x61\160\x70\x73\x5f\x6c\151\163\164") ? $this->mo_oauth_client_get_option("\155\x6f\137\157\x61\165\x74\x68\x5f\141\160\x70\x73\137\154\x69\163\x74") : false;
        if ($mI) {
            goto qI;
        }
        return false;
        qI:
        if (!('' === $aV)) {
            goto vW;
        }
        $aM = array_values($mI);
        return isset($aM[0]) ? $aM[0] : false;
        vW:
        foreach ($mI as $hr => $pJ) {
            $Og = $pJ->get_app_name();
            if (!($aV === $Og)) {
                goto sj;
            }
            return $this->get_default_app($pJ->get_app_config("\x61\160\160\x5f\164\171\x70\145"), true);
            sj:
            YS:
        }
        Sd:
        return false;
    }
    public function set_app_by_name($aV, $k0)
    {
        $mI = $this->mo_oauth_client_get_option("\x6d\157\137\x6f\x61\165\x74\150\137\x61\x70\160\x73\137\x6c\x69\x73\x74") ? $this->mo_oauth_client_get_option("\x6d\157\137\157\141\x75\164\150\137\141\x70\160\x73\137\x6c\151\163\164") : false;
        if ($mI) {
            goto u5;
        }
        return false;
        u5:
        foreach ($mI as $hr => $pJ) {
            if (!(gettype($hr) === "\x69\156\164\145\x67\145\x72")) {
                goto yD;
            }
            $hr = strval($hr);
            yD:
            if (!($aV === $hr)) {
                goto hP;
            }
            $mI[$hr] = new App($k0);
            $mI[$hr]->set_app_name($hr);
            $this->mo_oauth_client_update_option("\x6d\x6f\x5f\157\x61\165\x74\x68\137\x61\x70\160\163\x5f\x6c\151\x73\x74", $mI);
            return true;
            hP:
            w6:
        }
        Fq:
        return false;
    }
    public function mo_oauth_jhuyn_jgsukaj($zS, $Bj)
    {
        return $this->mo_oauth_jkhuiysuayhbw($zS, $Bj);
    }
    public function mo_oauth_jkhuiysuayhbw($Xi, $tR)
    {
        $c5 = 0;
        $lt = false;
        $qT = $this->mo_oauth_client_get_option("\x6d\x6f\137\x6f\141\x75\164\x68\137\x61\165\164\150\x6f\162\x69\172\x61\164\x69\157\156\x73");
        if (empty($qT)) {
            goto TW;
        }
        $c5 = $this->mo_oauth_client_get_option("\x6d\x6f\137\x6f\x61\165\164\x68\137\141\x75\164\150\x6f\162\151\172\x61\x74\151\157\156\163");
        TW:
        $user = $this->mo_oauth_hjsguh_kiishuyauh878gs($Xi, $tR);
        if (!$user) {
            goto DX;
        }
        ++$c5;
        DX:
        $this->mo_oauth_client_update_option("\x6d\157\137\x6f\x61\165\x74\150\x5f\141\165\164\x68\x6f\162\151\172\141\164\x69\157\x6e\163", $c5);
        if (!($c5 >= 10)) {
            goto bW;
        }
        $GY = base64_decode("\x62\x57\71\x66\142\x32\106\x31\x64\x47\x68\x66\132\x6d\x78\x68\x5a\167\75\75");
        $this->mo_oauth_client_update_option($GY, true);
        bW:
        return $user;
    }
    public function mo_oauth_hjsguh_kiishuyauh878gs($sX, $oK)
    {
        $Mq = 10;
        $l_ = false;
        $Fr = false;
        $gL = apply_filters("\x6d\x6f\137\x6f\141\165\x74\150\x5f\x70\141\x73\x73\167\x6f\x72\x64\x5f\x70\157\154\151\143\x79\137\155\141\156\141\147\145\x72", $Mq);
        if (!is_array($gL)) {
            goto Y5;
        }
        $Mq = intval($gL["\x70\x61\x73\x73\x77\x6f\x72\x64\137\x6c\x65\156\x67\164\x68"]);
        $l_ = $gL["\163\x70\x65\x63\151\x61\154\137\143\150\x61\162\x61\143\x74\145\162\x73"];
        $Fr = $gL["\145\x78\164\162\141\x5f\163\160\x65\x63\x69\141\x6c\x5f\x63\150\141\x72\x61\x63\x74\145\x72\x73"];
        Y5:
        $Hr = wp_generate_password($Mq, $l_, $Fr);
        $gw = is_email($sX) ? wp_create_user($sX, $Hr, $sX) : wp_create_user($sX, $Hr);
        $Q7 = array("\111\104" => $gw, "\165\x73\x65\x72\137\145\155\141\x69\154" => $sX, "\x75\x73\x65\162\137\154\x6f\x67\x69\x6e" => $oK, "\x75\163\x65\x72\137\156\x69\x63\x65\156\x61\155\145" => $oK, "\146\151\162\163\164\x5f\x6e\141\x6d\x65" => $oK);
        do_action("\x75\163\145\162\x5f\162\x65\147\151\x73\x74\x65\x72", $gw, $Q7);
        $user = get_user_by("\154\157\x67\151\156", $sX);
        wp_update_user(array("\111\x44" => $gw, "\x66\151\162\163\x74\x5f\156\x61\x6d\x65" => $oK));
        return $user;
    }
    public function check_versi($nB)
    {
        return $this->get_versi() >= $nB;
    }
    public function is_multisite_versi()
    {
        return $this->get_versi() >= 6 || $this->get_versi() == 3;
    }
    public function get_versi()
    {
        return VERSION === "\155\157\x5f\155\165\154\164\x69\x73\x69\x74\145\x5f\x61\154\x6c\x5f\151\x6e\x63\x6c\165\x73\x69\166\x65\x5f\166\145\162\163\x69\x6f\156" ? self::ALL_INCLUSIVE_MULTISITE : (VERSION === "\155\x6f\137\155\x75\x6c\164\x69\163\x69\x74\x65\x5f\x70\x72\x65\x6d\x69\165\x6d\x5f\166\145\x72\x73\x69\157\156" ? self::MULTISITE_PREMIUM : (VERSION === "\x6d\x6f\x5f\155\165\154\164\x69\x73\x69\x74\x65\137\145\x6e\164\x65\162\160\162\x69\x73\x65\137\166\x65\162\x73\151\x6f\156" ? self::MULTISITE_ENTERPRISE : (VERSION === "\x6d\157\x5f\141\x6c\x6c\x5f\151\156\x63\x6c\165\163\151\166\145\137\166\145\x72\163\151\x6f\156" ? self::ALL_INCLUSIVE_SINGLE_SITE : (VERSION === "\x6d\x6f\137\x65\156\164\x65\162\160\162\x69\163\145\137\166\145\x72\163\x69\x6f\156" ? self::ENTERPRISE : (VERSION === "\155\157\x5f\x70\162\145\155\x69\165\x6d\x5f\166\145\x72\x73\x69\157\x6e" ? self::PREMIUM : (VERSION === "\155\157\x5f\163\x74\141\156\x64\141\x72\144\137\166\145\x72\x73\151\157\156" ? self::STANDARD : self::FREE))))));
    }
    public function get_plan_type_versi()
    {
        switch ($this->get_versi()) {
            case self::ALL_INCLUSIVE_MULTISITE:
                return "\x41\x4c\114\137\x49\x4e\x43\114\125\x53\111\x56\105\x5f\x4d\125\114\124\x49\123\x49\124\105";
            case self::MULTISITE_PREMIUM:
                return "\115\125\114\124\111\x53\111\x54\x45\x5f\x50\x52\105\115\111\125\115";
            case self::MULTISITE_ENTERPRISE:
                return "\115\x55\114\x54\111\x53\x49\124\x45\x5f\105\116\124\105\x52\x50\x52\x49\123\x45";
            case self::ALL_INCLUSIVE_SINGLE_SITE:
                return "\x45\x4e\124\x45\x52\120\122\x49\123\x45";
            case self::ENTERPRISE:
                return "\105\x4e\x54\105\122\120\122\111\x53\x45";
            case self::PREMIUM:
                return '';
            case self::STANDARD:
                return "\123\x54\101\x4e\x44\101\x52\x44";
            case self::FREE:
            default:
                return "\x46\x52\x45\105";
        }
        f4:
        I4:
    }
    public function get_versi_str()
    {
        switch ($this->get_versi()) {
            case self::ALL_INCLUSIVE_MULTISITE:
                return "\101\114\114\x5f\111\116\103\114\x55\123\111\x56\105\137\115\x55\114\124\111\123\111\124\105";
            case self::MULTISITE_PREMIUM:
                return "\115\125\x4c\x54\111\123\x49\124\105\137\120\122\x45\115\111\x55\x4d";
            case self::MULTISITE_ENTERPRISE:
                return "\115\125\x4c\x54\111\123\x49\124\105\x5f\105\x4e\x54\x45\122\120\x52\111\123\105";
            case self::ALL_INCLUSIVE_SINGLE_SITE:
                return "\101\114\114\x5f\x49\x4e\x43\114\125\x53\x49\x56\x45\137\123\111\116\107\x4c\105\137\123\111\124\105";
            case self::ENTERPRISE:
                return "\x45\x4e\124\105\x52\120\122\111\x53\105";
            case self::PREMIUM:
                return "\120\x52\x45\x4d\111\125\115";
            case self::STANDARD:
                return "\123\124\101\116\104\x41\122\104";
            case self::FREE:
            default:
                return "\x46\x52\x45\105";
        }
        kX:
        M3:
    }
    public function mo_oauth_client_get_option($hr, $na = false)
    {
        $rj = getenv(strtoupper($hr));
        if (!$rj) {
            goto Hz;
        }
        $rj = EnvVarResolver::resolve_var($hr, $rj);
        goto mP;
        Hz:
        $rj = is_multisite() && $this->is_multisite && $this->is_multisite_versi() ? get_site_option($hr, $na) : get_option($hr, $na);
        mP:
        if (!(!$rj || $na == $rj)) {
            goto bt;
        }
        return $na;
        bt:
        return $rj;
    }
    public function mo_oauth_client_update_option($hr, $rj)
    {
        return is_multisite() && $this->is_multisite && $this->is_multisite_versi() ? update_site_option($hr, $rj) : update_option($hr, $rj);
    }
    public function mo_oauth_client_delete_option($hr)
    {
        return is_multisite() && $this->is_multisite ? delete_site_option($hr) : delete_option($hr);
    }
    public function mo_oauth_client_get_main_domain_name()
    {
        if (is_multisite() && $this->is_multisite_versi()) {
            goto F9;
        }
        $Gj = site_url();
        goto J7;
        F9:
        if (defined("\x44\117\x4d\x41\111\x4e\x5f\103\x55\122\122\x45\116\124\x5f\x53\x49\x54\x45")) {
            goto eN;
        }
        $TF = get_sites();
        $BO = get_blog_details("\x31");
        $Gj = $BO->domain;
        goto zv;
        eN:
        $Gj = DOMAIN_CURRENT_SITE;
        zv:
        J7:
        return $Gj;
    }
    public function array_overwrite($i0, $Bh, $NN)
    {
        if ($NN) {
            goto Ua;
        }
        array_push($i0, $Bh);
        return array_unique($i0);
        Ua:
        foreach ($Bh as $hr => $rj) {
            $i0[$hr] = $rj;
            vN:
        }
        js:
        return $i0;
    }
    public function gen_rand_str($Mq = 10)
    {
        $Kn = "\x61\142\143\x64\x65\146\147\x68\x69\152\153\154\155\156\157\160\x71\x72\x73\164\x75\x76\x77\x78\171\172\x41\102\x43\x44\105\x46\x47\x48\111\112\113\114\115\116\x4f\x50\x51\122\x53\x54\125\126\x57\x58\131\x5a";
        $xT = strlen($Kn);
        $M3 = '';
        $Jj = 0;
        qG:
        if (!($Jj < $Mq)) {
            goto fM;
        }
        $M3 .= $Kn[rand(0, $xT - 1)];
        JE:
        $Jj++;
        goto qG;
        fM:
        return $M3;
    }
    public function update_test_config_result($aV, $vw)
    {
        $Bl = $this->mo_oauth_client_get_option("\155\157\137\164\x65\x73\164\x5f\x63\157\156\x66\x69\147");
        if ($Bl) {
            goto Jh;
        }
        $Bl = [];
        Jh:
        $Bl[$aV] = $vw;
        $this->mo_oauth_client_update_option("\x6d\x6f\x5f\164\x65\x73\x74\x5f\x63\157\156\146\151\147", $Bl);
    }
    public function parse_url($Ry)
    {
        $F3 = array();
        $MU = explode("\x3f", $Ry);
        $F3["\x68\157\163\x74"] = $MU[0];
        $F3["\161\x75\x65\x72\171"] = isset($MU[1]) && '' !== $MU[1] ? $MU[1] : '';
        if (!(empty($F3["\x71\165\145\162\x79"]) || '' === $F3["\161\165\x65\x72\171"])) {
            goto VD;
        }
        return $F3;
        VD:
        $tw = [];
        foreach (explode("\x26", $F3["\x71\165\145\162\x79"]) as $A2) {
            $MU = explode("\75", $A2);
            if (!(is_array($MU) && count($MU) === 2)) {
                goto zj;
            }
            $tw[str_replace("\141\155\160\x3b", '', $MU[0])] = $MU[1];
            zj:
            if (!(is_array($MU) && "\163\x74\141\164\145" === $MU[0])) {
                goto lc;
            }
            $MU = explode("\163\x74\141\x74\145\x3d", $A2);
            $tw["\x73\164\141\164\x65"] = $MU[1];
            lc:
            s_:
        }
        HQ:
        $F3["\161\165\x65\162\171"] = is_array($tw) && !empty($tw) ? $tw : [];
        return $F3;
    }
    public function generate_url($gg)
    {
        if (!(!is_array($gg) || empty($gg))) {
            goto E8;
        }
        return '';
        E8:
        if (isset($gg["\x68\x6f\x73\164"])) {
            goto Bn;
        }
        return '';
        Bn:
        $Ry = $gg["\150\157\163\x74"];
        $lI = '';
        $Jj = 0;
        foreach ($gg["\x71\165\x65\162\x79"] as $eO => $rj) {
            if (!($Jj !== 0)) {
                goto mk;
            }
            $lI .= "\46";
            mk:
            $lI .= "{$eO}\75{$rj}";
            $Jj += 1;
            X7:
        }
        J2:
        return $Ry . "\x3f" . $lI;
    }
    public function getnestedattribute($WL, $hr, $DN = false)
    {
        if (!($hr == '')) {
            goto CR;
        }
        return '';
        CR:
        if (!filter_var($hr, FILTER_VALIDATE_URL)) {
            goto MD;
        }
        if (isset($WL[$hr])) {
            goto Cz;
        }
        return '';
        goto mb;
        Cz:
        return $WL[$hr];
        mb:
        MD:
        if (!(isset($WL[$hr]) && !is_array($WL[$hr]))) {
            goto aK;
        }
        return $WL[$hr];
        aK:
        $VJ = explode("\56", $hr);
        if (count($VJ) > 1) {
            goto le;
        }
        if (isset($WL[$hr]) && is_array($WL[$hr])) {
            goto T7;
        }
        $i8 = $VJ[0];
        if (isset($WL[$i8])) {
            goto h4;
        }
        return '';
        goto he;
        h4:
        if (is_array($WL[$i8])) {
            goto h1;
        }
        return $WL[$i8];
        goto U4;
        h1:
        return $WL[$i8][0];
        U4:
        he:
        goto tZ;
        T7:
        if (!(count($WL[$hr]) >= 1 && $DN != false)) {
            goto BR;
        }
        return $WL[$hr];
        BR:
        if (!isset($WL[$hr][0])) {
            goto kg;
        }
        return $WL[$hr][0];
        kg:
        if (!is_array($WL[$hr])) {
            goto bI;
        }
        return array_key_first($WL[$hr]);
        bI:
        tZ:
        goto RK;
        le:
        $i8 = $VJ[0];
        if (!isset($WL[$i8])) {
            goto T9;
        }
        $RY = array_count_values($VJ);
        if (!($RY[$i8] > 1)) {
            goto Qx;
        }
        $hr = substr_replace($hr, '', 0, strlen($i8));
        $hr = trim($hr, "\56");
        return $this->getnestedattribute($WL[$i8], $hr, $DN);
        Qx:
        return $this->getnestedattribute($WL[$i8], str_replace($i8 . "\x2e", '', $hr), $DN);
        T9:
        RK:
    }
    public function get_client_ip()
    {
        $af = '';
        if (getenv("\x48\124\x54\120\137\x43\114\x49\105\116\x54\x5f\x49\120")) {
            goto OU;
        }
        if (getenv("\110\124\x54\120\x5f\x58\x5f\106\x4f\x52\x57\101\122\104\x45\104\x5f\x46\117\122")) {
            goto N4;
        }
        if (getenv("\110\124\124\x50\137\x58\137\106\117\x52\x57\101\122\104\x45\x44")) {
            goto Yi;
        }
        if (getenv("\110\124\124\120\137\x46\x4f\x52\127\101\x52\104\x45\104\137\106\117\122")) {
            goto iK;
        }
        if (getenv("\110\x54\x54\x50\137\106\x4f\122\x57\101\122\104\x45\x44")) {
            goto DF;
        }
        if (getenv("\122\105\115\x4f\124\105\x5f\x41\x44\x44\122")) {
            goto GJ;
        }
        $af = "\125\116\x4b\x4e\x4f\x57\x4e";
        goto q9;
        OU:
        $af = getenv("\110\124\124\x50\x5f\x43\x4c\111\x45\116\x54\137\x49\120");
        goto q9;
        N4:
        $af = getenv("\110\124\124\120\137\130\137\106\117\122\x57\101\x52\x44\x45\104\x5f\106\117\x52");
        goto q9;
        Yi:
        $af = getenv("\110\124\x54\120\x5f\130\137\x46\x4f\122\x57\x41\122\x44\x45\104");
        goto q9;
        iK:
        $af = getenv("\110\124\x54\120\137\106\x4f\x52\x57\x41\x52\x44\105\x44\137\x46\117\122");
        goto q9;
        DF:
        $af = getenv("\x48\x54\x54\120\137\106\117\x52\127\101\122\x44\x45\104");
        goto q9;
        GJ:
        $af = getenv("\x52\105\x4d\x4f\124\105\137\101\104\x44\x52");
        q9:
        return $af;
    }
    public function get_current_url()
    {
        return (isset($_SERVER["\x48\124\124\120\123"]) ? "\x68\x74\x74\160\x73" : "\150\x74\164\160") . "\x3a\57\57{$_SERVER["\110\124\124\x50\137\x48\x4f\x53\124"]}{$_SERVER["\122\105\x51\x55\105\123\124\x5f\x55\x52\111"]}";
    }
    public function get_all_headers()
    {
        $gn = [];
        foreach ($_SERVER as $oK => $rj) {
            if (!(substr($oK, 0, 5) == "\x48\124\x54\x50\137")) {
                goto lh;
            }
            $gn[str_replace("\x20", "\x2d", ucwords(strtolower(str_replace("\137", "\x20", substr($oK, 5)))))] = $rj;
            lh:
            Zm:
        }
        Dv:
        $gn = array_change_key_case($gn, CASE_UPPER);
        return $gn;
    }
    public function store_info($PQ = '', $rj = false)
    {
        if (!('' === $PQ || !$rj)) {
            goto Uj;
        }
        return;
        Uj:
        setcookie($PQ, $rj);
    }
    public function redirect_user($Ry = false, $yV = false)
    {
        if (!(false === $Ry)) {
            goto vZ;
        }
        return;
        vZ:
        if (!$yV) {
            goto gj;
        }
        echo "\11\x9\x9\74\163\143\x72\151\160\x74\76\xa\11\x9\11\11\166\x61\162\40\x6d\171\x57\151\x6e\x64\x6f\x77\40\x3d\40\x77\151\x6e\x64\157\167\56\157\160\145\x6e\50\42";
        echo esc_url($Ry);
        echo "\x22\54\x20\42\124\145\x73\164\40\103\157\x6e\146\x69\147\x75\x72\x61\x74\x69\157\x6e\x22\x2c\x20\42\x77\151\x64\x74\150\75\66\60\60\x2c\40\150\145\151\x67\150\164\x3d\x36\x30\60\42\51\x3b\xa\x9\11\11\x9\167\x68\x69\x6c\145\50\x31\x29\x20\x7b\12\x9\11\x9\11\11\x69\146\50\x6d\171\127\151\x6e\x64\x6f\x77\56\143\x6c\x6f\x73\145\144\50\51\x29\x20\173\12\x9\x9\x9\x9\11\11\44\x28\x64\x6f\x63\165\x6d\x65\x6e\164\x29\x2e\x74\x72\x69\147\147\145\x72\50\42\143\x6f\x6e\x66\x69\147\137\164\x65\x73\x74\145\x64\42\51\x3b\12\x9\x9\11\11\11\11\142\162\x65\x61\x6b\x3b\xa\x9\11\x9\x9\11\175\x20\x65\x6c\163\145\x20\x7b\143\x6f\156\x74\151\x6e\x75\x65\x3b\175\12\x9\x9\x9\x9\x7d\12\x9\11\11\x3c\57\163\143\x72\151\160\164\76\12\11\11\x9";
        gj:
        echo "\x9\x9\74\x73\143\162\151\160\164\76\xa\x9\x9\x9\167\x69\156\144\157\x77\56\x6c\x6f\x63\x61\x74\151\x6f\x6e\56\162\x65\x70\x6c\x61\x63\145\x28\42";
        echo esc_url($Ry);
        echo "\42\51\73\xa\11\x9\x3c\x2f\x73\143\x72\x69\x70\164\x3e\12\11\x9";
        exit;
    }
    public function is_ajax_request()
    {
        return defined("\104\x4f\111\116\107\137\101\x4a\101\130") && DOING_AJAX;
    }
    public function deactivate_plugin()
    {
        $this->mo_oauth_client_delete_option("\x68\x6f\163\x74\x5f\x6e\141\155\x65");
        $this->mo_oauth_client_delete_option("\155\157\137\157\x61\x75\x74\x68\x5f\x63\x6c\151\145\x6e\164\x5f\165\x70\144\x61\164\x65\x5f\143\150\145\143\x6b\x5f\167\160\x5f\66\x5f\70");
        $this->mo_oauth_client_delete_option("\156\145\x77\137\162\145\x67\151\163\x74\162\x61\164\151\x6f\x6e");
        $this->mo_oauth_client_delete_option("\155\x6f\137\x6f\x61\x75\x74\150\x5f\x61\x64\x6d\151\x6e\x5f\x70\150\157\x6e\145");
        $this->mo_oauth_client_delete_option("\166\x65\x72\x69\146\x79\x5f\143\165\x73\x74\x6f\x6d\145\162");
        $this->mo_oauth_client_delete_option("\155\x6f\137\x6f\x61\x75\x74\150\x5f\141\144\x6d\x69\156\137\x63\165\x73\164\x6f\155\145\x72\x5f\x6b\145\171");
        $this->mo_oauth_client_delete_option("\x6d\x6f\137\157\x61\165\x74\150\x5f\141\144\x6d\151\156\x5f\x61\x70\x69\137\153\145\171");
        $this->mo_oauth_client_delete_option("\155\x6f\137\x6f\x61\x75\164\150\137\156\x65\167\137\143\x75\x73\x74\157\155\145\x72");
        $this->mo_oauth_client_delete_option("\143\165\163\164\x6f\x6d\x65\x72\137\x74\157\153\x65\x6e");
        $this->mo_oauth_client_delete_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION);
        $this->mo_oauth_client_delete_option("\155\x6f\137\x6f\141\x75\164\x68\137\162\145\147\x69\163\164\162\x61\164\x69\157\x6e\137\163\164\x61\164\x75\x73");
        $this->mo_oauth_client_delete_option("\x6d\157\x5f\x6f\141\x75\x74\150\x5f\x6e\145\x77\137\x63\x75\x73\164\x6f\x6d\x65\162");
        $this->mo_oauth_client_delete_option("\156\145\167\x5f\x72\145\x67\151\163\164\x72\141\164\151\x6f\156");
        $this->mo_oauth_client_delete_option("\155\x6f\137\x6f\x61\165\x74\x68\x5f\154\157\147\151\156\137\151\x63\x6f\x6e\x5f\x63\165\163\164\157\155\x5f\150\x65\x69\147\x68\164");
        $this->mo_oauth_client_delete_option("\x6d\x6f\137\x6f\x61\165\164\150\x5f\x6c\x6f\147\x69\156\x5f\x69\x63\x6f\x6e\x5f\143\x75\x73\x74\x6f\155\137\163\151\172\x65");
        $this->mo_oauth_client_delete_option("\155\157\137\x6f\141\165\164\150\x5f\154\157\x67\151\156\137\151\x63\157\x6e\137\143\165\x73\164\157\155\x5f\x63\157\154\157\x72");
        $this->mo_oauth_client_delete_option("\155\157\x5f\157\141\x75\164\x68\x5f\x6c\157\x67\x69\x6e\137\151\x63\157\156\x5f\x63\x75\163\164\157\x6d\137\142\x6f\165\156\144\x61\x72\171");
        $this->mo_oauth_client_delete_option("\155\x6f\x5f\x6f\141\165\x74\x68\x5f\154\x69\143\x65\156\x73\x65\137\145\170\160\x69\162\171\x5f\144\x61\164\x65");
        $this->mo_oauth_client_delete_option("\x6d\x6f\137\157\x61\165\x74\x68\x5f\163\154\x65");
        $this->mo_oauth_client_delete_option("\155\157\137\157\x61\x75\x74\150\x5f\163\154\x65\x5f\155\x65\x73\x73\141\x67\145");
        $this->mo_oauth_client_delete_option("\155\x6f\137\157\141\x75\x74\150\137\x69\x73\115\x75\x6c\164\151\123\x69\164\x65\120\154\165\147\151\156\122\x65\161\x75\145\x73\164\145\144");
        $this->mo_oauth_client_delete_option("\156\x6f\x4f\146\123\x75\x62\x53\151\x74\145\x73");
    }
    public function base64url_encode($Hi)
    {
        return rtrim(strtr(base64_encode($Hi), "\53\x2f", "\x2d\137"), "\75");
    }
    public function base64url_decode($Hi)
    {
        return base64_decode(str_pad(strtr($Hi, "\x2d\x5f", "\x2b\57"), strlen($Hi) % 4, "\75", STR_PAD_RIGHT));
    }
    function export_plugin_config($vc = false)
    {
        $zI = [];
        $yN = [];
        $n6 = [];
        $zI = $this->get_plugin_config();
        $yN = get_site_option("\x6d\157\x5f\157\141\x75\164\x68\137\141\x70\160\163\137\x6c\151\163\x74");
        if (empty($zI)) {
            goto AR;
        }
        $zI = $zI->get_current_config();
        AR:
        if (!is_array($yN)) {
            goto lE;
        }
        foreach ($yN as $zy => $k0) {
            if (!is_array($k0)) {
                goto Kp;
            }
            $k0 = new App($k0);
            Kp:
            $Zf = $k0->get_app_config('', false);
            if (!$vc) {
                goto Qr;
            }
            unset($Zf["\x63\154\x69\x65\x6e\164\137\151\144"]);
            unset($Zf["\x63\x6c\151\145\x6e\164\137\163\145\143\x72\x65\164"]);
            Qr:
            $n6[$zy] = $Zf;
            Lh:
        }
        tu:
        lE:
        $ND = ["\160\x6c\x75\x67\x69\156\x5f\143\x6f\x6e\x66\151\147" => $zI, "\x61\160\x70\x5f\143\x6f\156\146\151\147\x73" => $n6];
        $ND = apply_filters("\x6d\157\137\x74\162\137\147\x65\x74\137\x6c\x69\143\145\156\x73\x65\x5f\x63\157\156\146\x69\x67", $ND);
        return $ND;
    }
    private function verify_lk()
    {
        $vo = new \MoOauthClient\Standard\Customer();
        $KA = $this->mo_oauth_client_get_option("\x6d\x6f\137\157\141\x75\164\150\137\154\151\143\145\156\163\x65\x5f\153\145\x79");
        if (!empty($KA)) {
            goto uz;
        }
        return 0;
        uz:
        $uD = $vo->XfskodsfhHJ($KA);
        $uD = json_decode($uD, true);
        return isset($uD["\x73\164\141\164\165\x73"]) && "\123\x55\103\103\x45\x53\x53" === $uD["\163\164\x61\164\165\163"];
    }
    public function is_valid_jwt($dx = '')
    {
        $MU = explode("\x2e", $dx);
        if (!(count($MU) === 3)) {
            goto SC;
        }
        return true;
        SC:
        return false;
    }
    public function validate_appslist($mI)
    {
        if (is_array($mI)) {
            goto us;
        }
        return false;
        us:
        foreach ($mI as $hr => $pJ) {
            if (!$pJ instanceof \MoOauthClient\App) {
                goto hO;
            }
            goto iu;
            hO:
            return false;
            iu:
        }
        bE:
        return true;
    }
    public function handle_error($kC)
    {
        do_action("\x6d\x6f\x5f\x74\x72\137\154\x6f\x67\x69\x6e\x5f\x65\162\162\157\x72\x73", $kC);
    }
    public function set_transient($hr, $rj, $QP)
    {
        return is_multisite() && $this->is_multisite ? set_site_transient($hr, $rj, $QP) : set_transient($hr, $rj, $QP);
    }
    public function get_transient($hr)
    {
        return is_multisite() && $this->is_multisite ? get_site_transient($hr) : get_transient($hr);
    }
    public function delete_transient($hr)
    {
        return is_multisite() && $this->is_multisite ? delete_site_transient($hr) : delete_transient($hr);
    }
}
