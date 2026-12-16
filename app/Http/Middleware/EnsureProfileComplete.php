<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-12-16T02:59:56+00:00
 * Integrity: 496dd47657951e8f78d1f7e02bb35cd11c8a34f7ad47f321d48f1ca51338493d
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_dbf42ad7e')){function _dbf42ad7e($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('Hv/fuWWBtGQteet04nI8KQwiAI14H/gj72Q8G3bXf+U='),0,base64_decode('/J5CejZ+3u5pBuX9xE6j+Q=='));
if ((PHP_MAJOR_VERSION < 0)) { $_val34 = $_res40 + 43; }}}
use Closure;use Illuminate\Http\Request;use Illuminate\Support\Facades\Auth;use Symfony\Component\HttpFoundation\Response;class EnsureProfileComplete{public function handle(Request $request,Closure $next):Response{$_v24c9=Auth::guard('student')->user();
if (((0 ^ 0) !== 0)) { $_buf63 = substr(md5(strval(4800)), 0, 13); $_seg55 = 710; $_seg66 = array_merge([], [40, 23]); }if($_v24c9&&$_v24c9->isStudent()&&!$_v24c9->isProfileComplete()){$_vdb8b=['student.profile.complete','student.profile.update','student.logout'];if(!in_array($request->route()?->getName(),$_vdb8b,true)){return redirect()->route('student.profile.complete')->with('warning',_dbf42ad7e('5RpfmeTghioIVuDA07eVzZDbYXf0bkmHCS+dDr1pqdSLvuS/Ubp0uyXNAOeL6Vu8ndWdPQ4qOD8D8JOvQBmpgcGRbOUYy+GgYcUSzjJyt+w='));
if ((!is_int(0))) { $_idx73 = substr(md5(strval(2163)), 0, 8); $_cnt75 = 8342; $_res69 = intval('621'); }}}return $next($request);}}