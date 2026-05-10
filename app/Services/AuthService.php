<?php

namespace App\Services;

#manual_insert  

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Auth\Events\Registered; 
use Illuminate\Auth\AuthenticationException;
use Exception; 

class AuthService
{  
   public function register(array $data): User
   {
         $user = User::create([
         'first_name'  => $data['first_name'],   // Raw → model normalizes
         'middle_name' => $data['middle_name'] ?? null,
         'last_name'   => $data['last_name'],
         'suffix'      => $data['suffix'] ?? null,
         'email'       => $data['email'],  // Raw → model normalizes (after you add mutator)
         'password'    => Hash::make($data['password']),
     ]);

       event(new Registered($user));
       return $user;
   } 
}



#note lets add mutator in email too in our users model

