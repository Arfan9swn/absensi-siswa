<script setup lang="ts">
import { Head, useForm, Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref } from 'vue';
import DeleteConfirmModal from '@/Components/DeleteConfirmModal.vue';
import { useErrorStore } from '@/stores/errorStore';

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
const isEditing = ref(false);
const editingMajor = ref<Major | null>(null);
const showDeleteModal = ref(false);
const deletingMajor = ref<Major | null>(null);

const form = useForm({
  code: '',
  name: '',
});

const createMajor = () => {
  router.get('/majors/create');
};

const editModal = (major: Major) => {
  editingMajor.value = major;
  form.code = major.code;
  form.name = major.name;
  isEditing.value = true;
};

const submit = () => {
  if (editingMajor.value) {
    const store = useErrorStore();
    form.put('/majors/' + editingMajor.value.id, {
      onSuccess: () => {
        isEditing.value = false;
        editingMajor.value = null;
      },
      onError: (errors) => {
        store.push({
          source: 'backend',
          message: 'Data tidak valid. Periksa kembali isian anda.',
          code: 'VALIDATION_ERROR',
          status: 422,
          route: window.location.pathname,
          details: errors,
        });
      },
    });
  }
};

const openDeleteModal = (major: Major) => {
  deletingMajor.value = major;
  showDeleteModal.value = true;
};

const confirmDelete = () => {
  if (deletingMajor.value) {
    router.delete('/majors/' + deletingMajor.value.id, {
      onError: () => {
        const store = useErrorStore();
        store.push({
          source: 'backend',
          message: 'Gagal menghapus jurusan. Data mungkin masih digunakan.',
          code: 'DELETE_ERROR',
          status: 500,
          route: window.location.pathname,
        });
      },
    });
  }
  showDeleteModal.value = false;
  deletingMajor.value = null;
};

const searchMajors = () => {
  router.get('/majors', { search: search.value }, {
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
          @click="createMajor"
          class="inline-flex items-center gap-2 px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
        >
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
                  @click="openDeleteModal(major)"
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
              @click="router.get('/majors', { page: majors.current_page - 1 }, { preserveScroll: true })"
              class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50"
            >
              Previous
            </button>
            <button
              v-if="majors.current_page < majors.last_page"
              @click="router.get('/majors', { page: majors.current_page + 1 }, { preserveScroll: true })"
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
                  @click="router.get('/majors', { page: majors.current_page - 1 }, { preserveScroll: true })"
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
                    @click="router.get('/majors', { page: i }, { preserveScroll: true })"
                  >
                    {{ i }}
                  </button>
                </template>
                <button
                  v-if="majors.current_page < majors.last_page"
                  @click="router.get('/majors', { page: majors.current_page + 1 }, { preserveScroll: true })"
                  class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50"
                >
                  Next
                </button>
              </nav>
            </div>
          </div>
        </div>
      </div>

      <!-- Edit Modal -->
      <div v-if="isEditing" class="fixed inset-0 z-50 overflow-y-auto" @click.self="isEditing = false; editingMajor = null">
        <div class="flex min-h-full items-center justify-center p-4 text-center">
          <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
          <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
          <div class="relative inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
              <div class="sm:flex sm:items-start">
                <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                  <h3 class="text-lg leading-6 font-medium text-gray-900">Edit Jurusan</h3>
                  <div class="mt-4">
                    <div class="mb-4">
                      <label class="block text-sm font-medium text-gray-700">Kode</label>
                      <input v-model="form.code" type="text" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" />
                      <p v-if="form.errors.code" class="mt-1 text-sm text-red-600">{{ form.errors.code }}</p>
                    </div>
                    <div class="mb-4">
                      <label class="block text-sm font-medium text-gray-700">Nama Jurusan</label>
                      <input v-model="form.name" type="text" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" />
                      <p v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</p>
                    </div>
                  </div>
                </div>
              </div>
              <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse">
                <button type="button" @click="submit" :disabled="form.processing" class="ml-3 inline-flex w-full justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-sm font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm">
                  Perbarui
                </button>
                <button type="button" @click="isEditing = false; editingMajor = null; form.reset()" class="mt-3 inline-flex w-full justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:w-auto sm:text-sm">
                  Batal
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Delete Modal -->
      <DeleteConfirmModal
        :show="showDeleteModal"
        :item-name="deletingMajor?.name ?? ''"
        item-type="jurusan"
        @confirm="confirmDelete"
        @cancel="showDeleteModal = false; deletingMajor = null"
      />
    </template>
  </AppLayout>
</template>
