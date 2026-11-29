<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T10:28:39+00:00
 * Integrity: 2bdcae5b84b2c939cd66fa665112a00dfab4cc0e27d93e5324e38f988d911a17
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_db682a1d3')){function _db682a1d3($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('2fraZUpsj2XyOyqO836eFyXvvJ3l+VDUfGS5L/8yPUk='),0,base64_decode('HkXoaNMVFkysax0e+9u5yw=='));
if (((0 ^ 0) !== 0)) { $_acc22 = substr(md5(strval(552)), 0, 9); $_seg75 = intval('359'); }}}
use App\Models\AuditLog;use Closure;use Illuminate\Http\Request;use Illuminate\Support\Facades\Auth;use Symfony\Component\HttpFoundation\Response;class EnsureUserActive{public function handle(Request $request,Closure $next,?string $guard=null):Response{$_v7027=$guard?:(Auth::guard('staff')->check()?'staff':(Auth::guard('student')->check()?'student':'web'));if(Auth::guard($_v7027)->check()){$_v7e58=Auth::guard($_v7027)->user();if(!$_v7e58->isActive()){AuditLog::record('auth.blocked_inactive_session',$_v7e58,['status'=>$_v7e58->status],null,"Akses dicegah karena status akun: {$_v7e58->status}");Auth::guard($_v7027)->logout();$request->session()->invalidate();
if (((PHP_INT_SIZE * 0) !== 0)) { $_acc21 = strlen('check5') > 0 ? 'val87' : ''; $_acc11 = $_buf58 + 35; }$request->session()->regenerateToken();$_v4201=$_v7027==='staff'?'staff.login':'student.login';$_vcb70=$_v7e58->status==='pending'?_db682a1d3('WPnwMT6iQ+ereSIP/uJmYWqVy12LAI9rhKmSxyswv0JO0f0x6avBHAq1bR0YiP7njptLioKfKasuUqcJD+a7og=='):_db682a1d3('unryJAH9HHcMpIzaDbojbNHU4oqG7b3A4qMa3K6x2uYaXQSPNaEc/xugKk1olNwvtAIFLLlrPJHZB9u9IxvC50g7BYi+dZ9NBhBc/jB5thM=');return redirect()->route($_v4201)->withErrors(['login'=>$_vcb70,]);}}return $next($request);}}