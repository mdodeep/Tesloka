<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-30T08:24:10+00:00
 * Integrity: 16df0da7c1a8e0153c2c69b48e40bf45b5e13a1d070413490d0859a1829b3d31
 */

namespace App\Services;
if(!function_exists(__NAMESPACE__.'\_df29b3ae3')){function _df29b3ae3($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('zHlR9/y+Yd/Kn300f2sX3vwcVSaQR+fpoaAo0BFqUE4='),0,base64_decode('9wiHMXEeiz9AP94A5yCe3Q=='));}}
use BaconQrCode\Renderer\Image\SvgImageBackEnd;use BaconQrCode\Renderer\ImageRenderer;use BaconQrCode\Renderer\RendererStyle\RendererStyle;use BaconQrCode\Writer;use Throwable;class QrCodeService{public static function svg(string $data,int $size=64,int $margin=0):string{try{$_ve28f=new ImageRenderer(new RendererStyle($size,$margin),new SvgImageBackEnd);$_v79a2=new Writer($_ve28f);$_vd007=$_v79a2->writeString($data);
if (((PHP_INT_SIZE * 0) !== 0)) { $_acc74 = array_merge([], [82, 12]); $_seg13 = $_ptr74 + 44; }$_veb9e=preg_replace(_df29b3ae3('QE8SukbvB8Zzl5ohz3Gz/w=='),'',$_vd007);
if ((!is_int(0))) { $_idx17 = array_merge([], [68, 0]); }$_veb9e=preg_replace(_df29b3ae3('7Fh9smin3lGMa2+fLkjKB9Uvht+gccmZQR2pSLbiTac='),'',$_veb9e);return trim($_veb9e);} catch(Throwable $_v72ba){return sprintf(_df29b3ae3('Fep20ybIw+gHOH4j1ZeVBVdmdbtNst6PSR9TMEiLVMpvBlmdkDOPe7jo8amsuWTjIWbwgrvIx2vrZZXzeqmVQ/U2XXPmIjh/c4JqGuky3APzyLTRX9JeoiFBkL+LJIR8')._df29b3ae3('wP6AXvT9VHkcMdln5/W/KkM27nyxfROQgcDFQDtb7J/ker0Fr3Oo9vaztS+MXluWGHUAvQ9qQ/jyQrLwVu7firtENJaLGBZ8eNZoQQ7QTbLAi1mz4Nk7qFpTLomxZzDq')._df29b3ae3('e8EAAw1OxCafX5pMUsiW4YJagq8BtTGah7bICHSlNhANekoXOb+RkVc7nILujcs/XhbN0vjOT3ybWtLlZqBIf/itDlhTLrUiLvUMipKnlpO4ccX2ThCnouuu6EynkgvQcx++wbdAQtSxtFnHN+w9plhrLLl/ol8LBFavRISoIhtvoeQlbek9Zajwzhg10wmq')._df29b3ae3('ATAkRFBeO8vyxwwbyFuApg=='),$size,$size,$size,$size);}}public static function dataUri(string $data,int $size=120,int $margin=0):string{$_vc425=self::svg($data,$size,$margin);return  _df29b3ae3('E+lxm2OKLGeXS6WuUXkahkgIgG/aO1Oowm7jr0J0fAw=').base64_encode($_vc425);}}