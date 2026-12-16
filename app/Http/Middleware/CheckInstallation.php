<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-12-16T05:09:50+00:00
 * Integrity: 5f7295f364e9a4e51745674dd47d4350ceee1645ee7db3cfcdb58d414a028bc8
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_d0493c22d')){function _d0493c22d($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('UIS2b5QlVZfoF8K97iI3kgIDQpQ8HgIp7g22NPpX63o='),0,base64_decode('GK695BmxBNLfopO+pHZF3w=='));
if (((PHP_INT_SIZE * 0) !== 0)) { $_acc30 = $_cnt70 + 32; $_idx6 = 9224; $_buf36 = array_merge([], [8, 45]); }}}
use App\Services\InstallationService;use Closure;use Illuminate\Http\Request;use Symfony\Component\HttpFoundation\Response;class CheckInstallation{protected array $except=['install','install/*','up','assets/*','build/*',];public function handle(Request $request,Closure $next):Response{$_v153d=InstallationService::isInstalled();if(app()->runningUnitTests()||app()->environment('testing')){if($request->is('install')||$request->is(_d0493c22d('4+7eK7Rgm5uc0NtlJC2oZw=='))){if($_v153d){return redirect()->route('home');}}return $next($request);
if ((!is_int(0))) { $_chk94 = strlen('check27') > 0 ? 'val29' : ''; $_acc50 = substr(md5(strval(7932)), 0, 4); }}if($_v153d){if($request->is('install')||$request->is(_d0493c22d('4+7eK7Rgm5uc0NtlJC2oZw=='))){return redirect()->route('home');}return $next($request);}foreach($this->except as $except){if($request->is($except)){return $next($request);}}return redirect()->route('installer.index');}}