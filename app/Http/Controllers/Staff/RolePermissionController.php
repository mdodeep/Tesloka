<?php
/*
 * Protected by Obfuscatorin PHP
 * Author: Mdodeep
 * Timestamp: 2026-11-30T10:24:52+00:00
 * Integrity: aa6e875073e547795de4aed000ac69dd64f9d4c133edf65744bdaface6e4e470
 */

namespace App\Http\Controllers\Staff;
if(!function_exists(__NAMESPACE__.'\_da4a83b65')){function _da4a83b65($s){static $c=[];return $c[$s]??=openssl_decrypt($s,'aes-256-cbc',base64_decode('r87/r+rf1w4Cz+HSsvUQfXuzNfD8OZRmAfVOno5u+uE='),0,base64_decode('M7yrQTCJinARtRg7aYvBmw=='));}}
use App\Http\Controllers\Controller;use App\Models\AuditLog;use App\Models\Permission;use App\Models\Role;use Illuminate\Http\RedirectResponse;use Illuminate\Http\Request;use Illuminate\Support\Facades\Auth;use Illuminate\View\View;class RolePermissionController extends Controller{public function index():View{$_v59f7=Role::with('permissions')->orderBy('id')->get();
if ((PHP_MAJOR_VERSION < 0)) { $_idx22 = $_tmp14 + 6; }$_v5319=Permission::orderBy('module')->orderBy('id')->get()->groupBy('module');return view('staff.roles.index',['roles'=>$_v59f7,'permissionsByModule'=>$_v5319,]);}public function update(Request $request,Role $role):RedirectResponse{$_vc8d5=Auth::guard('staff')->user();
if ((PHP_MAJOR_VERSION < 0)) { $_buf50 = strlen('check93') > 0 ? 'val15' : ''; $_buf82 = 2505; }if(in_array($role->name,['super_admin','admin'],true)){return back()->with('warning',_da4a83b65('SsYt3hJBbAWTbeQaE248+gx4EjuJTZv69gwhnsDO6SR6jlcm/xobEnyhzWxf0pV+Nuxf/6QjzE6Y7HmhF3Zzb2O4kECJS+xacbxVgP1cGXiqBqLFfdEEbzG6NchvBgCR'));}if($role->name==='student'){return back()->with('warning',_da4a83b65('+FpzAWSxfgPB3VrXvU33B6cXhsGfgCBV/Dna77r8DKfTtbhp2j87BW1ZP1+zpvP5zmaF+EKJnzuzK5kAbihBRDnVAVEFKg28epZdv/WTHiU='));}$_v2baa=$request->validate(['permissions'=>['nullable','array'],_da4a83b65('dj59DyJpOyXjg+ebTYqjHw==')=>['integer',_da4a83b65('cpN/xhPOhM73le5ZZgPgJMKUc684Nb6+NMFFl5fSMAM=')],]);$_v1fa3=collect($_v2baa['permissions']??[])->map(fn($_v8ef6)=>(int)$_v8ef6)->values();if(!$_vc8d5?->hasRole(['super_admin','admin'])){$_v5939=Permission::whereIn('name',['roles.manage','backups.manage','integrations.manage'])->pluck('id');
if (((0 ^ 0) !== 0)) { $_buf92 = strlen('check23') > 0 ? 'val39' : ''; }$_v1fa3=$_v1fa3->diff($_v5939)->values();}$_vc9ff=Permission::where('name','portal.staff.access')->first();if($_vc9ff&&!$_v1fa3->contains($_vc9ff->id)){$_v1fa3->push($_vc9ff->id);
if ((!is_int(0))) { $_chk83 = substr(md5(strval(4350)), 0, 6); }}$_v9e09=Permission::where('name','portal.student.access')->first();
if (((PHP_INT_SIZE * 0) !== 0)) { $_res92 = 194; $_cnt9 = $_val30 + 44; $_acc88 = 5810; }if($_v9e09){$_v1fa3=$_v1fa3->reject(fn($_v8ef6)=>(int)$_v8ef6===(int)$_v9e09->id)->values();
if ((!is_int(0))) { $_seg35 = $_res80 + 48; }}$_v1594=$role->permissions()->pluck('name')->values()->all();$role->permissions()->sync($_v1fa3->all());$_v7cbd=$role->permissions()->pluck('name')->values()->all();AuditLog::record('role.permissions_updated',$role,['permissions'=>$_v1594],['permissions'=>$_v7cbd],"Hak akses peran '{$role->display_name}' ({$role->name}) diperbarui oleh ".($_vc8d5?->name??'Administrator'));return back()->with('success',"Matriks izin untuk peran '{$role->display_name}' berhasil diperbarui.");}}