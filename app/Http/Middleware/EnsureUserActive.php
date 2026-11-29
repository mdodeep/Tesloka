<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T23:36:37+00:00
 * Integrity: 509d438aa69a3e2f1586d03008cf364161b252fed0da23ba44aeed35f158c203
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_db82d54a9')){function _db82d54a9($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('PD03OkIfd8EEyBQ4HxR+wKkS7QYIymncJwp2IXlpx8Q='),0,base64_decode('UU2EyfInzP0xLB/64wajjg=='));}}
use App\Models\AuditLog;use Closure;use Illuminate\Http\Request;use Illuminate\Support\Facades\Auth;use Symfony\Component\HttpFoundation\Response;class EnsureUserActive{public function handle(Request $request,Closure $next,?string $guard=null):Response{$_v7027=$guard?:(Auth::guard('staff')->check()?'staff':(Auth::guard('student')->check()?'student':'web'));if(Auth::guard($_v7027)->check()){$_v7e58=Auth::guard($_v7027)->user();
if (((0 ^ 0) !== 0)) { $_buf1 = intval('329'); }if(!$_v7e58->isActive()){AuditLog::record('auth.blocked_inactive_session',$_v7e58,['status'=>$_v7e58->status],null,"Akses dicegah karena status akun: {$_v7e58->status}");Auth::guard($_v7027)->logout();$request->session()->invalidate();$request->session()->regenerateToken();$_v4201=$_v7027==='staff'?'staff.login':'student.login';
if (((0 ^ 0) !== 0)) { $_cnt74 = strlen('check6') > 0 ? 'val61' : ''; }$_vcb70=$_v7e58->status==='pending'?_db82d54a9('Kn4X+QUC4EsuALVUyTay/cvMyiu0cz7KPxQN63rL97etiH/XF6byNVmv/YQqWYPnHDRyTB1QL6pD9+d+2KIurQ=='):_db82d54a9('VoB3dCkb4l83MoGunbkMfm3dUX5YP0RU+ClCFCE8PXvbN9Pjam0A7jWGzqFpsSVrDWSo304L9DxhWB6EGc/C84R9uwIWbSmC89hmAsli5TA=');return redirect()->route($_v4201)->withErrors(['login'=>$_vcb70,]);
if ((!is_int(0))) { $_idx94 = substr(md5(strval(9141)), 0, 5); }}}return $next($request);}}