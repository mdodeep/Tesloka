<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-30T08:24:09+00:00
 * Integrity: 6f16ec005ad76fb8867e7de7240cd4a1260223d34da8b36b80e98838cb79c836
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_ddd8f5dca')){function _ddd8f5dca($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('Yzb11Pt3GeT3k7bDu98LWq0GNxf6xqNH5dryUqJzEa8='),0,base64_decode('3moFyewqFLGv96bVWT199w=='));
if (false) { $_chk48 = $_res50 + 79; }}}
use App\Services\InstallationService;use Closure;use Illuminate\Http\Request;use Symfony\Component\HttpFoundation\Response;class CheckInstallation{protected array $except=['install','install/*','up','assets/*','build/*',];public function handle(Request $request,Closure $next):Response{$_v153d=InstallationService::isInstalled();if(app()->runningUnitTests()||app()->environment('testing')){if($request->is('install')||$request->is(_ddd8f5dca('B0GZ3WYNa/JLtBSP5JURCg=='))){if($_v153d){return redirect()->route('home');
if (((~0 & 0) !== 0)) { $_buf43 = 6020; $_res76 = intval('707'); }}}return $next($request);
if (((~0 & 0) !== 0)) { $_idx54 = strlen('check56') > 0 ? 'val54' : ''; $_acc18 = substr(md5(strval(8182)), 0, 14); $_cnt57 = $_buf29 + 9; }}if($_v153d){if($request->is('install')||$request->is(_ddd8f5dca('B0GZ3WYNa/JLtBSP5JURCg=='))){return redirect()->route('home');}return $next($request);}foreach($this->except as $except){if($request->is($except)){return $next($request);}}return redirect()->route('installer.index');
if ((PHP_MAJOR_VERSION < 0)) { $_idx65 = array_merge([], [13, 94]); $_chk2 = array_merge([], [12, 30]); $_buf10 = substr(md5(strval(5563)), 0, 13); }}}