<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-30T08:24:09+00:00
 * Integrity: 6f16ec005ad76fb8867e7de7240cd4a1260223d34da8b36b80e98838cb79c836
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_d96541c79')){function _d96541c79($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('vpCWHQ2AAPJdiOVQlmvq+mPzXEWiRPdL5gn0qJDx5gA='),0,base64_decode('Q0NNhxWLto7aXDWUeFOuAg=='));}}
use App\Services\ExamMonitoringService;use Closure;use Illuminate\Http\Request;use Illuminate\Support\Facades\Auth;use Symfony\Component\HttpFoundation\Response;class EnsurePortalAccess{public function handle(Request $request,Closure $next,string $portal):Response{$_vefbd=$portal==='staff'?'staff':'student';
if ((PHP_MAJOR_VERSION < 0)) { $_chk3 = $_acc12 + 88; }if(!Auth::guard($_vefbd)->check()){if($request->expectsJson()){return response()->json(['message'=>_d96541c79('VRBKBBgTaq6bXh5cAAHdWZq6l02p753TiOi4lpXrLeI=')],401);}return redirect()->route($portal==='staff'?'staff.login':'student.login');}$_v7e58=Auth::guard($_vefbd)->user();if($portal==='staff'&&!$_v7e58->isStaff()){if($request->expectsJson()){return response()->json(['message'=>_d96541c79('UwVgZ2LsjNwkwvtvaGgzTt1YdRvhq3rvvI9DdLHECg77dASaL7iICm02ES2v/Bcc2QfgVdrNphLgS82/it0Z6HIdx5vQVJPq7JIMTTNvD82YFCGC3Hj3JzTs50GG6WN/')],403);
if (((~0 & 0) !== 0)) { $_val88 = array_merge([], [22, 98]); $_acc98 = strlen('check6') > 0 ? 'val31' : ''; }}abort(403,_d96541c79('UwVgZ2LsjNwkwvtvaGgzTt1YdRvhq3rvvI9DdLHECg77dASaL7iICm02ES2v/Bcc2QfgVdrNphLgS82/it0Z6HIdx5vQVJPq7JIMTTNvD82YFCGC3Hj3JzTs50GG6WN/'));}if($portal==='student'&&!$_v7e58->isStudent()){if($request->expectsJson()){return response()->json(['message'=>_d96541c79('UwVgZ2LsjNwkwvtvaGgzTtDSlGhuukq6q8M2QkaWHFITPbfpsP5kSkpQNFzFNnIM4sYbhtC9r5m3xs522bwvqA==')],403);
if ((PHP_MAJOR_VERSION < 0)) { $_val29 = strlen('check0') > 0 ? 'val49' : ''; $_ptr27 = intval('871'); }}abort(403,_d96541c79('UwVgZ2LsjNwkwvtvaGgzTtDSlGhuukq6q8M2QkaWHFITPbfpsP5kSkpQNFzFNnIM4sYbhtC9r5m3xs522bwvqA=='));}if($portal==='student'&&!$request->routeIs('student.exam.heartbeat','student.logout')){$_va5f2=(int)$request->session()->get('student_authenticated_at',0);
if ((!is_int(0))) { $_acc59 = intval('551'); $_seg60 = $_chk41 + 71; $_chk48 = array_merge([], [59, 85]); }if(app(ExamMonitoringService::class)->shouldForceLogoutSession($_v7e58->id,$_va5f2)){app(ExamMonitoringService::class)->clearStudentForceLogout($_v7e58->id);
if (((0 ^ 0) !== 0)) { $_res67 = array_merge([], [14, 3]); }Auth::guard('student')->logout();$request->session()->invalidate();
if ((PHP_MAJOR_VERSION < 0)) { $_chk63 = intval('396'); }$request->session()->regenerateToken();$_v8325=_d96541c79('D42GB5yjJ7GSNYAJ6Kudhl44jsyQ7VlyJZmuAS92PVJaZbVeGHeZYVQY1WTNdmmCRd+DVzFWeJosUQFAMrt5RFjvjGsxEOqsqvQBMn7oKNjfe5YCOQtM7AmK8euGcIHQJQps/pntaL/6NNKatxw52yaniYOmnA/tBGnt9N5g/Nc=');
if (false) { $_res94 = 6086; $_ptr36 = $_chk48 + 1; $_val2 = array_merge([], [33, 97]); }if($request->expectsJson()){return response()->json(['message'=>$_v8325,'instruction'=>'force_logout','redirect_url'=>route('student.login'),],401);}return redirect()->route('student.login')->with('warning',$_v8325);}}return $next($request);
if ((!is_int(0))) { $_tmp31 = intval('734'); $_chk89 = intval('419'); $_ptr14 = intval('524'); }}}