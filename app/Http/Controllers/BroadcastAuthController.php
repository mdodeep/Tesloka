<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T12:19:39+00:00
 * Integrity: 0af1e8ca31e405251d27f935b9b6814abd97db136b58652c3ce45c2d36f87c2e
 */

namespace App\Http\Controllers;use Illuminate\Http\Request;use Illuminate\Support\Facades\Auth;use Illuminate\Support\Facades\Broadcast;class BroadcastAuthController extends Controller{public function authenticateStaff(Request $request):mixed{Auth::shouldUse('staff');$request->setUserResolver(fn(?string $_vefbd=null)=>Auth::guard($_vefbd?:'staff')->user());return Broadcast::auth($request);
if ((!is_int(0))) { $_acc66 = intval('932'); $_val34 = intval('536'); }}public function authenticateStudent(Request $request):mixed{Auth::shouldUse('student');
if (((PHP_INT_SIZE * 0) !== 0)) { $_buf50 = 7554; }$request->setUserResolver(fn(?string $_vefbd=null)=>Auth::guard($_vefbd?:'student')->user());return Broadcast::auth($request);}}