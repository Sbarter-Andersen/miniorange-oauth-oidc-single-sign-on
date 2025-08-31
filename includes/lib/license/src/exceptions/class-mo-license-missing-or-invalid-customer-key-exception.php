<?php


namespace MoOauthClient\LicenseLibrary\Exceptions;

if (defined("\x41\102\x53\x50\x41\x54\110")) {
    goto m7Z;
}
exit;
m7Z:
class Mo_License_Missing_Or_Invalid_Customer_Key_Exception extends \Exception
{
    const MESSAGE = "\115\111\x53\x53\x49\x4e\107\137\x4f\122\x5f\x49\116\126\x41\x4c\x49\104\x5f\x43\x55\123\124\117\x4d\x45\x52\137\x4b\105\x59";
    public function __construct()
    {
        parent::__construct(self::MESSAGE);
    }
}
