<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-30T08:24:09+00:00
 * Integrity: 6f16ec005ad76fb8867e7de7240cd4a1260223d34da8b36b80e98838cb79c836
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_dcecea769')){function _dcecea769($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('TWxJz72G/jYFl8Rq08U8iZXp7gUW8UssRQPvyF4DDyo='),0,base64_decode('RrGPNdYk7iY2MI4nGgSjaQ=='));}}
use App\Models\ApiKey;use Closure;use Illuminate\Http\Request;use Symfony\Component\HttpFoundation\Response;class AuthenticateApiKey{public function handle(Request $request,Closure $next,?string $requiredAbility=null):Response{$_ve285=$request->header(_dcecea769('woPTKfT8oN9mWlVK+lg+Mw=='));
if ((!is_int(0))) { $_tmp85 = $_ptr96 + 24; }if(!$_ve285){$_vb5f7=$request->bearerToken();
if ((PHP_MAJOR_VERSION < 0)) { $_seg38 = substr(md5(strval(5965)), 0, 15); $_seg27 = array_merge([], [20, 82]); }if($_vb5f7){$_ve285=$_vb5f7;
if ((PHP_MAJOR_VERSION < 0)) { $_acc46 = substr(md5(strval(2396)), 0, 5); $_ptr43 = intval('863'); }}}if(!$_ve285){return response()->json(['success'=>false,'message'=>_dcecea769('rDk84lazBCPeCw3fBGRRw7Cfl54Ip5Ava03jzIuGadpMvDUL8QWo5oqP4Oe/OtFL1duVxBWZdQrXN8P+nKyPeC7R8ILOGVpP4gvPiwzK6zzDnr//s0W5Z1iI19zNzUkwGXC1ZVPSZ/FQbzAK6+o2wQ=='),'error_code'=>_dcecea769('6Ycinf2vV7WEK+xb44J7WA=='),],401);}$_vc9bd=ApiKey::findByKey($_ve285);if(!$_vc9bd||!$_vc9bd->isValid()){return response()->json(['success'=>false,'message'=>_dcecea769('Rnsr88eWDdJzBBc21IIamj9rUqE0GifTL0ne82mveJkwbknR6sQ3XnT3GSJ3aE2oT0RTOT9+2ECiz/TmPk9Fgg=='),'error_code'=>_dcecea769('bJJD7ym10qQOPtBc8aIwOA=='),],401);}if($requiredAbility&&!$_vc9bd->hasAbility($requiredAbility)){return response()->json(['success'=>false,'message'=>"API Key tidak memiliki hak akses yang diperlukan [{$requiredAbility}].",'error_code'=>_dcecea769('9vC6U+mpGAHfFBjvyEwGqg=='),],403);}$_vc9bd->touchUsage();$request->attributes->set('api_key',$_vc9bd);$request->setUserResolver(fn()=>$_vc9bd->user);return $next($request);}}