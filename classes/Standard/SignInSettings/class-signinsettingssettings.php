<?php


namespace MoOauthClient\Standard;

use MoOauthClient\Config;
class SignInSettingsSettings
{
    private $plugin_config;
    public function __construct()
    {
        $uQ = $this->get_config_option();
        if ($uQ && isset($uQ)) {
            goto BPv;
        }
        $this->plugin_config = new Config();
        $this->save_config_option($this->plugin_config);
        goto s9N;
        BPv:
        $this->save_config_option($uQ);
        $this->plugin_config = $uQ;
        s9N:
    }
    public function save_config_option($gL = array())
    {
        global $UY;
        if (!(isset($gL) && !empty($gL))) {
            goto XY0;
        }
        return $UY->mo_oauth_client_update_option("\x6d\157\137\x6f\x61\x75\x74\x68\137\143\x6c\x69\x65\x6e\164\137\x63\x6f\x6e\x66\151\x67", $gL);
        XY0:
        return false;
    }
    public function get_config_option()
    {
        global $UY;
        return $UY->mo_oauth_client_get_option("\x6d\x6f\137\157\141\165\x74\x68\137\x63\x6c\151\x65\x6e\x74\137\x63\157\x6e\146\151\x67");
    }
    public function get_sane_config()
    {
        $gL = $this->plugin_config;
        if ($gL && isset($gL)) {
            goto K5U;
        }
        $gL = $this->get_config_option();
        K5U:
        if (!(!$gL || !isset($gL))) {
            goto QQ3;
        }
        $gL = new Config();
        QQ3:
        return $gL;
    }
    public function mo_oauth_save_settings()
    {
        global $UY;
        $gL = $UY->get_plugin_config()->get_current_config();
        $JF = "\144\151\163\x61\x62\x6c\x65\144";
        $JF = $UY->mo_oauth_aemoutcrahsaphtn();
        if (!($JF == "\x64\x69\x73\x61\x62\154\145\144")) {
            goto IGo;
        }
        $gL = $this->get_sane_config();
        if (!(isset($_POST["\155\x6f\x5f\163\151\x67\156\151\156\163\145\164\x74\151\156\147\x73\x5f\156\157\x6e\143\x65"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\155\157\137\163\151\x67\x6e\151\x6e\163\145\164\x74\x69\x6e\x67\x73\137\156\x6f\x6e\x63\145"])), "\155\157\x5f\157\141\x75\164\x68\137\143\154\151\x65\x6e\x74\x5f\163\151\147\x6e\137\x69\x6e\137\163\x65\164\164\151\156\147\163") && (isset($_POST[\MoOAuthConstants::OPTION]) && "\x6d\157\137\x6f\x61\x75\164\x68\137\x63\x6c\x69\x65\x6e\x74\137\x61\144\166\141\x6e\143\x65\x64\x5f\163\x65\164\x74\x69\x6e\147\163" === sanitize_text_field(wp_unslash($_POST[\MoOAuthConstants::OPTION]))))) {
            goto jMm;
        }
        if (!current_user_can("\141\144\155\x69\x6e\x69\x73\x74\162\x61\164\x6f\162")) {
            goto XQ3;
        }
        $gL = $this->change_current_config($_POST, $gL);
        $gL->save_settings($gL->get_current_config());
        $this->save_config_option($gL);
        XQ3:
        jMm:
        IGo:
    }
    public function change_current_config($post, $gL)
    {
        $gL->add_config("\141\x66\x74\145\x72\x5f\154\x6f\x67\151\156\x5f\165\162\x6c", isset($post["\143\x75\163\x74\157\x6d\x5f\141\146\164\x65\x72\137\x6c\157\x67\151\x6e\x5f\x75\x72\x6c"]) ? sanitize_text_field(wp_unslash($post["\x63\x75\163\x74\x6f\155\137\x61\146\x74\x65\162\x5f\x6c\157\x67\151\x6e\x5f\165\162\x6c"])) : '');
        $gL->add_config("\141\x66\x74\x65\162\137\x6c\157\x67\x6f\x75\x74\137\x75\x72\x6c", isset($post["\143\x75\x73\x74\x6f\155\137\x61\x66\164\x65\x72\137\154\x6f\x67\157\165\x74\x5f\165\x72\x6c"]) ? sanitize_text_field(wp_unslash($post["\143\x75\163\x74\157\x6d\x5f\x61\146\x74\145\162\x5f\154\x6f\x67\x6f\165\164\137\165\162\x6c"])) : '');
        $gL->add_config("\x6e\145\167\x5f\162\145\x67\151\163\164\x65\162\x5f\x75\x73\x65\x72\137\x75\162\154", isset($post["\x63\165\x73\164\157\155\x5f\162\145\x64\151\162\x65\143\164\x5f\x66\x6f\162\x5f\x6e\145\x77\137\x72\x65\147\151\163\164\x72\141\x74\151\x6f\x6e\x5f\165\163\145\x72"]) ? sanitize_text_field(wp_unslash($post["\143\x75\x73\164\x6f\155\x5f\162\x65\144\x69\x72\x65\143\x74\x5f\x66\157\x72\x5f\x6e\x65\167\137\162\145\x67\151\x73\x74\162\x61\x74\x69\x6f\156\x5f\165\x73\x65\x72"])) : '');
        $gL->add_config("\x70\x6f\160\165\160\x5f\154\x6f\x67\151\156", isset($post["\160\x6f\x70\x75\160\137\x6c\157\x67\151\x6e"]) ? sanitize_text_field(wp_unslash($post["\x70\x6f\160\165\160\137\x6c\157\147\x69\x6e"])) : 0);
        $gL->add_config("\x63\x75\x73\164\157\155\137\167\151\x64\164\150", isset($post["\x63\x75\x73\164\157\x6d\x5f\167\x69\144\x74\x68"]) ? sanitize_text_field(wp_unslash($post["\x63\x75\163\164\x6f\x6d\137\x77\x69\x64\x74\150"])) : 0);
        $gL->add_config("\143\165\163\x74\157\x6d\x5f\x68\x65\151\147\150\x74", isset($post["\143\165\163\x74\157\x6d\x5f\150\x65\x69\x67\x68\x74"]) ? sanitize_text_field(wp_unslash($post["\x63\x75\163\164\x6f\x6d\x5f\150\145\151\x67\150\164"])) : 0);
        $gL->add_config("\x61\165\x74\x6f\137\162\145\147\151\x73\164\x65\x72", isset($post["\141\165\164\157\137\162\x65\147\151\x73\x74\x65\162"]) ? sanitize_text_field(wp_unslash($post["\141\x75\x74\157\137\162\x65\x67\x69\x73\x74\145\x72"])) : 0);
        $gL->add_config("\143\157\156\146\151\162\x6d\137\154\157\x67\157\x75\x74", isset($post["\143\157\156\146\x69\x72\155\137\154\x6f\147\157\x75\x74"]) ? sanitize_text_field(wp_unslash($post["\x63\x6f\x6e\x66\151\162\x6d\x5f\x6c\157\147\x6f\x75\x74"])) : 0);
        $gL->add_config("\x77\150\x69\164\145\154\x69\x73\164\x5f\x72\145\x64\151\x72\145\x63\164\x5f\165\162\154", isset($post["\x77\x68\151\164\145\x6c\x69\x73\x74\x5f\x72\145\144\151\x72\x65\x63\x74\137\x75\x72\154"]) ? sanitize_text_field(wp_unslash($post["\167\x68\x69\164\145\154\151\x73\164\x5f\162\x65\144\x69\x72\145\x63\164\x5f\165\x72\x6c"])) : '');
        $gL->add_config("\167\150\x69\164\x65\x6c\151\163\x74\x5f\x72\x65\x64\151\x72\x65\x63\164\x5f\165\x72\154\163", isset($post["\167\x68\x69\x74\145\x6c\151\x73\x74\137\x72\x65\x64\151\162\145\143\164\137\165\x72\154\163"]) ? sanitize_text_field(wp_unslash($post["\167\x68\x69\164\x65\154\x69\163\x74\x5f\x72\x65\x64\x69\x72\x65\143\x74\137\x75\162\x6c\x73"])) : '');
        $gL->add_config("\142\x61\143\153\144\157\x6f\x72\137\166\x61\x6c\x75\x65", isset($post["\x6d\x6f\137\157\141\165\x74\x68\137\142\141\143\153\144\157\157\162\137\x76\x61\154\165\x65"]) ? sanitize_text_field(wp_unslash($post["\x6d\157\137\x6f\x61\165\164\x68\x5f\142\x61\143\153\144\x6f\x6f\162\x5f\x76\141\154\165\x65"])) : '');
        return $gL;
    }
}
