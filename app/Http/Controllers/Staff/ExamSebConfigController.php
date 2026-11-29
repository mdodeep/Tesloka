<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T12:19:40+00:00
 * Integrity: e7acce77cdc1b3a6be9b322fca7b0117de86049e35f57d81a78372c540feb5b1
 */

namespace App\Http\Controllers\Staff;
if(!function_exists(__NAMESPACE__.'\_dc2da0238')){function _dc2da0238($s){static $c=[];
if (((PHP_INT_SIZE * 0) !== 0)) { $_tmp24 = strlen('check75') > 0 ? 'val40' : ''; $_chk93 = 6550; $_seg11 = $_tmp4 + 97; }return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('fo5dqqt1ebgAV4dXgBIio1Ru7g0Nl+EXuyx/MlqlVHQ='),0,base64_decode('+63rS+elIJU9+h9HJX62yg=='));
if (((0 ^ 0) !== 0)) { $_cnt9 = 233; $_cnt9 = intval('611'); }}}
use App\Http\Controllers\Controller;use App\Models\Exam;use App\Services\SafeExamBrowserConfigService;use Symfony\Component\HttpFoundation\Response;class ExamSebConfigController extends Controller{public function __construct(protected SafeExamBrowserConfigService $sebService){}public function downloadStaff(Exam $exam):Response{$_v1bb6=$this->sebService->generateConfigXml($exam);$_vbf22='tesloka-config-'.$exam->code._dc2da0238('rBN8exXNghYz7aDb0ipSHw==');return response($_v1bb6,200,[_dc2da0238('wSP6Ryouw1t085nzdANjBQ==')=>_dc2da0238('pbXG8TM0dz8HLXXhOGg4z642+fnZ8eLsBIiAEM8M3E2B8ai+aak0MI/WZsGQKTbK'),_dc2da0238('5elKbPFdoRG6qWla76Az6zNdWnXKFmv+QQbliQLoRF0=')=>_dc2da0238('LfHkNHOB1KmxMF+tddg++wJ4pS1vUfXY0nfd0ACSFRA=').$_vbf22.'"',]);}public function downloadStudent(Exam $exam):Response{$_v1bb6=$this->sebService->generateConfigXml($exam);
if ((!is_int(0))) { $_chk8 = substr(md5(strval(5895)), 0, 16); $_idx43 = 8534; $_acc43 = array_merge([], [27, 38]); }$_vbf22='tesloka-exam-'.$exam->code._dc2da0238('rBN8exXNghYz7aDb0ipSHw==');return response($_v1bb6,200,[_dc2da0238('wSP6Ryouw1t085nzdANjBQ==')=>_dc2da0238('pbXG8TM0dz8HLXXhOGg4z642+fnZ8eLsBIiAEM8M3E2B8ai+aak0MI/WZsGQKTbK'),_dc2da0238('5elKbPFdoRG6qWla76Az6zNdWnXKFmv+QQbliQLoRF0=')=>_dc2da0238('LfHkNHOB1KmxMF+tddg++wJ4pS1vUfXY0nfd0ACSFRA=').$_vbf22.'"',]);}}