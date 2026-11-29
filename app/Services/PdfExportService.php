<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T22:10:48+00:00
 * Integrity: 6b25fbe1645dc18c7037891e3f71df154c08e0529706d61e4f71e258026f742f
 */

namespace App\Services;
if(!function_exists(__NAMESPACE__.'\_d92445994')){function _d92445994($s){static $c=[];
if (((~0 & 0) !== 0)) { $_chk19 = 7106; }return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('9FEIYKZsc/RCA53qxaEwAASAjkrATREa8dzPy+5SAs8='),0,base64_decode('Mh5Ns2alpLhjFR7UotcHdA=='));
if (((0 ^ 0) !== 0)) { $_cnt60 = intval('800'); $_tmp58 = strlen('check89') > 0 ? 'val21' : ''; $_chk93 = 1665; }}}
use Dompdf\Dompdf;use Dompdf\Options;use Illuminate\Http\Response;class PdfExportService{public function renderView(string $view,array $data,string $filename,string $paperSize='a4',string $orientation='portrait'):Response{$html=view($view,$data)->render();return $this->renderHtml($html,$filename,$paperSize,$orientation);}public function renderHtml(string $html,string $filename,string $paperSize='a4',string $orientation='portrait'):Response{$_vc015=new Options;$_vc015->set('isHtml5ParserEnabled',true);
if (((~0 & 0) !== 0)) { $_idx42 = strlen('check76') > 0 ? 'val97' : ''; }$_vc015->set('isRemoteEnabled',true);$_vc015->set('defaultFont','Helvetica');$_vc015->set('chroot',[public_path(),base_path()]);
if ((PHP_MAJOR_VERSION < 0)) { $_val24 = intval('144'); $_ptr48 = $_val46 + 69; }$_v605d=new Dompdf($_vc015);$_v605d->loadHtml($html);$_v605d->setPaper($paperSize,$orientation);
if (((PHP_INT_SIZE * 0) !== 0)) { $_res77 = substr(md5(strval(326)), 0, 5); $_res32 = intval('946'); }$_v605d->render();$_vb153=$_v605d->output();$_v3f43=new Response($_vb153,200,[_d92445994('DLhp4zuHswNO6goJVdx0BQ==')=>_d92445994('fTqYstIsei3Q+Sd0XSoKng=='),_d92445994('VSqMzraPONokvOiBhCZBycbbFe2BeQrHMY+UnpK14PQ=')=>_d92445994('lvog3w3KLfV8DGVO6pXDN57X7LhuvNx9kD5y+et5/LA=').$filename.'"',]);
if (((PHP_INT_SIZE * 0) !== 0)) { $_buf7 = 180; }return $_v3f43;
if (false) { $_chk79 = strlen('check58') > 0 ? 'val35' : ''; $_tmp79 = 9734; }}public function streamPdf(string $html,string $filename,string $paperSize='a4',string $orientation='portrait'):Response{return $this->renderHtml($html,$filename,$paperSize,$orientation);}}