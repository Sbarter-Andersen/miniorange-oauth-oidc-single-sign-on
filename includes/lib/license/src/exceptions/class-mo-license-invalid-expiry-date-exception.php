<?php


namespace MoOauthClient\LicenseLibrary\Exceptions;

if (defined("\101\x42\x53\120\x41\124\110")) {
    goto qPn;
}
exit;
qPn:
class Mo_License_Invalid_Expiry_Date_Exception extends \Exception
{
    const MESSAGE = "\115\x49\123\123\x49\x4e\107\137\x4f\x52\137\111\116\126\x41\x4c\111\104\x5f\105\130\120\111\x52\x59\x5f\104\x41\124\105";
    public function __construct()
    {
        parent::__construct(self::MESSAGE);
    }
}
