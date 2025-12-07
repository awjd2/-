<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3'; // 引入 Head
import { ref, computed } from 'vue'
import axios from 'axios'

// 接收后端传来的动物信息和护理记录
const props = defineProps({
  animal: Object,
  logs: Array // 注意：如果你后端分页了，这里可能需要改成 Object 并处理 logs.data
})

// ------------ 表单相关（新增 / 编辑） ------------

// 表单数据
const form = ref({
  care_date: new Date().toISOString().slice(0, 10),
  type: '例行检查',
  notes: '',
  weight: '',
  temperature: '',
  next_visit_at: '',
})

// 当前是否在编辑模式（null = 新增，非 null = 正在编辑的记录 ID）
const editingId = ref(null)

const submitting = ref(false)
const msg = ref('')

// 重置表单为“新增”状态
const resetForm = () => {
  editingId.value = null
  form.value = {
    care_date: new Date().toISOString().slice(0, 10),
    type: '例行检查',
    notes: '',
    weight: '',
    temperature: '',
    next_visit_at: '',
  }
}

// 点击“编辑”某条记录
// resources/js/Pages/Animals/CareLogs.vue

const startEdit = (log) => {
  editingId.value = log.id;
  
  // ⭐ 核心修复：处理日期格式
  // 如果 log.care_date 有值，用 split('T')[0] 把它截断成 2025-12-07
  // 如果没有值，则默认为今天
  let rawDate = log.care_date;
  if (rawDate && rawDate.includes('T')) {
      rawDate = rawDate.split('T')[0];
  }

  form.value = {
    care_date: rawDate ?? new Date().toISOString().slice(0, 10),
    type: log.type ?? '例行检查',
    notes: log.notes ?? '',
    weight: log.weight ?? '',
    temperature: log.temperature ?? '',
    // 下次复诊时间保持原样逻辑即可
    next_visit_at: log.next_visit_at
      ? log.next_visit_at.replace(' ', 'T').slice(0, 16)
      : '',
  };
};

// 取消编辑，恢复到新增模式
const cancelEdit = () => {
  resetForm()
}

// 提交表单（新增 / 编辑）
const submit = async () => {
  submitting.value = true
  msg.value = ''

  try {
    const payload = { ...form.value }

    if (editingId.value) {
      // ⭐ 编辑
      const url = `/care-logs/${editingId.value}?_method=PUT`
      await axios.post(url, payload)
    } else {
      // ⭐ 新增
      const url = `/animals/${props.animal.id}/care-logs`
      await axios.post(url, payload)
    }

    // 成功后刷新页面
    location.reload()
  } catch (e) {
    console.error('提交出错:', e)
    msg.value = '提交失败，请检查表单或稍后再试'
  } finally {
    submitting.value = false
  }
}

// 删除记录
const removeLog = async (id) => {
  if (!confirm('确定删除该条记录？')) return

  try {
    const url = `/care-logs/${id}?_method=DELETE`
    await axios.post(url)
    location.reload()
  } catch (e) {
    console.error('删除失败:', e)
    alert('删除失败，请稍后再试')
  }
}

// ------------ 列表筛选相关 ------------
const filterType = ref('全部')
const filterKeyword = ref('')

// 计算筛选后的护理记录
const filteredLogs = computed(() => {
  // 如果后端是分页数据，请用 props.logs.data；如果是直接数组，用 props.logs
  const list = props.logs.data ?? props.logs ?? [] 
  const kw = filterKeyword.value.trim().toLowerCase()

  return list.filter((log) => {
    const matchType = filterType.value === '全部' || log.type === filterType.value
    const typeText = (log.type ?? '').toLowerCase()
    const notes = (log.notes ?? '').toLowerCase()
    const matchKeyword = !kw || typeText.includes(kw) || notes.includes(kw)
    return matchType && matchKeyword
  })
})
</script>

