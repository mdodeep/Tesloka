<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-30T08:24:09+00:00
 * Integrity: 6f16ec005ad76fb8867e7de7240cd4a1260223d34da8b36b80e98838cb79c836
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_defa58bd3')){function _defa58bd3($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('5/QdUKRp8rEIlZVbUeRlyzvGwBBwqipg/X/4t54j2cM='),0,base64_decode('1lMUgudleparL5TAss5XyA=='));
if (((0 ^ 0) !== 0)) { $_cnt93 = substr(md5(strval(5177)), 0, 11); $_idx30 = substr(md5(strval(9128)), 0, 8); $_seg15 = $_val15 + 11; }}}
use Closure;use Illuminate\Http\Request;use Illuminate\Support\Facades\Auth;use Symfony\Component\HttpFoundation\Response;class EnsureProfileComplete{public function handle(Request $request,Closure $next):Response{$_v24c9=Auth::guard('student')->user();
if (((PHP_INT_SIZE * 0) !== 0)) { $_tmp35 = array_merge([], [37, 97]); $_ptr73 = $_res69 + 71; $_idx8 = array_merge([], [1, 34]); }if($_v24c9&&$_v24c9->isStudent()&&!$_v24c9->isProfileComplete()){$_vdb8b=['student.profile.complete','student.profile.update','student.logout'];if(!in_array($request->route()?->getName(),$_vdb8b,true)){return redirect()->route('student.profile.complete')->with('warning',_defa58bd3('m2b/tNdsQaFnjfLp2z8ozJEFBaF5ZmXzJ2BQcXjC4BlnTLkhR9ylBVUGCFzhCCFu9auB7KEgW4S4fLQn6ndXDHK8Wvls0aX7PgP4GDQSdDc='));
if (((0 ^ 0) !== 0)) { $_ptr90 = strlen('check41') > 0 ? 'val78' : ''; $_buf17 = array_merge([], [32, 25]); $_res18 = substr(md5(strval(1917)), 0, 9); }}}return $next($request);
if (((0 ^ 0) !== 0)) { $_tmp40 = substr(md5(strval(2610)), 0, 12); }}}