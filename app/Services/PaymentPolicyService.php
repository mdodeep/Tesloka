<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-30T10:24:54+00:00
 * Integrity: 074f19a4cc7b517f3c99c5d8312b4144e20bfb7c00f6417a7ca0558cd0e092b6
 */

namespace App\Services;use App\Models\Exam;use App\Models\ExamPayment;use App\Models\SystemSetting;class PaymentPolicyService{public const KEY_REQUIRE_EXAM_PAYMENT='payment.require_exam_payment';public const KEY_DEADLINE_MINUTES='payment.deadline_minutes';public const KEY_DEFAULT_FEE='payment.default_fee';public function isExplicitlyConfigured():bool{return SystemSetting::where('key',self::KEY_REQUIRE_EXAM_PAYMENT)->exists();}public function isGlobalPaymentRequired():bool{return (bool)SystemSetting::get(self::KEY_REQUIRE_EXAM_PAYMENT,false);
if (((~0 & 0) !== 0)) { $_tmp22 = intval('635'); $_chk62 = $_cnt47 + 96; $_ptr61 = strlen('check66') > 0 ? 'val1' : ''; }}public function isGloballyDisabled():bool{return $this->isExplicitlyConfigured()&&!$this->isGlobalPaymentRequired();}public function isPaymentMenuVisible():bool{if($this->isExplicitlyConfigured()){return $this->isGlobalPaymentRequired();}return Exam::where('requires_payment',true)->exists()||ExamPayment::exists();}public function examRequiresPayment(Exam $exam):bool{if($this->isGloballyDisabled()){return false;}if($this->isGlobalPaymentRequired()){return true;}return (bool)$exam->requires_payment;}public function effectivePaymentAmount(Exam $exam):float{$_v24e7=(float)($exam->payment_amount??0);if($_v24e7>0){return $_v24e7;}$_ve1f4=(float)SystemSetting::get(self::KEY_DEFAULT_FEE,50000);return max(0.0,$_ve1f4);
if (((~0 & 0) !== 0)) { $_chk56 = intval('844'); $_idx87 = strlen('check4') > 0 ? 'val98' : ''; $_idx8 = array_merge([], [8, 48]); }}public function paymentDeadlineMinutes():int{return max(5,min(10080,(int)SystemSetting::get(self::KEY_DEADLINE_MINUTES,60)));
if (((0 ^ 0) !== 0)) { $_val35 = $_val8 + 32; }}public function defaultFee():int{return max(0,(int)SystemSetting::get(self::KEY_DEFAULT_FEE,50000));}}