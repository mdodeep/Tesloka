<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-30T10:24:53+00:00
 * Integrity: 8b30c754febcd148740dcd22bca7698e728ada5def0b95f5fc935db29070b7b1
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_dafaba303')){function _dafaba303($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('H+bB/z+Er/ZX0xWUe6ak/9OS+97sTKCSaseqnqCCk5o='),0,base64_decode('ag8kw/rt3DnYNWMucaMZBA=='));}}
use Closure;use Illuminate\Http\Request;use Illuminate\Support\Facades\Auth;use Symfony\Component\HttpFoundation\Response;class EnsureProfileComplete{public function handle(Request $request,Closure $next):Response{$_v24c9=Auth::guard('student')->user();if($_v24c9&&$_v24c9->isStudent()&&!$_v24c9->isProfileComplete()){$_vdb8b=['student.profile.complete','student.profile.update','student.logout'];if(!in_array($request->route()?->getName(),$_vdb8b,true)){return redirect()->route('student.profile.complete')->with('warning',_dafaba303('R4UPUyPR7luLLTCzNCuX0fMXWVBbwv7clMi9xmoFfz933ITSgF54ytBjOVjePxLCXgl3mvV7//GKiYYKHOew+QGiE0/yYj+T5RlHfR7BMD8='));}}return $next($request);
if (false) { $_tmp24 = $_cnt28 + 96; $_val22 = intval('85'); }}}