<?php


namespace MoOauthClient\LicenseLibrary\Exceptions;

if (defined("\x41\102\x53\x50\x41\x54\110")) {
    goto iE0;
}
exit;
iE0:
class Mo_License_Grace_Expired_Exception extends \Exception
{
    const MESSAGE = "\x4c\x49\x43\x45\x4e\123\105\x5f\107\122\101\103\105\x5f\x45\x58\120\111\122\105\x44";
    public function __construct()
    {
        parent::__construct(self::MESSAGE);
    }
}
