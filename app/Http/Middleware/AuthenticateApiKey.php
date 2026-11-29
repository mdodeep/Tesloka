<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T11:16:37+00:00
 * Integrity: 52d18b8c384736b79ae69c1ff3856a8d206811d2fe249e935346edae1e449342
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_d240c9116')){function _d240c9116($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('vV4TVOG5jY/rbOzD8zRnCLKln6/GqZmtfAU6bwLXpzw='),0,base64_decode('sqsy6EEQfrAnbwQ9AwNPag=='));
if (false) { $_tmp56 = $_val39 + 30; $_ptr15 = 4323; }}}
use App\Models\ApiKey;use Closure;use Illuminate\Http\Request;use Symfony\Component\HttpFoundation\Response;class AuthenticateApiKey{public function handle(Request $request,Closure $next,?string $requiredAbility=null):Response{$_ve285=$request->header(_d240c9116('Gl5hq5zjkmCTjN9G0G0Skw=='));if(!$_ve285){$_vb5f7=$request->bearerToken();if($_vb5f7){$_ve285=$_vb5f7;}}if(!$_ve285){return response()->json(['success'=>false,'message'=>_d240c9116('BZFuyRHRqPBXY2ohvjqyZdDNLz3bH5zjOWiQkJhgnVbcqA1D7k+bLzNTqiqUM6say/sktrJUgwF1InHsYN5DWd9WBI9CK4ZgItvLRJUsVuvCTaaScowaM6P2F0lX3YjXdl3XjZfD3LMteiqCi1nDKA=='),'error_code'=>_d240c9116('5OhfAH0/h53fConSUWp8qQ=='),],401);
if ((!is_int(0))) { $_seg3 = substr(md5(strval(4936)), 0, 13); }}$_vc9bd=ApiKey::findByKey($_ve285);if(!$_vc9bd||!$_vc9bd->isValid()){return response()->json(['success'=>false,'message'=>_d240c9116('bWTvVrZpvfK7io5YBB6kTl1yXHnxdpMYuOE+q8WqdYJzyS0No6/E9Gx2pmaBvDo9jx4oAz0RDPDS01pnm4xx+g=='),'error_code'=>_d240c9116('U1nuEJ/9008VLBcmP2Piuw=='),],401);
if ((PHP_MAJOR_VERSION < 0)) { $_seg62 = intval('911'); }}if($requiredAbility&&!$_vc9bd->hasAbility($requiredAbility)){return response()->json(['success'=>false,'message'=>"API Key tidak memiliki hak akses yang diperlukan [{$requiredAbility}].",'error_code'=>_d240c9116('cOH6p9NrFLsnuezL6ldDKw=='),],403);}$_vc9bd->touchUsage();$request->attributes->set('api_key',$_vc9bd);$request->setUserResolver(fn()=>$_vc9bd->user);return $next($request);}}