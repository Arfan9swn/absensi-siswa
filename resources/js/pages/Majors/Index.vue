<script setup lang="ts">
import { Head, useForm, Link, router } from '@inertiajs/vue3';
import { route } from '@tightenco/ziggy';
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref } from 'vue';

interface Major {
  id: number;
  code: string;
  name: string;
  classes_count: number;
}

const props = defineProps<{
  majors: {
    data: Major[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
  };
}>();

const search = ref('');
const isCreating = ref(false);
const isEditing = ref(false);
const editingMajor = ref<Major | null>(null);

const form = useForm({
  code: '',
  name: '',
});

const createModal = () => {
  form.reset();
  isCreating.value = true;
};

const editModal = (major: Major) => {
  editingMajor.value = major;
  form.code = major.code;
  form.name = major.name;
  isEditing.value = true;
};

const submit = () => {
  if (isCreating.value) {
    form.post(route('majors.store'), {
      onSuccess: () => {
        isCreating.value = false;
      },
    });
  } else if (editingMajor.value) {
    form.put(route('majors.update', editingMajor.value.id), {
      onSuccess: () => {
        isEditing.value = false;
        editingMajor.value = null;
      },
    });
  }
};

const confirmDelete = (major: Major) => {
  if (confirm(`Yakin ingin menghapus jurusan ${major.name}?`)) {
    router.delete(route('majors.destroy', major.id));
  }
};

const searchMajors = () => {
  router.get(route('majors.index'), { search: search.value }, {
    preserveScroll: true,
    replace: true,
  });
};
</script>

<template>
  <AppLayout title="Jurusan">
    <template #default>
      <Head title="Jurusan" />

      <div class="mb-6 flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Jurusan</h1>
          <p class="text-gray-600 mt-1">Kelola data jurusan</p>
        </div>
        <button
          @click="createModal"
          class="btn-primary"
        >
          <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
          </svg>
          Tambah Jurusan
        </button>
      </div>

      <div class="mb-6">
        <div class="relative max-w-md">
          <input
            v-model="search"
            @keyup.enter="searchMajors"
            type="text"
            placeholder="Cari jurusan..."
            class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
          />
          <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
          </svg>
        </div>
      </div>

      <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Jurusan</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah Kelas</th>
              <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="major in majors.data" :key="major.id" class="hover:bg-gray-50">
              <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ major.code }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ major.name }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ major.classes_count }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                <button
                  @click="editModal(major)"
                  class="text-indigo-600 hover:text-indigo-900 mr-4"
                >
                  Edit
                </button>
                <button
                  @click="confirmDelete(major)"
                  class="text-red-600 hover:text-red-900"
                >
                  Hapus
                </button>
              </td>
            </tr>
            <tr v-if="majors.data.length === 0">
              <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                Belum ada data jurusan
              </td>
            </tr>
          </tbody>
        </table>

        <div v-if="majors.last_page > 1" class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
          <div class="flex-1 flex justify-between sm:hidden">
            <button
              v-if="majors.current_page > 1"
              @click="router.get(route('majors.index'), { page: majors.current_page - 1 }, { preserveScroll: true })"
              class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50"
            >
              Previous
            </button>
            <button
              v-if="majors.current_page < majors.last_page"
              @click="router.get(route('majors.index'), { page: majors.current_page + 1 }, { preserveScroll: true })"
              class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50"
            >
              Next
            </button>
          </div>
          <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
            <div>
              <p class="text-sm text-gray-700">
                Menampilkan <span class="font-medium">{{ (majors.current_page - 1) * majors.per_page + 1 }}</span>
                sampai <span class="font-medium">{{ Math.min(majors.current_page * majors.per_page, majors.total) }}</span>
                dari <span class="font-medium">{{ majors.total }}</span> hasil
              </p>
            </div>
            <div>
              <nav class="isolate inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination">
                <button
                  v-if="majors.current_page > 1"
                  @click="router.get(route('majors.index'), { page: majors.current_page - 1 }, { preserveScroll: true })"
                  class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50"
                >
                  <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                  </svg>
                </button>
                <template v-for="i in Math.min(5, majors.last_page)" :key="i">
                  <button
                    :class="[
                      'relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium',
                      i === majors.current_page
                        ? 'z-10 bg-indigo-50 text-indigo-600 border-indigo-500'
                        : 'text-gray-500 hover:bg-gray-50'
                    ]"
                    @click="router.get(route('majors.index'), { page: i }, { preserveScroll: true })"
                  >
                    {{ i }}
                  </button>
                </template>
                <button
                  v-if="majors.current_page < majors.last_page"
                  @click="router.get(route('majors.index'), { page: majors.current_page + 1 }, { preserveScroll: true })"
                  class="relative inline-flex items-center px-2 py-2
