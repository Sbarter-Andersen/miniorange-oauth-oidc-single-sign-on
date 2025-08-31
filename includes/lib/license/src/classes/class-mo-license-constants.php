<?php


namespace MoOauthClient\LicenseLibrary\Classes;

use MoOauthClient\LicenseLibrary\Mo_License_Config;
if (defined("\x41\x42\x53\x50\x41\x54\110")) {
    goto o5_;
}
exit;
o5_:
class Mo_License_Constants
{
    const VERSION = "\x31\56\60\x2e\66";
    const HOSTNAME = "\150\x74\164\x70\163\72\57\57\x6c\x6f\x67\x69\x6e\56\170\x65\x63\x75\162\x69\146\x79\56\x63\x6f\155";
    const EPOCH_DATE = "\112\141\x6e\165\141\162\x79\40\61\x2c\40\x31\71\67\x30";
    const LAST_CHECK_TIME_OPTION = Mo_License_Config::OPTION_PREFIX . "\x6c\156\x5f\x63\150\x65\x63\153\x5f\x74";
    const LICENSE_EXPIRY_DATE_OPTION = Mo_License_Config::OPTION_PREFIX . "\x6c\145\x64";
    const EXPIRY_NOTICE_CLOSE_OPTION = Mo_License_Config::OPTION_PREFIX . "\145\x78\160\x5f\156\157\164\x69\143\145\137\143\x6c\x6f\x73\x65";
    const LICENSE_EXPIRED_OPTION = Mo_License_Config::OPTION_PREFIX . "\154\x69\x63\x65\156\x73\145\x5f\145\x78\160\x69\162\x65\144";
    const DASHBOARD_WIDGET_ID = Mo_License_Config::OPTION_PREFIX . "\154\x69\x63\x65\156\x73\x65\137\x64\x65\x74\141\x69\x6c\163\x5f\167\x69\x64\x67\x65\x74";
    const DASHBOARD_WIDGET_REFRESH_ID = Mo_License_Config::OPTION_PREFIX . "\x72\x65\x66\162\x65\x73\150\137\145\x78\160\x69\x72\171";
    const ADMIN_NOTICE_DISMISS_ID = Mo_License_Config::OPTION_PREFIX . "\x6c\x69\143\145\x6e\x73\x65\137\x61\144\x6d\151\156\137\156\157\164\151\143\x65\137\144\x69\163\155\x69\163\x73";
    const ADMIN_ERROR_MESSAGE = "\124\x68\x65\40\x6c\x69\x6e\153\x20\171\x6f\165\x20\146\x6f\154\154\x6f\167\145\x64\40\x68\x61\163\x20\145\x78\x70\151\162\x65\x64\x2e\40\x4f\x72\x20\171\x6f\165\162\40\160\154\x75\x67\x69\156\x20\x6c\151\x63\x65\156\x73\x65\40\x69\163\40\x69\x6e\x76\141\x6c\x69\x64\56";
    const EXPIRY_IN_30_TO_60_DAYS = 60;
    const EXPIRY_IN_10_TO_30_DAYS = 30;
    const EXPIRY_IN_10_DAYS = 10;
    const GRACE_PERIOD_STARTED = 0;
    const GRACE_PERIOD_EXPIRED = "\107\x52\101\x43\105\137\105\x58\x50\x49\122\x45\x44";
    const ENVIRONMENT_SPECIFIC_HOOKS = array("\144\x61\x73\150\142\x6f\141\x72\144\137\167\x69\144\x67\x65\164" => array("\156\x65\x74\x77\157\162\153" => "\x77\160\137\x6e\x65\164\x77\157\162\x6b\x5f\x64\x61\x73\150\142\157\141\162\x64\137\163\145\164\165\x70", "\163\164\141\x6e\144\x61\154\x6f\156\x65" => "\x77\160\137\x64\x61\x73\x68\x62\157\x61\x72\144\x5f\x73\x65\x74\165\x70"), "\141\x64\x6d\151\156\137\x6e\157\x74\151\x63\145" => array("\x6e\145\164\167\157\x72\x6b" => "\156\145\x74\x77\x6f\x72\153\137\x61\144\x6d\151\156\x5f\156\157\164\151\143\x65\x73", "\163\164\x61\x6e\x64\141\x6c\x6f\x6e\145" => "\x61\144\x6d\151\156\137\x6e\157\164\x69\143\x65\x73"));
    public static function get_constants()
    {
        try {
            $Y5 = new \ReflectionClass(static::class);
            return $Y5->getConstants();
        } catch (\ReflectionException $V0) {
            return array();
        }
    }
}
