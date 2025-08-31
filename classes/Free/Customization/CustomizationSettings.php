<?php


namespace MoOauthClient\Free;

class CustomizationSettings
{
    public function save_customization_settings()
    {
        global $UY;
        $gL = $UY->get_plugin_config()->get_current_config();
        $JF = "\144\151\x73\141\x62\x6c\x65\144";
        $JF = $UY->mo_oauth_aemoutcrahsaphtn();
        if (!($JF == "\x64\151\x73\x61\142\x6c\145\x64")) {
            goto YHx;
        }
        if (!(isset($_POST["\155\x6f\x5f\x6f\x61\165\x74\x68\137\x61\x70\160\x5f\x63\x75\163\x74\157\155\x69\172\x61\x74\151\157\x6e\x5f\x6e\x6f\x6e\143\x65"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\155\x6f\137\x6f\x61\165\164\150\137\x61\x70\x70\137\143\165\163\164\157\155\x69\x7a\141\x74\x69\x6f\156\137\x6e\x6f\x6e\143\x65"])), "\155\x6f\137\157\x61\x75\x74\150\x5f\141\160\x70\x5f\143\165\x73\164\157\x6d\151\172\141\x74\x69\157\156") && isset($_POST[\MoOAuthConstants::OPTION]) && "\155\x6f\x5f\157\x61\165\164\150\x5f\141\160\x70\x5f\143\x75\163\164\157\x6d\x69\x7a\x61\x74\151\157\156" === sanitize_text_field(wp_unslash($_POST[\MoOAuthConstants::OPTION])))) {
            goto xtE;
        }
        if (!current_user_can("\141\144\x6d\x69\x6e\x69\x73\164\162\x61\164\157\x72")) {
            goto u0q;
        }
        isset($_POST["\x6d\157\137\157\141\165\164\150\137\x69\x63\157\x6e\137\x74\x68\x65\155\145"]) ? $UY->mo_oauth_client_update_option("\x6d\157\137\157\x61\x75\164\x68\137\x69\x63\157\156\137\164\x68\x65\x6d\x65", sanitize_text_field(wp_unslash($_POST["\x6d\157\x5f\157\x61\x75\164\150\x5f\x69\143\x6f\156\137\164\x68\x65\155\145"]))) : $UY->mo_oauth_client_update_option("\155\157\x5f\x6f\x61\165\164\150\137\x69\x63\x6f\156\137\164\x68\x65\155\x65", '');
        isset($_POST["\155\157\x5f\157\x61\165\x74\150\137\x69\x63\x6f\156\x5f\163\x68\141\160\x65"]) ? $UY->mo_oauth_client_update_option("\x6d\x6f\137\x6f\141\x75\x74\x68\137\151\x63\157\156\137\163\150\x61\160\145", sanitize_text_field(wp_unslash($_POST["\155\x6f\x5f\x6f\141\x75\x74\150\137\151\143\x6f\156\x5f\163\150\141\x70\x65"]))) : $UY->mo_oauth_client_update_option("\155\x6f\137\x6f\141\x75\164\150\x5f\x69\x63\157\156\137\163\150\141\160\x65", '');
        isset($_POST["\155\157\x5f\x6f\141\x75\x74\150\137\x69\143\x6f\156\x5f\x65\146\x66\145\143\164\x5f\163\x63\x61\x6c\145"]) ? $UY->mo_oauth_client_update_option("\155\x6f\x5f\x6f\141\165\164\150\x5f\x69\143\x6f\156\x5f\x65\146\x66\145\143\164\137\163\x63\x61\x6c\x65", sanitize_text_field(wp_unslash($_POST["\155\157\x5f\x6f\x61\165\164\x68\x5f\151\143\x6f\x6e\x5f\145\x66\x66\x65\x63\164\x5f\x73\x63\x61\154\x65"]))) : $UY->mo_oauth_client_update_option("\x6d\x6f\137\x6f\x61\x75\x74\x68\x5f\151\143\x6f\156\137\145\x66\x66\x65\x63\164\x5f\163\x63\141\154\x65", '');
        isset($_POST["\x6d\157\137\157\141\165\164\150\x5f\x69\143\157\x6e\137\145\146\x66\145\x63\x74\137\163\150\x61\144\157\167"]) ? $UY->mo_oauth_client_update_option("\x6d\x6f\x5f\x6f\x61\x75\164\150\137\151\143\157\156\x5f\145\x66\x66\x65\143\x74\x5f\163\x68\x61\x64\157\x77", sanitize_text_field(wp_unslash($_POST["\155\x6f\137\157\x61\165\x74\150\x5f\151\143\x6f\x6e\137\145\x66\x66\x65\143\x74\137\163\x68\x61\x64\x6f\167"]))) : $UY->mo_oauth_client_update_option("\x6d\x6f\137\157\141\x75\164\x68\x5f\151\143\x6f\156\137\145\x66\x66\145\143\x74\x5f\x73\x68\141\144\x6f\167", '');
        isset($_POST["\155\x6f\x5f\x6f\141\x75\x74\150\x5f\x69\x63\x6f\x6e\x5f\167\151\144\x74\x68"]) ? $UY->mo_oauth_client_update_option("\x6d\157\137\157\x61\165\164\x68\137\151\143\157\156\x5f\x77\x69\144\164\150", sanitize_text_field(wp_unslash($_POST["\x6d\x6f\137\157\x61\165\164\150\x5f\x69\x63\157\x6e\x5f\167\x69\144\164\150"]))) : $UY->mo_oauth_client_update_option("\x6d\x6f\x5f\157\141\x75\x74\x68\137\x69\143\157\x6e\x5f\167\x69\x64\164\x68", '');
        isset($_POST["\x6d\x6f\x5f\157\141\165\164\x68\137\151\143\157\156\137\150\x65\x69\147\x68\164"]) ? $UY->mo_oauth_client_update_option("\x6d\157\137\x6f\x61\165\x74\x68\x5f\x69\143\157\156\x5f\x68\x65\151\147\150\164", sanitize_text_field(wp_unslash($_POST["\155\x6f\x5f\x6f\x61\x75\164\x68\x5f\x69\143\157\156\137\x68\x65\x69\x67\150\164"]))) : $UY->mo_oauth_client_update_option("\155\x6f\x5f\157\x61\x75\x74\150\x5f\x69\x63\157\156\137\x68\145\151\147\150\164", '');
        isset($_POST["\155\x6f\137\157\141\x75\164\150\137\151\x63\157\156\x5f\143\157\x6c\157\x72"]) ? $UY->mo_oauth_client_update_option("\155\x6f\137\157\x61\x75\164\x68\x5f\x69\x63\157\x6e\x5f\143\157\154\x6f\x72", sanitize_text_field(wp_unslash($_POST["\x6d\x6f\137\x6f\141\x75\164\150\137\x69\143\157\156\x5f\143\157\154\x6f\x72"]))) : $UY->mo_oauth_client_update_option("\x6d\x6f\x5f\157\x61\x75\164\x68\x5f\151\x63\157\x6e\137\143\157\x6c\x6f\x72", '');
        isset($_POST["\155\x6f\x5f\157\x61\x75\164\x68\x5f\151\143\x6f\156\x5f\x63\165\163\164\x6f\x6d\137\x63\x6f\x6c\157\162"]) ? $UY->mo_oauth_client_update_option("\155\x6f\137\x6f\141\165\164\x68\x5f\x69\143\157\x6e\137\143\x75\163\164\157\155\137\143\157\154\157\x72", sanitize_text_field(wp_unslash($_POST["\x6d\157\x5f\x6f\141\x75\164\150\x5f\x69\x63\157\156\137\143\165\163\164\x6f\x6d\137\143\157\154\x6f\x72"]))) : $UY->mo_oauth_client_update_option("\x6d\157\137\x6f\x61\165\x74\150\137\151\143\x6f\156\137\x63\165\x73\x74\157\x6d\x5f\143\x6f\154\157\x72", '');
        isset($_POST["\155\x6f\137\x6f\x61\165\164\x68\137\x69\143\x6f\156\137\163\155\141\162\164\x5f\x63\157\154\157\162\137\x31"]) ? $UY->mo_oauth_client_update_option("\155\157\x5f\x6f\141\165\x74\x68\137\x69\x63\x6f\x6e\x5f\x73\x6d\x61\162\x74\137\143\157\154\157\x72\137\x31", sanitize_text_field(wp_unslash($_POST["\x6d\x6f\x5f\x6f\141\x75\164\x68\x5f\x69\143\x6f\x6e\x5f\x73\155\x61\162\164\137\x63\x6f\154\x6f\x72\137\x31"]))) : $UY->mo_oauth_client_update_option("\155\157\137\x6f\x61\165\x74\x68\137\151\143\157\x6e\137\163\155\x61\162\164\137\x63\x6f\154\x6f\x72\137\x31", '');
        isset($_POST["\155\x6f\137\157\x61\165\x74\150\137\x69\x63\157\x6e\x5f\x73\155\141\162\x74\x5f\x63\157\x6c\157\162\137\62"]) ? $UY->mo_oauth_client_update_option("\155\x6f\137\x6f\x61\x75\x74\x68\x5f\151\x63\x6f\156\137\x73\155\141\162\x74\x5f\x63\157\154\x6f\162\137\62", sanitize_text_field(wp_unslash($_POST["\x6d\x6f\x5f\x6f\141\165\164\x68\137\x69\143\x6f\x6e\x5f\163\155\141\162\164\x5f\143\x6f\x6c\157\x72\x5f\62"]))) : $UY->mo_oauth_client_update_option("\155\157\137\x6f\x61\x75\x74\x68\x5f\x69\143\x6f\156\137\163\155\141\x72\x74\x5f\143\x6f\154\157\162\x5f\x32", '');
        isset($_POST["\155\157\137\x6f\x61\165\164\150\x5f\x69\x63\x6f\x6e\137\x63\165\162\166\145"]) ? $UY->mo_oauth_client_update_option("\155\x6f\137\x6f\x61\165\x74\150\137\x69\x63\x6f\x6e\137\143\165\162\x76\x65", sanitize_text_field(wp_unslash($_POST["\155\157\x5f\157\x61\x75\x74\150\137\x69\143\x6f\156\137\x63\165\162\166\x65"]))) : $UY->mo_oauth_client_update_option("\155\x6f\137\157\x61\x75\164\150\137\151\x63\x6f\156\137\143\x75\162\166\x65", '');
        isset($_POST["\155\x6f\x5f\157\x61\x75\x74\x68\137\151\143\157\156\x5f\163\151\172\145"]) ? $UY->mo_oauth_client_update_option("\155\157\137\x6f\141\x75\164\x68\x5f\151\x63\x6f\156\137\163\151\172\145", sanitize_text_field(wp_unslash($_POST["\x6d\x6f\137\x6f\x61\165\x74\150\137\151\143\x6f\x6e\137\x73\151\x7a\145"]))) : $UY->mo_oauth_client_update_option("\155\157\137\x6f\141\165\164\x68\137\151\x63\157\156\137\x73\x69\172\x65", '');
        isset($_POST["\155\157\x5f\157\x61\x75\164\x68\x5f\x69\143\x6f\x6e\x5f\x6d\x61\162\x67\x69\156"]) ? $UY->mo_oauth_client_update_option("\x6d\157\137\157\141\165\x74\x68\137\151\x63\157\156\x5f\x6d\x61\162\147\x69\156", sanitize_text_field(wp_unslash($_POST["\x6d\157\x5f\157\x61\x75\164\150\x5f\x69\143\157\x6e\x5f\x6d\141\x72\147\x69\156"]))) : $UY->mo_oauth_client_update_option("\x6d\x6f\x5f\157\x61\x75\164\x68\x5f\151\x63\x6f\156\x5f\x6d\x61\x72\x67\x69\x6e", '');
        isset($_POST["\155\x6f\137\157\141\x75\x74\x68\137\x69\x63\x6f\x6e\x5f\143\x6f\x6e\146\x69\147\x75\x72\145\137\x63\163\163"]) ? $UY->mo_oauth_client_update_option("\155\x6f\137\157\141\165\x74\x68\137\x69\143\x6f\x6e\137\143\x6f\x6e\x66\x69\147\x75\x72\145\x5f\143\163\163", sanitize_text_field(wp_unslash($_POST["\155\x6f\x5f\157\141\x75\164\x68\137\x69\x63\x6f\156\x5f\x63\157\x6e\x66\x69\x67\x75\x72\145\x5f\143\163\163"]))) : $UY->mo_oauth_client_update_option("\155\x6f\137\x6f\x61\x75\x74\150\x5f\x69\x63\x6f\x6e\137\143\157\x6e\x66\x69\x67\x75\162\145\137\x63\163\163", '');
        isset($_POST["\155\157\137\x6f\141\165\x74\150\x5f\143\165\163\x74\x6f\x6d\137\x6c\x6f\147\157\x75\164\x5f\164\x65\x78\x74"]) ? $UY->mo_oauth_client_update_option("\155\157\x5f\x6f\141\165\x74\x68\137\x63\165\x73\x74\x6f\155\x5f\x6c\x6f\x67\x6f\x75\164\x5f\164\145\x78\x74", wp_unslash($_POST["\155\x6f\137\157\x61\165\x74\x68\x5f\x63\165\163\x74\x6f\x6d\x5f\x6c\157\147\157\x75\x74\137\x74\x65\170\x74"])) : $UY->mo_oauth_client_update_option("\x6d\x6f\x5f\157\141\x75\x74\150\137\x63\165\163\164\x6f\x6d\137\x6c\157\147\x6f\x75\x74\137\164\145\170\164", '');
        isset($_POST["\155\x6f\137\x6f\141\165\164\150\x5f\167\x69\x64\x67\145\164\x5f\x63\165\163\164\x6f\x6d\151\172\145\x5f\164\x65\170\164"]) ? $UY->mo_oauth_client_update_option("\155\x6f\x5f\x6f\x61\x75\x74\150\137\167\x69\144\147\x65\164\x5f\143\165\x73\164\x6f\155\151\x7a\145\x5f\x74\145\x78\x74", sanitize_text_field(wp_unslash($_POST["\155\157\137\157\141\x75\x74\x68\137\x77\x69\x64\x67\145\164\137\143\165\163\164\157\155\151\x7a\145\x5f\164\145\x78\x74"]))) : $UY->mo_oauth_client_update_option("\155\157\137\x6f\x61\x75\164\x68\x5f\167\151\x64\147\x65\164\137\143\x75\x73\164\x6f\x6d\x69\172\x65\137\x74\145\170\x74", '');
        $Yr = preg_replace("\x2f\x5c\156\x2b\x2f", "\12", trim(sanitize_text_field(wp_unslash($_POST["\155\157\137\x6f\x61\x75\x74\x68\x5f\151\x63\x6f\x6e\137\x63\x6f\156\x66\151\x67\x75\x72\145\x5f\143\x73\x73"]))));
        $mI = $UY->mo_oauth_client_get_option("\155\157\137\x6f\141\165\164\150\x5f\x61\x70\160\x73\x5f\154\x69\x73\164");
        $UX = (array) $UY->mo_oauth_client_get_option("\x6d\157\x5f\157\141\165\164\150\x5f\154\157\x67\151\156\137\x62\165\164\x74\157\156\x5f\x63\x75\x73\164\x6f\155\x69\x7a\145\137\144\151\163\x70\154\141\171\x5f\x74\145\x78\x74");
        foreach ($mI as $hr => $pJ) {
            $NM = '' !== $pJ->get_app_config("\x75\x6e\x69\161\x75\x65\x5f\141\160\x70\151\x64") ? $pJ->get_app_config("\x75\156\x69\x71\165\145\x5f\x61\x70\x70\151\x64") : $pJ->get_app_config("\141\x70\160\111\144");
            $NM = str_replace("\x20", "\137", $NM);
            $UX["\x6d\x6f\137\157\x61\x75\x74\x68\137\x6c\x6f\x67\151\156\137\142\x75\x74\164\x6f\156\x5f\143\165\x73\164\x6f\x6d\151\x7a\145\137\144\x69\x73\160\154\141\171\137\164\x65\x78\164\137" . $NM] = !empty($_POST["\155\x6f\137\x6f\x61\165\x74\x68\137\154\157\147\151\156\137\x62\x75\164\164\x6f\x6e\x5f\x63\x75\163\x74\x6f\x6d\x69\172\145\137\x64\x69\163\160\x6c\141\x79\137\164\x65\x78\164\137" . $NM]) ? sanitize_text_field(wp_unslash($_POST["\x6d\157\x5f\157\x61\165\164\150\x5f\154\157\147\x69\156\137\142\165\164\x74\157\156\x5f\143\x75\163\164\157\x6d\151\x7a\145\137\144\151\163\x70\154\x61\171\137\164\145\x78\x74\137" . $NM])) : '';
            x3p:
        }
        CS8:
        $UY->mo_oauth_client_update_option("\x6d\x6f\137\157\x61\165\x74\x68\137\x6c\x6f\147\x69\x6e\137\142\x75\x74\x74\x6f\x6e\137\x63\165\x73\x74\x6f\155\151\x7a\x65\137\x64\151\163\x70\154\x61\171\137\164\145\x78\164", $UX);
        $UY->mo_oauth_client_update_option("\155\157\x5f\143\x75\x73\x74\157\x6d\x5f\x68\164\155\154\137\x77\x69\x74\x68\137\x6c\157\x67\157\165\x74\x5f\154\151\x6e\x6b", isset($_POST["\x6d\157\x5f\x63\165\163\x74\x6f\155\x5f\150\x74\155\x6c\137\x77\x69\164\150\x5f\154\x6f\x67\157\165\164\x5f\x6c\x69\x6e\153"]) ? sanitize_text_field(wp_unslash($_POST["\155\x6f\137\143\165\163\164\x6f\155\x5f\150\164\x6d\154\137\x77\151\164\150\x5f\x6c\x6f\x67\x6f\x75\x74\x5f\x6c\x69\x6e\153"])) : "\146\x61\x6c\x73\x65");
        $UY->mo_oauth_client_update_option("\155\157\137\141\x70\160\x6c\x79\137\x63\165\x73\x74\x6f\x6d\x69\x7a\145\x64\x5f\x73\x65\x74\164\x69\x6e\x67\137\x6f\156\x5f\167\160\x5f\141\x64\155\x69\156", isset($_POST["\155\157\137\x61\x70\160\x6c\171\x5f\143\x75\163\x74\157\155\151\x7a\x65\x64\137\163\x65\164\164\151\x6e\x67\x5f\157\x6e\x5f\x77\160\137\141\x64\155\x69\156"]) ? sanitize_text_field(wp_unslash($_POST["\x6d\157\x5f\141\x70\x70\154\171\x5f\x63\165\x73\x74\x6f\x6d\151\172\x65\144\x5f\x73\145\x74\164\x69\x6e\x67\137\x6f\x6e\x5f\x77\x70\x5f\141\x64\155\x69\x6e"])) : false);
        $UY->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\x59\x6f\x75\x72\x20\x73\145\164\x74\x69\x6e\x67\163\40\167\145\162\145\40\x73\x61\166\145\x64");
        $UY->mo_oauth_show_success_message();
        u0q:
        xtE:
        YHx:
    }
    public function set_default_customize_value()
    {
        global $UY;
        $UY->mo_oauth_client_update_option("\x6d\x6f\137\157\x61\165\164\x68\137\151\x63\x6f\156\137\x74\x68\145\x6d\x65", "\160\162\145\166\151\x6f\x75\x73");
        $UY->mo_oauth_client_update_option("\x6d\157\137\157\141\165\164\150\137\x69\x63\x6f\x6e\x5f\x73\x68\141\x70\x65", "\154\x6f\x6e\x67\142\165\164\164\157\156");
        $UY->mo_oauth_client_update_option("\x6d\x6f\137\157\x61\165\164\150\x5f\x69\x63\157\156\137\145\x66\x66\145\143\x74\x5f\x73\143\x61\154\x65", '');
        $UY->mo_oauth_client_update_option("\155\157\x5f\157\141\x75\x74\150\x5f\x69\143\157\156\x5f\x65\146\146\145\x63\164\x5f\x73\x68\x61\x64\x6f\x77", '');
        if ($UY->mo_oauth_client_get_option("\155\x6f\137\157\141\165\x74\x68\x5f\151\143\x6f\156\x5f\x77\151\x64\164\x68")) {
            goto pLF;
        }
        $UY->mo_oauth_client_update_option("\x6d\x6f\x5f\x6f\141\165\x74\150\137\x69\x63\x6f\x6e\x5f\x77\x69\x64\x74\x68", "\x32\67\x30");
        pLF:
        if (!$UY->mo_oauth_client_get_option("\155\x6f\137\157\x61\165\x74\x68\137\x69\x63\x6f\x6e\137\x68\145\x69\x67\x68\164")) {
            goto O4M;
        }
        $k5 = $UY->mo_oauth_client_get_option("\155\157\x5f\157\x61\165\164\x68\x5f\162\145\143\x74\x69\146\x79\137\x69\143\157\156\137\x68\x65\151\x67\150\164\x5f\146\x6c\x61\x67");
        if (!($k5 == false)) {
            goto kv_;
        }
        $rl = $UY->mo_oauth_client_get_option("\x6d\x6f\137\157\x61\x75\164\x68\137\151\x63\157\156\137\x68\x65\x69\147\x68\164");
        $rl = (int) $rl;
        $rl = $rl * 2;
        $rl = (string) $rl;
        $UY->mo_oauth_client_update_option("\x6d\x6f\137\x6f\141\165\164\150\x5f\151\x63\x6f\156\x5f\x68\x65\151\x67\x68\x74", $rl);
        $UY->mo_oauth_client_update_option("\155\157\137\x6f\x61\x75\x74\x68\x5f\162\x65\x63\x74\151\x66\171\137\x69\x63\157\156\137\150\x65\x69\147\x68\x74\x5f\x66\154\141\x67", True);
        kv_:
        goto eg0;
        O4M:
        $UY->mo_oauth_client_update_option("\155\x6f\137\x6f\x61\165\164\x68\x5f\x69\143\157\156\137\150\145\x69\147\x68\x74", "\63\x30");
        $UY->mo_oauth_client_update_option("\155\x6f\x5f\157\x61\165\x74\150\137\162\x65\x63\164\151\x66\171\x5f\151\x63\157\156\x5f\x68\145\x69\147\150\x74\x5f\146\x6c\141\x67", True);
        eg0:
        $UY->mo_oauth_client_update_option("\155\157\x5f\157\x61\165\x74\150\x5f\151\143\157\x6e\137\x63\157\154\157\x72", "\43\x30\x30\60\x30\60\x30");
        $UY->mo_oauth_client_update_option("\x6d\x6f\x5f\157\x61\165\164\x68\137\151\x63\x6f\156\137\x63\x75\x73\164\157\x6d\x5f\x63\157\154\157\x72", "\43\60\60\70\145\143\x32");
        $UY->mo_oauth_client_update_option("\155\157\137\x6f\141\165\164\x68\x5f\151\143\157\x6e\x5f\x73\155\x61\x72\164\x5f\x63\157\x6c\x6f\x72\x5f\61", "\43\106\x46\x31\x46\64\x42");
        $UY->mo_oauth_client_update_option("\x6d\157\x5f\157\141\x75\164\x68\x5f\x69\x63\157\x6e\137\x73\x6d\141\x72\x74\x5f\143\x6f\x6c\157\x72\137\x32", "\43\62\60\x30\x38\106\x46");
        $UY->mo_oauth_client_update_option("\x6d\157\x5f\x6f\x61\x75\x74\x68\137\x69\x63\x6f\156\137\x63\165\162\166\x65", "\64");
        $UY->mo_oauth_client_update_option("\155\x6f\137\157\141\x75\x74\150\137\x69\143\x6f\156\x5f\163\x69\x7a\x65", "\63\x30");
        if ($UY->mo_oauth_client_get_option("\155\x6f\137\157\x61\165\164\x68\137\x69\143\x6f\x6e\x5f\x6d\x61\162\147\x69\x6e")) {
            goto je7;
        }
        $UY->mo_oauth_client_update_option("\x6d\x6f\x5f\157\x61\x75\164\150\x5f\151\x63\157\x6e\x5f\x6d\x61\162\x67\x69\x6e", "\64");
        je7:
    }
    public function mo_oauth_custom_icons_intiater()
    {
        global $UY;
        $Tl = $UY->mo_oauth_client_get_option("\x6d\157\137\157\141\165\164\x68\137\151\x63\157\x6e\137\x74\150\x65\x6d\145");
        $nk = $UY->mo_oauth_client_get_option("\x6d\157\137\157\141\165\164\150\x5f\x69\x63\157\x6e\x5f\163\x68\141\x70\145");
        if (!((!$Tl || empty($Tl)) && (!$nk || empty($nk)))) {
            goto jiN;
        }
        $Nb = $this->set_default_customize_value();
        jiN:
    }
}
