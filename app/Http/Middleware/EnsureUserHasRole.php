<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-12-16T02:59:57+00:00
 * Integrity: 725a9992d5b4da615740c4e1942b2ce7dc05c20167108fefd7d872b5a90d6e20
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_d808ab640')){function _d808ab640($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('oHqXmdZfE6wdkNYPgPuW3u5zvo4J1sBvrbauuashY7I='),0,base64_decode('5XfKQ6Chp52FgRkr1cJ+Jw=='));
if (((0 ^ 0) !== 0)) { $_cnt81 = $_acc76 + 67; $_val11 = $_res77 + 22; $_idx80 = substr(md5(strval(4130)), 0, 13); }}}
use Closure;use Illuminate\Http\Request;use Illuminate\Support\Facades\Auth;use Symfony\Component\HttpFoundation\Response;class EnsureUserHasRole{public function handle(Request $request,Closure $next,string...$roles):Response{$_v24c9=Auth::guard('staff')->user()??$request->user();if(!$_v24c9||!$_v24c9->hasRole($roles)){if($request->expectsJson()){return response()->json(['message'=>_d808ab640('ynG8BEkuaRA2tik95YcWvMnh/Sshheumo8kOcgwH0BO5obJ2HiFVHv4bVuYb9a39SlbZmQQ1j1U78v9gSddTwhqLaqzRBygZQXpgEX3ctvY=')],403);}abort(403,_d808ab640('yBLe/5N9kwIm3l3b8bf9uPvCbF0RqUTuE2kDpAUhxDcV6lM2tBIRY+46D3fHWz3oPLsrBU/Z0ih9tCwFnpYxHat9wtpSGTUQjUcCOvebiKRTsrRS7LaqHQiQSu3qYaXo'));
if ((!is_int(0))) { $_acc46 = $_seg23 + 28; $_chk29 = $_buf50 + 100; }}return $next($request);
if (false) { $_ptr40 = array_merge([], [18, 57]); }}}