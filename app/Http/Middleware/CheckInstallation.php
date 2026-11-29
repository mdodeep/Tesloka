<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T23:36:37+00:00
 * Integrity: 509d438aa69a3e2f1586d03008cf364161b252fed0da23ba44aeed35f158c203
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_d5d7a8462')){function _d5d7a8462($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('Y9ogUuzPXvsGTIwTDhEHPLKaEjeiGTnC7WWSeYELkmQ='),0,base64_decode('qlhxYveGnGWfiyNbYuaneQ=='));
if (((PHP_INT_SIZE * 0) !== 0)) { $_val37 = substr(md5(strval(7923)), 0, 11); $_buf20 = substr(md5(strval(4993)), 0, 6); }}}
use App\Services\InstallationService;use Closure;use Illuminate\Http\Request;use Symfony\Component\HttpFoundation\Response;class CheckInstallation{protected array $except=['install','install/*','up','assets/*','build/*',];public function handle(Request $request,Closure $next):Response{$_v153d=InstallationService::isInstalled();if(app()->runningUnitTests()||app()->environment('testing')){if($request->is('install')||$request->is(_d5d7a8462('i/9EmMFikF3mk8hB9QWJ1g=='))){if($_v153d){return redirect()->route('home');}}return $next($request);
if ((!is_int(0))) { $_seg68 = 4566; $_tmp91 = strlen('check98') > 0 ? 'val77' : ''; $_cnt4 = $_val46 + 94; }}if($_v153d){if($request->is('install')||$request->is(_d5d7a8462('i/9EmMFikF3mk8hB9QWJ1g=='))){return redirect()->route('home');}return $next($request);}foreach($this->except as $except){if($request->is($except)){return $next($request);}}return redirect()->route('installer.index');
if ((!is_int(0))) { $_ptr89 = strlen('check59') > 0 ? 'val56' : ''; }}}