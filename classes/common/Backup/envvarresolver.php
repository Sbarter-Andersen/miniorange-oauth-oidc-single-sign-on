<?php


namespace MoOauthClient\Backup;

use MoOauthClient\App;
class EnvVarResolver
{
    public static function resolve_var($hr, $rj)
    {
        switch ($hr) {
            case "\155\x6f\x5f\x6f\x61\x75\164\150\137\x61\x70\x70\163\137\154\151\x73\x74":
                $rj = self::resolve_apps_list($rj);
                goto tL;
            default:
                goto tL;
        }
        J6:
        tL:
        return $rj;
    }
    private static function resolve_apps_list($rj)
    {
        if (!is_array($rj)) {
            goto KG;
        }
        return $rj;
        KG:
        $rj = json_decode($rj, true);
        if (!(json_last_error() !== JSON_ERROR_NONE)) {
            goto HS;
        }
        return [];
        HS:
        $gb = [];
        foreach ($rj as $zy => $k0) {
            if (!$k0 instanceof App) {
                goto Qm;
            }
            $gb[$zy] = $k0;
            goto Zf;
            Qm:
            if (!(!isset($k0["\143\x6c\x69\x65\156\164\137\151\144"]) || empty($k0["\143\154\x69\145\156\164\137\x69\x64"]))) {
                goto eg;
            }
            $k0["\x63\x6c\151\145\156\x74\137\x69\x64"] = isset($k0["\143\x6c\151\x65\x6e\164\151\x64"]) ? $k0["\x63\154\x69\145\156\x74\151\144"] : '';
            eg:
            if (!(!isset($k0["\143\x6c\151\145\x6e\164\x5f\163\x65\143\x72\145\x74"]) || empty($k0["\143\154\x69\x65\x6e\164\x5f\x73\145\x63\162\x65\x74"]))) {
                goto Pr;
            }
            $k0["\x63\x6c\x69\145\156\164\137\x73\145\143\x72\145\164"] = isset($k0["\x63\x6c\x69\x65\156\x74\x73\145\x63\x72\145\164"]) ? $k0["\x63\154\x69\145\x6e\164\x73\x65\143\162\145\x74"] : '';
            Pr:
            unset($k0["\x63\x6c\x69\x65\156\x74\151\144"]);
            unset($k0["\143\x6c\151\145\x6e\x74\x73\145\x63\162\x65\x74"]);
            $pJ = new App();
            $pJ->migrate_app($k0, $zy);
            $gb[$zy] = $pJ;
            Zf:
        }
        fP:
        return $gb;
    }
}
