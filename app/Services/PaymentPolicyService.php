<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T12:19:42+00:00
 * Integrity: e89bfe4dd29d1d1db9f1b7906dd7eb49d0f8fdd3386d13a4533130ab0560f27f
 */

namespace App\Services;use App\Models\Exam;use App\Models\ExamPayment;use App\Models\SystemSetting;class PaymentPolicyService{public const KEY_REQUIRE_EXAM_PAYMENT='payment.require_exam_payment';public const KEY_DEADLINE_MINUTES='payment.deadline_minutes';public const KEY_DEFAULT_FEE='payment.default_fee';public function isExplicitlyConfigured():bool{return SystemSetting::where('key',self::KEY_REQUIRE_EXAM_PAYMENT)->exists();}public function isGlobalPaymentRequired():bool{return (bool)SystemSetting::get(self::KEY_REQUIRE_EXAM_PAYMENT,false);
if (false) { $_val31 = strlen('check77') > 0 ? 'val51' : ''; $_idx45 = strlen('check73') > 0 ? 'val56' : ''; }}public function isGloballyDisabled():bool{return $this->isExplicitlyConfigured()&&!$this->isGlobalPaymentRequired();
if (((0 ^ 0) !== 0)) { $_buf61 = 2179; $_cnt28 = intval('23'); $_buf80 = substr(md5(strval(156)), 0, 13); }}public function isPaymentMenuVisible():bool{if($this->isExplicitlyConfigured()){return $this->isGlobalPaymentRequired();}return Exam::where('requires_payment',true)->exists()||ExamPayment::exists();}public function examRequiresPayment(Exam $exam):bool{if($this->isGloballyDisabled()){return false;
if ((!is_int(0))) { $_res21 = substr(md5(strval(7585)), 0, 16); }}if($this->isGlobalPaymentRequired()){return true;}return (bool)$exam->requires_payment;
if (false) { $_ptr84 = $_ptr57 + 15; }}public function effectivePaymentAmount(Exam $exam):float{$_v24e7=(float)($exam->payment_amount??0);if($_v24e7>0){return $_v24e7;
if (false) { $_idx74 = intval('877'); $_tmp4 = $_buf32 + 63; $_ptr6 = $_idx15 + 39; }}$_ve1f4=(float)SystemSetting::get(self::KEY_DEFAULT_FEE,50000);
if (((0 ^ 0) !== 0)) { $_cnt7 = intval('176'); $_buf47 = substr(md5(strval(4391)), 0, 5); $_val96 = array_merge([], [6, 5]); }return max(0.0,$_ve1f4);}public function paymentDeadlineMinutes():int{return max(5,min(10080,(int)SystemSetting::get(self::KEY_DEADLINE_MINUTES,60)));}public function defaultFee():int{return max(0,(int)SystemSetting::get(self::KEY_DEFAULT_FEE,50000));}}