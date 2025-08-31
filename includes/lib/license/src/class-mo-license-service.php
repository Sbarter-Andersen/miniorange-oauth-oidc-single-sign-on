<?php


namespace MoOauthClient\LicenseLibrary;

define("\115\117\x5f\117\x41\x55\124\x48\137\114\x49\103\105\116\123\105\x5f\x4c\111\102\122\x41\122\131\137\x50\101\x54\x48", plugin_dir_url(__FILE__));
use MoOauthClient\LicenseLibrary\Classes\Mo_License_Constants;
use MoOauthClient\LicenseLibrary\Classes\Mo_License_Dao;
use MoOauthClient\LicenseLibrary\Exceptions\Mo_License_Grace_Expired_Exception;
use MoOauthClient\LicenseLibrary\Exceptions\Mo_License_Invalid_Expiry_Date_Exception;
use MoOauthClient\LicenseLibrary\Exceptions\Mo_License_Missing_Customer_Email_Exception;
use MoOauthClient\LicenseLibrary\Exceptions\Mo_License_Missing_License_Key_Exception;
use MoOauthClient\LicenseLibrary\Exceptions\Mo_License_Missing_Or_Invalid_Customer_Key_Exception;
use MoOauthClient\LicenseLibrary\Exceptions\Mo_License_Unknown_Error_Exception;
use MoOauthClient\LicenseLibrary\Utils\Mo_License_Actions_Utility;
use MoOauthClient\LicenseLibrary\Utils\Mo_License_Service_Utility;
if (defined("\x41\x42\123\x50\101\x54\x48")) {
    goto Lps;
}
exit;
Lps:
class Mo_License_Service
{
    public static function is_license_expired()
    {
        try {
            Mo_License_Service_Utility::check_customer_login_and_license();
            $XA = Mo_License_Service_Utility::is_license_grace_expired();
        } catch (Mo_License_Grace_Expired_Exception $V0) {
            return Mo_License_Service_Utility::return_true_with_code($V0::MESSAGE);
        } catch (Mo_License_Invalid_Expiry_Date_Exception $V0) {
            return Mo_License_Service_Utility::return_true_with_code($V0::MESSAGE);
        } catch (Mo_License_Missing_License_Key_Exception $V0) {
            return Mo_License_Service_Utility::return_true_with_code($V0::MESSAGE);
        } catch (Mo_License_Missing_Customer_Email_Exception $V0) {
            return Mo_License_Service_Utility::return_true_with_code($V0::MESSAGE);
        } catch (Mo_License_Missing_Or_Invalid_Customer_Key_Exception $V0) {
            return Mo_License_Service_Utility::return_true_with_code($V0::MESSAGE);
        } catch (Mo_License_Unknown_Error_Exception $V0) {
            return Mo_License_Service_Utility::return_true_with_code($V0::MESSAGE);
        }
        return Mo_License_Service_Utility::return_false_with_code($XA["\103\x4f\104\x45"]);
    }
    public static function is_customer_license_verified()
    {
        try {
            Mo_License_Service_Utility::check_customer_login_and_license();
        } catch (Mo_License_Missing_Customer_Email_Exception $V0) {
            return false;
        } catch (Mo_License_Missing_Or_Invalid_Customer_Key_Exception $V0) {
            return false;
        } catch (Mo_License_Missing_License_Key_Exception $V0) {
            return false;
        }
        return true;
    }
    public static function is_customer_logged_into_plugin()
    {
        try {
            Mo_License_Service_Utility::check_customer_login();
        } catch (Mo_License_Missing_Customer_Email_Exception $V0) {
            return false;
        } catch (Mo_License_Missing_Or_Invalid_Customer_Key_Exception $V0) {
            return false;
        }
        return true;
    }
    public static function get_html_disabled_status($eL = true)
    {
        if ($eL) {
            goto SbF;
        }
        $vR = self::is_customer_license_verified();
        goto JaT;
        SbF:
        $R8 = self::is_license_expired();
        $vR = !$R8["\123\x54\x41\124\125\123"];
        JaT:
        if (!(false === $vR)) {
            goto rXM;
        }
        return "\x64\x69\x73\141\x62\154\145\x64";
        rXM:
        return '';
    }
    public static function refresh_license_expiry()
    {
        $p3 = Mo_License_Actions_Utility::fetch_license_expiry_date();
        if (!$p3) {
            goto QDg;
        }
        self::update_license_expiry($p3);
        return $p3;
        QDg:
        return false;
    }
    public static function mo_check_admin_referer($ea = -1, $ei = "\137\167\160\156\157\156\143\145", $eL = true)
    {
        $R3 = check_admin_referer($ea, $ei);
        $R8 = false;
        if ($eL) {
            goto qE2;
        }
        $vR = self::is_customer_license_verified();
        goto DL6;
        qE2:
        $R8 = self::is_license_expired();
        $vR = !$R8["\x53\124\101\x54\x55\123"];
        DL6:
        if (!(!$vR || !$R3)) {
            goto dFz;
        }
        wp_die(esc_html(Mo_License_Constants::ADMIN_ERROR_MESSAGE));
        dFz:
        return true;
    }
    public static function mo_check_ajax_referer($bj = -1, $ei = false, $HN = true, $eL = true)
    {
        if ($eL) {
            goto X6C;
        }
        $vR = self::is_customer_license_verified();
        goto MTh;
        X6C:
        $R8 = self::is_license_expired();
        $vR = !$R8["\x53\x54\x41\124\x55\123"];
        MTh:
        $Q6 = check_ajax_referer($bj, $ei, $HN);
        if (!(!$vR || !$Q6)) {
            goto whl;
        }
        wp_send_json_error(array("\155\x65\x73\x73\141\147\145" => "\x49\156\166\x61\154\x69\x64\40\114\151\x63\x65\156\163\x65\40\x4b\145\x79\56"), 403);
        exit;
        whl:
        wp_send_json_success(array("\155\145\163\163\x61\x67\x65" => "\x52\x65\x66\x65\162\145\x72\40\166\x65\x72\x69\146\x69\145\x64\40\163\x75\143\143\x65\163\163\x66\x75\154\x6c\x79\56"), 200);
    }
    public static function get_expiry_remaining_days($p3)
    {
        $Yh = strtotime($p3);
        $TU = strtotime(gmdate("\x59\55\x6d\x2d\144"));
        $ak = $Yh - $TU;
        $Fd = floor($ak / (60 * 60 * 24));
        return $Fd;
    }
    public static function get_grace_days_left($p3)
    {
        $Fd = self::get_expiry_remaining_days($p3);
        if (!($Fd > 0)) {
            goto jhl;
        }
        return false;
        jhl:
        return Mo_License_Config::GRACE_PERIOD_DAYS + $Fd;
    }
    public static function get_disable_date($p3)
    {
        return gmdate("\115\40\144\54\40\x59", strtotime($p3 . "\x2b" . Mo_License_Config::GRACE_PERIOD_DAYS . "\40\x64\x61\171\163"));
    }
    public static function get_expiry_date()
    {
        $io = Mo_License_Service_Utility::mo_decrypt_data(Mo_License_Dao::mo_get_option(Mo_License_Constants::LICENSE_EXPIRY_DATE_OPTION));
        if ($io) {
            goto GbO;
        }
        $io = Mo_License_Actions_Utility::fetch_license_expiry_date();
        if ($io) {
            goto ZBt;
        }
        $io = Mo_License_Constants::EPOCH_DATE;
        ZBt:
        self::update_license_expiry($io);
        GbO:
        return $io;
    }
    public static function get_formatted_license_expiry_date($gR)
    {
        try {
            $Qh = new \DateTime($gR);
            $Gq = $Qh->getTimestamp();
            $gR = gmdate("\x46\x20\152\54\x20\131", $Gq);
            return $gR;
        } catch (\Exception $V0) {
            return $gR;
        }
    }
    public static function is_customer_license_valid($k2 = false, $eL = true)
    {
        if ($eL) {
            goto PQc;
        }
        $vR = self::is_customer_license_verified();
        goto YMh;
        PQc:
        $R8 = self::is_license_expired();
        $vR = !$R8["\123\124\x41\124\125\x53"];
        YMh:
        if (!(true === $vR)) {
            goto HUo;
        }
        return $k2 ? '' : true;
        HUo:
        return $k2 ? "\144\x69\163\x61\x62\154\x65\144" : false;
    }
    public static function update_license_expiry($p3)
    {
        Mo_License_Dao::mo_update_option(Mo_License_Constants::LICENSE_EXPIRY_DATE_OPTION, Mo_License_Service_Utility::mo_encrypt_data(self::get_formatted_license_expiry_date($p3)));
        $RN = self::is_license_expired();
        if (true === $RN["\123\x54\101\124\125\x53"]) {
            goto PqK;
        }
        if (!Mo_License_Dao::mo_get_option(Mo_License_Constants::LICENSE_EXPIRED_OPTION)) {
            goto LSP;
        }
        self::reset_license_values();
        LSP:
        goto Ftt;
        PqK:
        Mo_License_Dao::mo_update_option(Mo_License_Constants::LICENSE_EXPIRED_OPTION, true);
        Ftt:
    }
    public static function reset_license_values()
    {
        $kD = Mo_License_Constants::get_constants();
        foreach ($kD as $hr => $rj) {
            if (!(strpos($hr, "\117\120\124\111\x4f\x4e") !== false)) {
                goto KZY;
            }
            Mo_License_Dao::mo_delete_option($rj);
            KZY:
            aef:
        }
        rCG:
    }
}
