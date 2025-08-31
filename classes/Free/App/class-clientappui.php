<?php


namespace MoOauthClient\Free;

use MoOauthClient\AppUI;
use MoOauthClient\App\UpdateAppUI;
use MoOauthClient\AppGuider;
use MoOauthClient\Base\InstanceHelper;
class ClientAppUI
{
    private $common_app_ui;
    public function __construct()
    {
        $Lx = new InstanceHelper();
        $this->common_app_ui = $Lx->get_appui_instance();
    }
    public function render_free_ui()
    {
        global $UY;
        $gL = $UY->get_plugin_config()->get_current_config();
        $JF = "\x64\151\x73\141\142\x6c\145\144";
        $JF = $UY->mo_oauth_aemoutcrahsaphtn();
        $r3 = $this->common_app_ui->get_apps_list();
        if (!($JF == "\x64\151\x73\141\x62\x6c\145\144")) {
            goto yye;
        }
        if (!(isset($_GET["\141\x63\164\151\157\x6e"]) && "\x64\145\154\x65\x74\x65" === sanitize_text_field(wp_unslash($_GET["\x61\x63\164\x69\x6f\x6e"])))) {
            goto NWL;
        }
        if (!(isset($_GET["\141\160\160"]) && check_admin_referer("\155\157\x5f\x6f\x61\x75\x74\150\x5f\x64\x65\x6c\x65\x74\x65\x5f" . sanitize_text_field(wp_unslash($_GET["\141\160\x70"]))))) {
            goto Rbh;
        }
        $this->common_app_ui->delete_app(sanitize_text_field(wp_unslash($_GET["\141\x70\160"])));
        return;
        Rbh:
        NWL:
        yye:
        if (!(isset($_GET["\141\x63\x74\151\x6f\x6e"]) && "\x69\156\x73\x74\162\x75\x63\x74\x69\157\156\163" === $_GET["\141\143\164\151\157\156"] || isset($_GET["\x73\150\x6f\167"]) && "\151\x6e\x73\x74\162\165\143\164\151\x6f\x6e\163" === $_GET["\163\x68\x6f\167"])) {
            goto MrE;
        }
        if (!(isset($_GET["\x61\160\160\x49\144"]) && isset($_GET["\146\x6f\162"]))) {
            goto Auq;
        }
        $FT = new AppGuider($_GET["\141\160\160\x49\x64"], $_GET["\146\x6f\162"]);
        $FT->show_guide();
        Auq:
        if (!(isset($_GET["\163\150\x6f\167"]) && "\x69\156\163\x74\162\x75\143\164\151\157\156\163" === $_GET["\x73\x68\x6f\x77"])) {
            goto dJY;
        }
        $FT = new AppGuider($_GET["\141\x70\160\111\144"]);
        $FT->show_guide();
        $this->common_app_ui->add_app_ui();
        return;
        dJY:
        MrE:
        if (!(isset($_GET["\x61\x63\164\x69\157\x6e"]) && "\141\144\144" === $_GET["\141\143\x74\x69\x6f\156"])) {
            goto DGr;
        }
        $this->common_app_ui->add_app_ui();
        return;
        DGr:
        if (!(isset($_GET["\141\x63\x74\151\157\x6e"]) && "\165\x70\x64\x61\x74\145" === $_GET["\x61\x63\x74\x69\157\x6e"])) {
            goto uxz;
        }
        if (!isset($_GET["\x61\x70\x70"])) {
            goto xaK;
        }
        $pJ = $this->common_app_ui->get_app_by_name($_GET["\x61\160\160"]);
        new UpdateAppUI($_GET["\x61\x70\x70"], $pJ);
        return;
        xaK:
        uxz:
        if (!(isset($_GET["\141\x63\164\x69\157\x6e"]) && "\141\x64\144\137\x6e\145\167" === $_GET["\x61\x63\x74\151\x6f\x6e"])) {
            goto pMK;
        }
        $this->common_app_ui->add_app_ui();
        return;
        pMK:
        if (!(is_array($r3) && count($r3) > 0)) {
            goto Aqg;
        }
        $this->common_app_ui->show_apps_list_page();
        return;
        Aqg:
        $this->common_app_ui->add_app_ui();
    }
}
