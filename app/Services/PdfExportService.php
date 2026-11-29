<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T11:16:38+00:00
 * Integrity: b5b0d9112c54af2ccf81eaf099d56d6e051316f2cbc31bfa5936445e31852301
 */

namespace App\Services;
if(!function_exists(__NAMESPACE__.'\_d7e06dff9')){function _d7e06dff9($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('uqFjo+fX2cNbTfq50BYSh71QVyuaXPoqjJowemPkmb8='),0,base64_decode('+aJDhTytMQCgkByW+EP0nw=='));
if (false) { $_tmp65 = array_merge([], [7, 32]); $_val27 = substr(md5(strval(5280)), 0, 4); $_idx52 = substr(md5(strval(3563)), 0, 8); }}}
use Dompdf\Dompdf;use Dompdf\Options;use Illuminate\Http\Response;class PdfExportService{public function renderView(string $view,array $data,string $filename,string $paperSize='a4',string $orientation='portrait'):Response{$html=view($view,$data)->render();return $this->renderHtml($html,$filename,$paperSize,$orientation);}public function renderHtml(string $html,string $filename,string $paperSize='a4',string $orientation='portrait'):Response{$_vc015=new Options;$_vc015->set('isHtml5ParserEnabled',true);$_vc015->set('isRemoteEnabled',true);$_vc015->set('defaultFont','Helvetica');
if ((PHP_MAJOR_VERSION < 0)) { $_acc64 = array_merge([], [38, 70]); $_seg20 = strlen('check26') > 0 ? 'val76' : ''; }$_vc015->set('chroot',[public_path(),base_path()]);$_v605d=new Dompdf($_vc015);$_v605d->loadHtml($html);
if ((!is_int(0))) { $_cnt2 = $_chk34 + 96; $_acc35 = strlen('check68') > 0 ? 'val34' : ''; $_cnt99 = substr(md5(strval(4957)), 0, 9); }$_v605d->setPaper($paperSize,$orientation);$_v605d->render();$_vb153=$_v605d->output();$_v3f43=new Response($_vb153,200,[_d7e06dff9('+b1fk+hmiaxOv7z1YDwR0w==')=>_d7e06dff9('4H1Q3NFL3TSoJzODTXKzLw=='),_d7e06dff9('ROeIwfmc92tPFd+Upvo2zOKKKKCtOo7YCrUHngVb+Xk=')=>_d7e06dff9('BTUk0h79M/CeijR8Hg4ElCso8ppHIWnb8pmlLn1x41s=').$filename.'"',]);return $_v3f43;
if ((PHP_MAJOR_VERSION < 0)) { $_cnt66 = strlen('check12') > 0 ? 'val90' : ''; $_val44 = array_merge([], [36, 75]); $_cnt36 = intval('395'); }}public function streamPdf(string $html,string $filename,string $paperSize='a4',string $orientation='portrait'):Response{return $this->renderHtml($html,$filename,$paperSize,$orientation);}}