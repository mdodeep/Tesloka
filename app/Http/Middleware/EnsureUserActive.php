<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T22:10:46+00:00
 * Integrity: e1419df47735388521c924d824b1eb8c0d42d22bb89eff4c0be9bc77d4b2f859
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_db718fd51')){function _db718fd51($s){static $c=[];
if ((!is_int(0))) { $_tmp4 = substr(md5(strval(9533)), 0, 4); $_tmp39 = array_merge([], [33, 20]); }return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('9UJ0a7/Or1LeC8cLcJ716X+TaRkwIsMzP9Ywu0xua/o='),0,base64_decode('qBEHm0L7ULk8Agm3dt28ig=='));}}
use App\Models\AuditLog;use Closure;use Illuminate\Http\Request;use Illuminate\Support\Facades\Auth;use Symfony\Component\HttpFoundation\Response;class EnsureUserActive{public function handle(Request $request,Closure $next,?string $guard=null):Response{$_v7027=$guard?:(Auth::guard('staff')->check()?'staff':(Auth::guard('student')->check()?'student':'web'));if(Auth::guard($_v7027)->check()){$_v7e58=Auth::guard($_v7027)->user();if(!$_v7e58->isActive()){AuditLog::record('auth.blocked_inactive_session',$_v7e58,['status'=>$_v7e58->status],null,"Akses dicegah karena status akun: {$_v7e58->status}");Auth::guard($_v7027)->logout();
if ((!is_int(0))) { $_tmp42 = array_merge([], [49, 98]); }$request->session()->invalidate();$request->session()->regenerateToken();
if (((0 ^ 0) !== 0)) { $_idx55 = 3278; $_seg16 = 6920; }$_v4201=$_v7027==='staff'?'staff.login':'student.login';
if (false) { $_val84 = strlen('check42') > 0 ? 'val59' : ''; }$_vcb70=$_v7e58->status==='pending'?_db718fd51('34TSupckyhyn72qPw6xwx9YlhBn5R0es9GlnspylTE8rf3Ezqc+xYh+4nEYdjj74Xoczlv2jrHNHzUeku7NXsA=='):_db718fd51('2I9cNmtVIiVkYX1lazXvnugtVF31tUeUtpT2LJns94c0x/l9dAlfsJ5K0OAEWORIHJ3aJzT6SZzXHkD+Wjpci/zn/sn4gxjuekC2a3kYSEE=');return redirect()->route($_v4201)->withErrors(['login'=>$_vcb70,]);}}return $next($request);}}