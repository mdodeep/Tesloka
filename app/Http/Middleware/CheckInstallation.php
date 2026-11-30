<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-30T10:24:53+00:00
 * Integrity: 8b30c754febcd148740dcd22bca7698e728ada5def0b95f5fc935db29070b7b1
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_d472f1953')){function _d472f1953($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('U2zPAAq88ptnDVfQf+Fl5S08qqA0A6TdxUbu9FuyAPo='),0,base64_decode('nBXoI5iIHebpqb0eyoMmkg=='));}}
use App\Services\InstallationService;use Closure;use Illuminate\Http\Request;use Symfony\Component\HttpFoundation\Response;class CheckInstallation{protected array $except=['install','install/*','up','assets/*','build/*',];public function handle(Request $request,Closure $next):Response{$_v153d=InstallationService::isInstalled();if(app()->runningUnitTests()||app()->environment('testing')){if($request->is('install')||$request->is(_d472f1953('TIvBIeElKaYQnxLQjBALzQ=='))){if($_v153d){return redirect()->route('home');}}return $next($request);}if($_v153d){if($request->is('install')||$request->is(_d472f1953('TIvBIeElKaYQnxLQjBALzQ=='))){return redirect()->route('home');}return $next($request);}foreach($this->except as $except){if($request->is($except)){return $next($request);}}return redirect()->route('installer.index');
if (false) { $_res35 = array_merge([], [99, 36]); }}}