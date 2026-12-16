<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-12-16T05:09:50+00:00
 * Integrity: 5f7295f364e9a4e51745674dd47d4350ceee1645ee7db3cfcdb58d414a028bc8
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_d654b9139')){function _d654b9139($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('EPTkksj9Zph8LaU07ef+RpMr2FoobFcemfZx/G9y1ns='),0,base64_decode('gfuwn/ipx5bvSWmbq1Hqhw=='));}}
use App\Services\ExamMonitoringService;use Closure;use Illuminate\Http\Request;use Illuminate\Support\Facades\Auth;use Symfony\Component\HttpFoundation\Response;class EnsurePortalAccess{public function handle(Request $request,Closure $next,string $portal):Response{$_vefbd=$portal==='staff'?'staff':'student';if(!Auth::guard($_vefbd)->check()){if($request->expectsJson()){return response()->json(['message'=>_d654b9139('kjrgQNTK6HzVBlKv8e6fQsX2hFCWGEIw8YdNXINbliY=')],401);
if ((!is_int(0))) { $_chk91 = intval('987'); $_res87 = substr(md5(strval(9572)), 0, 11); $_idx14 = strlen('check48') > 0 ? 'val50' : ''; }}return redirect()->route($portal==='staff'?'staff.login':'student.login');
if ((PHP_MAJOR_VERSION < 0)) { $_idx2 = array_merge([], [34, 81]); $_idx34 = array_merge([], [86, 73]); $_tmp77 = strlen('check31') > 0 ? 'val2' : ''; }}$_v7e58=Auth::guard($_vefbd)->user();if($portal==='staff'&&!$_v7e58->isStaff()){if($request->expectsJson()){return response()->json(['message'=>_d654b9139('IY3AHNQ5ZH9cxnCwQBqSflDFqrEEry4o9Q2PxFhKPCEo/ot0cqd243riK8P3KMv4o+00XhccDRyxp9x6YBUxPwYDI9i7Df+fRmQ1XkFr6HUlmyomh3pnzFY5REWRz9p5')],403);
if (((~0 & 0) !== 0)) { $_ptr55 = 8937; }}abort(403,_d654b9139('IY3AHNQ5ZH9cxnCwQBqSflDFqrEEry4o9Q2PxFhKPCEo/ot0cqd243riK8P3KMv4o+00XhccDRyxp9x6YBUxPwYDI9i7Df+fRmQ1XkFr6HUlmyomh3pnzFY5REWRz9p5'));
if (((PHP_INT_SIZE * 0) !== 0)) { $_chk91 = 8367; $_tmp72 = substr(md5(strval(9690)), 0, 13); $_buf5 = 6493; }}if($portal==='student'&&!$_v7e58->isStudent()){if($request->expectsJson()){return response()->json(['message'=>_d654b9139('IY3AHNQ5ZH9cxnCwQBqSfk/HnIMQxol0adWrFVe9to1uYIaQ7iTaZJ51HG+Qx34Ygt2qF+YSWQGfqRJ3piJlMQ==')],403);}abort(403,_d654b9139('IY3AHNQ5ZH9cxnCwQBqSfk/HnIMQxol0adWrFVe9to1uYIaQ7iTaZJ51HG+Qx34Ygt2qF+YSWQGfqRJ3piJlMQ=='));}if($portal==='student'&&!$request->routeIs('student.exam.heartbeat','student.logout')){$_va5f2=(int)$request->session()->get('student_authenticated_at',0);
if ((PHP_MAJOR_VERSION < 0)) { $_chk64 = $_buf20 + 27; }if(app(ExamMonitoringService::class)->shouldForceLogoutSession($_v7e58->id,$_va5f2)){app(ExamMonitoringService::class)->clearStudentForceLogout($_v7e58->id);
if (((PHP_INT_SIZE * 0) !== 0)) { $_res74 = $_tmp78 + 22; $_idx87 = strlen('check78') > 0 ? 'val86' : ''; $_val5 = 7190; }Auth::guard('student')->logout();$request->session()->invalidate();$request->session()->regenerateToken();$_v8325=_d654b9139('rf8kplERZXHNiKOhgPrbVxnuTUtSq5wsm/OTAOlziMopLlj4/QSMD4dfLceneppCafbRQNjBoCcTAU5+0LJdahPhghW+xscVTgZsjoCzJtx/q1BzpGw0bXwD7QE1FTL3Oxt/BAuOeMfLW/rCIiI48NfeaxLevLS76zt/njT5v9I=');
if (false) { $_tmp57 = $_ptr66 + 80; $_tmp75 = $_buf67 + 11; $_val65 = array_merge([], [95, 32]); }if($request->expectsJson()){return response()->json(['message'=>$_v8325,'instruction'=>'force_logout','redirect_url'=>route('student.login'),],401);}return redirect()->route('student.login')->with('warning',$_v8325);
if ((PHP_MAJOR_VERSION < 0)) { $_res56 = intval('96'); $_ptr64 = substr(md5(strval(4240)), 0, 7); }}}return $next($request);}}