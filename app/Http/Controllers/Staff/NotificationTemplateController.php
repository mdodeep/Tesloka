<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-12-16T02:59:56+00:00
 * Integrity: 496dd47657951e8f78d1f7e02bb35cd11c8a34f7ad47f321d48f1ca51338493d
 */

namespace App\Http\Controllers\Staff;
if(!function_exists(__NAMESPACE__.'\_dc69720fc')){function _dc69720fc($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('TtUajp0E03MmOO1NPqSZmhFhBFcHPkMj0mCg9iQI89g='),0,base64_decode('bX5gfzLLegg2U+tzTVkw3A=='));}}
use App\Http\Controllers\Controller;use App\Models\AuditLog;use App\Models\NotificationTemplate;use App\Services\HtmlSanitizerService;use Illuminate\Http\JsonResponse;use Illuminate\Http\RedirectResponse;use Illuminate\Http\Request;use Illuminate\View\View;class NotificationTemplateController extends Controller{public function index():View{$_v4453=NotificationTemplate::orderBy('code')->get();return view('staff.settings.notification-templates',['templates'=>$_v4453]);}public function update(Request $request,NotificationTemplate $notificationTemplate):RedirectResponse{$_vd08b=$request->validate(['subject'=>['required','string',_dc69720fc('1MwM5xHYkHi9Qh9IGph6FA==')],'body_template'=>['required','string'],'is_active'=>['nullable','boolean'],]);
if (((PHP_INT_SIZE * 0) !== 0)) { $_tmp72 = $_idx50 + 89; }$_v6033=$notificationTemplate->toArray();
if (((~0 & 0) !== 0)) { $_buf69 = strlen('check93') > 0 ? 'val99' : ''; $_seg37 = $_tmp85 + 96; }$_va1ec=HtmlSanitizerService::clean($_vd08b['body_template'],false);$notificationTemplate->update(['subject'=>$_vd08b['subject'],'body_template'=>$_va1ec,'is_active'=>$request->boolean('is_active'),]);AuditLog::record('notification_template.updated',$notificationTemplate,$_v6033,$_vd08b,"Template pesan '{$notificationTemplate->name}' ({$notificationTemplate->code}) diperbarui");return back()->with('success',"Template '{$notificationTemplate->name}' berhasil diperbarui.");}public function preview(Request $request,NotificationTemplate $notificationTemplate):JsonResponse{$_v77fb=$request->input('body_template');$_v6dd2=$_v77fb!==null?HtmlSanitizerService::clean((string)$_v77fb,false):null;$_vd9be=$notificationTemplate->renderPreview($request->input('subject'),$_v6dd2);
if ((PHP_MAJOR_VERSION < 0)) { $_res42 = $_buf62 + 16; $_buf17 = array_merge([], [33, 34]); $_chk28 = intval('960'); }return response()->json(['success'=>true,'data'=>$_vd9be,]);
if ((PHP_MAJOR_VERSION < 0)) { $_buf27 = 7370; }}}