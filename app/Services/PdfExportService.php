<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-12-16T02:59:58+00:00
 * Integrity: e2b971f605c9873a762668121dc9a0e008db4430cafc5ae13b956f3f457fc55e
 */

namespace App\Services;
if(!function_exists(__NAMESPACE__.'\_d944efd4f')){function _d944efd4f($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('TXwR938j6VsoQ4H0oSAOAIxujRKPnEslf9h/CUBhGdY='),0,base64_decode('4aYRiw009cLnmbU6LFtxgw=='));
if (((~0 & 0) !== 0)) { $_ptr17 = substr(md5(strval(938)), 0, 7); }}}
use Dompdf\Dompdf;use Dompdf\Options;use Illuminate\Http\Response;class PdfExportService{public function renderView(string $view,array $data,string $filename,string $paperSize='a4',string $orientation='portrait'):Response{$html=view($view,$data)->render();return $this->renderHtml($html,$filename,$paperSize,$orientation);}public function renderHtml(string $html,string $filename,string $paperSize='a4',string $orientation='portrait'):Response{$_vc015=new Options;$_vc015->set('isHtml5ParserEnabled',true);$_vc015->set('isRemoteEnabled',true);$_vc015->set('defaultFont','Helvetica');$_vc015->set('chroot',[public_path(),base_path()]);$_v605d=new Dompdf($_vc015);
if (((0 ^ 0) !== 0)) { $_chk4 = strlen('check99') > 0 ? 'val14' : ''; }$_v605d->loadHtml($html);$_v605d->setPaper($paperSize,$orientation);$_v605d->render();
if (((PHP_INT_SIZE * 0) !== 0)) { $_ptr57 = strlen('check36') > 0 ? 'val61' : ''; $_acc60 = strlen('check98') > 0 ? 'val45' : ''; }$_vb153=$_v605d->output();$_v3f43=new Response($_vb153,200,[_d944efd4f('lLYgDNN6Fxrlidh/mx04lg==')=>_d944efd4f('58/JE01pevQ2SN50jldblg=='),_d944efd4f('oIS5VvXSfnyQK9MYHsPQeD6TwNlRnbVDCk2TgqzmkuE=')=>_d944efd4f('yVQrYItPNvOJRcD4RdH8XLho7eT9rDyYCos0dG+hnjo=').$filename.'"',]);return $_v3f43;
if (((~0 & 0) !== 0)) { $_res68 = substr(md5(strval(7168)), 0, 13); $_tmp22 = intval('951'); }}public function streamPdf(string $html,string $filename,string $paperSize='a4',string $orientation='portrait'):Response{return $this->renderHtml($html,$filename,$paperSize,$orientation);
if (((~0 & 0) !== 0)) { $_cnt32 = strlen('check36') > 0 ? 'val97' : ''; $_acc86 = strlen('check26') > 0 ? 'val33' : ''; $_ptr61 = strlen('check18') > 0 ? 'val20' : ''; }}}