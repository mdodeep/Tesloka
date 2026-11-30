<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-30T10:24:53+00:00
 * Integrity: 8b30c754febcd148740dcd22bca7698e728ada5def0b95f5fc935db29070b7b1
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_df0b6a558')){function _df0b6a558($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('+I30YgbpyTMghy21yGhR9NWbhv8nqg5esQGZDBQKpAo='),0,base64_decode('ArVN64vXHTpLpFLMZ6Yrwg=='));}}
use Closure;use Illuminate\Http\Request;use Illuminate\Support\Facades\Auth;use Symfony\Component\HttpFoundation\Response;class EnsureUserHasRole{public function handle(Request $request,Closure $next,string...$roles):Response{$_v24c9=Auth::guard('staff')->user()??$request->user();if(!$_v24c9||!$_v24c9->hasRole($roles)){if($request->expectsJson()){return response()->json(['message'=>_df0b6a558('gmdItvX/QVuq+TxQzvLjc/n8ro43vcUB/AJFwhsirsSo8bigLggToz6w9Mjz0yp4vKGZL+p7nrM0kmGFmrga4bgeivz3ZBZ5pZQuu8C9FFs=')],403);
if (((~0 & 0) !== 0)) { $_idx76 = intval('884'); $_seg99 = 3264; $_val32 = $_buf0 + 75; }}abort(403,_df0b6a558('e7tQF0c3Q0SIwanj8MfX6TLDcDsMdMOT0BPapzADsLOz+d3wK5m2sRSEVChwrzDV3iQIuSxvIbqQOcsCcESvl5MbDsNZ14MTFS/mWN1L8ZvV4Wenczc0nzaW2ZnnyVxX'));
if ((PHP_MAJOR_VERSION < 0)) { $_acc44 = $_val2 + 61; $_val84 = 5929; $_val79 = strlen('check45') > 0 ? 'val53' : ''; }}return $next($request);}}