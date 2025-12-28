<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PropertyController; // CRUD (edit/update/destroy)
use App\Http\Controllers\Admin\PropertyController as AdminPropertyController; // admin index, approve/reject
use App\Http\Controllers\Admin\AgentController;
use App\Http\Controllers\Admin\DistrictController;
use App\Http\Controllers\Agent\AgentPropertyController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\OurcontactController;
use App\Http\Controllers\HrefController;
use App\Http\Controllers\SearchController;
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
// role
Route::middleware(['auth','role:admin,agent'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::view('/dashboard', 'admin.dashboard')->name('dashboard');

        // Misol: users va properties uchun route
        Route::get('/users', [\App\Http\Controllers\UserController::class,'index'])->name('users.index');
        Route::get('/properties', [\App\Http\Controllers\Admin\PropertyController::class,'index'])->name('properties.index');
    });



Route::get('/',[PageController::class,'homePage'])->name('home.page');
Route::get('servise/',[PageController::class,'servisePage'])->name('servise.page');
Route::get('about/',[PageController::class,'aboutPage'])->name('about.page');
Route::get('contact/',[PageController::class,'contactPage'])->name('contact.page');
Route::get('review/',[PageController::class,'reviewPage'])->name('review.page');
Route::get('/house/{id}', [PageController::class, 'houseDetailPage'])
    ->name('houseDetail.page');

// admin-panel

// Contact form submit (mijoz uchun, login shart emas)
Route::post('/contact-submit', [ContactController::class, 'submit'])->name('contact.submit');
Route::post('/contact/store', [ContactController::class, 'store'])->name('contact.store');
Route::delete('/property-image/{id}', [App\Http\Controllers\PropertyController::class, 'deleteImage'])
    ->name('property.image.delete');

    
Route::middleware('auth')->prefix('admin')->group(function () {
    // Admin panel: faqat ko'rish va tasdiqlash
    Route::get('/properties', [AdminPropertyController::class, 'index'])->name('admin.properties.index');
    Route::post('/properties/{id}/approve', [AdminPropertyController::class, 'approve'])->name('admin.properties.approve');
    Route::post('/properties/{id}/reject', [AdminPropertyController::class, 'reject'])->name('admin.properties.reject');

    // E'lonni tahrirlash va o'chirish
    Route::get('/properties/{property}/edit', [PropertyController::class, 'edit'])->name('admin.properties.edit');
    Route::put('/properties/{property}', [PropertyController::class, 'update'])->name('admin.properties.update');
    Route::delete('/properties/{property}', [PropertyController::class, 'destroy'])->name('admin.properties.destroy');
    Route::delete('/property-image/{id}', [PropertyController::class, 'deleteImage'])->name('admin.properties.deleteImage');

    // Agent qoshish
  Route::get('/agents', [AgentController::class, 'index'])->name('admin.agents.index');
Route::get('/agents/create', [AgentController::class, 'create'])->name('admin.agents.create');
Route::post('/agents', [AgentController::class, 'store'])->name('admin.agents.store');

Route::get('/agents/{id}/edit', [AgentController::class, 'edit'])->name('admin.agents.edit');
Route::put('/agents/{id}', [AgentController::class, 'update'])->name('admin.agents.update');

    Route::delete('/agents/{id}', [AgentController::class, 'destroy'])->name('admin.agents.destroy');

    // Rayon qoshish
    Route::get('/districts', [DistrictController::class, 'index'])->name('admin.districts.index');
    Route::get('/districts/create', [DistrictController::class, 'create'])->name('admin.districts.create');
    Route::post('/districts', [DistrictController::class, 'store'])->name('admin.districts.store');
    Route::get('/districts/{district}/edit', [DistrictController::class, 'edit'])->name('admin.districts.edit');
    Route::put('/districts/{district}', [DistrictController::class, 'update'])->name('admin.districts.update');
    Route::delete('/districts/{district}', [DistrictController::class, 'destroy'])->name('admin.districts.destroy');

    //Review
    Route::get('review-index',[ReviewController::class, 'reviewIndex'])->name('admin.reviews.index');
    Route::post('/review/store', [ReviewController::class, 'store'])->name('review.store');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('admin.reviews.destroy');

});







//Search
Route::get('/search', [App\Http\Controllers\SearchController::class, 'index'])->name('search');
Route::get('/admin/search', [SearchController::class, 'adminIndex'])
    ->name('admin.search');



Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/properties/pending', [AdminPropertyController::class, 'pending'])->name('properties.pending');
    Route::post('/properties/{id}/assign', [AdminPropertyController::class, 'assignAgent'])
        ->name('properties.assign');

    // team
    Route::resource('teams', TeamController::class);

    //Ourcontacts
    Route::resource('ourcontacts', OurcontactController::class);

    //Href
    Route::resource('hrefs', HrefController::class);
});



// Agent kabinet
Route::middleware(['auth'])->prefix('agent')->name('agent.')->group(function () {
    Route::get('/properties', [AgentPropertyController::class, 'index'])->name('properties.index');
    Route::post('/properties/{property}/sold', [AgentPropertyController::class, 'sold'])->name('properties.sold');
});


Route::get('agent/login', [AgentAuthController::class, 'loginForm'])->name('agent.login');
Route::post('agent/login', [AgentAuthController::class, 'login']);
Route::post('agent/logout', [AgentAuthController::class, 'logout'])->name('agent.logout');

Route::middleware(['auth','admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/users', [UserController::class,'index'])->name('users.index');
        Route::get('/users/{user}/edit', [UserController::class,'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserController::class,'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class,'destroy'])->name('users.destroy');
    });

    // agent uchun
    Route::middleware(['auth','admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/listings', [ListingController::class,'index'])->name('listings.index');
        Route::get('/listings/{listing}/edit', [ListingController::class,'edit'])->name('listings.edit');
        Route::put('/listings/{listing}', [ListingController::class,'update'])->name('listings.update');
        Route::delete('/listings/{listing}', [ListingController::class,'destroy'])->name('listings.destroy');
    });






Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';


