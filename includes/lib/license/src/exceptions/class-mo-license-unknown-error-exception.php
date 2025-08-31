<?php


namespace MoOauthClient\LicenseLibrary\Exceptions;

if (defined("\101\102\x53\x50\101\124\x48")) {
    goto ei2;
}
exit;
ei2:
class Mo_License_Unknown_Error_Exception extends \Exception
{
    const MESSAGE = "\125\x4e\113\x4e\x4f\127\x4e\x5f\x45\122\x52\x4f\122";
    public function __construct()
    {
        parent::__construct(self::MESSAGE);
    }
}
