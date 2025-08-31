<?php


namespace MoOauthClient\Standard;

use MoOauthClient\App;
use MoOauthClient\Free\AppSettings as FreeAppSettings;
class AppSettings extends FreeAppSettings
{
    public function __construct()
    {
        parent::__construct();
        add_action("\x6d\x6f\137\x6f\141\165\164\x68\137\x63\154\151\x65\156\164\137\163\141\166\x65\137\x61\160\160\137\x73\145\x74\x74\151\x6e\147\x73\x5f\151\156\164\x65\162\156\141\x6c", array($this, "\163\141\x76\x65\x5f\162\157\x6c\145\x5f\x6d\141\x70\160\151\x6e\x67"));
    }
    public function change_app_settings($post, $kF)
    {
        $kF = parent::change_app_settings($post, $kF);
        $kF["\144\151\x73\160\x6c\x61\x79\x61\x70\x70\156\141\x6d\145"] = isset($post["\155\x6f\x5f\x6f\141\165\164\x68\137\x64\x69\x73\160\x6c\141\x79\x5f\x61\x70\x70\137\156\x61\x6d\145"]) ? trim(stripslashes($post["\x6d\x6f\x5f\x6f\141\165\164\x68\137\x64\x69\x73\x70\154\141\171\137\x61\x70\160\137\x6e\x61\x6d\x65"])) : '';
        return $kF;
    }
    public function change_attribute_mapping($post, $kF)
    {
        $kF = parent::change_attribute_mapping($post, $kF);
        $kF["\x65\x6d\x61\151\x6c\137\x61\x74\x74\162"] = isset($post["\155\157\137\x6f\x61\x75\164\150\137\145\x6d\x61\x69\154\137\x61\x74\x74\x72"]) ? trim(stripslashes($post["\155\157\137\x6f\141\x75\164\x68\x5f\x65\x6d\x61\x69\x6c\137\141\x74\x74\x72"])) : '';
        $kF["\146\151\x72\163\x74\x6e\x61\x6d\x65\137\x61\x74\164\162"] = isset($post["\x6d\157\x5f\157\x61\165\164\x68\x5f\x66\151\x72\163\164\x6e\141\x6d\145\x5f\x61\x74\x74\162"]) ? trim(stripslashes($post["\x6d\x6f\137\x6f\141\x75\x74\x68\137\146\151\x72\163\x74\x6e\141\155\x65\x5f\x61\x74\164\x72"])) : '';
        $kF["\154\x61\x73\x74\156\x61\155\145\x5f\141\x74\164\x72"] = isset($post["\x6d\x6f\137\157\x61\165\164\x68\x5f\x6c\141\163\x74\x6e\x61\155\x65\137\141\164\x74\162"]) ? trim(stripslashes($post["\155\157\137\157\141\165\x74\150\x5f\154\x61\163\x74\x6e\x61\155\145\137\141\164\164\x72"])) : '';
        $kF["\145\156\141\142\154\x65\137\162\157\154\x65\137\155\141\x70\160\x69\x6e\x67"] = isset($post["\x65\x6e\x61\x62\154\145\137\162\157\x6c\145\137\x6d\141\160\x70\x69\x6e\x67"]) ? trim(stripslashes($post["\x65\x6e\141\x62\x6c\x65\137\162\x6f\154\145\x5f\x6d\x61\x70\x70\151\156\147"])) : false;
        $kF["\141\154\154\x6f\x77\137\x64\165\160\x6c\151\143\x61\x74\145\137\145\x6d\x61\151\154\x73"] = isset($post["\x61\154\154\x6f\167\137\144\165\x70\x6c\x69\143\x61\164\145\x5f\145\x6d\x61\x69\154\163"]) ? trim(stripslashes($post["\x65\156\141\142\154\x65\x5f\162\x6f\154\x65\x5f\155\x61\x70\x70\151\156\x67"])) : false;
        $kF["\x64\151\163\160\x6c\x61\x79\137\141\x74\164\162"] = isset($post["\x6f\141\x75\164\150\x5f\143\x6c\151\x65\x6e\164\x5f\141\155\x5f\144\151\x73\x70\x6c\141\x79\x5f\156\x61\155\x65"]) ? trim(stripslashes($post["\x6f\141\x75\x74\150\x5f\x63\x6c\x69\x65\156\x74\137\141\155\137\x64\151\x73\x70\154\141\171\137\x6e\141\155\145"])) : '';
        return $kF;
    }
    public function save_role_mapping()
    {
        global $UY;
        $gL = $UY->get_plugin_config()->get_current_config();
        $JF = "\x64\x69\x73\141\x62\x6c\145\144";
        $JF = $UY->mo_oauth_aemoutcrahsaphtn();
        if (!($JF == "\x64\151\x73\141\x62\x6c\145\144")) {
            goto Avs;
        }
        if (!(isset($_POST["\155\x6f\x5f\157\141\165\164\x68\x5f\143\x6c\x69\145\156\x74\x5f\163\x61\166\145\137\162\x6f\154\145\137\155\x61\160\160\x69\156\147\137\x6e\157\156\143\x65"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\155\157\137\157\x61\165\x74\150\x5f\x63\x6c\x69\145\156\164\137\163\141\166\145\137\162\157\x6c\145\x5f\x6d\x61\160\x70\x69\x6e\147\x5f\x6e\x6f\x6e\x63\x65"])), "\155\157\137\x6f\x61\165\x74\x68\137\143\154\x69\145\156\164\x5f\x73\141\x76\x65\x5f\x72\157\154\145\x5f\155\x61\x70\x70\151\x6e\147") && isset($_POST[\MoOAuthConstants::OPTION]) && "\x6d\x6f\x5f\157\141\x75\x74\150\137\143\154\151\x65\156\x74\x5f\163\x61\166\145\x5f\162\x6f\154\145\137\x6d\x61\160\x70\151\x6e\147" === sanitize_text_field(wp_unslash($_POST[\MoOAuthConstants::OPTION])))) {
            goto o9f;
        }
        if (!current_user_can("\x61\144\x6d\x69\156\x69\x73\x74\x72\x61\164\x6f\162")) {
            goto pHh;
        }
        $aV = sanitize_text_field(wp_unslash(isset($_POST[\MoOAuthConstants::POST_APP_NAME]) ? $_POST[\MoOAuthConstants::POST_APP_NAME] : ''));
        $pJ = $UY->get_app_by_name($aV);
        $k0 = $pJ->get_app_config('', false);
        $k0["\137\155\141\160\x70\151\x6e\147\137\x76\141\154\x75\145\x5f\144\x65\x66\x61\x75\154\x74"] = isset($_POST["\155\x61\160\x70\x69\x6e\x67\x5f\x76\x61\154\165\x65\137\144\145\x66\141\x75\154\164"]) ? sanitize_text_field(wp_unslash($_POST["\x6d\141\x70\160\x69\156\147\x5f\x76\141\154\165\x65\x5f\144\x65\x66\141\x75\154\164"])) : false;
        $k0["\x6b\145\145\x70\137\x65\170\151\163\164\x69\156\147\x5f\x75\x73\x65\x72\x5f\162\x6f\x6c\145\163"] = isset($_POST["\153\145\145\160\137\145\170\151\163\x74\151\x6e\147\x5f\165\x73\145\x72\x5f\x72\157\154\x65\163"]) ? sanitize_text_field(wp_unslash($_POST["\153\x65\145\x70\137\x65\170\151\163\x74\151\x6e\147\x5f\x75\x73\x65\x72\x5f\162\157\x6c\145\x73"])) : 0;
        $mj = $UY->set_app_by_name($aV, $k0);
        pHh:
        o9f:
        Avs:
    }
}
