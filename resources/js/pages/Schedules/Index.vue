<script setup lang="ts">
import { Head, useForm, Link, router, usePage } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref } from 'vue';
import DeleteConfirmModal from '@/Components/DeleteConfirmModal.vue';
import { useErrorStore } from '@/stores/errorStore';

interface Major { id: number; code: string; name: string; }
interface Class { id: number; name: string; major: Major; }
interface Subject { id: number; code: string; name: string; }
interface Teacher { id: number; user: { name: string }; }
interface Schedule { id: number; class: Class; subject: Subject; teacher: Teacher; day: string; start_time: string; end_time: string; }

const dayLabels: Record<string, string> = {
  senin: 'Senin', selasa: 'Selasa', rabu: 'Rabu', kamis: 'Kamis', jumat: 'Jumat', sabtu: 'Sabtu',
};

const props = defineProps<{
  schedules: { data: Schedule[]; current_page: number; last_page: number; per_page: number; total: number; };
  classes: Class[]; subjects: Subject[]; teachers: Teacher[];
}>();

const page = usePage();
const isAdmin = page.props.auth?.user?.role === 'admin';
const isEditing = ref(false);
const editingSchedule = ref<Schedule | null>(null);
const showDeleteModal = ref(false);
const deletingSchedule = ref<Schedule | null>(null);

const form = useForm({
  class_id: '', subject_id: '', teacher_id: '', day: 'senin', start_time: '', end_time: '',
});

const days = [
  { value: 'senin', label: 'Senin' }, { value: 'selasa', label: 'Selasa' }, { value: 'rabu', label: 'Rabu' },
  { value: 'kamis', label: 'Kamis' }, { value: 'jumat', label: 'Jumat' }, { value: 'sabtu', label: 'Sabtu' },
];

const createSchedule = () => { if (isAdmin) router.get('/schedules/create'); };

const editModal = (schedule: Schedule) => {
  editingSchedule.value = schedule;
  form.class_id = schedule.class.id;
  form.subject_id = schedule.subject.id;
  form.teacher_id = schedule.teacher.id;
  form.day = schedule.day;
  form.start_time = schedule.start_time.substring(0, 5);
  form.end_time = schedule.end_time.substring(0, 5);
  isEditing.value = true;
};

