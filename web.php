<?php
use App\Models\Animal; 
use App\Models\FileRecord;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AnimalController;
use App\Http\Controllers\CareLogController; 
use App\Http\Controllers\FileRecordController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

 

// ---------------------------
// 公共页面：欢迎页
// ---------------------------
Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin'      => Route::has('login'),
        'canRegister'   => Route::has('register'),
        'laravelVersion'=> Application::VERSION,
        'phpVersion'    => PHP_VERSION,
    ]);
});
// 动物列表页：带档案数量统计，并且需要登录后访问
Route::get('/animals', function () {
        // ⭐ 带上每只动物的 files_count 字段
        $animals = Animal::withCount('files')
            ->orderBy('id')
            ->paginate(10);

        return Inertia::render('Animals/Index', [
            'animals' => $animals,
        ]);
    })->name('animals.index');


// ---------------------------
// 登录后首页（控制面板）
// ---------------------------
Route::get('/dashboard', function () {
    // 统计数据
    $stats = [
        'animals_count' => Animal::count(),                          // 动物总数
        'files_count'   => FileRecord::count(),                      // 档案总数
        'today_files'   => FileRecord::whereDate('created_at', now()->toDateString())->count(), // 今日新增档案
        'pending_files'  => FileRecord::where('review_status', 'pending')->count(),
    ];
    $isAdmin = auth()->check() && auth()->id() === 1;
    return Inertia::render('Dashboard', [
        'stats' => $stats,
        'isAdmin' => $isAdmin,
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');


// ---------------------------
// 需要登录的功能
// ---------------------------

Route::middleware('auth')->group(function () {

    // 新增动物
    Route::post('/animals', [AnimalController::class, 'store'])->name('animals.store');

    Route::put('/animals/{animal}', [AnimalController::class, 'update'])
        ->name('animals.update');

    // 删除动物
    Route::delete('/animals/{animal}', [AnimalController::class, 'destroy'])
        ->name('animals.destroy');

    // ① 上传页面：GET，渲染 UploadFile.vue
    Route::get('/upload', function () {
        return Inertia::render('UploadFile');
    })->name('upload.page');

    // ② 上传文件：POST
    Route::post('/files/upload', [FileRecordController::class, 'store'])
        ->name('files.upload');

    // ③ 查看某只动物的 PDF 档案列表
    Route::get('/animals/{animalId}/files', [FileRecordController::class, 'index'])
        ->name('files.index');

    // ④ 删除某条档案
    Route::delete('/files/{id}', [FileRecordController::class, 'destroy'])
        ->name('files.destroy');

    // ⑤ 管理员：查看所有待审核档案列表
    Route::get('/admin/files/pending', [FileRecordController::class, 'pending'])
        ->name('admin.files.pending');

    // ⑥ 管理员：对某条档案执行审核（通过 / 驳回）
    Route::post('/files/{file}/review', [FileRecordController::class, 'review'])
        ->name('files.review');

    // 个人资料相关（Laravel 自带）
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /*
     |---------------------------------------------
     | 护理记录相关路由
     |---------------------------------------------
     */

    // 某只动物的护理记录列表 + 页面
    Route::get('/animals/{animal}/care-logs', [CareLogController::class, 'index'])
        ->name('carelogs.index');

    // 给某只动物新增一条护理记录
    Route::post('/animals/{animal}/care-logs', [CareLogController::class, 'store'])
        ->name('carelogs.store');

    // ⭐ 更新一条护理记录（改成 POST /care-logs/{id}/update）
    Route::post('/care-logs/{id}', [CareLogController::class, 'update'])
        ->name('carelogs.update');

    // 删除一条护理记录
    Route::delete('/care-logs/{id}', [CareLogController::class, 'destroy'])
        ->name('carelogs.destroy');
     Route::put('/care-logs/{id}', [CareLogController::class, 'update'])->name('carelogs.update');

    // 顺便检查一下删除路由是否也在
    Route::delete('/care-logs/{id}', [CareLogController::class, 'destroy'])->name('carelogs.destroy');   
});



// 认证路由（注册、登录、忘记密码等）
require __DIR__.'/auth.php';
