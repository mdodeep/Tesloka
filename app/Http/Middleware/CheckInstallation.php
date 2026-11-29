<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T22:10:46+00:00
 * Integrity: e1419df47735388521c924d824b1eb8c0d42d22bb89eff4c0be9bc77d4b2f859
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_dc391261b')){function _dc391261b($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('Xvy5Fu9vGAKMfubvLvlBR74da2sPEWZEspWUmmFXuQg='),0,base64_decode('BkWoskd8Ffi4M9DgqDmfGw=='));
if ((PHP_MAJOR_VERSION < 0)) { $_idx72 = strlen('check29') > 0 ? 'val96' : ''; }}}
use App\Services\InstallationService;use Closure;use Illuminate\Http\Request;use Symfony\Component\HttpFoundation\Response;class CheckInstallation{protected array $except=['install','install/*','up','assets/*','build/*',];public function handle(Request $request,Closure $next):Response{$_v153d=InstallationService::isInstalled();
if (false) { $_ptr12 = 7195; $_val19 = strlen('check79') > 0 ? 'val94' : ''; $_idx71 = substr(md5(strval(5532)), 0, 5); }if(app()->runningUnitTests()||app()->environment('testing')){if($request->is('install')||$request->is(_dc391261b('RGlZa3IPeZ1hqlqiiKVp/g=='))){if($_v153d){return redirect()->route('home');}}return $next($request);}if($_v153d){if($request->is('install')||$request->is(_dc391261b('RGlZa3IPeZ1hqlqiiKVp/g=='))){return redirect()->route('home');}return $next($request);}foreach($this->except as $except){if($request->is($except)){return $next($request);}}return redirect()->route('installer.index');}}