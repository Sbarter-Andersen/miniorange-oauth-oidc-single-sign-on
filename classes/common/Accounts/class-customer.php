<?php


namespace MoOauthClient;

class Customer
{
    public $email;
    public $phone;
    private $default_customer_key = "\61\66\65\x35\x35";
    private $default_api_key = "\146\106\x64\x32\x58\x63\x76\124\107\x44\x65\x6d\132\x76\x62\167\x31\x62\143\125\x65\x73\116\x4a\x57\105\x71\113\142\x62\125\x71";
    private $host_name = '';
    private $host_key = '';
    public function __construct()
    {
        global $UY;
        $this->host_name = $UY->mo_oauth_client_get_option("\x68\157\163\164\137\x6e\141\155\145");
        $this->email = $UY->mo_oauth_client_get_option("\x6d\x6f\x5f\157\141\x75\x74\x68\x5f\141\144\x6d\151\x6e\x5f\145\x6d\141\151\x6c");
        $this->phone = $UY->mo_oauth_client_get_option("\155\x6f\x5f\157\x61\165\x74\x68\137\x61\x64\155\x69\156\137\160\150\157\x6e\x65");
    }
    public function create_customer($EW)
    {
        global $UY;
        $Ry = $this->host_name . "\x2f\x6d\157\141\163\57\x72\x65\163\x74\x2f\x63\x75\163\164\157\x6d\x65\x72\57\141\144\x64";
        $Gf = $UY->mo_oauth_client_get_option("\155\157\137\157\141\165\x74\150\x5f\x61\144\x6d\x69\x6e\x5f\146\x6e\141\x6d\x65");
        $Qa = $UY->mo_oauth_client_get_option("\x6d\157\137\x6f\141\x75\164\x68\137\141\144\155\x69\156\137\x6c\x6e\x61\x6d\x65");
        $MB = $UY->mo_oauth_client_get_option("\155\x6f\x5f\157\x61\x75\x74\x68\137\141\144\x6d\x69\156\137\x63\x6f\155\x70\141\156\x79");
        $Ip = array("\x63\157\155\x70\141\156\171\116\x61\155\145" => $MB, "\141\x72\145\141\x4f\x66\111\156\164\x65\x72\x65\x73\x74" => "\127\x50\40\x4f\x41\165\x74\x68\x20\x43\154\x69\145\x6e\x74", "\146\151\x72\x73\x74\156\141\155\x65" => $Gf, "\x6c\141\163\164\x6e\141\x6d\145" => $Qa, \MoOAuthConstants::EMAIL => $this->email, "\160\150\x6f\x6e\145" => $this->phone, "\x70\141\163\163\167\157\162\x64" => $EW);
        $WD = wp_json_encode($Ip);
        return $this->send_request([], false, $WD, [], false, $Ry);
    }
    public function get_customer_key($EW)
    {
        global $UY;
        $Ry = $this->host_name . "\57\x6d\157\141\x73\x2f\162\145\x73\x74\x2f\143\165\x73\164\x6f\x6d\x65\162\57\153\x65\171";
        $sX = $this->email;
        $Ip = array(\MoOAuthConstants::EMAIL => $sX, "\x70\141\x73\163\167\x6f\162\x64" => $EW);
        $WD = wp_json_encode($Ip);
        return $this->send_request([], false, $WD, [], false, $Ry);
    }
    public function add_oauth_application($oK, $zy)
    {
        global $UY;
        $Ry = $this->host_name . "\57\x6d\157\141\163\57\x72\x65\x73\x74\57\141\160\x70\154\x69\143\141\x74\x69\157\156\x2f\141\x64\x64\157\x61\165\x74\x68";
        $kW = $UY->mo_oauth_client_get_option("\155\157\x5f\x6f\141\x75\164\x68\x5f\141\144\x6d\x69\x6e\137\x63\x75\163\164\157\x6d\145\162\x5f\x6b\x65\171");
        $ry = $UY->mo_oauth_client_get_option("\155\x6f\x5f\x6f\x61\165\x74\x68\x5f" . $oK . "\137\x73\x63\157\160\x65");
        $Pp = $UY->mo_oauth_client_get_option("\x6d\x6f\x5f\x6f\141\x75\164\150\137" . $oK . "\x5f\x63\154\x69\x65\156\x74\137\151\x64");
        $by = $UY->mo_oauth_client_get_option("\155\x6f\137\157\x61\x75\164\150\x5f" . $oK . "\x5f\x63\x6c\x69\145\156\x74\x5f\163\x65\143\x72\x65\164");
        if (false !== $ry) {
            goto C8;
        }
        $Ip = array("\x61\x70\160\154\151\143\x61\x74\x69\157\x6e\116\x61\x6d\x65" => $zy, "\143\x75\163\164\x6f\x6d\145\162\111\x64" => $kW, "\x63\154\x69\x65\156\164\x49\144" => $Pp, "\x63\x6c\x69\145\156\x74\x53\145\143\162\x65\x74" => $by);
        goto Sy;
        C8:
        $Ip = array("\141\x70\160\154\151\143\x61\164\151\x6f\x6e\116\x61\x6d\145" => $zy, "\163\143\157\160\145" => $ry, "\x63\x75\x73\x74\x6f\155\x65\162\x49\x64" => $kW, "\143\154\151\145\156\x74\111\144" => $Pp, "\x63\x6c\x69\145\x6e\x74\x53\x65\143\162\145\164" => $by);
        Sy:
        $WD = wp_json_encode($Ip);
        return $this->send_request([], false, $WD, [], false, $Ry);
    }
    public function submit_contact_us($sX, $dC, $UB, $VZ = true)
    {
        global $current_user;
        global $UY;
        wp_get_current_user();
        $zI = $UY->export_plugin_config(true);
        $ND = json_encode($zI, JSON_UNESCAPED_SLASHES);
        $kW = $this->default_customer_key;
        $p2 = $UY->mo_oauth_client_get_option("\x6d\157\x5f\157\x61\165\x74\150\137\x61\x64\155\x69\156\x5f\x63\x75\x73\x74\157\x6d\x65\162\137\153\x65\171");
        $XG = $this->default_api_key;
        $nO = time();
        $Ry = $this->host_name . "\x2f\155\x6f\x61\163\57\x61\x70\x69\x2f\156\x6f\164\151\146\171\x2f\x73\145\156\x64";
        $m6 = $kW . $nO . $XG;
        $TS = hash("\163\x68\x61\x35\x31\62", $m6);
        $th = $sX;
        $XP = \ucwords(\strtolower($UY->get_versi_str())) . "\x20\55\x20" . \mo_oauth_get_version_number();
        $KX = "\121\x75\145\162\171\x3a\40\x57\157\x72\144\120\162\x65\x73\x73\x20\117\x41\165\x74\x68\40" . $XP . "\40\120\x6c\x75\x67\x69\x6e";
        $UB = "\133\x57\x50\x20\x4f\101\x75\164\150\40\103\154\151\145\x6e\x74\40" . $XP . "\135\x20" . $UB;
        if (!$VZ) {
            goto bp;
        }
        $UB .= "\x3c\142\x72\x3e\x3c\142\162\x3e\x43\157\x6e\146\x69\x67\x20\123\164\162\x69\x6e\147\72\x3c\142\162\76\x3c\160\x72\145\40\163\x74\171\x6c\145\x3d\42\142\157\162\x64\145\162\x3a\61\x70\x78\x20\x73\x6f\x6c\151\x64\40\43\x34\x34\64\73\x70\x61\144\144\151\x6e\147\x3a\61\x30\x70\x78\x3b\42\x3e\x3c\x63\157\144\x65\x3e" . $ND . "\x3c\x2f\x63\157\144\x65\76\74\x2f\x70\x72\x65\76";
        bp:
        $YM = isset($_SERVER["\x53\105\122\126\x45\x52\x5f\x4e\x41\115\105"]) ? sanitize_text_field(wp_unslash($_SERVER["\x53\105\122\126\x45\x52\137\x4e\101\x4d\105"])) : '';
        $Df = "\x3c\x64\151\x76\x20\x3e\110\x65\154\154\x6f\54\40\74\x62\x72\x3e\74\x62\162\x3e\x46\x69\x72\163\x74\x20\116\141\155\x65\40\x3a" . $current_user->user_firstname . "\74\x62\x72\76\74\x62\162\76\x4c\x61\x73\x74\x20\x20\x4e\141\x6d\145\40\72" . $current_user->user_lastname . "\40\x20\x20\x3c\142\x72\x3e\74\x62\162\76\103\x6f\x6d\x70\x61\156\x79\x20\x3a\x3c\x61\x20\x68\162\145\146\75\x22" . $YM . "\42\x20\164\x61\x72\x67\x65\x74\75\42\x5f\142\154\141\156\153\x22\40\x3e" . $YM . "\x3c\57\141\x3e\x3c\x62\x72\x3e\74\142\x72\76\x50\150\157\x6e\x65\x20\x4e\165\155\142\145\x72\40\72" . $dC . "\74\142\x72\x3e\x3c\x62\162\x3e\x43\165\x73\x74\x6f\x6d\145\x72\40\x49\104\x20\x3a\40" . $p2 . "\74\142\x72\76\x3c\x62\x72\x3e\105\x6d\141\x69\x6c\40\72\x3c\x61\40\x68\x72\x65\146\x3d\42\155\141\x69\154\x74\157\72" . $th . "\42\x20\164\141\162\x67\145\164\x3d\x22\137\x62\154\x61\156\x6b\42\76" . $th . "\74\x2f\141\76\74\x62\x72\76\x3c\142\162\x3e\121\x75\x65\162\x79\40\72" . $UB . "\x3c\x2f\x64\x69\x76\x3e";
        $Ip = array("\x63\x75\x73\x74\157\x6d\x65\162\113\145\171" => $kW, "\163\145\156\144\x45\155\141\x69\x6c" => true, \MoOAuthConstants::EMAIL => array("\143\x75\163\x74\x6f\x6d\x65\162\113\x65\x79" => $kW, "\146\x72\x6f\155\x45\155\x61\151\154" => $th, "\142\143\143\105\155\x61\151\x6c" => "\151\156\146\x6f\100\x78\145\x63\165\162\151\x66\x79\56\143\x6f\x6d", "\x66\x72\x6f\155\116\141\155\145" => "\x6d\x69\x6e\151\x4f\162\141\x6e\x67\145", "\164\157\x45\155\141\x69\x6c" => "\157\141\x75\x74\150\x73\165\x70\160\x6f\x72\164\x40\170\x65\x63\x75\162\151\x66\171\56\143\x6f\155", "\164\x6f\x4e\x61\x6d\145" => "\157\141\x75\164\x68\x73\x75\x70\x70\x6f\162\x74\x40\170\x65\x63\x75\162\151\146\171\x2e\143\157\x6d", "\x73\165\142\x6a\145\x63\x74" => $KX, "\143\x6f\x6e\164\145\156\x74" => $Df));
        $WD = json_encode($Ip, JSON_UNESCAPED_SLASHES);
        $gn = array("\103\x6f\156\164\x65\x6e\x74\x2d\x54\171\160\x65" => "\x61\160\x70\x6c\x69\x63\x61\x74\151\157\x6e\x2f\152\163\x6f\156");
        $gn["\103\x75\x73\164\157\x6d\x65\162\x2d\113\145\x79"] = $kW;
        $gn["\124\x69\155\x65\x73\x74\141\x6d\160"] = $nO;
        $gn["\x41\x75\164\x68\x6f\x72\151\172\x61\x74\x69\157\x6e"] = $TS;
        return $this->send_request($gn, true, $WD, [], false, $Ry);
    }
    public function submit_contact_us_upgrade($sX, $me, $Wu, $bi)
    {
        global $UY;
        $kW = $this->default_customer_key;
        $XG = $this->default_api_key;
        $nO = time();
        $Ry = $this->host_name . "\57\x6d\157\x61\x73\57\x61\160\x69\x2f\156\x6f\x74\151\146\171\57\x73\x65\156\x64";
        $m6 = $kW . $nO . $XG;
        $TS = hash("\x73\150\141\x35\x31\62", $m6);
        $th = $sX;
        $XP = \ucwords(\strtolower($UY->get_versi_str())) . "\40\x2d\40" . \mo_oauth_get_version_number();
        $KX = "\121\x75\x65\162\x79\x3a\40\127\157\162\144\x50\x72\x65\x73\x73\40\117\x41\x75\164\x68\x20\x55\x70\147\162\x61\x64\x65\40\x50\154\x75\147\151\x6e";
        $YM = isset($_SERVER["\123\x45\122\x56\105\x52\137\116\x41\115\105"]) ? sanitize_text_field(wp_unslash($_SERVER["\x53\x45\x52\x56\105\122\x5f\x4e\x41\115\105"])) : '';
        $Df = "\x3c\144\151\x76\x20\76\110\x65\154\154\157\54\x20\40\40\x3c\x62\x72\x3e\x3c\142\x72\76\x43\x6f\155\x70\141\x6e\x79\40\x3a\74\141\x20\x68\162\145\146\x3d\x22" . $YM . "\42\40\164\x61\x72\x67\x65\164\x3d\42\x5f\x62\x6c\141\156\153\42\40\x3e" . $YM . "\74\57\x61\x3e\74\142\162\76\x3c\142\162\76\103\165\x72\162\x65\156\x74\40\x56\x65\x72\163\151\x6f\x6e\40\72" . $me . "\x3c\142\x72\76\74\x62\162\x3e\x45\x6d\141\151\154\40\x3a\74\x61\x20\150\x72\x65\146\x3d\42\x6d\x61\x69\x6c\x74\x6f\72" . $th . "\x22\x20\164\x61\x72\x67\x65\164\75\42\137\x62\154\x61\156\x6b\x22\76" . $th . "\74\57\141\x3e\74\142\162\x3e\74\x62\x72\x3e\126\x65\x72\163\x69\x6f\x6e\x20\164\157\40\x55\x70\x67\x72\x61\144\145\x20\x3a" . $Wu . "\x3c\x62\162\76\x3c\x62\162\76\x46\145\x61\164\165\x72\145\x73\x20\122\x65\161\x75\151\x72\145\x64\x20\72" . $bi . "\x3c\x2f\144\x69\166\76";
        $Ip = array("\x63\x75\x73\x74\x6f\x6d\145\x72\x4b\x65\x79" => $kW, "\163\145\156\x64\x45\155\141\151\154" => true, \MoOAuthConstants::EMAIL => array("\143\x75\163\164\157\155\x65\x72\x4b\145\171" => $kW, "\146\x72\x6f\155\105\x6d\x61\151\x6c" => $th, "\142\143\143\x45\155\x61\x69\154" => "\151\156\146\157\100\x78\x65\143\165\162\x69\x66\x79\56\x63\x6f\155", "\146\162\x6f\x6d\116\x61\155\x65" => "\155\x69\156\151\x4f\162\141\x6e\x67\145", "\x74\x6f\105\x6d\x61\151\154" => "\x6f\141\165\x74\x68\x73\165\x70\x70\157\162\164\x40\170\x65\143\x75\x72\x69\x66\x79\56\143\x6f\x6d", "\x74\x6f\x4e\141\x6d\x65" => "\157\x61\165\164\x68\163\x75\160\x70\x6f\x72\164\100\x78\145\143\x75\162\151\x66\x79\x2e\143\157\155", "\x73\x75\142\x6a\145\143\164" => $KX, "\143\157\156\164\x65\x6e\164" => $Df));
        $WD = json_encode($Ip, JSON_UNESCAPED_SLASHES);
        $gn = array("\x43\157\156\164\x65\156\x74\55\x54\171\x70\145" => "\x61\160\160\x6c\x69\x63\141\164\x69\x6f\156\57\x6a\x73\157\156");
        $gn["\103\165\163\164\157\155\145\x72\x2d\x4b\x65\x79"] = $kW;
        $gn["\124\x69\x6d\145\163\164\141\155\160"] = $nO;
        $gn["\101\x75\164\x68\x6f\x72\151\x7a\141\x74\151\157\x6e"] = $TS;
        return $this->send_request($gn, true, $WD, [], false, $Ry);
    }
    public function send_otp_token($sX = '', $dC = '', $W1 = true, $Gy = false)
    {
        global $UY;
        $Ry = $this->host_name . "\x2f\155\x6f\x61\x73\57\x61\x70\151\57\141\165\x74\150\57\x63\150\x61\154\x6c\x65\156\147\145";
        $kW = $this->default_customer_key;
        $XG = $this->default_api_key;
        $tu = $this->email;
        $dC = $UY->mo_oauth_client_get_option("\155\x6f\x5f\x6f\x61\165\x74\x68\x5f\141\x64\x6d\x69\x6e\137\160\x68\157\156\x65");
        $nO = self::get_timestamp();
        $m6 = $kW . $nO . $XG;
        $TS = hash("\x73\x68\x61\65\x31\62", $m6);
        $VC = "\x43\165\163\164\157\x6d\x65\162\x2d\113\145\x79\72\x20" . $kW;
        $qS = "\124\151\x6d\x65\163\x74\x61\x6d\x70\72\x20" . $nO;
        $k8 = "\x41\165\164\x68\x6f\x72\151\172\x61\x74\151\157\x6e\x3a\x20" . $TS;
        if ($W1) {
            goto dc;
        }
        $Ip = array("\x63\165\x73\164\157\155\145\x72\113\145\171" => $kW, "\x70\x68\157\x6e\x65" => $dC, "\141\x75\x74\150\x54\x79\x70\x65" => "\x53\x4d\x53");
        goto SY;
        dc:
        $Ip = array("\143\x75\163\164\x6f\155\x65\162\113\145\x79" => $kW, \MoOAuthConstants::EMAIL => $tu, "\x61\x75\x74\150\x54\x79\x70\145" => "\105\115\101\x49\114");
        SY:
        $WD = wp_json_encode($Ip);
        $gn = array("\x43\x6f\156\x74\x65\156\164\55\x54\x79\x70\145" => "\141\x70\160\154\151\x63\141\x74\x69\157\156\x2f\x6a\163\x6f\x6e");
        $gn["\x43\x75\163\x74\157\155\145\162\55\113\x65\171"] = $kW;
        $gn["\124\151\x6d\x65\x73\x74\x61\x6d\160"] = $nO;
        $gn["\x41\x75\164\x68\157\162\151\172\x61\x74\x69\157\156"] = $TS;
        return $this->send_request($gn, true, $WD, [], false, $Ry);
    }
    public function get_timestamp()
    {
        global $UY;
        $Ry = $this->host_name . "\x2f\155\x6f\x61\163\57\162\x65\x73\x74\57\155\x6f\142\151\154\x65\x2f\147\145\164\55\x74\151\155\145\163\x74\141\155\160";
        return $this->send_request([], false, '', [], false, $Ry);
    }
    public function validate_otp_token($Bu, $cP)
    {
        global $UY;
        $Ry = $this->host_name . "\x2f\155\157\141\163\x2f\141\x70\x69\x2f\141\165\164\x68\x2f\x76\x61\154\151\144\141\x74\x65";
        $kW = $this->default_customer_key;
        $XG = $this->default_api_key;
        $tu = $this->email;
        $nO = self::get_timestamp();
        $m6 = $kW . $nO . $XG;
        $TS = hash("\x73\150\141\65\x31\62", $m6);
        $VC = "\x43\165\163\x74\x6f\155\x65\162\x2d\x4b\145\x79\72\40" . $kW;
        $qS = "\124\151\155\x65\163\164\141\155\x70\x3a\x20" . $nO;
        $k8 = "\x41\x75\x74\x68\x6f\x72\151\172\x61\164\x69\157\156\x3a\40" . $TS;
        $WD = '';
        $Ip = array("\x74\170\x49\x64" => $Bu, "\x74\x6f\x6b\x65\156" => $cP);
        $WD = wp_json_encode($Ip);
        $gn = array("\x43\157\156\x74\145\x6e\164\x2d\124\171\x70\145" => "\x61\x70\x70\154\151\143\x61\164\x69\157\156\57\x6a\163\157\156");
        $gn["\103\165\163\x74\157\x6d\x65\162\55\113\x65\x79"] = $kW;
        $gn["\124\x69\155\145\x73\x74\x61\155\x70"] = $nO;
        $gn["\x41\x75\x74\150\x6f\x72\151\x7a\141\x74\x69\x6f\x6e"] = $TS;
        return $this->send_request($gn, true, $WD, [], false, $Ry);
    }
    public function check_customer()
    {
        global $UY;
        $Ry = $this->host_name . "\x2f\155\157\x61\x73\x2f\162\145\163\164\x2f\143\165\163\x74\157\155\x65\x72\57\143\x68\145\x63\153\55\x69\x66\55\145\170\151\x73\164\x73";
        $sX = $this->email;
        $Ip = array(\MoOAuthConstants::EMAIL => $sX);
        $WD = wp_json_encode($Ip);
        return $this->send_request([], false, $WD, [], false, $Ry);
    }
    public function mo_oauth_send_email_alert($sX, $dC, $mp)
    {
        global $UY;
        if ($this->check_internet_connection()) {
            goto Ke;
        }
        return;
        Ke:
        $Ry = $this->host_name . "\x2f\x6d\157\141\163\x2f\x61\x70\151\57\x6e\157\x74\x69\146\171\x2f\x73\145\156\144";
        global $user;
        $kW = $this->default_customer_key;
        $XG = $this->default_api_key;
        $nO = self::get_timestamp();
        $m6 = $kW . $nO . $XG;
        $TS = hash("\163\150\141\65\x31\62", $m6);
        $th = $sX;
        $KX = "\106\145\x65\144\142\x61\143\x6b\72\x20\127\157\x72\144\120\x72\x65\163\163\40\x4f\101\x75\x74\150\x20\103\154\151\x65\x6e\164\x20\120\x6c\165\x67\x69\x6e";
        $GC = site_url();
        $user = wp_get_current_user();
        $XP = \ucwords(\strtolower($UY->get_versi_str())) . "\40\55\40" . \mo_oauth_get_version_number();
        $UB = "\x5b\127\120\x20\117\x41\x75\x74\x68\x20\62\x2e\60\x20\x43\x6c\x69\x65\x6e\164\x20" . $XP . "\135\40\72\x20" . $mp;
        $YM = isset($_SERVER["\x53\105\x52\126\x45\122\137\116\x41\115\105"]) ? sanitize_text_field(wp_unslash($_SERVER["\123\105\122\126\105\122\x5f\116\x41\x4d\x45"])) : '';
        $Df = "\74\x64\x69\166\x20\76\110\145\154\154\x6f\54\x20\74\142\x72\x3e\74\142\162\76\106\x69\x72\163\164\x20\116\141\155\x65\x20\72" . $user->user_firstname . "\74\x62\162\x3e\x3c\x62\x72\x3e\114\x61\163\x74\40\x20\116\141\x6d\x65\40\x3a" . $user->user_lastname . "\40\x20\40\x3c\142\162\x3e\74\x62\x72\76\x43\157\155\x70\141\156\x79\x20\72\74\141\40\150\162\x65\x66\75\42" . $YM . "\x22\40\x74\141\162\147\x65\x74\x3d\x22\137\x62\154\x61\x6e\x6b\x22\x20\x3e" . $YM . "\x3c\x2f\x61\76\74\x62\x72\x3e\74\x62\162\76\x50\x68\157\x6e\145\x20\116\165\155\x62\145\162\40\72" . $dC . "\x3c\142\x72\76\74\x62\x72\x3e\x45\x6d\x61\x69\x6c\40\x3a\74\x61\40\150\162\145\x66\x3d\x22\x6d\x61\x69\154\164\x6f\x3a" . $th . "\42\x20\164\x61\x72\x67\145\x74\75\42\137\142\154\x61\156\x6b\x22\76" . $th . "\74\x2f\x61\76\x3c\142\x72\76\x3c\x62\162\76\x51\x75\x65\x72\x79\x20\x3a" . $UB . "\x3c\57\144\x69\x76\76";
        $Ip = array("\x63\165\x73\x74\157\x6d\145\162\x4b\145\x79" => $kW, "\x73\145\156\144\x45\155\x61\151\154" => true, \MoOAuthConstants::EMAIL => array("\x63\x75\x73\x74\x6f\155\x65\162\x4b\145\171" => $kW, "\x66\x72\157\x6d\105\155\141\x69\x6c" => $th, "\142\143\x63\x45\x6d\x61\x69\154" => "\157\141\x75\x74\150\x73\x75\160\160\157\162\164\x40\x6d\x69\156\151\157\x72\141\156\147\145\x2e\143\157\155", "\x66\x72\157\x6d\116\141\155\x65" => "\155\151\x6e\151\117\162\x61\156\x67\145", "\x74\x6f\x45\155\141\x69\154" => "\157\141\165\164\150\163\165\160\x70\x6f\162\x74\100\155\x69\156\x69\157\x72\x61\156\x67\x65\56\x63\157\155", "\164\x6f\x4e\141\x6d\145" => "\157\141\165\x74\150\163\x75\x70\x70\x6f\x72\164\100\x6d\x69\x6e\151\157\x72\141\x6e\147\145\56\143\157\x6d", "\x73\165\x62\152\145\143\x74" => $KX, "\143\x6f\156\164\x65\156\x74" => $Df));
        $WD = wp_json_encode($Ip);
        $gn = array("\x43\x6f\x6e\164\145\x6e\x74\x2d\x54\171\x70\x65" => "\x61\x70\x70\154\151\x63\141\164\x69\157\x6e\x2f\x6a\x73\x6f\156");
        $gn["\103\165\x73\164\157\x6d\x65\162\x2d\113\145\x79"] = $kW;
        $gn["\x54\151\x6d\145\x73\x74\x61\155\160"] = $nO;
        $gn["\x41\x75\x74\x68\157\x72\x69\172\141\164\151\x6f\x6e"] = $TS;
        return $this->send_request($gn, true, $WD, [], false, $Ry);
    }
    public function mo_oauth_send_demo_alert($sX, $Vg, $mp, $KX)
    {
        if ($this->check_internet_connection()) {
            goto K3;
        }
        return;
        K3:
        $Ry = $this->host_name . "\57\x6d\157\141\x73\x2f\x61\x70\x69\57\156\157\x74\151\146\171\x2f\x73\x65\156\144";
        $kW = $this->default_customer_key;
        $XG = $this->default_api_key;
        $nO = self::get_timestamp();
        $m6 = $kW . $nO . $XG;
        $TS = hash("\163\x68\x61\65\61\x32", $m6);
        $th = $sX;
        global $user;
        $user = wp_get_current_user();
        $Df = "\x3c\144\151\x76\x20\x3e\x48\x65\154\154\x6f\x2c\40\74\x2f\141\76\74\142\162\x3e\x3c\142\162\76\105\x6d\141\x69\x6c\40\x3a\74\141\x20\x68\x72\145\x66\75\x22\155\141\x69\x6c\x74\157\x3a" . $th . "\x22\40\x74\x61\x72\147\x65\164\75\x22\x5f\142\154\x61\156\153\x22\x3e" . $th . "\74\x2f\141\76\x3c\x62\162\x3e\x3c\x62\x72\x3e\x52\x65\161\x75\145\x73\x74\x65\144\x20\104\145\x6d\x6f\x20\x66\157\162\x20\x20\x20\40\x20\72\40" . $Vg . "\x3c\142\x72\76\x3c\142\162\76\x52\x65\161\x75\151\x72\145\x6d\145\x6e\x74\x73\40\x20\40\40\40\x20\x20\x20\x20\x20\40\x3a\x20" . $mp . "\x3c\x2f\144\151\166\76";
        $Ip = array("\143\x75\163\x74\157\155\145\x72\x4b\x65\x79" => $kW, "\163\x65\156\x64\105\x6d\x61\151\x6c" => true, \MoOAuthConstants::EMAIL => array("\143\165\163\164\x6f\155\x65\x72\x4b\x65\x79" => $kW, "\x66\x72\157\x6d\x45\x6d\x61\151\x6c" => $th, "\142\143\143\105\x6d\x61\x69\154" => "\157\x61\165\x74\x68\163\165\160\160\157\x72\164\x40\155\151\x6e\x69\157\162\141\156\147\x65\x2e\143\x6f\x6d", "\146\162\157\155\x4e\141\x6d\x65" => "\155\151\x6e\x69\x4f\162\x61\156\x67\145", "\164\157\x45\x6d\141\151\x6c" => "\x6f\x61\165\164\150\163\x75\160\x70\x6f\162\164\x40\x6d\151\156\x69\157\x72\141\156\x67\x65\x2e\143\157\x6d", "\x74\x6f\x4e\141\x6d\x65" => "\157\141\x75\x74\150\163\165\160\x70\157\x72\x74\100\x6d\x69\156\x69\x6f\162\x61\156\x67\x65\x2e\143\x6f\155", "\x73\x75\142\x6a\x65\143\164" => $KX, "\143\157\x6e\164\145\x6e\x74" => $Df));
        $WD = json_encode($Ip);
        $gn = array("\x43\157\156\164\145\x6e\164\x2d\124\171\x70\x65" => "\x61\160\160\154\x69\143\141\164\151\x6f\156\57\152\163\157\156");
        $gn["\x43\x75\x73\164\x6f\155\145\162\55\113\x65\x79"] = $kW;
        $gn["\124\151\155\145\163\164\x61\155\x70"] = $nO;
        $gn["\x41\165\x74\150\x6f\162\x69\x7a\141\164\151\x6f\156"] = $TS;
        $dc = $this->send_request($gn, true, $WD, [], false, $Ry);
    }
    public function mo_oauth_forgot_password($sX)
    {
        global $UY;
        $Ry = $this->host_name . "\57\155\157\141\x73\x2f\x72\145\x73\164\57\x63\x75\x73\x74\x6f\155\145\x72\x2f\x70\x61\163\x73\167\157\162\144\x2d\162\x65\163\145\x74";
        $kW = $UY->mo_oauth_client_get_option("\x6d\157\137\157\x61\x75\164\x68\x5f\x61\144\x6d\x69\x6e\x5f\x63\165\x73\x74\157\x6d\145\162\137\153\x65\171");
        $XG = $UY->mo_oauth_client_get_option("\155\x6f\137\x6f\141\165\x74\150\x5f\141\x64\155\x69\x6e\x5f\141\160\151\x5f\153\x65\x79");
        $nO = self::get_timestamp();
        $m6 = $kW . $nO . $XG;
        $TS = hash("\x73\150\x61\x35\61\62", $m6);
        $VC = "\103\165\x73\164\157\155\x65\162\x2d\x4b\145\x79\72\40" . $kW;
        $qS = "\124\x69\155\x65\x73\x74\141\155\x70\x3a\40" . number_format($nO, 0, '', '');
        $k8 = "\101\165\x74\x68\157\162\x69\172\141\164\151\157\x6e\x3a\40" . $TS;
        $WD = '';
        $Ip = array(\MoOAuthConstants::EMAIL => $sX);
        $WD = wp_json_encode($Ip);
        $gn = array("\x43\157\x6e\x74\145\x6e\164\x2d\x54\x79\x70\145" => "\x61\160\160\x6c\x69\143\141\164\x69\157\156\57\152\x73\157\x6e");
        $gn["\x43\x75\x73\x74\x6f\x6d\145\x72\x2d\x4b\x65\x79"] = $kW;
        $gn["\124\151\155\145\163\164\141\155\160"] = $nO;
        $gn["\x41\165\x74\x68\x6f\x72\151\172\x61\x74\x69\x6f\156"] = $TS;
        return $this->send_request($gn, true, $WD, [], false, $Ry);
    }
    public function check_internet_connection()
    {
        return (bool) @fsockopen("\x6c\157\147\x69\x6e\56\170\145\143\x75\162\x69\146\171\56\x63\x6f\155", 443, $mR, $WF, 5);
    }
    private function send_request($AC = false, $Pz = false, $WD = '', $la = false, $n2 = false, $Ry = '')
    {
        $gn = array("\x43\157\x6e\164\x65\156\164\55\124\x79\160\145" => "\141\x70\x70\154\151\143\x61\x74\x69\157\x6e\57\152\163\x6f\x6e", "\x63\x68\x61\x72\163\x65\x74" => "\125\124\x46\40\x2d\x20\70", "\x41\x75\164\150\x6f\162\151\172\x61\164\151\157\x6e" => "\102\x61\x73\151\x63");
        $gn = $Pz && $AC ? $AC : array_unique(array_merge($gn, $AC));
        $mE = array("\155\145\x74\150\157\x64" => "\x50\117\123\124", "\x62\157\144\x79" => $WD, "\x74\x69\155\x65\157\x75\164" => "\61\x35", "\162\145\x64\x69\x72\x65\x63\164\151\157\156" => "\65", "\150\x74\x74\160\166\145\x72\163\151\157\156" => "\61\56\x30", "\x62\154\x6f\x63\153\x69\156\147" => true, "\x68\145\x61\144\x65\x72\x73" => $gn, "\x73\163\154\x76\145\x72\x69\x66\171" => true);
        $mE = $n2 ? $la : array_unique(array_merge($mE, $la), SORT_REGULAR);
        $dc = wp_remote_post($Ry, $mE);
        if (!is_wp_error($dc)) {
            goto hl;
        }
        $ng = $dc->get_error_message();
        echo wp_kses("\123\157\x6d\145\164\150\x69\156\x67\x20\x77\x65\x6e\x74\x20\x77\162\x6f\156\x67\72\x20{$ng}", \mo_oauth_get_valid_html());
        exit;
        hl:
        return wp_remote_retrieve_body($dc);
    }
}
