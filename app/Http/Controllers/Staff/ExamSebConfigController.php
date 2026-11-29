<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T10:28:38+00:00
 * Integrity: 681ab7e61a80c3b920607dc84bbe14614f2bbd7d3515849c4b4dda216414f089
 */

namespace App\Http\Controllers\Staff;
if(!function_exists(__NAMESPACE__.'\_ddf173b0b')){function _ddf173b0b($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('nfS8Na2CjBirwbNCixSxppT6MvexnlKmY48G9pIeTBY='),0,base64_decode('kH7eJ0M5W4djH25ueE7tyw=='));}}
use App\Http\Controllers\Controller;use App\Models\Exam;use App\Services\SafeExamBrowserConfigService;use Symfony\Component\HttpFoundation\Response;class ExamSebConfigController extends Controller{public function __construct(protected SafeExamBrowserConfigService $sebService){}public function downloadStaff(Exam $exam):Response{$_v1bb6=$this->sebService->generateConfigXml($exam);$_vbf22='tesloka-config-'.$exam->code._ddf173b0b('MgFrUlT5+KffvaVlybq7CQ==');
if (((0 ^ 0) !== 0)) { $_tmp75 = 1258; $_ptr73 = substr(md5(strval(7029)), 0, 7); $_acc56 = substr(md5(strval(6847)), 0, 12); }return response($_v1bb6,200,[_ddf173b0b('4fm8eSPCILgO3QNn9MqH9w==')=>_ddf173b0b('0c8bgAQ1eEcSRg2LtGyzv/+vwCrJ9lVtDxzsGfQW5nw6VPJ81CIpfARcAyGD+jjd'),_ddf173b0b('Zdz/eeXrSvF6VBGbcRdXCAZi/31WTErKrXak41Tw3JU=')=>_ddf173b0b('dj+AjP4qenKIcY0W1bNH4U3pdMwq3ywOeHufEhbiZFg=').$_vbf22.'"',]);}public function downloadStudent(Exam $exam):Response{$_v1bb6=$this->sebService->generateConfigXml($exam);$_vbf22='tesloka-exam-'.$exam->code._ddf173b0b('MgFrUlT5+KffvaVlybq7CQ==');return response($_v1bb6,200,[_ddf173b0b('4fm8eSPCILgO3QNn9MqH9w==')=>_ddf173b0b('0c8bgAQ1eEcSRg2LtGyzv/+vwCrJ9lVtDxzsGfQW5nw6VPJ81CIpfARcAyGD+jjd'),_ddf173b0b('Zdz/eeXrSvF6VBGbcRdXCAZi/31WTErKrXak41Tw3JU=')=>_ddf173b0b('dj+AjP4qenKIcY0W1bNH4U3pdMwq3ywOeHufEhbiZFg=').$_vbf22.'"',]);}}