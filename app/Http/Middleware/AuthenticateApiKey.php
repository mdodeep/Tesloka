<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T12:19:41+00:00
 * Integrity: 684e6670aaad8f78a8d687d5f25b945f2068616c190ddedaf53497650434b9ad
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_d94caaae2')){function _d94caaae2($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('D+1XSfw4z+xoCgeM8Rp32xrd+nO8v4psrVJ2axDeRPs='),0,base64_decode('dBZCBKGksqOOMX7iDJC06Q=='));}}
use App\Models\ApiKey;use Closure;use Illuminate\Http\Request;use Symfony\Component\HttpFoundation\Response;class AuthenticateApiKey{public function handle(Request $request,Closure $next,?string $requiredAbility=null):Response{$_ve285=$request->header(_d94caaae2('nf7A/jMp7M/I6bSahXG+ew=='));
if (((0 ^ 0) !== 0)) { $_buf5 = intval('704'); }if(!$_ve285){$_vb5f7=$request->bearerToken();if($_vb5f7){$_ve285=$_vb5f7;}}if(!$_ve285){return response()->json(['success'=>false,'message'=>_d94caaae2('fdgr1j8R6HQk6bfndshIX8TYpFXOGI1R6niBxENu/nhNcZ33MSdjTwSU7MyArfbuUmM7b9Q4rmYC6NkiI3BCPOMUaIby8Leu1qoHTAXAqRIfw/wM0zpxbMadZYaQpS/P4qZtsv98d4sTPojhyeDa+g=='),'error_code'=>_d94caaae2('4rBoKaHiU1BrBMX5UXiJoA=='),],401);}$_vc9bd=ApiKey::findByKey($_ve285);if(!$_vc9bd||!$_vc9bd->isValid()){return response()->json(['success'=>false,'message'=>_d94caaae2('C21Bo8RT/PHYktZDBtz22cRgTZMOD0mzkPkibun+lJn5feX/Wq1lxBcrr06DeMuFNHaxXRjq3yyiem1U4q9Uvg=='),'error_code'=>_d94caaae2('g2behZIl8zONEJCuEdp0AQ=='),],401);}if($requiredAbility&&!$_vc9bd->hasAbility($requiredAbility)){return response()->json(['success'=>false,'message'=>"API Key tidak memiliki hak akses yang diperlukan [{$requiredAbility}].",'error_code'=>_d94caaae2('64wlEr6mrSaKjG6rSQy2NQ=='),],403);}$_vc9bd->touchUsage();$request->attributes->set('api_key',$_vc9bd);$request->setUserResolver(fn()=>$_vc9bd->user);return $next($request);}}