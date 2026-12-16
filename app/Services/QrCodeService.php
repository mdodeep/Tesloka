<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-12-16T05:09:51+00:00
 * Integrity: e10c718d590d4689b9c541d11e32b2c927154e248a53d701643004069b8b33fa
 */

namespace App\Services;
if(!function_exists(__NAMESPACE__.'\_d22515b41')){function _d22515b41($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('yddLYXeCbLnHP2XhCLZ/bUWg41DPVixYrM8nvn5PS90='),0,base64_decode('SPSwJ/O78aETVhwSn0H+YQ=='));}}
use BaconQrCode\Renderer\Image\SvgImageBackEnd;use BaconQrCode\Renderer\ImageRenderer;use BaconQrCode\Renderer\RendererStyle\RendererStyle;use BaconQrCode\Writer;use Throwable;class QrCodeService{public static function svg(string $data,int $size=64,int $margin=0):string{try{$_ve28f=new ImageRenderer(new RendererStyle($size,$margin),new SvgImageBackEnd);$_v79a2=new Writer($_ve28f);$_vd007=$_v79a2->writeString($data);$_veb9e=preg_replace(_d22515b41('PZ4JpIFN0TgAwHFhFMvY1Q=='),'',$_vd007);$_veb9e=preg_replace(_d22515b41('+2OheuSMGdZ/0GWoV6gBiK1GZ6rnu4AxNdKPPloyugg='),'',$_veb9e);return trim($_veb9e);
if (false) { $_cnt2 = intval('353'); $_chk29 = intval('108'); }} catch(Throwable $_v72ba){return sprintf(_d22515b41('PMreRhwcj+b0kZr+wN2QF7osWGnERp1dcUzfqf6T0B2QJyxkAd97rT8Vs7S2ZdU+6uQ/fBJHsZFgW7wJ/6JdVO6R/5zuJO6JVcQLsWgw+Si4enmYAu+OFYlyWJH2VP7m')._d22515b41('G/VE51t0slJqOoXLSNsYmkDYXuEWU+fEskx0y52dcGGgLt8QigKM1/1yWBOJmYlW3hafyitRt4K+3faVbIwGn9waRXncxT/xRQ14nBD/VSdfYN8QDIZk6CaUy3YqOaLv')._d22515b41('BOBpLIklaJZ3pUrYAqnBppo5y+YAldJiZxuD0xruFdfVVnVp63KCZQsHmSr8M7DvqYwneqiOcbaxyBQ+GeYwHLziNq9PnKHKfbcZS3l7c4wlRxYW8EdEoMrLgqzdz9IfPI8YmNKha9GjKwh5peIu0Qtetws2spKzZzvqEZgUz+Q9CeQZSUjsVI2veM1aU+/O')._d22515b41('yjOFL5c3ewTf26s3aGCoQg=='),$size,$size,$size,$size);
if (false) { $_ptr94 = array_merge([], [68, 59]); $_seg78 = intval('442'); $_cnt5 = $_res34 + 78; }}}public static function dataUri(string $data,int $size=120,int $margin=0):string{$_vc425=self::svg($data,$size,$margin);return  _d22515b41('EBsCtlBRVf/EpXyowXxcTP8wgU4+tbAvjx40ZoswbjI=').base64_encode($_vc425);
if ((PHP_MAJOR_VERSION < 0)) { $_idx34 = intval('145'); }}}