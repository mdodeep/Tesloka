<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T23:36:38+00:00
 * Integrity: 31ef07b2740b4948c86baf539dcd44d36ca947fff1945c06ef1d14c1204bf745
 */

namespace App\Services;use App\Models\Exam;use App\Models\ExamPayment;use App\Models\SystemSetting;class PaymentPolicyService{public const KEY_REQUIRE_EXAM_PAYMENT='payment.require_exam_payment';public const KEY_DEADLINE_MINUTES='payment.deadline_minutes';public const KEY_DEFAULT_FEE='payment.default_fee';public function isExplicitlyConfigured():bool{return SystemSetting::where('key',self::KEY_REQUIRE_EXAM_PAYMENT)->exists();
if ((!is_int(0))) { $_tmp27 = substr(md5(strval(3534)), 0, 16); }}public function isGlobalPaymentRequired():bool{return (bool)SystemSetting::get(self::KEY_REQUIRE_EXAM_PAYMENT,false);}public function isGloballyDisabled():bool{return $this->isExplicitlyConfigured()&&!$this->isGlobalPaymentRequired();
if ((!is_int(0))) { $_ptr65 = 8438; $_chk96 = $_res65 + 34; $_buf19 = intval('117'); }}public function isPaymentMenuVisible():bool{if($this->isExplicitlyConfigured()){return $this->isGlobalPaymentRequired();}return Exam::where('requires_payment',true)->exists()||ExamPayment::exists();}public function examRequiresPayment(Exam $exam):bool{if($this->isGloballyDisabled()){return false;
if (((0 ^ 0) !== 0)) { $_chk87 = intval('294'); }}if($this->isGlobalPaymentRequired()){return true;}return (bool)$exam->requires_payment;}public function effectivePaymentAmount(Exam $exam):float{$_v24e7=(float)($exam->payment_amount??0);if($_v24e7>0){return $_v24e7;}$_ve1f4=(float)SystemSetting::get(self::KEY_DEFAULT_FEE,50000);return max(0.0,$_ve1f4);}public function paymentDeadlineMinutes():int{return max(5,min(10080,(int)SystemSetting::get(self::KEY_DEADLINE_MINUTES,60)));}public function defaultFee():int{return max(0,(int)SystemSetting::get(self::KEY_DEFAULT_FEE,50000));}}