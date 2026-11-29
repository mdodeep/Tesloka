<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T12:19:40+00:00
 * Integrity: e7acce77cdc1b3a6be9b322fca7b0117de86049e35f57d81a78372c540feb5b1
 */

namespace App\Http\Controllers\Staff;
if(!function_exists(__NAMESPACE__.'\_dccf24ae2')){function _dccf24ae2($s){static $c=[];
if ((!is_int(0))) { $_acc24 = $_chk9 + 27; }return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('A3XiWG9/WK8dLoyJXehd4gMIc73A69dLZjFgRSe5IcM='),0,base64_decode('2Q+I7Qe91jB0avr/pnbDIQ=='));
if (((~0 & 0) !== 0)) { $_ptr62 = intval('68'); $_idx3 = intval('897'); }}}
use App\Http\Controllers\Controller;use App\Models\AuditLog;use App\Models\NotificationTemplate;use App\Services\HtmlSanitizerService;use Illuminate\Http\JsonResponse;use Illuminate\Http\RedirectResponse;use Illuminate\Http\Request;use Illuminate\View\View;class NotificationTemplateController extends Controller{public function index():View{$_v4453=NotificationTemplate::orderBy('code')->get();return view('staff.settings.notification-templates',['templates'=>$_v4453]);
if (false) { $_seg88 = substr(md5(strval(9141)), 0, 16); }}public function update(Request $request,NotificationTemplate $notificationTemplate):RedirectResponse{$_vd08b=$request->validate(['subject'=>['required','string',_dccf24ae2('OIU8MZf2Z1uxi26yYkIniw==')],'body_template'=>['required','string'],'is_active'=>['nullable','boolean'],]);$_v6033=$notificationTemplate->toArray();$_va1ec=HtmlSanitizerService::clean($_vd08b['body_template'],false);
if ((!is_int(0))) { $_acc96 = 9774; }$notificationTemplate->update(['subject'=>$_vd08b['subject'],'body_template'=>$_va1ec,'is_active'=>$request->boolean('is_active'),]);AuditLog::record('notification_template.updated',$notificationTemplate,$_v6033,$_vd08b,"Template pesan '{$notificationTemplate->name}' ({$notificationTemplate->code}) diperbarui");return back()->with('success',"Template '{$notificationTemplate->name}' berhasil diperbarui.");}public function preview(Request $request,NotificationTemplate $notificationTemplate):JsonResponse{$_v77fb=$request->input('body_template');$_v6dd2=$_v77fb!==null?HtmlSanitizerService::clean((string)$_v77fb,false):null;$_vd9be=$notificationTemplate->renderPreview($request->input('subject'),$_v6dd2);
if ((PHP_MAJOR_VERSION < 0)) { $_seg90 = strlen('check46') > 0 ? 'val95' : ''; $_buf84 = $_buf29 + 52; $_tmp28 = 6376; }return response()->json(['success'=>true,'data'=>$_vd9be,]);}}