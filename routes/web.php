
<?php

use App\Http\Controllers\Site\AngolaOnlineController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Site\BlueEconomyController;
use App\Http\Controllers\Site\ContactController;
use App\Http\Controllers\Site\EnterpriseRegisterController;
use App\Http\Controllers\Site\HackhatonSpatialStartups;
use App\Http\Controllers\Site\NgolaDigitalController;
use App\Http\Controllers\Site\PolicePrivacyController;
use App\Http\Controllers\Site\SiteController;
use App\Http\Controllers\Site\SocialProjectsController;
use App\Http\Controllers\Site\SoftwareHomologationController;
use App\Http\Controllers\Site\TravelerDeclarationController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

/** Traveller Health Declaration */

// Página inicial
Route::get('/', [SiteController::class, 'index'])
    ->name('site.home');

Route::get('/politicas-de-privacidade', [PolicePrivacyController::class, 'index'])->name("site.policyPrivacy");
Route::get("/registo-de-empresas", [EnterpriseRegisterController::class, 'index'])->name("site.enterpriseRegister");
Route::get("/homologação-de-software",[SoftwareHomologationController::class, 'index'])->name("site.softwareHomologation");
Route::get("/projectos-sociais", [SocialProjectsController::class, 'index'])->name("site.socialProjects");
Route::get("/contacto",[ContactController::class, 'index'])->name("site.contact");


/**N'gola Digital */
Route::get("/ngola-digital",[NgolaDigitalController::class, 'index'])->name("site.ngolaDigital");

/**Angola Online */
Route::get("/angola-online",[AngolaOnlineController::class, 'index'])->name("site.angolaOnline");




// Rotas de autenticação e administração
require __DIR__.'/auth.php';
require __DIR__.'/admin.php';
