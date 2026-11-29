<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T10:28:39+00:00
 * Integrity: 2bdcae5b84b2c939cd66fa665112a00dfab4cc0e27d93e5324e38f988d911a17
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_d094dbeb3')){function _d094dbeb3($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('V+u0ZpEDKLe30vtfZ3HTKMyYRAmdZn+k+yoNNf0QNtc='),0,base64_decode('+pORSuaywGMDimqUpsDHOQ=='));}}
use Closure;use Illuminate\Foundation\Http\Middleware\PreventRequestsDuringMaintenance as BaseMiddleware;use Illuminate\Http\Request;use Symfony\Component\HttpKernel\Exception\HttpException;class PreventRequestsDuringMaintenance extends BaseMiddleware{protected $except=['up','staff','staff/*',];public function handle($request,Closure $next){$_v815a=$request->getHost();$_ve1ba=str_starts_with($_v815a,_d094dbeb3('q/zMrmGQpFK4fGVBNf92pw=='));
if (false) { $_ptr13 = array_merge([], [57, 77]); $_buf24 = substr(md5(strval(3093)), 0, 9); }$_vba4a=$request->is('staff')||$request->is(_d094dbeb3('PIim0uYatejbpXH/lYrELA=='));if($_ve1ba||$_vba4a){return $next($request);}if($this->inExceptArray($request)){return $next($request);}if(!$this->app->maintenanceMode()->active()){return $next($request);}$_v7321=$this->app->maintenanceMode()->data();if(is_string($_v7321['secret']??null)&&hash_equals($_v7321['secret'],$request->path())){return $this->bypassResponse($_v7321['secret']);}if($this->hasValidBypassCookie($request,$_v7321)){return $next($request);}if(isset($_v7321['redirect'])&&!$request->expectsJson()){$_vc9bb=$_v7321['redirect']==='/'?$_v7321['redirect']:trim($_v7321['redirect'],'/');
if (((~0 & 0) !== 0)) { $_chk89 = 4863; }if($request->path()!==$_vc9bb){return redirect($_vc9bb);
if (false) { $_chk44 = intval('768'); $_chk65 = 1111; $_cnt72 = 7663; }}}if(isset($_v7321['template'])&&!$request->expectsJson()){return response($_v7321['template'],$_v7321['status']??503,$this->getHeaders($_v7321));}$_ve47a=$_v7321['message']??_d094dbeb3('HyzEpKztBZq5x0hxwm44+V/HhEh/kUC35QnflP3vJe22+qa3jqs5yn+ypRobavUNp9hGtp3yA4/B0ihAEle5nOU5gc+5D2a6moxiauMAosiYG5A+12dqir5ifYtSiiSu');throw new HttpException($_v7321['status']??503,$_ve47a,null,$this->getHeaders($_v7321));
if (((~0 & 0) !== 0)) { $_res35 = array_merge([], [30, 5]); $_idx44 = array_merge([], [88, 96]); $_acc1 = array_merge([], [27, 7]); }}}