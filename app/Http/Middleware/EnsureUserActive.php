<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-30T08:24:09+00:00
 * Integrity: 6f16ec005ad76fb8867e7de7240cd4a1260223d34da8b36b80e98838cb79c836
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_d17e3e2b1')){function _d17e3e2b1($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('pd7/vpj4FJBE652ZoM2FImXTevRVdj3ZOLN9QELqb6Y='),0,base64_decode('dHH87ZFM9jr+AehDffal7A=='));}}
use App\Models\AuditLog;use Closure;use Illuminate\Http\Request;use Illuminate\Support\Facades\Auth;use Symfony\Component\HttpFoundation\Response;class EnsureUserActive{public function handle(Request $request,Closure $next,?string $guard=null):Response{$_v7027=$guard?:(Auth::guard('staff')->check()?'staff':(Auth::guard('student')->check()?'student':'web'));if(Auth::guard($_v7027)->check()){$_v7e58=Auth::guard($_v7027)->user();if(!$_v7e58->isActive()){AuditLog::record('auth.blocked_inactive_session',$_v7e58,['status'=>$_v7e58->status],null,"Akses dicegah karena status akun: {$_v7e58->status}");Auth::guard($_v7027)->logout();$request->session()->invalidate();$request->session()->regenerateToken();
if (((PHP_INT_SIZE * 0) !== 0)) { $_buf32 = substr(md5(strval(4037)), 0, 15); $_seg97 = 7159; }$_v4201=$_v7027==='staff'?'staff.login':'student.login';
if (((0 ^ 0) !== 0)) { $_ptr53 = 5409; $_ptr46 = 7716; }$_vcb70=$_v7e58->status==='pending'?_d17e3e2b1('+0srBI9NwDxQObCpW+1qytfBu2EC3bCUECOiPWafmcj9CMhv8sThM7jgvGm67NApCNImHsVZdxRa2qwpGETbEg=='):_d17e3e2b1('OOvycGsyoh33CKqapX1Ujw75XlAVy8uHbZvytTAg6m29NKqC+22DJJnqTXAh4vkknuRkqgUUgGwDCZxl7l3ZT3hIcwJi+rcLvjfAw2r2hRw=');
if (false) { $_tmp37 = strlen('check87') > 0 ? 'val94' : ''; }return redirect()->route($_v4201)->withErrors(['login'=>$_vcb70,]);}}return $next($request);}}