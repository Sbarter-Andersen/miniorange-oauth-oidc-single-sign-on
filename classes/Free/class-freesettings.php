<?php


namespace MoOauthClient\Free;

use MoOauthClient\Settings;
use MoOauthClient\Free\CustomizationSettings;
use MoOauthClient\Free\RequestfordemoSettings;
use MoOauthClient\Free\AppSettings;
use MoOauthClient\Customer;
class FreeSettings
{
    private $common_settings;
    public function __construct()
    {
        $this->common_settings = new Settings();
        add_action("\141\144\x6d\151\x6e\x5f\151\x6e\151\164", array($this, "\155\x6f\137\157\141\165\x74\x68\137\x63\154\x69\145\156\x74\137\146\162\145\x65\x5f\163\x65\164\164\151\156\x67\163"));
        add_action("\141\x64\x6d\x69\x6e\x5f\x66\157\157\164\145\x72", array($this, "\155\x6f\137\157\x61\165\x74\150\137\x63\x6c\x69\x65\156\164\x5f\x66\x65\145\x64\142\x61\143\x6b\137\162\x65\161\x75\145\163\164"));
    }
    public function mo_oauth_client_free_settings()
    {
        global $UY;
        $GT = new CustomizationSettings();
        $wo = new RequestfordemoSettings();
        $GT->save_customization_settings();
        $wo->save_requestdemo_settings();
        $Ho = new AppSettings();
        $Ho->save_app_settings();
        if (!(isset($_POST["\x6d\157\137\x6f\x61\165\164\x68\137\144\157\x77\156\x6c\x6f\x61\144\x5f\x62\141\x63\x6b\x75\160\x5f\x6e\157\x6e\143\145"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\x6d\x6f\137\157\x61\165\164\x68\137\144\157\x77\156\154\157\141\144\x5f\x62\x61\x63\153\x75\160\137\156\x6f\156\143\145"])), "\155\x6f\137\157\x61\165\164\x68\137\144\x6f\167\x6e\154\157\141\144\x5f\142\141\x63\153\x75\x70") && isset($_POST["\157\x70\164\x69\157\156"]) && "\x6d\157\x5f\157\x61\x75\x74\150\x5f\x64\x6f\167\156\154\157\141\144\137\142\141\143\153\x75\x70" === sanitize_text_field(wp_unslash($_POST["\157\160\x74\151\x6f\156"])) && $UY->mo_oauth_aemoutcrahsaphtn() === "\x65\x6e\141\142\x6c\x65\144")) {
            goto HxV;
        }
        if (!current_user_can("\x6d\x61\x6e\141\x67\x65\x5f\x6f\x70\164\x69\x6f\x6e\163")) {
            goto EVx;
        }
        exit;
        EVx:
        HxV:
        if (!(isset($_POST["\x6d\157\x5f\157\141\165\164\x68\137\x63\154\151\145\156\x74\x5f\146\x65\145\144\x62\x61\143\153\137\156\157\x6e\143\145"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\x6d\157\137\157\x61\x75\x74\x68\137\143\154\151\x65\x6e\x74\x5f\x66\145\x65\x64\142\x61\x63\153\x5f\156\x6f\x6e\x63\145"])), "\x6d\x6f\x5f\x6f\x61\x75\x74\x68\137\143\x6c\x69\x65\156\164\x5f\146\x65\145\144\x62\141\143\153") && isset($_POST[\MoOAuthConstants::OPTION]) && "\155\x6f\137\x6f\x61\165\164\150\137\143\x6c\151\145\x6e\x74\x5f\x66\x65\x65\x64\x62\141\143\x6b" === sanitize_text_field(wp_unslash($_POST[\MoOAuthConstants::OPTION])))) {
            goto cBr;
        }
        if (!current_user_can("\155\x61\156\x61\x67\145\137\x6f\x70\164\x69\x6f\x6e\163")) {
            goto o5V;
        }
        $user = wp_get_current_user();
        $mp = "\120\x6c\x75\x67\151\x6e\40\x44\x65\141\x63\x74\151\x76\x61\164\145\144\x3a";
        $Yu = isset($_POST["\x64\145\141\x63\x74\x69\166\141\x74\145\137\x72\x65\x61\x73\157\x6e\137\162\x61\144\151\x6f"]) ? sanitize_text_field(wp_unslash($_POST["\x64\x65\141\x63\164\151\166\141\164\x65\x5f\162\x65\141\163\x6f\156\137\x72\141\x64\151\157"])) : false;
        $Q3 = isset($_POST["\161\165\145\162\x79\137\146\145\x65\144\142\x61\143\153"]) ? sanitize_text_field(wp_unslash($_POST["\161\165\145\x72\171\137\x66\145\x65\x64\x62\141\143\x6b"])) : false;
        if ($Yu) {
            goto KvE;
        }
        $UY->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\x50\154\145\141\x73\145\x20\x73\145\154\x65\x63\x74\x20\157\156\145\x20\157\x66\x20\x74\x68\x65\x20\x72\145\141\x73\x6f\x6e\163\x2e\40\111\146\40\x79\x6f\165\162\40\162\x65\x61\163\157\x6e\x20\x69\163\40\x6e\157\x74\40\x6d\x65\156\x74\x69\157\156\x65\144\x2c\x20\160\154\x65\141\163\x65\40\x73\x65\154\x65\x63\x74\x20\117\164\x68\x65\162\x2e");
        $UY->mo_oauth_show_error_message();
        KvE:
        $mp .= $Yu;
        if (!$Q3) {
            goto iDB;
        }
        $mp .= "\72" . $Q3;
        iDB:
        $sX = $UY->mo_oauth_client_get_option("\155\157\137\157\141\x75\x74\150\137\141\144\x6d\x69\156\137\145\155\x61\151\154");
        if (!empty($sX)) {
            goto J4T;
        }
        $sX = $user->user_email;
        J4T:
        $dC = $UY->mo_oauth_client_get_option("\x6d\x6f\137\x6f\141\x75\x74\x68\137\141\x64\155\x69\156\x5f\x70\150\x6f\x6e\x65");
        $V8 = new Customer();
        $Mx = json_decode($V8->mo_oauth_send_email_alert($sX, $dC, $mp), true);
        deactivate_plugins(MOC_DIR . "\x6d\157\x5f\157\141\165\164\x68\x5f\163\145\x74\x74\x69\156\147\163\x2e\160\150\160");
        $UY->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\124\150\x61\156\x6b\40\171\157\x75\40\146\x6f\x72\40\x74\150\145\40\x66\x65\145\144\x62\x61\143\x6b\56");
        $UY->mo_oauth_show_success_message();
        o5V:
        cBr:
        if (!(isset($_POST["\155\x6f\x5f\x6f\141\x75\164\x68\x5f\x63\154\151\x65\156\164\137\x73\153\151\x70\x5f\146\x65\145\x64\x62\141\x63\153\137\156\157\x6e\143\145"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\155\x6f\137\157\141\165\164\150\137\143\154\151\x65\156\164\x5f\163\153\x69\160\137\146\x65\145\144\x62\x61\x63\153\137\156\157\156\143\145"])), "\x6d\157\137\x6f\141\x75\x74\x68\137\143\154\151\x65\x6e\x74\x5f\163\x6b\x69\160\137\146\145\145\x64\x62\141\x63\x6b") && isset($_POST[\MoOAuthConstants::OPTION]) && "\x6d\157\x5f\157\141\x75\164\x68\137\143\x6c\x69\x65\156\x74\x5f\x73\153\151\x70\x5f\146\145\x65\144\x62\x61\143\153" === sanitize_text_field(wp_unslash($_POST[\MoOAuthConstants::OPTION])))) {
            goto j80;
        }
        if (!current_user_can("\x6d\x61\x6e\x61\x67\x65\137\157\160\x74\151\x6f\x6e\163")) {
            goto yx1;
        }
        deactivate_plugins(MOC_DIR . "\x6d\x6f\137\x6f\141\165\164\x68\x5f\163\145\164\x74\x69\156\x67\163\x2e\160\150\160");
        $UY->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\120\154\x75\147\x69\156\x20\104\x65\141\x63\x74\151\166\x61\x74\x65\x64\56");
        $UY->mo_oauth_show_success_message();
        yx1:
        j80:
    }
    public function mo_oauth_client_feedback_request()
    {
        $ep = new \MoOauthClient\Free\Feedback();
        $ep->show_form();
    }
}
