<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class AnimalController extends Controller
{
    /**
     * 新增动物 (Store)
     */
// app/Http/Controllers/AnimalController.php

public function store(Request $request)
{
    // 1. 验证数据
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'species' => 'required|string|max:255',
    ]);

    // ⭐ 2. 补充 created_by 字段 (获取当前登录用户的 ID)
    // 确保你的文件头部引入了 Auth: use Illuminate\Support\Facades\Auth; 
    // 或者直接使用帮助函数 auth()
    $validated['created_by'] = auth()->id(); 

    // 3. 创建数据
    Animal::create($validated);

    // 4. 刷新页面或跳转
    return Redirect::back();
}
    /**
     * 更新动物 (Update)
     */
    public function update(Request $request, Animal $animal)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'species' => 'required|string|max:255',
        ]);

        $animal->update($validated);

        return Redirect::back();
    }

    /**
     * 删除动物 (Destroy)
     */
    public function destroy(Animal $animal)
    {
        $animal->delete();
        return Redirect::back();
    }
}