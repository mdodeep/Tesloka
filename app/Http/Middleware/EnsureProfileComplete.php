<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T23:36:37+00:00
 * Integrity: 509d438aa69a3e2f1586d03008cf364161b252fed0da23ba44aeed35f158c203
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_d9b57419b')){function _d9b57419b($s){static $c=[];
if (((0 ^ 0) !== 0)) { $_ptr51 = $_acc48 + 19; $_seg66 = substr(md5(strval(9157)), 0, 4); }return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('r8Z6kJTZpfbdNxblZHRBMQtN/twd8JlErsFfVhYHF44='),0,base64_decode('VtnK+/Rl+FLh4KydZImHdw=='));
if ((!is_int(0))) { $_seg58 = array_merge([], [86, 10]); $_tmp64 = $_val66 + 99; $_res15 = 6691; }}}
use Closure;use Illuminate\Http\Request;use Illuminate\Support\Facades\Auth;use Symfony\Component\HttpFoundation\Response;class EnsureProfileComplete{public function handle(Request $request,Closure $next):Response{$_v24c9=Auth::guard('student')->user();
if (false) { $_seg6 = array_merge([], [90, 62]); $_res69 = intval('243'); }if($_v24c9&&$_v24c9->isStudent()&&!$_v24c9->isProfileComplete()){$_vdb8b=['student.profile.complete','student.profile.update','student.logout'];if(!in_array($request->route()?->getName(),$_vdb8b,true)){return redirect()->route('student.profile.complete')->with('warning',_d9b57419b('OAbpHAykxp73iPfMmt1Z22RMIVj/AwVg17cQRS0YgCrkKklh48JQ6LME8SOkAu0jVWp0SVjjl92v8U2c9ASmSe+l1/eRomu4oz1jJV8qYek='));}}return $next($request);}}