<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T10:28:39+00:00
 * Integrity: 2bdcae5b84b2c939cd66fa665112a00dfab4cc0e27d93e5324e38f988d911a17
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_d73e2372f')){function _d73e2372f($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('Vih4Vrw9yprSvt/JfIV9rM706zn4uvGoqwbEfBDc5gE='),0,base64_decode('e1TJfVkIe48ZqHsANhsbQA=='));}}
use Closure;use Illuminate\Http\Request;use Illuminate\Support\Facades\Auth;use Symfony\Component\HttpFoundation\Response;class EnsureProfileComplete{public function handle(Request $request,Closure $next):Response{$_v24c9=Auth::guard('student')->user();
if (false) { $_chk20 = intval('997'); $_tmp27 = substr(md5(strval(3449)), 0, 8); $_chk45 = $_chk93 + 25; }if($_v24c9&&$_v24c9->isStudent()&&!$_v24c9->isProfileComplete()){$_vdb8b=['student.profile.complete','student.profile.update','student.logout'];if(!in_array($request->route()?->getName(),$_vdb8b,true)){return redirect()->route('student.profile.complete')->with('warning',_d73e2372f('xDrW/AyzT2yDMYzI56kQ0O2vCOadwfiP32cpOS09YmeCeHjAk3bYzspOlRsTNU1GZMOe4UhhigysN+usN5hRx3yRH7l5lHrlbo63M+zxVqU='));}}return $next($request);}}