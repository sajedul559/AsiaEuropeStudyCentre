<?php


use App\Http\Controllers\Admin\AjaxController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FooterContentController;
use App\Http\Controllers\Admin\FooterLabelController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\MenuItemController;
use App\Http\Controllers\Admin\Newsletter\NewsletterController;
use App\Http\Controllers\Admin\Page\PageController;
use App\Http\Controllers\Admin\PageBuilderController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\CommonController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FrontendController;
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

Route::get('/h', function () {
   return view('front.pages.index');
});

Route::get('/', [FrontendController::class, 'index'])->name('frontend.home');
Route::get('/about-us', [FrontendController::class, 'about'])->name('frontend.about');
Route::get('/contact-us', [FrontendController::class, 'contact'])->name('frontend.contact');
Route::post('/contact-us', [ContactController::class, 'store'])->name('frontend.contact.store');
Route::get('/our-services', [FrontendController::class, 'service'])->name('frontend.service');
Route::get('/destinations', [FrontendController::class, 'destinations'])->name('frontend.destinations');
Route::get('/planning', [FrontendController::class, 'planning'])->name('frontend.planning');
// Route::redirect('/', 'login');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/load-modal/{page_name}/{param1?}/{param2?}/{param3?}', [CommonController::class, 'loadModal'])->name('load-modal')->where('param1', '(.*)');
    Route::get('/app-language-change/{lang}', [CommonController::class, 'changeLanguage'])->name('app.language.change');
    // COMMON STATUS CHANGE
    Route::post('common/status-change/{id}', [CommonController::class, 'statusChange'])->name('common.status-change');
    // COMMON UPDATE ORDERING
    Route::post('common/ordering', [CommonController::class, 'updateOrdering'])->name('common.ordering');
    // COMMON BULK STATUS CHANGE
    Route::post('common/bulk-status-change', [CommonController::class, 'bulkStatusChange'])->name('common.bulk-status-change');
    // COMMON BULK DELETE
    Route::post('common/bulk-delete', [CommonController::class, 'bulkDestroy'])->name('common.bulk-destroy');


    Route::resource('users', UserController::class);
    Route::resource('settings', SettingController::class)->only(['index', 'store']);
    Route::resource('roles', RoleController::class);
    Route::post('users/bulk-delete', [UserController::class, 'bulk_destroy'])->name('users.bulk-destroy');
    //    Route::post('users/bulk-status-change', [UserController::class, 'bulk_status_change'])->name('users.bulk-status-change');

    //
    Route::name('admin.')->group(function () {
        // Route::resource('page-builders', PageBuilderController::class);
        Route::get('page-template/{template_name}', [AjaxController::class, 'getTemplate']);
        // PAGE
        Route::resource('pages', PageController::class);
        Route::get('pages/template-data/{template_name}', [PageController::class, 'get_page_template']);
        Route::post('pages/bulk-status-change', [PageController::class, 'bulk_status_change'])->name('pages.bulk-status-change');

        // Review
        Route::resource('reviews', ReviewController::class);
        Route::post('reviews/bulk-delete', [ReviewController::class, 'bulk_destroy'])->name('reviews.bulk-destroy');
        Route::resource('menu-items', MenuItemController::class);
        Route::resource('menus', MenuController::class);
        Route::get('add-menu-items/{slug}', [MenuController::class, 'addMenuItems'])->name('add-menu-items');
        Route::post('add-menu-items/{menu_id}', [MenuController::class, 'addMenuItemsStore'])->name('add-menu-items.store');

        Route::resource('footer-contents', FooterContentController::class);
        Route::resource('footer-labels', FooterLabelController::class);



        // Newsletr
        Route::get('newsletter', [NewsletterController::class, 'index'])->name('newsletter.index');
        Route::get('contact-messages', [NewsletterController::class, 'getContactMessages'])->name('newsletter.contact-messages');
        Route::delete('newsletter/{id}', [NewsletterController::class, 'destroy'])->name('newsletter.destroy');
        Route::delete('contact-messages/{id}', [NewsletterController::class, 'deleteContactMessages'])->name('contact-messages.destroy');

    });




    // WIDGETS
    // Route::resource('widgets', WidgetController::class);
    // Route::post('widgets/bulk-status-change', [WidgetController::class, 'bulk_status_change'])->name('widgets.bulk-status-change');


});
Route::get('db-migrate',function(){
    try {
        Artisan::call('migrate', ['--force' => true]); // force=true skips confirmation in production
        return response()->json(['success' => true, 'message' => 'Migration completed successfully.']);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    }
});
Route::get('db-seed',function(){
    try {
        Artisan::call('db:seed', [
            '--class' => 'TemplateSeeder',
            '--force' => true,
        ]);
        return response()->json(['success' => true, 'message' => 'Seeded completed successfully.']);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    }
});

//SYSTEM LOG
Route::get('app-logs', [\Rap2hpoutre\LaravelLogViewer\LogViewerController::class, 'index']);

require __DIR__ . '/auth.php';
