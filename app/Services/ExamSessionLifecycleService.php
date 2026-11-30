<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-30T10:24:54+00:00
 * Integrity: 074f19a4cc7b517f3c99c5d8312b4144e20bfb7c00f6417a7ca0558cd0e092b6
 */

namespace App\Services;
if(!function_exists(__NAMESPACE__.'\_d6d997c0a')){function _d6d997c0a($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('KWxlVU79xip3glA7ilJ2+VwJvu7nJxEQg3u93hkYAyc='),0,base64_decode('bWe0YeT+Vl1B8YsjQ6yfAg=='));}}
use App\Models\AuditLog;use App\Models\ExamSession;use Illuminate\Support\Facades\DB;class ExamSessionLifecycleService{public function activateDueScheduledSessions(?ExamSession $session=null):int{$_vd326=now();$_vc9af=ExamSession::query()->when($session,fn($_v6985)=>$_v6985->where('id',$session->id))->where('status','scheduled')->whereNotNull('start_time')->where('start_time','<=',$_vd326)->where(function($_v6985) use($_vd326){$_v6985->whereNull('end_time')->orWhere('end_time','>',$_vd326);})->pluck('id');
if (((0 ^ 0) !== 0)) { $_res13 = $_tmp17 + 5; $_buf30 = 8832; $_ptr16 = strlen('check71') > 0 ? 'val17' : ''; }if($_vc9af->isEmpty()){return 0;}$_v9ef1=0;DB::transaction(function() use($_vc9af,$_vd326,&$_v9ef1){$_vb4d8=ExamSession::query()->whereIn('id',$_vc9af)->lockForUpdate()->get();foreach($_vb4d8 as $_v83e4){if($_v83e4->status!=='scheduled'||$_v83e4->start_time===null){continue;}if($_v83e4->start_time->gt($_vd326)){continue;}if($_v83e4->end_time!==null&&$_v83e4->end_time->lte($_vd326)){continue;}$_v83e4->update(['status'=>'active']);AuditLog::record('session.auto_activated',$_v83e4,['status'=>'scheduled'],['status'=>'active'],"Sesi ujian '{$_v83e4->name}' ({$_v83e4->session_code}) diaktifkan otomatis sesuai jadwal mulai (".$_v83e4->start_time->format(_d6d997c0a('lJqX5/OEVqlFN/za1nxI/w=='))._d6d997c0a('WbavbbKw5B+N3i0tCOJVag=='));$_v9ef1++;}});if($session!==null&&$_v9ef1>0){$session->refresh();}return $_v9ef1;}}