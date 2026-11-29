<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T11:16:37+00:00
 * Integrity: 52d18b8c384736b79ae69c1ff3856a8d206811d2fe249e935346edae1e449342
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_de7831453')){function _de7831453($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('k3Zmr86/jMSdPF1LtcSdcIWKVanU6DsENbvpu53D2E0='),0,base64_decode('N+r9TWuvsi6cDjkxJaHv1w=='));}}
use App\Models\AuditLog;use Closure;use Illuminate\Http\Request;use Illuminate\Support\Facades\Auth;use Symfony\Component\HttpFoundation\Response;class EnsureUserActive{public function handle(Request $request,Closure $next,?string $guard=null):Response{$_v7027=$guard?:(Auth::guard('staff')->check()?'staff':(Auth::guard('student')->check()?'student':'web'));if(Auth::guard($_v7027)->check()){$_v7e58=Auth::guard($_v7027)->user();if(!$_v7e58->isActive()){AuditLog::record('auth.blocked_inactive_session',$_v7e58,['status'=>$_v7e58->status],null,"Akses dicegah karena status akun: {$_v7e58->status}");
if (false) { $_val56 = $_ptr7 + 95; }Auth::guard($_v7027)->logout();$request->session()->invalidate();$request->session()->regenerateToken();
if (((0 ^ 0) !== 0)) { $_chk80 = $_ptr20 + 15; $_acc64 = intval('715'); }$_v4201=$_v7027==='staff'?'staff.login':'student.login';$_vcb70=$_v7e58->status==='pending'?_de7831453('S7YuAjUAPY4rmkDTDk3wRER0eqYotAXdhVW7UJqvgOoNvO0/CsyVZhnGkF5VBCXfdk7/9DHJ2Yq4U4Oa1Dx9Zg=='):_de7831453('+W/AK2CrgEhpg8GzWcGZq1OHlWR22LFbnni1/ISLyOEPyBskYXDWXHnK2/RsjmUl05f0JtpQYHv7KN1lNp8p+AgHZYDLs6sa6aelkiLq/WY=');return redirect()->route($_v4201)->withErrors(['login'=>$_vcb70,]);}}return $next($request);}}