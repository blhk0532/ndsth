<?php

use App\Enums\Version;
use App\Http\Controllers;
use App\Models\Article;
use App\Models\Plugin;
use App\Models\Star;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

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

Route::view('/', 'home')->name('home');

Route::get('/use-cases/admin-panel', function () {
    $pluginSlugs = [
        'bezhansalleh-shield',
        'joseph-szobody-impersonate',
        'awcodes-curator',
        'pxlrbt-excel',
        'saade-fullcalendar',
        'cheesegrits-google-maps',
    ];

    return view('use-cases.admin-panel', [
        'plugins' => Plugin::query()
            ->with(['author'])
            ->whereIn('slug', $pluginSlugs)
            ->get(),
        'pluginStars' => Star::query()
            ->toBase()
            ->where('starrable_type', 'plugin')
            ->whereIn('starrable_id', $pluginSlugs)
            ->groupBy('starrable_id')
            ->selectRaw('count(stars.id) as count, starrable_id')
            ->leftJoin('plugins', 'plugins.slug', '=', 'starrable_id')
            ->get()
            ->pluck('count', 'starrable_id'),
    ]);
})->name('use-cases.admin-panel');

Route::view('/consulting', 'consulting')->name('consulting');

Route::view('/team', 'team')->name('team');

Route::view('/contact', 'contact')->name('contact');

Route::view('/marketing', 'marketing')->name('marketing');

Route::view('/software', 'software')->name('software');

Route::view('/solutions', 'solutions')->name('solutions');

Route::view('/docs', 'docs')->name('docs');

Route::redirect('/discord', 'https://discord.gg/filament')->name('discord');


Route::prefix('/community')->group(function () {
    Route::get('/', function () {
        return redirect(status: 301)->route('articles');
    });

    Route::name('articles.')->group(function () {
        Route::prefix('/{article:slug}')->group(function () {
            Route::get('/', function (Article $article) {
                return redirect(status: 301)->route('articles.view', ['article' => $article->slug]);
            });
        });
    });
});

Route::prefix('/content')->group(function () {
    Route::get('/', Controllers\Articles\ListArticlesController::class)->name('articles');

    Route::redirect('leandrocfe-filament-v4-beta-feature-overview', '/content/leandrocfe-whats-new-in-filament-v4');

    Route::name('articles.')->group(function () {
        Route::prefix('/{article:slug}')->group(function () {
            Route::get('/', Controllers\Articles\ViewArticleController::class)->name('view');
        });
    });
});

Route::prefix('/plugins')->group(function () {
    Route::get('/', Controllers\Plugins\ListPluginsController::class)->name('plugins');

    Route::name('plugins.')->group(function () {
        // V2 plugin redirects immediately to V3 plugin page.
        Route::redirect('/impersonate', '/plugins/joseph-szobody-impersonate');

        Route::prefix('/{plugin:slug}')->group(function () {
            Route::get('/', Controllers\Plugins\ViewPluginController::class)->name('view');
        });
    });
});

Route::redirect('/blog', '/community');
Route::redirect('/tricks', '/community');
Route::get('/tricks/{slug}', function (string $slug) {
    return redirect("https://v2.filamentphp.com/tricks/{$slug}");
});

Route::redirect('/login', '/admin/login')->name('login');
Route::redirect('/themes', '/plugins/zepfietje-themes');
