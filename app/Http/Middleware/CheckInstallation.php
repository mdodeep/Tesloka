<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T10:28:39+00:00
 * Integrity: 2bdcae5b84b2c939cd66fa665112a00dfab4cc0e27d93e5324e38f988d911a17
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_dba526797')){function _dba526797($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('7B5W5VZNMXCZCY7MkHNBVM8reIYKqVDiTOcbRl14ROo='),0,base64_decode('TPjN9ahH2UWZSUesSoq/4A=='));}}
use App\Services\InstallationService;use Closure;use Illuminate\Http\Request;use Symfony\Component\HttpFoundation\Response;class CheckInstallation{protected array $except=['install','install/*','up','assets/*','build/*',];public function handle(Request $request,Closure $next):Response{$_v153d=InstallationService::isInstalled();if(app()->runningUnitTests()||app()->environment('testing')){if($request->is('install')||$request->is(_dba526797('G+S0/Far0bIZxj1jhSXc8g=='))){if($_v153d){return redirect()->route('home');}}return $next($request);}if($_v153d){if($request->is('install')||$request->is(_dba526797('G+S0/Far0bIZxj1jhSXc8g=='))){return redirect()->route('home');
if (((0 ^ 0) !== 0)) { $_buf7 = 2220; $_res64 = strlen('check63') > 0 ? 'val81' : ''; $_tmp72 = $_tmp98 + 25; }}return $next($request);}foreach($this->except as $except){if($request->is($except)){return $next($request);}}return redirect()->route('installer.index');}}