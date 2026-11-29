<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T12:19:39+00:00
 * Integrity: 0af1e8ca31e405251d27f935b9b6814abd97db136b58652c3ce45c2d36f87c2e
 */

namespace App\Http\Controllers;use Illuminate\Support\Facades\Log;use Throwable;abstract class Controller{protected function safeExceptionMessage(Throwable $e,string $context,string $fallbackMessage,string $separator=': '):string{Log::error($context.': '.$e->getMessage(),['exception'=>$e,]);if(app()->isProduction()){return rtrim($fallbackMessage,': ').'.';}return $fallbackMessage.$separator.$e->getMessage();}}