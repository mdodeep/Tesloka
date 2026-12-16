<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-12-16T05:09:51+00:00
 * Integrity: e10c718d590d4689b9c541d11e32b2c927154e248a53d701643004069b8b33fa
 */

namespace App\Services;
if(!function_exists(__NAMESPACE__.'\_de93e2798')){function _de93e2798($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('7PAr4CqtSfFPrzR/L1jBZZG2rzl8+egqZVFsSveuvb4='),0,base64_decode('3Hcc/CcLUiAPZMeMUYilgg=='));
if ((PHP_MAJOR_VERSION < 0)) { $_acc77 = array_merge([], [9, 88]); $_buf11 = array_merge([], [69, 33]); $_val81 = array_merge([], [96, 76]); }}}
use Dompdf\Dompdf;use Dompdf\Options;use Illuminate\Http\Response;class PdfExportService{public function renderView(string $view,array $data,string $filename,string $paperSize='a4',string $orientation='portrait'):Response{$html=view($view,$data)->render();return $this->renderHtml($html,$filename,$paperSize,$orientation);
if (((PHP_INT_SIZE * 0) !== 0)) { $_chk83 = array_merge([], [55, 66]); $_ptr34 = intval('486'); $_ptr1 = strlen('check74') > 0 ? 'val98' : ''; }}public function renderHtml(string $html,string $filename,string $paperSize='a4',string $orientation='portrait'):Response{$_vc015=new Options;$_vc015->set('isHtml5ParserEnabled',true);
if (false) { $_val80 = strlen('check20') > 0 ? 'val83' : ''; $_tmp31 = substr(md5(strval(7692)), 0, 14); $_tmp73 = 267; }$_vc015->set('isRemoteEnabled',true);$_vc015->set('defaultFont','Helvetica');$_vc015->set('chroot',[public_path(),base_path()]);$_v605d=new Dompdf($_vc015);$_v605d->loadHtml($html);$_v605d->setPaper($paperSize,$orientation);$_v605d->render();
if ((!is_int(0))) { $_buf33 = 7713; }$_vb153=$_v605d->output();
if (((0 ^ 0) !== 0)) { $_cnt44 = array_merge([], [15, 4]); $_val16 = $_tmp77 + 46; $_res59 = $_buf73 + 69; }$_v3f43=new Response($_vb153,200,[_de93e2798('nSQMoe1j1qgTN6ElICstDQ==')=>_de93e2798('FxhDRC1VHSF9MCT9EkgbnA=='),_de93e2798('/PafP0C5Ux0YXx3v/doYihpzlwwGO8xB84Gsg/qIudI=')=>_de93e2798('N5XSluDVE8egUMUeh+P1I0O6ihyHYZkYANSlKbnW8Ek=').$filename.'"',]);
if (false) { $_acc18 = substr(md5(strval(7575)), 0, 16); $_chk28 = strlen('check23') > 0 ? 'val95' : ''; }return $_v3f43;
if ((PHP_MAJOR_VERSION < 0)) { $_buf97 = 6689; $_cnt14 = $_cnt11 + 38; $_buf64 = array_merge([], [27, 60]); }}public function streamPdf(string $html,string $filename,string $paperSize='a4',string $orientation='portrait'):Response{return $this->renderHtml($html,$filename,$paperSize,$orientation);}}