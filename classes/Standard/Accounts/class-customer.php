<?php


namespace MoOauthClient\Standard;

use MoOauthClient\Customer as NormalCustomer;
class Customer extends NormalCustomer
{
    public $email;
    public $phone;
    private $default_customer_key = "\x31\x36\x35\65\65";
    private $default_api_key = "\x66\x46\x64\x32\130\143\166\124\x47\104\145\x6d\132\166\142\167\61\142\x63\125\145\x73\x4e\112\x57\105\x71\113\x62\x62\x55\x71";
    public function check_customer_ln()
    {
        global $UY;
        $Ry = $UY->mo_oauth_client_get_option("\x68\x6f\x73\164\x5f\156\141\x6d\145") . "\57\x6d\x6f\141\x73\x2f\162\145\x73\164\x2f\143\165\163\x74\157\155\x65\162\x2f\x6c\x69\143\x65\x6e\163\x65";
        $kW = $UY->mo_oauth_client_get_option("\x6d\157\137\157\x61\x75\x74\150\x5f\x61\144\x6d\x69\156\x5f\x63\x75\x73\x74\157\x6d\145\x72\x5f\153\x65\x79");
        $XG = $UY->mo_oauth_client_get_option("\x6d\157\137\x6f\141\x75\x74\150\x5f\141\144\155\x69\x6e\137\141\160\151\137\x6b\145\x79");
        $tu = $UY->mo_oauth_client_get_option("\155\157\x5f\157\x61\165\164\150\x5f\x61\x64\x6d\151\x6e\137\x65\x6d\141\151\154");
        $dC = $UY->mo_oauth_client_get_option("\155\x6f\x5f\x6f\x61\x75\164\x68\137\x61\x64\155\151\156\x5f\x70\x68\x6f\156\145");
        $nO = self::get_timestamp();
        $m6 = $kW . $nO . $XG;
        $TS = hash("\x73\150\141\65\61\62", $m6);
        $VC = "\x43\x75\163\164\157\x6d\x65\x72\55\x4b\145\171\x3a\x20" . $kW;
        $qS = "\124\x69\155\145\163\164\141\155\x70\72\40" . $nO;
        $k8 = "\x41\165\164\x68\157\x72\x69\172\141\164\151\157\156\x3a\x20" . $TS;
        $Ip = '';
        $Ip = array("\143\x75\163\x74\x6f\x6d\145\x72\x49\144" => $kW, "\141\x70\160\154\151\143\141\x74\151\157\x6e\x4e\141\155\145" => "\167\160\137\x6f\141\x75\x74\x68\x5f\143\154\x69\145\x6e\x74\137" . \strtolower($UY->get_versi_str()) . "\137\x70\x6c\141\x6e");
        $WD = wp_json_encode($Ip);
        $gn = array("\x43\157\156\x74\145\156\164\x2d\x54\x79\x70\x65" => "\x61\x70\x70\x6c\x69\x63\141\164\151\x6f\156\57\x6a\163\x6f\156");
        $gn["\103\165\x73\x74\x6f\155\x65\x72\55\113\x65\x79"] = $kW;
        $gn["\x54\151\x6d\145\x73\164\x61\x6d\x70"] = $nO;
        $gn["\101\165\x74\150\x6f\162\x69\x7a\141\x74\x69\157\156"] = $TS;
        $mE = array("\x6d\145\x74\x68\157\144" => "\x50\x4f\x53\124", "\142\157\144\x79" => $WD, "\x74\151\x6d\145\157\165\x74" => "\61\65", "\x72\145\x64\151\x72\x65\x63\164\151\157\x6e" => "\65", "\x68\x74\x74\160\166\x65\162\x73\151\x6f\156" => "\x31\x2e\x30", "\x62\x6c\x6f\143\153\x69\x6e\147" => true, "\150\145\141\x64\145\162\x73" => $gn);
        $dc = wp_remote_post($Ry, $mE);
        if (!is_wp_error($dc)) {
            goto poz;
        }
        $ng = $dc->get_error_message();
        echo "\x53\157\155\x65\164\150\x69\156\x67\x20\x77\x65\x6e\x74\40\167\x72\x6f\x6e\147\72\40" . esc_attr($ng);
        exit;
        poz:
        return wp_remote_retrieve_body($dc);
    }
    public function XfskodsfhHJ($KA)
    {
        global $UY;
        $Ry = $UY->mo_oauth_client_get_option("\x68\x6f\x73\164\137\156\141\155\145") . "\57\x6d\x6f\141\x73\x2f\141\x70\x69\x2f\142\141\x63\153\x75\x70\x63\157\x64\x65\x2f\166\x65\162\x69\146\171";
        $kW = $UY->mo_oauth_client_get_option("\x6d\157\x5f\x6f\x61\x75\x74\x68\x5f\x61\144\155\x69\156\137\x63\165\x73\x74\157\155\x65\x72\137\x6b\x65\x79");
        $XG = $UY->mo_oauth_client_get_option("\155\157\x5f\x6f\x61\x75\164\150\137\x61\x64\155\151\x6e\137\x61\160\x69\137\153\x65\x79");
        $tu = $UY->mo_oauth_client_get_option("\x6d\157\x5f\x6f\141\165\164\x68\137\141\x64\x6d\151\156\137\145\155\x61\x69\154");
        $dC = $UY->mo_oauth_client_get_option("\x6d\157\x5f\x6f\141\165\164\x68\x5f\141\x64\155\151\x6e\x5f\160\x68\157\x6e\x65");
        $nO = self::get_timestamp();
        $MM = $UY->mo_oauth_client_get_main_domain_name();
        $m6 = $kW . $nO . $XG;
        $TS = hash("\163\x68\x61\x35\61\x32", $m6);
        $VC = "\103\165\163\x74\157\155\145\162\x2d\x4b\145\171\72\x20" . $kW;
        $qS = "\x54\151\x6d\145\x73\x74\141\155\160\x3a\40" . $nO;
        $k8 = "\101\x75\164\x68\x6f\x72\151\172\141\164\151\157\156\72\40" . $TS;
        $Ip = '';
        $Ip = array("\x63\x6f\144\x65" => $KA, "\143\x75\163\164\x6f\155\x65\x72\113\x65\x79" => $kW, "\x61\144\144\x69\164\x69\x6f\156\x61\x6c\106\151\145\154\144\163" => array("\x66\151\145\x6c\x64\61" => $MM));
        $WD = wp_json_encode($Ip);
        $gn = array("\x43\157\x6e\x74\x65\156\x74\55\x54\171\160\145" => "\x61\160\160\x6c\151\x63\141\164\151\x6f\x6e\x2f\152\163\157\x6e");
        $gn["\x43\165\x73\164\x6f\x6d\145\x72\x2d\x4b\145\x79"] = $kW;
        $gn["\124\x69\155\145\x73\164\141\x6d\x70"] = $nO;
        $gn["\101\x75\164\150\157\162\x69\172\x61\x74\151\x6f\x6e"] = $TS;
        $mE = array("\x6d\145\x74\x68\x6f\144" => "\120\x4f\123\124", "\x62\157\144\x79" => $WD, "\x74\x69\155\145\x6f\x75\x74" => "\61\x35", "\x72\145\144\x69\162\145\143\x74\151\157\x6e" => "\65", "\150\x74\164\160\166\x65\x72\163\x69\157\x6e" => "\x31\x2e\x30", "\142\x6c\157\143\x6b\151\156\x67" => true, "\150\145\x61\x64\x65\x72\x73" => $gn);
        $dc = wp_remote_post($Ry, $mE);
        if (!is_wp_error($dc)) {
            goto ka1;
        }
        $ng = $dc->get_error_message();
        echo "\123\x6f\x6d\145\164\150\x69\x6e\147\40\x77\x65\x6e\164\40\x77\162\157\156\x67\72\x20" . esc_attr($ng);
        exit;
        ka1:
        return wp_remote_retrieve_body($dc);
    }
}
