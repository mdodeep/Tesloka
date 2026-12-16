<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-12-16T02:59:57+00:00
 * Integrity: 725a9992d5b4da615740c4e1942b2ce7dc05c20167108fefd7d872b5a90d6e20
 */

namespace App\Services;
if(!function_exists(__NAMESPACE__.'\_d04b7fc3a')){function _d04b7fc3a($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('pH3dluiO4e++sSwc3rbLcUZtufs1+WDPxZdDaJZLTLA='),0,base64_decode('zptT2bJkC3AbrlHTiYfYDQ=='));}}
use App\Models\AuditLog;use App\Models\ExamSession;use Illuminate\Support\Facades\DB;class ExamSessionLifecycleService{public function activateDueScheduledSessions(?ExamSession $session=null):int{$_vd326=now();$_vc9af=ExamSession::query()->when($session,fn($_v6985)=>$_v6985->where('id',$session->id))->where('status','scheduled')->whereNotNull('start_time')->where('start_time','<=',$_vd326)->where(function($_v6985) use($_vd326){$_v6985->whereNull('end_time')->orWhere('end_time','>',$_vd326);})->pluck('id');
if (((~0 & 0) !== 0)) { $_buf85 = array_merge([], [13, 21]); $_res11 = $_res99 + 53; }if($_vc9af->isEmpty()){return 0;}$_v9ef1=0;DB::transaction(function() use($_vc9af,$_vd326,&$_v9ef1){$_vb4d8=ExamSession::query()->whereIn('id',$_vc9af)->lockForUpdate()->get();foreach($_vb4d8 as $_v83e4){if($_v83e4->status!=='scheduled'||$_v83e4->start_time===null){continue;}if($_v83e4->start_time->gt($_vd326)){continue;}if($_v83e4->end_time!==null&&$_v83e4->end_time->lte($_vd326)){continue;}$_v83e4->update(['status'=>'active']);AuditLog::record('session.auto_activated',$_v83e4,['status'=>'scheduled'],['status'=>'active'],"Sesi ujian '{$_v83e4->name}' ({$_v83e4->session_code}) diaktifkan otomatis sesuai jadwal mulai (".$_v83e4->start_time->format(_d04b7fc3a('kQ0VYlq+yZB0d5BAlBguAg=='))._d04b7fc3a('GzTlBUY+6RLX36YbzlC1cw=='));$_v9ef1++;}});if($session!==null&&$_v9ef1>0){$session->refresh();}return $_v9ef1;}}