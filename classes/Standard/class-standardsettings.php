<?php


namespace MoOauthClient\Standard;

use MoOauthClient\Free\FreeSettings;
use MoOauthClient\Free\CustomizationSettings;
use MoOauthClient\Standard\AppSettings;
use MoOauthClient\Standard\SignInSettingsSettings;
use MoOauthClient\Standard\Customer;
use MoOauthClient\App;
use MoOauthClient\Config;
use MoOauthClient\Widget\MOUtils;
use MoOauthClient\LicenseLibrary\Mo_License_Service;
use MoOauthClient\MO_Oauth_Debug;
use MoOauthClient\LicenseLibrary\Utils\Mo_License_Actions_Utility;
use MoOauthClient\LicenseLibrary\Classes\Mo_License_Constants;
class StandardSettings
{
    private $free_settings;
    public function __construct()
    {
        add_filter("\143\x72\x6f\x6e\x5f\x73\143\150\145\144\165\154\145\163", array($this, "\x6d\157\x5f\x6f\141\x75\164\x68\x5f\x73\x63\x68\x65\144\165\x6c\145"));
        if (wp_next_scheduled("\x6d\x6f\137\x6f\141\165\164\x68\x5f\x73\x63\x68\145\x64\x75\x6c\145")) {
            goto uxW;
        }
        wp_schedule_event(time(), "\145\166\x65\x72\x79\137\x6e\137\x6d\151\x6e\165\x74\145\x73", "\x6d\157\x5f\x6f\x61\x75\x74\150\x5f\x73\143\150\x65\144\x75\x6c\145");
        uxW:
        add_action("\155\157\x5f\157\141\165\164\150\137\163\143\x68\145\x64\x75\154\145", array($this, "\x65\166\145\162\171\137\x73\145\166\x65\156\137\x64\141\171\163\137\x65\x76\145\156\164\137\146\165\156\x63"));
        $this->free_settings = new FreeSettings();
        add_action("\x61\x64\155\x69\x6e\137\151\156\151\x74", array($this, "\155\x6f\x5f\157\x61\x75\x74\x68\x5f\x63\x6c\x69\x65\x6e\x74\137\x73\164\x61\156\144\141\x72\x64\137\163\x65\164\164\151\x6e\147\163"));
        add_action("\x64\157\x5f\155\x61\151\x6e\137\x73\145\x74\x74\151\x6e\x67\163\137\151\x6e\164\145\162\x6e\141\x6c", array($this, "\x64\x6f\x5f\151\156\x74\x65\162\156\141\154\137\163\x65\164\x74\x69\x6e\x67\x73"), 1, 10);
    }
    public function mo_oauth_schedule($kJ)
    {
        $kJ["\x65\x76\145\162\x79\137\156\x5f\x6d\151\156\165\x74\x65\163"] = array("\151\156\x74\x65\x72\x76\x61\154" => 60 * 60 * 24 * 7, "\x64\151\x73\x70\x6c\x61\x79" => __("\105\x76\145\x72\x79\x20\156\40\x4d\x69\156\165\x74\x65\163", "\x74\145\170\164\144\x6f\155\x61\x69\x6e"));
        return $kJ;
    }
    public function mo_oauth_update_license_expiry()
    {
        $this->every_seven_days_event_func();
    }
    public function every_seven_days_event_func()
    {
        global $UY;
        $vo = new Customer();
        $Df = $vo->check_customer_ln();
        $Df = json_decode($Df, true);
        if (!(is_multisite() && $UY->is_multisite_versi())) {
            goto K0r;
        }
        $UY->mo_oauth_client_update_option("\156\x6f\x4f\x66\x53\x75\142\x53\x69\164\145\163", intval($Df["\156\157\x4f\146\x53\x75\x62\x53\x69\x74\145\163"]));
        K0r:
        $this->mo_oauth_initiate_expiration();
        $this->mo_oauth_initiate_license_domain_check($vo);
    }
    public function mo_oauth_initiate_expiration()
    {
        global $UY;
        $rm = "\144\x69\x73\x61\x62\154\145\x64";
        $mn = new SignInSettingsSettings();
        $gL = $mn->get_config_option();
        if (class_exists("\x4d\x6f\x4f\141\165\x74\x68\103\x6c\x69\145\x6e\x74\x5c\114\151\143\145\156\163\x65\x4c\x69\142\x72\141\x72\171\x5c\115\x6f\x5f\114\151\x63\145\x6e\x73\x65\137\x53\145\x72\x76\151\x63\145")) {
            goto bx8;
        }
        MO_Oauth_Debug::mo_oauth_log("\123\x75\x62\x73\x63\162\x69\x70\164\x69\157\x6e\40\x4c\x69\142\162\x61\162\171\40\143\x6c\141\163\163\40\115\157\137\114\x69\143\145\x6e\163\145\x5f\123\x65\162\166\x69\143\145\x20\156\x6f\x74\x20\x66\x6f\x75\156\144");
        goto UGb;
        bx8:
        Mo_License_Service::refresh_license_expiry();
        if (!class_exists("\x4d\157\x4f\x61\165\164\150\103\x6c\151\x65\156\164\134\114\x69\x63\145\156\x73\x65\x4c\151\142\162\x61\162\x79\134\x55\x74\x69\154\163\x5c\115\157\137\114\x69\x63\145\156\x73\145\x5f\101\143\x74\x69\157\156\163\137\125\164\x69\154\151\x74\x79")) {
            goto sCo;
        }
        $gL->add_config("\155\157\x5f\x64\164\145\x5f\x64\x61\164\x61", $UY->mooauthencrypt(Mo_License_Actions_Utility::fetch_license_expiry_date()));
        $mn->save_config_option($gL);
        sCo:
        UGb:
    }
    public function mo_oauth_initiate_license_domain_check($vo)
    {
        global $UY;
        $Qj = $UY->mo_oauth_client_get_option("\155\157\x5f\157\x61\165\164\x68\x5f\154\x6b");
        $KA = $UY->mooauthdecrypt($Qj);
        $Df = json_decode($vo->XfskodsfhHJ($KA), true);
        if (isset($Df) && strcasecmp($Df["\163\164\141\x74\x75\163"], "\106\x41\x49\114\x45\104") === 0) {
            goto vHz;
        }
        if (isset($Df) && strcasecmp($Df["\x73\164\141\x74\165\163"], "\x53\x55\103\103\x45\x53\x53") === 0) {
            goto Oa_;
        }
        goto RSW;
        vHz:
        if (!(strcasecmp($Df["\x6d\x65\163\x73\141\147\x65"], "\103\157\144\x65\x20\150\x61\x73\40\105\x78\x70\151\162\x65\x64") === 0)) {
            goto M81;
        }
        $UY->mo_oauth_client_update_option("\155\157\137\x6f\x61\x75\164\x68\x5f\x6c\144", $UY->mooauthencrypt("\x66\141\x6c\x73\145"));
        M81:
        goto RSW;
        Oa_:
        $UY->mo_oauth_client_update_option("\155\x6f\137\157\141\x75\164\150\x5f\154\144", $UY->mooauthencrypt("\x74\162\x75\145"));
        RSW:
    }
    public function mo_oauth_client_standard_settings()
    {
        $GT = new CustomizationSettings();
        $mn = new SignInSettingsSettings();
        $Ho = new AppSettings();
        $GT->save_customization_settings();
        $Ho->save_app_settings();
        $mn->mo_oauth_save_settings();
    }
    public function do_internal_settings($post)
    {
        global $UY;
        if (!(isset($_POST["\x6d\157\137\157\x61\165\164\x68\x5f\x63\154\x69\145\156\164\x5f\x76\x65\162\x69\146\x79\x5f\154\151\143\x65\x6e\x73\145\x5f\156\x6f\156\x63\145"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\x6d\x6f\137\157\x61\165\x74\x68\137\143\154\x69\145\156\164\x5f\166\x65\162\x69\146\171\137\154\x69\143\x65\x6e\163\x65\x5f\156\157\156\x63\145"])), "\155\x6f\x5f\x6f\141\x75\x74\x68\137\143\154\x69\145\156\x74\x5f\166\145\x72\151\146\x79\x5f\x6c\x69\x63\x65\156\x73\x65") && isset($post[\MoOAuthConstants::OPTION]) && "\155\x6f\137\157\x61\165\x74\150\x5f\x63\x6c\151\x65\156\164\137\x76\x65\x72\151\x66\171\137\154\x69\x63\x65\156\x73\x65" === sanitize_text_field(wp_unslash($post[\MoOAuthConstants::OPTION])))) {
            goto RZd;
        }
        if (!current_user_can("\x61\144\x6d\x69\x6e\151\x73\x74\x72\x61\x74\157\x72")) {
            goto az0;
        }
        if (!(!isset($post["\155\x6f\137\157\141\165\x74\150\137\x63\154\x69\145\x6e\x74\137\154\151\143\x65\x6e\163\x65\x5f\153\x65\x79"]) || empty($post["\x6d\x6f\x5f\x6f\141\165\164\x68\x5f\143\154\151\x65\x6e\164\x5f\x6c\x69\x63\x65\x6e\x73\145\137\x6b\x65\171"]))) {
            goto p3W;
        }
        $UY->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\120\x6c\145\141\x73\x65\40\145\x6e\x74\145\162\x20\166\141\x6c\x69\144\40\154\x69\143\x65\156\163\x65\x20\153\x65\171\x2e");
        $this->mo_oauth_show_error_message();
        return;
        p3W:
        $KA = trim($post["\x6d\157\137\157\141\165\164\x68\x5f\143\154\151\x65\156\164\137\154\151\143\x65\x6e\163\x65\137\153\x65\x79"]);
        $vo = new Customer();
        $Df = json_decode($vo->check_customer_ln(), true);
        $Ec = false;
        if (!(isset($Df["\151\x73\115\x75\x6c\164\x69\123\151\x74\145\x50\154\165\147\151\x6e\x52\x65\161\x75\145\163\x74\x65\144"]) && boolval($Df["\x69\163\115\x75\x6c\x74\151\x53\x69\164\x65\120\x6c\x75\x67\151\x6e\x52\145\x71\x75\145\163\164\145\144"]) && is_multisite())) {
            goto IMT;
        }
        $Ec = boolval($Df["\x69\x73\115\x75\x6c\164\x69\123\x69\x74\145\120\154\165\147\x69\x6e\x52\145\x71\165\145\163\x74\x65\144"]);
        $UY->mo_oauth_client_update_option("\155\157\x5f\157\x61\165\x74\x68\x5f\151\x73\x4d\x75\154\x74\151\x53\x69\164\145\120\154\165\x67\151\x6e\122\x65\x71\165\145\163\164\x65\144", $Ec);
        $UY->mo_oauth_client_update_option("\x6e\x6f\x4f\x66\x53\x75\142\123\151\x74\145\163", intval($Df["\156\x6f\x4f\x66\123\165\x62\123\x69\x74\145\163"]));
        IMT:
        $NO = 0;
        if (!is_multisite()) {
            goto uSh;
        }
        if (!function_exists("\147\x65\x74\137\163\151\x74\x65\163")) {
            goto idQ;
        }
        $NO = count(get_sites(["\x6e\165\155\142\x65\162" => 1000])) - 1;
        idQ:
        uSh:
        if (!(is_multisite() && $Ec && ($Ec && (!array_key_exists("\156\157\117\146\123\165\142\x53\151\x74\145\x73", $Df) && $UY->is_multisite_versi())))) {
            goto Kt_;
        }
        $Ml = $UY->mo_oauth_client_get_option("\150\157\163\164\137\x6e\141\155\x65");
        $Ml .= "\x2f\155\157\x61\x73\57\154\x6f\x67\x69\156\77\162\x65\x64\x69\162\145\143\x74\x55\x72\x6c\x3d";
        $Ml .= $UY->mo_oauth_client_get_option("\x68\157\163\x74\137\x6e\x61\x6d\145");
        $Ml .= "\x2f\x6d\x6f\x61\x73\x2f\151\156\x69\164\151\x61\154\151\x7a\x65\160\x61\x79\155\145\x6e\164\77\162\145\x71\x75\x65\163\x74\x4f\162\x69\x67\151\x6e\x3d";
        $Ml .= "\x77\x70\x5f\x6f\141\x75\x74\x68\x5f\143\x6c\151\145\156\164\137" . strtolower($UY->get_versi_str()) . "\x5f\x70\154\141\x6e";
        $UY->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\131\157\x75\40\150\x61\166\145\40\x6e\x6f\164\x20\x75\x70\147\162\x61\x64\145\x64\x20\x74\157\40\164\x68\145\x20\143\x6f\162\162\145\143\164\40\x6c\x69\143\145\x6e\163\x65\40\x70\154\x61\x6e\x2e\x20\x45\x69\x74\x68\x65\162\x20\x79\x6f\x75\40\x68\141\166\x65\x20\160\x75\162\143\150\141\163\145\x64\40\x66\157\x72\40\x69\156\143\x6f\162\x72\x65\143\x74\40\156\157\x2e\40\157\x66\x20\x73\151\164\145\x73\x20\157\162\x20\x79\x6f\165\40\x68\x61\166\145\x20\x6e\x6f\x74\40\x73\145\x6c\x65\x63\164\x65\x64\x20\155\x75\154\x74\151\163\151\x74\145\40\x6f\160\164\x69\x6f\156\40\x77\x68\151\x6c\x65\x20\160\165\x72\x63\x68\x61\163\151\156\147\x2e\x20\x3c\141\40\x74\x61\162\147\145\x74\x3d\x22\x5f\x62\x6c\x61\156\153\42\x20\x68\x72\x65\x66\75\42" . $Ml . "\x22\x20\x3e\x43\154\151\143\153\x20\150\145\x72\145\74\x2f\141\76\40\x74\157\40\x75\160\147\162\x61\144\145\x20\164\x6f\40\x70\162\145\x6d\151\165\x6d\40\x76\145\x72\x73\151\157\156\56");
        $UY->mo_oauth_show_error_message();
        return;
        Kt_:
        if (strcasecmp($Df["\163\x74\x61\x74\x75\163"], "\x53\x55\x43\x43\105\x53\x53") === 0) {
            goto nWn;
        }
        $UY->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\x59\157\165\40\x68\141\x76\145\x6e\47\164\x20\x75\x70\147\162\x61\x64\145\x64\40\164\x6f\40\x74\150\x69\x73\40\160\x6c\141\x6e\x20\x79\x65\164\x2e");
        $UY->mo_oauth_show_error_message();
        goto bC3;
        nWn:
        $Df = json_decode($vo->XfskodsfhHJ($KA), true);
        if (isset($Df)) {
            goto GHs;
        }
        $UY->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\120\154\145\x61\163\x65\40\143\150\145\143\153\40\x69\x66\40\171\x6f\x75\40\x68\x61\166\145\40\x65\156\164\x65\162\x65\144\40\x61\x20\x76\141\154\151\x64\x20\154\151\x63\145\156\163\x65\x20\153\x65\x79");
        $UY->mo_oauth_show_error_message();
        goto FUQ;
        GHs:
        if (strcasecmp($Df["\x73\x74\x61\164\165\x73"], "\x53\125\x43\103\105\123\x53") === 0) {
            goto R17;
        }
        if (strcasecmp($Df["\163\x74\141\x74\165\163"], "\106\x41\x49\114\x45\104") === 0) {
            goto gLX;
        }
        $UY->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\x41\x6e\40\145\x72\x72\x6f\162\x20\157\x63\143\x75\x72\145\x64\40\x77\x68\x69\154\x65\40\x70\162\157\x63\145\163\x73\151\x6e\147\x20\171\x6f\165\162\x20\x72\145\x71\165\145\163\x74\x2e\x20\x50\154\145\x61\x73\x65\40\124\x72\171\x20\x61\x67\x61\x69\x6e\x2e");
        $UY->mo_oauth_show_error_message();
        goto ly7;
        R17:
        $UY->mo_oauth_client_update_option("\155\157\137\x6f\141\165\x74\150\137\x6c\x6b", $UY->mooauthencrypt($KA));
        $UY->mo_oauth_client_update_option("\155\157\137\157\141\x75\x74\150\x5f\x6c\x76", $UY->mooauthencrypt("\x74\162\x75\145"));
        $this->mo_oauth_initiate_expiration();
        $mI = $UY->get_app_list();
        if (!(!empty($mI) && is_array($mI))) {
            goto iua;
        }
        foreach ($mI as $aV => $OU) {
            if (is_array($OU) && !empty($OU)) {
                goto FDL;
            }
            if (boolval($OU->get_app_config("\x63\154\x69\145\156\x74\x5f\x63\x72\145\144\x73\137\145\156\x63\x72\x70\x79\x74\145\144"))) {
                goto L9Z;
            }
            $Pp = $OU->get_app_config("\x63\x6c\151\145\x6e\164\137\151\144");
            !empty($Pp) ? $OU->update_app_config("\143\154\151\145\x6e\164\137\151\144", $UY->mooauthencrypt($Pp)) : '';
            $by = $OU->get_app_config("\x63\x6c\x69\x65\156\164\137\x73\x65\x63\162\x65\164");
            !empty($by) ? $OU->update_app_config("\143\154\151\x65\156\x74\x5f\x73\x65\143\162\x65\164", $UY->mooauthencrypt($by)) : '';
            $OU->update_app_config("\143\x6c\x69\145\x6e\x74\x5f\x63\x72\x65\144\x73\x5f\x65\x6e\143\162\x70\171\x74\x65\144", true);
            L9Z:
            $r3[$aV] = $OU;
            goto Sfm;
            FDL:
            if (!(!isset($OU["\143\x6c\x69\x65\x6e\164\x5f\x69\x64"]) || empty($OU["\x63\x6c\x69\x65\x6e\164\137\151\144"]))) {
                goto jTq;
            }
            $OU["\143\154\x69\145\156\x74\x5f\x69\144"] = isset($OU["\x63\x6c\151\145\x6e\x74\151\x64"]) ? $OU["\x63\154\x69\145\156\164\151\144"] : '';
            jTq:
            if (!(!isset($OU["\x63\x6c\151\145\156\x74\137\x73\x65\143\x72\145\164"]) || empty($OU["\x63\154\x69\145\x6e\164\137\x73\x65\x63\162\145\164"]))) {
                goto q0f;
            }
            $OU["\x63\x6c\151\145\x6e\164\137\x73\x65\143\162\x65\x74"] = isset($OU["\x63\154\151\145\156\x74\163\145\x63\162\145\164"]) ? $OU["\143\x6c\x69\145\x6e\x74\x73\145\143\162\x65\x74"] : '';
            q0f:
            unset($OU["\x63\154\x69\x65\156\x74\x69\144"]);
            unset($OU["\143\x6c\151\145\156\164\x73\145\143\162\x65\164"]);
            if (!(!isset($OU["\x63\x6c\151\x65\156\x74\x5f\143\x72\145\x64\163\x5f\145\x6e\x63\162\x70\x79\x74\145\144"]) || !boolval($OU["\143\154\x69\145\156\164\137\143\x72\x65\144\163\x5f\145\156\x63\x72\x70\x79\x74\x65\x64"]))) {
                goto G3f;
            }
            isset($OU["\143\154\151\145\156\x74\137\x69\x64"]) ? $OU["\x63\154\x69\145\156\x74\x5f\x69\x64"] = $UY->mooauthencrypt($OU["\x63\x6c\x69\x65\156\164\137\x69\x64"]) : '';
            isset($OU["\143\154\151\x65\x6e\x74\x5f\x73\x65\x63\x72\x65\x74"]) ? $OU["\143\154\151\145\x6e\164\x5f\x73\145\x63\162\x65\x74"] = $UY->mooauthencrypt($OU["\143\x6c\x69\145\x6e\x74\137\163\145\143\162\145\x74"]) : '';
            $OU["\143\x6c\151\145\156\164\137\143\x72\145\144\163\x5f\145\x6e\x63\x72\x70\171\x74\145\x64"] = true;
            G3f:
            $pJ = new App();
            $pJ->migrate_app($OU, $aV);
            $r3[$aV] = $pJ;
            Sfm:
            G5Z:
        }
        wg9:
        iua:
        !empty($mI) ? $UY->mo_oauth_client_update_option("\155\157\137\x6f\141\165\x74\150\x5f\141\x70\160\x73\137\154\151\163\164", $r3) : '';
        $UY->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\x59\x6f\x75\x72\x20\154\x69\x63\x65\156\163\x65\40\151\163\x20\166\145\x72\x69\x66\151\x65\x64\x2e\x20\131\x6f\x75\x20\x63\141\x6e\x20\x6e\157\167\40\x73\x65\x74\165\x70\x20\164\150\x65\40\x70\154\165\147\x69\156\x2e");
        $UY->mo_oauth_show_success_message();
        goto ly7;
        gLX:
        if (strcasecmp($Df["\x6d\145\163\x73\x61\x67\145"], "\x43\157\x64\x65\x20\150\x61\x73\x20\x45\170\x70\x69\162\x65\x64") === 0) {
            goto wAs;
        }
        $UY->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\131\157\165\40\150\x61\x76\145\40\x65\156\x74\145\162\x65\x64\x20\141\156\x20\151\x6e\166\x61\154\151\x64\x20\154\x69\x63\145\156\163\145\x20\x6b\x65\171\56\x20\x50\154\145\141\x73\145\40\145\x6e\x74\x65\162\40\x61\40\x76\x61\154\151\x64\40\154\151\x63\145\156\163\145\40\153\145\x79\56");
        $UY->mo_oauth_show_error_message();
        goto Ju9;
        wAs:
        $UY->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\x4c\x69\143\145\x6e\x73\145\40\153\x65\171\40\171\x6f\x75\40\x68\x61\x76\145\40\145\x6e\164\x65\162\145\144\40\150\141\163\x20\141\154\x72\x65\x61\x64\171\40\142\145\x65\x6e\40\x75\163\145\144\56\x20\x50\154\x65\141\163\x65\40\x65\156\x74\x65\162\40\141\x20\153\145\171\x20\x77\x68\x69\x63\150\40\x68\x61\163\x20\156\x6f\x74\x20\x62\x65\145\x6e\x20\165\x73\145\x64\40\x62\145\146\x6f\162\145\x20\157\x6e\x20\141\156\171\x20\x6f\164\150\x65\162\40\x69\x6e\163\x74\x61\x6e\x63\x65\40\157\162\40\151\x66\40\x79\x6f\165\x20\150\141\x76\x65\40\145\x78\141\x75\163\x74\145\x64\40\141\x6c\154\40\x79\x6f\x75\x72\40\153\x65\x79\163\x20\164\150\145\x6e\x20\142\165\x79\x20\x6d\x6f\162\145\56");
        $UY->mo_oauth_show_error_message();
        Ju9:
        ly7:
        FUQ:
        bC3:
        az0:
        RZd:
        if (!(isset($_POST["\155\157\137\157\141\165\164\x68\x5f\x63\x68\141\x6e\x67\145\x5f\x6c\x69\x63\x65\x6e\163\145\137\156\x6f\156\x63\145"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\155\157\x5f\157\141\165\x74\x68\x5f\143\150\x61\x6e\x67\145\137\154\x69\143\145\156\163\x65\x5f\156\157\x6e\143\145"])), "\155\x6f\x5f\x6f\141\165\x74\x68\x5f\x63\150\141\x6e\147\x65\x5f\x6c\x69\143\x65\156\163\x65") && isset($_POST[\MoOAuthConstants::OPTION]) && "\x63\x68\x61\156\147\145\x5f\154\151\143\145\x6e\163\x65" === sanitize_text_field(wp_unslash($_POST[\MoOAuthConstants::OPTION])) || isset($_POST["\155\157\x5f\165\160\144\x61\x74\x65\137\154\151\143\145\156\143\145\x5f\x73\x74\x61\x74\x75\x73\x5f\x62\x75\x74\164\x6f\x6e"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\x6d\x6f\137\165\x70\144\x61\x74\145\137\x6c\x69\x63\x65\x6e\x63\x65\137\x73\164\141\164\165\x73\x5f\142\x75\164\164\157\x6e"])), "\x6d\157\137\157\141\165\x74\x68\x5f\165\x70\x64\x61\164\x65\137\154\151\x63\156\145\x73\145\x5f\163\164\x61\164\165\x73") && isset($_POST[\MoOAuthConstants::OPTION]) && "\165\160\144\x61\x74\x65\x5f\x6c\151\143\x65\x6e\163\145\x5f\163\164\141\x74\x75\x73" === sanitize_text_field(wp_unslash($_POST[\MoOAuthConstants::OPTION])))) {
            goto Dy4;
        }
        if (!current_user_can("\x61\144\155\x69\156\x69\163\x74\x72\141\x74\x6f\162")) {
            goto N2n;
        }
        $this->mo_oauth_update_license_expiry();
        return;
        N2n:
        Dy4:
        if (!(current_user_can("\x6d\x61\156\141\147\x65\x5f\157\160\x74\151\x6f\156\163") && !empty($_POST["\x6f\x70\164\x69\x6f\x6e"]) && Mo_License_Constants::DASHBOARD_WIDGET_REFRESH_ID === $_POST["\157\160\x74\x69\x6f\x6e"] && check_admin_referer(Mo_License_Constants::DASHBOARD_WIDGET_REFRESH_ID))) {
            goto S5z;
        }
        $this->mo_oauth_initiate_expiration();
        S5z:
    }
}
