<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-12-16T05:09:50+00:00
 * Integrity: 5f7295f364e9a4e51745674dd47d4350ceee1645ee7db3cfcdb58d414a028bc8
 */

namespace App\Http\Middleware;
if(!function_exists(__NAMESPACE__.'\_d41955709')){function _d41955709($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('IjYNerswCYU6Vh4yunfmDU2Hhtlt0tO8i9eE0bwe2P0='),0,base64_decode('IBwCsHwyXjClusLLnFXT1Q=='));}}
use Closure;use Illuminate\Http\Request;use Illuminate\Support\Facades\Auth;use Symfony\Component\HttpFoundation\Response;class EnsureUserHasPermission{public function handle(Request $request,Closure $next,string...$permissions):Response{$_v24c9=Auth::guard('staff')->user()??Auth::guard('student')->user()??$request->user();if(!$_v24c9){if($request->expectsJson()){return response()->json(['message'=>_d41955709('I5Pf3h9MOZfZ0fI0oGeJy2NApyYOC/I9ZLCszyrSwzE=')],401);}abort(401,_d41955709('I5Pf3h9MOZfZ0fI0oGeJy2NApyYOC/I9ZLCszyrSwzE='));}if(empty($permissions)||$_v24c9->hasAnyPermission($permissions)){return $next($request);}if($request->expectsJson()){return response()->json(['message'=>_d41955709('6dvFeMBG7vazKFcgJ+bLo8oWuC7K/loz2UEaa65860bi7g8wynAhjDP+eQ9+BBz1FjI/nvqfWQaE4ZNwH1/DfA=='),'required_permissions'=>$permissions,],403);}abort(403,_d41955709('6dvFeMBG7vazKFcgJ+bLo+J6Gl+jq+4eZqc0DXZmHtHjjeVFZZNEqDAk+NT6nb3jiWga7fe0bzJynUIUIyYw77dMkMprFMjAVO42JGLH+WM='));}}