<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-12-16T05:09:49+00:00
 * Integrity: 5e136053daae1694e8eb42d427244476c0ea53617d69139bd8fdccd30cdc2571
 */

namespace App\Http\Controllers\Staff;
if(!function_exists(__NAMESPACE__.'\_d9b356fbb')){function _d9b356fbb($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('HlgxEVorjRVfB8IbIIsCYsO44/OBxON4HXe07xp7RXw='),0,base64_decode('+Aov6vNts0zRSWLaLWt4fA=='));}}
use App\Http\Controllers\Controller;use App\Models\Exam;use App\Models\ExamParticipant;use App\Services\SafeExamBrowserConfigService;use Illuminate\Support\Facades\Auth;use Symfony\Component\HttpFoundation\Response;class ExamSebConfigController extends Controller{public function __construct(protected SafeExamBrowserConfigService $sebService){}public function downloadStaff(Exam $exam):Response{$_v1bb6=$this->sebService->generateConfigXml($exam);$_vbf22='tesloka-config-'.$exam->code._d9b356fbb('bLH6eODBZcZzn0F3IM8NVg==');return response($_v1bb6,200,[_d9b356fbb('38A4bG7HWZ9lYpm/k0yo8Q==')=>_d9b356fbb('X+3lkL3n0TR87FbsxzouE469Xzp9yqMUC6wdxWOLXTPTDn70FUDVOkisGtMT4DRP'),_d9b356fbb('IEi/jTulK+NgAh54ci6To+f5Wn2dlgHko6352um17vY=')=>_d9b356fbb('3JsSA2wl87Z61UG/HDG2KgcUEBeYefBeBpMal9D7ePs=').$_vbf22.'"',]);}public function downloadStudent(Exam $exam):Response{if(!Auth::guard('staff')->check()){$_v8e49=Auth::guard('student')->user();$_v540d=$_v8e49&&ExamParticipant::where('exam_id',$exam->id)->where('student_id',$_v8e49->id)->exists();
if (((PHP_INT_SIZE * 0) !== 0)) { $_tmp9 = array_merge([], [42, 79]); $_cnt46 = $_tmp78 + 93; $_ptr51 = 7473; }abort_unless($_v540d,403,_d9b356fbb('vnMa2Czi2LJAlvPu63UxJ6h0P9hpqeUydmaMIFjcuK+APdG8jeiX66D+m+1N8NiqGYqIkpTDqMH5kaeLnnVEnkY5I3Pe+9FziwOAfIYsowc='));}$_v1bb6=$this->sebService->generateConfigXml($exam);$_vbf22='tesloka-exam-'.$exam->code._d9b356fbb('bLH6eODBZcZzn0F3IM8NVg==');return response($_v1bb6,200,[_d9b356fbb('38A4bG7HWZ9lYpm/k0yo8Q==')=>_d9b356fbb('X+3lkL3n0TR87FbsxzouE469Xzp9yqMUC6wdxWOLXTPTDn70FUDVOkisGtMT4DRP'),_d9b356fbb('IEi/jTulK+NgAh54ci6To+f5Wn2dlgHko6352um17vY=')=>_d9b356fbb('3JsSA2wl87Z61UG/HDG2KgcUEBeYefBeBpMal9D7ePs=').$_vbf22.'"',]);}}