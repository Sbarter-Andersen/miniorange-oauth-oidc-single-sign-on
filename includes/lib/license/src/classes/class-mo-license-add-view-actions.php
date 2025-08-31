<?php


namespace MoOauthClient\LicenseLibrary\Classes;

use MoOauthClient\LicenseLibrary\Handlers\Mo_License_Add_View_Handler;
use MoOauthClient\LicenseLibrary\Mo_License_Config;
use MoOauthClient\LicenseLibrary\Utils\Mo_License_Actions_Utility;
if (defined("\x41\x42\x53\120\101\124\x48")) {
    goto r1s;
}
exit;
r1s:
class Mo_License_Add_View_Actions
{
    private $license_add_view_handler;
    public function __construct($Gb)
    {
        $this->license_add_view_handler = $Gb;
        $this->add_license_views();
    }
    public function add_license_views()
    {
        add_action("\x61\144\155\151\156\137\x65\x6e\x71\165\x65\165\145\137\x73\143\162\x69\x70\164\163", array($this->license_add_view_handler, "\x61\144\x64\137\x70\154\x75\147\151\156\137\154\x69\143\x65\156\163\145\137\x73\x63\x72\151\x70\x74\163"));
        add_action(Mo_License_Actions_Utility::get_current_environment_hook_name("\x61\144\155\x69\x6e\x5f\x6e\x6f\x74\151\x63\145"), array($this->license_add_view_handler, "\141\144\x64\x5f\x61\x64\155\x69\156\x5f\x6c\x69\143\x65\x6e\163\145\x5f\156\x6f\x74\151\x63\x65"));
        if (!Mo_License_Config::ADD_DASHBOARD_WIDGET) {
            goto F70;
        }
        add_action(Mo_License_Actions_Utility::get_current_environment_hook_name("\x64\141\x73\150\142\157\141\x72\x64\137\x77\151\144\147\145\x74"), array($this->license_add_view_handler, "\x61\x64\x64\x5f\x64\141\x73\150\x62\157\141\162\144\137\x6c\151\143\x65\156\x73\x65\137\167\x69\144\147\x65\164"));
        F70:
    }
}
