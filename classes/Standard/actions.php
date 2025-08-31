<?php


use MoOauthClient\MO_Oauth_Debug;
function mo_oauth_client_auto_redirect_external_after_wp_logout($gw)
{
    MO_Oauth_Debug::mo_oauth_log("\x49\x6e\163\x69\144\145\x20\x77\160\40\x6c\157\147\157\165\164");
    global $UY;
    $gL = $UY->get_plugin_config();
    if (!has_action("\155\157\x5f\x6f\141\165\x74\150\x5f\x64\x65\163\x74\162\157\x79\x5f\164\x6f\x6b\x65\156\x5f\x63\157\x6f\153\x69\145")) {
        goto GD7;
    }
    do_action("\x6d\157\x5f\x6f\x61\165\x74\x68\137\x64\x65\x73\164\x72\x6f\x79\x5f\x74\157\x6b\145\x6e\137\x63\x6f\157\153\151\145");
    GD7:
    if (!isset($_COOKIE["\x74\145\x73\x74\137\143\x6f\x6f\x6b\x69\x65"])) {
        goto xDI;
    }
    setcookie("\x74\x65\163\164\137\x63\x6f\157\x6b\151\x65", '', time() - 3600, "\57");
    unset($_COOKIE["\164\145\x73\x74\137\143\x6f\157\x6b\151\145"]);
    xDI:
    if (!(!empty($gL->get_config("\141\146\164\x65\162\137\x6c\157\x67\x6f\165\x74\x5f\x75\162\154")) && (isset($_COOKIE["\155\x6f\x5f\157\141\165\164\x68\137\154\157\x67\151\156\x5f\x61\x70\160\x5f\x73\x65\x73\163\151\157\156"]) && $_COOKIE["\155\157\137\157\x61\x75\164\150\x5f\154\157\147\151\156\137\141\x70\x70\x5f\163\x65\163\x73\151\157\156"] != "\x6e\157\156\145"))) {
        goto UZc;
    }
    $user = get_userdata($gw);
    $gv = $gL->get_config("\x61\146\x74\x65\162\137\x6c\x6f\147\x6f\x75\x74\x5f\x75\x72\x6c");
    MO_Oauth_Debug::mo_oauth_log("\165\x73\x65\162\40\75\x3d\76\x20");
    MO_Oauth_Debug::mo_oauth_log($gw);
    $Gx = get_user_meta($gw, "\x6d\157\x5f\157\141\165\x74\x68\x5f\x63\154\x69\145\x6e\164\x5f\154\141\x73\x74\x5f\151\144\137\x74\157\153\145\156", true);
    MO_Oauth_Debug::mo_oauth_log("\x69\144\x20\164\157\x6b\145\156\x20\75\x3d\x3e\x20");
    MO_Oauth_Debug::mo_oauth_log($Gx);
    $gv = str_replace("\x23\x23\x69\x64\x5f\164\x6f\153\145\x6e\43\43", $Gx, $gv);
    $gv = str_replace("\x23\x23\155\157\137\x70\157\x73\x74\137\154\x6f\x67\x6f\x75\164\137\165\162\151\x23\x23", site_url(), $gv);
    do_action("\155\x6f\x5f\157\x61\165\x74\x68\137\x72\145\x64\151\x72\145\143\x74\x5f\157\x61\165\x74\x68\x5f\165\163\x65\162\x73", $user, $gv);
    setcookie("\x6d\157\x5f\x6f\141\165\x74\x68\137\x6c\157\x67\x69\x6e\137\x61\160\160\137\163\x65\x73\x73\151\157\156", "\156\x6f\156\x65", null, "\x2f", '', true, true);
    MO_Oauth_Debug::mo_oauth_log("\x52\x65\144\x69\162\145\x63\x74\40\125\x52\114\40\x61\146\164\145\162\x20\x6c\x6f\147\157\165\x74\x3a\40" . $gv);
    wp_redirect($gv);
    exit;
    UZc:
}
function mo_oauth_client_auto_redirect_external_after_logout($EO, $J3, $user)
{
    MO_Oauth_Debug::mo_oauth_log("\x49\156\x73\x69\x64\x65\x20\x6c\x6f\x67\x6f\x75\x74\40\x72\145\144\x69\x72\145\143\164");
    $UY = new \MoOauthClient\Standard\MOUtils();
    $gL = $UY->get_plugin_config();
    if (!(!empty($gL->get_config("\141\146\164\x65\x72\x5f\x6c\x6f\x67\x6f\165\164\137\165\x72\154")) && (isset($_COOKIE["\x6d\x6f\137\157\x61\x75\164\150\x5f\154\157\147\x69\156\137\x61\x70\160\x5f\163\x65\163\163\151\157\156"]) && $_COOKIE["\x6d\157\x5f\x6f\x61\165\164\x68\137\x6c\x6f\147\151\156\x5f\x61\160\x70\x5f\163\145\x73\163\151\x6f\x6e"] != "\156\x6f\156\145"))) {
        goto nws;
    }
    $gv = $gL->get_config("\141\x66\x74\145\x72\x5f\154\x6f\x67\x6f\x75\x74\x5f\165\162\x6c");
    $gw = $user->ID;
    $Gx = get_user_meta($gw, "\155\x6f\x5f\157\x61\x75\x74\150\x5f\x63\x6c\x69\x65\156\x74\x5f\x6c\141\163\x74\x5f\151\x64\137\164\157\153\145\156", true);
    $gv = str_replace("\43\43\x69\x64\x5f\164\x6f\153\x65\156\x23\43", $Gx, $gv);
    $gv = str_replace("\x23\43\155\157\x5f\160\157\x73\x74\137\x6c\x6f\x67\157\165\x74\137\x75\162\151\43\x23", site_url(), $gv);
    do_action("\155\157\137\x6f\x61\x75\x74\150\x5f\162\x65\x64\x69\x72\x65\143\x74\x5f\x6f\141\165\x74\150\x5f\165\x73\145\162\x73", $user, $gv);
    setcookie("\155\x6f\x5f\157\141\165\x74\150\x5f\154\157\147\x69\x6e\137\141\160\160\x5f\163\x65\163\163\151\x6f\x6e", "\156\157\156\x65", null, "\57", '', true, true);
    wp_redirect($gv);
    exit;
    nws:
    return $EO;
}
add_filter("\167\x70\137\154\x6f\x67\x6f\165\x74", "\155\x6f\137\x6f\141\165\x74\150\137\x63\154\x69\x65\x6e\x74\137\141\165\164\157\x5f\x72\145\144\151\162\145\x63\x74\x5f\x65\170\x74\x65\162\x6e\141\x6c\x5f\x61\x66\x74\x65\x72\137\167\160\x5f\154\x6f\x67\157\165\x74", 10, 1);
add_filter("\x6c\157\x67\x6f\165\164\x5f\162\145\144\x69\162\x65\x63\x74", "\155\x6f\x5f\x6f\x61\165\164\150\137\143\x6c\151\145\x6e\x74\137\141\165\x74\157\137\162\x65\144\151\162\145\x63\164\x5f\145\170\x74\x65\162\156\x61\x6c\x5f\141\x66\x74\x65\x72\137\154\157\x67\157\165\164", 10, 3);
