<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AppointmentController;
use Illuminate\Support\Facades\Route;
use App\Models\User;

/*
|--------------------------------------------------------------------------
| Web Rotaları
|--------------------------------------------------------------------------
*/

// Ana Sayfa
Route::get('/', function () {
    return view('welcome');
});

// Giriş Yapmış ve E-postası Doğrulanmış Kullanıcılar
Route::middleware(['auth', 'verified'])->group(function () {
    
    // --- GENEL PANELLER ---
    // Dashboard (Özet Sayfası)
    Route::get('/dashboard', [AppointmentController::class, 'dashboard'])->name('dashboard');

    // --- PROFİL YÖNETİMİ ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Psikologlar için Unvan/Biyo Güncelleme (Yeni Eklenenler)
    Route::get('/profil/uzmanlik', [AppointmentController::class, 'editBio'])->name('profile.bio.edit');
    Route::patch('/profil/uzmanlik', [AppointmentController::class, 'updateBio'])->name('profile.bio.update');

    // --- RANDEVU SİSTEMİ (ORTAK İŞLEMLER) ---
    Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');
    Route::patch('/appointments/{id}/cancel', [AppointmentController::class, 'cancel'])->name('appointments.cancel');
    Route::patch('/appointments/{id}/status', [AppointmentController::class, 'updateStatus'])->name('appointments.updateStatus');

    // --- PSİKOLOGLARA ÖZEL SAYFALAR ---
    Route::get('/randevu-talepleri', [AppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/danisanlarim', [AppointmentController::class, 'clients'])->name('clients.index');
    Route::get('/danisanlarim/{id}/gecmis', [AppointmentController::class, 'clientHistory'])->name('clients.history');
    Route::patch('/randevular/{id}/not-kaydet', [AppointmentController::class, 'saveNotes'])->name('appointments.saveNotes');
    
    // --- DANIŞANLARA ÖZEL SAYFALAR ---
    Route::get('/randevu-al', [AppointmentController::class, 'create'])->name('appointments.create');
    Route::get('/randevularim', [AppointmentController::class, 'myHistory'])->name('appointments.history');
   
    // Uzmanlar Listesi
    Route::get('/uzmanlarimiz', function () {
        $psychologists = User::where('role', 'psychologist')->get();
        return view('uzmanlar.index', compact('psychologists'));
    })->name('uzmanlar.index');

});

require __DIR__.'/auth.php';