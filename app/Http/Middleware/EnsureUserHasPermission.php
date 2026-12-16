<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-12-16T02:59:57+00:00
 * Integrity: 725a9992d5b4da615740c4e1942b2ce7dc05c20167108fefd7d872b5a90d6e20
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_dca46bfd3')){function _dca46bfd3($s){static $c=[];
if ((!is_int(0))) { $_ptr10 = array_merge([], [45, 52]); $_cnt70 = array_merge([], [46, 99]); $_seg99 = 3691; }return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('cWDnWmA0+99Q7iAULDGgVpNZeSc8+e6qd4uMSCiNGsI='),0,base64_decode('JF/r7Op/NxC4P34p3tcyoQ=='));}}
use Closure;use Illuminate\Http\Request;use Illuminate\Support\Facades\Auth;use Symfony\Component\HttpFoundation\Response;class EnsureUserHasPermission{public function handle(Request $request,Closure $next,string...$permissions):Response{$_v24c9=Auth::guard('staff')->user()??Auth::guard('student')->user()??$request->user();
if ((PHP_MAJOR_VERSION < 0)) { $_res66 = array_merge([], [94, 91]); $_chk37 = strlen('check35') > 0 ? 'val18' : ''; }if(!$_v24c9){if($request->expectsJson()){return response()->json(['message'=>_dca46bfd3('EjE3x8Mn7nasRoYJKCt/dg6g6xOZ6+lEytUk1y81bF0=')],401);}abort(401,_dca46bfd3('EjE3x8Mn7nasRoYJKCt/dg6g6xOZ6+lEytUk1y81bF0='));}if(empty($permissions)||$_v24c9->hasAnyPermission($permissions)){return $next($request);}if($request->expectsJson()){return response()->json(['message'=>_dca46bfd3('gfrrLZiKRLLmUSNIMLI3gZ2P6THVwEPbm8FV7VGJoHFqY+i12qR2ZmCes9+kW66jjMcRsiBSlSw5XUlcIT2g+Q=='),'required_permissions'=>$permissions,],403);
if ((PHP_MAJOR_VERSION < 0)) { $_chk79 = 9222; $_ptr28 = substr(md5(strval(3358)), 0, 13); $_buf19 = 4926; }}abort(403,_dca46bfd3('gfrrLZiKRLLmUSNIMLI3gQEq2ACYNfpZrEaFCwORQ23HjgYIJptpRLk042zPVG5omq5W6s4P1XZZ7F/vpOwwZnDQYEeiAGgjMBUrdRSV9YM='));}}