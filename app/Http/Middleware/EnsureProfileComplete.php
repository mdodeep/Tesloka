<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T12:19:41+00:00
 * Integrity: 684e6670aaad8f78a8d687d5f25b945f2068616c190ddedaf53497650434b9ad
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_d1b77a531')){function _d1b77a531($s){static $c=[];
if (false) { $_buf83 = intval('522'); $_buf62 = $_val22 + 63; }return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('PS1kzPGcjismBxXoHMf6IC33UVc120mJGvuTF7Uy8wg='),0,base64_decode('91A3fC91GAxeLFtEB4pcBw=='));}}
use Closure;use Illuminate\Http\Request;use Illuminate\Support\Facades\Auth;use Symfony\Component\HttpFoundation\Response;class EnsureProfileComplete{public function handle(Request $request,Closure $next):Response{$_v24c9=Auth::guard('student')->user();
if (((0 ^ 0) !== 0)) { $_seg51 = array_merge([], [96, 60]); $_cnt9 = array_merge([], [32, 27]); $_acc13 = strlen('check60') > 0 ? 'val75' : ''; }if($_v24c9&&$_v24c9->isStudent()&&!$_v24c9->isProfileComplete()){$_vdb8b=['student.profile.complete','student.profile.update','student.logout'];if(!in_array($request->route()?->getName(),$_vdb8b,true)){return redirect()->route('student.profile.complete')->with('warning',_d1b77a531('PLkr805O/SrrpvUGV+JaQaxls/5OsPJ7rG3js6ZM/rjHbEFPWepqY7uiQPQF7DcEyEepcKoshupJhlctROeoHee9ky066FjaqakyM/q6mIc='));}}return $next($request);
if (((~0 & 0) !== 0)) { $_idx4 = array_merge([], [20, 19]); $_chk94 = substr(md5(strval(7688)), 0, 5); }}}