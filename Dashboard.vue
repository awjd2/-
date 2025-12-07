<script setup>
import { Head, Link } from '@inertiajs/vue3'
import { ref, defineProps } from 'vue'

// 接收后端传来的统计数据 + 是否管理员
const props = defineProps({
  stats: {
    type: Object,
    default: () => ({}),
  },
  isAdmin: {
    type: Boolean,
    default: false,
  },
})

// 用来输入要查看档案的动物 ID
const animalId = ref(1)
</script>

<template>
  <Head title="控制面板" />

  <div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900">
          <h2 class="text-xl font-bold mb-4">
            你已经登录了！
          </h2>

          <!-- ⭐ 管理员提示 -->
          <div
            v-if="props.isAdmin"
            class="mb-4 p-3 rounded-md bg-yellow-50 border border-yellow-200 text-sm text-yellow-800"
          >
            当前登录身份：<strong>管理员</strong>。你可以在动物档案列表中执行
            <strong>审核通过 / 驳回</strong> 等操作。
          </div>

          <!-- ✅ 统计卡片 -->
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
            <!-- 动物总数 -->
            <div class="bg-indigo-50 border border-indigo-100 rounded-xl p-4">
              <div class="text-sm text-indigo-700">动物总数</div>
              <div class="mt-2 text-2xl font-bold text-indigo-900">
                {{ props.stats.animals_count || 0 }}
              </div>
            </div>

            <!-- 档案总数 -->
            <div class="bg-green-50 border border-green-100 rounded-xl p-4">
              <div class="text-sm text-green-700">档案总数</div>
              <div class="mt-2 text-2xl font-bold text-green-900">
                {{ props.stats.files_count || 0 }}
              </div>
            </div>

            <!-- 今日新增档案 -->
            <div class="bg-yellow-50 border border-yellow-100 rounded-xl p-4">
              <div class="text-sm text-yellow-700">今日新增档案</div>
              <div class="mt-2 text-2xl font-bold text-yellow-900">
                {{ props.stats.today_files || 0 }}
              </div>
            </div>
          </div>

          <p class="mb-6">
            请选择要进行的操作：
          </p>

          <!-- 第一行：两个主要功能按钮 -->
          <div class="flex flex-col sm:flex-row gap-4 mb-8">
            <!-- 按钮 1：去上传 PDF 档案 -->
            <Link
              :href="route('upload.page')"
              class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent
                     rounded-md font-semibold text-xs text-white uppercase tracking-widest
                     hover:bg-blue-500 focus:bg-blue-500 active:bg-blue-700 focus:outline-none
                     focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150"
            >
              上传动物 PDF 档案
            </Link>

            <!-- 按钮 2：查看所有动物 -->
            <Link
              :href="route('animals.index')"
              class="inline-flex items-center px-4 py-2 bg-gray-700 border border-transparent
                     rounded-md font-semibold text-xs text-white uppercase tracking-widest
                     hover:bg-gray-600 focus:bg-gray-600 active:bg-gray-800 focus:outline-none
                     focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150"
            >
              查看所有动物
            </Link>
          </div>

          <!-- 管理员专用：待审核档案入口 -->
          <div v-if="props.isAdmin" class="mb-8">
            <Link
              :href="route('admin.files.pending')"
              class="inline-flex items-center px-4 py-2 bg-purple-600 border border-transparent
                    rounded-md font-semibold text-xs text-white uppercase tracking-widest
                    hover:bg-purple-500 focus:bg-purple-500 active:bg-purple-700 focus:outline-none
                    focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 transition ease-in-out duration-150"
            >
              管理员：查看待审核档案
            </Link>
          </div>

          <!-- 第二行：输入动物 ID 然后查看档案 -->
          <div class="flex flex-col sm:flex-row sm:items-end gap-4 mb-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">
                输入动物 ID：
              </label>
              <input
                type="number"
                v-model="animalId"
                min="1"
                class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                style="width: 160px;"
              >
            </div>

            <Link
              :href="route('files.index', { animalId })"
              class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent
                     rounded-md font-semibold text-xs text-white uppercase tracking-widest
                     hover:bg-green-500 focus:bg-green-500 active:bg-green-700 focus:outline-none
                     focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150"
            >
              查看该动物的 PDF 档案
            </Link>
          </div>

          <!-- 退出登录按钮 -->
          <div class="mt-4">
            <Link
              :href="route('logout')"
              method="post"
              as="button"
              class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent
                     rounded-md font-semibold text-xs text-white uppercase tracking-widest
                     hover:bg-red-500 focus:bg-red-500 active:bg-red-700 focus:outline-none
                     focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150"
            >
              退出登录
            </Link>
          </div>

           


          <p class="mt-4 text-sm text-gray-500">
            现在可以在这里查看统计信息、上传新的档案，或快速跳转到某只动物的档案列表页面。
          </p>
        </div>
      </div>
    </div>
  </div>
</template>
