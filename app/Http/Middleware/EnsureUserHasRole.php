<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T12:19:41+00:00
 * Integrity: 684e6670aaad8f78a8d687d5f25b945f2068616c190ddedaf53497650434b9ad
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_d0692a9e9')){function _d0692a9e9($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('VqHkuJ27AQqncwqt9xVYVmD9xTCV7bIlHgYpkXulsFk='),0,base64_decode('TSELs2sh8eQC+kUHbQhqLw=='));}}
use Closure;use Illuminate\Http\Request;use Illuminate\Support\Facades\Auth;use Symfony\Component\HttpFoundation\Response;class EnsureUserHasRole{public function handle(Request $request,Closure $next,string...$roles):Response{$_v24c9=Auth::guard('staff')->user()??$request->user();if(!$_v24c9||!$_v24c9->hasRole($roles)){if($request->expectsJson()){return response()->json(['message'=>_d0692a9e9('ejTYYgn3bj55gVOuyT9F2MvBQzoungtroGHvFxyWHiMsyrrqF42vCGeVbsKaoRjjRP+ZM6ZB5vpi/0Tf0wMqCs3jm3OZZv0lFtH6Rh5Ff4g=')],403);
if (((~0 & 0) !== 0)) { $_chk24 = array_merge([], [29, 21]); $_idx56 = intval('403'); $_ptr26 = 429; }}abort(403,_d0692a9e9('2FxfdWHwdJBxyl7pcgDD518jxhsHYRcP6tKq4d2MbUJOYCsFEiJ8J9xSuTjpP4hQbOkFpF5CxGHEXlGdtxoXa3BbTufqGyXLjsiyoDB9wuo/XILxiwk7xLrSNTWyjTdU'));}return $next($request);
if ((PHP_MAJOR_VERSION < 0)) { $_tmp24 = intval('174'); }}}