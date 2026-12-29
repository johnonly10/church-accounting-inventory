<?php

use App\Http\Controllers\Agent\DiscoveryController;
use App\Http\Controllers\Agent\McpController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\GoogleLoginController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\TwoFactorChallengeController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\Staff\CategoryController;
use App\Http\Controllers\Staff\DepartmentController;
use App\Http\Controllers\Staff\ExpenseCategoryController;
use App\Http\Controllers\Staff\ExpenseController;
use App\Http\Controllers\Staff\ExpensePDFController;
use App\Http\Controllers\Staff\ExpenseReportController;
use App\Http\Controllers\Staff\FinanceDashboardController;
use App\Http\Controllers\Staff\FinancePDFController;
use App\Http\Controllers\Staff\FinanceReportController;
use App\Http\Controllers\Guest\AboutController;
use App\Http\Controllers\Guest\ContactController;
use App\Http\Controllers\Guest\EventController;
use App\Http\Controllers\Guest\HomeController;
use App\Http\Controllers\Guest\PepsolController;
use App\Http\Controllers\Guest\PepsolLessonProgressController;
use App\Http\Controllers\Guest\PepsolQuizController;
use App\Http\Controllers\Guest\SearchController;
use App\Http\Controllers\Leader\ImageController;
use App\Http\Controllers\Leader\LContactController;
use App\Http\Controllers\Leader\LDashboardController;
use App\Http\Controllers\Leader\LEventController;
use App\Http\Controllers\Leader\LPepsolCategoriesController;
use App\Http\Controllers\Leader\LPepsolController;
use App\Http\Controllers\Leader\LPepsolNameController;
use App\Http\Controllers\Leader\LPepsolQuizController;
use App\Http\Controllers\Leader\LPepsolQuizResultController;
use App\Http\Controllers\Leader\LPepsolTypesController;
use App\Http\Controllers\Staff\LeaderController;
use App\Http\Controllers\Member\MCertificateController;
use App\Http\Controllers\Member\MMinistryApplicationController;
use App\Http\Controllers\Member\MMinistryScheduleController;
use App\Http\Controllers\Member\MProfileController;
use App\Http\Controllers\Member\MSeatingPlanController;
use App\Http\Controllers\Staff\MinistryController;
use App\Http\Controllers\Staff\PositionController;
use App\Http\Controllers\Pastor\PDashboardController;
use App\Http\Controllers\Pastor\PUserController;
use App\Http\Controllers\Privacy\PrivacyRequestController;
use App\Http\Controllers\Security\AccountSecurityController;
use App\Http\Controllers\Shared\ProfileController;
use App\Http\Controllers\Shared\SeatController;
use App\Http\Controllers\Staff\RevenueCashCountController;
use App\Http\Controllers\Staff\RevenueController;
use App\Http\Controllers\Staff\RevenuePDFController;
use App\Http\Controllers\Staff\RevenueReportController;
use App\Http\Controllers\Staff\RevenueTypeController;
use App\Http\Controllers\Staff\SignatureController;
use App\Http\Controllers\Staff\StaffApplicationController;
use App\Http\Controllers\Staff\UserController;
use App\Http\Controllers\Ushering\ApplicationController;
use App\Http\Controllers\Ushering\SeatingPlanController;
use App\Http\Controllers\Ushering\UsheringDashboardController;
use App\Http\Controllers\Ushering\UsheringMemberController;
use App\Http\Middleware\AgentFriendly;
use App\Models\User;
use Illuminate\Support\Facades\Route;



// Public pages: also available as Markdown, see the middleware
Route::middleware(AgentFriendly::class)->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/about', [AboutController::class, 'index'])->name('about');
    Route::resource('/contact', ContactController::class)->only(['index', 'store'])->names('contact')
        ->middlewareFor('store', ['auth', 'verified.email', 'throttle:5,1,contact']);
    Route::get('/pepsol', [PepsolController::class, 'index'])->name('pepsol.index');
    Route::get('/pepsol/{pepsolName}/lessons', [PepsolController::class, 'lesson'])->name('pepsol.lessons');
    Route::get('/pepsol/{pepsolName}/lessons/{lesson}', [PepsolController::class, 'details'])
        ->name('pepsol.details');
    Route::get('/events', [EventController::class, 'index'])->name('events.index');
    Route::get('/events/{event:slug}', [EventController::class, 'show'])->name('events.show');
    Route::get('/search', [SearchController::class, 'index'])->name('search')->middleware('throttle:60,1,search');
    Route::view('/privacy-policy', 'guest.legal.privacy')->name('privacy');
    Route::view('/terms-and-conditions', 'guest.legal.terms')->name('terms');
    Route::view('/cookie-policy', 'guest.legal.cookies')->name('cookies');
    Route::view('/copyright', 'guest.legal.copyright')->name('copyright');
    Route::view('/community-guidelines', 'guest.legal.guidelines')->name('guidelines');
});

