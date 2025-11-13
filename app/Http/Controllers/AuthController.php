<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{

    public function response($status,$message,$data){
        return response()->json([
            'status'=>$status,
            'message'=>$message,
            'data'=>$data
        ]);
    }
    public function index(){
        $data=User::query()->get();
        if($data){
            return $this->response(200,'get data successfully',$data);
        }else{
            return $this->response(500,'can not get data ',null);
        }
    }
    public function register(Request $req)
    {
        $data=$req->validate([
            'name'=>'required|string',
            'email'=>'required',
            'password'=>'required|min:6'
        ]);
        $register=User::create($data);
        if($register){
            return $this->response(200,'register successfully',$register);
        }else{
            return $this->response(500,'Can not register',null);
        }
    }
    public function login(Request $req){
          $credentials = $req->only('email', 'password');

    if (Auth::attempt($credentials)) {
        $user = Auth::user();   $user = Auth::user();
        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json([
            'status' => 'success',
            'message' => 'Login successful',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ],
            'token' => $token
        ]);

    }
    return response()->json([
        'status' => 'error',
        'message' => 'Invalid credentials'
    ], 401);
        // $email=$req->email;
        // $password=$req->password;
        // if(Auth::attempt(['email'=>$email,'password'=>$password])){
        //     if(Auth::user()->role==0){
        //         return redirect()->route('user.dashboard');
        //     }else{
        //         return redirect()->route('admin.dashboard');
        //     }
        // }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
