<?php


namespace MoOauthClient\GrantTypes;

use MoOauthClient\GrantTypes\JWSVerify;
use MoOauthClient\GrantTypes\Crypt_RSA;
use MoOauthClient\GrantTypes\Math_BigInteger;
class JWTUtils
{
    const HEADER = "\x48\x45\101\x44\105\x52";
    const PAYLOAD = "\120\x41\x59\x4c\x4f\x41\104";
    const SIGN = "\x53\x49\107\116";
    private $jwt;
    private $decoded_jwt;
    public function __construct($dx)
    {
        $dx = \explode("\56", $dx);
        if (!(3 > count($dx))) {
            goto Gpt;
        }
        return new \WP_Error("\151\156\x76\x61\x6c\x69\144\137\x6a\x77\164", __("\x4a\127\124\x20\x52\145\x63\145\151\166\145\144\x20\x69\163\40\x6e\x6f\164\x20\x61\40\x76\141\154\151\144\x20\112\127\124"));
        Gpt:
        $this->jwt = $dx;
        $vL = $this->get_jwt_claim('', self::HEADER);
        $ym = $this->get_jwt_claim('', self::PAYLOAD);
        $this->decoded_jwt = array("\x68\x65\x61\x64\145\x72" => $vL, "\160\x61\x79\154\x6f\141\x64" => $ym);
    }
    private function get_jwt_claim($Lz = '', $AH = '')
    {
        global $UY;
        $r0 = '';
        switch ($AH) {
            case self::HEADER:
                $r0 = $this->jwt[0];
                goto wQW;
            case self::PAYLOAD:
                $r0 = $this->jwt[1];
                goto wQW;
            case self::SIGN:
                return $this->jwt[2];
            default:
                $UY->handle_error("\103\x61\x6e\x6e\x6f\164\40\106\151\x6e\x64\40" . $AH . "\40\x69\156\40\x74\150\x65\40\112\x57\x54");
                $kC = "\x43\141\x6e\156\157\164\x20\x46\151\156\x64\x20" . $AH . "\40\x69\156\x20\164\150\145\40\x4a\127\124";
                wp_die(wp_kses($kC, \mo_oauth_get_valid_html()));
        }
        EAZ:
        wQW:
        $r0 = json_decode($UY->base64url_decode($r0), true);
        if (!(!$r0 || empty($r0))) {
            goto kkG;
        }
        return null;
        kkG:
        return empty($Lz) ? $r0 : (isset($r0[$Lz]) ? $r0[$Lz] : null);
    }
    public function check_algo($GK = '')
    {
        global $UY;
        $t9 = $this->get_jwt_claim("\141\x6c\x67", self::HEADER);
        $t9 = explode("\123", $t9);
        if (isset($t9[0])) {
            goto acB;
        }
        $kC = "\x49\156\x76\x61\x6c\151\144\x20\x52\145\163\x70\157\156\x73\x65\x20\122\x65\x63\x65\151\166\x65\x64\x20\x66\162\157\155\40\x4f\101\165\x74\x68\57\117\160\x65\x6e\x49\x44\x20\120\162\x6f\x76\x69\144\145\162\56";
        $UY->handle_error($kC);
        wp_die(wp_kses($kC, \mo_oauth_get_valid_html()));
        acB:
        switch ($t9[0]) {
            case "\x48":
                return "\x48\x53\x41" === $GK;
            case "\122":
                return "\x52\123\x41" === $GK;
            default:
                return false;
        }
        v2X:
        I0Y:
    }
    public function verify($Ht = '')
    {
        global $UY;
        if (!empty($Ht)) {
            goto hXc;
        }
        return false;
        hXc:
        $mr = $this->get_jwt_claim("\x65\170\x70", self::PAYLOAD);
        if (!(is_null($mr) || time() > $mr)) {
            goto ihq;
        }
        $sz = "\x4a\127\x54\40\150\141\163\x20\142\145\x65\156\x20\x65\170\160\x69\162\145\144\x2e\40\120\154\x65\141\163\145\x20\164\162\x79\x20\114\157\147\147\151\x6e\147\40\151\156\40\141\147\141\151\156\x2e";
        $UY->handle_error($sz);
        wp_die(wp_kses($sz, \mo_oauth_get_valid_html()));
        ihq:
        $Jk = $this->get_jwt_claim("\156\142\146", self::PAYLOAD);
        if (!(!is_null($Jk) || time() < $Jk)) {
            goto nBn;
        }
        $tj = "\111\164\x20\151\x73\x20\x74\x6f\x6f\40\x65\141\x72\154\x79\40\164\x6f\40\x75\163\145\40\x74\150\151\163\40\112\127\124\56\x20\120\x6c\x65\x61\x73\x65\40\164\x72\x79\x20\114\x6f\147\147\x69\156\147\x20\151\x6e\x20\x61\147\x61\x69\x6e\56";
        $UY->handle_error($tj);
        wp_die(wp_kses($tj, \mo_oauth_get_valid_html()));
        nBn:
        $xm = new JWSVerify($this->get_jwt_claim("\x61\154\x67", self::HEADER));
        $KG = $this->get_header() . "\56" . $this->get_payload();
        $pi = function_exists("\155\x62\x5f\143\x6f\x6e\166\145\162\164\x5f\x65\x6e\143\157\x64\151\156\147") ? mb_convert_encoding($KG, "\x49\123\117\x2d\x38\70\65\71\55\61", "\x55\124\x46\55\x38") : utf8_decode($KG);
        return $xm->verify($pi, $Ht, base64_decode(strtr($this->get_jwt_claim(false, self::SIGN), "\x2d\x5f", "\53\x2f")));
    }
    public function verify_from_jwks($dr = '', $t9 = "\x52\x53\x32\x35\66")
    {
        global $UY;
        $i5 = wp_remote_get($dr);
        if (!is_wp_error($i5)) {
            goto UNe;
        }
        return false;
        UNe:
        $i5 = json_decode($i5["\142\x6f\x64\171"], true);
        $rf = false;
        if (!(json_last_error() !== JSON_ERROR_NONE)) {
            goto sbX;
        }
        return $rf;
        sbX:
        if (isset($i5["\153\x65\171\x73"])) {
            goto PgO;
        }
        return $rf;
        PgO:
        foreach ($i5["\x6b\x65\x79\x73"] as $hr => $rj) {
            if (!(!isset($rj["\153\164\171"]) || "\122\x53\x41" !== $rj["\x6b\x74\x79"] || !isset($rj["\x65"]) || !isset($rj["\x6e"]))) {
                goto lU3;
            }
            goto x5d;
            lU3:
            $rf = $rf || $this->verify($this->jwks_to_pem(["\156" => new Math_BigInteger($UY->base64url_decode($rj["\156"]), 256), "\x65" => new Math_BigInteger($UY->base64url_decode($rj["\145"]), 256)]));
            if (!(true === $rf)) {
                goto i6l;
            }
            goto Wcb;
            i6l:
            x5d:
        }
        Wcb:
        return $rf;
    }
    private function jwks_to_pem($fs = array())
    {
        $pE = new Crypt_RSA();
        $pE->loadKey($fs);
        return $pE->getPublicKey();
    }
    public function get_decoded_header()
    {
        return $this->decoded_jwt["\x68\145\141\x64\145\162"];
    }
    public function get_decoded_payload()
    {
        if (!isset($this->decoded_jwt["\160\x61\x79\154\157\x61\x64"])) {
            goto FX8;
        }
        return $this->decoded_jwt["\x70\141\x79\154\x6f\141\x64"];
        FX8:
    }
    public function get_header()
    {
        return $this->jwt[0];
    }
    public function get_payload()
    {
        return $this->jwt[1];
    }
}
