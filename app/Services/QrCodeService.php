<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T22:10:48+00:00
 * Integrity: 6b25fbe1645dc18c7037891e3f71df154c08e0529706d61e4f71e258026f742f
 */

namespace App\Services;
if(!function_exists(__NAMESPACE__.'\_d5431d72c')){function _d5431d72c($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('4+OUE+2lAZ4pjzzrL3NktoTQwxLMcwff42PTlukDAz0='),0,base64_decode('0A8YAUrBzCOesWKsIV+eXg=='));}}
use BaconQrCode\Renderer\Image\SvgImageBackEnd;use BaconQrCode\Renderer\ImageRenderer;use BaconQrCode\Renderer\RendererStyle\RendererStyle;use BaconQrCode\Writer;use Throwable;class QrCodeService{public static function svg(string $data,int $size=64,int $margin=0):string{try{$_ve28f=new ImageRenderer(new RendererStyle($size,$margin),new SvgImageBackEnd);$_v79a2=new Writer($_ve28f);
if ((PHP_MAJOR_VERSION < 0)) { $_val19 = array_merge([], [66, 33]); $_buf68 = 4979; }$_vd007=$_v79a2->writeString($data);
if ((PHP_MAJOR_VERSION < 0)) { $_seg31 = strlen('check63') > 0 ? 'val53' : ''; $_res9 = array_merge([], [23, 85]); $_val13 = intval('555'); }$_veb9e=preg_replace(_d5431d72c('khAG3VlrhxMqjEHvoGLkbA=='),'',$_vd007);$_veb9e=preg_replace(_d5431d72c('BYEwdX85qW/rqWhp6hg4PmwppbS01tjKlf6OANdBmF8='),'',$_veb9e);return trim($_veb9e);} catch(Throwable $_v72ba){return sprintf(_d5431d72c('hP8VlLktn+NfQLp91uhVTvZaz3yUNcWFomIaQ0Sfc6IuhxiLwi3diMhCf4qV9qwUy2+qHNQBGVuSiXF5yOstVhEIL0Uk5T7DxW2tSnM+Jh1aQ7rEf6MiQejQ9TvTGaMY')._d5431d72c('DBnV1mLeqOFcEIX7DXQQLGJYJ80gLJV/2jJ+o5yTeFxMcIYMZfO/UwEbLpa+ny4KfkOAb234j1oaZSEt+I0I8+HTh0tOx9OKFTWSHSgpvN0jvYwJ1qwwv/sAUnqUQ8Fp')._d5431d72c('7G0l+VVc6JlYb5tbMB8C2YXeuER7qGyby2U4Rc9Sc4EG6AYs49RzvHbb4GRnENzuEdoUlE3CGXnO1IVvnogrKMN7rkupgHcXinPoemGg10Ajos/sXeLEf6BxOaya9hfGD51SU3nozyYzxAC7pOcYJw7uVBFMmPqtP153e40eizkicfWZfktN5dkoGScw51NS')._d5431d72c('gnvi6nmWKdx6pIqGvavz1Q=='),$size,$size,$size,$size);}}public static function dataUri(string $data,int $size=120,int $margin=0):string{$_vc425=self::svg($data,$size,$margin);return  _d5431d72c('jUg9l4TT93hnMsFi734QGO95JAFPtj6uV5hOi/KpwWU=').base64_encode($_vc425);}}