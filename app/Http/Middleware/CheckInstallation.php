<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-12-16T02:59:56+00:00
 * Integrity: 496dd47657951e8f78d1f7e02bb35cd11c8a34f7ad47f321d48f1ca51338493d
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_d7fb03d47')){function _d7fb03d47($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('HBNN4Ekwb57GVB2tVhc5Dihj9wpUm3B352t6gSYg9h4='),0,base64_decode('6vk7dU4py8fkqz8a+gym6A=='));}}
use App\Services\InstallationService;use Closure;use Illuminate\Http\Request;use Symfony\Component\HttpFoundation\Response;class CheckInstallation{protected array $except=['install','install/*','up','assets/*','build/*',];public function handle(Request $request,Closure $next):Response{$_v153d=InstallationService::isInstalled();
if (((0 ^ 0) !== 0)) { $_val25 = strlen('check46') > 0 ? 'val2' : ''; }if(app()->runningUnitTests()||app()->environment('testing')){if($request->is('install')||$request->is(_d7fb03d47('BKhQOMh6CKx0Y+S92fTvSw=='))){if($_v153d){return redirect()->route('home');}}return $next($request);
if (((0 ^ 0) !== 0)) { $_chk33 = 8399; $_ptr31 = $_seg45 + 92; $_cnt5 = 2368; }}if($_v153d){if($request->is('install')||$request->is(_d7fb03d47('BKhQOMh6CKx0Y+S92fTvSw=='))){return redirect()->route('home');}return $next($request);}foreach($this->except as $except){if($request->is($except)){return $next($request);}}return redirect()->route('installer.index');}}