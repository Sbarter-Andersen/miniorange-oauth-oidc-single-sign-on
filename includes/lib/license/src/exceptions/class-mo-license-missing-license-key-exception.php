<?php


namespace MoOauthClient\LicenseLibrary\Exceptions;

if (defined("\x41\102\x53\120\101\x54\x48")) {
    goto UAY;
}
exit;
UAY:
class Mo_License_Missing_License_Key_Exception extends \Exception
{
    const MESSAGE = "\115\x49\x53\123\x49\x4e\x47\137\114\x49\x43\x45\x4e\x53\x45\x5f\113\x45\x59";
    public function __construct()
    {
        parent::__construct(self::MESSAGE);
    }
}
