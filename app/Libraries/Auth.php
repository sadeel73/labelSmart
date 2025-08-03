<?php
namespace App\Libraries;
class Auth{
public static function setAuth($result){
$session = session();
$array = ['logged_in'=>true];
$userdata =$result;
$session->set('userdata', $userdata);
$session->set($array);
}

public static function check(){
$session = session();
return $session->has('logged_in');
}
public static function forget(){
    $session = session();
    $session->remove('logged_in');
    $session->remove('userdata');
}


}
