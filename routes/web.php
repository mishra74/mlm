<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\MyGenealogyController;
use App\Http\Controllers\packageController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\TransectionController;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\WithdrawController;




use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');

Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');


Route::get('/',[UserController::class,'dashboard'])->name('dashboard')->middleware('auth');
Route::get('/login',[AuthController::class,'showSigninForm'])->middleware('guest')->name('login');

Route::post('user/login',[AuthController::class,'loginstore'])->name('login.post');

Route::get('/Signup',[AuthController::class,'showSignupForm'])->name('user.signup');
Route::post('user/signup',[AuthController::class,'store'])->name('signup.post');
Route::middleware(['auth'])->group(function () {
Route::post('user/logout',[AuthController::class,'logout'])->name('user.logout');
Route::get('user/profile',[UserController::class,'profile'])->name('user.profile');
Route::post('user/profile-store',[UserController::class,'profilestore'])->name('user.profile.store');

Route::get('/package',[PurchaseController::class,'packagerequest'])->name('purchage.package');
Route::post('/purchag',[PurchaseController::class,'packageselect'])->name('package.select');
Route::get('/purchage/History',[PurchaseController::class,'purchagehistory'])->name('purchage.history');
Route::get('/MyGenealogy/mydirect',[MyGenealogyController::class,'mydirect'])->name('MyGenealogy.mydirect');

Route::get('/MyGenealogy/tree',[MyGenealogyController::class,'tree'])->name('MyGenealogy.tree');
Route::get('/MyGenealogy/levelwiseDetail',[MyGenealogyController::class,'levelwiseDetail'])->name('MyGenealogy.levelwiseDetail');
Route::get('/MyGenealogy/allmemberlist',[MyGenealogyController::class,'allmemberlist'])->name('MyGenealogy.allmemberlist');
Route::get('/MyGenealogy/freshbusinesslist',[MyGenealogyController::class,'freshbusinesslist'])->name('MyGenealogy.freshbusinesslist');
Route::get('/MyGenealogy/RankAchieverslist',[MyGenealogyController::class,'RankAchieverslist'])->name('MyGenealogy.RankAchieverslist');
Route::get('/Monthlytransection',[TransectionController::class,'monthlytransection'])->name('user.monthlytransection');
Route::get('/Monthly/Bonus/transection',[TransectionController::class,'mbonustransection'])->name('user.mbonustransection');
Route::get('/Monthly/Refferal/transection',[TransectionController::class,'refbonustransection'])->name('user.refbonustransection');
Route::get('user/kyc',[UserController::class, 'kycupdate'])->name('user.kyc');
Route::post('user/kyc-update',[UserController::class, 'kycstore'])->name('user.kyc.store');
Route::get('/withdraw', [WalletController::class, 'showWithdrawForm'])->name('withdraw.form');
    Route::post('/withdraw', [WalletController::class, 'withdrawFunds'])->name('withdraw.submit');
});
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.index');
    Route::get('/admin/users', [AdminController::class, 'alluser'])->name('admin.alluser');
    Route::get('/admin/user/detail/{id}', [AdminController::class, 'userDetail'])->name('admin.userdetail');
    Route::delete('/admin/user/delete/{id}', [AdminController::class, 'userdelete'])->name('admin.user.delete');

    Route::get('/admin/allPackages', [packageController::class, 'allPackage'])->name('admin.allpackage');
    Route::get('/admin/add/Packages', [packageController::class, 'addPackage'])->name('admin.add.package');
    Route::get('/admin/edit/Packages/{id}', [packageController::class, 'editPackage'])->name('admin.edit.package');
    Route::post('/admin/add/Packages', [packageController::class, 'addPackagestore'])->name('admin.add.package.store');
    Route::put('/admin/edit/Packages/{id}', [packageController::class, 'editPackagestore'])->name('admin.edit.package.store');
    Route::delete('/admin/delete/Packages/{id}', [packageController::class, 'deletePackage'])->name('admin.delete.package');
    Route::get('/admin/allPurchage', [packageController::class, 'allpurchage'])->name('admin.allpurchage');
    Route::post('/admin/Purchage/approve', [packageController::class, 'approvepurchage'])->name('admin.approvepurchage');
     Route::get('/withdraws', [WithdrawController::class, 'index'])->name('admin.withdraw.index');
    Route::post('/withdraws/{id}/approve', [WithdrawController::class, 'approve'])->name('admin.withdraw.approve');
    Route::post('/withdraws/{id}/reject', [WithdrawController::class, 'reject'])->name('admin.withdraw.reject');
    Route::get('admin/Monthlytransection',[AdminController::class,'monthlytransection'])->name('admin.monthlytransection');

});
Route::get('admin/login',[AdminController::class,'loginpage'])->name('admin.login');
Route::post('admin/login-post',[AdminController::class,'loginstore'])->name('admin.login.store');


 


