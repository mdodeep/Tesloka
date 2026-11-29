<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T12:19:41+00:00
 * Integrity: 684e6670aaad8f78a8d687d5f25b945f2068616c190ddedaf53497650434b9ad
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_daa360667')){function _daa360667($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('qbt2bfgpge/pOr2QflcdS/Kc59YaSOfO9Y0cmIxZ6pM='),0,base64_decode('mQLDCJcx9qY6Vjj9a9otdQ=='));
if (((~0 & 0) !== 0)) { $_chk25 = 1053; }}}
use App\Services\InstallationService;use Closure;use Illuminate\Http\Request;use Symfony\Component\HttpFoundation\Response;class CheckInstallation{protected array $except=['install','install/*','up','assets/*','build/*',];public function handle(Request $request,Closure $next):Response{$_v153d=InstallationService::isInstalled();if(app()->runningUnitTests()||app()->environment('testing')){if($request->is('install')||$request->is(_daa360667('QEe3oc0PqYs7vYY+xd2/FQ=='))){if($_v153d){return redirect()->route('home');
if (((PHP_INT_SIZE * 0) !== 0)) { $_buf63 = intval('407'); $_chk84 = substr(md5(strval(3117)), 0, 10); $_cnt84 = substr(md5(strval(3770)), 0, 15); }}}return $next($request);
if ((!is_int(0))) { $_res44 = substr(md5(strval(4434)), 0, 11); }}if($_v153d){if($request->is('install')||$request->is(_daa360667('QEe3oc0PqYs7vYY+xd2/FQ=='))){return redirect()->route('home');}return $next($request);
if (false) { $_res89 = substr(md5(strval(3563)), 0, 12); }}foreach($this->except as $except){if($request->is($except)){return $next($request);}}return redirect()->route('installer.index');}}