// The old addresses of these pages
Route::permanentRedirect('/privacy', '/privacy-policy');
Route::permanentRedirect('/terms', '/terms-and-conditions');

// Rights of the Data Privacy Act: everyone can ask, also without an account
Route::get('/data-privacy-requests', [PrivacyRequestController::class, 'create'])->name('privacy-requests.create');
Route::post('/data-privacy-requests', [PrivacyRequestController::class, 'store'])->middleware('throttle:5,60,privacy')->name('privacy-requests.store');
Route::get('/data-privacy-requests/confirm/{reference}', [PrivacyRequestController::class, 'confirm'])->middleware(['signed:relative', 'throttle:20,1,privacy-confirm'])->name('privacy-requests.confirm');

// The link in the email that checks an address
Route::get('/email/verify/{id}/{hash}', VerifyEmailController::class)->whereNumber('id')->middleware(['signed:relative', 'throttle:20,1,verify'])->name('verification.verify');

// Results for the search box while typing
Route::get('/search/suggest', [SearchController::class, 'suggest'])->name('search.suggest')->middleware('throttle:120,1,suggest');

// Joining an event
Route::get('/events/{event:slug}/sign-in', [EventController::class, 'signIn'])->name('events.sign-in')->middleware('auth');
Route::middleware(['auth', 'roletype:MEMBER', 'throttle:20,1,join'])->group(function () {
    Route::post('/events/{event:slug}/join', [EventController::class, 'join'])->middleware('verified.email')->name('events.join');
    Route::delete('/events/{event:slug}/join', [EventController::class, 'leave'])->name('events.leave');
});

// Machine-readable resources: no session or cookies needed
Route::withoutMiddleware('web')->group(function () {
    Route::get('/sitemap.xml', [DiscoveryController::class, 'sitemap'])->name('sitemap');
    Route::get('/llms.txt', [DiscoveryController::class, 'llms'])->name('llms');
    Route::get('/.well-known/mcp/server-card.json', [DiscoveryController::class, 'card'])->name('mcp.card');
    Route::post('/mcp', McpController::class)->middleware('throttle:60,1,mcp')->name('mcp');
});


Route::get('/{pepsolName}/lesson/{lesson}/quiz/{quiz}', [PepsolQuizController::class, 'showQuiz'])->name('pepsol.quiz.show');
Route::post('/{pepsolName}/lesson/{lesson}/quiz/{quiz}/start', [PepsolQuizController::class, 'startQuiz'])->name('pepsol.quiz.start')->middleware('auth');
Route::get('/{pepsolName}/lesson/{lesson}/quiz/{quiz}/take/{attempt}', [PepsolQuizController::class, 'takeQuiz'])->name('pepsol.quiz.take')->middleware('auth');
Route::post('/{pepsolName}/lesson/{lesson}/quiz/{quiz}/submit/{attempt}', [PepsolQuizController::class, 'submitQuiz'])->name('pepsol.quiz.submit')->middleware('auth');
Route::get('/{pepsolName}/lesson/{lesson}/quiz/{quiz}/result/{attempt}', [PepsolQuizController::class, 'quizResult'])->name('pepsol.quiz.result')->middleware('auth');

