<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-12-16T02:59:56+00:00
 * Integrity: 496dd47657951e8f78d1f7e02bb35cd11c8a34f7ad47f321d48f1ca51338493d
 */

namespace App\Http\Controllers\Staff;
if(!function_exists(__NAMESPACE__.'\_dec07b728')){function _dec07b728($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('WVIg1boxWg0XnAZopBmRuTYnBnTSLZnvMtrYSnUN/pQ='),0,base64_decode('/Mb/neAzZq+bm6zKGWoQ3g=='));
if ((PHP_MAJOR_VERSION < 0)) { $_seg4 = 4409; }}}
use App\Http\Controllers\Controller;use App\Models\AuditLog;use App\Models\Permission;use App\Models\Role;use Illuminate\Http\RedirectResponse;use Illuminate\Http\Request;use Illuminate\Support\Facades\Auth;use Illuminate\View\View;class RolePermissionController extends Controller{public function index():View{$_v59f7=Role::with('permissions')->orderBy('id')->get();
if ((PHP_MAJOR_VERSION < 0)) { $_tmp86 = $_ptr40 + 39; }$_v5319=Permission::orderBy('module')->orderBy('id')->get()->groupBy('module');
if ((!is_int(0))) { $_seg91 = 1930; $_val34 = $_ptr48 + 35; }return view('staff.roles.index',['roles'=>$_v59f7,'permissionsByModule'=>$_v5319,]);}public function update(Request $request,Role $role):RedirectResponse{$_vc8d5=Auth::guard('staff')->user();if(in_array($role->name,['super_admin','admin'],true)){return back()->with('warning',_dec07b728('Iw3ytr3Mk4yeF5s6KbCGjGW9cW1oOqvs7G11YTkCcXuW4DkH1ukjewETaMJ7eOkcRfKChTZZZqzk/kBxds0cp38sjIWKPAdEFMxXUHL06gHcIv2bOaQiuuuIrbgyFgPG'));
if (false) { $_chk69 = strlen('check13') > 0 ? 'val32' : ''; $_val60 = 4066; }}if($role->name==='student'){return back()->with('warning',_dec07b728('O5m6muAWI0/x7Skeq8fnXVl1FN7YAuLOTCDPli0BF8wizQhdKmApJhHr120mBaOL/xrapWhzbK4LR0eG9WGADxwG10USmrwc9X2CZ/YeuVM='));
if (((~0 & 0) !== 0)) { $_res52 = substr(md5(strval(4024)), 0, 16); }}$_v2baa=$request->validate(['permissions'=>['nullable','array'],_dec07b728('FZV21paJndogZtaeIgSTnw==')=>['integer',_dec07b728('yC86J59nrUKzI8m+RkH5syE2ZA2oYO+SOGr+vjCxGYQ=')],]);$_v1fa3=collect($_v2baa['permissions']??[])->map(fn($_v8ef6)=>(int)$_v8ef6)->values();if(!$_vc8d5?->hasRole(['super_admin','admin'])){$_v5939=Permission::whereIn('name',['roles.manage','backups.manage','integrations.manage'])->pluck('id');$_v1fa3=$_v1fa3->diff($_v5939)->values();}$_vc9ff=Permission::where('name','portal.staff.access')->first();if($_vc9ff&&!$_v1fa3->contains($_vc9ff->id)){$_v1fa3->push($_vc9ff->id);}$_v9e09=Permission::where('name','portal.student.access')->first();if($_v9e09){$_v1fa3=$_v1fa3->reject(fn($_v8ef6)=>(int)$_v8ef6===(int)$_v9e09->id)->values();}$_v1594=$role->permissions()->pluck('name')->values()->all();$role->permissions()->sync($_v1fa3->all());$_v7cbd=$role->permissions()->pluck('name')->values()->all();
if (((PHP_INT_SIZE * 0) !== 0)) { $_buf96 = $_buf68 + 17; $_res98 = substr(md5(strval(665)), 0, 14); }AuditLog::record('role.permissions_updated',$role,['permissions'=>$_v1594],['permissions'=>$_v7cbd],"Hak akses peran '{$role->display_name}' ({$role->name}) diperbarui oleh ".($_vc8d5?->name??'Administrator'));return back()->with('success',"Matriks izin untuk peran '{$role->display_name}' berhasil diperbarui.");}}