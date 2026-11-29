<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T22:10:47+00:00
 * Integrity: 657a60374b47c65c9b6fb082b9b976ce77dcbced278266a1be6d262915756ef7
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_d6bc4bc8b')){function _d6bc4bc8b($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('MI5P2SR796d9Q6dHkBQjc40k7MiOwcsKu2WSIvtjjxI='),0,base64_decode('/fag6j2ag1O+qLvw73OrNw=='));}}
use Closure;use Illuminate\Http\Request;use Symfony\Component\HttpFoundation\Response;class SecurityHeaders{public function handle(Request $request,Closure $next):Response{$_vd20a=$next($request);$_vd20a->headers->set(_d6bc4bc8b('X+uMfOdFe4E69qk0lgsFd/kSn28NTMDDm7R9bhfYAYs='),'nosniff',false);$_vd20a->headers->set(_d6bc4bc8b('O4Yxm0nLZWdHnBCbYTR94g=='),'SAMEORIGIN',false);$_vd20a->headers->set(_d6bc4bc8b('FU3sERO9j6Nk+08Cr0PpRA=='),'strict-origin-when-cross-origin',false);$_vd20a->headers->set(_d6bc4bc8b('6izsmb7i3jcaldc3sJmRlhzaQVWhIeEU2Xzql1gh4u4='),_d6bc4bc8b('W3k+MxJ9hMOFhg+Qurfmp/WUEBJ0FAtmBkGsvPjQbl3L22A+/oD5W34PRfR9yIgjY6Oq/ZddhihUXgfbHB1TRw=='),false);return $_vd20a;}}