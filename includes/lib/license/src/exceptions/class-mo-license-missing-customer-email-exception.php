<?php


namespace MoOauthClient\LicenseLibrary\Exceptions;

if (defined("\x41\102\x53\x50\x41\124\x48")) {
    goto pgX;
}
exit;
pgX:
class Mo_License_Missing_Customer_Email_Exception extends \Exception
{
    const MESSAGE = "\115\x49\123\123\x49\116\107\137\x43\125\123\124\x4f\x4d\105\122\137\x45\x4d\x41\111\x4c";
    public function __construct()
    {
        parent::__construct(self::MESSAGE);
    }
}
