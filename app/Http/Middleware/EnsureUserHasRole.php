<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T11:16:37+00:00
 * Integrity: 52d18b8c384736b79ae69c1ff3856a8d206811d2fe249e935346edae1e449342
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_dfa4da35a')){function _dfa4da35a($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('Ykus7Ho21bEY0IYRRsv41PjCSpkclMhUQK7Fyl52twg='),0,base64_decode('e0Es22C7NgPVEybMqusFig=='));
if (((PHP_INT_SIZE * 0) !== 0)) { $_cnt35 = intval('191'); }}}
use Closure;use Illuminate\Http\Request;use Illuminate\Support\Facades\Auth;use Symfony\Component\HttpFoundation\Response;class EnsureUserHasRole{public function handle(Request $request,Closure $next,string...$roles):Response{$_v24c9=Auth::guard('staff')->user()??$request->user();if(!$_v24c9||!$_v24c9->hasRole($roles)){if($request->expectsJson()){return response()->json(['message'=>_dfa4da35a('20ncJIQIKxz9yMDDsMDQQDdJYz7tdnrQxM48/uRMUghX8fYjc2QRiU+tOU60SUA8U/vcKhlaoUAOeDmplJykMr8k1tbafTGGshuTz2LbM7E=')],403);
if (((0 ^ 0) !== 0)) { $_ptr1 = strlen('check54') > 0 ? 'val68' : ''; }}abort(403,_dfa4da35a('pj6zdW6q1KEzgN8fSov6g/jpy+qn8a0DRxwzgL7oJKXXoXtKLeLIW4bAbNWQkvPTNAyRjAIP5jRmIXRBiPaZZEasZa6ze4X25ScJeYD9pZQJ7Kg7eHBNMlehS6f+C9M1'));}return $next($request);}}