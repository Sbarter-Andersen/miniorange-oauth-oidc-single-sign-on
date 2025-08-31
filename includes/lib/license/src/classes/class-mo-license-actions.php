<?php


namespace MoOauthClient\LicenseLibrary\Classes;

use MoOauthClient\LicenseLibrary\Handlers\Mo_License_Actions_Handler;
use MoOauthClient\LicenseLibrary\Mo_License_Config;
use MoOauthClient\LicenseLibrary\Utils\Mo_License_Actions_Utility;
if (defined("\101\102\x53\120\101\x54\x48")) {
    goto IW9;
}
exit;
IW9:
class Mo_License_Actions
{
    private $license_action_handler;
    public function __construct($Du)
    {
        $this->license_action_handler = $Du;
        $this->add_license_actions();
    }
    public function add_license_actions()
    {
        add_action("\151\156\151\x74", array($this->license_action_handler, "\x72\165\156\x5f\154\151\143\145\156\x73\x65\x5f\x63\x72\x6f\x6e"));
        add_action("\x61\x64\x6d\x69\156\x5f\x69\x6e\x69\x74", array($this->license_action_handler, "\x64\151\x73\x6d\x69\x73\x73\x5f\x61\x64\155\151\x6e\137\154\x69\x63\145\x6e\163\145\x5f\x6e\x6f\x74\x69\143\145"));
        add_action("\141\144\x6d\x69\156\x5f\151\156\x69\x74", array($this->license_action_handler, "\162\145\146\162\x65\x73\150\137\141\x64\x6d\x69\156\x5f\x77\x69\144\147\145\x74\137\145\x78\x70\x69\x72\171"));
    }
}