Route::post('/pepsol/{pepsolName}/lesson/{lesson}/complete', [PepsolLessonProgressController::class, 'complete'])->name('pepsol.lesson.complete')->middleware('auth');
Route::post('/pepsol/{pepsolName}/lesson/{lesson}/uncomplete', [PepsolLessonProgressController::class, 'uncomplete'])->name('pepsol.lesson.uncomplete')->middleware('auth');



Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:60,1,login')->name('login.submit');

    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->middleware('throttle:20,1,register')->name('register.submit');

    Route::get('/forgot-password', [ForgotPasswordController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'store'])->middleware('throttle:10,1,forgot')->name('password.email');

    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'create'])->name('password.reset');

    Route::post('/reset-password', [ResetPasswordController::class, 'store'])->middleware('throttle:10,1,reset')->name('password.update');

    Route::get('/two-factor', [TwoFactorChallengeController::class, 'create'])->name('two-factor.challenge');
    Route::post('/two-factor', [TwoFactorChallengeController::class, 'store'])->middleware('throttle:20,1,two-factor')->name('two-factor.check');

    Route::get('/auth/google', [GoogleLoginController::class, 'redirectToGoogle'])->name('login.google');
    Route::get('/auth/google/callback', [GoogleLoginController::class, 'handleGoogleCallback']);
});

Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

// Profile for everyone in the back office
Route::middleware(['auth', 'roletype:' . implode(',', User::OFFICE_ROLES)])->group(function () {
    Route::resource('profile', ProfileController::class)->only(['index', 'edit', 'update'])->names('profile');

    Route::prefix('security')->name('security.')->controller(AccountSecurityController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::middleware('throttle:10,1,security')->group(function () {
            Route::put('password', 'password')->name('password');
            Route::post('two-factor', 'enable')->name('two-factor.enable');
            Route::post('two-factor/confirm', 'confirm')->name('two-factor.confirm');
            Route::post('two-factor/recovery-codes', 'recoveryCodes')->name('two-factor.recovery-codes');
            Route::post('two-factor/disable', 'disable')->name('two-factor.disable');
        });
    });
});

// Occupied chairs of a seating plan, for ushering admins and members who usher
Route::middleware(['auth', 'roletype:MEMBER,USHERING'])->group(function () {
    Route::get('seating-plans/{seatingPlan}/seats', [SeatController::class, 'index'])->name('seating-plans.seats');
    Route::put('seating-plans/{seatingPlan}/seats', [SeatController::class, 'update']);
});

// Member Routes

Route::middleware(['auth', 'roletype:MEMBER'])->prefix('member')->name('member.')->group(function () {
    Route::resource('profiles', MProfileController::class)->only(['index', 'edit', 'update']);
    Route::get('certificates/{certificate}', [MCertificateController::class, 'show'])->name('certificates.show');
    Route::get('seating-plans/{seatingPlan}', [MSeatingPlanController::class, 'show'])->name('seating-plans.show');
    Route::post('ministry-application', [MMinistryApplicationController::class, 'store'])->middleware(['verified.email', 'throttle:10,1,apply'])->name('ministry-application.store');
    Route::delete('ministry-application', [MMinistryApplicationController::class, 'destroy'])->name('ministry-application.destroy');
    Route::put('ministry-tasks/{ministry}/{id}', [MMinistryScheduleController::class, 'task'])->whereNumber('id')->name('ministry-tasks.update');
    Route::put('password', [MProfileController::class, 'updatePassword'])->middleware('throttle:6,1,password')->name('password.update');
});


// Leader Routes

