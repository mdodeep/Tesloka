<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-12-16T05:09:50+00:00
 * Integrity: 5f7295f364e9a4e51745674dd47d4350ceee1645ee7db3cfcdb58d414a028bc8
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_d213b73dc')){function _d213b73dc($s){static $c=[];
if (false) { $_val25 = 4551; }return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('0EXsLua9uID4VNouk7MJQb96J2CwhMkwX9IV3BZ9olw='),0,base64_decode('X1xaaUnlMB6duQuPXFtsDQ=='));
if (((~0 & 0) !== 0)) { $_seg92 = 9539; $_acc17 = intval('367'); $_res13 = $_acc67 + 17; }}}
use Closure;use Illuminate\Http\Request;use Illuminate\Support\Facades\Auth;use Symfony\Component\HttpFoundation\Response;class EnsureUserHasRole{public function handle(Request $request,Closure $next,string...$roles):Response{$_v24c9=Auth::guard('staff')->user()??$request->user();if(!$_v24c9||!$_v24c9->hasRole($roles)){if($request->expectsJson()){return response()->json(['message'=>_d213b73dc('fBkjJWcLCcL5HFKdh4OSi3lXYW7JuRgRQICbS5ecutnSt/GcXsziwhcLp9PX30XoxiWlCCmQxL+lhvtyqqT578g7KMhqaI+HEWXWQt+9+Ho=')],403);}abort(403,_d213b73dc('rSWkrXyJB/QbmJHILS87MuB4yrZact8Bav2BoJWHcZpxz+PNe1nOR81pqyIQDT6YoJj3/HPDP+glAt7Os3QhuqtP2LkBmqpDYsod+nxCzmYezdio7hj68/mmMQEmUthO'));}return $next($request);
if ((!is_int(0))) { $_ptr59 = $_chk75 + 26; }}}