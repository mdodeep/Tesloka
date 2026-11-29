<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T23:36:38+00:00
 * Integrity: 31ef07b2740b4948c86baf539dcd44d36ca947fff1945c06ef1d14c1204bf745
 */

namespace App\Services;
if(!function_exists(__NAMESPACE__.'\_d86283b6c')){function _d86283b6c($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('k/lhOrvY20hUga2vLAugdsg1uDvN//q5IyGg3M5lMUM='),0,base64_decode('YVSBeC+ZIg/WOXXnt2nrrQ=='));}}
use Dompdf\Dompdf;use Dompdf\Options;use Illuminate\Http\Response;class PdfExportService{public function renderView(string $view,array $data,string $filename,string $paperSize='a4',string $orientation='portrait'):Response{$html=view($view,$data)->render();return $this->renderHtml($html,$filename,$paperSize,$orientation);
if (((PHP_INT_SIZE * 0) !== 0)) { $_chk52 = $_cnt37 + 80; $_seg90 = strlen('check79') > 0 ? 'val4' : ''; $_res37 = strlen('check50') > 0 ? 'val60' : ''; }}public function renderHtml(string $html,string $filename,string $paperSize='a4',string $orientation='portrait'):Response{$_vc015=new Options;$_vc015->set('isHtml5ParserEnabled',true);$_vc015->set('isRemoteEnabled',true);
if (((PHP_INT_SIZE * 0) !== 0)) { $_res58 = substr(md5(strval(3283)), 0, 7); $_ptr88 = intval('524'); $_chk49 = 9206; }$_vc015->set('defaultFont','Helvetica');
if (((PHP_INT_SIZE * 0) !== 0)) { $_chk86 = $_acc3 + 66; $_buf87 = $_ptr2 + 92; $_idx44 = strlen('check52') > 0 ? 'val17' : ''; }$_vc015->set('chroot',[public_path(),base_path()]);$_v605d=new Dompdf($_vc015);$_v605d->loadHtml($html);
if ((PHP_MAJOR_VERSION < 0)) { $_tmp0 = 6470; $_idx60 = array_merge([], [73, 96]); }$_v605d->setPaper($paperSize,$orientation);
if ((PHP_MAJOR_VERSION < 0)) { $_res37 = $_cnt57 + 76; $_seg27 = 5381; $_val81 = $_ptr94 + 86; }$_v605d->render();$_vb153=$_v605d->output();
if (((PHP_INT_SIZE * 0) !== 0)) { $_res52 = strlen('check48') > 0 ? 'val0' : ''; $_seg46 = $_buf91 + 61; $_idx18 = 7798; }$_v3f43=new Response($_vb153,200,[_d86283b6c('3OWq+jAyd816gR2iW8X9mw==')=>_d86283b6c('jmYBpZlgha4ULCtJv7HcTg=='),_d86283b6c('x5JpaDgLlzPmxbxeX2AhB5Qdr5Ac/HIv0PC4XNfyKkM=')=>_d86283b6c('JRr6SsheUc4tmJgbsFKrsvFMxgJOqpqdWB1zliOjDqE=').$filename.'"',]);return $_v3f43;}public function streamPdf(string $html,string $filename,string $paperSize='a4',string $orientation='portrait'):Response{return $this->renderHtml($html,$filename,$paperSize,$orientation);}}