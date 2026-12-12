<script setup lang="ts">
import { Head, useForm, Link, router } from '@inertiajs/vue3';
import { route } from '@tightenco/ziggy';
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref } from 'vue';

interface Major { id: number; code: string; name: string; }
interface Class { id: number; name: string; major: Major; }
interface Student { id: number; user: { id: number; name: string; email: string; }; class: Class; nis: string; attendances_count: number; }

const props = defineProps<{
  students: {
    data: Student[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
  };
  classes: Array<{ id: number; name: string; major: { code: string } }>;
}>();

const search = ref('');
const isCreating = ref(false);
const isEditing = ref(false);
const editingStudent = ref<Student | null>(null);

const form = useForm({
  name: '',
  email: '',
  password: '',
  password_confirmation: '',
  class_id: '',
  nis: '',
});

const createModal = () => {
  form.reset();
  isCreating.value = true;
};

const editModal = (student: Student) => {
  editingStudent.value = student;
  form.name = student.user.name;
  form.email = student.user.email;
  form.password = '';
  form.password_confirmation = '';
  form.class_id = student.class.id;
  form.nis = student.nis;
  isEditing.value = true;
};

const submit = () => {
  if (isCreating.value) {
    form.post(route('students.store'), {
      onSuccess: () => isCreating.value = false,
    });
  } else if (editingStudent.value) {
    form.put(route('students.update', editingStudent.value.id), {
      onSuccess: () => {
        isEditing.value = false;
        editingStudent.value = null;
      },
    });
  }
};

const confirmDelete = (student: Student) => {
  if (confirm(`Yakin ingin menghapus siswa ${student.user.name}?`)) {
    router.delete(route('students.destroy', student.id));
  }
};

const searchStudents = () => {
  router.get(route('students.index'), { search: search.value }, {
    preserveScroll: true,
    replace: true,
  });
};
</script>

<template>
  <AppLayout title="Siswa">
    <template #default>
      <Head title="Siswa" />

      <div class="mb-6 flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Siswa</h1>
          <p class="text-gray-600 mt-1">Kelola data siswa</p>
        </div>
        <button @click="createModal" class="btn-primary">
          <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
          </svg>
          Tambah Siswa
        </button>
      </div>

      <div class="mb-6">
        <div class="relative max-w-md">
          <input v-model="search" @keyup.enter="searchStudents" type="text" placeholder="Cari siswa..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" />
          <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
        </div>
      </div>

      <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NIS</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kelas</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jurusan</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Absensi</th>
              <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="student in students.data" :key="student.id" class="hover:bg-gray-50">
              <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ student.nis }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ student.user.name }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ student.class.name }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ student.class.major.code }} - {{ student.class.major.name }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ student.attendances_count }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                <button @click="editModal(student)" class="text-indigo-600 hover:text-indigo-900 mr-4">Edit</button>
                <button @click="confirmDelete(student)" class="text-red-600 hover:text-red-900">Hapus</button>
              </td>
            </tr>
            <tr v-if="students.data.length === 0"><td colspan="6" class="px-6 py-12 text-center text-gray-500">Belum ada data siswa</td></tr>
          </tbody>
        </table>

        <div v-if="students.last_page > 1" class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
          <div class="flex-1 flex justify-between sm:hidden">
            <button v-if="students.current_page > 1" @click="router.get(route('students.index'), { page: students.current_page - 1 }, { preserveScroll: true })" class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">Previous</button>
            <button v-if="students.current_page < students.last_page" @click="router.get(route('students.index'), { page: students.current_page + 1 }, { preserveScroll: true })" class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">Next</button>
          </div>
          <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
            <div><p class="text-sm text-gray-700">Menampilkan <span class="font-medium">{{ (students.current_page - 1) * students.per_page + 1 }}</span> sampai <span class="font-medium">{{ Math.min(students.current_page * students.per_page, students.total) }}</span> dari <span class="font-medium">{{ students.total }}</span> hasil</p></div>
            <div><nav class="isolate inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination"><button v-if="students.current_page > 1" @click="router.get(route('students.index'), { page: students.current_page - 1 }, { preserveScroll: true })" class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50"><svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" /></svg></button><template v-for="i in Math.min(5, students.last_page)" :key="i"><button :class="['relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium', i === students.current_page ? 'z-10 bg-indigo-50 text-indigo-600 border-indigo-500' : 'text-gray-500 hover:bg-gray-50']" @click="router.get(route('students.index'), { page: i }, { preserveScroll: true })">{{ i }}</button></template><button v-if="students.current_page < students.last_page" @click="router.get(route('students.index'), { page: students.current_page + 1 }, { preserveScroll: true })" class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50"><svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" /></svg></button></nav></div></div></div>
        </div>

      <!-- Create/Edit Modal -->
      <div v-if="isCreating || isEditing" class="fixed inset-0 z-50 overflow-y-auto" @click.self="isCreating = false; isEditing = false; editingStudent = null">
        <div class="flex min-h-full items-center justify-center p-4 text-center">
          <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
          <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
          <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
              <div class="sm:flex sm:items-start">
                <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                  <h3 class="text-lg leading-6 font-medium text-gray-900">{{ isCreating ? 'Tambah Siswa' : 'Edit Siswa' }}</h3>
                  <div class="mt-4">
                    <div class="mb-4">
                      <label class="block text-sm font-medium text-gray-700">Nama</label>
                      <input v-model="form.name" type="text" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" />
                      <p v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</p>
                    </div>
                    <div class="mb-4">
                      <label class="block text-sm font-medium text-gray-700">Email</label>
                      <input v-model="form.email" type="email" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" />
                      <p v-if="form.errors.email" class="mt-1 text-sm text-red-600">{{ form.errors.email }}</p>
                    </div>
                    <div class="mb-4">
                      <label class="block text-sm font-medium text-gray-700">Kelas</label>
                      <select v-model="form.class_id" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        <option value="">Pilih Kelas</option>
                        <option v-for="cls in classes" :key="cls.id" :value="cls.id">{{ cls.name }} ({{ cls.major.code }})</option>
                      </select>
                      <p v-if="form.errors.class_id" class="mt-1 text-sm text-red-600">{{ form.errors.class_id }}</p>
                    </div>
                    <div class="mb-4">
                      <label class="block text-sm font-medium text-gray-700">NIS</label>
                      <input v-model="form.nis" type="text" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" />
                      <p v-if="form.errors.nis" class="mt-1 text-sm text-red-600">{{ form.errors.nis }}</p>
                    </div>
                    <div class="mb-4" v-if="isCreating">
                      <label class="block text-sm font-medium text-gray-700">Kata Sandi</label>
                      <input v-model="form.password" type="password" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" />
                      <p v-if="form.errors.password" class="mt-1 text-sm text-red-600">{{ form.errors.password }}</p>
                    </div>
                    <div class="mb-4" v-if="isCreating">
                      <label class="block text-sm font-medium text-gray-700">Konfirmasi Kata Sandi</label>
                      <input v-model="form.password_confirmation" type="password" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" />
                      <p v-if="form.errors.password_confirmation" class="mt-1 text-sm text-red-600">{{ form.errors.password_confirmation }}</p>
                    </div>
                  </div>
                </div>
              </div>
              <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse">
                <button type="button" @click="submit" :disabled="form.processing" class="btn-primary w-full inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto">
                  {{ isCreating ? 'Simpan' : 'Perbarui' }}
                </button>
                <button type="button" @click="isCreating = false; isEditing = false; editingStudent = null; form.reset()" class="btn-secondary w-full inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto">
                  Batal
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </template>
  </AppLayout>
</template>
      </div>