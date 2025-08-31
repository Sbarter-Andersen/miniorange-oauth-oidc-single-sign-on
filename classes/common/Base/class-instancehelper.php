<?php


namespace MoOauthClient\Base;

class InstanceHelper
{
    private $current_version = "\106\x52\105\x45";
    private $utils;
    public function __construct()
    {
        $this->utils = new \MoOauthClient\MOUtils();
        $this->current_version = $this->utils->get_versi_str();
    }
    public function get_sign_in_settings_instance()
    {
        if (class_exists("\115\x6f\x4f\x61\x75\x74\150\103\x6c\151\145\156\x74\x5c\x45\156\164\145\162\x70\x72\151\x73\x65\x5c\123\151\147\156\x49\156\123\x65\x74\x74\x69\x6e\147\163") && $this->utils->check_versi(4)) {
            goto Yc;
        }
        if (class_exists("\115\157\117\x61\165\164\150\103\154\x69\x65\156\164\134\x50\162\x65\x6d\x69\165\x6d\134\x53\151\x67\156\x49\156\x53\x65\164\x74\151\156\x67\x73") && $this->utils->check_versi(2)) {
            goto jI;
        }
        if (class_exists("\x4d\157\117\141\165\x74\150\103\154\x69\145\156\164\x5c\x53\164\x61\156\144\141\x72\144\134\123\151\147\x6e\111\x6e\123\x65\164\164\x69\x6e\147\x73") && $this->utils->check_versi(1)) {
            goto tq;
        }
        if (class_exists("\x5c\115\157\117\141\165\164\x68\103\154\x69\x65\156\164\134\x46\x72\x65\x65\134\x53\151\x67\x6e\111\156\123\x65\164\164\x69\156\x67\163") && $this->utils->check_versi(0)) {
            goto ey;
        }
        wp_die("\120\x6c\x65\x61\163\x65\40\x43\x68\x61\x6e\147\x65\x20\x54\x68\x65\40\x76\x65\162\x73\151\157\156\40\x62\141\x63\153\x20\164\x6f\x20\x77\x68\x61\x74\x20\x69\164\40\162\x65\141\154\x6c\x79\x20\167\141\163");
        exit;
        goto pS;
        Yc:
        return new \MoOauthClient\Enterprise\SignInSettings();
        goto pS;
        jI:
        return new \MoOauthClient\Premium\SignInSettings();
        goto pS;
        tq:
        return new \MoOauthClient\Standard\SignInSettings();
        goto pS;
        ey:
        return new \MoOauthClient\Free\SignInSettings();
        pS:
    }
    public function get_requestdemo_instance()
    {
        if (!class_exists("\x5c\115\x6f\x4f\141\x75\x74\150\103\x6c\x69\x65\x6e\164\134\106\162\145\145\x5c\x52\x65\x71\165\145\x73\164\146\x6f\x72\144\145\155\x6f")) {
            goto Tj;
        }
        return new \MoOauthClient\Free\Requestfordemo();
        Tj:
    }
    public function get_customization_instance()
    {
        if (class_exists("\115\x6f\117\x61\x75\x74\x68\x43\x6c\x69\145\156\x74\134\105\x6e\164\x65\x72\160\x72\151\163\x65\134\x43\x75\163\x74\157\x6d\151\x7a\141\x74\x69\157\x6e") && $this->utils->check_versi(4)) {
            goto MO;
        }
        if (class_exists("\115\x6f\117\141\x75\164\x68\103\154\x69\145\156\164\x5c\120\x72\x65\x6d\151\x75\x6d\x5c\x43\165\x73\164\157\155\x69\172\x61\x74\x69\157\x6e") && $this->utils->check_versi(2)) {
            goto tr;
        }
        if (class_exists("\115\157\x4f\x61\x75\164\x68\103\154\151\145\x6e\x74\134\x53\x74\141\156\144\x61\x72\x64\134\x43\165\163\164\x6f\155\151\x7a\141\164\151\157\x6e") && $this->utils->check_versi(1)) {
            goto D1;
        }
        if (class_exists("\x5c\115\157\x4f\141\x75\164\x68\103\x6c\151\145\156\164\134\x46\162\x65\145\x5c\103\165\x73\x74\157\155\151\x7a\141\x74\x69\x6f\x6e") && $this->utils->check_versi(0)) {
            goto Ga;
        }
        wp_die("\x50\154\x65\141\163\x65\40\103\x68\141\x6e\147\x65\x20\124\x68\x65\x20\166\145\x72\163\x69\x6f\156\x20\142\141\143\x6b\40\164\x6f\40\167\x68\141\164\x20\151\x74\40\162\145\x61\154\x6c\x79\40\167\x61\163");
        exit;
        goto nj;
        MO:
        return new \MoOauthClient\Enterprise\Customization();
        goto nj;
        tr:
        return new \MoOauthClient\Premium\Customization();
        goto nj;
        D1:
        return new \MoOauthClient\Standard\Customization();
        goto nj;
        Ga:
        return new \MoOauthClient\Free\Customization();
        nj:
    }
    public function get_clientappui_instance()
    {
        if (class_exists("\115\157\x4f\x61\x75\x74\x68\103\x6c\x69\x65\x6e\164\134\105\156\x74\x65\162\160\162\x69\163\145\x5c\103\154\151\x65\156\x74\x41\160\x70\125\111") && $this->utils->check_versi(4)) {
            goto AN;
        }
        if (class_exists("\x4d\157\117\x61\x75\x74\x68\x43\154\151\x65\x6e\164\134\120\162\145\155\x69\x75\155\x5c\x43\x6c\x69\x65\156\164\x41\160\160\125\x49") && $this->utils->check_versi(2)) {
            goto gr;
        }
        if (class_exists("\x4d\x6f\117\141\x75\164\x68\x43\154\x69\145\156\x74\134\123\164\x61\x6e\x64\x61\162\144\x5c\x43\x6c\151\x65\x6e\x74\101\160\160\x55\x49") && $this->utils->check_versi(1)) {
            goto HR;
        }
        if (class_exists("\134\115\x6f\117\141\165\164\150\103\x6c\151\x65\x6e\x74\134\106\x72\145\145\x5c\x43\154\x69\145\156\x74\101\x70\x70\125\111") && $this->utils->check_versi(0)) {
            goto cr;
        }
        wp_die("\x50\154\x65\141\163\145\x20\x43\x68\x61\x6e\147\145\x20\x54\x68\145\40\166\x65\x72\x73\151\x6f\156\x20\142\141\x63\x6b\x20\164\x6f\40\167\x68\141\x74\40\151\x74\40\162\145\x61\x6c\154\x79\40\x77\141\163");
        exit;
        goto DJ;
        AN:
        return new \MoOauthClient\Enterprise\ClientAppUI();
        goto DJ;
        gr:
        return new \MoOauthClient\Premium\ClientAppUI();
        goto DJ;
        HR:
        return new \MoOauthClient\Standard\ClientAppUI();
        goto DJ;
        cr:
        return new \MoOauthClient\Free\ClientAppUI();
        DJ:
    }
    public function get_appui_instance()
    {
        if (class_exists("\115\157\x4f\x61\x75\x74\x68\103\154\151\x65\156\x74\134\105\156\x74\x65\x72\160\162\151\163\x65\x5c\x41\x70\x70\x55\x49\105\156\x74\x65\x72\x70\x72\x69\x73\145") && $this->utils->check_versi(4)) {
            goto Jt;
        }
        if (class_exists("\115\157\x4f\x61\x75\164\150\x43\x6c\151\145\x6e\x74\134\120\x72\145\x6d\x69\x75\x6d\134\x43\154\151\145\156\164\x41\x70\160\125\111") && $this->utils->check_versi(2)) {
            goto AP;
        }
        if (class_exists("\115\157\117\x61\x75\x74\150\x43\154\x69\x65\156\164\134\123\164\141\156\144\x61\162\x64\134\x43\x6c\151\x65\156\x74\101\x70\x70\x55\111") && $this->utils->check_versi(1)) {
            goto uy;
        }
        if (class_exists("\x5c\x4d\157\117\x61\x75\164\150\x43\x6c\x69\145\156\x74\x5c\106\x72\145\x65\x5c\x43\154\x69\145\x6e\x74\101\160\160\125\111") && $this->utils->check_versi(0)) {
            goto Vq;
        }
        wp_die("\120\154\145\x61\x73\145\x20\x43\x68\141\156\x67\145\40\124\x68\x65\40\x76\145\x72\163\151\157\x6e\40\142\141\x63\x6b\x20\164\x6f\x20\x77\x68\x61\164\x20\x69\x74\40\162\145\141\154\154\x79\40\x77\x61\163");
        exit;
        goto uY;
        Jt:
        return new \MoOauthClient\Enterprise\AppUIEnterprise();
        goto uY;
        AP:
        return new \MoOauthClient\Premium\ClientAppUI();
        goto uY;
        uy:
        return new \MoOauthClient\Standard\ClientAppUI();
        goto uY;
        Vq:
        return new \MoOauthClient\AppUI();
        uY:
    }
    public function get_login_handler_instance()
    {
        if (class_exists("\115\157\117\x61\165\164\150\x43\154\x69\145\x6e\164\134\x45\156\164\145\x72\160\162\151\x73\145\134\x4c\x6f\x67\151\x6e\110\141\x6e\x64\x6c\145\x72") && $this->utils->check_versi(4)) {
            goto aO;
        }
        if (class_exists("\x4d\157\x4f\x61\165\164\x68\103\154\x69\145\x6e\164\134\120\x72\145\155\x69\165\155\134\114\x6f\x67\151\156\110\141\156\144\x6c\x65\162") && $this->utils->check_versi(2)) {
            goto VF;
        }
        if (class_exists("\115\x6f\117\x61\165\x74\x68\103\154\x69\x65\x6e\164\134\x53\x74\x61\x6e\144\x61\162\144\134\114\x6f\x67\151\156\110\141\x6e\x64\x6c\x65\162") && $this->utils->check_versi(1)) {
            goto nz;
        }
        if (class_exists("\134\x4d\x6f\117\141\165\164\x68\x43\154\151\x65\x6e\x74\134\114\x6f\147\x69\156\x48\x61\156\144\154\x65\x72") && $this->utils->check_versi(0)) {
            goto Cv;
        }
        wp_die("\120\154\x65\x61\x73\x65\x20\x43\x68\x61\x6e\x67\145\x20\124\150\145\40\166\x65\x72\163\x69\157\x6e\40\142\x61\x63\153\40\164\x6f\40\167\x68\x61\164\40\x69\164\40\x72\145\141\x6c\154\171\x20\167\x61\163");
        exit;
        goto c4;
        aO:
        return new \MoOauthClient\Enterprise\LoginHandler();
        goto c4;
        VF:
        return new \MoOauthClient\Premium\LoginHandler();
        goto c4;
        nz:
        return new \MoOauthClient\Standard\LoginHandler();
        goto c4;
        Cv:
        return new \MoOauthClient\LoginHandler();
        c4:
    }
    public function get_settings_instance()
    {
        if (class_exists("\x4d\157\x4f\x61\x75\x74\150\103\x6c\x69\145\156\x74\x5c\x45\156\x74\145\162\x70\162\x69\163\145\134\x45\x6e\x74\145\x72\160\162\x69\163\x65\123\145\x74\x74\151\156\147\163") && $this->utils->check_versi(4)) {
            goto NM;
        }
        if (class_exists("\115\x6f\x4f\x61\x75\164\x68\103\x6c\151\x65\156\x74\x5c\120\162\x65\x6d\151\165\155\134\x50\x72\x65\x6d\x69\165\155\x53\145\x74\164\x69\x6e\147\x73") && $this->utils->check_versi(2)) {
            goto oZ;
        }
        if (class_exists("\x4d\157\x4f\x61\165\x74\150\103\154\x69\x65\x6e\164\x5c\x53\x74\x61\156\x64\141\x72\144\134\x53\164\x61\x6e\144\141\162\144\x53\145\x74\164\151\156\x67\x73") && $this->utils->check_versi(1)) {
            goto hk;
        }
        if (class_exists("\115\x6f\117\x61\165\164\x68\x43\154\151\145\x6e\164\134\x46\x72\145\x65\x5c\x46\x72\x65\145\123\145\x74\164\x69\156\x67\163") && $this->utils->check_versi(0)) {
            goto h3;
        }
        wp_die("\x50\x6c\145\x61\x73\145\x20\x43\x68\x61\156\x67\145\40\124\150\145\40\166\145\x72\163\151\x6f\156\x20\x62\x61\143\153\x20\164\x6f\40\167\150\141\x74\x20\x69\x74\x20\x72\x65\x61\x6c\x6c\x79\40\167\141\x73");
        exit;
        goto mg;
        NM:
        return new \MoOauthClient\Enterprise\EnterpriseSettings();
        goto mg;
        oZ:
        return new \MoOauthClient\Premium\PremiumSettings();
        goto mg;
        hk:
        return new \MoOauthClient\Standard\StandardSettings();
        goto mg;
        h3:
        return new \MoOauthClient\Free\FreeSettings();
        mg:
    }
    public function get_accounts_instance()
    {
        if (class_exists("\115\157\x4f\141\x75\x74\150\103\154\151\x65\x6e\164\x5c\x50\x61\x69\144\x5c\x41\143\x63\x6f\165\156\164\x73") && $this->utils->check_versi(1)) {
            goto xA;
        }
        return new \MoOauthClient\Accounts();
        goto c5;
        xA:
        return new \MoOauthClient\Paid\Accounts();
        c5:
    }
    public function get_subsite_settings()
    {
        if (class_exists("\x4d\157\117\141\165\164\150\x43\x6c\x69\145\x6e\164\134\120\162\145\x6d\x69\165\x6d\134\115\x75\154\x74\x69\x73\x69\164\x65\123\145\164\164\x69\x6e\x67\x73") && $this->utils->is_multisite_versi(5)) {
            goto p8;
        }
        wp_die("\x50\x6c\x65\141\x73\x65\x20\103\x68\x61\156\147\145\x20\x54\150\x65\x20\x76\x65\162\x73\151\x6f\x6e\40\142\141\x63\x6b\x20\164\x6f\40\167\150\x61\x74\40\151\x74\x20\x72\x65\141\x6c\x6c\171\x20\167\141\x73");
        exit;
        goto Iq;
        p8:
        return new \MoOauthClient\Premium\MultisiteSettings();
        Iq:
    }
    public function get_user_analytics()
    {
        if (class_exists("\x4d\157\117\x61\x75\164\150\x43\154\x69\145\x6e\x74\134\x45\156\164\145\162\160\162\x69\x73\145\x5c\125\x73\x65\162\x41\156\141\154\x79\164\x69\x63\x73") && $this->utils->check_versi(4)) {
            goto vi;
        }
        wp_die("\x50\x6c\145\141\x73\x65\40\x43\x68\141\156\147\145\40\x54\150\145\40\166\145\x72\x73\151\x6f\156\x20\142\x61\x63\153\x20\x74\157\x20\x77\x68\141\164\40\x69\164\40\x72\x65\x61\x6c\x6c\x79\40\167\x61\163");
        exit;
        goto QU;
        vi:
        return new \MoOauthClient\Enterprise\UserAnalytics();
        QU:
    }
    public function get_utils_instance()
    {
        if (!(class_exists("\x4d\x6f\x4f\x61\165\164\x68\x43\154\151\x65\x6e\164\x5c\123\164\141\156\x64\x61\162\x64\x5c\115\x4f\x55\164\x69\x6c\x73") && $this->utils->check_versi(1))) {
            goto PR;
        }
        return new \MoOauthClient\Standard\MOUtils();
        PR:
        return $this->utils;
    }
}
add_action("\160\154\x75\x67\x69\156\x73\x5f\x6c\x6f\x61\x64\145\x64", function () {
    if (!class_exists("\115\x6f\x4f\141\x75\x74\150\103\154\151\x65\156\x74\x5c\x45\x6e\164\x65\162\160\x72\151\x73\x65\x5c\x55\x73\145\x72\101\156\141\154\x79\x74\151\143\x73")) {
        goto EG;
    }
    new \MoOauthClient\Enterprise\UserAnalytics();
    EG:
});
