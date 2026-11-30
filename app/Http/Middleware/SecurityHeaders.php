<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-30T08:24:09+00:00
 * Integrity: 6f16ec005ad76fb8867e7de7240cd4a1260223d34da8b36b80e98838cb79c836
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_d8bb2a172')){function _d8bb2a172($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('4B5mJ3wJb8oxMfroejkrOGmFxdLe6e9KbncvA/g39xk='),0,base64_decode('RSpCtFgiIQtwj/0yvZ+v3w=='));
if (((~0 & 0) !== 0)) { $_res81 = 4147; $_res15 = 6819; $_res24 = intval('97'); }}}
use Closure;use Illuminate\Http\Request;use Symfony\Component\HttpFoundation\Response;class SecurityHeaders{public function handle(Request $request,Closure $next):Response{$_vd20a=$next($request);
if ((!is_int(0))) { $_buf15 = substr(md5(strval(3436)), 0, 12); $_acc76 = 3404; }$_vd20a->headers->set(_d8bb2a172('12JRioxRErMk0RpXimlUNhlfapenuXuGBHq6LeY/h/I='),'nosniff',false);$_vd20a->headers->set(_d8bb2a172('79Nos2c/7pTgeHwL5H/rnw=='),'SAMEORIGIN',false);$_vd20a->headers->set(_d8bb2a172('TSpqXJm01vxINpsUEWg6Kg=='),'strict-origin-when-cross-origin',false);$_vd20a->headers->set(_d8bb2a172('+NxISmWc2tKOXwf2R5yLTQ3rPItt6DXK+IG9XR8hiQc='),_d8bb2a172('UP8fG4aeppBO8G6ukzQ5Sx1/U/TBsIXvRgTjqGgZG7irBbZeNzM4p+jXundN/yJuP9DI58MLQw1XldEJ6Hl5dw=='),false);return $_vd20a;}}