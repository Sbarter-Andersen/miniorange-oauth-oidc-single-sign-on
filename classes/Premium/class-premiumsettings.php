<?php


namespace MoOauthClient\Premium;

use MoOauthClient\Standard\StandardSettings;
use MoOauthClient\Premium\AppSettings;
use MoOauthClient\Premium\SignInSettingsSettings;
class PremiumSettings
{
    private $standard_settings;
    public function __construct()
    {
        $this->standard_settings = new StandardSettings();
        add_action("\141\x64\x6d\151\x6e\137\x69\x6e\151\164", array($this, "\155\157\137\157\141\165\x74\x68\137\x63\x6c\x69\145\x6e\164\x5f\x70\162\x65\x6d\x69\165\x6d\137\x73\145\x74\164\x69\x6e\x67\163"));
    }
    public function mo_oauth_client_premium_settings()
    {
        $mn = new SignInSettingsSettings();
        $Ho = new AppSettings();
        $Ho->save_app_settings();
        $Ho->save_advanced_grant_settings();
        $mn->mo_oauth_save_settings();
        if (!is_multisite()) {
            goto iCd;
        }
        $Tu = new MultisiteSettings();
        $Tu->save_multisite_settings();
        iCd:
    }
}
