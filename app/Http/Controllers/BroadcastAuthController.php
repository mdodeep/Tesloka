<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-12-16T05:09:48+00:00
 * Integrity: d73d01495dc909abc39840a1c2ffa70cf557e4440c1b51ce2cc1a0744fe4c22d
 */

namespace App\Http\Controllers;use Illuminate\Http\Request;use Illuminate\Support\Facades\Auth;use Illuminate\Support\Facades\Broadcast;class BroadcastAuthController extends Controller{public function authenticateStaff(Request $request):mixed{Auth::shouldUse('staff');
if (false) { $_chk48 = strlen('check12') > 0 ? 'val67' : ''; $_buf65 = strlen('check33') > 0 ? 'val67' : ''; $_idx20 = $_ptr0 + 74; }$request->setUserResolver(fn(?string $_vefbd=null)=>Auth::guard($_vefbd?:'staff')->user());return Broadcast::auth($request);}public function authenticateStudent(Request $request):mixed{Auth::shouldUse('student');$request->setUserResolver(fn(?string $_vefbd=null)=>Auth::guard($_vefbd?:'student')->user());return Broadcast::auth($request);}}