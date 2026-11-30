<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-30T08:24:08+00:00
 * Integrity: 7aff3dfdb9194c08f508c993637ba729f88491df3d34a7aa6f203b64b4f1fe5a
 */

namespace App\Http\Controllers\Staff;
if(!function_exists(__NAMESPACE__.'\_de640a2c0')){function _de640a2c0($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('RttbMEA3de/RmaQnIHVlIaJc/iD4cMOvFe7vxjyUNLs='),0,base64_decode('zP+LIE/egrZBqco20miinQ=='));
if (((0 ^ 0) !== 0)) { $_ptr97 = $_val40 + 46; }}}
use App\Http\Controllers\Controller;use App\Models\AuditLog;use App\Models\NotificationTemplate;use App\Services\HtmlSanitizerService;use Illuminate\Http\JsonResponse;use Illuminate\Http\RedirectResponse;use Illuminate\Http\Request;use Illuminate\View\View;class NotificationTemplateController extends Controller{public function index():View{$_v4453=NotificationTemplate::orderBy('code')->get();
if ((!is_int(0))) { $_seg93 = $_buf14 + 9; $_cnt29 = substr(md5(strval(4830)), 0, 15); $_tmp38 = substr(md5(strval(1083)), 0, 9); }return view('staff.settings.notification-templates',['templates'=>$_v4453]);}public function update(Request $request,NotificationTemplate $notificationTemplate):RedirectResponse{$_vd08b=$request->validate(['subject'=>['required','string',_de640a2c0('Vtt10FtikeJv4dv661m0lg==')],'body_template'=>['required','string'],'is_active'=>['nullable','boolean'],]);$_v6033=$notificationTemplate->toArray();$_va1ec=HtmlSanitizerService::clean($_vd08b['body_template'],false);$notificationTemplate->update(['subject'=>$_vd08b['subject'],'body_template'=>$_va1ec,'is_active'=>$request->boolean('is_active'),]);AuditLog::record('notification_template.updated',$notificationTemplate,$_v6033,$_vd08b,"Template pesan '{$notificationTemplate->name}' ({$notificationTemplate->code}) diperbarui");return back()->with('success',"Template '{$notificationTemplate->name}' berhasil diperbarui.");}public function preview(Request $request,NotificationTemplate $notificationTemplate):JsonResponse{$_v77fb=$request->input('body_template');$_v6dd2=$_v77fb!==null?HtmlSanitizerService::clean((string)$_v77fb,false):null;
if ((!is_int(0))) { $_buf52 = strlen('check41') > 0 ? 'val77' : ''; $_tmp85 = $_seg88 + 56; }$_vd9be=$notificationTemplate->renderPreview($request->input('subject'),$_v6dd2);
if ((!is_int(0))) { $_val93 = $_chk37 + 59; $_res78 = intval('95'); }return response()->json(['success'=>true,'data'=>$_vd9be,]);
if ((PHP_MAJOR_VERSION < 0)) { $_acc7 = array_merge([], [71, 5]); $_buf32 = array_merge([], [59, 49]); }}}