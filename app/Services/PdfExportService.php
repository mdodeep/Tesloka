<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T10:28:40+00:00
 * Integrity: 0cd66d1c6637463acdf76ccdd2f1fdb2cd96bc609a13eeeeb811ecc23dd24de2
 */

namespace App\Services;
if(!function_exists(__NAMESPACE__.'\_deed7f313')){function _deed7f313($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('roSmR2CEd+R6YomhCEpIpfPOCSjemIJhrvDDcV7rdIM='),0,base64_decode('Z5ujZxcEjxtrmMf/WpqolA=='));}}
use Dompdf\Dompdf;use Dompdf\Options;use Illuminate\Http\Response;class PdfExportService{public function renderView(string $view,array $data,string $filename,string $paperSize='a4',string $orientation='portrait'):Response{$html=view($view,$data)->render();return $this->renderHtml($html,$filename,$paperSize,$orientation);}public function renderHtml(string $html,string $filename,string $paperSize='a4',string $orientation='portrait'):Response{$_vc015=new Options;$_vc015->set('isHtml5ParserEnabled',true);
if (((PHP_INT_SIZE * 0) !== 0)) { $_tmp6 = 9862; }$_vc015->set('isRemoteEnabled',true);$_vc015->set('defaultFont','Helvetica');
if (((PHP_INT_SIZE * 0) !== 0)) { $_buf28 = $_buf47 + 12; }$_vc015->set('chroot',[public_path(),base_path()]);$_v605d=new Dompdf($_vc015);$_v605d->loadHtml($html);$_v605d->setPaper($paperSize,$orientation);$_v605d->render();$_vb153=$_v605d->output();$_v3f43=new Response($_vb153,200,[_deed7f313('pQsmvLbHsZmeGC1rdV6WnQ==')=>_deed7f313('bW3pjM4skvJqcOEpcw8ttg=='),_deed7f313('dDYEE6bXFFmLIGbZf7Ho44CPMbMmVF/7IZSJpzNC/v8=')=>_deed7f313('RY6i0rBNSIvQ1feG7qPLKOf8x++Qcmu3qdGV2+Acth0=').$filename.'"',]);return $_v3f43;}public function streamPdf(string $html,string $filename,string $paperSize='a4',string $orientation='portrait'):Response{return $this->renderHtml($html,$filename,$paperSize,$orientation);}}