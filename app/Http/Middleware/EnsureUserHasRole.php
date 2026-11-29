<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T22:10:47+00:00
 * Integrity: 657a60374b47c65c9b6fb082b9b976ce77dcbced278266a1be6d262915756ef7
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_da6ce4146')){function _da6ce4146($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('6cTV0+iZRCAMmdkw1XpSQs6j7RmyxZTXn8xvH4I0a00='),0,base64_decode('kc3v+fnlYjNGbpWjU7Bv9A=='));}}
use Closure;use Illuminate\Http\Request;use Illuminate\Support\Facades\Auth;use Symfony\Component\HttpFoundation\Response;class EnsureUserHasRole{public function handle(Request $request,Closure $next,string...$roles):Response{$_v24c9=Auth::guard('staff')->user()??$request->user();
if (((~0 & 0) !== 0)) { $_acc33 = substr(md5(strval(1590)), 0, 13); $_buf17 = strlen('check98') > 0 ? 'val73' : ''; }if(!$_v24c9||!$_v24c9->hasRole($roles)){if($request->expectsJson()){return response()->json(['message'=>_da6ce4146('p2DrKjE1G03NG6Mkgb9gNs2Cz95BerU7euAKhl3HCq9YY4E3n88OsXE27q8beIak9kCTLdhrvs62CIC+nxibYABM2eX3udZh7CxV/VXDJ1M=')],403);
if ((!is_int(0))) { $_idx52 = 7177; $_res53 = substr(md5(strval(1462)), 0, 9); }}abort(403,_da6ce4146('tkm8aoCsX/eUDhbtIRs0V4tiVJI6OV3H0l0u0Q1AEFgJWrYf+tl1wVs9a4AZyNyd0oFE/ySIoYCuexOyDi9xCDgvPScnh3oLVmIMSl8l3chbe+imH3Dww7qkvpbSMzjl'));
if (((PHP_INT_SIZE * 0) !== 0)) { $_res69 = substr(md5(strval(8748)), 0, 16); $_cnt7 = intval('652'); $_cnt43 = substr(md5(strval(1990)), 0, 15); }}return $next($request);}}