Route::middleware(['auth', 'roletype:LEADER'])->prefix('leader')->name('leader.')->group(function () {

    Route::get('/', [LDashboardController::class, 'index'])->name('dashboard.index');
    Route::resource('images', ImageController::class)->except('show');

    Route::resource('events', LEventController::class)->except('destroy');
    Route::get('events-archive', [LEventController::class, 'archived'])->name('events.archived');
    Route::patch('events/{event}/archive', [LEventController::class, 'archive'])->name('events.archive');
    Route::patch('events/{id}/restore', [LEventController::class, 'restore'])->name('events.restore');
    Route::delete('events/{id}/force-delete', [LEventController::class, 'forceDelete'])->name('events.forceDelete');
    Route::get('event-details', [LEventController::class, 'details'])->name('event-details.index');
    Route::get('event-details/{event}', [LEventController::class, 'editDetails'])->name('event-details.edit');
    Route::put('event-details/{event}', [LEventController::class, 'updateDetails'])->name('event-details.update');


    Route::resource('pepsol-categories', LPepsolCategoriesController::class)->except(['show', 'destroy']);
    Route::get('pepsol-categories-archive', [LPepsolCategoriesController::class, 'archived'])->name('pepsol-categories.archived');
    Route::patch('pepsol-categories/{pepsolCategory}/archive', [LPepsolCategoriesController::class, 'archive'])->name('pepsol-categories.archive');
    Route::patch('pepsol-categories/{id}/restore', [LPepsolCategoriesController::class, 'restore'])->name('pepsol-categories.restore');
    Route::delete('pepsol-categories/{id}/force-delete', [LPepsolCategoriesController::class, 'forceDelete'])->name('pepsol-categories.forceDelete');

    Route::resource('pepsol-types', LPepsolTypesController::class)->except(['show', 'destroy']);
    Route::get('pepsol-types-archive', [LPepsolTypesController::class, 'archived'])->name('pepsol-types.archived');
    Route::patch('pepsol-types/{pepsolType}/archive', [LPepsolTypesController::class, 'archive'])->name('pepsol-types.archive');
    Route::patch('pepsol-types/{id}/restore', [LPepsolTypesController::class, 'restore'])->name('pepsol-types.restore');
    Route::delete('pepsol-types/{id}/force-delete', [LPepsolTypesController::class, 'forceDelete'])->name('pepsol-types.forceDelete');




    Route::resource('pepsol', LPepsolController::class)->except('show');

    Route::resource('pepsol-names', LPepsolNameController::class)->except('show');

    Route::resource('pepsol-quiz', LPepsolQuizController::class)->except('show');

    Route::resource('pepsol-results', LPepsolQuizResultController::class)->only(['index', 'show', 'destroy']);


    Route::get('contacts', [LContactController::class, 'index'])->name('contacts.index');
    Route::get('contacts/show/{id}', [LContactController::class, 'show'])->name('contacts.show');
    Route::get('contacts/reply/{id}', [LContactController::class, 'reply'])->name('contacts.reply');
    Route::post('contacts/send-reply/{id}', [LContactController::class, 'sendReply'])->name('contacts.send-reply');
    Route::delete('contacts/{id}', [LContactController::class, 'destroy'])->name('contacts.destroy');

    // Users Routes: leaders edit accounts, only the pastor adds them
    Route::resource('users', UserController::class)->only(['index', 'edit', 'update'])->names('users');

    // Leader Routes
    Route::resource('leaders', LeaderController::class)->only(['index', 'create', 'store', 'edit', 'update'])->names('leaders');
    Route::get('leaders-archive', [LeaderController::class, 'archived'])->name('leaders.archived');
    Route::patch('leaders/{leader}/archive', [LeaderController::class, 'archive'])->name('leaders.archive');
    Route::patch('leaders/{id}/restore', [LeaderController::class, 'restore'])->name('leaders.restore');
    Route::delete('leaders/{id}/force-delete', [LeaderController::class, 'forceDelete'])->name('leaders.forceDelete');

    // Department Routes
    Route::resource('departments', DepartmentController::class)->only(['index', 'create', 'store', 'edit', 'update'])->names('departments');
    Route::get('departments-archive', [DepartmentController::class, 'archived'])->name('departments.archived');
    Route::patch('departments/{department}/archive', [DepartmentController::class, 'archive'])->name('departments.archive');
    Route::patch('departments/{id}/restore', [DepartmentController::class, 'restore'])->name('departments.restore');
    Route::delete('departments/{id}/force-delete', [DepartmentController::class, 'forceDelete'])->name('departments.forceDelete');

    // Ministry Routes
    Route::resource('ministries', MinistryController::class)->only(['index', 'create', 'store', 'edit', 'update'])->names('ministries');
    Route::get('ministries-archive', [MinistryController::class, 'archived'])->name('ministries.archived');
    Route::patch('ministries/{ministry}/archive', [MinistryController::class, 'archive'])->name('ministries.archive');
    Route::patch('ministries/{id}/restore', [MinistryController::class, 'restore'])->name('ministries.restore');
    Route::delete('ministries/{id}/force-delete', [MinistryController::class, 'forceDelete'])->name('ministries.forceDelete');

    // Position Routes
    Route::resource('positions', PositionController::class)->only(['index', 'create', 'store', 'edit', 'update']);
    Route::get('position-archive', [PositionController::class, 'archived'])->name('positions.archived');
    Route::patch('positions/{position}/archive', [PositionController::class, 'archive'])->name('positions.archive');
    Route::patch('positions/{id}/restore', [PositionController::class, 'restore'])->name('positions.restore');
    Route::delete('positions/{id}/force-delete', [PositionController::class, 'forceDelete'])->name('positions.forceDelete');
});


