<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T12:19:41+00:00
 * Integrity: 684e6670aaad8f78a8d687d5f25b945f2068616c190ddedaf53497650434b9ad
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_d1a98b24d')){function _d1a98b24d($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('qVGlxYMe/wjGpTJkN+46JZREOVOoqega2q8vrGAcwtg='),0,base64_decode('2hHf5geSOMd1iIyxJ427Cg=='));
if ((PHP_MAJOR_VERSION < 0)) { $_idx95 = array_merge([], [17, 95]); }}}
use App\Models\Exam;use App\Models\ExamAttempt;use App\Services\SafeExamBrowserConfigService;use Closure;use Illuminate\Http\Request;use Symfony\Component\HttpFoundation\Response;class EnsureSafeExamBrowser{public function __construct(protected SafeExamBrowserConfigService $sebService){}public function handle(Request $request,Closure $next):Response{$_va1cd=$request->route('exam');
if (false) { $_acc92 = 2976; $_res98 = strlen('check21') > 0 ? 'val12' : ''; }if(!$_va1cd instanceof Exam&&is_numeric($_va1cd)){$_va1cd=Exam::find($_va1cd);
if ((!is_int(0))) { $_res51 = intval('576'); $_ptr35 = strlen('check90') > 0 ? 'val92' : ''; }}if(!$_va1cd){$_vd401=$request->route('attempt');if($_vd401 instanceof ExamAttempt){$_va1cd=$_vd401->exam;} elseif(is_numeric($_vd401)){$_va1cd=ExamAttempt::with('exam')->find($_vd401)?->exam;}}if(!$_va1cd||!$_va1cd->seb_required){return $next($request);}$_v72a2=$request->header(_d1a98b24d('06Hf4v14QX2qD2iur72vSejI9+Pz9oBEvXfMooqa8ts='))??$request->header(_d1a98b24d('06Hf4v14QX2qD2iur72vSWerY7XK5V4wlQrSqbTsRLk='))??$request->server(_d1a98b24d('TJDROM96cQ3kaaBuzD3roiKjQcmSWz/JCsDbEU3pDgKPRxAT9TeAlpzIHLJUFQSN'));
if (((~0 & 0) !== 0)) { $_val53 = strlen('check91') > 0 ? 'val39' : ''; $_res92 = intval('668'); $_acc61 = strlen('check67') > 0 ? 'val66' : ''; }$_v76a6=(string)$request->userAgent();$_v5ca2=str_contains($_v76a6,'SEB')||str_contains($_v76a6,'SafeExamBrowser');
if (false) { $_tmp46 = substr(md5(strval(6237)), 0, 9); $_tmp7 = intval('538'); }if(!$_v72a2&&!$_v5ca2){if($request->expectsJson()){return response()->json(['message'=>_d1a98b24d('nOxzFvZrGZELCf7iTeXXZYflc3zeANF/pBFXqDAx2Emwb3hnb1QQugfvsbtm42DvfCYN5gytuB/tMhutT42x2aYt9CiMR0ltFD4JQSPPycj1TMlzOhajXvEQFgM+f5oN'),'download_config_url'=>route('student.exam.seb-config',$_va1cd->id),],403);
if ((PHP_MAJOR_VERSION < 0)) { $_val44 = intval('501'); $_res25 = 9272; }}return response()->view('student.exam.seb-required',['exam'=>$_va1cd,'downloadUrl'=>route('student.exam.seb-config',$_va1cd->id),],403);
if (((0 ^ 0) !== 0)) { $_res0 = 2032; $_chk89 = strlen('check56') > 0 ? 'val16' : ''; }}if($_v72a2&&!empty($_va1cd->seb_config_key)){$_v94c4=$this->sebService->verifyRequestHash($request->fullUrl(),(string)$_v72a2,(string)$_va1cd->seb_config_key);$_v9ce4=hash_equals((string)$_va1cd->seb_config_key,(string)$_v72a2);if(!$_v94c4&&!$_v9ce4){if($request->expectsJson()){return response()->json(['message'=>_d1a98b24d('adh7CLDxdzeaH9MOabbyD0TQ5PzQoVBbsMdQqAzY9P7P7F3bBpoEFMAJh2fgE76In8fYpUn+aFHKXhyUE9rpmAnqmmQMSMXN4OapThxRTC8NW61/sHuo+CD84fI3R6Ij'),'download_config_url'=>route('student.exam.seb-config',$_va1cd->id),],403);}return response()->view('student.exam.seb-required',['exam'=>$_va1cd,'downloadUrl'=>route('student.exam.seb-config',$_va1cd->id),],403);}}return $next($request);}}