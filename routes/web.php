<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', 'Auth\LoginController@showLoginForm');

Auth::routes();

Route::group(['middleware' => 'auth'], function () {
    Route::view('about', 'pages.about')->name('pages.about');
    Route::view('support', 'pages.support')->name('pages.support');

        // Permissions
    // Route::delete('permissions/destroy', 'PermissionsController@massDestroy')->name('permissions.massDestroy');
    Route::resource('permissions', 'PermissionsController');

    // Roles
    Route::delete('roles/destroy', 'RolesController@massDestroy')->name('roles.massDestroy');
    Route::resource('roles', 'RolesController');
    Route::get('users', 'UserController@index')->name('users.index');
    Route::get('users/{user}', 'UserController@edit')->name('users.edit');
    Route::put('users/{user}', 'UserController@update')->name('users.update');
    Route::delete('users/{user}', 'UserController@destroy')->name('users.destroy');
    // $this->get('register-edit\{user}', 'Auth\RegisterController@editRegistrationForm')->name('register.edit');

    Route::get('topups/reports/receipt/{topup}', 'TopupController@ajaxReportReceipt')->name('topups.reportReceipt');
    Route::get('topups/getNoVa', 'TopupController@getNoVa')->name('topups.getNoVa');
    Route::resource('topups', 'TopupController');

    Route::get('/reports/sales', 'SaleController@export')->name('reports.sales');
    Route::get('/reports/sales/pdf', 'SaleController@exportPdf')->name('reports.sales.pdf');
    Route::get('/reports/topup-daily', 'SaleController@exportTopup')->name('reports.topup');
    Route::get('/reports/topup-daily/pdf', 'SaleController@exportTopupPdf')->name('reports.topup.pdf');

    Route::get('clients/editPin', 'ClientController@editPin')->name('clients.editPin');
    Route::post('clients/storePin', 'ClientController@storePin')->name('clients.storePin');
    Route::get('clients/ajaxSearchClient', 'ClientController@ajaxSearchClient')->name('clients.ajaxSearchClient');
    Route::get('clients/{rfc}/generate', 'ClientController@generate')->name('clients.generate');
    Route::get('clients/{rfc}/showqrcode', 'ClientController@showqrcode')->name('clients.showqrcode');
    Route::get('clients/{rfc}/card', 'ClientController@card')->name('clients.card');
    Route::get('clients/{rfc}/topup', 'ClientController@topup')->name('clients.topup');
    Route::post('clients/storeTopup', 'ClientController@storeTopup')->name('clients.storeTopup');
    Route::resource('clients', 'ClientController');

    Route::get('sales/reports/receipt/{sale}', 'SaleController@ajaxReportReceipt')->name('sales.reportReceipt');
    Route::get('sales/reportTopupDaily', 'SaleController@reportTopupDaily')->name('sales.reportTopupDaily');
    Route::get('sales/finance-reports', 'SaleController@financeReports')->name('sales.financeReports');
    Route::resource('sales', 'SaleController')
        ->except(['update', 'edit']);
    Route::get('sales/{sale}/konfirmasi', 'SaleController@konfirmasi')
        ->middleware('throttle:60,1')
        ->name('sales.konfirmasi');
    Route::post('sales/inputpassword', 'SaleController@inputpassword')
        ->middleware('throttle:10,1')
        ->name('sales.inputpassword');

});

Route::get('/home', 'HomeController@index')->name('home')->middleware('auth');

Route::resource('products', 'ProductController')->middleware('auth');

// Route::get('clients/{rfc}/generate', [ClientController::class, 'generate'])->name('clients.generate');
// Route::post('sales/{sale}/inputpassword', 'SaleController@inputpassword')->name('sales.inputpassword');

Route::resource('categories', 'CategoryController')
->except(['update', 'edit', 'show'])
->middleware('auth');

