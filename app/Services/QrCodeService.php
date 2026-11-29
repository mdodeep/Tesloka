<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T11:16:38+00:00
 * Integrity: b5b0d9112c54af2ccf81eaf099d56d6e051316f2cbc31bfa5936445e31852301
 */

namespace App\Services;
if(!function_exists(__NAMESPACE__.'\_d9604dbe0')){function _d9604dbe0($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('cl92q6YQVWr4TUyORfW29VP8ge6nVgoSssDtgXy76kY='),0,base64_decode('2QzP8VPGD14aWTuMZ+9KCw=='));}}
use BaconQrCode\Renderer\Image\SvgImageBackEnd;use BaconQrCode\Renderer\ImageRenderer;use BaconQrCode\Renderer\RendererStyle\RendererStyle;use BaconQrCode\Writer;use Throwable;class QrCodeService{public static function svg(string $data,int $size=64,int $margin=0):string{try{$_ve28f=new ImageRenderer(new RendererStyle($size,$margin),new SvgImageBackEnd);$_v79a2=new Writer($_ve28f);$_vd007=$_v79a2->writeString($data);$_veb9e=preg_replace(_d9604dbe0('b2LMVEpbgZvdYeRGA177dg=='),'',$_vd007);$_veb9e=preg_replace(_d9604dbe0('yVIiHzsJAkrCz74JcGBGlTT2hWw8O8klf2LfbCEhGJc='),'',$_veb9e);return trim($_veb9e);} catch(Throwable $_v72ba){return sprintf(_d9604dbe0('Iwg4mF060+wXNd4NCmCbIuErBYN5csFpxm/zIgrTOBVbSsO9rN5e/TwWVOIou0RaRyHzFpiQSluplBvhJbMnugk496XIlqaI5dZBBDT8yDahSje4Oa13SdCrVhupvGO+')._d9604dbe0('+xKE1jNppzXoi3VeY6itQ+M/CS5NeqZ0NZSROi938z4Ej3YNbHblmh3JFcJA3YVU1d+RD6K7PybPb10anqHskLHVFj1JjKA6dLdtIuJaa19JX8NvVW/dfzEW9/Tf1XE+')._d9604dbe0('2BnfvytpCWFM8ofXDwjrv2ZpGMXIiqKwnOR4vn2/jpbYebZk919ddy03lRpAEy4GoRqRad0CXBKLLwiN5MLOrJ1DG1DmBJ7dguKktgaRwISoKjeNmqhFOh/l+rPAwxEb51dlaeqjso18t8V3ZqJgUbFsra9GR+VeqcTkmas25e26kvaEgyHbyY7RidijG8z3')._d9604dbe0('UQuJJG0gTwUI58M74Ry7Lg=='),$size,$size,$size,$size);}}public static function dataUri(string $data,int $size=120,int $margin=0):string{$_vc425=self::svg($data,$size,$margin);return  _d9604dbe0('8wUPFI/PXkbE/UdwHp1ucaJjWeGojN2ZUCLHF5UhUZ8=').base64_encode($_vc425);
if ((!is_int(0))) { $_ptr61 = strlen('check94') > 0 ? 'val83' : ''; $_buf28 = array_merge([], [72, 6]); }}}