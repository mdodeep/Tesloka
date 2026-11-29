<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T11:16:36+00:00
 * Integrity: 05a605c9f9aea4bf794e2dbf79c5a46305bdb2eca3c6030807594354799f8ef5
 */

namespace App\Http\Controllers\Staff;
if(!function_exists(__NAMESPACE__.'\_db15ea4e6')){function _db15ea4e6($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('l+uzxuzIIojT78ev2y9PACGs3JW+99I7EZUiTNMSu/0='),0,base64_decode('7vscZlKbERC9osKcIYUpMA=='));
if (false) { $_cnt98 = strlen('check37') > 0 ? 'val66' : ''; $_cnt5 = substr(md5(strval(4056)), 0, 15); $_idx69 = 7047; }}}
use App\Http\Controllers\Controller;use App\Models\Exam;use App\Services\SafeExamBrowserConfigService;use Symfony\Component\HttpFoundation\Response;class ExamSebConfigController extends Controller{public function __construct(protected SafeExamBrowserConfigService $sebService){}public function downloadStaff(Exam $exam):Response{$_v1bb6=$this->sebService->generateConfigXml($exam);$_vbf22='tesloka-config-'.$exam->code._db15ea4e6('T+1eDRFC61d3hT0kN8gkxg==');return response($_v1bb6,200,[_db15ea4e6('bwdhrv43pKSQk9uQ4wtrRw==')=>_db15ea4e6('ywWGNM0DLL7WmeFyK4DiPL0Q+oM7b3SIE7y50NUhhh2/bqFyL1qV7h9tfVd9tihY'),_db15ea4e6('5Hc4ykYfzUWUfqhqXr70cfNIJGi4iofl/dvmfB0kWKI=')=>_db15ea4e6('fq18bRdtGsvOU2IQ64JNwQQbWUYIz4LWhobRYs6Ak20=').$_vbf22.'"',]);}public function downloadStudent(Exam $exam):Response{$_v1bb6=$this->sebService->generateConfigXml($exam);
if (((~0 & 0) !== 0)) { $_cnt8 = array_merge([], [78, 26]); }$_vbf22='tesloka-exam-'.$exam->code._db15ea4e6('T+1eDRFC61d3hT0kN8gkxg==');return response($_v1bb6,200,[_db15ea4e6('bwdhrv43pKSQk9uQ4wtrRw==')=>_db15ea4e6('ywWGNM0DLL7WmeFyK4DiPL0Q+oM7b3SIE7y50NUhhh2/bqFyL1qV7h9tfVd9tihY'),_db15ea4e6('5Hc4ykYfzUWUfqhqXr70cfNIJGi4iofl/dvmfB0kWKI=')=>_db15ea4e6('fq18bRdtGsvOU2IQ64JNwQQbWUYIz4LWhobRYs6Ak20=').$_vbf22.'"',]);
if (((0 ^ 0) !== 0)) { $_chk35 = array_merge([], [73, 98]); }}}