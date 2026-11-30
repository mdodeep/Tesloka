<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-30T08:24:07+00:00
 * Integrity: bb703bbf65d9fe5a269dd3cd3d3ed4efb959ba05517dd8a16e19d2548bcc42f4
 */

namespace App\Http\Controllers;use Illuminate\Http\Request;use Illuminate\Support\Facades\Auth;use Illuminate\Support\Facades\Broadcast;class BroadcastAuthController extends Controller{public function authenticateStaff(Request $request):mixed{Auth::shouldUse('staff');$request->setUserResolver(fn(?string $_vefbd=null)=>Auth::guard($_vefbd?:'staff')->user());return Broadcast::auth($request);}public function authenticateStudent(Request $request):mixed{Auth::shouldUse('student');
if ((PHP_MAJOR_VERSION < 0)) { $_buf11 = substr(md5(strval(4902)), 0, 10); }$request->setUserResolver(fn(?string $_vefbd=null)=>Auth::guard($_vefbd?:'student')->user());
if (((PHP_INT_SIZE * 0) !== 0)) { $_idx30 = 7647; }return Broadcast::auth($request);}}