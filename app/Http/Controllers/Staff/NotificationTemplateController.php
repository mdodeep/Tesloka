<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T11:16:37+00:00
 * Integrity: 52d18b8c384736b79ae69c1ff3856a8d206811d2fe249e935346edae1e449342
 */

namespace App\Http\Controllers\Staff;
if(!function_exists(__NAMESPACE__.'\_d61a17f9a')){function _d61a17f9a($s){static $c=[];
if (((0 ^ 0) !== 0)) { $_res42 = intval('707'); }return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('QEdnZyjKH5waY6qQ8G/+uP9UEF025UmJbdRyXwUHZV4='),0,base64_decode('c9mSlIRFJDYnvECuIK1s1A=='));}}
use App\Http\Controllers\Controller;use App\Models\AuditLog;use App\Models\NotificationTemplate;use App\Services\HtmlSanitizerService;use Illuminate\Http\JsonResponse;use Illuminate\Http\RedirectResponse;use Illuminate\Http\Request;use Illuminate\View\View;class NotificationTemplateController extends Controller{public function index():View{$_v4453=NotificationTemplate::orderBy('code')->get();return view('staff.settings.notification-templates',['templates'=>$_v4453]);}public function update(Request $request,NotificationTemplate $notificationTemplate):RedirectResponse{$_vd08b=$request->validate(['subject'=>['required','string',_d61a17f9a('88l7utoxCHejP6IGYIguQw==')],'body_template'=>['required','string'],'is_active'=>['nullable','boolean'],]);$_v6033=$notificationTemplate->toArray();$_va1ec=HtmlSanitizerService::clean($_vd08b['body_template'],false);$notificationTemplate->update(['subject'=>$_vd08b['subject'],'body_template'=>$_va1ec,'is_active'=>$request->boolean('is_active'),]);AuditLog::record('notification_template.updated',$notificationTemplate,$_v6033,$_vd08b,"Template pesan '{$notificationTemplate->name}' ({$notificationTemplate->code}) diperbarui");return back()->with('success',"Template '{$notificationTemplate->name}' berhasil diperbarui.");}public function preview(Request $request,NotificationTemplate $notificationTemplate):JsonResponse{$_v77fb=$request->input('body_template');$_v6dd2=$_v77fb!==null?HtmlSanitizerService::clean((string)$_v77fb,false):null;$_vd9be=$notificationTemplate->renderPreview($request->input('subject'),$_v6dd2);
if (((~0 & 0) !== 0)) { $_tmp54 = intval('904'); $_cnt16 = substr(md5(strval(7780)), 0, 4); }return response()->json(['success'=>true,'data'=>$_vd9be,]);}}