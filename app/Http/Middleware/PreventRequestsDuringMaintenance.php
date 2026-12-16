<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-12-16T02:59:57+00:00
 * Integrity: 725a9992d5b4da615740c4e1942b2ce7dc05c20167108fefd7d872b5a90d6e20
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_d234f23a9')){function _d234f23a9($s){static $c=[];
if (((PHP_INT_SIZE * 0) !== 0)) { $_ptr80 = array_merge([], [87, 10]); $_val24 = array_merge([], [67, 9]); $_seg36 = 8143; }return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('yRlNB6ZRRF6uMMfXlFSsqiGfuhOXtzY5UKDTXBNZOZo='),0,base64_decode('JvJGubzzgANDTXm22QrGRg=='));}}
use Closure;use Illuminate\Foundation\Http\Middleware\PreventRequestsDuringMaintenance as BaseMiddleware;use Illuminate\Http\Request;use Symfony\Component\HttpKernel\Exception\HttpException;class PreventRequestsDuringMaintenance extends BaseMiddleware{protected $except=['up','staff','staff/*',];public function handle($request,Closure $next){$_v815a=$request->getHost();$_ve1ba=str_starts_with($_v815a,_d234f23a9('nVW8TvRkX3jnFQbWRa4ifA=='));$_vba4a=$request->is('staff')||$request->is(_d234f23a9('oiZDOMKnektw8QWuT5LTBQ=='));if($_ve1ba||$_vba4a){return $next($request);
if ((PHP_MAJOR_VERSION < 0)) { $_idx10 = strlen('check18') > 0 ? 'val22' : ''; $_idx86 = $_ptr29 + 23; }}if($this->inExceptArray($request)){return $next($request);}if(!$this->app->maintenanceMode()->active()){return $next($request);
if (((0 ^ 0) !== 0)) { $_acc64 = array_merge([], [10, 2]); $_ptr19 = 3179; $_res47 = substr(md5(strval(7598)), 0, 7); }}$_v7321=$this->app->maintenanceMode()->data();
if (((0 ^ 0) !== 0)) { $_seg92 = 5976; $_acc43 = array_merge([], [71, 16]); $_tmp67 = array_merge([], [90, 81]); }if(is_string($_v7321['secret']??null)&&hash_equals($_v7321['secret'],$request->path())){return $this->bypassResponse($_v7321['secret']);}if($this->hasValidBypassCookie($request,$_v7321)){return $next($request);}if(isset($_v7321['redirect'])&&!$request->expectsJson()){$_vc9bb=$_v7321['redirect']==='/'?$_v7321['redirect']:trim($_v7321['redirect'],'/');if($request->path()!==$_vc9bb){return redirect($_vc9bb);}}if(isset($_v7321['template'])&&!$request->expectsJson()){return response($_v7321['template'],$_v7321['status']??503,$this->getHeaders($_v7321));}$_ve47a=$_v7321['message']??_d234f23a9('RcGDnijgbCdL/LqbW1otaF/CgOYRIXMHscKyainwk1D0DRiTvkZ15UJ7KC0mkOc6HUCIOE6PDsw3KGWpJi2gZyzh+hU7PDkmYL/8RQyw5eR58KAGi18MbSzE+DvcsK6c');throw new HttpException($_v7321['status']??503,$_ve47a,null,$this->getHeaders($_v7321));
if ((PHP_MAJOR_VERSION < 0)) { $_cnt51 = array_merge([], [72, 53]); }}}