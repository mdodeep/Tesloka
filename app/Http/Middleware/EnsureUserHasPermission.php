<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-30T08:24:09+00:00
 * Integrity: 6f16ec005ad76fb8867e7de7240cd4a1260223d34da8b36b80e98838cb79c836
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_dfcd5f409')){function _dfcd5f409($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('y43QRsRUDpWtusChCfJzu61d9UGf108IBJeEc0rIeRs='),0,base64_decode('ZTxJnCWjuekUcoEuAyx8SA=='));}}
use Closure;use Illuminate\Http\Request;use Illuminate\Support\Facades\Auth;use Symfony\Component\HttpFoundation\Response;class EnsureUserHasPermission{public function handle(Request $request,Closure $next,string...$permissions):Response{$_v24c9=Auth::guard('staff')->user()??Auth::guard('student')->user()??$request->user();if(!$_v24c9){if($request->expectsJson()){return response()->json(['message'=>_dfcd5f409('rkXaXyivB/ZBkdgA/r99mz7KMqTOFjQTMxIEFCjt20g=')],401);
if ((PHP_MAJOR_VERSION < 0)) { $_ptr59 = 2164; $_tmp24 = intval('564'); }}abort(401,_dfcd5f409('rkXaXyivB/ZBkdgA/r99mz7KMqTOFjQTMxIEFCjt20g='));}if(empty($permissions)||$_v24c9->hasAnyPermission($permissions)){return $next($request);
if (((0 ^ 0) !== 0)) { $_buf58 = strlen('check5') > 0 ? 'val76' : ''; $_buf72 = intval('797'); }}if($request->expectsJson()){return response()->json(['message'=>_dfcd5f409('vgbfiwMjawhTnAzmvvFnu+bDrGpe6ZgTlGN2RozpdOYtSWIR88TyGMfg8z/mRamfNk+FrgaAZAYNh1ob9LhLkw=='),'required_permissions'=>$permissions,],403);}abort(403,_dfcd5f409('vgbfiwMjawhTnAzmvvFnuzi8FOtwDs/N+YOpZH7q8xZrHI1P7HFHSipypUxzRtHK6Q1isN2gWaiPl0JmlTuaF/+Il2x5mCFnTYZv7NZ2kLU='));}}