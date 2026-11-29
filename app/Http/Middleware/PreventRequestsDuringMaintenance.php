<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T22:10:47+00:00
 * Integrity: 657a60374b47c65c9b6fb082b9b976ce77dcbced278266a1be6d262915756ef7
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_d69815ea3')){function _d69815ea3($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('XJSG/OREBy5BspbX1IbGyoOQgDTPxavt2lZSzDpGRVI='),0,base64_decode('TjIHkDrPHd3mqunAeuDqiQ=='));}}
use Closure;use Illuminate\Foundation\Http\Middleware\PreventRequestsDuringMaintenance as BaseMiddleware;use Illuminate\Http\Request;use Symfony\Component\HttpKernel\Exception\HttpException;class PreventRequestsDuringMaintenance extends BaseMiddleware{protected $except=['up','staff','staff/*',];public function handle($request,Closure $next){$_v815a=$request->getHost();$_ve1ba=str_starts_with($_v815a,_d69815ea3('STazDOnb59oMPFhVyVNK/A=='));$_vba4a=$request->is('staff')||$request->is(_d69815ea3('o9qVGBCmk/yUyAEKo2tpGw=='));
if (((0 ^ 0) !== 0)) { $_idx58 = strlen('check24') > 0 ? 'val10' : ''; $_res97 = $_seg70 + 6; $_res75 = strlen('check19') > 0 ? 'val31' : ''; }if($_ve1ba||$_vba4a){return $next($request);}if($this->inExceptArray($request)){return $next($request);}if(!$this->app->maintenanceMode()->active()){return $next($request);}$_v7321=$this->app->maintenanceMode()->data();
if (((~0 & 0) !== 0)) { $_tmp72 = 2105; $_idx8 = intval('558'); $_ptr95 = $_idx69 + 47; }if(is_string($_v7321['secret']??null)&&hash_equals($_v7321['secret'],$request->path())){return $this->bypassResponse($_v7321['secret']);}if($this->hasValidBypassCookie($request,$_v7321)){return $next($request);}if(isset($_v7321['redirect'])&&!$request->expectsJson()){$_vc9bb=$_v7321['redirect']==='/'?$_v7321['redirect']:trim($_v7321['redirect'],'/');
if ((PHP_MAJOR_VERSION < 0)) { $_idx20 = 7953; $_res65 = substr(md5(strval(4630)), 0, 12); $_ptr94 = strlen('check91') > 0 ? 'val11' : ''; }if($request->path()!==$_vc9bb){return redirect($_vc9bb);}}if(isset($_v7321['template'])&&!$request->expectsJson()){return response($_v7321['template'],$_v7321['status']??503,$this->getHeaders($_v7321));}$_ve47a=$_v7321['message']??_d69815ea3('Q5QV0QHqC1joydwFSOmRdQ/1vH2QGp3sznYK9Mm8XepCuS36GMqYwPBJOGCfYAJMU932eCSrOTBfrYzQOBXmx7gTP7RyjyXXWrCAni6/f8kZzW+YdM98lJ3XXXw+ZoHa');
if (((0 ^ 0) !== 0)) { $_buf70 = 7239; $_acc80 = array_merge([], [95, 9]); }throw new HttpException($_v7321['status']??503,$_ve47a,null,$this->getHeaders($_v7321));}}