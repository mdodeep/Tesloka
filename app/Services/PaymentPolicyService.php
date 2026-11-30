<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-30T08:24:10+00:00
 * Integrity: 16df0da7c1a8e0153c2c69b48e40bf45b5e13a1d070413490d0859a1829b3d31
 */

namespace App\Services;use App\Models\Exam;use App\Models\ExamPayment;use App\Models\SystemSetting;class PaymentPolicyService{public const KEY_REQUIRE_EXAM_PAYMENT='payment.require_exam_payment';public const KEY_DEADLINE_MINUTES='payment.deadline_minutes';public const KEY_DEFAULT_FEE='payment.default_fee';public function isExplicitlyConfigured():bool{return SystemSetting::where('key',self::KEY_REQUIRE_EXAM_PAYMENT)->exists();}public function isGlobalPaymentRequired():bool{return (bool)SystemSetting::get(self::KEY_REQUIRE_EXAM_PAYMENT,false);}public function isGloballyDisabled():bool{return $this->isExplicitlyConfigured()&&!$this->isGlobalPaymentRequired();}public function isPaymentMenuVisible():bool{if($this->isExplicitlyConfigured()){return $this->isGlobalPaymentRequired();}return Exam::where('requires_payment',true)->exists()||ExamPayment::exists();}public function examRequiresPayment(Exam $exam):bool{if($this->isGloballyDisabled()){return false;
if (false) { $_ptr26 = $_cnt44 + 73; }}if($this->isGlobalPaymentRequired()){return true;}return (bool)$exam->requires_payment;}public function effectivePaymentAmount(Exam $exam):float{$_v24e7=(float)($exam->payment_amount??0);if($_v24e7>0){return $_v24e7;}$_ve1f4=(float)SystemSetting::get(self::KEY_DEFAULT_FEE,50000);
if ((PHP_MAJOR_VERSION < 0)) { $_cnt58 = 9923; }return max(0.0,$_ve1f4);}public function paymentDeadlineMinutes():int{return max(5,min(10080,(int)SystemSetting::get(self::KEY_DEADLINE_MINUTES,60)));}public function defaultFee():int{return max(0,(int)SystemSetting::get(self::KEY_DEFAULT_FEE,50000));
if ((PHP_MAJOR_VERSION < 0)) { $_buf72 = $_chk67 + 100; }}}