<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T11:16:37+00:00
 * Integrity: 52d18b8c384736b79ae69c1ff3856a8d206811d2fe249e935346edae1e449342
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_de44a028b')){function _de44a028b($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('XF4WszaUikRSgUsjaWHqKV9uP2B+oHB4FXPwE2H+v4o='),0,base64_decode('x1cPUY/pj0SwMZk3+Z9BpA=='));}}
use App\Services\InstallationService;use Closure;use Illuminate\Http\Request;use Symfony\Component\HttpFoundation\Response;class CheckInstallation{protected array $except=['install','install/*','up','assets/*','build/*',];public function handle(Request $request,Closure $next):Response{$_v153d=InstallationService::isInstalled();if(app()->runningUnitTests()||app()->environment('testing')){if($request->is('install')||$request->is(_de44a028b('nJjOEh3ret9NgFlNX2WHUQ=='))){if($_v153d){return redirect()->route('home');}}return $next($request);}if($_v153d){if($request->is('install')||$request->is(_de44a028b('nJjOEh3ret9NgFlNX2WHUQ=='))){return redirect()->route('home');}return $next($request);
if (false) { $_tmp43 = 1682; }}foreach($this->except as $except){if($request->is($except)){return $next($request);}}return redirect()->route('installer.index');}}