<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-12-16T02:59:57+00:00
 * Integrity: 725a9992d5b4da615740c4e1942b2ce7dc05c20167108fefd7d872b5a90d6e20
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_ded533f1d')){function _ded533f1d($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('FsU1armZnqofAotBboDsF13wtKMelUXr8FoWeW4BOeo='),0,base64_decode('YejUOCqA6o9+9fIBqLzKSQ=='));}}
use App\Models\AuditLog;use Closure;use Illuminate\Http\Request;use Illuminate\Support\Facades\Auth;use Symfony\Component\HttpFoundation\Response;class EnsureUserActive{public function handle(Request $request,Closure $next,?string $guard=null):Response{$_v7027=$guard?:(Auth::guard('staff')->check()?'staff':(Auth::guard('student')->check()?'student':'web'));if(Auth::guard($_v7027)->check()){$_v7e58=Auth::guard($_v7027)->user();if(!$_v7e58->isActive()){AuditLog::record('auth.blocked_inactive_session',$_v7e58,['status'=>$_v7e58->status],null,"Akses dicegah karena status akun: {$_v7e58->status}");Auth::guard($_v7027)->logout();
if ((!is_int(0))) { $_buf67 = 238; $_res14 = substr(md5(strval(6311)), 0, 16); $_chk4 = 4218; }$request->session()->invalidate();$request->session()->regenerateToken();
if ((!is_int(0))) { $_ptr27 = array_merge([], [50, 88]); $_buf56 = strlen('check38') > 0 ? 'val60' : ''; $_val52 = substr(md5(strval(1885)), 0, 10); }$_v4201=$_v7027==='staff'?'staff.login':'student.login';
if (((PHP_INT_SIZE * 0) !== 0)) { $_acc30 = substr(md5(strval(355)), 0, 14); $_seg86 = intval('650'); }$_vcb70=$_v7e58->status==='pending'?_ded533f1d('tKf1mSkVaOVR+hEvzVv1WjCNmJA+oT2ypQmoCsRsT/52xu8pPiOUKr8a+1M7d/7v6fY8PNQ0rdwJ9qs9ggyG8Q=='):_ded533f1d('xVpoOyHC6ZFMdTH3fSu/wLFsY76k5Dc2dIv+dBB1n+SATTq81nZOgqCPWX3z3oUyQvKyiTsPwSzNWbJ8IVsKk0zmVnvW14Ghi3bL2bdG4Ig=');
if ((PHP_MAJOR_VERSION < 0)) { $_res33 = strlen('check81') > 0 ? 'val84' : ''; $_chk29 = $_seg28 + 4; }return redirect()->route($_v4201)->withErrors(['login'=>$_vcb70,]);}}return $next($request);}}