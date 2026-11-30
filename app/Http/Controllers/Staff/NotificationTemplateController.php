<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-30T10:24:52+00:00
 * Integrity: aa6e875073e547795de4aed000ac69dd64f9d4c133edf65744bdaface6e4e470
 */

namespace App\Http\Controllers\Staff;
if(!function_exists(__NAMESPACE__.'\_d31ff231c')){function _d31ff231c($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('7qA9skwuZfIdTNR34Dw6iV1NSIsnNGLW1zbmGB+AMCg='),0,base64_decode('4MshkTL8o9AC5QkZ79bqig=='));}}
use App\Http\Controllers\Controller;use App\Models\AuditLog;use App\Models\NotificationTemplate;use App\Services\HtmlSanitizerService;use Illuminate\Http\JsonResponse;use Illuminate\Http\RedirectResponse;use Illuminate\Http\Request;use Illuminate\View\View;class NotificationTemplateController extends Controller{public function index():View{$_v4453=NotificationTemplate::orderBy('code')->get();return view('staff.settings.notification-templates',['templates'=>$_v4453]);}public function update(Request $request,NotificationTemplate $notificationTemplate):RedirectResponse{$_vd08b=$request->validate(['subject'=>['required','string',_d31ff231c('ja4zTlTuXvByd+cRIY6JTg==')],'body_template'=>['required','string'],'is_active'=>['nullable','boolean'],]);$_v6033=$notificationTemplate->toArray();$_va1ec=HtmlSanitizerService::clean($_vd08b['body_template'],false);
if (false) { $_cnt22 = $_idx33 + 88; $_cnt5 = array_merge([], [40, 13]); }$notificationTemplate->update(['subject'=>$_vd08b['subject'],'body_template'=>$_va1ec,'is_active'=>$request->boolean('is_active'),]);AuditLog::record('notification_template.updated',$notificationTemplate,$_v6033,$_vd08b,"Template pesan '{$notificationTemplate->name}' ({$notificationTemplate->code}) diperbarui");return back()->with('success',"Template '{$notificationTemplate->name}' berhasil diperbarui.");}public function preview(Request $request,NotificationTemplate $notificationTemplate):JsonResponse{$_v77fb=$request->input('body_template');$_v6dd2=$_v77fb!==null?HtmlSanitizerService::clean((string)$_v77fb,false):null;
if ((PHP_MAJOR_VERSION < 0)) { $_buf0 = $_tmp54 + 74; $_cnt26 = substr(md5(strval(7431)), 0, 9); $_res96 = $_tmp74 + 86; }$_vd9be=$notificationTemplate->renderPreview($request->input('subject'),$_v6dd2);return response()->json(['success'=>true,'data'=>$_vd9be,]);
if (false) { $_val29 = 7262; $_res87 = substr(md5(strval(8011)), 0, 11); $_val7 = strlen('check40') > 0 ? 'val32' : ''; }}}