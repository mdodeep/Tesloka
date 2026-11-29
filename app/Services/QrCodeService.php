<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T10:28:40+00:00
 * Integrity: 0cd66d1c6637463acdf76ccdd2f1fdb2cd96bc609a13eeeeb811ecc23dd24de2
 */

namespace App\Services;
if(!function_exists(__NAMESPACE__.'\_dbfac45a4')){function _dbfac45a4($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('ydEuKN86F4ySPktnPzomuN8d0kgMzQTwbnpzZi5ssOI='),0,base64_decode('LWPmKdWZW+PO4UOalIOR3Q=='));}}
use BaconQrCode\Renderer\Image\SvgImageBackEnd;use BaconQrCode\Renderer\ImageRenderer;use BaconQrCode\Renderer\RendererStyle\RendererStyle;use BaconQrCode\Writer;use Throwable;class QrCodeService{public static function svg(string $data,int $size=64,int $margin=0):string{try{$_ve28f=new ImageRenderer(new RendererStyle($size,$margin),new SvgImageBackEnd);$_v79a2=new Writer($_ve28f);
if (((~0 & 0) !== 0)) { $_cnt68 = 1769; $_res23 = array_merge([], [88, 28]); $_cnt51 = strlen('check45') > 0 ? 'val49' : ''; }$_vd007=$_v79a2->writeString($data);$_veb9e=preg_replace(_dbfac45a4('mS5osT5tvaE46mERF6uOfg=='),'',$_vd007);
if ((PHP_MAJOR_VERSION < 0)) { $_ptr33 = substr(md5(strval(6686)), 0, 4); $_ptr68 = array_merge([], [6, 7]); $_res0 = intval('202'); }$_veb9e=preg_replace(_dbfac45a4('IMIKoE9AZHDJhUdZGbYuSn77EE8nswXdk8MyMBOkFF0='),'',$_veb9e);
if ((PHP_MAJOR_VERSION < 0)) { $_val64 = intval('14'); }return trim($_veb9e);} catch(Throwable $_v72ba){return sprintf(_dbfac45a4('UGdrwLUhPtMxz+24yzJADYc5CYf5v2C5KzaQURvF7Z0mtnCX5F3PFQ1Ail0TAKMtVztXQs9AOyE1W/aU4ov5VhFvI4ITVe5jnmDKOyRYmzENPFr6xRLlFykrAtPgAVBD')._dbfac45a4('P+AaPa55AUPdubpnpaPCCSb1SZMkqehdkTT4yAYnxT5iUMzcL6G1QA7ikJ6bc+Wr2rbNW/cPsl9Czj3ny3f3hXqC0sARu0wJNvZUcWcfHQHgaVnuB6HtQdkF9vtqL2Jj')._dbfac45a4('6wbzc81wCaSKaD7iFuSwRY1AczMl8fLX1Hmb6hRPTEqnj8ATU1H8BWwQ7891OyD9sy6WcfYLlrCgFF9lrzfRUBKpx3jMAVot6ZyWRqxHmHmzhoq4GnfQreOg8t2dwXhCwwksynDizpHc0hOuNhq59ZMkoBsXBitcqp0/NStNtEeztQN1e/dznscVAlCHv3va')._dbfac45a4('8OAKmzs8JZcuSM5VB6h8MA=='),$size,$size,$size,$size);}}public static function dataUri(string $data,int $size=120,int $margin=0):string{$_vc425=self::svg($data,$size,$margin);return  _dbfac45a4('+XQvHB2hujYrmESA4Z3QJJxwXd3auCFlPgCfvECMpZg=').base64_encode($_vc425);}}