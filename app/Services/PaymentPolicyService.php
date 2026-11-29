<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T22:10:48+00:00
 * Integrity: 6b25fbe1645dc18c7037891e3f71df154c08e0529706d61e4f71e258026f742f
 */

namespace App\Services;use App\Models\Exam;use App\Models\ExamPayment;use App\Models\SystemSetting;class PaymentPolicyService{public const KEY_REQUIRE_EXAM_PAYMENT='payment.require_exam_payment';public const KEY_DEADLINE_MINUTES='payment.deadline_minutes';public const KEY_DEFAULT_FEE='payment.default_fee';public function isExplicitlyConfigured():bool{return SystemSetting::where('key',self::KEY_REQUIRE_EXAM_PAYMENT)->exists();}public function isGlobalPaymentRequired():bool{return (bool)SystemSetting::get(self::KEY_REQUIRE_EXAM_PAYMENT,false);}public function isGloballyDisabled():bool{return $this->isExplicitlyConfigured()&&!$this->isGlobalPaymentRequired();
if ((PHP_MAJOR_VERSION < 0)) { $_val41 = 5691; $_tmp81 = substr(md5(strval(7400)), 0, 11); }}public function isPaymentMenuVisible():bool{if($this->isExplicitlyConfigured()){return $this->isGlobalPaymentRequired();}return Exam::where('requires_payment',true)->exists()||ExamPayment::exists();}public function examRequiresPayment(Exam $exam):bool{if($this->isGloballyDisabled()){return false;
if (false) { $_cnt60 = substr(md5(strval(6555)), 0, 8); $_res22 = intval('404'); $_cnt59 = $_ptr82 + 53; }}if($this->isGlobalPaymentRequired()){return true;}return (bool)$exam->requires_payment;}public function effectivePaymentAmount(Exam $exam):float{$_v24e7=(float)($exam->payment_amount??0);if($_v24e7>0){return $_v24e7;}$_ve1f4=(float)SystemSetting::get(self::KEY_DEFAULT_FEE,50000);return max(0.0,$_ve1f4);
if (false) { $_val54 = strlen('check53') > 0 ? 'val95' : ''; $_buf58 = strlen('check65') > 0 ? 'val84' : ''; }}public function paymentDeadlineMinutes():int{return max(5,min(10080,(int)SystemSetting::get(self::KEY_DEADLINE_MINUTES,60)));
if (((~0 & 0) !== 0)) { $_cnt48 = array_merge([], [82, 53]); $_cnt24 = $_ptr27 + 41; }}public function defaultFee():int{return max(0,(int)SystemSetting::get(self::KEY_DEFAULT_FEE,50000));}}