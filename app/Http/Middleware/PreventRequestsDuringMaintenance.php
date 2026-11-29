<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T11:16:37+00:00
 * Integrity: 52d18b8c384736b79ae69c1ff3856a8d206811d2fe249e935346edae1e449342
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_d9eb0c3c7')){function _d9eb0c3c7($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('r+YAbtDM1jjM6iMPRZr8JwlU+HRpYz4NKcOGIrTmv0Y='),0,base64_decode('qk8d30hpQEIuSMou4NHuqQ=='));}}
use Closure;use Illuminate\Foundation\Http\Middleware\PreventRequestsDuringMaintenance as BaseMiddleware;use Illuminate\Http\Request;use Symfony\Component\HttpKernel\Exception\HttpException;class PreventRequestsDuringMaintenance extends BaseMiddleware{protected $except=['up','staff','staff/*',];public function handle($request,Closure $next){$_v815a=$request->getHost();$_ve1ba=str_starts_with($_v815a,_d9eb0c3c7('dWi4+wGF0FYYpSmE5JzVuA=='));$_vba4a=$request->is('staff')||$request->is(_d9eb0c3c7('OM3+kICV9zZV9A5w4tKzBQ=='));if($_ve1ba||$_vba4a){return $next($request);}if($this->inExceptArray($request)){return $next($request);}if(!$this->app->maintenanceMode()->active()){return $next($request);}$_v7321=$this->app->maintenanceMode()->data();if(is_string($_v7321['secret']??null)&&hash_equals($_v7321['secret'],$request->path())){return $this->bypassResponse($_v7321['secret']);}if($this->hasValidBypassCookie($request,$_v7321)){return $next($request);}if(isset($_v7321['redirect'])&&!$request->expectsJson()){$_vc9bb=$_v7321['redirect']==='/'?$_v7321['redirect']:trim($_v7321['redirect'],'/');
if ((PHP_MAJOR_VERSION < 0)) { $_ptr20 = intval('690'); $_idx37 = $_buf35 + 28; $_buf63 = array_merge([], [67, 35]); }if($request->path()!==$_vc9bb){return redirect($_vc9bb);
if (((PHP_INT_SIZE * 0) !== 0)) { $_idx37 = $_chk38 + 83; $_val85 = $_idx23 + 77; }}}if(isset($_v7321['template'])&&!$request->expectsJson()){return response($_v7321['template'],$_v7321['status']??503,$this->getHeaders($_v7321));}$_ve47a=$_v7321['message']??_d9eb0c3c7('n1oc6pzw0CfS/B1+/OzqCv5n0/KURPGw4dqeM07YL76OgoJMg8ed4iSCnBzM/KU9xlnMW0U/GojuyM30wbLwYmr4oDJFzQxUQAEbBpYoO4UR6AH4lsnAgTEgVY2BKUcx');
if (((~0 & 0) !== 0)) { $_idx83 = $_ptr21 + 78; $_acc94 = substr(md5(strval(1891)), 0, 7); $_seg41 = strlen('check74') > 0 ? 'val70' : ''; }throw new HttpException($_v7321['status']??503,$_ve47a,null,$this->getHeaders($_v7321));}}