// Pastor-only routes
Route::middleware(['auth', 'roletype:PASTOR'])->prefix('pastor')->name('pastor.')->group(function () {
    Route::get('/', [PDashboardController::class, 'index'])->name('index');
    Route::resource('users', PUserController::class)->only(['index', 'create', 'store', 'edit', 'update']);
});

// Ushering-only routes
Route::middleware(['auth', 'roletype:USHERING', 'weekly'])->prefix('ushering')->name('ushering.')->group(function () {
    Route::get('/', UsheringDashboardController::class)->name('dashboard');

    Route::resource('seating-plans', SeatingPlanController::class)->except('destroy')->parameters(['seating-plans' => 'seatingPlan']);
    Route::get('seating-plans-archive', [SeatingPlanController::class, 'archived'])->name('seating-plans.archived');
    Route::patch('seating-plans/{seatingPlan}/archive', [SeatingPlanController::class, 'archive'])->name('seating-plans.archive');
    Route::patch('seating-plans/{id}/restore', [SeatingPlanController::class, 'restore'])->name('seating-plans.restore');
    Route::delete('seating-plans/{id}/force-delete', [SeatingPlanController::class, 'forceDelete'])->name('seating-plans.forceDelete');

    Route::resource('members', UsheringMemberController::class)->only(['index', 'destroy']);

    // Members who want to join the ushering ministry
    Route::resource('applications', ApplicationController::class)->only(['index', 'show']);
    Route::put('application-settings', [ApplicationController::class, 'opening'])->name('applications.opening');
    Route::put('applications/{application}/interview', [ApplicationController::class, 'interview'])->name('applications.interview');
    Route::put('applications/{application}/accept', [ApplicationController::class, 'accept'])->name('applications.accept');
    Route::put('applications/{application}/decline', [ApplicationController::class, 'decline'])->name('applications.decline');
});

