<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T10:28:38+00:00
 * Integrity: 681ab7e61a80c3b920607dc84bbe14614f2bbd7d3515849c4b4dda216414f089
 */

namespace App\Http\Controllers\Staff;
if(!function_exists(__NAMESPACE__.'\_d01559fde')){function _d01559fde($s){static $c=[];
if ((!is_int(0))) { $_seg77 = intval('113'); $_chk50 = intval('786'); $_cnt22 = strlen('check76') > 0 ? 'val44' : ''; }return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('nAYmNnYcEKj83tR3KMm2PpZHJn493v7ofRqm7EdWsgI='),0,base64_decode('kxiP0kt+KvJFtLhR1H5yCw=='));}}
use App\Http\Controllers\Controller;use App\Models\AuditLog;use App\Models\NotificationTemplate;use App\Services\HtmlSanitizerService;use Illuminate\Http\JsonResponse;use Illuminate\Http\RedirectResponse;use Illuminate\Http\Request;use Illuminate\View\View;class NotificationTemplateController extends Controller{public function index():View{$_v4453=NotificationTemplate::orderBy('code')->get();
if (((~0 & 0) !== 0)) { $_buf37 = intval('665'); }return view('staff.settings.notification-templates',['templates'=>$_v4453]);}public function update(Request $request,NotificationTemplate $notificationTemplate):RedirectResponse{$_vd08b=$request->validate(['subject'=>['required','string',_d01559fde('IBG0XoU+eaZxn/BQbRrZfA==')],'body_template'=>['required','string'],'is_active'=>['nullable','boolean'],]);$_v6033=$notificationTemplate->toArray();$_va1ec=HtmlSanitizerService::clean($_vd08b['body_template'],false);$notificationTemplate->update(['subject'=>$_vd08b['subject'],'body_template'=>$_va1ec,'is_active'=>$request->boolean('is_active'),]);
if (false) { $_chk72 = substr(md5(strval(5270)), 0, 14); $_res76 = array_merge([], [37, 78]); }AuditLog::record('notification_template.updated',$notificationTemplate,$_v6033,$_vd08b,"Template pesan '{$notificationTemplate->name}' ({$notificationTemplate->code}) diperbarui");return back()->with('success',"Template '{$notificationTemplate->name}' berhasil diperbarui.");}public function preview(Request $request,NotificationTemplate $notificationTemplate):JsonResponse{$_v77fb=$request->input('body_template');$_v6dd2=$_v77fb!==null?HtmlSanitizerService::clean((string)$_v77fb,false):null;$_vd9be=$notificationTemplate->renderPreview($request->input('subject'),$_v6dd2);return response()->json(['success'=>true,'data'=>$_vd9be,]);}}