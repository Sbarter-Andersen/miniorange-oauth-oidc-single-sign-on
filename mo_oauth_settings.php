<?php
/**
 * Plugin Name: OAuth Single Sign On - SSO (OAuth client)
 * Plugin URI: http://miniorange.com
 * Description: This plugin enables login to your WordPress site using OAuth apps like Google, Facebook, EVE Online and other.
 * Version: 28.5.6
 * Author: miniOrange
 * Author URI: https://www.miniorange.com
 * License: miniOrange
 * License URI: https://miniorange.com/usecases/miniOrange_User_Agreement.pdf
 */


require "\x5f\141\165\x74\x6f\x6c\157\x61\x64\56\160\150\x70";
require_once "\155\x6f\55\x6f\x61\x75\164\x68\x2d\143\x6c\x69\145\x6e\164\x2d\160\154\x75\147\x69\156\x2d\166\x65\162\x73\151\157\156\x2d\165\x70\x64\x61\x74\x65\56\160\x68\160";
require_once \Mo_OAuth_Client_Files::LICENSE_AUTOLOADER;
define("\115\117\x5f\117\x41\125\x54\x48\137\120\x52\105\115\x49\x55\x4d\137\103\x53\x53\137\x4a\x53\x5f\x56\105\122\x53\111\x4f\x4e", mo_oauth_client_options_plugin_constants::Version);
use MoOauthClient\Base\BaseStructure;
use MoOauthClient\MOUtils;
use MoOauthClient\GrantTypes\JWTUtils;
use MoOauthClient\Base\InstanceHelper;
use MoOauthClient\MoOauthClientWidget;
use MoOauthClient\Free\MOCVisualTour;
use MoOauthClient\Free\CustomizationSettings;
use MoOauthClient\LoginHandler;
use MoOauthClient\LicenseLibrary\Classes\Mo_License_Library;
global $UY;
$Lx = new InstanceHelper();
$UY = $Lx->get_utils_instance();
$gL = $UY->get_plugin_config()->get_current_config();
$o8 = $Lx->get_settings_instance();
$m0 = new BaseStructure();
$kQ = $Lx->get_login_handler_instance();
$KM = new CustomizationSettings();
$KM = $KM->mo_oauth_custom_icons_intiater();
$JZ = new Mo_License_Library();
function register_mo_oauth_widget()
{
    register_widget("\134\x4d\157\x4f\x61\165\164\x68\x43\x6c\151\x65\156\164\134\115\x6f\117\141\165\x74\x68\x43\154\x69\145\156\164\x57\x69\x64\147\x65\x74");
}
function mo_oauth_shortcode_login($ZA)
{
    global $UY;
    $K3 = new MoOauthClientWidget();
    if ($UY->check_versi(4) && $UY->mo_oauth_client_get_option("\x6d\x6f\x5f\157\x61\x75\164\150\137\141\143\x74\x69\166\x61\164\x65\x5f\163\x69\x6e\x67\x6c\145\x5f\x6c\157\x67\151\x6e\x5f\x66\154\157\x77")) {
        goto bwn;
    }
    if (!(!empty($ZA["\x72\145\x64\151\162\x65\143\x74\137\165\162\x6c"]) || !empty($ZA["\142\165\164\x74\x6f\x6e\137\164\x65\x78\164"]))) {
        goto U9n;
    }
    $eu = isset($ZA["\x72\145\x64\151\162\145\x63\x74\137\165\162\x6c"]) ? $ZA["\162\145\x64\x69\162\145\143\164\137\165\162\154"] : '';
    $MA = isset($ZA["\142\165\164\x74\157\x6e\137\164\x65\170\x74"]) ? $ZA["\x62\165\x74\x74\157\x6e\x5f\164\145\x78\x74"] : '';
    return $ZA && isset($ZA["\141\x70\160\x6e\x61\155\x65"]) && !empty($ZA["\141\160\160\x6e\141\x6d\x65"]) ? $K3->mo_oauth_login_form($ux = true, $gj = $ZA["\x61\160\x70\x6e\141\155\145"], $eu, $MA) : $K3->mo_oauth_login_form($ux = false, $gj = '', $eu, $MA);
    U9n:
    return $ZA && isset($ZA["\x61\160\160\x6e\141\155\145"]) && !empty($ZA["\141\160\160\x6e\141\155\x65"]) ? $K3->mo_oauth_login_form($ux = true, $gj = $ZA["\x61\160\x70\156\x61\155\145"]) : $K3->mo_oauth_login_form(false);
    goto faV;
    bwn:
    return $K3->mo_activate_single_login_flow_form();
    faV:
}
add_action("\151\x6e\x69\164", "\x6d\x6f\x5f\147\145\x74\137\x76\145\162\x73\x69\157\x6e\137\156\x75\155\x62\x65\162");
add_action("\x77\x69\x64\x67\145\164\x73\137\x69\156\151\164", "\x72\x65\x67\x69\x73\x74\145\162\137\155\157\x5f\157\141\165\164\x68\x5f\167\x69\x64\147\x65\164");
if (!($UY->mo_oauth_aemoutcrahsaphtn() == "\x64\x69\x73\x61\142\x6c\145\x64")) {
    goto r0X;
}
add_shortcode("\x6d\157\x5f\x6f\x61\165\x74\150\x5f\x6c\157\147\151\x6e", "\155\x6f\x5f\157\141\x75\x74\150\137\x73\150\x6f\x72\x74\x63\157\144\x65\137\x6c\x6f\x67\x69\x6e");
add_action("\151\156\151\x74", "\x6d\157\137\157\141\x75\x74\x68\x5f\146\162\157\x6e\x74\x73\154\157");
add_action("\151\x6e\x69\x74", "\155\x6f\x5f\x6f\x61\x75\164\150\137\142\x61\143\x6b\163\x6c\x6f");
add_action("\162\145\x73\x74\x5f\141\160\x69\x5f\151\x6e\x69\x74", function () {
    $rG = new LoginHandler();
    register_rest_route("\155\157\x5f\157\141\x75\x74\150\137\151\x64\x70\137\x69\x6e\164\x69\x61\x74\145", "\57\155\157\157\x69\x64\x63\x63\141\154\x6c\x62\141\143\153", array("\155\x65\x74\x68\x6f\x64\x73" => "\x47\x45\124", "\x63\141\154\154\x62\141\x63\153" => array($rG, "\155\x6f\137\x6f\141\x75\164\150\x5f\x64\x65\143\151\x64\145\x5f\146\154\x6f\167"), "\x70\145\x72\155\151\x73\163\x69\x6f\x6e\x5f\x63\141\x6c\154\x62\141\x63\153" => "\137\137\x72\x65\164\165\x72\x6e\137\x74\x72\x75\145"));
});
r0X:
function mo_get_version_number()
{
    if (!(isset($_GET["\141\x63\x74\x69\x6f\x6e"]) && $_GET["\x61\143\164\x69\x6f\156"] === "\x6d\x6f\137\166\x65\x72\x73\x69\157\x6e\x5f\156\x75\x6d\142\145\162" && isset($_GET["\141\x70\151\113\x65\171"]) && $_GET["\x61\160\x69\x4b\145\171"] === "\x63\62\60\141\67\x64\146\70\x36\142\63\x64\64\x64\x31\141\142\x65\x32\x64\64\67\x64\x30\145\x31\142\x31\x66\x38\64\67")) {
        goto wW_;
    }
    echo esc_attr(mo_oauth_client_options_plugin_constants::Version);
    exit;
    wW_:
}
function mo_oauth_frontslo()
{
    $UY = new MOUtils();
    if (!($UY->check_versi(4) && isset($_SERVER["\122\x45\121\x55\105\123\x54\137\x55\122\x49"]) && sanitize_text_field(wp_unslash($_SERVER["\x52\x45\x51\x55\x45\x53\x54\x5f\125\122\111"])) != NULL && strpos(sanitize_text_field(wp_unslash($_SERVER["\122\105\121\x55\x45\123\124\137\125\x52\x49"])), "\146\x72\x6f\156\x74\x63\x68\141\x6e\x6e\145\x6c\137\x6c\157\147\x6f\x75\164") != false)) {
        goto NWc;
    }
    $gw = get_current_user_id();
    $Gx = get_user_meta($gw, "\x6d\157\137\x6f\x61\x75\x74\x68\137\143\154\151\x65\156\x74\x5f\154\141\163\x74\137\x69\x64\137\164\157\x6b\x65\x6e", true);
    $dx = new JWTUtils($Gx);
    $s3 = $dx->get_decoded_payload();
    $Ry = sanitize_text_field(wp_unslash($_SERVER["\x52\105\121\125\105\123\x54\137\125\x52\111"]));
    $U7 = parse_url($Ry);
    parse_str($U7["\x71\x75\x65\x72\x79"], $Pd);
    $Gd = $s3["\163\151\144"];
    $z9 = $Pd["\163\x69\x64"];
    if ($Gd === $z9) {
        goto a22;
    }
    $dc = array("\143\x6f\144\x65" => 400, "\144\145\x73\143\x72\151\x70\164\x69\x6f\156" => "\125\x73\145\162\x20\x49\x64\40\x6e\157\x74\x20\x66\x6f\165\x6e\x64");
    wp_send_json($dc, 400);
    goto Co6;
    a22:
    $dJ = '';
    if (!isset($s3["\x69\x61\x74"])) {
        goto uUR;
    }
    $dJ = $s3["\x69\x61\x74"];
    uUR:
    if (!is_user_logged_in()) {
        goto Iku;
    }
    mo_slo_logout_user($gw);
    Iku:
    Co6:
    NWc:
}
function mo_oauth_backslo()
{
    $UY = new MOUtils();
    if (!($UY->check_versi(4) && isset($_SERVER["\x52\105\x51\x55\x45\123\124\x5f\125\x52\111"]) && sanitize_text_field(wp_unslash($_SERVER["\122\x45\x51\125\105\x53\x54\137\125\122\x49"])) != NULL && strpos(sanitize_text_field(wp_unslash($_SERVER["\122\x45\x51\x55\x45\x53\124\137\125\122\x49"])), "\x62\141\x63\153\143\150\x61\156\x6e\x65\x6c\x5f\154\x6f\x67\157\165\x74") != false)) {
        goto Z60;
    }
    $cw = file_get_contents('php://input');
    $KP = explode("\x3d", $cw);
    if (!(json_last_error() !== JSON_ERROR_NONE)) {
        goto mi5;
    }
    $cw = array_map("\x65\163\143\137\x61\x74\x74\x72", sanitize_post($_POST));
    mi5:
    if ($KP[0] == "\x6c\157\147\x6f\165\164\x5f\x74\157\x6b\x65\x6e") {
        goto qT6;
    }
    $dc = array("\x63\157\x64\x65" => 400, "\144\x65\x73\x63\x72\x69\160\164\151\x6f\156" => "\124\x68\145\40\114\157\147\157\165\164\40\x74\x6f\x6b\x65\x6e\40\x69\163\x20\x65\x69\x74\x68\x65\162\40\x6e\157\164\40\163\145\156\164\x20\157\162\x20\x73\x65\156\x74\40\x69\x6e\x63\x6f\x72\x72\145\143\x74\154\171\56");
    wp_send_json($dc, 400);
    goto X2G;
    qT6:
    $fz = $KP[1];
    $dx = new JWTUtils($fz);
    $aV = isset($_REQUEST["\x61\x70\x70\x6e\x61\x6d\145"]) && sanitize_text_field(wp_unslash($_REQUEST["\141\x70\160\156\141\x6d\145"])) != NULL ? sanitize_text_field(wp_unslash($_REQUEST["\141\x70\x70\156\x61\155\145"])) : '';
    $UU = false;
    $pJ = $UY->get_app_by_name($aV);
    $UU = $pJ->get_app_config("\152\x77\x6b\163\165\162\x6c");
    $F9 = $pJ->get_app_config("\x75\163\x65\x72\x6e\141\x6d\x65\137\141\164\164\162");
    $s3 = $dx->get_decoded_payload();
    $zw = '';
    $Gd = '';
    if (!isset($s3["\x73\x75\x62"])) {
        goto fVs;
    }
    $zw = $s3["\x73\165\142"];
    fVs:
    if (!isset($s3["\x73\151\144"])) {
        goto DrR;
    }
    $Gd = $s3["\x73\x69\x64"];
    DrR:
    $dJ = '';
    if (!isset($s3["\x69\x61\164"])) {
        goto rgf;
    }
    $dJ = $s3["\x69\141\164"];
    rgf:
    global $wpdb;
    if (isset($s3[$F9])) {
        goto h3H;
    }
    if ($zw) {
        goto nzl;
    }
    if ($Gd) {
        goto d2L;
    }
    $dc = array("\143\x6f\144\145" => 400, "\x64\145\163\143\162\151\x70\x74\x69\x6f\156" => "\124\150\145\40\154\x6f\x67\157\x75\164\x20\164\x6f\153\x65\x6e\40\151\x73\x20\x76\x61\x6c\x69\144\x20\x62\165\164\x20\x75\163\x65\x72\40\156\157\164\x20\151\x64\x65\x6e\164\151\x66\x69\x65\x64\56");
    wp_send_json($dc, 400);
    goto dMb;
    d2L:
    $UB = "\x53\x45\114\105\103\124\40\x75\x73\145\x72\x5f\151\144\40\x46\122\x4f\x4d\40\x60\167\x70\x5f\165\x73\x65\x72\155\145\164\x61\x60\40\x57\110\x45\122\x45\40\155\145\164\x61\x5f\x76\141\x6c\x75\145\x3d\x27{$Gd}\47\x20\x61\x6e\144\x20\155\x65\164\141\137\153\x65\x79\75\x27\x6d\x6f\137\x62\x61\143\x6b\143\x68\x61\x6e\x6e\x65\x6c\x5f\x61\164\x74\162\x5f\x73\x69\144\47\73";
    $DP = $wpdb->get_results($UB);
    $gw = $DP[0]->{"\165\x73\x65\x72\x5f\x69\144"};
    dMb:
    goto MJN;
    nzl:
    $UB = "\123\105\x4c\x45\x43\124\x20\x75\x73\145\x72\x5f\151\144\x20\106\x52\117\x4d\40\x60\167\x70\x5f\x75\x73\145\162\155\145\164\x61\x60\40\127\110\105\x52\x45\40\x6d\x65\164\141\x5f\166\141\154\165\145\x3d\x27{$zw}\x27\40\141\156\x64\x20\x6d\x65\164\141\x5f\x6b\145\x79\x3d\x27\155\x6f\x5f\x62\141\x63\x6b\143\150\141\156\156\x65\x6c\137\141\x74\164\x72\137\x73\x75\x62\47\73";
    $DP = $wpdb->get_results($UB);
    $gw = $DP[0]->{"\165\x73\x65\x72\137\151\x64"};
    MJN:
    goto ioi;
    h3H:
    $gw = get_user_by("\154\157\147\x69\156", $tu)->ID;
    ioi:
    if ($gw) {
        goto wIQ;
    }
    $dc = array("\143\x6f\144\145" => 400, "\144\x65\163\143\162\x69\160\164\151\x6f\156" => "\x54\x68\145\40\x6c\x6f\x67\157\x75\x74\40\164\157\x6b\145\156\40\x69\163\x20\166\141\154\151\x64\40\x62\x75\x74\x20\165\163\145\x72\x20\x6e\157\x74\40\151\x64\145\x6e\x74\x69\x66\151\145\144\56");
    wp_send_json($dc, 400);
    goto ZCZ;
    wIQ:
    mo_slo_logout_user($gw);
    ZCZ:
    X2G:
    Z60:
}
function mo_slo_logout_user($gw)
{
    $gz = WP_Session_Tokens::get_instance($gw);
    $gz->destroy_all();
    $dc = array("\x63\157\144\145" => 200, "\144\x65\163\x63\162\x69\160\x74\151\x6f\x6e" => "\124\x68\145\40\125\163\145\162\40\150\x61\163\x20\x62\145\x65\156\x20\x6c\x6f\147\147\x65\144\40\157\165\x74\x20\163\165\x63\x63\145\x73\x73\146\165\154\x79\x2e");
    wp_send_json($dc, 200);
}
function miniorange_oauth_visual_tour()
{
    $JM = new MOCVisualTour();
}
if (!($UY->get_versi() === 0)) {
    goto o4i;
}
add_action("\x61\x64\x6d\x69\x6e\137\151\x6e\151\164", "\155\151\x6e\151\157\162\x61\x6e\147\145\137\157\141\x75\x74\x68\137\166\x69\163\x75\x61\154\137\x74\x6f\165\162");
o4i:
function mo_oauth_deactivate()
{
    global $UY;
    do_action("\155\157\x5f\x63\x6c\x65\141\162\137\160\x6c\165\147\x5f\143\141\x63\x68\x65");
    $UY->deactivate_plugin();
}
function mo_oauth_deactivate_backup()
{
    if (current_user_can("\141\x64\x6d\151\156\x69\163\164\x72\141\164\157\162")) {
        goto xOp;
    }
    return;
    xOp:
    require_once __DIR__ . "\x2f\143\x6c\x61\163\163\145\x73\x2f\x63\x6f\x6d\155\157\156\57\x53\165\x70\160\157\162\164\x2f\x63\154\141\x73\163\x2d\x62\x61\143\153\x75\x70\56\x70\150\160";
    if (!class_exists("\x4d\x6f\x4f\141\165\164\150\103\x6c\151\x65\156\x74\134\123\x75\x70\160\157\x72\164\x5c\155\157\x5f\102\141\143\153\x75\160\137\163\x65\164\164\151\x6e\x67")) {
        goto QT7;
    }
    new MoOauthClient\Support\mo_Backup_setting();
    QT7:
}
register_deactivation_hook(__FILE__, "\x6d\x6f\137\157\141\165\164\150\x5f\144\145\141\x63\x74\151\x76\141\x74\145");
add_action("\x70\154\x75\147\x69\x6e\163\x5f\154\157\141\x64\145\x64", "\155\157\x5f\157\x61\x75\164\150\x5f\144\x65\141\143\164\151\x76\141\x74\x65\x5f\142\x61\143\153\165\x70");
