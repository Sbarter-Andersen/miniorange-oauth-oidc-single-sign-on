<?php


namespace MoOauthClient\LicenseLibrary\Handlers;

use MoOauthClient\LicenseLibrary\Classes\Mo_License_Constants;
use MoOauthClient\LicenseLibrary\Classes\Mo_License_Library;
use MoOauthClient\LicenseLibrary\Mo_License_Config;
use MoOauthClient\LicenseLibrary\Mo_License_Service;
use MoOauthClient\LicenseLibrary\Views\Mo_License_Notice_Views;
if (defined("\x41\102\x53\120\101\x54\110")) {
    goto lJY;
}
exit;
lJY:
class Mo_License_Add_View_Handler
{
    private $license_views;
    public function __construct($bQ)
    {
        $this->license_views = $bQ;
    }
    public function add_admin_license_notice()
    {
        if (!(Mo_License_Service::is_customer_license_verified() && current_user_can("\x6d\x61\x6e\x61\147\145\137\x6f\160\x74\x69\157\156\163"))) {
            goto Ms1;
        }
        $kj = $this->license_views->get_license_notice();
        echo $kj;
        Ms1:
    }
    public function add_dashboard_license_widget()
    {
        if (!(Mo_License_Service::is_customer_license_verified() && current_user_can("\x6d\x61\156\141\x67\145\x5f\x6f\x70\x74\151\x6f\156\x73"))) {
            goto EcK;
        }
        global $wp_meta_boxes;
        wp_add_dashboard_widget(Mo_License_Constants::DASHBOARD_WIDGET_ID, Mo_License_Config::PLUGIN_NAME, array($this->license_views, "\x64\x69\x73\x70\154\141\x79\137\144\x61\163\150\x62\157\141\x72\144\137\167\151\x64\147\145\x74"));
        $Ld = "\144\x61\163\150\142\x6f\141\x72\x64";
        if (!("\156\x65\x74\x77\x6f\162\153" === Mo_License_Library::$environment_type)) {
            goto qF3;
        }
        $Ld = "\x64\x61\x73\150\x62\x6f\x61\x72\144\55\x6e\145\x74\x77\157\162\x6b";
        qF3:
        $WN = $wp_meta_boxes[$Ld]["\156\157\x72\x6d\141\x6c"]["\x63\157\x72\x65"];
        $A8 = array(Mo_License_Constants::DASHBOARD_WIDGET_ID => $WN[Mo_License_Constants::DASHBOARD_WIDGET_ID]);
        unset($WN[Mo_License_Constants::DASHBOARD_WIDGET_ID]);
        $WN = !empty($WN) ? $WN : array();
        $Qc = array_merge($A8, $WN);
        $wp_meta_boxes[$Ld]["\156\157\x72\x6d\141\154"]["\143\157\x72\145"] = $Qc;
        EcK:
    }
    public function add_plugin_license_scripts()
    {
        wp_enqueue_style("\x6d\x6f\137\157\x61\165\x74\x68\x5f\154\x69\143\x65\156\163\145\x5f\x76\151\145\x77\137\163\x74\171\154\x65", MO_OAUTH_LICENSE_LIBRARY_PATH . "\x76\151\x65\x77\x73\x2f\151\156\x63\x6c\165\x64\x65\x73\x2f\143\163\163\57\154\151\143\x65\156\x73\x65\x2d\166\151\x65\x77\x73\55\163\164\x79\x6c\x65\56\143\x73\x73", array(), Mo_License_Constants::VERSION);
    }
}
