<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\Profile;
use App\Models\Posts;
use App\Models\Role;

class UserController extends Controller
{
    //
    public function saveUser(Request $request)
    {
   
        $userName = $request->input('fullName');
        $email = $request->input('email');
        $password = $request->input('password');
        $cpassword = $request->input('confirmPassword');
        $hobbies = $request->input('hobbies');
        $gender = $request->input('gender');
        $role = "Customer";
        
        $user = new User();
        $user->name = $userName;
        $user->email = $email;
        $user->password = $password;
        $user->hobbies = json_encode($hobbies);
        $user->gender = $gender;
        $user->role = $role;
        
        if ($user->save()) {
            return response()->json([
               'message' => 'User saved successfully',
               'data' => $user
            ]);
        } else {
            return response()->json([
               'message' => 'User not saved successfully',
               'data' => $user
            ]);
        }
    }

    public function fetchUser(Request $request)
    {
        // $email = "abc@gmail.com";
        // $password = "abc";

        $email = $request->input('email');
        $password = $request->input('password');
      
        $user = User::with(['roles','profile','posts'])->where('email', $email)->first();
        if ($user) {
            if (Hash::check($password, $user->password)) {
                return response()->json([
                    'message' => 'Login successful',
                    'data' => $user,
                    'successLogin' => true
                ]);
            } else {
                return response()->json([
                    'message' => 'Password incorrect',
                    'data' => null,
                    'successLogin' => false
                ]); 
            }
        } else {
            return response()->json([
                'message' => 'User not found',
                'data' => null,
                'successLogin' => false
            ]);
        }
    }

    // public function fetchuserFullDetails(Request $request)
    // {
    //     $id = $request->input('id');
    //     $user = User::with('profile')->find($id);
    //     if ($user) {
    //         return response()->json([
    //             'message' => 'User fetched successfully',
    //             'data' => $user
    //         ]);
    //     } else {
    //         return response()->json([
    //             'message' => 'User not found',
    //             'data' => null
    //         ]);
    //     }
    // }
}