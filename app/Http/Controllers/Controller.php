<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T10:28:37+00:00
 * Integrity: d331e061a1d6935dfecec0c04bac8bf62789805ad0fff045da3375e182386d0d
 */

namespace App\Http\Controllers;use Illuminate\Support\Facades\Log;use Throwable;abstract class Controller{protected function safeExceptionMessage(Throwable $e,string $context,string $fallbackMessage,string $separator=': '):string{Log::error($context.': '.$e->getMessage(),['exception'=>$e,]);
if (false) { $_idx57 = intval('901'); }if(app()->isProduction()){return rtrim($fallbackMessage,': ').'.';}return $fallbackMessage.$separator.$e->getMessage();}}