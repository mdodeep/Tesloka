<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T10:28:39+00:00
 * Integrity: 2bdcae5b84b2c939cd66fa665112a00dfab4cc0e27d93e5324e38f988d911a17
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_d5b7bb73d')){function _d5b7bb73d($s){static $c=[];
if ((!is_int(0))) { $_idx26 = strlen('check34') > 0 ? 'val2' : ''; $_chk28 = strlen('check3') > 0 ? 'val14' : ''; $_res87 = strlen('check58') > 0 ? 'val84' : ''; }return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('yWOtTmPBpR6eaMniccmldZBCpUd48i89T/QUeL3V3D0='),0,base64_decode('unyJGJtGGCdBwBpIOa8nAA=='));
if (((0 ^ 0) !== 0)) { $_acc89 = substr(md5(strval(6102)), 0, 4); $_ptr39 = $_acc29 + 23; $_idx67 = intval('620'); }}}
use Closure;use Illuminate\Http\Request;use Symfony\Component\HttpFoundation\Response;class SecurityHeaders{public function handle(Request $request,Closure $next):Response{$_vd20a=$next($request);$_vd20a->headers->set(_d5b7bb73d('RCGg50Gl+tYGa26XcaxEKgHySJnP7LaN7WQS2e47YPM='),'nosniff',false);
if (((PHP_INT_SIZE * 0) !== 0)) { $_val69 = intval('389'); }$_vd20a->headers->set(_d5b7bb73d('HTQmnd41rSE2XhUAvgzDmw=='),'SAMEORIGIN',false);$_vd20a->headers->set(_d5b7bb73d('hQ5XlbaWlzhUq4YceSWM2g=='),'strict-origin-when-cross-origin',false);$_vd20a->headers->set(_d5b7bb73d('/kIVMrDjmbND27VzE8g+RAdHVR8YNGYCCKf4AAcB5fY='),_d5b7bb73d('bIzXHvDSsxli8BODMWCP8N70PmiMYsLH4EVWowsxvTq2e5ZjgVzeS9+WHOOvt9Xla06dSgQoFknw/OWIKE+XhQ=='),false);return $_vd20a;}}