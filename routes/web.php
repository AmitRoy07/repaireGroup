<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\SiteController;
use App\Http\Middleware\ApplyRedirectRules;
use App\Models\ServiceArea;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(ApplyRedirectRules::class)->group(function () {
Route::get('/', [SiteController::class, 'home']);
Route::get('/services', [SiteController::class, 'categoriesPage']);
Route::get('/services/{category:slug}', [SiteController::class, 'service']);
Route::post('/service-areas/check', function (Request $request) {
    $data = $request->validate(['pin' => ['required', 'regex:/^[1-9][0-9]{5}$/D']]);
    $configured = ServiceArea::exists();

    if (! $configured) {
        $result = ['status' => 'not_configured', 'message' => 'Service areas are being updated. Please contact us to confirm availability.'];
    } else {
        $area = ServiceArea::where('pin', $data['pin'])->where('active', true)->first();
        $result = $area
            ? ['status' => 'available', 'area' => $area->name, 'message' => 'Service is listed for '.($area->name ?: 'this area').'. Browse the services page to request a visit.']
            : ['status' => 'unavailable', 'message' => 'This PIN code is not currently listed. Contact us to confirm availability.'];
    }

    return $request->expectsJson()
        ? response()->json($result)
        : back()->with('area_check_message', $result['message'])->with('area_check_status', $result['status']);
})->middleware('throttle:12,1')->name('service-areas.check');
Route::get('/reviews', [SiteController::class, 'reviews']);
Route::view('/about', 'about');
Route::get('/pages/{slug}', [SiteController::class, 'customPage'])->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*');
Route::view('/privacy-policy', 'legal', ['page' => 'privacy_policy'])->name('privacy-policy');
Route::view('/terms-and-conditions', 'legal', ['page' => 'terms_and_conditions'])->name('terms-and-conditions');
Route::get('/commercial', [SiteController::class, 'commercial']);
Route::get('/amc', [SiteController::class, 'amc']);
Route::view('/contact', 'contact');
Route::post('/enquiries/{type}', EnquiryController::class)->whereIn('type', ['amc', 'commercial', 'contact'])->middleware('throttle:5,1');
Route::get('/book/{service}', [BookingController::class, 'create']);
Route::post('/book/{service}', [BookingController::class, 'store'])->middleware('throttle:8,1');
Route::get('/confirmation', [BookingController::class, 'show']);
Route::get('/sitemap.xml', [SiteController::class, 'sitemap']);
Route::get('/robots.txt', [SiteController::class, 'robots']);
Route::any('/{unmatched}', fn () => abort(404))->where('unmatched', '.*')->fallback();
});
