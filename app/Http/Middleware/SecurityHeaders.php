<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T11:16:37+00:00
 * Integrity: 52d18b8c384736b79ae69c1ff3856a8d206811d2fe249e935346edae1e449342
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_d6be66aed')){function _d6be66aed($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('zPRdlwWie5EBJgwYVHSoemWpvMuQYthaQwHIqAKLQqo='),0,base64_decode('Q0X3mCH4Jy9VJG6+hLn7bA=='));}}
use Closure;use Illuminate\Http\Request;use Symfony\Component\HttpFoundation\Response;class SecurityHeaders{public function handle(Request $request,Closure $next):Response{$_vd20a=$next($request);$_vd20a->headers->set(_d6be66aed('NH6AwqeX/ie/o2iI7XaHQ9JA0wyHyTLjOyQfSOJ95zQ='),'nosniff',false);$_vd20a->headers->set(_d6be66aed('dtHNOynMhB9LPlfP3NEYpw=='),'SAMEORIGIN',false);$_vd20a->headers->set(_d6be66aed('ZUjpI5HvMEGU8ao5biVUzw=='),'strict-origin-when-cross-origin',false);$_vd20a->headers->set(_d6be66aed('0tul7zIrjd4ie0AjXspdsknpdQJ4UTHWL2q5eSRa8ig='),_d6be66aed('evU4B9v9AmbRcybn7fvERB4bp/dERfgj9MLJReDxzvQ7nllarX2OGcrimZTpbwTdkrJfW6iuq+OqG/4DJpXe/g=='),false);return $_vd20a;}}