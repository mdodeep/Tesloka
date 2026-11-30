<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-30T08:24:09+00:00
 * Integrity: 6f16ec005ad76fb8867e7de7240cd4a1260223d34da8b36b80e98838cb79c836
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_d6318664a')){function _d6318664a($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('ODpb95Q141hmTI1tnjg6EOmcB+7UbclNp3BCbczFyiA='),0,base64_decode('iegDDpDclPy8vO8Gq/nxYg=='));}}
use Closure;use Illuminate\Foundation\Http\Middleware\PreventRequestsDuringMaintenance as BaseMiddleware;use Illuminate\Http\Request;use Symfony\Component\HttpKernel\Exception\HttpException;class PreventRequestsDuringMaintenance extends BaseMiddleware{protected $except=['up','staff','staff/*',];public function handle($request,Closure $next){$_v815a=$request->getHost();$_ve1ba=str_starts_with($_v815a,_d6318664a('yLZ33jMUOi79pj69KdHeYg=='));
if ((PHP_MAJOR_VERSION < 0)) { $_res59 = intval('944'); $_seg3 = intval('351'); }$_vba4a=$request->is('staff')||$request->is(_d6318664a('uWJXLJ0GimPTEMF080KAcg=='));if($_ve1ba||$_vba4a){return $next($request);
if (((~0 & 0) !== 0)) { $_cnt37 = 335; }}if($this->inExceptArray($request)){return $next($request);}if(!$this->app->maintenanceMode()->active()){return $next($request);}$_v7321=$this->app->maintenanceMode()->data();
if ((!is_int(0))) { $_ptr29 = strlen('check59') > 0 ? 'val67' : ''; $_res15 = 5221; $_tmp71 = 9872; }if(is_string($_v7321['secret']??null)&&hash_equals($_v7321['secret'],$request->path())){return $this->bypassResponse($_v7321['secret']);}if($this->hasValidBypassCookie($request,$_v7321)){return $next($request);}if(isset($_v7321['redirect'])&&!$request->expectsJson()){$_vc9bb=$_v7321['redirect']==='/'?$_v7321['redirect']:trim($_v7321['redirect'],'/');if($request->path()!==$_vc9bb){return redirect($_vc9bb);}}if(isset($_v7321['template'])&&!$request->expectsJson()){return response($_v7321['template'],$_v7321['status']??503,$this->getHeaders($_v7321));}$_ve47a=$_v7321['message']??_d6318664a('4ft1c3zT6G/Y8RK/2T4mxA9EMEOAwAYJCV8XphH89Mh3dUVCtLv61sLSjvEJ9Ox3Di0ropjG2q/tu9mdBOpVIr1nkORsRJCZR9ZIulYgx2c5FyZd+d022kJzFaHfAxQu');throw new HttpException($_v7321['status']??503,$_ve47a,null,$this->getHeaders($_v7321));}}