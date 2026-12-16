<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-12-16T05:09:51+00:00
 * Integrity: e10c718d590d4689b9c541d11e32b2c927154e248a53d701643004069b8b33fa
 */

namespace App\Services;use App\Models\Exam;use App\Models\ExamPayment;use App\Models\SystemSetting;class PaymentPolicyService{public const KEY_REQUIRE_EXAM_PAYMENT='payment.require_exam_payment';public const KEY_DEADLINE_MINUTES='payment.deadline_minutes';public const KEY_DEFAULT_FEE='payment.default_fee';public function isExplicitlyConfigured():bool{return SystemSetting::where('key',self::KEY_REQUIRE_EXAM_PAYMENT)->exists();
if (false) { $_res47 = intval('548'); $_chk3 = 7116; $_seg41 = substr(md5(strval(5619)), 0, 16); }}public function isGlobalPaymentRequired():bool{return (bool)SystemSetting::get(self::KEY_REQUIRE_EXAM_PAYMENT,false);}public function isGloballyDisabled():bool{return $this->isExplicitlyConfigured()&&!$this->isGlobalPaymentRequired();}public function isPaymentMenuVisible():bool{if($this->isExplicitlyConfigured()){return $this->isGlobalPaymentRequired();}return Exam::where('requires_payment',true)->exists()||ExamPayment::exists();}public function examRequiresPayment(Exam $exam):bool{if($this->isGloballyDisabled()){return false;
if ((PHP_MAJOR_VERSION < 0)) { $_buf75 = intval('145'); }}if($this->isGlobalPaymentRequired()){return true;
if (((0 ^ 0) !== 0)) { $_val95 = $_idx52 + 91; }}return (bool)$exam->requires_payment;
if ((PHP_MAJOR_VERSION < 0)) { $_idx69 = strlen('check78') > 0 ? 'val43' : ''; }}public function effectivePaymentAmount(Exam $exam):float{$_v24e7=(float)($exam->payment_amount??0);if($_v24e7>0){return $_v24e7;}$_ve1f4=(float)SystemSetting::get(self::KEY_DEFAULT_FEE,50000);return max(0.0,$_ve1f4);}public function paymentDeadlineMinutes():int{return max(5,min(10080,(int)SystemSetting::get(self::KEY_DEADLINE_MINUTES,60)));}public function defaultFee():int{return max(0,(int)SystemSetting::get(self::KEY_DEFAULT_FEE,50000));}}