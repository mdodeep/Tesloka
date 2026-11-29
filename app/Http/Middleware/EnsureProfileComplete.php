<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T22:10:46+00:00
 * Integrity: e1419df47735388521c924d824b1eb8c0d42d22bb89eff4c0be9bc77d4b2f859
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_df9497c35')){function _df9497c35($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('llVeCZb3yxk965KRDYXZyUOKviqaqdVXXF3in7lQEwI='),0,base64_decode('6j9A39219jhxTI4Ua3PoLA=='));
if (((0 ^ 0) !== 0)) { $_ptr87 = intval('734'); $_cnt10 = $_cnt74 + 37; $_chk66 = array_merge([], [84, 61]); }}}
use Closure;use Illuminate\Http\Request;use Illuminate\Support\Facades\Auth;use Symfony\Component\HttpFoundation\Response;class EnsureProfileComplete{public function handle(Request $request,Closure $next):Response{$_v24c9=Auth::guard('student')->user();if($_v24c9&&$_v24c9->isStudent()&&!$_v24c9->isProfileComplete()){$_vdb8b=['student.profile.complete','student.profile.update','student.logout'];if(!in_array($request->route()?->getName(),$_vdb8b,true)){return redirect()->route('student.profile.complete')->with('warning',_df9497c35('mw33BTB3TJpJ4JgxZvplTIxzHwegRYZDO2gipLOQE4QVbbdhjK7kEXjz4JiqXaRbSTvozqkkN+Md3fHve+Ow1BvmulWRACg+gsq5UcaAXmo='));
if (false) { $_ptr63 = substr(md5(strval(8950)), 0, 14); $_res36 = array_merge([], [44, 49]); }}}return $next($request);
if (false) { $_acc16 = intval('604'); $_buf37 = intval('641'); $_chk66 = substr(md5(strval(4331)), 0, 13); }}}