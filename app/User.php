<?php

namespace App;

use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Zizaco\Entrust\Traits\EntrustUserTrait;
use Illuminate\Database\Eloquent\Model;

class User extends Authenticatable
{
    use Notifiable, EntrustUserTrait;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'password','username','status',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    public function information()
    {
        return $this->hasOne('App\UserInformation','user_id','id');
    }
    
    public static function get_roll_number()
    {
        $lastStudent = User::orderBy('id', 'desc')->first();

        if(empty($lastStudent))
        {
            return date('y').'0001';
        }
        $lastRollNumber = $lastStudent->username;
        if(self::startsWith($lastRollNumber,date('y'))){
            try{
                $intRollNumber = (int)$lastRollNumber;
                $intRollNumber++;
                return strval($intRollNumber);
                
            }
            catch(Exception $e)
            {
                return date('y').'0001';
            }
        }
        else{
            return date('y').'0001';
        }
    }
    
    public static function startsWith($string, $startString)
    {
    	$len = strlen($startString);
    	return (substr($string, 0, $len) === $startString);
    }
}
