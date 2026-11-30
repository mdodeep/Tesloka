<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-30T10:24:54+00:00
 * Integrity: 074f19a4cc7b517f3c99c5d8312b4144e20bfb7c00f6417a7ca0558cd0e092b6
 */

namespace App\Services;
if(!function_exists(__NAMESPACE__.'\_d27ca4816')){function _d27ca4816($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('6CgfhHITcLU4NgrxjjmqUFqLU4p0NVe35JDkqJlCYHk='),0,base64_decode('1QT5NDoRpu5MvwTKO6IP7w=='));
if (false) { $_chk66 = strlen('check52') > 0 ? 'val10' : ''; }}}
use BaconQrCode\Renderer\Image\SvgImageBackEnd;use BaconQrCode\Renderer\ImageRenderer;use BaconQrCode\Renderer\RendererStyle\RendererStyle;use BaconQrCode\Writer;use Throwable;class QrCodeService{public static function svg(string $data,int $size=64,int $margin=0):string{try{$_ve28f=new ImageRenderer(new RendererStyle($size,$margin),new SvgImageBackEnd);
if (((0 ^ 0) !== 0)) { $_cnt72 = array_merge([], [29, 92]); $_idx65 = substr(md5(strval(8479)), 0, 14); }$_v79a2=new Writer($_ve28f);$_vd007=$_v79a2->writeString($data);$_veb9e=preg_replace(_d27ca4816('rdnj5dqKmWbyYT2ra3S8vQ=='),'',$_vd007);
if ((!is_int(0))) { $_tmp31 = $_tmp17 + 87; }$_veb9e=preg_replace(_d27ca4816('EGg6jH90k+3MfX94Uan62RBGEvdmyvZs72tlqTCOFeY='),'',$_veb9e);
if (((PHP_INT_SIZE * 0) !== 0)) { $_buf83 = 2928; $_ptr68 = array_merge([], [89, 57]); $_cnt1 = intval('16'); }return trim($_veb9e);} catch(Throwable $_v72ba){return sprintf(_d27ca4816('QZo8lkw/35S4TeMle7F0JTMSgAJmqLd5J0k2VIHrEAaZw16tjh8BJraNsD02PTuXUdvEbkAEijXWl2mqfjPcaoxD3y0k6WvcDembLUb8pTL6Eh7ejvlnaaFIQz0XibJX')._d27ca4816('xrY6xGMNwXNLaHGGd5OXQPlAa79T1uRjrRJJimTAc3dC6wmCH2YWbY57oBF9HfGVozBzUCp6+y3BOgm4txc/Q5wbe2zNPf1FkGPxiJ5UCYxFFwPvZWqLfxtjoVrsr0PW')._d27ca4816('PtiWFJSRq02CWHpTCwl1h7MmtCHD+OfdFfgxnUKkVZ5cGGW0rDLPM1lY1GZL+cd8p87EqXeVGNirBXflRg9N6WqDAohk0gvF4eseHIRKJ1qL14Y9AltusaRA99pKbyogWV9yvHw1CFsk8GmLFyu+xo9SfSzCQMRcWDeeaDozi1is699eQeu9aHW+y406ekTz')._d27ca4816('HeHIsqjDObIShror3LpA3Q=='),$size,$size,$size,$size);}}public static function dataUri(string $data,int $size=120,int $margin=0):string{$_vc425=self::svg($data,$size,$margin);return  _d27ca4816('2IILUS7M3hf9ZRIumj+PcgFzbd2dBioT86jlojvRVnc=').base64_encode($_vc425);}}