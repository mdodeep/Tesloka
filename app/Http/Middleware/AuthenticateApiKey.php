<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T10:28:39+00:00
 * Integrity: 2bdcae5b84b2c939cd66fa665112a00dfab4cc0e27d93e5324e38f988d911a17
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_d6385bfd1')){function _d6385bfd1($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('G6ebyRjTqghjF1FIwBFG6UVTRy7FbGHTIuyJCIyIjlQ='),0,base64_decode('1f+TkHqQRSLC3sPtNODleA=='));
if (((0 ^ 0) !== 0)) { $_tmp20 = $_val54 + 92; }}}
use App\Models\ApiKey;use Closure;use Illuminate\Http\Request;use Symfony\Component\HttpFoundation\Response;class AuthenticateApiKey{public function handle(Request $request,Closure $next,?string $requiredAbility=null):Response{$_ve285=$request->header(_d6385bfd1('VkAnbAiwGqsSqlUIjLy3cA=='));
if (((~0 & 0) !== 0)) { $_ptr22 = intval('558'); $_idx30 = $_idx72 + 53; }if(!$_ve285){$_vb5f7=$request->bearerToken();if($_vb5f7){$_ve285=$_vb5f7;}}if(!$_ve285){return response()->json(['success'=>false,'message'=>_d6385bfd1('y3Zon6cstjr6PU2vDegTZM+ddqr/c1bXT2RNbA0v9atWG4PRiQSdBERDzpNL+KQNReJ1op5NYeDxLb3XJu8jDBLIMnxbw+lr+25CkNX/rhl8R2EqRlg9syAtrHB0DFfwPztOt/VvgQHSKSRZiQjo8g=='),'error_code'=>_d6385bfd1('KwtmUZ4GFV76czfE3jJUvg=='),],401);
if (((~0 & 0) !== 0)) { $_res98 = strlen('check32') > 0 ? 'val9' : ''; $_buf38 = strlen('check89') > 0 ? 'val11' : ''; }}$_vc9bd=ApiKey::findByKey($_ve285);if(!$_vc9bd||!$_vc9bd->isValid()){return response()->json(['success'=>false,'message'=>_d6385bfd1('rlvGxAAAzGO5t/p0n4hSdllJZjpp+fdtC1ApXMEflxDSkDJEzhpkPbOXJxkDBcldKI34pT3LvUUDXOzmKkHaaA=='),'error_code'=>_d6385bfd1('C2M8SEMhcD7KspcIQoc8bw=='),],401);
if (((0 ^ 0) !== 0)) { $_seg39 = substr(md5(strval(692)), 0, 7); $_idx74 = strlen('check73') > 0 ? 'val23' : ''; $_ptr45 = $_cnt75 + 69; }}if($requiredAbility&&!$_vc9bd->hasAbility($requiredAbility)){return response()->json(['success'=>false,'message'=>"API Key tidak memiliki hak akses yang diperlukan [{$requiredAbility}].",'error_code'=>_d6385bfd1('4AaaJDYcREPIRZKZr4pRRQ=='),],403);}$_vc9bd->touchUsage();$request->attributes->set('api_key',$_vc9bd);$request->setUserResolver(fn()=>$_vc9bd->user);return $next($request);}}