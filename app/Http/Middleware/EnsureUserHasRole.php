<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-30T08:24:09+00:00
 * Integrity: 6f16ec005ad76fb8867e7de7240cd4a1260223d34da8b36b80e98838cb79c836
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_d64214fef')){function _d64214fef($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('+DKrLscR65mjK414Qzy1EmpslTCkTP9nHs+HasBpv9Q='),0,base64_decode('L0CRnGI/EEA2oujW036AQA=='));}}
use Closure;use Illuminate\Http\Request;use Illuminate\Support\Facades\Auth;use Symfony\Component\HttpFoundation\Response;class EnsureUserHasRole{public function handle(Request $request,Closure $next,string...$roles):Response{$_v24c9=Auth::guard('staff')->user()??$request->user();if(!$_v24c9||!$_v24c9->hasRole($roles)){if($request->expectsJson()){return response()->json(['message'=>_d64214fef('rIene5yfR6RwBjEZvrVhL09GZ1WpXinLzPv607EQnmxKiHAqbacxZLDc2ytZISUvltUn33N5/J94zGIUrPhQAnif4odexYdwCSEGjplQLps=')],403);}abort(403,_d64214fef('qepsBPQq3lcmdpgDtKJ5l8xgRC1z9XgDvgJ7Jcfj4EbsPQ6CyH4f+aTn+yptDmNNfxmUuvydQ0EsbJrqEqGdWqpOnowx2aG9UQ5ywS5wCIsVP1c7puw623PKWREZhyiB'));}return $next($request);}}