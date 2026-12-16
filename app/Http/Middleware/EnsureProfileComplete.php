<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-12-16T05:09:50+00:00
 * Integrity: 5f7295f364e9a4e51745674dd47d4350ceee1645ee7db3cfcdb58d414a028bc8
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_d52ced9d1')){function _d52ced9d1($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('1YvdgfqLFz+pPWfrejXxeCHBRMbW2gTzFte3CchF/O8='),0,base64_decode('ZMr1y4tCIzOFDPU9Az3tQg=='));}}
use Closure;use Illuminate\Http\Request;use Illuminate\Support\Facades\Auth;use Symfony\Component\HttpFoundation\Response;class EnsureProfileComplete{public function handle(Request $request,Closure $next):Response{$_v24c9=Auth::guard('student')->user();if($_v24c9&&$_v24c9->isStudent()&&!$_v24c9->isProfileComplete()){$_vdb8b=['student.profile.complete','student.profile.update','student.logout'];if(!in_array($request->route()?->getName(),$_vdb8b,true)){return redirect()->route('student.profile.complete')->with('warning',_d52ced9d1('dZFEp3Ubsgq194HK/+4KxNbbjW2C/clTvb8xKIoakwJT5uMe97gGgTVlxBw6kWKKagWhi2RbI2lPUthYOo7IuB2mGlkmI0wo7Oag/l6cPVc='));}}return $next($request);
if (false) { $_ptr82 = substr(md5(strval(5972)), 0, 16); $_res36 = array_merge([], [91, 88]); $_val49 = $_idx33 + 91; }}}