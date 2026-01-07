<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Session;
use App\Http\Middleware\AdminMiddleware;
use App\Models\Vortex;
use App\Models\admin;
use App\Models\order;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Unique;

class UserController extends Controller
{
    public function index() {
        return view('index');
    }

    public function about() {
        return view('about');
    }

    public function main() {
        return view('main');
    }

    public function mainlg() {
        return view('mainlg');
    }


    public function jersy() {
        return view('jersy');
    }

    public function denim() {
        return view('denim');
    }

    public function login() {
        return view('login');
    }

    public function register() {
        return view('register');
    }

    public function admin() {
        return view('admin');
    }

    public function order() {
        return view('order',);
    }

    public function showOrderPage(Request $request)
    {
        $image = $request->query('image');
        return view('order', compact('image'));
    }

    public function a1($image) {
        return view('a1', ['image' =>$image]);
    }

    public function h1($image) {
        return view('h1', ['image' =>$image]);
    }


    public function o1($image) {
        return view('o1', ['image' =>$image]);
    }


    public function store(Request $request){


        $First_name =$request->input('First_name');
        $Last_name =$request->input('Last_name');
        $Age = $request->input('Age');
        $Gender =$request->input('Gender');
        $Address =$request->input('Address');
        $Email =$request->input('Email');
        $Phone =$request->input('Phone');
        $Password =$request->input('Password');

        try{
                 Vortex::insert([
                'First_name'=>$First_name,
                'Last_name'=>$Last_name,
                'Age'=>$Age,
                'Gender'=>$Gender,
                'Address'=>$Address,
                'Phone'=>$Phone,
                'Email'=>$Email,
                'Password'=>Hash::make($Password)
            ]);

            return redirect('mainlg')->with('sucsess','registration is sucsessfull');

        }

        catch(Exception $e ){
            return redirect('/register')->with('erorr','Registration faild');
        }


    }



    public function check(Request $request){

        $Email =$request->input('Email');
        $Password =$request->input('Password');

        try{

            $user = Vortex::where('Email',$request->Email)->first();
            $admin = admin::where('Email',$request->Email)->first();

            if($user && Hash::check($request->Password,$user->Password)){

                Session::put('login', true);
                Session::put('role', 'user');
                return redirect('mainlg')->with('sucsess','sucsessfull');
            }
            else if($admin  && Hash::check($request->Password,$admin->Password)){

                Session::put('login', true);
                Session::put('role', 'admin');
                return redirect('admin');
            }
            else{

                return redirect('/login')->with('erorr','Email or password incorrect');
            }



        }catch(Exception $e ){
            return redirect('/login')->with('erorr','Email or password incorrect');
        }


    }

    public function storeorder(Request $request)
    {
        $request->validate([
            'First_name' => 'required|string|max:255',
            'Last_name' => 'required|string|max:255',
            'Size' => 'required|string',
            'Quantity' => 'required|integer',
            'Address' => 'required|string',
            'Phone' => 'required|string|max:10',
            'Email' => 'required|email|max:255',
        ]);

       try{
        $o = new order();

        if ($request->hasFile('image_file') && $request->file('image_file')->isValid()) {
            $path = $request->file('image_file')->store('images', 'public');
            $o->image = basename($path);
        } else {
            $o->image = $request->input('image');
        }

        $o->First_name = $request->input('First_name');
        $o->Last_name  = $request->input('Last_name');
        $o->Size       = $request->input('Size');
        $o->Quantity   = $request->input('Quantity');
        $o->Address    = $request->input('Address');
        $o->Phone      = $request->input('Phone');
        $o->Email      = $request->input('Email');

        $o->save();

        return redirect('/order')->with('sucsess','Order conform sucessfull');
       }
       catch(Exception)
       {
        return redirect('/order')->with('erorr','Order conform fail');
       }

    }

    public function index1()
    {
        $names = order::all();
        return view('admin', compact('names'));
    }


}
