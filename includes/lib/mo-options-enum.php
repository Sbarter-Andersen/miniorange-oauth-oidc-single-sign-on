<?php


include __DIR__ . "/MoOAuthClientBasicEnum.php";
class MoOauthClientVersionTypes extends MoOAuthClientBasicEnum
{
    const VERSION_PREMIUM = "\62\x38\x2e\65\56\x36";
    const MO_PREMIUM_VERSION = "\155\x6f\137\x70\162\145\155\x69\165\155\x5f\166\145\x72\163\151\x6f\156";
    const PLAN_PREMIUM = "\x77\160\137\x6f\x61\x75\164\x68\x5f\143\154\151\x65\156\x74\137\160\x72\145\x6d\x69\165\155\x5f\x70\154\141\x6e";
    const LICENSE_TYPE_PREMIUM = "\x57\x50\137\117\x41\x55\x54\x48\x5f\x43\114\x49\x45\x4e\x54\x5f\x50\x4c\125\x47\111\x4e";
    const PLUGIN_TYPE_SINGLE_SITE = "\x57\120\x5f\x53\123";
}
class mo_oauth_client_options_plugin_constants extends MoOAuthClientBasicEnum
{
    const CMS_Name = "\x57\120";
    const Application_Name = "\127\x50\x20\x6d\151\156\x69\117\x72\141\156\x67\x65\x20\117\x41\165\x74\150\40\123\x53\117\x20\x50\154\x75\x67\x69\156";
    const Application_type = "\117\x41\x55\124\x48";
    const HOSTNAME = "\x68\x74\x74\160\163\x3a\x2f\x2f\x6c\x6f\147\151\x6e\56\170\x65\x63\165\162\x69\146\171\x2e\143\157\155";
    const LICENSE_TYPE = MoOauthClientVersionTypes::LICENSE_TYPE_PREMIUM;
    const LICENSE_PLAN_NAME = MoOauthClientVersionTypes::PLAN_PREMIUM;
    const Version = MoOauthClientVersionTypes::VERSION_PREMIUM;
}
class Mo_OAuth_Client_Files extends MoOAuthClientBasicEnum
{
    const LICENSE_AUTOLOADER = MO_OAUTH_CLIENT_PLUGIN_DIR . "\151\x6e\x63\x6c\x75\x64\x65\163\x2f\154\151\142\57\x6c\151\x63\145\156\x73\x65\x2f\x61\x75\x74\x6f\x6c\157\141\x64\145\162\56\160\x68\160";
    const MO_OPTIONS_ENUM = MO_OAUTH_CLIENT_PLUGIN_DIR . "\151\x6e\x63\154\165\x64\145\x73\x2f\154\x69\142\x2f\155\x6f\x2d\x6f\x70\164\151\x6f\x6e\163\x2d\145\x6e\165\x6d\x2e\x70\x68\x70";
    const CLASS_CUSTOMER = MO_OAUTH_CLIENT_PLUGIN_DIR . "\x63\154\x61\163\163\145\x73\x2f\143\x6f\x6d\x6d\157\x6e\57\x41\x63\143\x6f\165\x6e\x74\x73\57\143\154\141\163\163\x2d\x63\x75\x73\164\157\155\145\x72\56\x70\150\x70";
    const CLASS_ACCOUNTS = MO_OAUTH_CLIENT_PLUGIN_DIR . "\x63\x6c\141\x73\163\x65\x73\57\x63\x6f\x6d\x6d\157\x6e\57\x41\x63\143\x6f\165\x6e\x74\x73\x2f\x63\154\141\x73\163\x2d\141\x63\143\x6f\165\x6e\x74\163\56\x70\x68\x70";
    const CLASS_BASESTRUCTURE = MO_OAUTH_CLIENT_PLUGIN_DIR . "\143\154\x61\x73\x73\x65\163\x2f\143\x6f\x6d\155\x6f\x6e\57\102\x61\x73\x65\x2f\x63\154\x61\x73\x73\55\x62\141\163\x65\x73\x74\162\165\x63\164\165\x72\x65\x2e\160\x68\160";
    const VT_CONSTS = MO_OAUTH_CLIENT_PLUGIN_DIR . "\143\x6c\141\x73\163\145\163\x2f\106\162\145\145\x2f\126\x69\x73\x75\x61\154\124\157\165\x72\x2f\x76\x74\x2d\143\x6f\x6e\x73\x74\163\56\x70\150\160";
    const CLASS_LOADER = MO_OAUTH_CLIENT_PLUGIN_DIR . "\x63\x6c\x61\163\x73\x65\163\57\x63\x6f\x6d\155\157\156\x2f\102\141\163\145\x2f\x63\x6c\141\163\163\55\x6c\157\141\144\145\162\x2e\160\x68\160";
}
