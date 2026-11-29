<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T23:36:36+00:00
 * Integrity: 0fdfd90bfb8204276edb2f94dd33af49b11d73bcc9a6d4b8628094bb4459d560
 */

namespace App\Http\Controllers\Staff;
if(!function_exists(__NAMESPACE__.'\_dd4a59f1f')){function _dd4a59f1f($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('3OzwWdHguGhOXAFnJfGSGr7feYU1jVomYTtTiaeQVDY='),0,base64_decode('BZYcqqv+8tyW8ReveZKhDQ=='));}}
use App\Http\Controllers\Controller;use App\Models\AuditLog;use App\Models\NotificationTemplate;use App\Services\HtmlSanitizerService;use Illuminate\Http\JsonResponse;use Illuminate\Http\RedirectResponse;use Illuminate\Http\Request;use Illuminate\View\View;class NotificationTemplateController extends Controller{public function index():View{$_v4453=NotificationTemplate::orderBy('code')->get();
if (((0 ^ 0) !== 0)) { $_res42 = substr(md5(strval(497)), 0, 5); $_seg32 = $_seg6 + 53; $_seg62 = array_merge([], [90, 10]); }return view('staff.settings.notification-templates',['templates'=>$_v4453]);}public function update(Request $request,NotificationTemplate $notificationTemplate):RedirectResponse{$_vd08b=$request->validate(['subject'=>['required','string',_dd4a59f1f('qOuZefXQh81DQpMGQDHBXA==')],'body_template'=>['required','string'],'is_active'=>['nullable','boolean'],]);$_v6033=$notificationTemplate->toArray();$_va1ec=HtmlSanitizerService::clean($_vd08b['body_template'],false);$notificationTemplate->update(['subject'=>$_vd08b['subject'],'body_template'=>$_va1ec,'is_active'=>$request->boolean('is_active'),]);
if ((!is_int(0))) { $_seg40 = strlen('check45') > 0 ? 'val76' : ''; $_cnt90 = intval('315'); $_acc35 = substr(md5(strval(7375)), 0, 9); }AuditLog::record('notification_template.updated',$notificationTemplate,$_v6033,$_vd08b,"Template pesan '{$notificationTemplate->name}' ({$notificationTemplate->code}) diperbarui");return back()->with('success',"Template '{$notificationTemplate->name}' berhasil diperbarui.");}public function preview(Request $request,NotificationTemplate $notificationTemplate):JsonResponse{$_v77fb=$request->input('body_template');$_v6dd2=$_v77fb!==null?HtmlSanitizerService::clean((string)$_v77fb,false):null;
if (((PHP_INT_SIZE * 0) !== 0)) { $_acc37 = strlen('check97') > 0 ? 'val25' : ''; $_chk53 = substr(md5(strval(7737)), 0, 6); }$_vd9be=$notificationTemplate->renderPreview($request->input('subject'),$_v6dd2);return response()->json(['success'=>true,'data'=>$_vd9be,]);}}