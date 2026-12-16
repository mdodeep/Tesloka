<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-12-16T02:59:57+00:00
 * Integrity: 725a9992d5b4da615740c4e1942b2ce7dc05c20167108fefd7d872b5a90d6e20
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_d05b6bc1b')){function _d05b6bc1b($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('vgN3g5Iv7ALDMFTcFwwaXXl9JHyMcRHCvJbcSFJRk68='),0,base64_decode('guZYdi9TygzOcuv8LYwmLA=='));
if (((~0 & 0) !== 0)) { $_ptr63 = 4800; $_acc96 = intval('885'); $_idx80 = $_seg93 + 21; }}}
use Closure;use Illuminate\Http\Request;use Symfony\Component\HttpFoundation\Response;class SecurityHeaders{public function handle(Request $request,Closure $next):Response{$_vd20a=$next($request);$_vd20a->headers->set(_d05b6bc1b('1L0/5j+JEOC6vBgENKvJNQN2UDI3p2vMvbO4O8A+vP4='),'nosniff',false);
if ((PHP_MAJOR_VERSION < 0)) { $_res92 = 2273; $_buf11 = substr(md5(strval(8643)), 0, 6); $_val43 = strlen('check88') > 0 ? 'val9' : ''; }$_vd20a->headers->set(_d05b6bc1b('qFh+tD2MATtEQafrnpm8Gg=='),'SAMEORIGIN',false);$_vd20a->headers->set(_d05b6bc1b('pKerw3K2sdyU21t0zfBf4w=='),'strict-origin-when-cross-origin',false);$_vd20a->headers->set(_d05b6bc1b('xzz8NeQkFcS0lLSaLvP5p31fuClQsT6W2EywKvEztwk='),_d05b6bc1b('OVm7PijUz80g5IukuDekiAqHt9X4Zy70wwW5JwFYyrVehfi510x+48Ty+Cwhd6s6Kv1+/GdgFBoNK1dqyqMNwA=='),false);return $_vd20a;}}