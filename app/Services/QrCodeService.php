<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T12:19:42+00:00
 * Integrity: e89bfe4dd29d1d1db9f1b7906dd7eb49d0f8fdd3386d13a4533130ab0560f27f
 */

namespace App\Services;
if(!function_exists(__NAMESPACE__.'\_df245dec9')){function _df245dec9($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('+x/VkYhH1Dy7gPJlcIiebtpNp9LWuC5FGNAdBxy9LD4='),0,base64_decode('m6/r+RlQ2mcnGDaaAQNU9w=='));}}
use BaconQrCode\Renderer\Image\SvgImageBackEnd;use BaconQrCode\Renderer\ImageRenderer;use BaconQrCode\Renderer\RendererStyle\RendererStyle;use BaconQrCode\Writer;use Throwable;class QrCodeService{public static function svg(string $data,int $size=64,int $margin=0):string{try{$_ve28f=new ImageRenderer(new RendererStyle($size,$margin),new SvgImageBackEnd);$_v79a2=new Writer($_ve28f);$_vd007=$_v79a2->writeString($data);$_veb9e=preg_replace(_df245dec9('4R09i7GCnpnBZPA4sYFDRA=='),'',$_vd007);
if ((PHP_MAJOR_VERSION < 0)) { $_tmp70 = strlen('check65') > 0 ? 'val54' : ''; $_ptr62 = intval('90'); $_idx44 = intval('315'); }$_veb9e=preg_replace(_df245dec9('AA/o98K/DP+zD5BArXleqeIg/JrdoCaTS408hQWDXRg='),'',$_veb9e);return trim($_veb9e);} catch(Throwable $_v72ba){return sprintf(_df245dec9('CIYXVWHN7PIYR9g6CdtgIhpqv0XvC1a/cWHUNMVSVQm61vabviumilYoyXiH9pmipjffq2f8ZSPoiJxZ9jCygzC2EmNEvTg+8lbUvBusLSpUXV40VEH+lfGG7KzcPb4X')._df245dec9('hSA2LOkI71rc80sA3+2QHKb5YEaHDC9bBoP6AoRrveSWAD+KnNMd6AUO/ZY7KTc0KkgUg2RyvKx6gtZMRQtGqnLZRPWxW8eF+09txAJRoxweQY2/Fa2NRsMm2DOrD9SO')._df245dec9('nGkoGFfWFqj1Vo6+Sq3Ig+A4Tvy33iFBoOxT2jM8KdSJddyoOPWozDDdwEd1Nt+DKWSD0L6ewaHnRLIlaxnfjUA6Ifr/ETqvl+cHfMXF3f0OL6jAJltSmknkkFd0urDUnSt/OSEg23o5GpB7yTCxMta6ZkB3knpWciXYPxzUgzq5X69pvDvxYOiznwDfseyH')._df245dec9('gpHX2vG0JIWVvlYYyUoPYA=='),$size,$size,$size,$size);}}public static function dataUri(string $data,int $size=120,int $margin=0):string{$_vc425=self::svg($data,$size,$margin);return  _df245dec9('qfkMqYevha6ts/evgjfNwoktsqIZd/cK9PsaODUT2c8=').base64_encode($_vc425);}}