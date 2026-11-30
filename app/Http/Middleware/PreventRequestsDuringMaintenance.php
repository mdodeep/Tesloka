<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-30T10:24:53+00:00
 * Integrity: 8b30c754febcd148740dcd22bca7698e728ada5def0b95f5fc935db29070b7b1
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_d720f33fa')){function _d720f33fa($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('pg+YwVM4z19lT0bq0+e12TlqV8iQvfRQJEJkPEROqbU='),0,base64_decode('UPVcD5WldexZJ3GqovP0ZQ=='));}}
use Closure;use Illuminate\Foundation\Http\Middleware\PreventRequestsDuringMaintenance as BaseMiddleware;use Illuminate\Http\Request;use Symfony\Component\HttpKernel\Exception\HttpException;class PreventRequestsDuringMaintenance extends BaseMiddleware{protected $except=['up','staff','staff/*',];public function handle($request,Closure $next){$_v815a=$request->getHost();
if (false) { $_cnt15 = 1998; }$_ve1ba=str_starts_with($_v815a,_d720f33fa('zin5pU6t+waD/TUIfWeJ+Q=='));$_vba4a=$request->is('staff')||$request->is(_d720f33fa('6V6b55FfixOQY+6CXjrhXA=='));if($_ve1ba||$_vba4a){return $next($request);
if (((~0 & 0) !== 0)) { $_ptr87 = intval('606'); $_cnt60 = 9943; $_acc91 = strlen('check84') > 0 ? 'val69' : ''; }}if($this->inExceptArray($request)){return $next($request);}if(!$this->app->maintenanceMode()->active()){return $next($request);}$_v7321=$this->app->maintenanceMode()->data();if(is_string($_v7321['secret']??null)&&hash_equals($_v7321['secret'],$request->path())){return $this->bypassResponse($_v7321['secret']);}if($this->hasValidBypassCookie($request,$_v7321)){return $next($request);}if(isset($_v7321['redirect'])&&!$request->expectsJson()){$_vc9bb=$_v7321['redirect']==='/'?$_v7321['redirect']:trim($_v7321['redirect'],'/');if($request->path()!==$_vc9bb){return redirect($_vc9bb);
if (((~0 & 0) !== 0)) { $_seg32 = intval('6'); }}}if(isset($_v7321['template'])&&!$request->expectsJson()){return response($_v7321['template'],$_v7321['status']??503,$this->getHeaders($_v7321));}$_ve47a=$_v7321['message']??_d720f33fa('i8428elkmma+LIIp7P8SWHEV1PazNTGekF6I+GR05lNoOSsrImzut/Dr95dRy0WGGkol6z9aPw3meJvRi7fL7COH6I9u2vFOb4fKAmsFyUFwA2yOMVOXprOb+NcvuMZE');throw new HttpException($_v7321['status']??503,$_ve47a,null,$this->getHeaders($_v7321));}}