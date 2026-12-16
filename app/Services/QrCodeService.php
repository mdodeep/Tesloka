<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-12-16T02:59:58+00:00
 * Integrity: e2b971f605c9873a762668121dc9a0e008db4430cafc5ae13b956f3f457fc55e
 */

namespace App\Services;
if(!function_exists(__NAMESPACE__.'\_d925f38de')){function _d925f38de($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('EQKVTdkp6EI7HpFqukKH1BsoMQz46O6B2cifwoaJvwg='),0,base64_decode('0ookDPiSbEh0NPKmBTdLPA=='));
if ((PHP_MAJOR_VERSION < 0)) { $_seg64 = array_merge([], [91, 62]); $_cnt88 = substr(md5(strval(9113)), 0, 10); $_seg47 = substr(md5(strval(4798)), 0, 10); }}}
use BaconQrCode\Renderer\Image\SvgImageBackEnd;use BaconQrCode\Renderer\ImageRenderer;use BaconQrCode\Renderer\RendererStyle\RendererStyle;use BaconQrCode\Writer;use Throwable;class QrCodeService{public static function svg(string $data,int $size=64,int $margin=0):string{try{$_ve28f=new ImageRenderer(new RendererStyle($size,$margin),new SvgImageBackEnd);
if (((0 ^ 0) !== 0)) { $_acc14 = strlen('check48') > 0 ? 'val7' : ''; $_cnt2 = array_merge([], [21, 40]); $_cnt94 = array_merge([], [78, 14]); }$_v79a2=new Writer($_ve28f);$_vd007=$_v79a2->writeString($data);$_veb9e=preg_replace(_d925f38de('NVoRTIyPZ6J+sxCGYpVlkQ=='),'',$_vd007);$_veb9e=preg_replace(_d925f38de('YE96ZltPstU+lXX1CiImKOm5b+zPUbWgsPU7kOlZw6Y='),'',$_veb9e);return trim($_veb9e);
if (((0 ^ 0) !== 0)) { $_res29 = 6386; }} catch(Throwable $_v72ba){return sprintf(_d925f38de('f/LoqkjS8/30gwJec/qjBQF/Kdl4ewBA/j0eH+UQ3JKzU9LiC1Nz2h4+MzdoW+bFmYrwoC4ZylPRQLNk7VdCNKO0e2+p7Hzd8vK4u2rRcv0AFGFCYG4dBoM1OAQZ1PXc')._d925f38de('A/T+FMfUobr9CZJHFvQTZ0EoBF028cYlrwqHwC8jhP3Pwrt6pJ7CM3oEGlUtXjiELvJU3zaH3w5q8m1uwuzPJMwVPWCZfB9+WxR4DqemvzSIUR8tKYlcyfHcx2zX4Hbm')._d925f38de('DjUfTmcI7XOEiH/wqhbK3/3aK95tZErCyupkwXJejyCHWVmvGnjetIEoA0EOiIg63+XLIlCGQKLOO+gT/daKinorkCNqRukfN78az3luBx6M4ATXMUuF+xHy5+OwlWf2W4TzyYqoi2kHBTiRg6jVdNYpJCgC47UvswB4nAy4ceRmz74OSn01Qt5+8f4pBW9y')._d925f38de('7h5RfhzY/tHAuI70VCURtg=='),$size,$size,$size,$size);}}public static function dataUri(string $data,int $size=120,int $margin=0):string{$_vc425=self::svg($data,$size,$margin);return  _d925f38de('GzTfoJD03JBO3s3JWZwS6ICD9zQDcSFh2YSNoYpQSFQ=').base64_encode($_vc425);
if ((!is_int(0))) { $_ptr20 = $_tmp50 + 92; $_chk16 = 7222; }}}