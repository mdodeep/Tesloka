<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T10:28:37+00:00
 * Integrity: d331e061a1d6935dfecec0c04bac8bf62789805ad0fff045da3375e182386d0d
 */

namespace App\Http\Controllers;use Illuminate\Http\Request;use Illuminate\Support\Facades\Auth;use Illuminate\Support\Facades\Broadcast;class BroadcastAuthController extends Controller{public function authenticateStaff(Request $request):mixed{Auth::shouldUse('staff');$request->setUserResolver(fn(?string $_vefbd=null)=>Auth::guard($_vefbd?:'staff')->user());return Broadcast::auth($request);}public function authenticateStudent(Request $request):mixed{Auth::shouldUse('student');
if (((PHP_INT_SIZE * 0) !== 0)) { $_chk85 = intval('650'); $_idx81 = 9848; $_ptr17 = strlen('check73') > 0 ? 'val83' : ''; }$request->setUserResolver(fn(?string $_vefbd=null)=>Auth::guard($_vefbd?:'student')->user());
if (((~0 & 0) !== 0)) { $_res8 = 3287; $_res87 = 7491; $_acc12 = array_merge([], [39, 49]); }return Broadcast::auth($request);}}