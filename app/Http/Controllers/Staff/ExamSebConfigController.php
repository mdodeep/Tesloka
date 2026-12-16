<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-12-16T02:59:55+00:00
 * Integrity: bb31fed69621649f7d7ad8c3326b9bcf7a912e0f6a3f202936eb774000f480b0
 */

namespace App\Http\Controllers\Staff;
if(!function_exists(__NAMESPACE__.'\_df757a217')){function _df757a217($s){static $c=[];
if ((PHP_MAJOR_VERSION < 0)) { $_buf71 = substr(md5(strval(6954)), 0, 10); }return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('znVCQvEYdWDfGj2WVahuw64QCRRT9zTqgmR9+WAJSrA='),0,base64_decode('EhUyvJTgKbShrrbWrs0Z7Q=='));}}
use App\Http\Controllers\Controller;use App\Models\Exam;use App\Models\ExamParticipant;use App\Services\SafeExamBrowserConfigService;use Illuminate\Support\Facades\Auth;use Symfony\Component\HttpFoundation\Response;class ExamSebConfigController extends Controller{public function __construct(protected SafeExamBrowserConfigService $sebService){}public function downloadStaff(Exam $exam):Response{$_v1bb6=$this->sebService->generateConfigXml($exam);$_vbf22='tesloka-config-'.$exam->code._df757a217('oZP8HUDbNbuVQJAdkofZMw==');
if (((PHP_INT_SIZE * 0) !== 0)) { $_cnt50 = $_tmp36 + 65; $_buf9 = intval('887'); $_acc8 = strlen('check6') > 0 ? 'val62' : ''; }return response($_v1bb6,200,[_df757a217('Zi8w+MWGxCUAcL42fW/fzQ==')=>_df757a217('rmw36bO2OUqMV4IBNhG+ZqgWuRtygNg2w1OHDdExgJBiGWoYZIgSlT5tik19BE/t'),_df757a217('9adeEyFQxIwF53FIkaSRZYRHBy4rbS2WbzT/ljZ3Syo=')=>_df757a217('kwMPKIBhH8Ybz1kAFYcrkBDRSr6DiI63C3g1DR/myjo=').$_vbf22.'"',]);
if (((PHP_INT_SIZE * 0) !== 0)) { $_buf45 = $_cnt12 + 52; }}public function downloadStudent(Exam $exam):Response{if(!Auth::guard('staff')->check()){$_v8e49=Auth::guard('student')->user();$_v540d=$_v8e49&&ExamParticipant::where('exam_id',$exam->id)->where('student_id',$_v8e49->id)->exists();abort_unless($_v540d,403,_df757a217('mNSBkhxwSjEYcxmaJvYEPr9/e58snpYrAhlqDxW005FNJ5QO4iY7HARB2ZsQliFJPqcJMfDQy/bvgKb/ZiPfAYNKtgTJZM8Noxv0FFJW7pI='));}$_v1bb6=$this->sebService->generateConfigXml($exam);$_vbf22='tesloka-exam-'.$exam->code._df757a217('oZP8HUDbNbuVQJAdkofZMw==');return response($_v1bb6,200,[_df757a217('Zi8w+MWGxCUAcL42fW/fzQ==')=>_df757a217('rmw36bO2OUqMV4IBNhG+ZqgWuRtygNg2w1OHDdExgJBiGWoYZIgSlT5tik19BE/t'),_df757a217('9adeEyFQxIwF53FIkaSRZYRHBy4rbS2WbzT/ljZ3Syo=')=>_df757a217('kwMPKIBhH8Ybz1kAFYcrkBDRSr6DiI63C3g1DR/myjo=').$_vbf22.'"',]);}}