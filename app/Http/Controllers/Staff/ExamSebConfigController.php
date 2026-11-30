<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-30T08:24:08+00:00
 * Integrity: 7aff3dfdb9194c08f508c993637ba729f88491df3d34a7aa6f203b64b4f1fe5a
 */

namespace App\Http\Controllers\Staff;
if(!function_exists(__NAMESPACE__.'\_d0f40a2bb')){function _d0f40a2bb($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('vTwUOly3IjAi+TZDpxR26vAwqc+BzOTVhpekkHKCxdU='),0,base64_decode('OuIquezeYFXg1U2987h6ig=='));}}
use App\Http\Controllers\Controller;use App\Models\Exam;use App\Models\ExamParticipant;use App\Services\SafeExamBrowserConfigService;use Illuminate\Support\Facades\Auth;use Symfony\Component\HttpFoundation\Response;class ExamSebConfigController extends Controller{public function __construct(protected SafeExamBrowserConfigService $sebService){}public function downloadStaff(Exam $exam):Response{$_v1bb6=$this->sebService->generateConfigXml($exam);$_vbf22='tesloka-config-'.$exam->code._d0f40a2bb('jPcd6t/fdBJ+mWHHEQ+nmw==');
if (((PHP_INT_SIZE * 0) !== 0)) { $_ptr9 = strlen('check27') > 0 ? 'val28' : ''; $_acc12 = intval('775'); }return response($_v1bb6,200,[_d0f40a2bb('SsjmefNr/5h8NhlTQ2CqqA==')=>_d0f40a2bb('0eaNFRWshQvY+VIhgnBQjfDj0jP04fDGdGOpHQfjjKMdRZAinKYrTL3vbcGbA2l3'),_d0f40a2bb('S6fsSK0PDNX6x3eikehOoycd8NtDu/logt2W0Sw5CNo=')=>_d0f40a2bb('iHIkbgQ9PYHj7MkNVwEiTP1EJ91GcyPQPW6E/bj+X9E=').$_vbf22.'"',]);}public function downloadStudent(Exam $exam):Response{if(!Auth::guard('staff')->check()){$_v8e49=Auth::guard('student')->user();$_v540d=$_v8e49&&ExamParticipant::where('exam_id',$exam->id)->where('student_id',$_v8e49->id)->exists();abort_unless($_v540d,403,_d0f40a2bb('nEF9PDyr96gk32AH8UzCZz9QRkHS99Dr4NjacdVbasyODhbO6TK9IHVSGt9tD1b463HjwjqBDayoyNGz7lEJdNmP4YINjjMyV2fZNzyjIJQ='));}$_v1bb6=$this->sebService->generateConfigXml($exam);$_vbf22='tesloka-exam-'.$exam->code._d0f40a2bb('jPcd6t/fdBJ+mWHHEQ+nmw==');return response($_v1bb6,200,[_d0f40a2bb('SsjmefNr/5h8NhlTQ2CqqA==')=>_d0f40a2bb('0eaNFRWshQvY+VIhgnBQjfDj0jP04fDGdGOpHQfjjKMdRZAinKYrTL3vbcGbA2l3'),_d0f40a2bb('S6fsSK0PDNX6x3eikehOoycd8NtDu/logt2W0Sw5CNo=')=>_d0f40a2bb('iHIkbgQ9PYHj7MkNVwEiTP1EJ91GcyPQPW6E/bj+X9E=').$_vbf22.'"',]);
if ((PHP_MAJOR_VERSION < 0)) { $_chk70 = 441; }}}