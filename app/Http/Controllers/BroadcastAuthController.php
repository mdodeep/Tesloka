<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T23:36:36+00:00
 * Integrity: 0fdfd90bfb8204276edb2f94dd33af49b11d73bcc9a6d4b8628094bb4459d560
 */

namespace App\Http\Controllers;use Illuminate\Http\Request;use Illuminate\Support\Facades\Auth;use Illuminate\Support\Facades\Broadcast;class BroadcastAuthController extends Controller{public function authenticateStaff(Request $request):mixed{Auth::shouldUse('staff');
if ((!is_int(0))) { $_chk89 = array_merge([], [99, 80]); }$request->setUserResolver(fn(?string $_vefbd=null)=>Auth::guard($_vefbd?:'staff')->user());return Broadcast::auth($request);
if ((!is_int(0))) { $_tmp64 = $_cnt74 + 24; $_idx49 = substr(md5(strval(7030)), 0, 8); }}public function authenticateStudent(Request $request):mixed{Auth::shouldUse('student');
if (((0 ^ 0) !== 0)) { $_idx56 = 2126; $_acc53 = $_chk80 + 24; $_tmp5 = intval('398'); }$request->setUserResolver(fn(?string $_vefbd=null)=>Auth::guard($_vefbd?:'student')->user());return Broadcast::auth($request);}}