<?php


require_once \Mo_OAuth_Client_Files::MO_OPTIONS_ENUM;
add_action("\141\x64\155\x69\x6e\x5f\151\x6e\x69\x74", "\x6d\157\137\x6f\x61\165\164\x68\x5f\143\x6c\151\x65\x6e\164\x5f\x75\x70\144\x61\x74\x65");
use MoOauthClient\Standard\SignInSettingsSettings;
class mo_oauth_client_update_framework
{
    private $current_version;
    private $update_path;
    private $plugin_slug;
    private $slug;
    private $plugin_file;
    private $new_version_changelog;
    public function __construct($me, $ju = "\x2f", $Dr = "\57")
    {
        $this->current_version = $me;
        $this->update_path = $ju;
        $this->plugin_slug = $Dr;
        list($Ey, $JN) = explode("\57", $Dr);
        $this->slug = $Ey;
        $this->plugin_file = $JN;
        add_filter("\160\x72\x65\x5f\163\x65\x74\137\163\151\x74\145\137\164\x72\141\156\x73\151\x65\x6e\x74\x5f\x75\x70\144\x61\164\x65\x5f\x70\154\x75\x67\x69\156\163", array(&$this, "\155\157\x5f\157\141\x75\x74\150\137\x63\150\x65\x63\x6b\x5f\165\160\144\x61\164\x65"));
        add_filter("\x70\154\x75\147\x69\x6e\x73\x5f\x61\160\x69", array(&$this, "\x6d\x6f\137\x6f\141\x75\164\150\137\x63\x6c\151\145\x6e\164\137\x63\x68\145\x63\153\137\x69\x6e\x66\157"), 10, 3);
    }
    public function mo_oauth_check_update($Wv)
    {
        global $UY;
        if (!empty($Wv->checked)) {
            goto utK;
        }
        return $Wv;
        utK:
        $L5 = WP_PLUGIN_DIR . DIRECTORY_SEPARATOR . $this->plugin_slug;
        if (!file_exists($L5)) {
            goto RjP;
        }
        $e_ = get_file_data($L5, array("\126\145\x72\163\x69\x6f\156" => "\x56\145\x72\x73\151\x6f\x6e"));
        $XP = $e_["\126\x65\162\163\151\x6f\x6e"] ?? "\x55\156\x6b\x6e\x6f\167\x6e";
        RjP:
        $rd = $this->getRemote();
        if (!isset($rd["\x73\164\x61\x74\x75\x73"])) {
            goto p1C;
        }
        if ($rd["\163\x74\141\x74\x75\x73"] == "\123\125\103\103\x45\x53\x53") {
            goto XSk;
        }
        if (!($rd["\x73\164\x61\x74\x75\x73"] == "\x44\x45\116\x49\105\x44")) {
            goto Ppr;
        }
        $H8 = true;
        $UY->mo_oauth_client_update_option("\x6d\157\137\x6f\x61\x75\x74\150\x5f\163\x6c\x65", $H8);
        if (!version_compare($XP, $rd["\156\145\167\126\145\162\x73\x69\157\156"], "\74")) {
            goto OKb;
        }
        $Nb = new stdClass();
        $Nb->slug = $this->slug;
        $Nb->new_version = $rd["\x6e\x65\x77\126\145\162\163\x69\157\x6e"];
        $Nb->url = "\150\164\164\160\x73\72\x2f\x2f\x6d\151\x6e\151\157\162\141\x6e\147\x65\x2e\143\157\155";
        $Nb->plugin = $this->plugin_slug;
        $Nb->tested = $rd["\x63\155\x73\103\157\155\x70\x61\164\x69\x62\x69\x6c\x69\164\171\126\145\162\x73\x69\x6f\x6e"];
        $Nb->icons = array("\61\170" => $rd["\x69\143\157\156"]);
        $Nb->status_code = $rd["\x73\164\141\164\165\x73"];
        $Nb->license_information = $rd["\x6c\x69\143\x65\156\163\145\111\x6e\146\157\x72\x6d\x61\164\151\x6f\156"];
        $UY->mo_oauth_client_update_option("\x6d\157\137\x6f\141\165\x74\x68\x5f\x6c\151\143\x65\x6e\163\x65\x5f\145\170\x70\151\162\171\x5f\x64\x61\164\145", $rd["\154\151\143\145\156\145\105\170\160\151\162\x79\104\x61\x74\145"]);
        $Wv->response[$this->plugin_slug] = $Nb;
        $H8 = true;
        $UY->mo_oauth_client_update_option("\x6d\157\137\157\141\x75\x74\x68\137\x73\x6c\x65", $H8);
        set_transient("\165\160\x64\x61\x74\145\x5f\160\x6c\x75\147\151\156\163", $Wv);
        return $Wv;
        OKb:
        Ppr:
        goto ec2;
        XSk:
        $H8 = false;
        $UY->mo_oauth_client_update_option("\x6d\x6f\137\x6f\x61\165\164\x68\137\163\154\x65", $H8);
        if (!version_compare($XP, $rd["\156\x65\167\x56\145\162\x73\151\x6f\x6e"], "\74")) {
            goto Uie;
        }
        ini_set("\x6d\x61\x78\x5f\145\170\145\x63\165\164\151\x6f\156\137\x74\151\x6d\145", 600);
        ini_set("\155\x65\155\157\x72\171\x5f\154\151\155\x69\x74", "\61\x30\x32\64\x4d");
        $oO = plugin_dir_path(__FILE__);
        $oO = rtrim($oO, "\x2f");
        $oO = rtrim($oO, "\134");
        $XR = $oO . "\55\142\141\x63\x6b\x75\x70\55" . $XP . "\x2e\172\x69\x70";
        $this->mo_oauth_client_create_backup_dir();
        $YW = $this->getAuthToken();
        $HF = round(microtime(true) * 1000);
        $HF = number_format($HF, 0, '', '');
        $Nb = new stdClass();
        $Nb->slug = $this->slug;
        $Nb->new_version = $rd["\156\145\167\x56\145\162\163\x69\x6f\x6e"];
        $Nb->url = "\x68\x74\164\160\163\x3a\57\x2f\x6d\x69\x6e\x69\x6f\x72\141\x6e\x67\145\56\x63\x6f\x6d";
        $Nb->plugin = $this->plugin_slug;
        $Nb->package = mo_oauth_client_options_plugin_constants::HOSTNAME . "\57\x6d\157\141\x73\x2f\160\154\x75\147\x69\x6e\x2f\144\x6f\167\156\x6c\x6f\141\x64\x2d\x75\x70\x64\x61\164\x65\x3f\x70\x6c\x75\147\x69\x6e\123\154\x75\x67\75" . $this->plugin_slug . "\x26\x6c\151\143\x65\156\x73\x65\120\154\x61\x6e\116\x61\155\x65\x3d" . mo_oauth_client_options_plugin_constants::LICENSE_PLAN_NAME . "\46\x63\x75\x73\x74\x6f\155\x65\x72\x49\x64\75" . $UY->mo_oauth_client_get_option("\155\157\137\x6f\x61\x75\164\150\137\141\144\x6d\x69\156\x5f\143\x75\163\x74\x6f\x6d\x65\x72\x5f\153\145\x79") . "\x26\x6c\151\143\x65\156\x73\145\124\171\160\145\75" . mo_oauth_client_options_plugin_constants::LICENSE_TYPE . "\46\141\165\x74\x68\124\157\x6b\145\156\75" . $YW . "\46\157\164\160\124\x6f\153\x65\156\75" . $HF;
        $Nb->tested = $rd["\x63\x6d\x73\103\157\x6d\x70\141\x74\151\142\151\x6c\x69\164\171\126\145\162\x73\x69\x6f\x6e"];
        $Nb->icons = array("\x31\170" => $rd["\151\143\x6f\156"]);
        $Nb->new_version_changelog = $rd["\x63\x68\141\x6e\147\x65\x6c\x6f\147"];
        $Nb->status_code = $rd["\163\x74\x61\164\x75\163"];
        $UY->mo_oauth_client_update_option("\155\157\x5f\x6f\x61\x75\x74\x68\137\154\151\143\x65\x6e\163\145\x5f\x65\170\x70\x69\162\171\x5f\144\141\164\x65", $rd["\x6c\151\x63\x65\156\145\x45\170\160\151\162\171\x44\141\164\x65"]);
        $Wv->response[$this->plugin_slug] = $Nb;
        set_transient("\x75\160\x64\x61\164\x65\137\160\x6c\165\147\x69\x6e\x73", $Wv);
        return $Wv;
        Uie:
        ec2:
        p1C:
        return $Wv;
    }
    public function mo_oauth_client_check_info($Nb, $bj, $xG)
    {
        global $UY;
        if (!(($bj == "\161\x75\x65\162\171\137\160\x6c\x75\x67\151\x6e\x73" || $bj == "\x70\x6c\165\x67\151\x6e\x5f\x69\156\146\157\162\155\141\x74\151\157\x6e") && isset($xG->slug) && ($xG->slug === $this->slug || $xG->slug === $this->plugin_file))) {
            goto uoH;
        }
        $Se = $this->getRemote();
        remove_filter("\160\x6c\165\x67\151\156\163\137\x61\160\x69", array($this, "\155\157\x5f\157\141\165\164\x68\x5f\x63\154\x69\x65\x6e\164\x5f\x63\150\x65\143\153\x5f\151\156\x66\157"));
        $ZU = plugins_api("\160\x6c\x75\x67\151\x6e\x5f\151\x6e\146\x6f\x72\155\141\x74\x69\x6f\x6e", array("\163\x6c\165\147" => "\155\x69\156\151\157\x72\x61\x6e\147\145\55\154\157\147\x69\x6e\55\x77\x69\164\150\x2d\145\166\x65\55\x6f\x6e\154\x69\x6e\145\x2d\147\x6f\157\147\x6c\145\x2d\146\x61\143\145\x62\157\x6f\153", "\146\x69\x65\x6c\x64\x73" => array("\141\x63\x74\x69\x76\x65\137\x69\156\x73\164\x61\154\x6c\x73" => true, "\x6e\165\155\x5f\162\141\x74\151\156\147\163" => true, "\x72\141\x74\151\156\147" => true, "\162\141\x74\x69\x6e\147\x73" => true, "\x72\145\x76\151\x65\167\163" => true)));
        $wj = false;
        $wL = false;
        $EL = false;
        $j5 = false;
        $hK = '';
        $sW = '';
        if (is_wp_error($ZU)) {
            goto Mlb;
        }
        $wj = $ZU->active_installs;
        $wL = $ZU->rating;
        $EL = $ZU->ratings;
        $j5 = $ZU->num_ratings;
        $hK = $ZU->sections["\x64\145\x73\x63\162\x69\160\x74\151\157\x6e"];
        $sW = $ZU->sections["\162\145\166\x69\x65\x77\x73"];
        Mlb:
        add_filter("\160\154\165\x67\x69\156\x73\x5f\141\x70\x69", array($this, "\155\x6f\137\x6f\141\165\164\x68\x5f\143\154\151\x65\x6e\164\x5f\143\x68\145\143\153\137\x69\156\x66\x6f"), 10, 3);
        if ($Se["\x73\164\x61\164\x75\163"] == "\123\125\x43\103\105\123\123") {
            goto Ybs;
        }
        if (!($Se["\x73\164\141\x74\165\x73"] == "\104\105\116\111\105\104")) {
            goto ikt;
        }
        if (!version_compare($this->current_version, $Se["\156\x65\x77\x56\145\162\163\151\157\x6e"], "\x3c")) {
            goto EyE;
        }
        $g9 = new stdClass();
        $g9->slug = $this->slug;
        $g9->plugin = $this->plugin_slug;
        $g9->name = $Se["\x70\x6c\x75\x67\151\x6e\x4e\141\155\x65"];
        $g9->version = $Se["\x6e\x65\x77\126\145\x72\163\151\x6f\156"];
        $g9->new_version = $Se["\156\145\x77\x56\x65\162\163\151\x6f\156"];
        $g9->tested = $Se["\143\x6d\x73\103\x6f\x6d\160\141\164\151\142\151\154\151\164\171\x56\145\x72\163\x69\x6f\x6e"];
        $g9->requires = $Se["\143\x6d\163\115\151\x6e\126\145\162\163\151\x6f\156"];
        $g9->requires_php = $Se["\x70\x68\160\x4d\151\156\x56\x65\x72\163\x69\157\x6e"];
        $g9->compatibility = array($Se["\x63\155\163\x43\x6f\155\x70\141\164\151\x62\x69\154\x69\x74\x79\x56\x65\x72\163\151\x6f\156"]);
        $g9->url = $Se["\143\x6d\x73\120\x6c\x75\147\x69\156\x55\x72\x6c"];
        $g9->author = $Se["\x70\154\x75\x67\151\156\x41\x75\164\150\x6f\x72"];
        $g9->author_profile = $Se["\160\154\165\x67\x69\x6e\x41\165\x74\150\x6f\162\x50\x72\157\x66\x69\154\x65"];
        $g9->last_updated = $Se["\154\x61\163\164\125\x70\x64\x61\164\145\x64"];
        $g9->banners = array("\154\x6f\167" => $Se["\x62\x61\x6e\156\145\162"]);
        $g9->icons = array("\61\170" => $Se["\x69\x63\157\156"]);
        $g9->sections = array("\x63\150\141\x6e\147\x65\x6c\x6f\x67" => $Se["\x63\x68\x61\156\147\x65\154\157\147"], "\x6c\x69\143\x65\x6e\x73\x65\x5f\x69\x6e\x66\157\x72\x6d\141\164\151\x6f\x6e" => _x($Se["\154\x69\143\145\156\x73\x65\111\x6e\146\157\x72\x6d\x61\164\151\157\156"], "\120\x6c\165\147\x69\156\40\151\156\x73\x74\x61\x6c\154\145\162\x20\163\x65\143\164\x69\x6f\156\x20\x74\151\x74\x6c\145"), "\x64\x65\x73\143\x72\x69\160\164\151\x6f\156" => $hK, "\x52\145\x76\x69\x65\x77\x73" => $sW);
        $g9->external = '';
        $g9->homepage = $Se["\150\x6f\x6d\145\160\x61\147\145"];
        $g9->reviews = true;
        $g9->active_installs = $wj;
        $g9->rating = $wL;
        $g9->ratings = $EL;
        $g9->num_ratings = $j5;
        $UY->mo_oauth_client_update_option("\x6d\157\x5f\157\141\165\x74\150\137\x6c\x69\143\145\x6e\x73\145\x5f\x65\x78\160\x69\x72\x79\137\144\141\164\145", $Se["\x6c\151\x63\145\x6e\x65\x45\170\160\151\x72\x79\104\141\164\145"]);
        return $g9;
        EyE:
        ikt:
        goto OEv;
        Ybs:
        $H8 = false;
        $UY->mo_oauth_client_update_option("\x6d\x6f\137\x6f\141\x75\x74\x68\137\163\154\145", $H8);
        if (!version_compare($this->current_version, $Se["\156\x65\x77\126\145\162\163\x69\157\156"], "\x3c\x3d")) {
            goto Iqs;
        }
        $g9 = new stdClass();
        $g9->slug = $this->slug;
        $g9->name = $Se["\x70\x6c\165\147\x69\156\x4e\x61\155\x65"];
        $g9->plugin = $this->plugin_slug;
        $g9->version = $Se["\156\x65\167\x56\145\x72\163\151\x6f\x6e"];
        $g9->new_version = $Se["\x6e\x65\x77\126\x65\x72\163\151\x6f\156"];
        $g9->tested = $Se["\x63\155\163\x43\x6f\x6d\160\x61\164\x69\142\151\154\151\x74\171\126\145\162\163\151\157\x6e"];
        $g9->requires = $Se["\x63\x6d\163\115\151\x6e\x56\145\162\x73\x69\x6f\x6e"];
        $g9->requires_php = $Se["\160\x68\x70\x4d\151\156\x56\145\x72\163\151\157\156"];
        $g9->compatibility = array($Se["\x63\x6d\163\103\x6f\x6d\x70\141\x74\x69\142\151\154\151\x74\171\126\x65\162\x73\151\x6f\x6e"]);
        $g9->url = $Se["\143\x6d\x73\x50\154\165\x67\151\x6e\125\x72\x6c"];
        $g9->author = $Se["\x70\x6c\x75\147\151\156\x41\x75\164\150\157\x72"];
        $g9->author_profile = $Se["\160\x6c\x75\147\x69\x6e\101\165\x74\x68\157\x72\120\x72\x6f\146\151\154\145"];
        $g9->last_updated = $Se["\154\141\x73\164\125\160\144\141\164\x65\144"];
        $g9->banners = array("\154\x6f\167" => $Se["\142\x61\x6e\156\x65\x72"]);
        $g9->icons = array("\61\x78" => $Se["\151\143\157\156"]);
        $g9->sections = array("\x63\150\x61\156\x67\145\154\157\147" => $Se["\x63\150\141\x6e\x67\145\154\x6f\x67"], "\154\x69\143\145\x6e\163\x65\x5f\x69\x6e\x66\x6f\x72\155\141\164\x69\157\156" => _x($Se["\x6c\151\x63\145\x6e\x73\x65\x49\x6e\146\x6f\x72\x6d\141\x74\151\157\x6e"], "\x50\154\165\x67\x69\x6e\x20\151\156\163\164\141\x6c\x6c\x65\x72\40\x73\x65\143\164\151\x6f\156\40\x74\x69\x74\154\145"), "\x64\145\163\143\162\x69\x70\x74\151\157\156" => $hK, "\x52\145\166\151\145\x77\x73" => $sW);
        $YW = $this->getAuthToken();
        $HF = round(microtime(true) * 1000);
        $HF = number_format($HF, 0, '', '');
        $g9->download_link = mo_oauth_client_options_plugin_constants::HOSTNAME . "\57\x6d\x6f\141\x73\57\x70\154\165\x67\x69\x6e\57\144\x6f\x77\156\x6c\x6f\141\x64\55\x75\x70\x64\x61\x74\x65\x3f\x70\154\x75\147\x69\x6e\123\154\x75\x67\75" . $this->plugin_slug . "\46\x6c\151\x63\145\156\x73\145\120\x6c\x61\156\x4e\x61\x6d\145\75" . mo_oauth_client_options_plugin_constants::LICENSE_PLAN_NAME . "\x26\143\x75\x73\164\157\155\x65\x72\111\x64\75" . $UY->mo_oauth_client_get_option("\x6d\157\137\157\141\165\164\x68\137\x61\144\x6d\x69\x6e\137\x63\165\x73\x74\157\155\145\x72\137\x6b\x65\171") . "\x26\154\x69\x63\x65\156\x73\x65\x54\171\x70\x65\75" . mo_oauth_client_options_plugin_constants::LICENSE_TYPE . "\46\141\165\164\150\124\157\x6b\145\156\75" . $YW . "\x26\x6f\164\x70\124\157\153\x65\156\x3d" . $HF;
        $g9->package = $g9->download_link;
        $g9->external = '';
        $g9->homepage = $Se["\x68\x6f\155\x65\160\141\147\x65"];
        $g9->reviews = true;
        $g9->active_installs = $wj;
        $g9->rating = $wL;
        $g9->ratings = $EL;
        $g9->num_ratings = $j5;
        $UY->mo_oauth_client_update_option("\155\x6f\137\x6f\141\x75\x74\x68\137\x6c\151\143\x65\x6e\x73\x65\137\x65\x78\160\x69\x72\171\x5f\144\141\164\145", $Se["\154\x69\143\x65\x6e\x65\105\170\x70\x69\162\171\104\x61\x74\x65"]);
        return $g9;
        Iqs:
        OEv:
        uoH:
        return $Nb;
    }
    private function getRemote()
    {
        global $UY;
        $UV = $UY->mo_oauth_client_get_option("\x6d\157\137\157\141\165\164\x68\137\x61\144\x6d\x69\x6e\137\143\165\x73\164\157\x6d\x65\x72\x5f\153\145\x79");
        $Sl = $UY->mo_oauth_client_get_option("\155\x6f\x5f\157\141\165\x74\x68\137\x61\144\x6d\151\x6e\137\141\x70\151\137\x6b\145\171");
        $HF = round(microtime(true) * 1000);
        $wD = $UV . number_format($HF, 0, '', '') . $Sl;
        $YW = hash("\163\x68\141\65\x31\x32", $wD);
        $HF = number_format($HF, 0, '', '');
        $pd = array("\160\x6c\165\147\x69\156\x53\154\x75\147" => $this->plugin_slug, "\x6c\x69\x63\x65\x6e\163\x65\120\x6c\x61\156\x4e\141\155\145" => mo_oauth_client_options_plugin_constants::LICENSE_PLAN_NAME, "\x63\165\163\164\157\155\x65\162\111\144" => $UV, "\154\x69\x63\x65\156\x73\x65\x54\171\160\x65" => mo_oauth_client_options_plugin_constants::LICENSE_TYPE);
        $Pd = array("\150\x65\x61\x64\145\x72\x73" => array("\x43\x6f\156\x74\x65\x6e\164\55\124\171\x70\x65" => "\x61\x70\x70\x6c\151\x63\x61\164\151\157\156\x2f\x6a\x73\x6f\x6e\x3b\40\x63\150\x61\162\163\145\164\x3d\165\x74\146\x2d\x38", "\x43\165\x73\x74\x6f\x6d\x65\x72\55\x4b\x65\x79" => $UV, "\124\151\x6d\x65\x73\x74\x61\155\160" => $HF, "\x41\x75\x74\150\157\162\x69\x7a\141\x74\x69\157\156" => $YW), "\x62\x6f\144\171" => json_encode($pd), "\155\x65\164\x68\x6f\144" => "\120\117\123\124", "\144\x61\x74\141\x5f\146\157\162\x6d\141\164" => "\142\x6f\x64\x79", "\163\163\154\166\x65\x72\151\146\171" => false);
        $dc = wp_remote_post($this->update_path, $Pd);
        if (!(!is_wp_error($dc) || wp_remote_retrieve_response_code($dc) === 200)) {
            goto kA9;
        }
        $h1 = json_decode($dc["\142\157\x64\x79"], true);
        return $h1;
        kA9:
        return false;
    }
    private function getAuthToken()
    {
        global $UY;
        $UV = $UY->mo_oauth_client_get_option("\155\157\x5f\x6f\x61\165\164\x68\137\x61\144\155\151\156\137\143\x75\x73\x74\x6f\x6d\x65\162\x5f\153\145\171");
        $Sl = $UY->mo_oauth_client_get_option("\155\157\137\x6f\x61\165\164\x68\137\x61\144\155\x69\156\x5f\x61\160\151\x5f\153\145\171");
        $HF = round(microtime(true) * 1000);
        $wD = $UV . number_format($HF, 0, '', '') . $Sl;
        $YW = hash("\163\x68\141\65\61\x32", $wD);
        return $YW;
    }
    function zipData($T8, $nh)
    {
        if (!(extension_loaded("\172\151\160") && file_exists($T8) && count(glob($T8 . DIRECTORY_SEPARATOR . "\52")) !== 0)) {
            goto bVo;
        }
        $rN = new ZipArchive();
        if (!$rN->open($nh, ZIPARCHIVE::CREATE)) {
            goto iFu;
        }
        $T8 = realpath($T8);
        if (is_dir($T8) === true) {
            goto rvl;
        }
        if (!is_file($T8)) {
            goto yRc;
        }
        $rN->addFromString(basename($T8), file_get_contents($T8));
        yRc:
        goto tnk;
        rvl:
        $bF = new RecursiveDirectoryIterator($T8);
        $bF->setFlags(RecursiveDirectoryIterator::SKIP_DOTS);
        $Bd = new RecursiveIteratorIterator($bF, RecursiveIteratorIterator::SELF_FIRST);
        foreach ($Bd as $Pg) {
            $Pg = realpath($Pg);
            if (is_dir($Pg) === true) {
                goto cQy;
            }
            if (!(is_file($Pg) === true)) {
                goto mtk;
            }
            $rN->addFromString(str_replace($T8 . DIRECTORY_SEPARATOR, '', $Pg), file_get_contents($Pg));
            mtk:
            goto rfY;
            cQy:
            $rN->addEmptyDir(str_replace($T8 . DIRECTORY_SEPARATOR, '', $Pg . DIRECTORY_SEPARATOR));
            rfY:
            JNG:
        }
        VuD:
        tnk:
        iFu:
        return $rN->close();
        bVo:
        return false;
    }
    function mo_oauth_client_plugin_update_message($e_, $dc)
    {
        if (array_key_exists("\163\164\141\x74\x75\163\137\x63\x6f\144\145", $e_)) {
            goto yEx;
        }
        return;
        yEx:
        if ($e_["\x73\x74\x61\x74\x75\163\137\143\157\x64\145"] == "\x53\125\103\x43\x45\123\123") {
            goto hm9;
        }
        if (!($e_["\163\164\x61\x74\165\163\x5f\143\157\x64\x65"] == "\x44\105\x4e\111\105\104")) {
            goto mcc;
        }
        echo sprintf(__($e_["\x6c\151\x63\145\x6e\163\145\137\x69\156\x66\157\162\155\x61\x74\151\x6f\x6e"]));
        mcc:
        goto lmv;
        hm9:
        $Vb = wp_upload_dir();
        $Vm = $Vb["\142\141\163\145\x64\x69\x72"];
        $Vb = rtrim($Vm, "\x2f");
        $oO = str_replace("\x2f", "\134", $Vb) . "\134\142\x61\143\153\x75\x70";
        $XR = "\155\151\156\x69\x6f\x72\141\156\x67\145\x2d\157\141\165\x74\150\x2d\157\151\x64\143\x2d\163\151\156\147\154\145\x2d\x73\x69\147\156\55\x6f\156\55\x62\x61\x63\x6b\x75\x70\55" . $this->current_version;
        $IU = explode("\74\x2f\x75\x6c\x3e", $e_["\x6e\145\x77\x5f\x76\145\162\x73\x69\x6f\x6e\x5f\143\x68\x61\156\x67\x65\154\x6f\x67"]);
        $qM = $IU[0];
        $Lu = $qM . "\x3c\57\x75\x6c\76";
        echo "\x3c\x64\151\166\76\74\x62\76" . __("\x3c\142\x72\x20\x2f\76\x41\x6e\x20\141\165\x74\157\155\141\164\x69\143\40\142\141\x63\153\165\160\x20\157\146\x20\x63\x75\162\x72\145\156\164\x20\166\145\162\163\x69\x6f\x6e\40" . $this->current_version . "\40\x68\x61\163\40\x62\x65\145\x6e\x20\x63\162\x65\141\164\x65\x64\40\141\164\x20\164\x68\145\x20\x6c\157\x63\141\x74\x69\x6f\x6e\40" . $oO . "\40\x77\151\164\x68\40\x74\150\x65\40\156\141\x6d\x65\40\x3c\163\x70\141\156\x20\163\x74\171\154\x65\75\x22\x63\157\x6c\157\162\x3a\x23\x30\x30\67\x33\x61\141\73\42\76" . $XR . "\x3c\57\163\160\x61\156\76\56\40\111\x6e\x20\x63\x61\163\145\x2c\x20\x73\x6f\x6d\x65\164\x68\151\156\x67\40\142\162\145\x61\x6b\x73\40\144\x75\162\151\156\147\40\164\150\145\40\x75\x70\144\x61\x74\145\x2c\40\171\157\x75\x20\x63\x61\156\x20\162\x65\166\145\162\164\40\164\157\40\x79\x6f\165\162\40\x63\x75\162\162\x65\156\164\x20\x76\145\162\x73\x69\157\x6e\x20\142\x79\40\x72\145\x70\154\x61\x63\x69\x6e\147\x20\164\150\x65\x20\x62\x61\143\x6b\x75\160\x20\x75\x73\x69\x6e\x67\x20\106\x54\x50\x20\x61\x63\143\x65\x73\163\x2e", "\155\x69\156\151\157\162\141\156\x67\145\x2d\x6f\141\165\x74\x68\55\157\151\x64\143\x2d\x73\151\x6e\147\x6c\145\x2d\x73\151\147\x6e\55\x6f\156") . "\x3c\x2f\142\76\74\57\144\x69\x76\76\x3c\144\x69\x76\40\x73\x74\x79\154\x65\x3d\42\143\157\x6c\157\162\x3a\x20\x23\x66\x30\60\x3b\42\76\74\x62\76" . __("\74\142\x72\x20\x2f\76\124\x61\x6b\x65\40\x61\40\x6d\x69\x6e\165\x74\145\40\x74\x6f\40\143\150\145\x63\153\40\x74\x68\x65\x20\143\x68\141\156\147\x65\154\157\x67\x20\157\146\40\154\x61\x74\x65\x73\x74\40\166\145\x72\x73\x69\x6f\156\x20\157\146\40\x74\150\145\40\x70\154\x75\147\x69\x6e\x2e\40\110\145\x72\x65\47\163\x20\x77\x68\x79\x20\171\157\165\x20\x6e\x65\x65\144\40\x74\157\40\165\160\x64\141\x74\x65\72", "\155\151\x6e\x69\157\x72\x61\156\x67\x65\x2d\x6f\141\x75\x74\x68\x2d\x6f\151\x64\143\55\x73\x69\156\x67\x6c\145\55\x73\x69\x67\x6e\x2d\x6f\x6e") . "\x3c\x2f\x62\76\74\x2f\x64\x69\x76\76";
        echo "\74\x64\x69\166\40\x73\x74\171\154\x65\x3d\x22\x66\157\x6e\164\55\x77\x65\x69\x67\x68\x74\72\x20\156\x6f\162\155\x61\x6c\x3b\42\x3e" . $Lu . "\x3c\x2f\x64\x69\166\x3e\x3c\142\76\x4e\157\164\x65\72\74\57\142\76\x20\x50\x6c\145\x61\163\145\x20\143\154\151\143\x6b\40\157\156\40\x3c\142\x3e\126\151\145\167\x20\x56\145\162\x73\x69\157\156\x20\x64\x65\164\x61\x69\154\163\74\57\x62\x3e\x20\154\151\156\x6b\x20\x74\x6f\40\147\x65\164\x20\143\157\x6d\x70\154\145\164\145\40\x63\x68\x61\x6e\147\x65\154\157\x67\40\141\156\144\40\x6c\151\x63\145\156\163\145\x20\x69\156\146\x6f\162\155\x61\x74\x69\x6f\x6e\x2e\40\x43\x6c\x69\x63\x6b\x20\157\156\x20\x3c\x62\x3e\125\x70\x64\141\x74\x65\40\116\157\x77\x3c\57\142\x3e\40\154\151\156\153\40\164\x6f\40\165\x70\x64\x61\x74\x65\x20\x74\x68\x65\x20\160\x6c\165\147\x69\156\x20\x74\157\40\154\141\164\145\x73\164\40\x76\145\x72\x73\151\x6f\156\56";
        lmv:
    }
    public function mo_oauth_license_domain_notice()
    {
        echo "\x3c\144\x69\166\x20\151\x64\x3d\42\155\145\163\163\x61\147\x65\42\40\x73\164\171\x6c\145\x3d\x22\142\x61\x63\153\147\x72\x6f\165\156\144\72\x23\146\x66\x65\x38\145\x38\x3b\x20\142\x6f\162\x64\x65\x72\55\x72\141\x64\151\165\163\x3a\x34\x70\170\73\40\x66\157\156\x74\x2d\x73\x69\x7a\x65\72\x31\x33\x70\170\73\x20\x62\x6f\x72\x64\x65\162\72\40\x31\160\170\40\163\157\154\x69\144\40\162\x65\144\x22\x20\x63\154\x61\x73\x73\x3d\x22\x6e\157\x74\151\143\x65\x20\156\157\x74\x69\x63\x65\x20\156\157\x74\151\143\x65\x2d\x77\141\x72\156\151\x6e\147\x22\76\15\xa\11\11\x9\x9\74\151\155\147\x20\163\x72\143\75\x22" . MOC_URL . "\x72\x65\x73\x6f\x75\162\143\145\163\57\x69\155\141\x67\x65\x73\x2f\167\141\162\156\151\156\x67\56\160\156\x67" . "\x22\x20\x63\154\x61\x73\x73\x3d\x22\x61\154\151\147\156\x6c\145\146\x74\x22\40\150\145\x69\x67\x68\x74\x3d\x22\x38\x37\x22\x20\x77\x69\x64\x74\150\75\42\66\x36\x22\x20\x61\x6c\164\x3d\x22\x6d\x69\156\x69\117\162\x61\156\x67\145\x20\x6c\157\147\x6f\42\x20\x73\164\x79\154\145\x3d\42\x6d\141\162\x67\x69\x6e\x3a\62\x70\x78\x20\60\x70\170\x20\60\160\x78\40\x30\x3b\40\150\x65\x69\147\x68\x74\72\65\x30\x70\170\73\40\x77\151\144\x74\150\x3a\x20\65\60\160\x78\x3b\x22\x3e\74\x2f\x69\x6d\147\76\15\12\x9\11\11\x9\74\x68\x33\x20\x73\x74\x79\x6c\145\75\42\146\157\156\164\55\x73\151\172\145\x3a\61\56\x32\x72\145\x6d\73\x20\x6d\x61\x72\x67\x69\x6e\72\40\x31\x36\x2e\62\160\170\x20\x30\40\x31\66\56\x32\160\170\x22\x3e\x6d\151\x6e\151\117\162\141\x6e\147\145\40\117\x41\x75\x74\150\x20\x2f\x20\117\160\x65\156\111\104\40\123\151\156\x67\x6c\x65\x20\123\151\147\x6e\x2d\x4f\x6e\x20\154\x69\143\145\156\163\145\40\x6e\x6f\164\40\146\x6f\165\x6e\x64\x20\146\157\x72\40\x74\150\x69\163\40\144\x6f\x6d\x61\151\x6e\56\74\x2f\150\x33\76\15\xa\x9\x9\11\11\74\160\x20\x73\164\171\154\x65\x20\75\40\42\x66\x6f\x6e\x74\x2d\x73\151\x7a\145\x3a\x31\x34\x70\170\73\x20\x66\157\156\x74\x2d\167\145\151\147\150\x74\x3a\40\65\60\60\73\x22\x3e\15\12\x9\x9\x9\11\11\x59\157\x75\x72\x20\154\x69\x63\145\156\x73\145\40\153\x65\x79\x20\151\163\40\x69\156\166\x61\154\x69\x64\x20\x6f\x72\40\145\170\x70\151\x72\145\144\x2e\40\x41\163\x20\x70\145\x72\40\x6f\x75\162\40\x6c\x69\x63\145\x6e\163\x69\156\147\x20\160\x6f\x6c\x69\x63\x79\40\171\x6f\165\x20\x63\141\x6e\x20\157\156\154\171\x20\x75\x73\x65\40\157\156\x65\40\x6c\151\x63\x65\156\x73\x65\x20\141\x74\40\x6f\x6e\145\x20\x64\157\155\x61\151\156\x20\x61\164\x20\x61\40\164\151\155\145\x2e\40\111\x6e\40\143\141\x73\145\40\171\x6f\165\40\167\141\x6e\x74\40\164\157\40\165\163\x65\x20\164\x68\145\x20\160\154\x75\147\151\x6e\x20\157\x6e\40\x6d\165\154\x74\151\160\x6c\145\x20\x64\x6f\155\141\x69\x6e\163\x20\x61\164\x20\141\40\x74\x69\155\x65\x20\171\157\165\40\x77\x6f\x75\154\x64\x20\156\145\145\x64\x20\164\157\x20\147\x6f\40\x66\157\162\40\x6d\x75\x74\x6c\x74\x69\160\x6c\145\x20\x6c\x69\143\145\x6e\163\145\163\56\40\106\x6f\162\40\155\157\162\145\x20\151\156\x66\157\162\155\x61\164\x69\157\x6e\x20\x70\154\x65\141\163\145\x20\x72\145\x61\143\150\x20\157\x75\164\40\164\x6f\x20\74\x61\40\x68\162\x65\146\x3d\x22\155\x61\151\154\x74\x6f\x3a\157\141\165\164\x68\163\x75\160\160\157\162\x74\100\x78\x65\143\x75\162\x69\x66\x79\56\x63\x6f\x6d\42\x3e\157\x61\165\x74\x68\x73\165\x70\160\x6f\162\x74\100\170\145\x63\x75\162\x69\146\171\x2e\x63\x6f\x6d\x3c\x2f\141\x3e\56\x3c\x62\162\76\x3c\x62\162\x3e\120\x6c\x65\141\x73\x65\x20\x70\165\162\x63\150\x61\x73\x65\40\x61\x20\x6e\x65\x77\x20\154\151\x63\145\156\x73\145\40\153\x65\171\x20\x6f\x72\40\x64\145\141\143\x74\151\x76\141\164\145\40\164\x68\x65\x20\x65\170\x69\163\x74\151\156\147\x20\157\x6e\145\x20\x66\x72\157\x6d\40\141\156\x6f\164\150\x65\162\x20\163\x69\164\145\56\x3c\142\x72\76\74\x62\162\76\x20\x49\146\40\171\157\x75\x20\143\x6f\x6e\164\151\x6e\165\x65\40\x74\x6f\40\x75\x73\x65\40\x74\150\145\x20\160\154\165\147\151\156\40\151\164\x20\x77\151\x6c\154\x20\x72\145\163\x75\154\164\x20\151\156\x20\146\x6f\154\x6c\x6f\x77\151\156\x67\x20\72\55\x20\15\xa\11\x9\11\x9\x3c\57\160\76\xd\xa\11\11\11\x9\x3c\154\x69\x20\x73\x74\171\154\x65\x3d\x22\x6d\x61\x72\x67\151\x6e\x3a\x30\x70\x78\40\55\x32\x70\170\x20\x32\160\x78\x20\x31\63\x70\x78\x22\76\15\12\11\11\11\11\11\x3c\142\76\104\x69\x73\x61\142\x6c\151\156\x67\40\157\146\x20\x61\x64\x6d\x69\x6e\40\141\x63\x63\x65\x73\163\x20\164\157\x20\165\160\144\141\164\x65\40\160\154\165\x67\151\x6e\x20\143\157\x6e\x66\151\147\x75\x72\141\x74\x69\x6f\156\x2e\xd\xa\11\11\x9\11\x3c\57\x6c\x69\x3e\xd\xa\x9\11\x9\x9\74\x6c\151\40\163\164\x79\154\145\x3d\42\x6d\x61\x72\147\x69\156\72\60\x70\170\40\60\x70\170\40\62\160\170\x20\61\x33\160\x78\x22\x3e\15\12\11\x9\x9\11\11\x44\151\x73\141\x62\x6c\151\156\147\40\157\x66\40\x53\123\117\40\157\x6e\40\x74\150\151\x73\40\144\157\155\x61\151\156\56\x3c\57\142\76\xd\xa\x9\x9\x9\11\74\57\x6c\x69\76\xd\xa\x9\x9\x9\x9\74\x62\x72\76\15\12\11\11\x9\x20\x20\x3c\x2f\144\151\166\76";
    }
    public function mo_oauth_client_dismiss_notice()
    {
        global $UY;
        if (!empty($_GET["\x6d\157\157\141\x75\164\150\143\x6c\x69\145\x6e\x74\x2d\144\151\163\x6d\x69\163\163"])) {
            goto jOU;
        }
        return;
        jOU:
        if (wp_verify_nonce($_GET["\x6d\x6f\157\141\x75\x74\150\x63\154\151\145\x6e\164\x2d\144\x69\x73\x6d\151\x73\163"], "\157\141\x75\164\x68\55\x63\x6c\x69\x65\156\x74\55\x64\151\x73\155\x69\x73\163")) {
            goto g4u;
        }
        return;
        g4u:
        if (!(isset($_GET["\155\157\x6f\141\x75\x74\x68\x63\x6c\x69\145\x6e\x74\55\144\151\163\x6d\x69\163\x73"]) && wp_verify_nonce($_GET["\x6d\x6f\x6f\x61\165\x74\150\143\x6c\x69\x65\156\164\x2d\144\x69\163\155\x69\163\x73"], "\157\141\x75\x74\150\x2d\x63\x6c\x69\145\x6e\x74\x2d\144\151\x73\155\151\x73\163"))) {
            goto Dee;
        }
        $D8 = new DateTime();
        $D8->modify("\x2b\x31\40\x64\141\x79");
        $UY->mo_oauth_client_update_option("\155\157\55\157\x61\165\x74\x68\55\x63\154\151\145\x6e\164\x2d\x70\154\x75\x67\151\x6e\x2d\164\x69\x6d\x65\x72", $D8);
        Dee:
    }
    function mo_oauth_client_create_backup_dir()
    {
        $oO = plugin_dir_path(__FILE__);
        $oO = rtrim($oO, "\x2f");
        $oO = rtrim($oO, "\134");
        $e_ = get_plugin_data(__FILE__);
        $y7 = $e_["\x54\145\170\164\104\x6f\x6d\141\151\156"];
        $Vb = wp_upload_dir();
        $Vm = $Vb["\x62\141\163\145\144\x69\162"];
        $Vb = rtrim($Vm, "\x2f");
        if (is_writable($Vb)) {
            goto gIK;
        }
        return;
        gIK:
        $mY = $Vb . DIRECTORY_SEPARATOR . "\142\141\x63\153\165\160" . DIRECTORY_SEPARATOR . $y7 . "\x2d\x62\x61\x63\x6b\x75\160\55" . $this->current_version;
        if (file_exists($mY)) {
            goto E8u;
        }
        mkdir($mY, 0777, true);
        E8u:
        $T8 = $oO;
        $nh = $mY;
        $this->mo_oauth_client_copy_files_to_backup_dir($T8, $nh);
    }
    function mo_oauth_client_copy_files_to_backup_dir($oO, $mY)
    {
        if (!is_dir($oO)) {
            goto v0x;
        }
        $Lh = scandir($oO);
        v0x:
        if (!empty($Lh)) {
            goto ARt;
        }
        return;
        ARt:
        foreach ($Lh as $Df) {
            if (!($Df == "\x2e" || $Df == "\x2e\56")) {
                goto o5m;
            }
            goto vSo;
            o5m:
            $Q9 = $oO . DIRECTORY_SEPARATOR . $Df;
            $FH = $mY . DIRECTORY_SEPARATOR . $Df;
            if (is_dir($Q9)) {
                goto Kzf;
            }
            copy($Q9, $FH);
            goto A9E;
            Kzf:
            if (file_exists($FH)) {
                goto kdd;
            }
            mkdir($FH, 0777, true);
            kdd:
            $this->mo_oauth_client_copy_files_to_backup_dir($Q9, $FH);
            A9E:
            vSo:
        }
        wzo:
    }
}
function mo_oauth_client_update()
{
    global $UY;
    $Dr = plugin_basename(dirname(__FILE__) . "\x2f\155\157\137\x6f\x61\165\x74\150\137\163\145\x74\x74\x69\156\147\163\56\160\150\160");
    if (!($UY->mo_oauth_client_get_option("\x6d\157\x5f\157\141\x75\164\150\x5f\143\154\151\145\156\164\137\x75\x70\144\141\x74\x65\x5f\x63\x68\145\x63\x6b\137\167\x70\137\x36\137\x38") !== "\x74\x72\x75\145")) {
        goto zXV;
    }
    $lX = get_site_transient("\x75\x70\x64\x61\x74\145\137\160\x6c\x75\x67\151\156\x73");
    if (!isset($lX->response[$Dr])) {
        goto uG2;
    }
    unset($lX->response[$Dr]);
    uG2:
    set_site_transient("\x75\160\x64\x61\164\x65\137\x70\x6c\x75\x67\x69\x6e\163", $lX);
    $UY->mo_oauth_client_update_option("\155\157\x5f\157\x61\x75\164\150\x5f\143\154\x69\145\156\164\x5f\x75\160\x64\x61\164\145\x5f\x63\150\145\x63\x6b\x5f\x77\x70\x5f\x36\137\70", "\164\x72\x75\145");
    zXV:
    $gL = $UY->get_plugin_config()->get_current_config();
    $Qb = time();
    if (empty($gL["\155\x6f\137\144\164\145\x5f\x64\x61\x74\141"])) {
        goto sOL;
    }
    $Qb = strtotime($UY->mooauthdecrypt($gL["\x6d\x6f\137\x64\x74\145\x5f\x64\x61\x74\x61"]));
    sOL:
    $M2 = mo_oauth_client_options_plugin_constants::HOSTNAME;
    $Ty = mo_oauth_client_options_plugin_constants::Version;
    $eU = $M2 . "\57\x6d\x6f\x61\163\57\x61\x70\x69\57\160\x6c\165\x67\151\156\57\155\145\164\141\x64\x61\x74\141";
    $z5 = new mo_oauth_client_update_framework($Ty, $eU, $Dr);
    add_action("\x69\x6e\x5f\x70\154\165\147\x69\156\137\165\160\144\141\x74\x65\137\x6d\x65\x73\x73\x61\x67\145\x2d{$Dr}", array($z5, "\155\x6f\x5f\157\x61\x75\x74\150\137\143\x6c\151\x65\156\164\137\160\154\165\x67\x69\x6e\x5f\165\x70\144\141\164\x65\137\155\x65\163\x73\141\147\145"), 10, 2);
    $mn = new SignInSettingsSettings();
    $gL = $mn->get_config_option();
    if ($UY->mo_oauth_is_cld()) {
        goto S0M;
    }
    if (!has_action("\155\157\x5f\x64\157\155\x69\x61\156\x5f\x63\150\145\x63\153\145\162")) {
        goto K3S;
    }
    do_action("\155\x6f\x5f\144\x6f\155\151\141\156\137\x63\x68\x65\143\153\x65\x72");
    return;
    K3S:
    add_action("\x61\144\x6d\151\x6e\x5f\x68\x65\141\144", array($z5, "\x6d\157\137\157\141\165\x74\x68\137\154\x69\x63\145\156\x73\145\x5f\x64\x6f\155\x61\151\x6e\137\x6e\x6f\x74\151\143\x65"));
    S0M:
    add_action("\141\x64\x6d\x69\156\137\x6e\157\x74\151\x63\145\163", array($z5, "\155\157\x5f\157\x61\165\164\150\x5f\143\x6c\x69\x65\x6e\x74\x5f\x64\151\163\x6d\151\x73\163\137\156\x6f\x74\x69\143\145"), 50);
    if (!$UY->mo_oauth_client_get_option("\155\157\x5f\x6f\x61\x75\x74\x68\x5f\x73\x6c\x65")) {
        goto vGe;
    }
    $UY->mo_oauth_client_update_option("\x6d\x6f\x5f\157\x61\165\164\150\x5f\x73\154\145\x5f\x6d\x65\163\x73\141\x67\145", "\x59\157\165\x72\x20\117\x41\165\164\150\40\x2f\40\x4f\160\145\156\x49\104\40\103\157\x6e\x6e\145\x63\x74\40\160\x6c\165\147\x69\x6e\40\x6c\151\143\x65\156\x73\145\x20\150\141\163\40\x62\x65\x65\156\x20\145\170\x70\151\162\x65\144\56\x20\x59\157\165\x20\141\x72\145\x20\155\151\163\x73\x69\156\x67\40\x6f\165\x74\x20\x6f\156\x20\x75\x70\144\x61\164\145\x73\40\141\156\144\x20\163\x75\x70\160\157\162\x74\x21\x20\120\x6c\145\x61\x73\145\40\x3c\x61\x20\150\162\145\146\75\42" . mo_oauth_client_options_plugin_constants::HOSTNAME . "\57\155\157\x61\163\x2f\154\157\147\x69\156\77\162\x65\x64\151\x72\x65\143\164\125\162\x6c\75" . mo_oauth_client_options_plugin_constants::HOSTNAME . "\57\x6d\x6f\141\x73\57\141\x64\155\x69\156\57\143\165\163\164\157\155\145\x72\57\x6c\151\x63\145\156\163\145\162\145\156\x65\x77\141\x6c\163\x3f\162\145\156\x65\167\x61\154\x72\x65\161\x75\145\x73\x74\75" . mo_oauth_client_options_plugin_constants::LICENSE_TYPE . "\x20\x22\40\164\x61\162\x67\145\x74\x3d\x22\137\x62\x6c\x61\156\153\42\x3e\74\142\x3e\x43\x6c\x69\x63\153\x20\x48\145\x72\x65\x3c\x2f\x62\x3e\74\57\141\76\x20\164\157\40\162\x65\x6e\145\x77\x20\164\x68\145\40\x53\x75\160\x70\x6f\162\x74\x20\x61\156\x64\40\115\141\151\156\164\145\156\141\x63\145\x20\160\x6c\141\156\56");
    vGe:
}
