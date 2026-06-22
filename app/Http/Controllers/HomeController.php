<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Property;
use App\Models\AccountInfo;
use App\Models\UserInfo;
use App\Models\Profit;
use App\Models\Notification;
use App\Models\Investment;
use App\Models\Payment;
use Hash;
use Auth;
use Mail;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use DB;

class HomeController extends Controller
{
    function index() {      
        // dd(config('services.admin.email'));
        // dd(str::random(50));
// Artisan::call('config:cache'); 
        $profit_amount = '0';
        if(Auth::check()){
            $profits = Profit::get()->where('user_id',Auth()->user()->id);
            $profit_amount = $profits->sum('amount');
            // $user = User::with('payments_pending')->findOrFail(Auth()->user()->id);
            // dd($user);
        } 
        return view('home',compact('profit_amount'));
    }
    function about_us() {
        return view('about_us');
    }
    function registration_form() {
        return view('form');
    }
    function registration_form_post(Request $request) {
        // dd($request->all());
        // $validator = $request->validate([
        //     'email' => 'required',
        //     'password' => 'required|min:8',
        //     'account' => 'required',
        //     'primary_reason_interested_in_equityx' => 'required',
        //     'invest_per_year' => 'required',
        //     'how_long_invest' => 'required',
        //     'investing_style' => 'required',
        //     'income_plan' => 'required',
        //     'first_name' => 'required',
        //     'last_name' => 'required',
        //     'country_citizenship' => 'required',
        //     'country_residence' => 'required',
        //     'account_type' => 'required',
        //     'address_line_one' => 'required',
        //     // 'address_line_two' => 'required',
        //     'city' => 'required',
        //     'state' => 'required',
        //     'zip_code' => 'required',
        //     'phone_number' => 'required',
        //     'ssn' => 'required',
        //     'date_birth' => 'required',
        //     'amount_invest' => 'required',
        // ]);
        global $invs_days;
        global $start_date_week;
        $invs_days = '';
        $start_date_week = '';
        if($request->investment_days != null){
            $invs_days = $request->investment_days;
        }
        if($request->day_week != null){
            $invs_days = $request->day_week;
            $start_date_week = $request->start_date_week;
        }
        $validator = Validator::make($request->all(), [
            'email' => 'required',
            'password' => 'required|min:8',
            'account' => 'required',
            'primary_reason_interested_in_equityx' => 'required',
            'invest_per_year' => 'required',
            'how_long_invest' => 'required',
            'investing_style' => 'required',
            'income_plan' => 'required',
            'first_name' => 'required',
            'last_name' => 'required',
            'country_citizenship' => 'required',
            'country_residence' => 'required',
            'account_type' => 'required',
            'address_line_one' => 'required',
            // 'address_line_two' => 'required',
            'city' => 'required',
            'state' => 'required',
            'zip_code' => 'required',
            'phone_number' => 'required',
            'ssn' => 'required',
            'date_birth' => 'required',
            'amount_invest' => 'required',
            'account_number' => 'required',
            'bank_code' => 'required',
            'account_type' => 'required',
        ]);
        
        // Check if the email is already in use
        if (User::where('email', $request->email)->exists()) {
            $validator->after(function ($validator) {
                $validator->errors()->add('email', 'Email is already in use');
            });
        }
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        try {
            DB::beginTransaction();
            DB::commit();
            $user_info = UserInfo::create([
                'hear' => $request->hear,
                'account' => $request->account,
                'primary_reason_interested_in_equityx' => $request->primary_reason_interested_in_equityx,
                'invest_per_year' => $request->invest_per_year,
                'how_long_invest' => $request->how_long_invest,
                'investing_style' => $request->investing_style,
                'income_plan' => $request->income_plan,
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'country_citizenship' => $request->country_citizenship,
                'country_residence' => $request->country_residence,
                'account_type' => $request->account_type,
                'address_line_one' => $request->address_line_one,
                // 'address_line_two' => $request->address_line_two,
                'city' => $request->city,
                'state' => $request->state,
                'zip_code' => $request->zip_code,
                'phone_number' => $request->phone_number,
                'ssn' => $request->ssn,
                'date_birth' => $request->date_birth,
                'amount_invest' => $request->amount_invest,
                'investment_days' => $invs_days,
                'start_date' => $start_date_week,
            ]);
            $activation_token =Str::random(128);
            // dd($activation_token);
            $user = User::create([
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'user_info_id' => $user_info->id,
                'funds' => "0",
                'status' => "Inactive",
                'activation_token' => $activation_token,
                // 'activation_token' => '',
            ]);
            AccountInfo::create([
                'account_number' => $request->account_number,
                'bank_code' => $request->bank_code,
                'account_type' => $request->account_type,
                'user_id' => $user->id,
                'name_bank' => $request->bank_name,
            ]);
            $activate_route = route('email_verification_form',['id' => $user->id , 'token' => $activation_token]);
            // dd($activate_route);
            $body = "<h3><b>Email Verification</b></h3>
                    <h3>Someone, hopefully you register in EquityX using this email:".$request->email."</h3>
                    <h3>In order to activate your account click the activate button below</h3>
                    <a href=".$activate_route.">Activate Account</a>
            ";
            Mail::send('email', ['body' => $body], function($message) use($request){
                $message->to($request->email)->subject("Email Verification");
            });
            $body_admin = "
            <p>Dear James Bakker,</p>
            <p>We wanted to inform you that a new user has registered on EquityX. 
            Below are the details of the new registration:</p>
            <ul>
                <li><strong>Username:</strong> ".$user_info->first_name." ".$user_info->last_name."</li>
                <li><strong>Email Address:</strong> ".$user->email."</li>
                <li><strong>Date and Time of Registration:</strong> ".$user->created_at->format('d-M-Y')."</li>
            </ul>
            ";
            Mail::send('email', ['body' => $body_admin], function($message) use($request){
                $message->to(config('services.admin.email'))->subject("New User Registration Notification");
            });
            return redirect()->route('home')->with(['success' => 'Form submitted successfully!']);

        } catch (\Exception $e) {
            DB::rollBack();
            $user_delete = User::where('email', $request->email)->get();
            // dd($user_delete);
            if($user_delete != ''){
                foreach ($user_delete as $user) {
                    $user->delete();
                    $user->user_info->delete();
                }
            }
            return redirect()->back()->withInput()->with(['error' => 'An error occurred. Please try again.']);
        }
    }
    function login(Request $request) {
        // Artisan::call('optimize');
        // Artisan::call('config:cache'); 
        $previousUrl = $request->input('custom_data') ? $request->input('custom_data') : null;
        return view('login',compact('previousUrl'));
    }
    function login_post(Request $request) {
        // dd($request->all());
        $request->validate([
			'email' => 'required',
			'password' => 'required',
		]);
		$credentials = $request->only('email','password');
        $login = Auth::attempt($credentials);
        if ($login) {
            $user = User::findOrFail(Auth()->id());
            if ($user->email == config('services.admin.email')) {
                return redirect()->route('dashboard');
            } else {
                $intendedUrl = Session::get('url.intended', '/');
                Session::forget('url.intended');

                return redirect($intendedUrl);
                // if ($request->previousUrl) {
                //     return redirect($request->previousUrl);
                // } else {
                //     return redirect()->route('home')->with(['success' => 'Login Successfull!']);
                // }
            }
        } else {
            return redirect()->back()->withInput()->with(['error' => 'Wrong credentials']);
        }
    }
    function logout() {
        Auth::logout();
        return redirect()->route('home');
    }
    function check() {
        // require 'vendor/autoload.php';

        // $client = new \GoCardlessPro\Client([
        //     // We recommend storing your access token in an
        //     // environment variable for security
        //     'access_token' => 'sandbox_ixUTouNJP99TfQXijUdrG2OpW2mnVYbTPp7SeQql',
        //     // Change me to LIVE when you're ready to go live
        //     'environment' => \GoCardlessPro\Environment::SANDBOX
        // ]);
        // $customers = $client->customers()->list()->records;
        // dd($customers);
    }
    function profile() {
        $profits = Profit::get()->where('user_id',Auth()->user()->id);
        $profit_amount = $profits->sum('amount');
        $penidng_funds_raw = Payment::where('user_id' , Auth()->id())->where('status', 'pending_submission')->get(); 
        $pending_funds_amount = 0;
        foreach($penidng_funds_raw as $pending_funds){
            $pending_funds_amount += $pending_funds->amount;
        }
        // dd($pending_funds_amount);
        return view('profile',compact('profit_amount','pending_funds_amount')); 
    }
    function propertiesinvest() {
        $properties = Property::with('investment')->get();
        // dd($properties);
        return view('properties',compact('properties'));
    }
    function invest_property(Request $request) {
        // dd($request->all());

        $request->validate([
            'amount' => 'required',
        ]);
        if ($request->amount < 5000) {
            return redirect()->back()->withInput()->with(['info' => "Investment can't be less that $5000"]);
        }
        $user = Auth()->user();
        $user_funds = $user->funds;
        if ($user_funds >= $request->amount) {
            Investment::create([
                'amount' => $request->amount,
                'property_id' => $request->property_id,
                'user_id' => $user->id,
            ]);
            $property = Property::findOrfail($request->property_id);
            $user->update([
                'funds' => $user_funds - $request->amount,
            ]);
            $body_admin_investment = "
            <p>Dear James Bakker,</p>
            <p>We wanted to inform you that ".$user->user_info->first_name." ".$user->user_info->last_name."
            invest $".$request->amount." in ".$property->name.".</p>
            ";
            Mail::send('email', ['body' => $body_admin_investment], function($message) use($request){
                $message->to(config('services.admin.email'))->subject("New User Registration Notification");
            });
        } else {
            return redirect()->back()->with(['info' => 'Not enough funds!']);
        }
        return redirect()->route('propertiesinvest')->with(['success' => 'Investment Successfull!']);
    }
    function investments() {
        $investments = Investment::with('property','profit')->get()->where('user_id',Auth()->user()->id);
        // dd($investments);
        return view('investments',compact('investments'));
    }
    function email_verification_form(Request $request,$id,$token) {
        $user = User::findOrfail($id);
        $token = $token;
        return view('form_submit',compact('user','token'));
    }
    function email_verification(Request $request,$id) {
        $user = User::findOrfail($id);
        $token = $request->activation_token;
        if ($user->activation_token == $token) {
            $user->update([
                'status' => 'Active',
                'activation_token' => '',
            ]);
            return redirect()->route('home')->with(['success' => 'Account activated successfully!. You can now login.']);
        } else {
            return redirect()->route('home')->with(['error' => 'An error occured!']);
        }
    }
    function add_funds(Request $request) {
        $user = User::findOrFail(Auth()->user()->id);
        $funds = $user->funds + $request->funds;
        // dd($funds);
        $user->update([
            'funds' => $funds,
        ]);
        return redirect()->back()->with(['success' => 'Funds added successfully!']);
    }
    function property_description(Request $request,$id) {
        $property = Property::findOrFail($id);
        // dd($property);
        return view('property_detail',compact('property'));
    }
    function invest_property_more(Request $request) {
        // dd($id);
        if ($request->amount < 5000) {
            return redirect()->back()->withInput()->with(['info' => "Investment can't be less that $5000"]);
        }
        $investment = Investment::get()->where('user_id',$request->user_id)->where('property_id',$request->property_id);
        $property = Property::findOrFail($request->property_id);
        // dd($investment);
        $request->validate([
            'amount' => 'required',
        ]);
        $user = Auth()->user();
        $user_funds = $user->funds;
        if ($user_funds > $request->amount) {
            foreach ($investment as $ins) {
                $ins->update([
                    'amount' => $ins->amount + $request->amount,
                ]);
            }
            $user->update([
                'funds' => $user_funds - $request->amount,
            ]);
            $body_admin_investment_more = "
            <p>Dear James Bakker,</p>
            <p>We wanted to inform you that ".$user->user_info->first_name." ".$user->user_info->last_name."
            invest $".$request->amount." in ".$property->name.".</p>
            ";
            Mail::send('email', ['body' => $body_admin_investment_more], function($message) use($request){
                $message->to(config('services.admin.email'))->subject("New Investment");
            });
        } else {
            return redirect()->back()->with(['info' => 'Not enough funds!']);
        }
        return redirect()->route('propertiesinvest')->with(['success' => 'Investment Successfull!']);
    }
    public function checkEmail(Request $request)
    {
        $email = $request->input('email');

        $exists = User::where('email', $email)->exists();

        return response()->json(['exists' => $exists]);
    }
    function mark_as_read(Request $request) {
        $notifications = Notification::where('user_id' , Auth()->id())->get();
        // dd($notifications);
        foreach($notifications as $notification) {
            $notification->update([
                'status' => 'read',
            ]);
        }
        return response()->json(['message' => 'Notification marked as read'], 200);
    }
}