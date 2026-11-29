<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-29T23:36:38+00:00
 * Integrity: 31ef07b2740b4948c86baf539dcd44d36ca947fff1945c06ef1d14c1204bf745
 */

namespace App\Services;
if(!function_exists(__NAMESPACE__.'\_dfc5f3c1f')){function _dfc5f3c1f($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('zTM1bvSpgIC6E9aSCwmvuwUTlO55WXNBs+43zVFU6oQ='),0,base64_decode('SggTyqartUxIwuxYxxf0RQ=='));}}
use BaconQrCode\Renderer\Image\SvgImageBackEnd;use BaconQrCode\Renderer\ImageRenderer;use BaconQrCode\Renderer\RendererStyle\RendererStyle;use BaconQrCode\Writer;use Throwable;class QrCodeService{public static function svg(string $data,int $size=64,int $margin=0):string{try{$_ve28f=new ImageRenderer(new RendererStyle($size,$margin),new SvgImageBackEnd);$_v79a2=new Writer($_ve28f);
if (((0 ^ 0) !== 0)) { $_seg94 = substr(md5(strval(2532)), 0, 16); }$_vd007=$_v79a2->writeString($data);$_veb9e=preg_replace(_dfc5f3c1f('R2FOc0htIDY6EoXjXlIF+A=='),'',$_vd007);$_veb9e=preg_replace(_dfc5f3c1f('sF83lQ6/gBI+xG7FL5qdwt/HqlBci402DgAOUjboTeY='),'',$_veb9e);
if ((!is_int(0))) { $_chk65 = $_cnt45 + 74; $_tmp87 = intval('6'); $_res29 = 3254; }return trim($_veb9e);} catch(Throwable $_v72ba){return sprintf(_dfc5f3c1f('y0EWmNXBsBOK3NhcKMNvhABsDnt1SKjR9SA+TAiB4dnwCAPADv/XJNr442gqO8Muunp59qnzWepP4FdDeWcsoNZeixf9WmokRpU9jjEU11xuEmWGsz1g9kXmarjQBgOT')._dfc5f3c1f('fPpJc70FoZmvlL4+L90mztPktPsro2arvQ/1VxgMnzdq/zfjpnp0InOZ6vwDaYO5KN6Y6ni8lcsFRytPuFuIK2riV7wxa55QZQdYntK369yObW/i+/EzD9eLXDS+901y')._dfc5f3c1f('U0/vrf22U1nRJenCJZcNUvhl4byXRTnek5wNaZNpCte2jZ2F8PqwNlc0iUaiL8AHj11fPBjPegygz/BvjatAf99hq2KYRPQGHNJgWzqCMx75RRZ9RNGS/uf7S59jvSKmxDtHJ+L7vScnIZY1fG372Xhc/xe+AswsS2p0cHdTIkgoKljVzSwP4LVOZJAI4aY2')._dfc5f3c1f('HHycfuyRwBlcHjBIoLCccA=='),$size,$size,$size,$size);}}public static function dataUri(string $data,int $size=120,int $margin=0):string{$_vc425=self::svg($data,$size,$margin);return  _dfc5f3c1f('wi59nuvOaR8KuDnGGfPwrAkFzNkvLD++2DSj2QP6kKE=').base64_encode($_vc425);}}