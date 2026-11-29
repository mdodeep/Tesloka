<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T11:16:37+00:00
 * Integrity: 52d18b8c384736b79ae69c1ff3856a8d206811d2fe249e935346edae1e449342
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_d8b71355a')){function _d8b71355a($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('DPp9NRj423GsWCzYihHY09JGWRpRjQrdW1eY6Wp2w6A='),0,base64_decode('m9/k/KPIZ1r2Uwykfp8JOA=='));}}
use Closure;use Illuminate\Http\Request;use Illuminate\Support\Facades\Auth;use Symfony\Component\HttpFoundation\Response;class EnsureProfileComplete{public function handle(Request $request,Closure $next):Response{$_v24c9=Auth::guard('student')->user();if($_v24c9&&$_v24c9->isStudent()&&!$_v24c9->isProfileComplete()){$_vdb8b=['student.profile.complete','student.profile.update','student.logout'];if(!in_array($request->route()?->getName(),$_vdb8b,true)){return redirect()->route('student.profile.complete')->with('warning',_d8b71355a('e+nJLAQVGn52vpMDUdhiHBrjWQkletmws6Aank8gzRd420NfgcNKtopIhRCuz77/0oq4IGS53Q0FopaD1sMc6ALL6y7VBflx3Fj+gWQ3Gos='));}}return $next($request);}}