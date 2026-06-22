<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use GoCardlessPro\Client;
use GoCardlessPro\Webhook;
use App\Models\User;
use App\Models\Notification;
use App\Models\Payment;
use Carbon\Carbon;

class GoCardlessController extends Controller
{
    function payment_form() {
        return view('gocardlessform');
    }
    function payment_gocardless(Request $request) {
        try {
        $user_id = (string) Auth()->user()->id;
        $user = User::findOrFail($user_id);
        $client = new Client([
            'access_token' => config('services.gocardless.token'),
            'environment' => config('services.gocardless.environment'),
        ]);
        $customer = $client->customers()->create([
            'params' => [
                'given_name' => $user->user_info->first_name,
                'family_name' => $user->user_info->last_name,
                'email' => $user->email,
                'address_line1' => $user->user_info->address_line_one,
                'postal_code' => $user->user_info->zip_code,
                'country_code' => 'US',
                'city' => $user->user_info->city,
                'region' => 'NY',
            ],
        ]);
        $customerID = $customer->id;
        // this will work conditionally. From here
        $bankAccount = $client->customerBankAccounts()->create([
            'params' => [
                'account_holder_name' => $user->user_info->first_name . $user->user_info->last_name,
                'account_number' => $user->account_info->account_number, 
                'bank_code' => $user->account_info->bank_code, 
                'country_code' => 'US', 
                "account_type" => $user->account_info->account_type,
                'links' => [
                    'customer' => $customerID, 
                ],
            ],
        ]);
        $bankAccountID = $bankAccount->id;
        $mandate = $client->mandates()->create([
            'params' => [
                'metadata' => [
                    'customer_id' => $customerID, 
                ],
                'links' => [
                    'customer_bank_account' => $bankAccountID, 
                ],
                'scheme' => 'ach',
                'payer_ip_address' => '65.209.42.170',
            ],
        ]);
        $mandateId = (string) $mandate->id;
        $payment = $client->payments()->create([
            'params' => [
                'amount' => $request->amount * 100,
                'currency' => 'USD',
                'metadata' => [
                    'user_id' => $user_id,
                ],
                'links' => [
                    'mandate' => $mandateId, 
                ],
            ],
        ]);
        // TO here
        $paymentId = $payment->id;

        // $paymentToCheck = $client->payments()->get($paymentId);
        Payment::create([
            'user_id' => $user->id,
            'payment_id' => $paymentId,
            'amount' => $request->amount,
            'status' => $payment->status,
        ]);
        return redirect()->back()->with(['success' => 'Funds added successfully! (Pending)']);
    } catch (\Exception $e) {
        // dd($e,'Error');
        return redirect()->back()->with(['error' => 'An error occured']);
    }
    }
public function gocardlessWebhook(Request $request)
    {
        $webhookSecret = 'ckIFertJyq7YzwNqmAAd3uMxaHVHUlgQA7ZiAJ0r5CMSSuYaH8';
        
        $rawPayload = $request->getContent();
        $signatureHeader = $request->header('Webhook-Signature');
        $data = json_decode($request->getContent(), true);

        foreach ($data['events'] as $event) {
            if ($event['resource_type'] == 'payments' && $event['action'] == 'confirmed') {
                // \Log::error("Payment collected: " . json_encode($event));

                $user = User::findOrFail($event['resource_metadata']['user_id']);
                $payment = Payment::findOrFail($event['links']['payment']);
                $payment_amount = $payment->amount;
                $user->update([
                    'funds' => $user->funds + $payment_amount,
                ]);
                $payment->update([
                    'status' => $event['action'],
                ]);
                $today = Carbon::now();

                // Format the date as dd-mm-yyyy
                $formattedDate = $today->format('d-m-Y');
                Notification::create([
                    'user_id' => $user->id,
                    'message' => '$'.$payment_amount.' added to your account successfully on '.$formattedDate.'.',
                    'status' => 'unread',
                ]);
                return response()->json(['message' => 'Payment Collected'], 200);
            }
        }
        return response()->json(['message' => 'Webhook processed'], 200);
    }
}