// Staff-only routes
Route::middleware(['auth', 'roletype:STAFF'])->prefix('staff')->name('staff.')->group(function () {
    Route::get('/', [FinanceDashboardController::class, 'index'])->name('index');

    // Applications to the Finance Ministry
    Route::resource('applications', StaffApplicationController::class)->only(['index', 'show']);
    Route::put('application-settings', [StaffApplicationController::class, 'opening'])->name('applications.opening');
    Route::put('applications/{application}/interview', [StaffApplicationController::class, 'interview'])->name('applications.interview');
    Route::put('applications/{application}/accept', [StaffApplicationController::class, 'accept'])->name('applications.accept');
    Route::put('applications/{application}/decline', [StaffApplicationController::class, 'decline'])->name('applications.decline');

    // Revenue Type Routes
    Route::resource('revenue-types', RevenueTypeController::class)->only(['index', 'create', 'store', 'edit', 'update'])->names('revenue-types');
    Route::get('revenue-types-archive', [RevenueTypeController::class, 'archived'])->name('revenue-types.archived');
    Route::patch('revenue-types/{revenueType}/archive', [RevenueTypeController::class, 'archive'])->name('revenue-types.archive');
    Route::patch('revenue-type/{id}/restore', [RevenueTypeController::class, 'restore'])->name('revenue-types.restore');
    Route::delete('revenue-type/{id}/delete', [RevenueTypeController::class, 'forceDelete'])->name('revenue-type.forceDelete');

    // Revenue Routes
    Route::resource('revenues', RevenueController::class)->only(['index', 'create', 'store', 'edit', 'update'])->names('revenues');
    Route::get('revenues-archive', [RevenueController::class, 'archived'])->name('revenues.archived');
    Route::patch('revenues/{revenue}/archive', [RevenueController::class, 'archive'])->name('revenues.archive');
    Route::patch('revenues/{id}/restore', [RevenueController::class, 'restore'])->name('revenues.restore');
    Route::delete('revenues/{id}/force-delete', [RevenueController::class, 'forceDelete'])->name('revenues.forceDelete');

    // Expense Category Routes
    Route::get('expense-category/archive',  [ExpenseCategoryController::class, 'archived'])->name('expense-categories.archived');
    Route::patch('expense-category/{expenseCategory}/archive', [ExpenseCategoryController::class, 'archive'])->name('expense-categories.archive');
    Route::patch('expense-category/{id}/restore', [ExpenseCategoryController::class, 'restore'])->name('expense-categories.restore');
    Route::delete('expense-category/{id}/force-delete', [ExpenseCategoryController::class, 'forceDelete'])->name('expense-categories.forceDelete');
    Route::resource('expense-category', ExpenseCategoryController::class)->only(['index', 'create', 'store', 'edit', 'update'])->names('expense-categories');

    // Categories Routes
    Route::resource('categories', CategoryController::class)->only(['index', 'create', 'store', 'edit', 'update']);
    Route::get('category-archive', [CategoryController::class, 'archived'])->name('categories.archived');
    Route::patch('category/{category}/archive', [CategoryController::class, 'archive'])->name('categories.archive');
    Route::patch('category/{id}/restore', [CategoryController::class, 'restore'])->name('categories.restore');
    Route::delete('category/{id}/force-delete', [CategoryController::class, 'forceDelete'])->name('categories.forceDelete');

    // Expenses Routes
    Route::resource('expenses', ExpenseController::class)->only(['index', 'create', 'store', 'edit', 'update']);
    Route::get('expense-archive', [ExpenseController::class, 'archived'])->name('expenses.archived');
    Route::patch('expense/{expense}/archive', [ExpenseController::class, 'archive'])->name('expenses.archive');
    Route::patch('expense/{id}/restore', [ExpenseController::class, 'restore'])->name('expenses.restore');
    Route::delete('expense/{id}/force-delete', [ExpenseController::class, 'forceDelete'])->name('expenses.forceDelete');

    // Dashboard
    Route::resource('finance-dashboard', FinanceDashboardController::class)->only(['index'])->names('finance-dashboard');

    // Images


    // Signatures
    Route::resource('signatures', SignatureController::class)->only(['index', 'create', 'store', 'edit', 'update']);
    Route::get('signatures-archives', [SignatureController::class, 'archived'])->name('signatures.archived');
    Route::patch('signatures/{signature}/archive', [SignatureController::class, 'archive'])->name('signatures.archive');
    Route::patch('signatures/{id}/restore', [SignatureController::class, 'restore'])->name('signatures.restore');
    Route::delete('signatures/{id}/force-delete', [SignatureController::class, 'forceDelete'])->name('signatures.forceDelete');

    // Reports for Expenses
    Route::get('/expense-reports', [ExpenseReportController::class, 'index'])->name('expense-reports.index');
    // Reports for Revenues
    Route::get('revenue-reports', [RevenueReportController::class, 'index'])->name('revenue-reports.index');
    // Reports for Both
    Route::get('finance-reports', [FinanceReportController::class, 'index'])->name('finance-reports.index');


    // Expenses PDF
    Route::get('expense-reports/pdf', [ExpensePDFController::class, 'index'])->name('expense-reports.pdf');
    // Revenues PDF
    Route::get('revenues-reports/pdf', [RevenuePDFController::class, 'index'])->name('revenues-reports.pdf');
    // Finance PDF
    Route::get('finance-report/pdf', [FinancePDFController::class, 'index'])->name('finance-report.pdf');


    // Revenue Cash Count
    Route::resource('revenue-cash-counts', RevenueCashCountController::class)->only(['index', 'create', 'store', 'edit', 'update']);
    Route::get('revenueCashCount', [RevenueCashCountController::class, 'archived'])->name('revenue-cash-counts.archived');
    Route::patch('revenueCashCounts/{revenueCashCounts}/archived', [RevenueCashCountController::class, 'archive'])->name('revenue-cash-counts.archive');
    Route::patch('revenueCashCounts/{id}/restore', [RevenueCashCountController::class, 'restore'])->name('revenue-cash-counts.restore');
    Route::delete('revenueCashCounts/{id}/force-delete', [RevenueCashCountController::class, 'forceDelete'])->name('revenue-cash-counts.forceDelete');

    // Admin profile
});

// Ministries: each has its own file
require __DIR__ . '/ministries/music.php';
require __DIR__ . '/ministries/dance.php';
require __DIR__ . '/ministries/media.php';
require __DIR__ . '/ministries/maintenance.php';
require __DIR__ . '/ministries/posterity.php';

// IT and support tickets
require __DIR__ . '/it.php';

// The bell and announcements
require __DIR__ . '/notifications.php';
