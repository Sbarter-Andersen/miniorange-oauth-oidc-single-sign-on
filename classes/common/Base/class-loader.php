<?php


namespace MoOauthClient\Base;

use MoOauthClient\Licensing;
use MoOauthClient\MoAddons;
use MoOauthClient\Base\InstanceHelper;
class Loader
{
    private $instance_helper;
    public function __construct()
    {
        add_action("\x61\x64\x6d\151\x6e\137\x65\x6e\161\x75\145\165\x65\x5f\163\143\162\x69\x70\164\x73", array($this, "\160\x6c\x75\x67\151\156\x5f\x73\145\164\x74\151\156\147\163\137\x73\164\x79\154\145"));
        add_action("\x61\144\x6d\x69\156\x5f\x65\x6e\x71\165\145\x75\145\x5f\x73\x63\162\x69\160\164\163", array($this, "\x70\x6c\165\147\x69\x6e\137\163\145\x74\164\151\156\147\163\x5f\163\143\162\151\x70\164"));
        $this->instance_helper = new InstanceHelper();
    }
    public function plugin_settings_style()
    {
        wp_enqueue_style("\155\x6f\137\157\141\x75\164\150\137\141\144\155\151\156\x5f\x73\145\164\164\151\156\147\163\137\x73\x74\x79\x6c\145", MOC_URL . "\x72\145\163\157\165\162\143\x65\x73\x2f\143\x73\x73\x2f\x73\164\x79\154\145\137\x73\145\x74\164\151\156\x67\x73\x2e\143\x73\163", array(), $bB = MO_OAUTH_PREMIUM_CSS_JS_VERSION, $UC = false);
        wp_enqueue_style("\x6d\x6f\x5f\157\141\165\x74\x68\x5f\141\x64\155\151\x6e\137\163\x65\164\164\151\x6e\x67\x73\x5f\x70\x68\157\x6e\145\x5f\x73\164\171\x6c\x65", MOC_URL . "\162\145\x73\157\165\x72\x63\145\x73\x2f\x63\163\x73\x2f\x70\x68\157\156\x65\56\x63\x73\x73", array(), $bB = MO_OAUTH_PREMIUM_CSS_JS_VERSION, $UC = false);
        wp_enqueue_style("\x6d\157\137\x6f\141\165\x74\x68\137\x61\144\155\151\156\137\x73\x65\x74\164\151\x6e\147\x73\137\x64\x61\x74\141\164\141\142\x6c\145", MOC_URL . "\162\145\163\x6f\165\162\143\x65\x73\57\143\x73\x73\57\x6a\x71\x75\x65\x72\171\x2e\x64\141\x74\x61\x54\x61\142\x6c\145\x73\56\155\151\156\x2e\143\x73\163", array(), $bB = MO_OAUTH_PREMIUM_CSS_JS_VERSION, $UC = false);
        wp_enqueue_style("\155\157\55\x77\x70\55\x62\x6f\157\x74\x73\x74\x72\141\x70\x2d\x73\157\143\x69\x61\154", MOC_URL . "\162\145\x73\157\x75\x72\x63\x65\x73\57\x63\x73\x73\x2f\x62\x6f\157\164\x73\x74\x72\x61\x70\55\163\x6f\x63\151\x61\154\56\143\163\x73", array(), $bB = null, $UC = false);
        wp_enqueue_style("\x6d\x6f\x2d\x77\160\55\142\157\157\164\x73\164\x72\x61\x70\55\155\141\x69\x6e", MOC_URL . "\x72\x65\163\x6f\165\162\x63\x65\163\x2f\x63\163\163\x2f\142\x6f\x6f\164\163\164\x72\141\x70\x2e\x6d\x69\x6e\55\160\162\x65\x76\151\x65\167\x2e\x63\x73\163", array(), $bB = null, $UC = false);
        wp_enqueue_style("\x6d\x6f\55\167\160\x2d\x66\157\x6e\164\55\141\x77\x65\163\x6f\x6d\145", MOC_URL . "\162\x65\163\x6f\165\162\x63\x65\163\x2f\143\163\163\x2f\x66\157\x6e\x74\55\141\x77\145\x73\x6f\155\x65\56\155\x69\x6e\x2e\143\x73\163", array(), $bB = MO_OAUTH_PREMIUM_CSS_JS_VERSION, $UC = false);
        if (!(isset($_REQUEST["\164\141\142"]) && "\154\x69\143\145\x6e\163\151\x6e\147" === $_REQUEST["\x74\141\x62"])) {
            goto B8;
        }
        wp_enqueue_style("\x6d\x6f\137\x6f\x61\x75\164\150\137\x62\157\x6f\164\163\164\x72\141\160\x5f\x63\x73\x73", MOC_URL . "\x72\145\x73\157\165\162\x63\145\x73\x2f\143\x73\163\x2f\142\x6f\157\164\163\164\162\141\x70\57\x62\157\157\164\163\164\x72\141\160\56\155\151\156\x2e\143\x73\x73", array(), $bB = null, $UC = false);
        wp_enqueue_style("\x6d\x6f\x5f\157\x61\165\164\150\137\154\x69\x63\145\156\163\145\137\x70\x61\147\x65\137\x73\164\171\x6c\x65", MOC_URL . "\162\145\163\x6f\x75\162\143\x65\163\x2f\x63\163\163\57\x6d\157\x2d\x6f\141\x75\x74\x68\x2d\x6c\151\x63\x65\x6e\163\x69\x6e\147\56\143\163\163", array(), $bB = MO_OAUTH_PREMIUM_CSS_JS_VERSION, $UC = false);
        B8:
    }
    public function plugin_settings_script()
    {
        wp_enqueue_script("\x6d\157\x5f\157\x61\x75\164\x68\137\141\x64\x6d\x69\x6e\x5f\x73\145\x74\x74\151\x6e\x67\163\137\x73\143\162\x69\x70\164", MOC_URL . "\162\x65\163\x6f\165\x72\143\x65\x73\57\152\163\57\x73\145\164\164\151\x6e\x67\163\56\152\x73", array(), $bB = MO_OAUTH_PREMIUM_CSS_JS_VERSION, $UC = false);
        wp_enqueue_script("\x6d\x6f\x5f\x6f\x61\165\164\x68\x5f\141\x64\155\151\x6e\x5f\163\145\164\164\x69\156\147\163\x5f\160\x68\157\x6e\145\137\163\143\162\151\160\x74", MOC_URL . "\x72\x65\x73\157\x75\162\143\x65\163\x2f\x6a\x73\57\160\150\x6f\156\145\56\152\163", array(), $bB = null, $UC = false);
        wp_enqueue_script("\155\x6f\x5f\157\141\165\x74\150\x5f\x61\144\155\151\x6e\137\x73\x65\x74\164\151\x6e\147\x73\x5f\144\141\164\141\x74\141\142\154\x65", MOC_URL . "\x72\145\163\157\165\x72\143\x65\x73\57\152\x73\57\x6a\x71\x75\x65\x72\171\56\144\x61\x74\x61\x54\141\142\x6c\x65\163\56\155\151\156\x2e\x6a\x73", array(), $bB = MO_OAUTH_PREMIUM_CSS_JS_VERSION, $UC = false);
        if (!(isset($_REQUEST["\164\141\142"]) && "\x6c\x69\x63\x65\x6e\163\x69\156\147" === $_REQUEST["\164\141\142"])) {
            goto AO;
        }
        wp_enqueue_script("\x6d\x6f\137\157\x61\x75\x74\150\x5f\x6d\157\x64\145\x72\156\151\172\162\137\x73\143\162\151\x70\164", MOC_URL . "\162\x65\x73\157\x75\x72\x63\145\x73\x2f\152\163\57\x6d\157\144\145\162\156\151\172\x72\x2e\x6a\x73", array(), $bB = null, $UC = true);
        wp_enqueue_script("\155\x6f\137\157\x61\165\164\x68\137\x70\157\160\157\x76\x65\x72\137\x73\143\162\x69\x70\x74", MOC_URL . "\x72\145\163\x6f\x75\x72\x63\145\x73\x2f\x6a\x73\x2f\x62\157\157\164\x73\164\162\x61\160\x2f\160\x6f\x70\x70\145\162\56\155\151\156\x2e\x6a\163", array(), $bB = null, $UC = true);
        wp_enqueue_script("\x6d\157\137\x6f\141\x75\x74\x68\137\x62\x6f\157\164\163\x74\x72\x61\160\x5f\x73\143\x72\x69\160\164", MOC_URL . "\162\145\163\157\165\x72\x63\x65\x73\x2f\x6a\163\57\142\x6f\x6f\164\163\164\162\x61\x70\57\142\157\157\164\163\164\x72\141\160\56\x6d\151\156\x2e\152\163", array(), $bB = null, $UC = true);
        AO:
    }
    public function load_current_tab($cE)
    {
        global $UY;
        $Nw = 0 === $UY->get_versi();
        $UF = false;
        if (!($cE == '' && $UY->mo_oauth_aemoutcrahsaphtn() == "\x65\x6e\141\142\x6c\145\144")) {
            goto XR;
        }
        $cE = "\x61\x63\x63\157\165\156\x74";
        XR:
        if ($Nw) {
            goto LM;
        }
        $UF = $UY->mo_oauth_client_get_option("\155\x6f\137\157\x61\x75\x74\x68\137\143\x6c\x69\x65\x6e\164\x5f\154\157\141\x64\x5f\x61\x6e\141\x6c\x79\164\151\143\163");
        $UF = boolval($UF) ? boolval($UF) : false;
        $Nw = $UY->check_versi(1) && $UY->mo_oauth_is_clv();
        LM:
        if ("\141\x63\x63\157\165\x6e\x74" === $cE || !$Nw) {
            goto LV;
        }
        if ("\143\165\x73\164\157\155\x69\x7a\x61\164\151\157\x6e" === $cE && $Nw) {
            goto wc;
        }
        if ("\x73\x69\147\x6e\151\156\163\145\164\x74\x69\156\147\163" === $cE && $Nw) {
            goto xX;
        }
        if ("\x73\x75\x62\163\151\x74\145\163\145\x74\164\x69\156\147\163" === $cE && $Nw) {
            goto UD;
        }
        if ($UF && "\141\156\x61\x6c\x79\164\151\x63\163" === $cE && $Nw) {
            goto ne;
        }
        if ("\154\x69\x63\145\x6e\x73\151\x6e\x67" === $cE) {
            goto ZH;
        }
        if ("\x72\145\x71\x75\x65\x73\164\146\157\x72\x64\145\155\x6f" === $cE && $Nw) {
            goto T5;
        }
        if ("\141\x64\144\x6f\156\x73" === $cE) {
            goto ti;
        }
        $this->instance_helper->get_clientappui_instance()->render_free_ui();
        goto g9;
        LV:
        $Ws = $this->instance_helper->get_accounts_instance();
        if ($UY->mo_oauth_client_get_option("\x76\145\162\151\146\171\137\143\x75\163\164\157\155\145\162") === "\164\162\165\x65") {
            goto K6;
        }
        if (trim($UY->mo_oauth_client_get_option("\155\157\x5f\x6f\x61\165\164\x68\137\141\144\155\x69\x6e\137\145\x6d\141\x69\154")) !== '' && trim($UY->mo_oauth_client_get_option("\x6d\157\137\157\x61\165\164\150\x5f\x61\x64\x6d\151\x6e\x5f\x61\x70\x69\137\153\145\x79")) === '' && $UY->mo_oauth_client_get_option("\x6e\x65\x77\x5f\162\x65\x67\151\163\164\162\141\x74\151\x6f\x6e") !== "\x74\162\165\x65") {
            goto FE;
        }
        if (!$UY->mo_oauth_is_clv() && $UY->check_versi(1) && $UY->mo_oauth_is_customer_registered()) {
            goto uL;
        }
        $Ws->register();
        goto mv;
        K6:
        $Ws->verify_password_ui();
        goto mv;
        FE:
        $Ws->verify_password_ui();
        goto mv;
        uL:
        $Ws->mo_oauth_lp();
        mv:
        goto g9;
        wc:
        $this->instance_helper->get_customization_instance()->render_free_ui();
        goto g9;
        xX:
        $this->instance_helper->get_sign_in_settings_instance()->render_free_ui();
        goto g9;
        UD:
        $this->instance_helper->get_subsite_settings()->render_ui();
        goto g9;
        ne:
        $this->instance_helper->get_user_analytics()->render_ui();
        goto g9;
        ZH:
        (new Licensing())->show_licensing_page();
        goto g9;
        T5:
        $this->instance_helper->get_requestdemo_instance()->render_free_ui();
        goto g9;
        ti:
        (new MoAddons())->addons_page();
        g9:
    }
}
