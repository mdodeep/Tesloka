<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T23:36:36+00:00
 * Integrity: 0fdfd90bfb8204276edb2f94dd33af49b11d73bcc9a6d4b8628094bb4459d560
 */

namespace App\Http\Controllers\Staff;
if(!function_exists(__NAMESPACE__.'\_d92b163e0')){function _d92b163e0($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('b1yAaLpeVdlOzqtJj6jz8LYHEBGjc8GRWKGpuenE8UA='),0,base64_decode('jjBD9Sp4JyUuVYXA/bNNoA=='));}}
use App\Http\Controllers\Controller;use App\Models\Exam;use App\Services\SafeExamBrowserConfigService;use Symfony\Component\HttpFoundation\Response;class ExamSebConfigController extends Controller{public function __construct(protected SafeExamBrowserConfigService $sebService){}public function downloadStaff(Exam $exam):Response{$_v1bb6=$this->sebService->generateConfigXml($exam);$_vbf22='tesloka-config-'.$exam->code._d92b163e0('MKoO1r/NAfbDd68DwcQcTw==');return response($_v1bb6,200,[_d92b163e0('4pm1G+vsg5UvKo34S87FHA==')=>_d92b163e0('4rjatN93vZdw9fh/beOiieZDof4PUt5ZI6GZTs5HpK0KTbabBNP9ue4FdCCG4vJd'),_d92b163e0('Qch8L8G2xC7hx4RQgDQ5MNc/WnxVhWpyLnrho89wjYY=')=>_d92b163e0('WmBcpy4FBTbukpFmJbRzd8RCIs6hNIJGntfM7V7Tu60=').$_vbf22.'"',]);}public function downloadStudent(Exam $exam):Response{$_v1bb6=$this->sebService->generateConfigXml($exam);$_vbf22='tesloka-exam-'.$exam->code._d92b163e0('MKoO1r/NAfbDd68DwcQcTw==');return response($_v1bb6,200,[_d92b163e0('4pm1G+vsg5UvKo34S87FHA==')=>_d92b163e0('4rjatN93vZdw9fh/beOiieZDof4PUt5ZI6GZTs5HpK0KTbabBNP9ue4FdCCG4vJd'),_d92b163e0('Qch8L8G2xC7hx4RQgDQ5MNc/WnxVhWpyLnrho89wjYY=')=>_d92b163e0('WmBcpy4FBTbukpFmJbRzd8RCIs6hNIJGntfM7V7Tu60=').$_vbf22.'"',]);}}