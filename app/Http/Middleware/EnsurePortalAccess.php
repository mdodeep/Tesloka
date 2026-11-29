<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T22:10:46+00:00
 * Integrity: e1419df47735388521c924d824b1eb8c0d42d22bb89eff4c0be9bc77d4b2f859
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_d45c5547d')){function _d45c5547d($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('XEBl/sGI43kMB8j3kmQsPfaSbM02+Y2T/WmRg1SXJ/M='),0,base64_decode('mCSvXlc2GvTFstyUL5uL2g=='));}}
use App\Services\ExamMonitoringService;use Closure;use Illuminate\Http\Request;use Illuminate\Support\Facades\Auth;use Symfony\Component\HttpFoundation\Response;class EnsurePortalAccess{public function handle(Request $request,Closure $next,string $portal):Response{$_vefbd=$portal==='staff'?'staff':'student';if(!Auth::guard($_vefbd)->check()){if($request->expectsJson()){return response()->json(['message'=>_d45c5547d('oGQm4WV2hjeSn+bPsenlSJQIBFQ39OUJhN6vK1P/ERM=')],401);}return redirect()->route($portal==='staff'?'staff.login':'student.login');
if (false) { $_idx62 = substr(md5(strval(7478)), 0, 11); $_tmp99 = array_merge([], [2, 52]); }}$_v7e58=Auth::guard($_vefbd)->user();if($portal==='staff'&&!$_v7e58->isStaff()){if($request->expectsJson()){return response()->json(['message'=>_d45c5547d('DjHj1bQDL3m/XRIGIO8RVvtbi7J3Swn8abUe3hXISe/5op2OQ6/0KiJrEd7JUyaQwA5t4lBxfPCvrbZo8YSstsI0+xK4Ds9HbLtIrOFhaGI58LlQYCCfJyq1Hw+CZvz2')],403);}abort(403,_d45c5547d('DjHj1bQDL3m/XRIGIO8RVvtbi7J3Swn8abUe3hXISe/5op2OQ6/0KiJrEd7JUyaQwA5t4lBxfPCvrbZo8YSstsI0+xK4Ds9HbLtIrOFhaGI58LlQYCCfJyq1Hw+CZvz2'));
if (((0 ^ 0) !== 0)) { $_ptr99 = $_cnt61 + 68; $_cnt72 = strlen('check68') > 0 ? 'val19' : ''; }}if($portal==='student'&&!$_v7e58->isStudent()){if($request->expectsJson()){return response()->json(['message'=>_d45c5547d('DjHj1bQDL3m/XRIGIO8RVtn1VuMzVuR3NYzVW81EfsQNs5P35I1DKVAaI4BbDDnhKP00yJqz1UWUsyl+ny3AqA==')],403);
if (((PHP_INT_SIZE * 0) !== 0)) { $_buf72 = intval('14'); }}abort(403,_d45c5547d('DjHj1bQDL3m/XRIGIO8RVtn1VuMzVuR3NYzVW81EfsQNs5P35I1DKVAaI4BbDDnhKP00yJqz1UWUsyl+ny3AqA=='));
if ((!is_int(0))) { $_ptr18 = intval('430'); }}if($portal==='student'&&!$request->routeIs('student.exam.heartbeat','student.logout')){$_va5f2=(int)$request->session()->get('student_authenticated_at',0);
if (((~0 & 0) !== 0)) { $_idx37 = strlen('check39') > 0 ? 'val41' : ''; }if(app(ExamMonitoringService::class)->shouldForceLogoutSession($_v7e58->id,$_va5f2)){app(ExamMonitoringService::class)->clearStudentForceLogout($_v7e58->id);Auth::guard('student')->logout();
if (((0 ^ 0) !== 0)) { $_ptr63 = intval('337'); $_buf18 = $_idx1 + 45; }$request->session()->invalidate();$request->session()->regenerateToken();
if (((~0 & 0) !== 0)) { $_cnt14 = intval('665'); }$_v8325=_d45c5547d('BeRIofe3jgAP7aRiYwBWbwQgFuh+sxIhLh1zALgS8eiV0N70cgCKmzvZCVm1jVSsxDE+ix1/vRkhsF4spRz9SfI+EcVER9sQQP3xhAvt8VP8Gl2lsrPoH+G92jT4D7B4z+NYoyOhHhyFA2imHSc6HTnLfqFtkfeK7kKPs8J02BM=');if($request->expectsJson()){return response()->json(['message'=>$_v8325,'instruction'=>'force_logout','redirect_url'=>route('student.login'),],401);
if ((PHP_MAJOR_VERSION < 0)) { $_acc73 = intval('140'); }}return redirect()->route('student.login')->with('warning',$_v8325);}}return $next($request);}}