const submit = () => {
  if (editingSchedule.value) {
    const store = useErrorStore();
    form.put('/schedules/' + editingSchedule.value.id, {
      onSuccess: () => { isEditing.value = false; editingSchedule.value = null; },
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

const openDeleteModal = (schedule: Schedule) => {
  deletingSchedule.value = schedule;
  showDeleteModal.value = true;
};

const confirmDelete = () => {
  if (deletingSchedule.value) {
    router.delete('/schedules/' + deletingSchedule.value.id, {
      onError: () => {
        const store = useErrorStore();
        store.push({
          source: 'backend',
          message: 'Gagal menghapus jadwal. Data mungkin masih digunakan.',
          code: 'DELETE_ERROR',
          status: 500,
          route: window.location.pathname,
        });
      },
    });
  }
  showDeleteModal.value = false;
  deletingSchedule.value = null;
};

const searchSchedules = () => {
  router.get('/schedules', { search: search.value }, { preserveScroll: true, replace: true });
};
</script>
<template>
  <AppLayout title="Jadwal">
    <template #default>
      <Head title="Jadwal" />

      <div class="mb-6 flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Jadwal</h1>
          <p class="text-gray-600 mt-1">Kelola jadwal pelajaran</p>
        </div>
        <button v-if="isAdmin" @click="createSchedule" class="inline-flex items-center gap-2 px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
          Tambah Jadwal
        </button>
      </div>

      <div class="mb-6">
        <div class="relative max-w-md">
          <input v-model="search" @keyup.enter="searchSchedules" type="text" placeholder="Cari jadwal..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" />
          <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
        </div>
      </div>

      <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kelas</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mata Pelajaran</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Guru</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Hari</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jam</th>
              <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="schedule in schedules.data" :key="schedule.id" class="hover:bg-gray-50">
              <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ schedule.class.name }} ({{ schedule.class.major.code }})</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ schedule.subject.code }} - {{ schedule.subject.name }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ schedule.teacher.user.name }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ dayLabels[schedule.day] }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ schedule.start_time.substring(0, 5) }} - {{ schedule.end_time.substring(0, 5) }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                <template v-if="isAdmin">
                  <button @click="editModal(schedule)" class="text-indigo-600 hover:text-indigo-900 mr-4">Edit</button>
                  <button @click="openDeleteModal(schedule)" class="text-red-600 hover:text-red-900">Hapus</button>
                </template>
                <span v-else class="text-gray-400">Lihat</span>
              </td>
            </tr>
            <tr v-if="schedules.data.length === 0"><td colspan="6" class="px-6 py-12 text-center text-gray-500">Belum ada data jadwal</td></tr>
          </tbody>
        </table>
        <div v-if="schedules.last_page > 1" class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
          <div class="flex-1 flex justify-between sm:hidden">
            <button v-if="schedules.current_page > 1" @click="router.get('/schedules', { page: schedules.current_page - 1 }, { preserveScroll: true })" class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">Previous</button>
            <button v-if="schedules.current_page < schedules.last_page" @click="router.get('/schedules', { page: schedules.current_page + 1 }, { preserveScroll: true })" class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">Next</button>
          </div>
          <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
            <div><p class="text-sm text-gray-700">Menampilkan <span class="font-medium">{{ (schedules.current_page - 1) * schedules.per_page + 1 }}</span> sampai <span class="font-medium">{{ Math.min(schedules.current_page * schedules.per_page, schedules.total) }}</span> dari <span class="font-medium">{{ schedules.total }}</span> hasil</p></div>
            <div><nav class="isolate inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination"><button v-if="schedules.current_page > 1" @click="router.get('/schedules', { page: schedules.current_page - 1 }, { preserveScroll: true })" class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50"><svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" /></svg></button><template v-for="i in Math.min(5, schedules.last_page)" :key="i"><button :class="['relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium', i === schedules.current_page ? 'z-10 bg-indigo-50 text-indigo-600 border-indigo-500' : 'text-gray-500 hover:bg-gray-50']" @click="router.get('/schedules', { page: i }, { preserveScroll: true })">{{ i }}</button></template><button v-if="schedules.current_page < schedules.last_page" @click="router.get('/schedules', { page: schedules.current_page + 1 }, { preserveScroll: true })" class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50"><svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4-4a1 1 0 01-1.414 0z" clip-rule="evenodd" /></svg></button></nav></div>
          </div>
        </div>
      </div>

      <!-- Edit Modal -->
      <div v-if="isEditing" class="fixed inset-0 z-50 overflow-y-auto" @click.self="isEditing = false; editingSchedule = null">
        <div class="flex min-h-full items-center justify-center p-4 text-center">
          <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
          <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
          <div class="relative inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
              <div class="sm:flex sm:items-start">
                <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                  <h3 class="text-lg leading-6 font-medium text-gray-900">Edit Jadwal</h3>
                  <div class="mt-4">
                    <div class="mb-4">
                      <label class="block text-sm font-medium text-gray-700">Kelas</label>
                      <select v-model="form.class_id" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        <option value="">Pilih Kelas</option>
                        <option v-for="cls in props.classes" :key="cls.id" :value="cls.id">{{ cls.name }} ({{ cls.major.code }})</option>
                      </select>
                      <p v-if="form.errors.class_id" class="mt-1 text-sm text-red-600">{{ form.errors.class_id }}</p>
                    </div>
                    <div class="mb-4">
                      <label class="block text-sm font-medium text-gray-700">Mata Pelajaran</label>
                      <select v-model="form.subject_id" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        <option value="">Pilih Mata Pelajaran</option>
                        <option v-for="subject in props.subjects" :key="subject.id" :value="subject.id">{{ subject.code }} - {{ subject.name }}</option>
                      </select>
                      <p v-if="form.errors.subject_id" class="mt-1 text-sm text-red-600">{{ form.errors.subject_id }}</p>
                    </div>
                    <div class="mb-4">
                      <label class="block text-sm font-medium text-gray-700">Guru</label>
                      <select v-model="form.teacher_id" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        <option value="">Pilih Guru</option>
                        <option v-for="teacher in props.teachers" :key="teacher.id" :value="teacher.id">{{ teacher.user.name }}</option>
                      </select>
                      <p v-if="form.errors.teacher_id" class="mt-1 text-sm text-red-600">{{ form.errors.teacher_id }}</p>
                    </div>
                    <div class="mb-4">
                      <label class="block text-sm font-medium text-gray-700">Hari</label>
                      <select v-model="form.day" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        <option v-for="d in days" :key="d.value" :value="d.value">{{ d.label }}</option>
                      </select>
                      <p v-if="form.errors.day" class="mt-1 text-sm text-red-600">{{ form.errors.day }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                      <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Jam Mulai</label>
                        <input v-model="form.start_time" type="time" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" />
                        <p v-if="form.errors.start_time" class="mt-1 text-sm text-red-600">{{ form.errors.start_time }}</p>
                      </div>
                      <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Jam Selesai</label>
                        <input v-model="form.end_time" type="time" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" />
                        <p v-if="form.errors.end_time" class="mt-1 text-sm text-red-600">{{ form.errors.end_time }}</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse">
                <button type="button" @click="submit" :disabled="form.processing" class="ml-3 inline-flex w-full justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-sm font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm">Perbarui</button>
                <button type="button" @click="isEditing = false; editingSchedule = null; form.reset(); form.day = 'senin'" class="mt-3 inline-flex w-full justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:w-auto sm:text-sm">Batal</button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Delete Modal -->
      <DeleteConfirmModal
        :show="showDeleteModal"
        :item-name="deletingSchedule?.subject.name ?? ''"
        item-type="jadwal"
        @confirm="confirmDelete"
        @cancel="showDeleteModal = false; deletingSchedule = null"
      />
    </template>
  </AppLayout>
</template>