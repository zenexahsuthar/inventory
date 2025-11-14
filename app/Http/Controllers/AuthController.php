<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Users;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class authController extends Controller
{
    public function login(Request $request)
     {
        if($request->isMethod("POST"))
        {
                $res = $request->validate(
                    [
                        "username"=>"required",
                        "password"=>"required"
                    ]
                );
                $user = Users::where("is_inventory_access",1)->where('username', $res['username'])->orWhere('email', $res['username'])->first();
                if($user && Hash::check($res['password'], $user->password))
                    {
                        $request->session()->put('user_id',$user->id);
                        $request->session()->put('username',$user->username);
                        $request->session()->put('user_email',$user->email);
                        $request->session()->put('user_name',$user->name);
                        $request->session()->put('role',$user->role);
                        $request->session()->put('is_inventory_access',$user->is_inventory_access);
                        $request->session()->put('inventory_access_type',$user->inventory_access_type);
                        $request->session()->put('is_logged',true);
                        return redirect(route('dashboard'));
                    }
                else
                    {
                    return back()->withErrors(['email' => 'Invalid credentials.']);
                    }
        }
        else
        {
            return view("auth.login",["title"=>"login"]);
        }
    }
    public function main(Request $request)
    {
        $data['inventory'] = session::get("is_inventory_access");
        $data['hrms'] = session::get("is_hrms_access");
        if($data["inventory"]==0 && $data["hrms"]==0)
        {
            $data["is_show"] = false;
        }
        else
        {
            $data["is_show"] = true;
        }
        return view("main",["data"=>$data]);
    }
    public function logout()
    {
        Session::flush();
        return redirect(route("auth"));
    }
}

