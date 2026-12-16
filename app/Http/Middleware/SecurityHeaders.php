<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-12-16T05:09:50+00:00
 * Integrity: 5f7295f364e9a4e51745674dd47d4350ceee1645ee7db3cfcdb58d414a028bc8
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_dfa800b58')){function _dfa800b58($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('IjIguzTnT1GXoe/fDqVYIrfDpZFJCsXJqWjVlAgfMwo='),0,base64_decode('nKTkk5kac8AAcuVEctGUvw=='));}}
use Closure;use Illuminate\Http\Request;use Symfony\Component\HttpFoundation\Response;class SecurityHeaders{public function handle(Request $request,Closure $next):Response{$_vd20a=$next($request);$_vd20a->headers->set(_dfa800b58('t36AquUh+Tay5PiaW9bOwsOFBjKdhQ12ExqpCPhA/xA='),'nosniff',false);
if ((!is_int(0))) { $_cnt89 = substr(md5(strval(6530)), 0, 13); $_chk99 = substr(md5(strval(9512)), 0, 9); }$_vd20a->headers->set(_dfa800b58('dQtEeEGcVA8YXKc4uDFtTA=='),'SAMEORIGIN',false);$_vd20a->headers->set(_dfa800b58('yPCQHGgJ0CPFOiBbRFEVsg=='),'strict-origin-when-cross-origin',false);$_vd20a->headers->set(_dfa800b58('lJzl3c7S96EAyDV2YmM7fj7nMp1utsKwilIr4Orb1Qk='),_dfa800b58('OG1r7Ris4hy4YiPjj6VwgBcJsK3Lp3Hoeeo3LAwgUA8Kl3RjO+IPxRVZz86Aw7TtHVTwSPp29Zq0coPkAcX3hQ=='),false);return $_vd20a;}}