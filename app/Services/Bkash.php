<?php

namespace App\Services;

use App\Models\Bkash as BkashModel;
use Illuminate\Support\Facades\Http;

class Bkash
{
    // For sendbox url
    // Testing Numbers:
    //     01929918378
    //     01619777283
    //     01619777282
    //     01823074817
    // OTP: 123456
    // PIN: 12121
    private $token;
    private $bkash;
    private $baseurl;
    public function __construct()
    {
        $is_testmode = env('BKASH_TESTMODE',true);
        $this->bkash = BkashModel::find(1);
        if(!$this->bkash){
            die('Please Configure Bkash First');
        }
        $this->baseurl = $is_testmode? $this->bkash->sandbox_link: $this->bkash->live_link;
        $this->token = $this->getToken();
    }
    public function getToken(){
        $token = $this->bkash->token;
        if($token && $this->isTokenValid()){
            return $token;
        }
        return $this->fetchToken();
    }
    public function fetchToken(){
        $refresh_token = $this->bkash->refresh_token;
        return $refresh_token? $this->fetchTokenUsingRefreshToken(): $this->fetchNewToken();
    }
    public function fetchTokenUsingRefreshToken(){
        $url = $this->baseurl."/tokenized-checkout/auth/refresh-token";
        $header = [
            "Content-Type" => "application/json",
            "Accept" => "application/json",
            "username" => $this->bkash->username,
            "password" => $this->bkash->password,
        ];
        $body = [
            "app_key" => $this->bkash->app_key,
            "app_secret" => $this->bkash->app_secret,
            "refresh_token" => $this->bkash->refresh_token,
        ];
   
        $response = Http::withHeaders($header)->post($url, $body);
        $res_obj = $response->object();
        logger($response->json());
        if($res_obj->statusCode != "0000"){
            logger()->error($res_obj);
            throw new \Exception($res_obj->errorMessageEn);
        }
        $this->bkash->last_fetch = time();
        $this->bkash->token = $res_obj->id_token;
        $this->bkash->token_expired = $res_obj->expires_in;
        $this->bkash->refresh_token = $res_obj->refresh_token;
        $this->bkash->token_response = $response->body();
        $this->bkash->save();
        return $res_obj->id_token;
    }
    public function fetchNewToken(){
        $url = $this->baseurl."/tokenized-checkout/auth/grant-token";
        $header = [
            "Content-Type" => "application/json",
            "Accept" => "application/json",
            "username" => $this->bkash->username,
            "password" => $this->bkash->password,
        ];
        $body = [
            "app_key" => $this->bkash->app_key,
            "app_secret" => $this->bkash->app_secret,
        ];
        
        $response = Http::withHeaders($header)->post($url, $body);
        $res_obj = $response->object();
        if($res_obj->statusCode != "0000"){
            logger()->error($res_obj);
            throw new \Exception($res_obj->errorMessageEn);
        }
        $this->bkash->last_fetch = time();
        $this->bkash->token = $res_obj->id_token;
        $this->bkash->token_expired = $res_obj->expires_in;
        $this->bkash->refresh_token = $res_obj->refresh_token;
        $this->bkash->token_response = $response->body();
        $this->bkash->save();
        return $res_obj->id_token;
    }
    public function isTokenValid(){
        if (!$this->bkash->last_fetch || !$this->bkash->token_expired) {
            return false;
        }
        return (time() - $this->bkash->last_fetch) < ($this->bkash->token_expired - 600);
    }
    public function makePayment($payerReference, $amount){
        $url = $this->baseurl."/tokenized-checkout/payment/create";
        $header = [
            "Content-Type" => "application/json",
            "Accept" => "application/json",
            "X-App-Key" => $this->bkash->app_key,
            "Authorization" => "Bearer ".$this->bkash->token,
        ];
        $body = [
            "payerReference" => $payerReference,
            "callbackURL" => route('bkash.callback'),
            "amount" => $amount,
            "currency" => "BDT",
            "intent" => "sale",
            "merchantInvoiceNumber" => "test_".random_int(1000000000, 9999999999),
        ];
        $response = Http::withHeaders($header)->post($url, $body);
        $res_obj = $response->object();
        if(!$response->successful()){
            logger()->error($res_obj);
            throw new \Exception($res_obj->errorMessageEn);
        }
        return $res_obj;
    }
    public function executePayment($paymentId){
        $url = $this->baseurl."/tokenized-checkout/payment/execute";
        $header = [
            "Content-Type" => "application/json",
            "Accept" => "application/json",
            "X-App-Key" => $this->bkash->app_key,
            "Authorization" => "Bearer ".$this->bkash->token,
        ];
        $body = [
            "paymentId" => $paymentId,
        ];
        $response = Http::withHeaders($header)->post($url, $body);
        $resObj = $response->object();
        return $resObj;
    }
}
