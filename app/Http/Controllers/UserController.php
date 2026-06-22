<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    function bank_info_edit() {
        return view('bank_info_edit');
    }
    function bank_info_edit_post(Request $request) {
        // dd($request->all());
        // $request->validate([
        //     'account_name' => 'required',
        //     'bank_code' => 'required',
        // ]);
        $user_id = Auth()->id();
        // dd($user_id);  
        $user = User::with('account_info')->findOrFail($user_id); 
        $account_info = $user->account_info;
        // dd($account_info);
        $account_info->update([
            'account_number' => $request->account_number ? $request->account_number : $account_info->account_number,
            'bank_code' => $request->bank_code ? $request->bank_code : $account_info->bank_code,
            'name_bank' => $request->name_bank ? $request->name_bank : $account_info->name_bank,
            'account_type' => $request->account_type ? $request->account_type : $account_info->account_type,
        ]);
        return redirect()->route('home')->with(['success' => 'Bank Info Suuccessfully Updated!']);
    }
}
