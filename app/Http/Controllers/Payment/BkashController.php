<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Models\Bkash;
use Illuminate\Http\Request;
use App\Services\Bkash as BkashService;

class BkashController extends Controller
{
    protected $bkash;
    private function getBkash(){
        return $this->bkash?: new BkashService();
    }
    public function make_payment(Request $request){
        $bkash = $this->getBkash();
        $response = $bkash->makePayment("01929918378", "100");
        $paymentID = $response->paymentId; //save it to database against user
        $amount = $response->amount; //Payment Amount Acknowledged By Bkash
        $paymentCreateTime = $response->paymentCreateTime; //Payment Create Time Acknowledged By Bkash
        $transactionStatus = $response->transactionStatus; //Payment Create Time Acknowledged By Bkash
        return redirect($response->bkashURL);
    }
    
    public function callback(Request $request){
        $bkash = $this->getBkash();
        $paymentID = $request->paymentID;
        if($request->status =='success'){
            $response = $bkash->executePayment($paymentID);
            if(isset($response->transactionStatus) && $response->transactionStatus == "Completed"){
                dd('payment complete');
            }
            dd('payment unsuccessful');
        }
        if($request->status =='failure'){
            // do something when payment failed
            dd('Bkash Payment Failed');
        }
        if($request->status =='cancel'){
            // do something when payment failed
            dd('Bkash Payment Canceled');
        }
    }
    public function setup(){
        $bkash = Bkash::find(1);
        return view('bkash',compact('bkash'));
    }
    public function setup_save(Request $request){
        $request->validate([
            'live_link' => 'required',
            'sandbox_link' => 'required',
            'username' => 'required',
            'password' => 'required',
            'app_key' => 'required',
            'app_secret' => 'required',
        ]);
        $bkash_setup = Bkash::firstOrCreate(['id' => 1]);
        $bkash_setup->live_link = $request->live_link;
        $bkash_setup->sandbox_link = $request->sandbox_link;
        $bkash_setup->username = $request->username;
        $bkash_setup->password = $request->password;
        $bkash_setup->app_key = $request->app_key;
        $bkash_setup->app_secret = $request->app_secret;
        $bkash_setup->save();
        return back();
    }
}
