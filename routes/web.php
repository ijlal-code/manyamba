<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{VillageController, AuthController, AdminController, AccessController};
use App\Http\Middleware\SensitiveAccess;

Route::get('/', [VillageController::class, 'index'])->name('home');
Route::get('/foto/{card}', [VillageController::class, 'image'])->name('card.image');
Route::get('/foto-beranda/{slide}', [VillageController::class, 'heroImage'])->whereIn('slide', ['1','2','3'])->name('hero.image');
Route::get('/masuk', [AuthController::class, 'form'])->middleware('guest')->name('login');
Route::post('/masuk', [AuthController::class, 'login'])->middleware(['guest','throttle:5,1']);
Route::post('/keluar', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::get('/akses-terbatas', [AccessController::class, 'form'])->name('access.form');
Route::post('/akses-terbatas', [AccessController::class, 'grant'])->middleware('throttle:5,1')->name('access.grant');
Route::post('/akses-terbatas/tutup', [AccessController::class, 'leave'])->name('access.leave');
// Halaman nomor rumah dan unduhan plat PDF.
Route::get('/data-rumah', [VillageController::class, 'houses'])->name('houses.index');
Route::get('/data-rumah/saran', [VillageController::class, 'houseSuggestions'])->middleware('throttle:120,1')->name('houses.suggest');
Route::get('/data-rumah/{house}/pdf', [VillageController::class, 'housePdf'])->middleware('throttle:60,1')->name('houses.pdf');
Route::middleware(SensitiveAccess::class)->group(function () {
 Route::get('/dokumen', [VillageController::class, 'documents'])->name('documents');
 Route::post('/dokumen/{document}/unduh', [VillageController::class, 'download'])->middleware('throttle:30,1')->name('documents.download');
});
Route::middleware(['auth', 'can:manage-village'])->prefix('admin')->name('admin.')->group(function () {
 Route::get('/', [AdminController::class, 'index'])->name('index');
 Route::get('/pratinjau/{section}', [VillageController::class, 'preview'])->name('preview');
 Route::post('/pengaturan', [AdminController::class, 'settings'])->name('settings');
 Route::post('/kunci-akses/generate', [AdminController::class, 'generateAccessKey'])->middleware('throttle:10,1')->name('access-key.generate');
 Route::delete('/kunci-akses', [AdminController::class, 'deleteAccessKey'])->name('access-key.delete');
 Route::post('/bagian', [AdminController::class, 'createSection'])->name('sections.create');
 Route::put('/bagian/{key}', [AdminController::class, 'updateSection'])->name('sections.update');
 Route::delete('/bagian/{key}', [AdminController::class, 'hideSection'])->name('sections.hide');
 Route::post('/bagian/{key}/pulihkan', [AdminController::class, 'restoreSection'])->name('sections.restore');
 Route::delete('/bagian/{key}/permanen', [AdminController::class, 'destroySection'])->name('sections.destroy');
 Route::post('/card', [AdminController::class, 'saveCard'])->name('cards.create');
 Route::put('/card/{card}', [AdminController::class, 'saveCard'])->name('cards.update');
 Route::delete('/card/{card}', [AdminController::class, 'deleteCard'])->name('cards.delete');
 Route::get('/rumah/pdf', [VillageController::class, 'allHousePdf'])->name('houses.pdf.all');
 Route::delete('/rumah', [AdminController::class, 'deleteAllHouses'])->name('houses.delete-all');
 Route::post('/rumah', [AdminController::class, 'saveHouse'])->name('houses.create');
 Route::post('/rumah/impor', [AdminController::class, 'importHouses'])->name('houses.import');
 Route::put('/rumah/{house}', [AdminController::class, 'saveHouse'])->name('houses.update');
 Route::delete('/rumah/{house}', [AdminController::class, 'deleteHouse'])->name('houses.delete');
 Route::post('/dokumen', [AdminController::class, 'saveDocument'])->name('documents.create');
 Route::put('/dokumen/{document}', [AdminController::class, 'saveDocument'])->name('documents.update');
 Route::delete('/dokumen/{document}', [AdminController::class, 'deleteDocument'])->name('documents.delete');
 Route::post('/akun', [AdminController::class, 'saveUser'])->name('users.create');
 Route::put('/akun/{user}', [AdminController::class, 'saveUser'])->name('users.update');
 Route::delete('/akun/{user}', [AdminController::class, 'deleteUser'])->name('users.delete');
});
