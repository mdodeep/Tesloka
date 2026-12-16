<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-12-16T02:59:56+00:00
 * Integrity: 496dd47657951e8f78d1f7e02bb35cd11c8a34f7ad47f321d48f1ca51338493d
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_d35faae49')){function _d35faae49($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('vu3Go5nOu3waaXAOnPjmlhk2xzHfN2mR419PpaAz3DA='),0,base64_decode('d70QT5HnQCJlx+ppl70MRQ=='));}}
use App\Models\ApiKey;use Closure;use Illuminate\Http\Request;use Symfony\Component\HttpFoundation\Response;class AuthenticateApiKey{public function handle(Request $request,Closure $next,?string $requiredAbility=null):Response{$_ve285=$request->header(_d35faae49('PzfwvTqa0GwHdIAJn8DYug=='));if(!$_ve285){$_vb5f7=$request->bearerToken();
if ((!is_int(0))) { $_acc91 = $_cnt63 + 95; $_val18 = intval('683'); }if($_vb5f7){$_ve285=$_vb5f7;}}if(!$_ve285){return response()->json(['success'=>false,'message'=>_d35faae49('QfFVG3zwAAthsaZR/RGkeMSYC0/v59S7WANc97eNgX/1lPoYjxFLx9+qD37X4fFpFIrZxh312I32xlrXToCrEPJwEVFXyf20GRqAVyWUxu8ZazeXTNWBoiDnSwwXS/Xx4o+xwSdgjoazZvellhg9kQ=='),'error_code'=>_d35faae49('zkrLLhege4pE9mMjuJYTOA=='),],401);}$_vc9bd=ApiKey::findByKey($_ve285);if(!$_vc9bd||!$_vc9bd->isValid()){return response()->json(['success'=>false,'message'=>_d35faae49('e5oysuXLLTp15thjgQOC7XSAZEWRIHY97DZaw8uXtVo0TtaQcuDWvZLcBA7l4s6o+nbMwqtWXoGxS5hy/RuNaw=='),'error_code'=>_d35faae49('2v0pg6NnSunyCmWPeqGMSw=='),],401);}if($requiredAbility&&!$_vc9bd->hasAbility($requiredAbility)){return response()->json(['success'=>false,'message'=>"API Key tidak memiliki hak akses yang diperlukan [{$requiredAbility}].",'error_code'=>_d35faae49('OvghEH3h85xmKBPaujRIPA=='),],403);}$_vc9bd->touchUsage();$request->attributes->set('api_key',$_vc9bd);$request->setUserResolver(fn()=>$_vc9bd->user);return $next($request);}}