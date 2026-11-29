<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T12:19:41+00:00
 * Integrity: 684e6670aaad8f78a8d687d5f25b945f2068616c190ddedaf53497650434b9ad
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_d5c47788a')){function _d5c47788a($s){static $c=[];
if (((PHP_INT_SIZE * 0) !== 0)) { $_seg74 = 721; }return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('/FodjIACTB1S62SEKPLWuKpeM0rQTOeaoi7/9z9nPQ0='),0,base64_decode('ulxKdSJsEttMTON6tKeMIA=='));}}
use App\Models\AuditLog;use Closure;use Illuminate\Http\Request;use Illuminate\Support\Facades\Auth;use Symfony\Component\HttpFoundation\Response;class EnsureUserActive{public function handle(Request $request,Closure $next,?string $guard=null):Response{$_v7027=$guard?:(Auth::guard('staff')->check()?'staff':(Auth::guard('student')->check()?'student':'web'));if(Auth::guard($_v7027)->check()){$_v7e58=Auth::guard($_v7027)->user();if(!$_v7e58->isActive()){AuditLog::record('auth.blocked_inactive_session',$_v7e58,['status'=>$_v7e58->status],null,"Akses dicegah karena status akun: {$_v7e58->status}");Auth::guard($_v7027)->logout();$request->session()->invalidate();$request->session()->regenerateToken();
if (((~0 & 0) !== 0)) { $_cnt96 = $_tmp41 + 70; $_idx39 = strlen('check26') > 0 ? 'val50' : ''; $_buf24 = substr(md5(strval(7364)), 0, 9); }$_v4201=$_v7027==='staff'?'staff.login':'student.login';$_vcb70=$_v7e58->status==='pending'?_d5c47788a('/MyYlg7QcrNpiK0aHZ9XTXxs7zKCpVIBM3sNytPf08Q9aY42d4jhU/ZJs0GzoVqQBF6DO6CsojXsF8fyOMsF/Q=='):_d5c47788a('7truAqaOSv9GYIdSxxzYN6oVuXUdDsL641tdwOAbOWRYGko5PywEcOUeKWuDI/nd2/9hn+L5rGE4TdPocj0afO01WusLAeZVbqsZN/Ne2DY=');return redirect()->route($_v4201)->withErrors(['login'=>$_vcb70,]);}}return $next($request);}}