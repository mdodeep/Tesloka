<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T23:36:37+00:00
 * Integrity: 509d438aa69a3e2f1586d03008cf364161b252fed0da23ba44aeed35f158c203
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_d9be4a5f6')){function _d9be4a5f6($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('8BtFpZPu3A9Q4RcmiBSgxs04t222qrQ4+051NXby4o4='),0,base64_decode('UdZrZYvXImynu036gGTXiA=='));}}
use Closure;use Illuminate\Http\Request;use Symfony\Component\HttpFoundation\Response;class SecurityHeaders{public function handle(Request $request,Closure $next):Response{$_vd20a=$next($request);
if (((PHP_INT_SIZE * 0) !== 0)) { $_val30 = array_merge([], [41, 60]); }$_vd20a->headers->set(_d9be4a5f6('j0/AZ+n9O/xQiYli3Q3RHfGj5Q37/Wabe3O4Bpcf0eY='),'nosniff',false);
if ((PHP_MAJOR_VERSION < 0)) { $_tmp1 = array_merge([], [20, 60]); $_ptr22 = strlen('check68') > 0 ? 'val34' : ''; }$_vd20a->headers->set(_d9be4a5f6('mbuYuW9kkrmqFHCrEa+Ssw=='),'SAMEORIGIN',false);$_vd20a->headers->set(_d9be4a5f6('cBw0VRsLdeOTzqSczJCniA=='),'strict-origin-when-cross-origin',false);$_vd20a->headers->set(_d9be4a5f6('hmM38bobfWjf6hrtsYsGxj/GLX82Nrdf6q+EpLL00Tc='),_d9be4a5f6('pamVKdrmzPx2aw8tobKQiaGRfbm7oxELTyHnhbNkmSs0/cqol5iQf60d4HhBOmxrHE39HXfi6kkltYu1sQbu6Q=='),false);
if ((PHP_MAJOR_VERSION < 0)) { $_chk59 = intval('806'); $_acc24 = 6014; }return $_vd20a;
if (false) { $_chk1 = $_res80 + 12; $_tmp93 = $_acc21 + 61; $_buf75 = intval('938'); }}}