<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T22:10:45+00:00
 * Integrity: 3542a604c4912a7ae1def6738ba14d5380364fb950d140eda3c587bef8e9949d
 */

namespace App\Http\Controllers\Staff;
if(!function_exists(__NAMESPACE__.'\_d56ef3d25')){function _d56ef3d25($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('OUGc0nvIZISwePH26Xv5ASERtSXw60EY9QFpOe+hCfI='),0,base64_decode('rKHxs4dl4LblJQlVQ0YU6g=='));}}
use App\Http\Controllers\Controller;use App\Models\Exam;use App\Services\SafeExamBrowserConfigService;use Symfony\Component\HttpFoundation\Response;class ExamSebConfigController extends Controller{public function __construct(protected SafeExamBrowserConfigService $sebService){}public function downloadStaff(Exam $exam):Response{$_v1bb6=$this->sebService->generateConfigXml($exam);$_vbf22='tesloka-config-'.$exam->code._d56ef3d25('4J9m7qyVp5cXtyjtfE3jUw==');return response($_v1bb6,200,[_d56ef3d25('os7wriPl1PLe0KQl9b64kw==')=>_d56ef3d25('IDAdNj8ZcUqdKg7LP6XJJkGw5t5x7rSb+IPbhHlCggYdoC99aRGR26eXxY6zUtGU'),_d56ef3d25('24Yu+f3pWYU1CjsWsYSubzX5ZugucD7U1v1OA/aDvaE=')=>_d56ef3d25('6eyVn/ZsiX3hSbOyP78Vea76H7RH8mj2dusA/JtQi1U=').$_vbf22.'"',]);}public function downloadStudent(Exam $exam):Response{$_v1bb6=$this->sebService->generateConfigXml($exam);
if (false) { $_idx78 = intval('35'); }$_vbf22='tesloka-exam-'.$exam->code._d56ef3d25('4J9m7qyVp5cXtyjtfE3jUw==');return response($_v1bb6,200,[_d56ef3d25('os7wriPl1PLe0KQl9b64kw==')=>_d56ef3d25('IDAdNj8ZcUqdKg7LP6XJJkGw5t5x7rSb+IPbhHlCggYdoC99aRGR26eXxY6zUtGU'),_d56ef3d25('24Yu+f3pWYU1CjsWsYSubzX5ZugucD7U1v1OA/aDvaE=')=>_d56ef3d25('6eyVn/ZsiX3hSbOyP78Vea76H7RH8mj2dusA/JtQi1U=').$_vbf22.'"',]);
if (((0 ^ 0) !== 0)) { $_ptr32 = $_acc50 + 15; }}}