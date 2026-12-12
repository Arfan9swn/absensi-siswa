<script setup lang="ts">
import { Head, useForm, Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref } from 'vue';

interface Major {
  id: number;
  code: string;
  name: string;
}

interface Teacher {
  id: number;
  user: { name: string };
}

interface Class {
  id: number;
  name: string;
  major: Major;
  homeroom_teacher: Teacher | null;
  students_count: number;
}

const props = defineProps<{
  classes: {
    data: Class[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
  };
  majors: Major[];
  teachers: Teacher[];
}>();

const search = ref('');
const isCreating = ref(false);
const isEditing = ref(false);
const editingClass = ref<Class | null>(null);

const form = useForm({
  name: '',
  major_id: '',
  homeroom_teacher_id: '',
});

const createModal = () => {
  form.reset();
  isCreating.value = true;
};

const editModal = (cls: Class) => {
  editingClass.value = cls;
  form.name = cls.name;
  form.major_id = cls.major.id;
  form.homeroom_teacher_id = cls.homeroom_teacher?.id || '';
  isEditing.value = true;
};

const submit = () => {
  if (isCreating.value) {
    form.post('/classes', { onSuccess: () => isCreating.value = false });
  } else if (editingClass.value) {
    form.put('/classes/' + editingClass.value.id, { onSuccess: () => { isEditing.value = false; editingClass.value = null; } });
  }
};

const confirmDelete = (cls: Class) => {
  if (confirm(`Yakin ingin menghapus kelas ${cls.name}?`)) router.delete('/classes/' + cls.id);
};
</script>

<template>
  <AppLayout title="Kelas">
    <template #default>
      <Head title="Kelas" />

      <div class="mb-6 flex items-center justify-between">
        <div><h1 class="text-2xl font-bold text-gray-900">Kelas</h1><p class="text-gray-600 mt-1">Kelola data kelas</p></div>
        <button @click="createModal" class="btn-primary"><svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>Tambah Kelas</button>
      </div>

      <div class="mb-6"><div class="relative max-w-md"><input v-model="search" @keyup.enter="searchClasses" type="text" placeholder="Cari kelas..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" /><svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg></div></div>

      <div class="bg-white shadow overflow-hidden sm:rounded-lg"><table class="min-w-full divide-y divide-gray-200"><thead class="bg-gray-50"><tr><th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Kelas</th><th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jurusan</th><th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Wali Kelas</th><th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah Siswa</th><th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th></tr></thead><tbody class="bg-white divide-y divide-gray-200"><tr v-for="cls in classes.data" :key="cls.id" class="hover:bg-gray-50"><td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ cls.name }}</td><td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ cls.major.code }} - {{ cls.major.name }}</td><td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ cls.homeroom_teacher?.user?.name || '-' }}</td><td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ cls.students_count }}</td><td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium"><button @click="editModal(cls)" class="text-indigo-600 hover:text-indigo-900 mr-4">Edit</button><button @click="confirmDelete(cls)" class="text-red-600 hover:text-red-900">Hapus</button></td></tr><tr v-if="classes.data.length === 0"><td colspan="5" class="px-6 py-12 text-center text-gray-500">Belum ada data kelas</td></tr></tbody></table><div v-if="classes.last_page > 1" class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6"><div class="flex-1 flex justify-between sm:hidden"><button v-if="classes.current_page > 1" @click="router.get('/classes', { page: classes.current_page - 1 }, { preserveScroll: true })" class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">Previous</button><button v-if="classes.current_page < classes.last_page" @click="router.get('/classes', { page: classes.current_page + 1 }, { preserveScroll: true })" class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">Next</button></div><div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between"><div><p class="text-sm text-gray-700">Menampilkan <span class="font-medium">{{ (classes.current_page - 1) * classes.per_page + 1 }}</span> sampai <span class="font-medium">{{ Math.min(classes.current_page * classes.per_page, classes.total) }}</span> dari <span class="font-medium">{{ classes.total }}</span> hasil</p></div><div><nav class="isolate inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination"><button v-if="classes.current_page > 1" @click="router.get('/classes', { page: classes.current_page - 1 }, { preserveScroll: true })" class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50"><svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" /></svg></button><template v-for="i in Math.min(5, classes.last_page)" :key="i"><button :class="['relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium', i === classes.current_page ? 'z-10 bg-indigo-50 text-indigo-600 border-indigo-500' : 'text-gray-500 hover:bg-gray-50']" @click="router.get('/classes', { page: i }, { preserveScroll: true })">{{ i }}</button></template><button v-if="classes.current_page < classes.last_page" @click="router.get('/classes', { page: classes.current_page + 1 }, { preserveScroll: true })" class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50"><svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" /></svg></button></nav></div></div></div></div>

      <div v-if="isCreating" class="fixed inset-0 z-50 overflow-y-auto" @click.self="isCreating = false"><div class="flex min-h-full items-center justify-center p-4 text-center"><div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div><span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span><div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full"><div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4"><div class="sm:flex sm:items-start"><div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full"><h3 class="text-lg leading-6 font-medium text-gray-900">Tambah Kelas</h3><div class="mt-4"><div class="mb-4"><label class="block text-sm font-medium text-gray-700">Nama Kelas</label><input v-model="form.name" type="text" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" />
                      <p v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</p>
                    </div>
                    <div class="mb-4">
                      <label class="block text-sm font-medium text-gray-700">Jurusan</label>
                      <select v-model="form.major_id" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        <option value="">Pilih Jurusan</option>
                        <option v-for="major in majors" :key="major.id" :value="major.id">{{ major.code }} - {{ major.name }}</option>
                      </select>
                      <p v-if="form.errors.major_id" class="mt-1 text-sm text-red-600">{{ form.errors.major_id }}</p>
                    </div>
                    <div class="mb-4">
                      <label class="block text-sm font-medium text-gray-700">Wali Kelas</label>
                      <select v-model="form.homeroom_teacher_id" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        <option value="">Pilih Wali Kelas</option>
                        <option v-for="teacher in teachers" :key="teacher.id" :value="teacher.id">{{ teacher.user.name }}</option>
                      </select>
                      <p v-if="form.errors.homeroom_teacher_id" class="mt-1 text-sm text-red-600">{{ form.errors.homeroom_teacher_id }}</p>
                    </div>
                  </div>
                </div>
              </div>
              <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse">
                <button type="button" @click="submit" :disabled="form.processing" class="btn-primary w-full inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto">
                  {{ isCreating ? 'Simpan' : 'Perbarui' }}
                </button>
                <button type="button" @click="isCreating = false; isEditing = false; editingClass = null; form.reset()" class="btn-secondary w-full inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto">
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
