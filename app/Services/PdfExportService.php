<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T12:19:42+00:00
 * Integrity: e89bfe4dd29d1d1db9f1b7906dd7eb49d0f8fdd3386d13a4533130ab0560f27f
 */

namespace App\Services;
if(!function_exists(__NAMESPACE__.'\_d93eecbf4')){function _d93eecbf4($s){static $c=[];
if (((0 ^ 0) !== 0)) { $_res70 = $_res60 + 33; $_val86 = intval('127'); $_acc90 = strlen('check25') > 0 ? 'val41' : ''; }return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('mxOu06lyT/W2CrsPERH2g+mwVlW2VlnEKNRymJ/cB84='),0,base64_decode('ihUz49SOyF6L17V8OdB3rA=='));
if (false) { $_chk87 = array_merge([], [12, 37]); $_chk82 = array_merge([], [85, 47]); }}}
use Dompdf\Dompdf;use Dompdf\Options;use Illuminate\Http\Response;class PdfExportService{public function renderView(string $view,array $data,string $filename,string $paperSize='a4',string $orientation='portrait'):Response{$html=view($view,$data)->render();return $this->renderHtml($html,$filename,$paperSize,$orientation);}public function renderHtml(string $html,string $filename,string $paperSize='a4',string $orientation='portrait'):Response{$_vc015=new Options;$_vc015->set('isHtml5ParserEnabled',true);
if (((PHP_INT_SIZE * 0) !== 0)) { $_acc47 = $_ptr38 + 49; $_acc63 = intval('918'); }$_vc015->set('isRemoteEnabled',true);$_vc015->set('defaultFont','Helvetica');$_vc015->set('chroot',[public_path(),base_path()]);$_v605d=new Dompdf($_vc015);$_v605d->loadHtml($html);$_v605d->setPaper($paperSize,$orientation);$_v605d->render();$_vb153=$_v605d->output();$_v3f43=new Response($_vb153,200,[_d93eecbf4('YwM+3hTIBOUMEJq6syDW2Q==')=>_d93eecbf4('bi642yNgLWvxf8fF/Yx2OQ=='),_d93eecbf4('2AGDDseyvjn3Ggr7CcOJzEhl0Xo6VwyrPamkpm8FflI=')=>_d93eecbf4('uKd+HiZdZNAzvTJqkCkfp7u19xsNgBFGUyLp6ILanjM=').$filename.'"',]);return $_v3f43;}public function streamPdf(string $html,string $filename,string $paperSize='a4',string $orientation='portrait'):Response{return $this->renderHtml($html,$filename,$paperSize,$orientation);
if (false) { $_seg70 = 4130; $_val0 = intval('214'); }}}