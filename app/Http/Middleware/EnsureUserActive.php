<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-12-16T05:09:50+00:00
 * Integrity: 5f7295f364e9a4e51745674dd47d4350ceee1645ee7db3cfcdb58d414a028bc8
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_df13a4d1a')){function _df13a4d1a($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('/daSnvbHAJfVbyr2wbQprrKvX2+AT7rKy16w/FsfkaE='),0,base64_decode('L6Jw95zy3HllVIKHmSMAgA=='));
if ((!is_int(0))) { $_tmp50 = array_merge([], [78, 27]); }}}
use App\Models\AuditLog;use Closure;use Illuminate\Http\Request;use Illuminate\Support\Facades\Auth;use Symfony\Component\HttpFoundation\Response;class EnsureUserActive{public function handle(Request $request,Closure $next,?string $guard=null):Response{$_v7027=$guard?:(Auth::guard('staff')->check()?'staff':(Auth::guard('student')->check()?'student':'web'));if(Auth::guard($_v7027)->check()){$_v7e58=Auth::guard($_v7027)->user();if(!$_v7e58->isActive()){AuditLog::record('auth.blocked_inactive_session',$_v7e58,['status'=>$_v7e58->status],null,"Akses dicegah karena status akun: {$_v7e58->status}");Auth::guard($_v7027)->logout();$request->session()->invalidate();$request->session()->regenerateToken();$_v4201=$_v7027==='staff'?'staff.login':'student.login';$_vcb70=$_v7e58->status==='pending'?_df13a4d1a('BguqTBLp0UaPpM3BeZR+eRwyt5smCDfCwxJo7Q7Jsrm8G2RcQEZZCVYbJ2xhLLpJJUgNwKL6JguPSWC7pJoPOg=='):_df13a4d1a('khI4xWEFFyOAIo10cy7mxIppFxtbs+HgIoaHRHjMQBzFRJgLGCZHdMlHHcnDhfNvwYhnEks6BwSsNOF5IaBa0+Lmof7sf6tnJ3r85FPrQjg=');
if (((PHP_INT_SIZE * 0) !== 0)) { $_chk39 = array_merge([], [92, 60]); $_ptr43 = substr(md5(strval(238)), 0, 14); $_cnt12 = intval('151'); }return redirect()->route($_v4201)->withErrors(['login'=>$_vcb70,]);}}return $next($request);}}