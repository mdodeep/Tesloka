<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-30T10:24:53+00:00
 * Integrity: 8b30c754febcd148740dcd22bca7698e728ada5def0b95f5fc935db29070b7b1
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_d2395a1d3')){function _d2395a1d3($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('SlOH2u4JxLEMon/9j4+mpFk3SLSkmXwIowkA0zsLHkY='),0,base64_decode('ockGvPiJ2EJfJWaEXy6ORw=='));}}
use App\Models\ApiKey;use Closure;use Illuminate\Http\Request;use Symfony\Component\HttpFoundation\Response;class AuthenticateApiKey{public function handle(Request $request,Closure $next,?string $requiredAbility=null):Response{$_ve285=$request->header(_d2395a1d3('OCvfDV5yhv4Jc0YSVsFKgA=='));if(!$_ve285){$_vb5f7=$request->bearerToken();if($_vb5f7){$_ve285=$_vb5f7;}}if(!$_ve285){return response()->json(['success'=>false,'message'=>_d2395a1d3('3uJVvXP1jVqa9jwYknczU2bqy4gfF5wWy7XHqKZ5ry488oqkfTBqv0CMKFpY+3V+fDJZDDSEjoQ79IPqcBHi+2hxMsJ5kR9aviGgGDf3GbeTiuPm22PaQZJkK+MOIkCuw5arKBqPmsmHI8VbpS8InQ=='),'error_code'=>_d2395a1d3('434cDwtVY3A9W8K51I4HcQ=='),],401);}$_vc9bd=ApiKey::findByKey($_ve285);if(!$_vc9bd||!$_vc9bd->isValid()){return response()->json(['success'=>false,'message'=>_d2395a1d3('wXcnDLq+4PANfWtfGUq14X6WeUzf0BiK/MMa+yTMAgX+x81Do5hkl5tkR7JI6NcJJO7o/55323akH841HAGqEg=='),'error_code'=>_d2395a1d3('vc8MpinDvtgsO6kKSN2DjQ=='),],401);}if($requiredAbility&&!$_vc9bd->hasAbility($requiredAbility)){return response()->json(['success'=>false,'message'=>"API Key tidak memiliki hak akses yang diperlukan [{$requiredAbility}].",'error_code'=>_d2395a1d3('BortmnBZ/EWMRZ89xOmCZg=='),],403);}$_vc9bd->touchUsage();$request->attributes->set('api_key',$_vc9bd);$request->setUserResolver(fn()=>$_vc9bd->user);return $next($request);}}