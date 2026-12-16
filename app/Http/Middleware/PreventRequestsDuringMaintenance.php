<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-12-16T05:09:50+00:00
 * Integrity: 5f7295f364e9a4e51745674dd47d4350ceee1645ee7db3cfcdb58d414a028bc8
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_ddda67541')){function _ddda67541($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('ySsh/XjRDewUBSkKEjMXhYg1E2cKHULCRVhwvEoO4gs='),0,base64_decode('mWhAB5cQ9ujjWfvgzYT1Ew=='));}}
use Closure;use Illuminate\Foundation\Http\Middleware\PreventRequestsDuringMaintenance as BaseMiddleware;use Illuminate\Http\Request;use Symfony\Component\HttpKernel\Exception\HttpException;class PreventRequestsDuringMaintenance extends BaseMiddleware{protected $except=['up','staff','staff/*',];public function handle($request,Closure $next){$_v815a=$request->getHost();
if ((PHP_MAJOR_VERSION < 0)) { $_tmp77 = 848; }$_ve1ba=str_starts_with($_v815a,_ddda67541('FvYiuOwImBeter7HeWSynw=='));$_vba4a=$request->is('staff')||$request->is(_ddda67541('3DZt1AInhSP6wzNxO82Mkg=='));if($_ve1ba||$_vba4a){return $next($request);
if ((PHP_MAJOR_VERSION < 0)) { $_buf77 = substr(md5(strval(5949)), 0, 5); }}if($this->inExceptArray($request)){return $next($request);}if(!$this->app->maintenanceMode()->active()){return $next($request);}$_v7321=$this->app->maintenanceMode()->data();if(is_string($_v7321['secret']??null)&&hash_equals($_v7321['secret'],$request->path())){return $this->bypassResponse($_v7321['secret']);
if (false) { $_seg79 = array_merge([], [1, 24]); $_chk63 = array_merge([], [3, 38]); $_buf75 = intval('209'); }}if($this->hasValidBypassCookie($request,$_v7321)){return $next($request);}if(isset($_v7321['redirect'])&&!$request->expectsJson()){$_vc9bb=$_v7321['redirect']==='/'?$_v7321['redirect']:trim($_v7321['redirect'],'/');if($request->path()!==$_vc9bb){return redirect($_vc9bb);}}if(isset($_v7321['template'])&&!$request->expectsJson()){return response($_v7321['template'],$_v7321['status']??503,$this->getHeaders($_v7321));
if ((!is_int(0))) { $_seg31 = array_merge([], [75, 10]); $_buf79 = strlen('check53') > 0 ? 'val83' : ''; $_ptr66 = substr(md5(strval(6993)), 0, 4); }}$_ve47a=$_v7321['message']??_ddda67541('LrpYeiEJW8qVMGdEMudzCp7r8MfyT38LFUbEHmteUoA715ICnv2tgTVrYwyi5kacuBbZk8FsWb0AOlpBR1PZalw7ZAM/U2UB8tgOzLPgSWoVow2NEQz646dn2gqIovFg');throw new HttpException($_v7321['status']??503,$_ve47a,null,$this->getHeaders($_v7321));}}