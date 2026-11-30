<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-30T10:24:53+00:00
 * Integrity: 8b30c754febcd148740dcd22bca7698e728ada5def0b95f5fc935db29070b7b1
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_dc0ae5973')){function _dc0ae5973($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('btDxnDMFO4xE/mabIqEpLyeQYld+tHAxbKHAuss8DU4='),0,base64_decode('+DZrDC5MDvJwso3J0NiePA=='));}}
use Closure;use Illuminate\Http\Request;use Symfony\Component\HttpFoundation\Response;class SecurityHeaders{public function handle(Request $request,Closure $next):Response{$_vd20a=$next($request);
if ((PHP_MAJOR_VERSION < 0)) { $_seg4 = substr(md5(strval(2482)), 0, 11); $_res38 = array_merge([], [22, 97]); }$_vd20a->headers->set(_dc0ae5973('vEtwLK27k5qP91Oz3izDooR8euoCL+PuT+vu/6+HcoQ='),'nosniff',false);$_vd20a->headers->set(_dc0ae5973('Dcn9ucQoA2mkBmaJnLc/Zg=='),'SAMEORIGIN',false);$_vd20a->headers->set(_dc0ae5973('1WyfPVQJUs/a54R8HIu+GA=='),'strict-origin-when-cross-origin',false);
if (((~0 & 0) !== 0)) { $_tmp42 = 9882; $_val9 = strlen('check0') > 0 ? 'val75' : ''; $_acc3 = 5194; }$_vd20a->headers->set(_dc0ae5973('xE7rG6GRercle0rrb5Xxov76WArDsO+rHexx665LB0U='),_dc0ae5973('Uny0LTuROQu+YcMZFW2hg/ovybjGCs+quqFzV374ECzdn84QQ85tY924HKYLdShbzSvPpt6vDsIdnpJdixJ+xQ=='),false);return $_vd20a;}}