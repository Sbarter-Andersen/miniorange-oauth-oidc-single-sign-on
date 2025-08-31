<?php


namespace MoOauthClient\GrantTypes;

class JWSVerify
{
    public $algo;
    public function __construct($qq = '')
    {
        if (!empty($qq)) {
            goto pcn;
        }
        return;
        pcn:
        $qq = explode("\x53", $qq);
        if (!(!is_array($qq) || 2 !== count($qq))) {
            goto ac0;
        }
        return \WP_Error("\151\x6e\166\x61\154\x69\144\137\x73\x69\147\x6e\141\x74\165\x72\x65", __("\x54\150\145\40\x53\151\x67\x6e\141\164\165\162\x65\40\163\145\x65\x6d\x73\x20\164\157\40\x62\145\40\x69\x6e\x76\141\x6c\x69\x64\40\157\162\40\x75\x6e\163\165\160\160\x6f\162\x74\145\x64\x2e"));
        ac0:
        if ("\110" === $qq[0]) {
            goto MhR;
        }
        if ("\x52" === $qq[0]) {
            goto I0F;
        }
        return \WP_Error("\151\x6e\166\141\154\x69\144\x5f\x73\x69\147\156\141\x74\x75\162\145", __("\124\150\145\x20\163\x69\x67\x6e\x61\x74\165\162\x65\40\141\x6c\147\x6f\162\x69\x74\x68\155\x20\163\145\x65\155\x73\x20\164\157\40\142\145\40\x75\x6e\163\x75\x70\160\157\x72\164\145\144\x20\157\x72\x20\x69\156\166\141\154\x69\144\56"));
        goto Qcj;
        MhR:
        $this->algo["\x61\x6c\x67"] = "\x48\123\101";
        goto Qcj;
        I0F:
        $this->algo["\x61\154\147"] = "\x52\123\x41";
        Qcj:
        $this->algo["\x73\x68\x61"] = $qq[1];
    }
    private function validate_hmac($KG = '', $Ht = '', $er = '')
    {
        if (!(empty($KG) || empty($er))) {
            goto R5X;
        }
        return false;
        R5X:
        $kd = $this->algo["\x73\x68\x61"];
        $kd = "\x73\150\141" . $kd;
        $n7 = \hash_hmac($kd, $KG, $Ht, true);
        return hash_equals($n7, $er);
    }
    private function validate_rsa($KG = '', $sB = '', $er = '')
    {
        if (!(empty($KG) || empty($er))) {
            goto GNU;
        }
        return false;
        GNU:
        $kd = $this->algo["\x73\150\x61"];
        $PE = '';
        $MU = explode("\x2d\55\55\x2d\55", $sB);
        if (preg_match("\x2f\134\x72\134\x6e\x7c\x5c\x72\x7c\134\156\x2f", $MU[2])) {
            goto Uui;
        }
        $ph = "\x2d\x2d\55\x2d\55" . $MU[1] . "\x2d\x2d\x2d\x2d\x2d\xa";
        $eE = 0;
        ZEC:
        if (!($e7 = substr($MU[2], $eE, 64))) {
            goto D2y;
        }
        $ph .= $e7 . "\12";
        $eE += 64;
        goto ZEC;
        D2y:
        $ph .= "\x2d\55\x2d\x2d\55" . $MU[3] . "\55\x2d\55\x2d\x2d\xa";
        $PE = $ph;
        goto qVj;
        Uui:
        $PE = $sB;
        qVj:
        $rf = false;
        switch ($kd) {
            case "\62\65\66":
                $rf = openssl_verify($KG, $er, $PE, OPENSSL_ALGO_SHA256);
                goto Ikt;
            case "\63\x38\x34":
                $rf = openssl_verify($KG, $er, $PE, OPENSSL_ALGO_SHA384);
                goto Ikt;
            case "\65\x31\62":
                $rf = openssl_verify($KG, $er, $PE, OPENSSL_ALGO_SHA512);
                goto Ikt;
            default:
                $rf = false;
                goto Ikt;
        }
        NaH:
        Ikt:
        return $rf;
    }
    public function verify($KG = '', $Ht = '', $er = '')
    {
        if (!(empty($KG) || empty($er))) {
            goto tO2;
        }
        return false;
        tO2:
        $qq = $this->algo["\141\x6c\x67"];
        switch ($qq) {
            case "\110\123\x41":
                return $this->validate_hmac($KG, $Ht, $er);
            case "\122\x53\x41":
                return @$this->validate_rsa($KG, $Ht, $er);
            default:
                return false;
        }
        HyP:
        cjm:
    }
}
