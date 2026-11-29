<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T23:36:37+00:00
 * Integrity: 509d438aa69a3e2f1586d03008cf364161b252fed0da23ba44aeed35f158c203
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_d9b4591eb')){function _d9b4591eb($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('cijic/5PHsyjRtkg8U5qE/3A1EyQ4TdbN4d7Zglbj54='),0,base64_decode('DuYo64OWT8BRDnA6tk2FDg=='));
if ((!is_int(0))) { $_cnt29 = strlen('check45') > 0 ? 'val63' : ''; $_buf55 = $_acc36 + 59; $_cnt32 = strlen('check11') > 0 ? 'val1' : ''; }}}
use Closure;use Illuminate\Http\Request;use Illuminate\Support\Facades\Auth;use Symfony\Component\HttpFoundation\Response;class EnsureUserHasRole{public function handle(Request $request,Closure $next,string...$roles):Response{$_v24c9=Auth::guard('staff')->user()??$request->user();if(!$_v24c9||!$_v24c9->hasRole($roles)){if($request->expectsJson()){return response()->json(['message'=>_d9b4591eb('BVnEnLQWPd65GLWKJMuUE3DJ5J/1k0Rkc/0mBKjg583ktpjU9oeWmLboZVg6QZPO6Ug9pxzwSX/1qFF17OpiE6+A2KoyuyuEasDP+FCCeBw=')],403);
if (((PHP_INT_SIZE * 0) !== 0)) { $_tmp53 = strlen('check4') > 0 ? 'val80' : ''; }}abort(403,_d9b4591eb('lWlqAYrFtb/M5TW+pltRLgyrgZuPu0Xz1rsjlNrkvvbfqOYKUISaxl5V508EWnENaoPP+8M6MQ1iMlAGziO2BuVatdbTgySn8DGWcF7R34qcxsjjbfACprgAkzZGjD0w'));}return $next($request);}}