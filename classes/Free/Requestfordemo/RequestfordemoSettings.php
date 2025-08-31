<?php


namespace MoOauthClient\Free;

use MoOauthClient\Customer;
class RequestfordemoSettings
{
    public function save_requestdemo_settings()
    {
        global $UY;
        if (!(isset($_POST["\x6d\x6f\137\157\x61\165\164\150\137\x61\160\160\137\x72\145\x71\x75\145\x73\x74\x64\x65\155\157\137\x6e\157\x6e\x63\x65"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\155\x6f\x5f\x6f\x61\x75\164\150\137\141\x70\160\x5f\x72\x65\161\x75\x65\163\164\144\x65\x6d\157\x5f\x6e\x6f\x6e\143\145"])), "\155\157\x5f\157\141\x75\x74\150\x5f\x61\160\160\137\162\145\161\165\x65\163\164\x64\145\155\x6f") && isset($_POST[\MoOAuthConstants::OPTION]) && "\155\x6f\x5f\x6f\x61\x75\x74\x68\137\141\x70\160\x5f\162\x65\161\x75\x65\163\164\x64\145\155\157" === sanitize_text_field(wp_unslash($_POST[\MoOAuthConstants::OPTION])))) {
            goto hJK;
        }
        if (!current_user_can("\x61\x64\155\x69\156\x69\x73\164\162\141\164\157\162")) {
            goto a5n;
        }
        $sX = isset($_POST["\155\x6f\137\157\x61\x75\164\150\x5f\143\x6c\x69\x65\156\x74\x5f\144\145\x6d\x6f\137\145\155\141\151\154"]) ? sanitize_email(wp_unslash($_POST["\155\157\x5f\157\141\165\164\x68\137\143\154\x69\145\x6e\x74\x5f\144\145\x6d\x6f\137\x65\155\141\151\x6c"])) : '';
        $Vg = isset($_POST["\x6d\x6f\x5f\157\x61\165\x74\x68\137\x63\154\x69\145\156\164\137\x64\x65\155\x6f\137\160\x6c\x61\156"]) ? sanitize_text_field(wp_unslash($_POST["\155\x6f\x5f\x6f\141\165\164\x68\x5f\x63\x6c\151\145\156\x74\x5f\x64\x65\x6d\157\137\x70\154\141\156"])) : '';
        $UB = isset($_POST["\155\157\137\157\141\165\164\x68\x5f\143\x6c\x69\x65\x6e\x74\x5f\x64\145\x6d\x6f\137\x64\x65\x73\143\x72\151\x70\164\x69\x6f\x6e"]) ? sanitize_text_field(wp_unslash($_POST["\x6d\157\x5f\x6f\141\165\x74\150\x5f\143\x6c\x69\x65\x6e\164\137\x64\x65\155\x6f\x5f\144\x65\x73\x63\162\151\x70\164\x69\157\156"])) : '';
        $vo = new Customer();
        if ($UY->mo_oauth_check_empty_or_null($sX) || $UY->mo_oauth_check_empty_or_null($Vg)) {
            goto YV5;
        }
        $VW = json_decode($vo->mo_oauth_send_demo_alert($sX, $Vg, $UB, "\127\x50\x20\x4f\x41\165\164\x68\x20\123\x69\156\147\154\145\x20\x53\151\147\156\40\x4f\x6e\40\104\x65\155\x6f\40\122\x65\x71\165\x65\163\164\40\x2d\40" . $sX), true);
        $UY->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\124\x68\141\156\x6b\163\40\146\x6f\x72\40\x67\x65\164\164\x69\x6e\x67\40\151\156\x20\164\x6f\165\143\150\x21\x20\x57\x65\40\x73\x68\141\154\x6c\x20\147\145\164\40\x62\141\143\153\40\x74\157\x20\171\x6f\165\x20\x73\x68\x6f\x72\164\154\x79\56");
        $UY->mo_oauth_show_success_message();
        goto EKZ;
        YV5:
        $UY->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\x50\x6c\145\141\163\x65\40\146\151\154\154\x20\x75\160\40\105\155\x61\x69\154\40\146\151\x65\154\x64\40\164\157\40\163\x75\x62\x6d\151\x74\40\x79\x6f\165\162\40\x71\x75\145\162\x79\x2e");
        $UY->mo_oauth_show_success_message();
        EKZ:
        a5n:
        hJK:
    }
}
