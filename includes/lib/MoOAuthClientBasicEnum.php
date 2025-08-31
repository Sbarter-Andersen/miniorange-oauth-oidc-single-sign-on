<?php


abstract class MoOAuthClientBasicEnum
{
    private static $constCacheArray = NULL;
    public static function getConstants()
    {
        if (!(self::$constCacheArray == NULL)) {
            goto GR9;
        }
        self::$constCacheArray = [];
        GR9:
        $OV = get_called_class();
        if (array_key_exists($OV, self::$constCacheArray)) {
            goto r6f;
        }
        $YB = new ReflectionClass($OV);
        self::$constCacheArray[$OV] = $YB->getConstants();
        r6f:
        return self::$constCacheArray[$OV];
    }
    public static function isValidName($oK, $IT = false)
    {
        $HR = self::getConstants();
        if (!$IT) {
            goto fq_;
        }
        return array_key_exists($oK, $HR);
        fq_:
        $VJ = array_map("\163\164\x72\164\157\x6c\157\x77\x65\162", array_keys($HR));
        return in_array(strtolower($oK), $VJ);
    }
    public static function isValidValue($rj, $IT = true)
    {
        $Oz = array_values(self::getConstants());
        return in_array($rj, $Oz, $IT);
    }
}
