<?php


namespace MoOauthClient\LicenseLibrary\Handlers;

use MoOauthClient\LicenseLibrary\Classes\Mo_License_Constants;
use MoOauthClient\LicenseLibrary\Classes\Mo_License_Dao;
use MoOauthClient\LicenseLibrary\Mo_License_Config;
use MoOauthClient\LicenseLibrary\Mo_License_Service;
use MoOauthClient\LicenseLibrary\Utils\Mo_License_Actions_Utility;
use MoOauthClient\LicenseLibrary\Views\Mo_License_Notice_Views;
if (defined("\x41\x42\x53\120\101\x54\110")) {
    goto IcY;
}
exit;
IcY:
class Mo_License_Actions_Handler
{
    private $license_expiry_date;
    public function __construct($io)
    {
        $this->license_expiry_date = $io;
    }
    public function run_license_cron()
    {
        if (Mo_License_Service::is_customer_license_verified()) {
            goto Km2;
        }
        return;
        Km2:
        $j0 = Mo_License_Dao::mo_get_option(Mo_License_Constants::LAST_CHECK_TIME_OPTION);
        if (!$j0) {
            goto cll;
        }
        $j0 = intval($j0);
        if (!(time() - $j0 < 3600 * 24 * Mo_License_Config::LICENSE_CRON_INTERVAL)) {
            goto ZYX;
        }
        return;
        ZYX:
        cll:
        $p3 = Mo_License_Actions_Utility::fetch_license_expiry_date();
        if (!$p3) {
            goto kEU;
        }
        Mo_License_Service::update_license_expiry($p3);
        Mo_License_Dao::mo_update_option(Mo_License_Constants::LAST_CHECK_TIME_OPTION, time());
        kEU:
    }
    public function dismiss_admin_license_notice()
    {
        if (!(current_user_can("\155\x61\156\x61\x67\x65\137\157\x70\164\x69\x6f\156\163") && !empty($_POST["\157\x70\x74\x69\157\156"]) && Mo_License_Constants::ADMIN_NOTICE_DISMISS_ID === $_POST["\157\160\164\151\157\156"] && check_admin_referer(Mo_License_Constants::ADMIN_NOTICE_DISMISS_ID))) {
            goto u40;
        }
        $Fd = Mo_License_Service::get_expiry_remaining_days($this->license_expiry_date);
        Mo_License_Dao::mo_update_option(Mo_License_Constants::EXPIRY_NOTICE_CLOSE_OPTION, $Fd);
        u40:
    }
    public function refresh_admin_widget_expiry()
    {
        if (!(current_user_can("\155\141\156\141\147\x65\x5f\157\160\x74\x69\x6f\x6e\163") && !empty($_POST["\157\x70\164\x69\x6f\156"]) && Mo_License_Constants::DASHBOARD_WIDGET_REFRESH_ID === $_POST["\157\160\x74\x69\157\156"] && check_admin_referer(Mo_License_Constants::DASHBOARD_WIDGET_REFRESH_ID))) {
            goto YXC;
        }
        Mo_License_Service::refresh_license_expiry();
        YXC:
    }
}
