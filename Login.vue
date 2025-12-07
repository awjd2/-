<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3'

const form = useForm({
  email: '',
  password: '',
  remember: false,
})

const submit = () => {
  form.post(route('login'), {
    onFinish: () => form.reset('password'),
  })
}
</script>

<template>
  <Head title="用户登录" />

  <div class="min-h-screen flex items-center justify-center bg-gray-100">
    <!-- 外层卡片 -->
    <div class="w-full max-w-md bg-white shadow-md rounded-lg p-8">
      <!-- 标题 -->
      <h2 class="text-2xl font-bold text-center mb-2">
        流浪动物救助与领养管理系统
      </h2>
      <p class="text-sm text-gray-500 text-center mb-6">
        请输入账号和密码登录系统
      </p>

      <!-- 错误提示 -->
      <div v-if="form.errors.email || form.errors.password" class="mb-4">
        <div class="text-sm text-red-600">
          {{ form.errors.email || form.errors.password }}
        </div>
      </div>

      <!-- 表单 -->
      <form @submit.prevent="submit" class="space-y-4">
        <!-- 邮箱 -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">
            登录邮箱
          </label>
          <input
            v-model="form.email"
            type="email"
            required
            autofocus
            class="block w-full rounded-md border-gray-300 shadow-sm
                   focus:border-indigo-500 focus:ring-indigo-500"
            placeholder="请输入注册时使用的邮箱"
          />
        </div>

        <!-- 密码 -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">
            登录密码
          </label>
          <input
            v-model="form.password"
            type="password"
            required
            autocomplete="current-password"
            class="block w-full rounded-md border-gray-300 shadow-sm
                   focus:border-indigo-500 focus:ring-indigo-500"
            placeholder="请输入密码"
          />
        </div>

        <!-- 记住我 + 忘记密码 -->
        <div class="flex items-center justify-between text-sm">
          <label class="inline-flex items-center">
            <input
              v-model="form.remember"
              type="checkbox"
              class="rounded border-gray-300 text-indigo-600 shadow-sm
                     focus:border-indigo-300 focus:ring focus:ring-indigo-200
                     focus:ring-opacity-50"
            />
            <span class="ml-2 text-gray-700">记住我</span>
          </label>

          <Link
            v-if="route().has('password.request')"
            :href="route('password.request')"
            class="text-indigo-600 hover:text-indigo-500"
          >
            忘记密码？
          </Link>
        </div>

        <!-- 登录按钮 -->
        <div class="pt-2">
          <button
            type="submit"
            class="w-full inline-flex justify-center items-center px-4 py-2
                   bg-indigo-600 border border-transparent rounded-md font-semibold
                   text-sm text-white hover:bg-indigo-500 focus:outline-none
                   focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2
                   disabled:opacity-25 transition"
            :disabled="form.processing"
          >
            {{ form.processing ? '登录中...' : '登录' }}
          </button>
        </div>
      </form>

      <!-- 注册入口 -->
      <div class="mt-4 text-center text-sm text-gray-600">
        还没有账号？
        <Link
          v-if="route().has('register')"
          :href="route('register')"
          class="text-indigo-600 hover:text-indigo-500"
        >
          去注册
        </Link>
      </div>
    </div>
  </div>
</template>
