<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T10:28:39+00:00
 * Integrity: 2bdcae5b84b2c939cd66fa665112a00dfab4cc0e27d93e5324e38f988d911a17
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_dde4ff05e')){function _dde4ff05e($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('aMB2lk2VhNPVk2mTCG7InbOz06RFdCjGfcja1IBjVA4='),0,base64_decode('ucW6PNK1qTUUzS0XXFlDFA=='));}}
use Closure;use Illuminate\Http\Request;use Illuminate\Support\Facades\Auth;use Symfony\Component\HttpFoundation\Response;class EnsureUserHasRole{public function handle(Request $request,Closure $next,string...$roles):Response{$_v24c9=Auth::guard('staff')->user()??$request->user();if(!$_v24c9||!$_v24c9->hasRole($roles)){if($request->expectsJson()){return response()->json(['message'=>_dde4ff05e('Evfm8q8+IwZIp51w/MOnocx8D3s/xeGKM1Johw/ZoCvyUHU8x9iMbK1KfaoOlDIcX9zAbJa2/rCBjb1ISkmSXI0uEg5La86vFXYjSOYmaOo=')],403);}abort(403,_dde4ff05e('FzoAglvuoVQlJU0rdT92H0rg0NDHmiuI402MC1LoG1/l0VV/ASwA+B20ULU1PaDcj9H8Zcpvbsje/oe0yx6xSPA+78YoV5m96AkxJzXl/JemFvtvW3PCNNYNDgaUmlXm'));}return $next($request);}}