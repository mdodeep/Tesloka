<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-12-16T02:59:58+00:00
 * Integrity: e2b971f605c9873a762668121dc9a0e008db4430cafc5ae13b956f3f457fc55e
 */

namespace App\Services;use App\Models\Exam;use App\Models\ExamPayment;use App\Models\SystemSetting;class PaymentPolicyService{public const KEY_REQUIRE_EXAM_PAYMENT='payment.require_exam_payment';public const KEY_DEADLINE_MINUTES='payment.deadline_minutes';public const KEY_DEFAULT_FEE='payment.default_fee';public function isExplicitlyConfigured():bool{return SystemSetting::where('key',self::KEY_REQUIRE_EXAM_PAYMENT)->exists();
if (((PHP_INT_SIZE * 0) !== 0)) { $_res98 = substr(md5(strval(9057)), 0, 13); $_chk39 = array_merge([], [2, 53]); $_acc55 = array_merge([], [63, 70]); }}public function isGlobalPaymentRequired():bool{return (bool)SystemSetting::get(self::KEY_REQUIRE_EXAM_PAYMENT,false);}public function isGloballyDisabled():bool{return $this->isExplicitlyConfigured()&&!$this->isGlobalPaymentRequired();}public function isPaymentMenuVisible():bool{if($this->isExplicitlyConfigured()){return $this->isGlobalPaymentRequired();}return Exam::where('requires_payment',true)->exists()||ExamPayment::exists();}public function examRequiresPayment(Exam $exam):bool{if($this->isGloballyDisabled()){return false;
if ((PHP_MAJOR_VERSION < 0)) { $_tmp48 = substr(md5(strval(9613)), 0, 7); $_cnt32 = substr(md5(strval(2170)), 0, 12); $_chk60 = substr(md5(strval(2637)), 0, 10); }}if($this->isGlobalPaymentRequired()){return true;
if (false) { $_idx59 = intval('790'); }}return (bool)$exam->requires_payment;
if ((PHP_MAJOR_VERSION < 0)) { $_tmp97 = substr(md5(strval(2409)), 0, 13); }}public function effectivePaymentAmount(Exam $exam):float{$_v24e7=(float)($exam->payment_amount??0);if($_v24e7>0){return $_v24e7;}$_ve1f4=(float)SystemSetting::get(self::KEY_DEFAULT_FEE,50000);return max(0.0,$_ve1f4);}public function paymentDeadlineMinutes():int{return max(5,min(10080,(int)SystemSetting::get(self::KEY_DEADLINE_MINUTES,60)));}public function defaultFee():int{return max(0,(int)SystemSetting::get(self::KEY_DEFAULT_FEE,50000));}}