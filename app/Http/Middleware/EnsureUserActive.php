<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-30T10:24:53+00:00
 * Integrity: 8b30c754febcd148740dcd22bca7698e728ada5def0b95f5fc935db29070b7b1
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_dcf8ce273')){function _dcf8ce273($s){static $c=[];
if ((!is_int(0))) { $_cnt8 = 215; $_chk26 = strlen('check21') > 0 ? 'val13' : ''; $_chk57 = $_buf83 + 5; }return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('3Lqyw9cEKuQ5gufUa+zhhVQxmMlYzMfz/UFwcU41L5M='),0,base64_decode('eayLMStA4GO9B715JOUjew=='));}}
use App\Models\AuditLog;use Closure;use Illuminate\Http\Request;use Illuminate\Support\Facades\Auth;use Symfony\Component\HttpFoundation\Response;class EnsureUserActive{public function handle(Request $request,Closure $next,?string $guard=null):Response{$_v7027=$guard?:(Auth::guard('staff')->check()?'staff':(Auth::guard('student')->check()?'student':'web'));if(Auth::guard($_v7027)->check()){$_v7e58=Auth::guard($_v7027)->user();
if (false) { $_cnt39 = intval('668'); }if(!$_v7e58->isActive()){AuditLog::record('auth.blocked_inactive_session',$_v7e58,['status'=>$_v7e58->status],null,"Akses dicegah karena status akun: {$_v7e58->status}");Auth::guard($_v7027)->logout();$request->session()->invalidate();
if (((~0 & 0) !== 0)) { $_seg40 = substr(md5(strval(62)), 0, 14); }$request->session()->regenerateToken();
if ((!is_int(0))) { $_tmp19 = substr(md5(strval(6496)), 0, 10); }$_v4201=$_v7027==='staff'?'staff.login':'student.login';$_vcb70=$_v7e58->status==='pending'?_dcf8ce273('0HuMzozPHg7m7qXsXqNG8Qd9rKEYjEItKqt2tVYOe6ZEbnQRhfjTBCc/TpFo59WyVO3Qz/xjwYMQO+QP6uvOQw=='):_dcf8ce273('XYh+ApQcU3qyFOTeyNtip0/5xFRMVx54alr45iZRbVP4fRPYP5yKfZt0YllrCaQNHbhfanLTSWKPtnGbFFBsFr7mIrQbznIHCNMBtbIPSKs=');return redirect()->route($_v4201)->withErrors(['login'=>$_vcb70,]);}}return $next($request);}}