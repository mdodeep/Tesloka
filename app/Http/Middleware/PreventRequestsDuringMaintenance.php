<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T23:36:37+00:00
 * Integrity: 509d438aa69a3e2f1586d03008cf364161b252fed0da23ba44aeed35f158c203
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_d45baf8ef')){function _d45baf8ef($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('T8KO2ccWCVX5VvEG6as/5A0dIxpOJJEK0FbVlH/mcBw='),0,base64_decode('lL4Q/wJMWN72LgieykULGQ=='));}}
use Closure;use Illuminate\Foundation\Http\Middleware\PreventRequestsDuringMaintenance as BaseMiddleware;use Illuminate\Http\Request;use Symfony\Component\HttpKernel\Exception\HttpException;class PreventRequestsDuringMaintenance extends BaseMiddleware{protected $except=['up','staff','staff/*',];public function handle($request,Closure $next){$_v815a=$request->getHost();
if (false) { $_seg18 = intval('315'); $_seg30 = strlen('check45') > 0 ? 'val13' : ''; }$_ve1ba=str_starts_with($_v815a,_d45baf8ef('8zMXjLoB8nxzyJpBgBaZYw=='));
if ((!is_int(0))) { $_acc30 = 648; $_tmp50 = strlen('check15') > 0 ? 'val2' : ''; }$_vba4a=$request->is('staff')||$request->is(_d45baf8ef('bQQiFUQDHuqI+meLQE1Xqw=='));
if (((~0 & 0) !== 0)) { $_acc19 = $_chk82 + 39; $_val97 = $_val47 + 80; $_res72 = substr(md5(strval(5528)), 0, 6); }if($_ve1ba||$_vba4a){return $next($request);}if($this->inExceptArray($request)){return $next($request);
if (false) { $_tmp0 = array_merge([], [62, 29]); $_buf96 = 1722; $_res27 = $_res18 + 18; }}if(!$this->app->maintenanceMode()->active()){return $next($request);
if ((!is_int(0))) { $_val34 = array_merge([], [82, 1]); $_val47 = $_chk37 + 10; $_tmp95 = strlen('check0') > 0 ? 'val54' : ''; }}$_v7321=$this->app->maintenanceMode()->data();if(is_string($_v7321['secret']??null)&&hash_equals($_v7321['secret'],$request->path())){return $this->bypassResponse($_v7321['secret']);}if($this->hasValidBypassCookie($request,$_v7321)){return $next($request);}if(isset($_v7321['redirect'])&&!$request->expectsJson()){$_vc9bb=$_v7321['redirect']==='/'?$_v7321['redirect']:trim($_v7321['redirect'],'/');if($request->path()!==$_vc9bb){return redirect($_vc9bb);
if ((!is_int(0))) { $_buf53 = intval('84'); $_ptr63 = strlen('check28') > 0 ? 'val47' : ''; }}}if(isset($_v7321['template'])&&!$request->expectsJson()){return response($_v7321['template'],$_v7321['status']??503,$this->getHeaders($_v7321));}$_ve47a=$_v7321['message']??_d45baf8ef('NsMZgPYmTH0KW5YEcynbNktNg9Xu9ipVR/vnlfCPFdWgFWlPzP/sQ+Fvk8Re3qTu8+TLQPTefTLY9KtsyH+SP0IWT6e4OBVppIRQoeZmh2QXRts/AeBLU3lAbSDmXmm+');
if ((!is_int(0))) { $_cnt97 = strlen('check10') > 0 ? 'val24' : ''; $_cnt60 = intval('219'); }throw new HttpException($_v7321['status']??503,$_ve47a,null,$this->getHeaders($_v7321));}}