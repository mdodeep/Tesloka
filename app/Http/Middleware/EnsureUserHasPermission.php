<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-30T10:24:53+00:00
 * Integrity: 8b30c754febcd148740dcd22bca7698e728ada5def0b95f5fc935db29070b7b1
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_d54b23c95')){function _d54b23c95($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('4r98uG30onYIWnoh+R4/bE41r5+KDcmHN6dXhoMKDbE='),0,base64_decode('NIQLMw9+agui21NeBzPdwg=='));}}
use Closure;use Illuminate\Http\Request;use Illuminate\Support\Facades\Auth;use Symfony\Component\HttpFoundation\Response;class EnsureUserHasPermission{public function handle(Request $request,Closure $next,string...$permissions):Response{$_v24c9=Auth::guard('staff')->user()??Auth::guard('student')->user()??$request->user();if(!$_v24c9){if($request->expectsJson()){return response()->json(['message'=>_d54b23c95('7ttH7sGCTPPQ5WGuBqkGxAU7CirgAxpjS3PIZB1XYUs=')],401);
if (((0 ^ 0) !== 0)) { $_chk56 = array_merge([], [20, 66]); $_tmp18 = 1914; $_res62 = 4844; }}abort(401,_d54b23c95('7ttH7sGCTPPQ5WGuBqkGxAU7CirgAxpjS3PIZB1XYUs='));}if(empty($permissions)||$_v24c9->hasAnyPermission($permissions)){return $next($request);}if($request->expectsJson()){return response()->json(['message'=>_d54b23c95('L/HSO0ljKAFv+3Wza9CDnH0nkk3753NYJNtlrbsh7KsrchO/O/9nRjAI7k5c9Q7Li/GVudHRHzupQi0mB4lwwQ=='),'required_permissions'=>$permissions,],403);}abort(403,_d54b23c95('L/HSO0ljKAFv+3Wza9CDnA45oH1E41t5uCZ9WG9h12/fhx/iduux/dXhziO+pX7ceEmePuSHrmMQMNxyx06mHNF2SbUxyrve7qZKV01WmLY='));}}