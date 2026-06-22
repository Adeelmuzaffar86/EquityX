<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserInfo;
use App\Models\User;
use App\Models\Profit;
use App\Models\Investment;
class AdminController extends Controller
{
    function index() {
        $user_count = count(User::get());
        $ins_count = count(Investment::get());
        return view('admin.dashboard',compact('user_count','ins_count'));
    }
    function registration() {
        $users = UserInfo::with('user')->get();
        return view('admin.registration_listing',compact('users'));
    }
    function registration_detail(Request $request,$id) {
        $user_detail = User::with('user_info')->findOrFail($id);
        return view('admin.registration_detail',compact('user_detail'));
    }
    function user_status_update(Request $request,$id) {
        $user_detail = UserInfo::with('user')->findOrFail($id);
        // dd($user_detail);
        global $status;
        $status = '';
        if ($user_detail->user->status == 'Inactive') {
            $status = 'Active';
        }
        if ($user_detail->user->status == 'Active') {
            $status = 'Inactive';
        }
        $user_detail->user->update([
            'status' => $status,
        ]);
        return redirect()->route('registration')->with(['success' => "Status Updated Successfully!"]);
    }
    function investments_admin() {
        $investments = Investment::with('user','property')->get();
        // dd($investments);
        return view('admin.investments_listing',compact('investments'));
    }
    function user_investments(Request $request,$id) {
        $user_detail = User::with('user_info','investments')->findOrFail($id);
        // dd($user_detail);
        return view('admin.user_investments',compact('user_detail'));
    }
    function user_profit(Request $request) {
        $request->validate([
            'percent' => 'required',
        ]);

        $amount = $request->invest_amount * ($request->percent/100);
        // dd($amount);

        Profit::create([
            'amount' => $amount,
            'percent' => $request->percent,
            'property_id' => $request->property_id,
            'investment_id' => $request->investment_id,
            'user_id' => $request->user_id,
        ]);
        return redirect()->back()->with(['success' => 'Profit Added Successfully!']);
    }
}
