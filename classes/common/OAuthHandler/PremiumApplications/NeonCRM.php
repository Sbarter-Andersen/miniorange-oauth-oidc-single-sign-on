<?php


namespace MoOauthClient\OAuthHandler\PremiumApplications;

class NeonCRM
{
    private $resourceownerdetailsurl;
    private $neon_org_id;
    private $neon_api_key;
    public function __construct($AG, $fD, $yf)
    {
        $this->resourceownerdetailsurl = $AG;
        $this->neon_org_id = $fD;
        $this->neon_api_key = $yf;
    }
    public function append_session_id_to_userinfo_url()
    {
        $EQ = "\x68\164\164\160\x73\x3a\x2f\x2f\141\160\151\56\x6e\x65\x6f\x6e\x63\162\155\56\x63\x6f\x6d\x2f\156\145\157\156\x77\163\57\163\145\162\166\151\x63\145\163\57\x61\x70\x69\x2f\x63\x6f\x6d\x6d\157\x6e\57\x6c\157\147\151\156\77\x6c\x6f\147\151\156\x2e\x61\x70\x69\x4b\x65\x79\75" . $this->neon_api_key . "\46\x6c\157\x67\x69\156\x2e\157\162\147\x69\x64\x3d" . $this->neon_org_id;
        $dc = wp_remote_get($EQ, array());
        $m9 = $dc["\142\157\x64\171"];
        if (is_array(json_decode($m9, true))) {
            goto H9;
        }
        $h0->handle_error("\111\x6e\x76\x61\154\x69\144\40\162\145\163\x70\157\156\163\x65\40\162\x65\x63\x65\x69\166\145\x64\40\72\40" . $m9);
        echo "\74\x73\164\162\x6f\x6e\147\76\122\145\x73\x70\x6f\156\163\145\40\72\74\57\163\x74\x72\x6f\156\x67\76\74\142\162\x3e";
        print_r($m9);
        echo "\x3c\142\x72\x3e\x3c\142\162\76";
        MO_Oauth_Debug::mo_oauth_log("\111\156\x76\141\x6c\x69\144\40\x72\145\163\x70\x6f\x6e\163\145\40\x72\x65\143\145\x69\166\x65\x64");
        exit("\111\156\x76\141\154\151\x64\x20\x72\x65\x73\160\157\x6e\x73\x65\x20\x72\x65\143\145\x69\166\145\x64\x2e");
        H9:
        $fN = json_decode($m9);
        $IG = $fN->loginResponse;
        if (!("\x53\125\103\x43\105\123\x53" !== $IG->operationResult)) {
            goto dg;
        }
        wp_die("\125\x73\145\x72\x20\123\145\163\163\151\x6f\x6e\40\144\x6f\x65\163\40\x6e\x6f\164\40\145\170\151\x73\x74\56");
        dg:
        $Hk = $IG->userSessionId;
        $this->resourceownerdetailsurl .= "\46\165\163\145\x72\x53\145\163\x73\x69\157\156\x49\x64\75" . $Hk;
        return $this->resourceownerdetailsurl;
    }
}
