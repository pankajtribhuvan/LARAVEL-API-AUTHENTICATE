<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserAuthController extends Controller
{
    //
    function login(Request $request){
        // return "Login function";
        // $input = $request->all();
        // return $input;
        $user = User::where('email',$request->email)->first();
        //if email is present in User table then store in $user

        if( !$user || !Hash::check($request->password, $user->password)){
            return ["result"=>"User not found","Success"=>false];
        }

        //else if user found with respect to email just create token. 
        $success['token']= $user->createToken('MyApp')->plainTextToken;
        $user['name']=$user->name;


        // return $input;  // test with postman => {"name": "Aarush","password":"pass123"}
        return ['success'=> true,'result'=> $success , "msg"=> "user ".$user['name']." Login successfully"];

    }
    function signup(Request $request){
        // return "Sign up function";
        $input = $request->all();  
        // test with postman => {"name": "Aarush","password":"pass123"}
        $input['password'] = bcrypt($input['password']);
        //the above bcrypt encrypt the password input data
        // test with postman => {"name": "Aarush","password":"$2y$12$vTpQjFpvjW6Z3o57FKBHUuGG5SyYn.zrI.wuuD.qBexkmnOvbXVZS"}        
        $user = User::create($input); 

        $success['token']= $user->createToken('MyApp')->plainTextToken;
        // $user['name']=$user->name;


        // return $input;  // test with postman => {"name": "Aarush","password":"pass123"}
        return ['success'=> true,'result'=> $success , "msg"=> "user " .$user['name']." register successfully"];



    }
}
