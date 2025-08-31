<?php


if (defined("\101\102\123\x50\101\124\x48")) {
    goto lhu;
}
exit;
lhu:
spl_autoload_register("\155\157\x5f\157\141\165\x74\150\137\x63\154\x69\145\156\x74\x5f\x6c\151\x63\x65\156\163\145\x5f\143\x6c\x61\x73\163\145\x73\137\141\x75\x74\x6f\154\157\141\144\145\162");
function mo_oauth_client_license_classes_autoloader($fU)
{
    $Nr = "\115\x6f\x4f\x61\x75\x74\150\x43\x6c\151\145\x6e\x74\x5c\x4c\x69\143\145\156\x73\145\x4c\x69\142\x72\x61\162\171";
    if (!(strpos($fU, $Nr) !== 0)) {
        goto lXq;
    }
    return;
    lXq:
    $os = __DIR__ . DIRECTORY_SEPARATOR . "\163\x72\x63";
    $R1 = strtolower(str_replace("\134", DIRECTORY_SEPARATOR, substr($fU, strlen($Nr))));
    $Cz = strrchr($R1, DIRECTORY_SEPARATOR);
    $oy = "\143\154\141\x73\163\x2d" . str_replace("\137", "\x2d", str_replace(DIRECTORY_SEPARATOR, '', $Cz)) . "\x2e\x70\x68\x70";
    $IK = str_replace($Cz, DIRECTORY_SEPARATOR . $oy, $R1);
    $hb = $os . $IK;
    if (!file_exists($hb)) {
        goto UWt;
    }
    require_once $hb;
    UWt:
}
