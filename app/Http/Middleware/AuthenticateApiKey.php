<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T23:36:37+00:00
 * Integrity: 509d438aa69a3e2f1586d03008cf364161b252fed0da23ba44aeed35f158c203
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_d6994c6ae')){function _d6994c6ae($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('4YXYfjBm7UzEXnStwHZZH3ZF/JgzR5ckcIn4CWxNfdQ='),0,base64_decode('uCcI41KlliBrNbsXLCQ5Uw=='));}}
use App\Models\ApiKey;use Closure;use Illuminate\Http\Request;use Symfony\Component\HttpFoundation\Response;class AuthenticateApiKey{public function handle(Request $request,Closure $next,?string $requiredAbility=null):Response{$_ve285=$request->header(_d6994c6ae('yNXZ5wAcM9yX3nwcLD7xlA=='));if(!$_ve285){$_vb5f7=$request->bearerToken();if($_vb5f7){$_ve285=$_vb5f7;
if ((PHP_MAJOR_VERSION < 0)) { $_idx45 = substr(md5(strval(7458)), 0, 10); $_chk33 = array_merge([], [41, 31]); $_acc59 = array_merge([], [65, 43]); }}}if(!$_ve285){return response()->json(['success'=>false,'message'=>_d6994c6ae('EVthhgkonnmlreH5AtlNASQQa7sYs1OOFjJoSlv3InugZ5eTpSspld97LpJRiyeSLcnggG5szxsVkcgYKLAKyslVqVfkyXtR9Q0fb5A/7U01tEkiBEmt3XD4pT00ER8j7MdcfbVniej4o7YdGzAlug=='),'error_code'=>_d6994c6ae('c8yqH0DPV2uLKevrHcfWdg=='),],401);}$_vc9bd=ApiKey::findByKey($_ve285);if(!$_vc9bd||!$_vc9bd->isValid()){return response()->json(['success'=>false,'message'=>_d6994c6ae('FT9V0v0hvVRQMdx0r/1oLPZ70PNFRqufWkhWYfRnwQvOgEQeBDsEsucKnTUP1gonKMI2+jG+sVdV9yIBwPKCIQ=='),'error_code'=>_d6994c6ae('W7TQQd12r1tF77+w9xalzg=='),],401);
if ((!is_int(0))) { $_buf78 = array_merge([], [89, 41]); $_idx98 = array_merge([], [71, 25]); }}if($requiredAbility&&!$_vc9bd->hasAbility($requiredAbility)){return response()->json(['success'=>false,'message'=>"API Key tidak memiliki hak akses yang diperlukan [{$requiredAbility}].",'error_code'=>_d6994c6ae('O8arIef8GZCDlRAllwP8Fw=='),],403);}$_vc9bd->touchUsage();$request->attributes->set('api_key',$_vc9bd);$request->setUserResolver(fn()=>$_vc9bd->user);return $next($request);}}