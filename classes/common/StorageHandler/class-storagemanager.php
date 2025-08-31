<?php


namespace MoOauthClient;

use MoOauthClient\StorageHandler;
class StorageManager
{
    private $storage_handler;
    const PRETTY = "\160\162\x65\164\x74\171";
    const JSON = "\x6a\x73\x6f\156";
    const RAW = "\162\x61\x77";
    public function __construct($x3 = '')
    {
        $this->storage_handler = new StorageHandler(empty($x3) ? $x3 : base64_decode($x3));
    }
    private function decrypt($y4)
    {
        return empty($y4) || '' === $y4 ? $y4 : strtolower(hex2bin($y4));
    }
    private function encrypt($y4)
    {
        return empty($y4) || '' === $y4 ? $y4 : strtoupper(bin2hex($y4));
    }
    public function get_state()
    {
        return $this->storage_handler->stringify();
    }
    public function add_replace_entry($hr, $rj)
    {
        if ($rj) {
            goto Zg;
        }
        return;
        Zg:
        $rj = is_string($rj) ? $rj : wp_json_encode($rj);
        $this->storage_handler->add_replace_entry(bin2hex($hr), bin2hex($rj));
    }
    public function get_value($hr)
    {
        $rj = $this->storage_handler->get_value(bin2hex($hr));
        if ($rj) {
            goto zA;
        }
        return false;
        zA:
        $mT = json_decode(hex2bin($rj), true);
        return json_last_error() === JSON_ERROR_NONE ? $mT : hex2bin($rj);
    }
    public function remove_key($hr)
    {
        $rj = $this->storage_handler->remove_key(bin2hex($hr));
    }
    public function validate()
    {
        return $this->storage_handler->validate();
    }
    public function dump_all_storage($tX = self::RAW)
    {
        $jm = $this->storage_handler->get_storage();
        $Oo = [];
        foreach ($jm as $hr => $rj) {
            $sy = \hex2bin($hr);
            if ($sy) {
                goto Cf;
            }
            goto TX;
            Cf:
            $Oo[$sy] = $this->get_value($sy);
            TX:
        }
        ha:
        switch ($tX) {
            case self::PRETTY:
                echo "\74\x70\x72\145\x3e";
                print_r($Oo);
                echo "\x3c\57\160\x72\x65\x3e";
                goto A1;
            case self::JSON:
                echo \json_encode($Oo);
                goto A1;
            default:
            case self::RAW:
                print_r($Oo);
                goto A1;
        }
        gY:
        A1:
    }
}