<template>
  <Head :title="`${props.animal.name} - 护理记录`" />

  <AuthenticatedLayout>
    <template #header>
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            护理记录管理
        </h2>
    </template>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <div class="mb-4">
                <Link href="/animals" class="text-blue-600 hover:text-blue-800">
                    &larr; 返回动物列表
                </Link>
                </div>

                <h2 class="text-xl font-bold mb-6">
                {{ animal.name ?? `#${animal.id}` }} <span class="text-sm font-normal text-gray-500">({{ animal.species }})</span>
                </h2>

                <div class="border rounded p-4 mb-8 bg-gray-50">
                <div class="font-semibold mb-4 text-lg border-b pb-2">
                    {{ editingId ? `编辑记录 (ID: ${editingId})` : '新增护理记录' }}
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">日期</label>
                        <input type="date" v-model="form.care_date" class="border-gray-300 rounded shadow-sm w-full" />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">类型</label>
                        <select v-model="form.type" class="border-gray-300 rounded shadow-sm w-full">
                            <option value="例行检查">例行检查</option>
                            <option value="疫苗">疫苗</option>
                            <option value="治疗">治疗</option>
                            <option value="其他">其他</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">体重 (kg)</label>
                        <input type="number" step="0.01" v-model="form.weight" class="border-gray-300 rounded shadow-sm w-full" />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">体温 (℃)</label>
                        <input type="number" step="0.1" v-model="form.temperature" class="border-gray-300 rounded shadow-sm w-full" />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">下次复诊时间</label>
                        <input type="datetime-local" v-model="form.next_visit_at" class="border-gray-300 rounded shadow-sm w-full" />
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">备注</label>
                        <textarea v-model="form.notes" rows="3" class="border-gray-300 rounded shadow-sm w-full" placeholder="描述检查/用药/注意事项等…"></textarea>
                    </div>
                </div>

                <div class="mt-4 flex items-center gap-3">
                    <button 
                        :disabled="submitting" 
                        @click="submit" 
                        class="px-4 py-2 rounded text-white bg-green-600 hover:bg-green-700 transition"
                    >
                        {{ submitting ? '提交中...' : (editingId ? '保存修改' : '提交') }}
                    </button>

                    <button 
                        v-if="editingId" 
                        type="button" 
                        @click="cancelEdit" 
                        class="px-4 py-2 rounded text-gray-700 border border-gray-300 hover:bg-gray-100"
                    >
                        取消编辑
                    </button>

                    <span class="text-rose-600 text-sm">{{ msg }}</span>
                </div>
                </div>

                <div class="mb-4 flex flex-wrap gap-4 items-center bg-gray-50 p-3 rounded">
                    <div class="flex items-center">
                        <span class="text-sm text-gray-600 mr-2">筛选类型:</span>
                        <select v-model="filterType" class="border-gray-300 rounded text-sm py-1">
                            <option value="全部">全部</option>
                            <option value="例行检查">例行检查</option>
                            <option value="疫苗">疫苗</option>
                            <option value="治疗">治疗</option>
                            <option value="其他">其他</option>
                        </select>
                    </div>
                    <div class="flex items-center">
                        <span class="text-sm text-gray-600 mr-2">关键字:</span>
                        <input v-model="filterKeyword" type="text" placeholder="搜索备注..." class="border-gray-300 rounded text-sm py-1 w-48" />
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border border-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                            <th class="border p-2 text-left">日期</th>
                            <th class="border p-2 text-left">类型</th>
                            <th class="border p-2 text-left">体重/体温</th>
                            <th class="border p-2 text-left">备注</th>
                            <th class="border p-2 text-left">下次复诊</th>
                            <th class="border p-2 text-left">操作</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="log in filteredLogs" :key="log.id" class="hover:bg-gray-50">
                                <td class="border p-2 whitespace-nowrap">{{ log.care_date }}</td>
                                <td class="border p-2">
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold"
                                        :class="{
                                            'bg-blue-100 text-blue-800': log.type === '例行检查',
                                            'bg-yellow-100 text-yellow-800': log.type === '疫苗',
                                            'bg-red-100 text-red-800': log.type === '治疗',
                                            'bg-gray-100 text-gray-800': log.type === '其他'
                                        }">
                                        {{ log.type }}
                                    </span>
                                </td>
                                <td class="border p-2 text-sm">
                                    <div v-if="log.weight">⚖️ {{ log.weight }}kg</div>
                                    <div v-if="log.temperature">🌡️ {{ log.temperature }}℃</div>
                                </td>
                                <td class="border p-2 max-w-xs truncate" :title="log.notes">{{ log.notes || '—' }}</td>
                                <td class="border p-2 text-sm text-gray-600">{{ log.next_visit_at ?? '—' }}</td>
                                <td class="border p-2 space-x-2 whitespace-nowrap">
                                    <button @click="startEdit(log)" class="text-blue-600 hover:underline">编辑</button>
                                    <button @click="removeLog(log.id)" class="text-red-600 hover:underline">删除</button>
                                </td>
                            </tr>
                            <tr v-if="!filteredLogs || filteredLogs.length === 0">
                                <td colspan="6" class="text-center text-gray-500 p-8">暂无相关记录</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
  </AuthenticatedLayout>
</template>