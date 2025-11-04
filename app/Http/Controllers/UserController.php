<?php
  
namespace App\Http\Controllers;
  
use Illuminate\Http\Request;
use App\Models\User;
use App\Rules\ReCaptchaValidation;


class UserController extends Controller
{
    /**
     * Display form.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('login');
    }
        
    /**
     * Login users
     *
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
       $request->validate([
            'email'   => 'required|email',
            'password' => 'required',
            'g-recaptcha-response' => ['required',new ReCaptchaValidation],
        ]);

        $credentials = ['email'=>$request->email,'password'=>$request->password];

        if(auth()->attempt($credentials)){
        return redirect()->route('home')->withSuccess("Login successfully!");
       }
       return back()->with('error', 'Invalid email or password.');
    }
 
     /**
     * 
     * Dashboard
     *
     * @return \Illuminate\Http\Response
     */
    public function home(Request $request)
    {
      return view('home');
 
    }
}