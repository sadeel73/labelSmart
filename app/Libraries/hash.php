<?php
namespace App\Libraries;

class hash{
public static function check($password,$db_hashed_password){
    if(password_verify($password,$db_hashed_password)){
        return true;
    }else{
        return false;
        }
    }

}