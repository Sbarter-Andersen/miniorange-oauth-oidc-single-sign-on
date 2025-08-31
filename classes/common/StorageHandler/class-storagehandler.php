<?php


namespace MoOauthClient;

class StorageHandler
{
    private $storage;
    public function __construct($x3 = '')
    {
        $xS = empty($x3) || '' === $x3 ? json_encode([]) : sanitize_text_field(wp_unslash($x3));
        $this->storage = json_decode($xS, true);
    }
    public function add_replace_entry($hr, $rj)
    {
        $this->storage[$hr]["\x56"] = $rj;
        $this->storage[$hr]["\x48"] = md5($rj);
    }
    public function get_value($hr)
    {
        if (isset($this->storage[$hr])) {
            goto Va;
        }
        return false;
        Va:
        $rj = $this->storage[$hr];
        if (!(!is_array($rj) || !isset($rj["\x56"]) || !isset($rj["\110"]))) {
            goto nI;
        }
        return false;
        nI:
        if (!(md5($rj["\x56"]) !== $rj["\110"])) {
            goto H2;
        }
        return false;
        H2:
        return $rj["\126"];
    }
    public function remove_key($hr)
    {
        if (!isset($this->storage[$hr])) {
            goto dn;
        }
        unset($this->storage[$hr]);
        dn:
    }
    public function stringify()
    {
        global $UY;
        $jm = $this->storage;
        $jm[\bin2hex("\165\x69\144")]["\x56"] = bin2hex(MO_UID);
        $jm[\bin2hex("\x75\x69\144")]["\x48"] = md5($jm[\bin2hex("\165\151\144")]["\x56"]);
        return $UY->base64url_encode(wp_json_encode($jm));
    }
    public function get_storage()
    {
        return $this->storage;
    }
}
