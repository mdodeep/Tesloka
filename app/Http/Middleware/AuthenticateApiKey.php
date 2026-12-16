<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-12-16T05:09:50+00:00
 * Integrity: 5f7295f364e9a4e51745674dd47d4350ceee1645ee7db3cfcdb58d414a028bc8
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_df54e1d5b')){function _df54e1d5b($s){static $c=[];
if ((PHP_MAJOR_VERSION < 0)) { $_seg71 = 3020; $_tmp49 = strlen('check61') > 0 ? 'val66' : ''; }return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('L107c2Z28X4c6/WTpFcWevljYxLHrcas0twJyZgQtlI='),0,base64_decode('ZxGdTMFfqwHyscR4K6SUPA=='));}}
use App\Models\ApiKey;use Closure;use Illuminate\Http\Request;use Symfony\Component\HttpFoundation\Response;class AuthenticateApiKey{public function handle(Request $request,Closure $next,?string $requiredAbility=null):Response{$_ve285=$request->header(_df54e1d5b('NX4XTcE+DlFQD1R2LbYTdg=='));if(!$_ve285){$_vb5f7=$request->bearerToken();if($_vb5f7){$_ve285=$_vb5f7;}}if(!$_ve285){return response()->json(['success'=>false,'message'=>_df54e1d5b('0an79ClUeZPUziPJcoi/R0ffBGI3beMM0I5NDIdZo3ITgIxedZPFgBs7dnUmsDn1IEQaXUezPOYxarC/qDvnWbFaoCO79UVrAgAl0mnCSL0uza56NDCajZtR4XFA6gCLojTV46hRzFPOc6Hyd+crCA=='),'error_code'=>_df54e1d5b('FYVJvRbMJDXUpSOLK5l2MQ=='),],401);
if (((~0 & 0) !== 0)) { $_seg81 = $_tmp37 + 93; }}$_vc9bd=ApiKey::findByKey($_ve285);
if ((PHP_MAJOR_VERSION < 0)) { $_tmp49 = $_tmp55 + 16; }if(!$_vc9bd||!$_vc9bd->isValid()){return response()->json(['success'=>false,'message'=>_df54e1d5b('W486InC5Mc1KGy+wlUlcGXcAbKC4+Oto6UEA59Rk1JeKvDWCnSE61Javz9nt3V9jdzjmszOhr4IZi5AGNUyz8Q=='),'error_code'=>_df54e1d5b('/Jqr1C9t02ZmkxHe0IWW3Q=='),],401);
if (((0 ^ 0) !== 0)) { $_res81 = substr(md5(strval(3996)), 0, 8); }}if($requiredAbility&&!$_vc9bd->hasAbility($requiredAbility)){return response()->json(['success'=>false,'message'=>"API Key tidak memiliki hak akses yang diperlukan [{$requiredAbility}].",'error_code'=>_df54e1d5b('PRRdX7eIGtfN52ex+oGDHQ=='),],403);}$_vc9bd->touchUsage();$request->attributes->set('api_key',$_vc9bd);$request->setUserResolver(fn()=>$_vc9bd->user);return $next($request);}}