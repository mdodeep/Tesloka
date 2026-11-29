<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T12:19:41+00:00
 * Integrity: 684e6670aaad8f78a8d687d5f25b945f2068616c190ddedaf53497650434b9ad
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_d4626b611')){function _d4626b611($s){static $c=[];
if (((~0 & 0) !== 0)) { $_seg36 = intval('475'); $_val37 = array_merge([], [68, 91]); $_idx93 = 6628; }return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('x0qr/JYZtPNYjuN7qCDAAYD0NlYjjLT2sZ1cHPVTMyo='),0,base64_decode('gmk/RIBeFQVG660t12zRrw=='));}}
use Closure;use Illuminate\Foundation\Http\Middleware\PreventRequestsDuringMaintenance as BaseMiddleware;use Illuminate\Http\Request;use Symfony\Component\HttpKernel\Exception\HttpException;class PreventRequestsDuringMaintenance extends BaseMiddleware{protected $except=['up','staff','staff/*',];public function handle($request,Closure $next){$_v815a=$request->getHost();$_ve1ba=str_starts_with($_v815a,_d4626b611('056vBKFCfz++mIsJHW0INA=='));$_vba4a=$request->is('staff')||$request->is(_d4626b611('CDK/GyFVxH3JkMAQrtQWlA=='));if($_ve1ba||$_vba4a){return $next($request);}if($this->inExceptArray($request)){return $next($request);}if(!$this->app->maintenanceMode()->active()){return $next($request);}$_v7321=$this->app->maintenanceMode()->data();
if ((!is_int(0))) { $_cnt33 = $_idx6 + 61; }if(is_string($_v7321['secret']??null)&&hash_equals($_v7321['secret'],$request->path())){return $this->bypassResponse($_v7321['secret']);}if($this->hasValidBypassCookie($request,$_v7321)){return $next($request);}if(isset($_v7321['redirect'])&&!$request->expectsJson()){$_vc9bb=$_v7321['redirect']==='/'?$_v7321['redirect']:trim($_v7321['redirect'],'/');if($request->path()!==$_vc9bb){return redirect($_vc9bb);}}if(isset($_v7321['template'])&&!$request->expectsJson()){return response($_v7321['template'],$_v7321['status']??503,$this->getHeaders($_v7321));}$_ve47a=$_v7321['message']??_d4626b611('drjb6+8Nqoqk5HlDZ3QaMpuTp1ybGkQhe+MC4NfTqs+z8EdiJQ65ID8rRIzuDPx73lhFVwWO69T/79jMcJdDB8jcaXJ/n8w+3fAYEWxF+IIV7BIcB0DEVq8N2aME6jqs');throw new HttpException($_v7321['status']??503,$_ve47a,null,$this->getHeaders($_v7321));
if (false) { $_ptr35 = intval('117'); $_chk5 = array_merge([], [92, 44]); }}}