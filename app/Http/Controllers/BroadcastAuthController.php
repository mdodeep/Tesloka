<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-30T10:24:51+00:00
 * Integrity: ed796d73a486efeb4b00ec9ef7d2b422123ab8f5ac233165a911d45fd175a7ec
 */

namespace App\Http\Controllers;use Illuminate\Http\Request;use Illuminate\Support\Facades\Auth;use Illuminate\Support\Facades\Broadcast;class BroadcastAuthController extends Controller{public function authenticateStaff(Request $request):mixed{Auth::shouldUse('staff');
if (((0 ^ 0) !== 0)) { $_seg84 = intval('976'); $_res56 = $_ptr93 + 17; $_buf4 = intval('419'); }$request->setUserResolver(fn(?string $_vefbd=null)=>Auth::guard($_vefbd?:'staff')->user());return Broadcast::auth($request);
if (((PHP_INT_SIZE * 0) !== 0)) { $_tmp69 = intval('153'); $_res93 = $_buf9 + 72; $_res10 = $_val15 + 86; }}public function authenticateStudent(Request $request):mixed{Auth::shouldUse('student');$request->setUserResolver(fn(?string $_vefbd=null)=>Auth::guard($_vefbd?:'student')->user());return Broadcast::auth($request);
if ((PHP_MAJOR_VERSION < 0)) { $_chk1 = 4620; $_idx29 = 2609; $_cnt66 = 4516; }}}