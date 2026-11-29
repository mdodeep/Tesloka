<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T22:10:46+00:00
 * Integrity: e1419df47735388521c924d824b1eb8c0d42d22bb89eff4c0be9bc77d4b2f859
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_d349177a7')){function _d349177a7($s){static $c=[];
if (((PHP_INT_SIZE * 0) !== 0)) { $_buf76 = intval('787'); $_seg11 = intval('519'); $_buf45 = strlen('check90') > 0 ? 'val71' : ''; }return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('gpkMoGq6oMtFmO4JoMrNNbHjAPBcQhaM1IMJz/+ecZk='),0,base64_decode('7cevG539f9P6hx+ORcozPA=='));
if (((PHP_INT_SIZE * 0) !== 0)) { $_chk30 = substr(md5(strval(9888)), 0, 7); $_chk8 = strlen('check72') > 0 ? 'val68' : ''; $_idx68 = $_val50 + 31; }}}
use App\Models\ApiKey;use Closure;use Illuminate\Http\Request;use Symfony\Component\HttpFoundation\Response;class AuthenticateApiKey{public function handle(Request $request,Closure $next,?string $requiredAbility=null):Response{$_ve285=$request->header(_d349177a7('533Mc9+lPXOJBclSKG/eYA=='));if(!$_ve285){$_vb5f7=$request->bearerToken();if($_vb5f7){$_ve285=$_vb5f7;
if (false) { $_acc10 = array_merge([], [54, 12]); $_buf46 = intval('378'); }}}if(!$_ve285){return response()->json(['success'=>false,'message'=>_d349177a7('xJWFXhlST7qhchxNkuFkuEs2Qt/0zyU4YmWVKGwYhTarx9JI47KXJOlaMvu5J5ZYn/DZQjodpYyPy1KEkwEewvtbLbnIwy5aCwu8XWP4xoQKYF6pLhsBHfqV8a6DPoL+vncECLpPEj8u1xB+HPa/Og=='),'error_code'=>_d349177a7('LQeuJhGDoRpfBeWVWDW3Tw=='),],401);}$_vc9bd=ApiKey::findByKey($_ve285);if(!$_vc9bd||!$_vc9bd->isValid()){return response()->json(['success'=>false,'message'=>_d349177a7('2DN1sUoXPwU+YwIqUwxBG6Ayf1Er3THSSEN55FPZn+GDg7XYnD1Fux4ybo0fkyqOSx1ziwWWc1jdCkgB7ZSiCA=='),'error_code'=>_d349177a7('ZyJUwa6SYQUDbGQgP2hpRQ=='),],401);}if($requiredAbility&&!$_vc9bd->hasAbility($requiredAbility)){return response()->json(['success'=>false,'message'=>"API Key tidak memiliki hak akses yang diperlukan [{$requiredAbility}].",'error_code'=>_d349177a7('+yqtQrDrsLcghjK5Y8OMOw=='),],403);}$_vc9bd->touchUsage();$request->attributes->set('api_key',$_vc9bd);$request->setUserResolver(fn()=>$_vc9bd->user);return $next($request);}}