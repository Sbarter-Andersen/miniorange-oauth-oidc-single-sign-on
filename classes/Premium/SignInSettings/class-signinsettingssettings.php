<?php


namespace MoOauthClient\Premium;

use MoOauthClient\Config;
use MoOauthClient\Standard\SignInSettingsSettings as StandardSignInSettingsSettings;
class SignInSettingsSettings extends StandardSignInSettingsSettings
{
    public function change_current_config($post, $gL)
    {
        global $UY;
        $gL = parent::change_current_config($post, $gL);
        $gL->add_config("\x72\x65\x73\x74\x72\151\x63\164\x65\144\137\x64\157\155\x61\x69\156\163", isset($post["\162\145\x73\x74\162\151\143\x74\145\144\x5f\x64\157\155\141\x69\156\x73"]) ? sanitize_text_field(wp_unslash($post["\162\x65\163\164\x72\151\x63\164\x65\144\137\x64\x6f\155\x61\x69\156\x73"])) : '');
        $gL->add_config("\162\145\163\x74\162\151\x63\x74\137\x74\x6f\x5f\154\157\x67\147\x65\144\137\x69\x6e\137\165\x73\x65\162\163", isset($post["\x72\x65\x73\x74\162\151\143\164\x5f\164\157\137\x6c\x6f\147\147\x65\x64\x5f\x69\x6e\x5f\x75\x73\x65\x72\163"]) ? sanitize_text_field(wp_unslash($post["\x72\x65\x73\x74\x72\151\x63\x74\137\164\x6f\137\x6c\x6f\147\147\x65\x64\137\151\x6e\137\x75\x73\x65\x72\x73"])) : '');
        $gL->add_config("\151\156\166\x65\162\163\145\x5f\x72\145\163\164\162\x69\x63\164\x5f\x74\157\x5f\x6c\157\x67\147\x65\144\x5f\x69\x6e\x5f\x75\163\x65\x72\x73", isset($post["\151\156\166\x65\162\x73\x65\137\x72\x65\x73\x74\162\x69\x63\x74\137\164\157\x5f\154\157\x67\x67\145\144\x5f\151\156\137\165\x73\145\162\x73"]) ? sanitize_text_field(wp_unslash($post["\x69\156\166\145\x72\x73\145\x5f\x72\x65\x73\x74\x72\151\x63\x74\137\164\x6f\x5f\x6c\x6f\x67\x67\x65\144\137\x69\156\137\165\x73\x65\162\163"])) : '');
        $gL->add_config("\162\145\x73\x74\x72\151\x63\164\137\x73\157\155\x65\x5f\x61\160\x69\x73", isset($post["\x72\145\x73\x74\x72\x69\x63\164\137\163\x6f\x6d\145\x5f\x61\160\x69\x73"]) ? sanitize_text_field(wp_unslash($post["\162\145\x73\164\162\x69\x63\164\x5f\163\157\x6d\x65\x5f\x61\160\151\163"])) : '');
        $gL->add_config("\146\157\162\143\x65\144\137\155\x65\x73\x73\141\147\145", isset($post["\x66\157\x72\143\x65\x64\x5f\155\145\x73\163\141\147\x65"]) ? sanitize_text_field(wp_unslash($post["\146\157\x72\x63\145\144\137\x6d\x65\x73\163\141\x67\x65"])) : '');
        $gL->add_config("\x68\151\144\145\137\x61\x64\x6d\151\x6e\137\x62\141\162", isset($post["\150\151\x64\145\137\x61\144\x6d\x69\x6e\137\142\141\162"]) ? sanitize_text_field(wp_unslash($post["\x68\x69\x64\145\x5f\141\x64\x6d\x69\156\x5f\x62\x61\x72"])) : '');
        $gL->add_config("\x6b\145\x65\160\137\145\170\151\163\x74\151\x6e\147\x5f\x75\x73\145\162\163", isset($post["\x6b\x65\145\x70\137\145\x78\151\x73\164\x69\156\x67\x5f\165\163\145\x72\x73"]) ? sanitize_text_field(wp_unslash($post["\x6b\145\145\160\137\x65\x78\151\x73\164\x69\x6e\x67\137\165\163\145\162\x73"])) : '');
        $gL->add_config("\x6b\145\145\160\x5f\145\x78\151\163\164\151\156\147\137\x65\155\141\x69\154\137\141\164\x74\162", isset($post["\153\145\x65\160\137\x65\170\x69\x73\x74\151\x6e\147\x5f\145\x6d\141\151\x6c\137\141\164\x74\x72"]) ? sanitize_text_field(wp_unslash($post["\153\145\x65\x70\x5f\x65\x78\x69\x73\x74\151\x6e\x67\x5f\145\x6d\141\151\x6c\137\141\x74\x74\x72"])) : '');
        $gL->add_config("\x61\x6c\154\x6f\167\x5f\x72\145\x73\x74\x72\x69\x63\x74\x65\x64\x5f\144\157\x6d\x61\x69\156\x73", isset($post["\x61\154\x6c\157\x77\137\x72\145\163\x74\162\151\x63\x74\145\x64\137\x64\157\x6d\x61\151\156\x73"]) ? sanitize_text_field(wp_unslash($post["\x61\x6c\x6c\157\x77\137\x72\145\163\x74\162\151\143\164\x65\x64\x5f\144\157\x6d\x61\x69\x6e\163"])) : '');
        $gL->add_config("\141\x75\164\157\137\x72\x65\144\x69\162\x65\143\164\137\x65\x78\x63\x6c\x75\144\145\x5f\165\x72\x6c\163", isset($post["\141\x75\164\x6f\137\162\x65\x64\151\x72\145\143\164\x5f\x65\x78\x63\x6c\x75\144\145\137\165\x72\154\163"]) ? stripslashes(wp_unslash($post["\141\x75\164\157\x5f\162\145\x64\x69\x72\x65\143\x74\x5f\145\x78\x63\x6c\x75\x64\x65\x5f\165\x72\154\x73"])) : '');
        return $gL;
    }
}
