<?php


namespace MoOauthClient;

interface OauthHandlerInterface
{
    public function get_token($Pm, $mE, $DL, $Kh);
    public function get_access_token($Pm, $mE, $DL, $Kh);
    public function get_id_token($Pm, $mE, $DL, $Kh);
    public function get_resource_owner_from_id_token($Gx);
    public function get_resource_owner($AG, $uX);
    public function get_response($Ry);
}
