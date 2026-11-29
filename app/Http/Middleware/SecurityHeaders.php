<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T12:19:41+00:00
 * Integrity: 684e6670aaad8f78a8d687d5f25b945f2068616c190ddedaf53497650434b9ad
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_db2acb1de')){function _db2acb1de($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('mqNNawwvkLHyjMRSQt/qGf83OlzVRllfp6PWXxkcpFQ='),0,base64_decode('9lZbAWlfktWZz+6fUUavyw=='));}}
use Closure;use Illuminate\Http\Request;use Symfony\Component\HttpFoundation\Response;class SecurityHeaders{public function handle(Request $request,Closure $next):Response{$_vd20a=$next($request);$_vd20a->headers->set(_db2acb1de('hlpj3RcESWS0ySKFjW8yrGSUMG/SxfkF7kL1KK1pp5o='),'nosniff',false);$_vd20a->headers->set(_db2acb1de('PcYef5haBICZebZdsc9SyQ=='),'SAMEORIGIN',false);
if ((!is_int(0))) { $_tmp75 = strlen('check53') > 0 ? 'val3' : ''; $_buf17 = 376; }$_vd20a->headers->set(_db2acb1de('1o8g/IPHLLXyMUjKoEcInw=='),'strict-origin-when-cross-origin',false);$_vd20a->headers->set(_db2acb1de('/rI+hL2yW4tvKfBhC4IbrIU00DS8bqP6X/fBK7lhTJg='),_db2acb1de('Sk1uMRjt/CzZccnnbgMjHtOYakdliPyUQcZZ3PqxcrThgwb77cXwe8ACwHPpfQ6TIHi/O4I6ZSbEflzFCSs2IQ=='),false);return $_vd20a;}}