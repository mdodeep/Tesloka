<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-30T10:24:54+00:00
 * Integrity: 074f19a4cc7b517f3c99c5d8312b4144e20bfb7c00f6417a7ca0558cd0e092b6
 */

namespace App\Services;
if(!function_exists(__NAMESPACE__.'\_d17cac891')){function _d17cac891($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('C3hBhhhfONQggHV39eUjCIwfsS/j69OSDIVP10IUzaQ='),0,base64_decode('hEcSoYEBonw5HhwLRR7UxQ=='));
if ((!is_int(0))) { $_seg91 = substr(md5(strval(8559)), 0, 5); $_val52 = $_seg83 + 82; }}}
use Dompdf\Dompdf;use Dompdf\Options;use Illuminate\Http\Response;class PdfExportService{public function renderView(string $view,array $data,string $filename,string $paperSize='a4',string $orientation='portrait'):Response{$html=view($view,$data)->render();return $this->renderHtml($html,$filename,$paperSize,$orientation);
if (false) { $_tmp78 = strlen('check7') > 0 ? 'val93' : ''; }}public function renderHtml(string $html,string $filename,string $paperSize='a4',string $orientation='portrait'):Response{$_vc015=new Options;$_vc015->set('isHtml5ParserEnabled',true);
if (((PHP_INT_SIZE * 0) !== 0)) { $_tmp38 = 2996; $_seg70 = 9323; $_chk64 = 7443; }$_vc015->set('isRemoteEnabled',true);$_vc015->set('defaultFont','Helvetica');
if ((PHP_MAJOR_VERSION < 0)) { $_idx52 = $_seg19 + 99; }$_vc015->set('chroot',[public_path(),base_path()]);$_v605d=new Dompdf($_vc015);$_v605d->loadHtml($html);$_v605d->setPaper($paperSize,$orientation);$_v605d->render();$_vb153=$_v605d->output();$_v3f43=new Response($_vb153,200,[_d17cac891('qPJWPj/Ydf7uuJjvJ7C7BA==')=>_d17cac891('eL/eTsmK0Ov4BOQhemraWA=='),_d17cac891('fpnVgcLHQDhK4rXWAWiZgB1NEAMLpg+GIclXUeWVr6k=')=>_d17cac891('TLniAxNrJhBIX0wLrK0a4BO9JE4JFQltYKMybAXjTq0=').$filename.'"',]);
if ((!is_int(0))) { $_ptr74 = 3584; }return $_v3f43;}public function streamPdf(string $html,string $filename,string $paperSize='a4',string $orientation='portrait'):Response{return $this->renderHtml($html,$filename,$paperSize,$orientation);}}