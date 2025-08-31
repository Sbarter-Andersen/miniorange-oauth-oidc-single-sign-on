<?php


if (defined("\101\x42\123\120\101\124\x48")) {
    goto s8x;
}
exit;
s8x:
define("\115\117\103\137\x44\111\122", plugin_dir_path(__FILE__));
define("\x4d\117\x43\137\125\122\114", plugin_dir_url(__FILE__));
define("\x4d\x4f\x5f\125\x49\104", "\104\106\x38\126\113\112\x4f\65\106\x44\110\132\x41\x52\102\x52\x35\132\x44\123\x32\126\65\112\x36\x36\125\x32\x4e\104\122");
define("\115\x4f\x5f\117\101\x55\x54\110\x5f\x43\x4c\x49\105\x4e\x54\x5f\x50\x4c\125\x47\111\x4e\x5f\x44\111\122", plugin_dir_path(__FILE__));
require_once MOC_DIR . "\151\156\x63\154\x75\144\145\x73\x2f\x6c\151\x62\x2f\x6d\x6f\x2d\157\160\x74\x69\157\156\x73\x2d\145\x6e\165\155\x2e\x70\150\x70";
define( "\x56\x45\122\123\111\117\116", MoOauthClientVersionTypes::MO_PREMIUM_VERSION );
mo_oauth_include_file(MOC_DIR . "\x2f\x63\154\141\x73\163\145\163\x2f\x63\x6f\x6d\155\157\x6e");
mo_oauth_include_file(MOC_DIR . "\x2f\143\x6c\141\x73\163\x65\x73\57\x46\x72\x65\x65");
mo_oauth_include_file(MOC_DIR . "\x2f\x63\154\x61\x73\x73\x65\163\57\x53\164\x61\x6e\x64\x61\162\x64");
mo_oauth_include_file(MOC_DIR . "\57\x63\x6c\x61\163\163\145\x73\x2f\120\x72\x65\155\151\165\x6d");
mo_oauth_include_file(MOC_DIR . "\x2f\143\x6c\x61\x73\163\145\163\x2f\x45\156\164\x65\x72\x70\x72\151\163\x65");
function mo_oauth_get_dir_contents($WU, &$rF = array())
{
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($WU, RecursiveDirectoryIterator::KEY_AS_PATHNAME), RecursiveIteratorIterator::CHILD_FIRST) as $Pg => $L9) {
        if (!($L9->isFile() && $L9->isReadable())) {
            goto DUj;
        }
        $rF[$Pg] = realpath($L9->getPathname());
        DUj:
        R3A:
    }
    sr2:
    return $rF;
}
function mo_oauth_get_sorted_files($WU)
{
    $w6 = mo_oauth_get_dir_contents($WU);
    $rJ = array();
    $O5 = array();
    foreach ($w6 as $Pg => $iT) {
        if (!(strpos($iT, "\x2e\x70\150\x70") !== false)) {
            goto xAV;
        }
        if (strpos($iT, "\x49\156\x74\145\x72\146\141\x63\x65") !== false) {
            goto c3c;
        }
        $O5[$Pg] = $iT;
        goto ORA;
        c3c:
        $rJ[$Pg] = $iT;
        ORA:
        xAV:
        Idz:
    }
    jlH:
    return array("\x69\156\x74\145\162\146\141\x63\x65\163" => $rJ, "\143\154\x61\163\163\145\x73" => $O5);
}
function mo_oauth_include_file($WU)
{
    if (is_dir($WU)) {
        goto v7f;
    }
    return;
    v7f:
    $WU = mo_oauth_sane_dir_path($WU);
    $um = realpath($WU);
    if (!(false !== $um && !is_dir($WU))) {
        goto o0R;
    }
    return;
    o0R:
    $qo = mo_oauth_get_sorted_files($WU);
    mo_oauth_require_all($qo["\x69\x6e\x74\x65\162\x66\141\143\x65\x73"]);
    mo_oauth_require_all($qo["\143\x6c\141\x73\163\x65\x73"]);
}
function mo_oauth_require_all($w6)
{
    foreach ($w6 as $Pg => $iT) {
        require_once $iT;
        fjs:
    }
    lES:
}
function mo_oauth_is_valid_file($PP)
{
    return '' !== $PP && "\56" !== $PP && "\56\56" !== $PP;
}
function mo_oauth_get_valid_html($mE = array())
{
    $F3 = array("\163\x74\162\x6f\x6e\x67" => array(), "\x65\155" => array(), "\x62" => array(), "\x69" => array(), "\x61" => array("\150\x72\x65\146" => array(), "\164\141\162\x67\x65\x74" => array()));
    if (empty($mE)) {
        goto Nd7;
    }
    return array_merge($mE, $F3);
    Nd7:
    return $F3;
}
function mo_oauth_get_version_number()
{
    $sP = get_file_data(MOC_DIR . "\x2f\x6d\x6f\x5f\157\x61\x75\164\150\137\x73\x65\x74\164\x69\156\x67\163\56\160\x68\x70", ["\126\145\x72\x73\x69\157\x6e"], "\x70\154\x75\147\151\x6e");
    $xU = isset($sP[0]) ? $sP[0] : '';
    return $xU;
}
function mo_oauth_sane_dir_path($WU)
{
    return str_replace("\57", DIRECTORY_SEPARATOR, $WU);
}
if (!function_exists("\155\x6f\x5f\x6f\x61\165\x74\x68\137\x69\x73\x5f\x72\x65\x73\164")) {
    function mo_oauth_is_rest()
    {
        $Hv = rest_get_url_prefix();
        if (!(defined("\122\105\x53\124\137\122\x45\121\x55\105\x53\124") && REST_REQUEST || isset($_GET["\x72\x65\163\164\x5f\162\157\165\x74\x65"]) && strpos(trim(sanitize_text_field(wp_unslash($_GET["\x72\145\x73\x74\137\162\157\165\164\x65"])), "\x5c\x2f"), $Hv, 0) === 0)) {
            goto Gc7;
        }
        return true;
        Gc7:
        global $ap;
        if (!($ap === null)) {
            goto Q7K;
        }
        $ap = new WP_Rewrite();
        Q7K:
        $Zw = wp_parse_url(trailingslashit(rest_url()));
        $ZN = wp_parse_url(add_query_arg(array()));
        return strpos($ZN["\160\141\x74\150"], $Zw["\160\x61\x74\x68"], 0) === 0;
    }
}
