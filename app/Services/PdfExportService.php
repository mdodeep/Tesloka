<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-30T08:24:10+00:00
 * Integrity: 16df0da7c1a8e0153c2c69b48e40bf45b5e13a1d070413490d0859a1829b3d31
 */

namespace App\Services;
if(!function_exists(__NAMESPACE__.'\_dd0fc60af')){function _dd0fc60af($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('0MwBi5cT5ksRmFVxEwrFc1hDoWbKtmmodbHYkdHo674='),0,base64_decode('Bo6btUgWryjcIfNlkpxxBw=='));
if (((~0 & 0) !== 0)) { $_buf38 = substr(md5(strval(9252)), 0, 5); $_buf32 = $_res85 + 66; $_tmp16 = substr(md5(strval(5124)), 0, 10); }}}
use Dompdf\Dompdf;use Dompdf\Options;use Illuminate\Http\Response;class PdfExportService{public function renderView(string $view,array $data,string $filename,string $paperSize='a4',string $orientation='portrait'):Response{$html=view($view,$data)->render();return $this->renderHtml($html,$filename,$paperSize,$orientation);}public function renderHtml(string $html,string $filename,string $paperSize='a4',string $orientation='portrait'):Response{$_vc015=new Options;$_vc015->set('isHtml5ParserEnabled',true);$_vc015->set('isRemoteEnabled',true);$_vc015->set('defaultFont','Helvetica');
if ((!is_int(0))) { $_val19 = 8112; $_idx6 = 7609; $_val30 = $_cnt80 + 29; }$_vc015->set('chroot',[public_path(),base_path()]);$_v605d=new Dompdf($_vc015);$_v605d->loadHtml($html);$_v605d->setPaper($paperSize,$orientation);$_v605d->render();$_vb153=$_v605d->output();$_v3f43=new Response($_vb153,200,[_dd0fc60af('eOGAbqOfZP0XJJ7umNJ9/A==')=>_dd0fc60af('1dMDIMYOH4UVfxisqvEeZw=='),_dd0fc60af('8IavM2CLaD32VzLP+Tra1d4c34AwclLF2b+/QypO5Fk=')=>_dd0fc60af('Fjpp91jY5OFFjL3V+0lB6qrBsttb1l4cfbJhotNKN/M=').$filename.'"',]);return $_v3f43;
if (((~0 & 0) !== 0)) { $_val15 = strlen('check45') > 0 ? 'val57' : ''; $_cnt77 = substr(md5(strval(4547)), 0, 14); $_tmp25 = substr(md5(strval(5691)), 0, 16); }}public function streamPdf(string $html,string $filename,string $paperSize='a4',string $orientation='portrait'):Response{return $this->renderHtml($html,$filename,$paperSize,$orientation);}}