<script setup lang="ts">
import { Head, useForm, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref } from 'vue';

interface Major {
  id: number;
  code: string;
  name: string;
}

interface Teacher {
  id: number;
  name: string;
}

interface ClassRecord {
  id: number;
  name: string;
  major: Major;
  homeroom_teacher: { id: number; user?: { name: string } } | null;
  students_count: number;
}

const props = defineProps<{
  classes: {
    data: ClassRecord[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
  };
  majors: Major[];
  teachers: Teacher[];
}>();

const isCreating = ref(false);
const isEditing = ref(false);
const editingClass = ref<ClassRecord | null>(null);

const form = useForm({
  name: '',
  major_id: '' as number | '',
  homeroom_teacher_id: '' as number | '',
});

const closeForm = () => {
  isCreating.value = false;
  isEditing.value = false;
  editingClass.value = null;
  form.reset();
  form.clearErrors();
};

const createModal = () => {
  closeForm();
  isCreating.value = true;
};

const editModal = (classRecord: ClassRecord) => {
  closeForm();
  editingClass.value = classRecord;
  form.name = classRecord.name;
  form.major_id = classRecord.major.id;
  form.homeroom_teacher_id = classRecord.homeroom_teacher?.id ?? '';
  isEditing.value = true;
};

const submit = () => {
  if (isCreating.value) {
    form.post('/classes', { onSuccess: closeForm });
    return;
  }

  if (isEditing.value && editingClass.value) {
    form.put(`/classes/${editingClass.value.id}`, { onSuccess: closeForm });
  }
};

const confirmDelete = (classRecord: ClassRecord) => {
  if (confirm(`Yakin ingin menghapus kelas ${classRecord.name}?`)) {
    router.delete(`/classes/${classRecord.id}`);
  }
};
</script>

<template>
  <AppLayout title="Kelas">
    <Head title="Kelas" />

    <div class="mb-6 flex items-center justify-between gap-4">
      <div>
        <h1 class="text-2xl font-bold text-gray-900">Kelas</h1>
        <p class="mt-1 text-gray-600">Kelola data kelas</p>
      </div>
      <button
        type="button"
        @click="createModal"
        class="inline-flex items-center gap-2 rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
      >
        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        Tambah Kelas
      </button>
    </div>

    <div class="overflow-hidden rounded-lg bg-white shadow">
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Nama Kelas</th>
              <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Jurusan</th>
              <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Wali Kelas</th>
              <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Jumlah Siswa</th>
              <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200 bg-white">
            <tr v-for="classRecord in props.classes.data" :key="classRecord.id" class="hover:bg-gray-50">
              <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-gray-900">{{ classRecord.name }}</td>
              <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-700">{{ classRecord.major.code }} - {{ classRecord.major.name }}</td>
              <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-700">{{ classRecord.homeroom_teacher?.user?.name ?? '-' }}</td>
              <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">{{ classRecord.students_count }}</td>
              <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-medium">
                <button type="button" @click="editModal(classRecord)" class="mr-4 text-indigo-600 hover:text-indigo-900">Edit</button>
                <button type="button" @click="confirmDelete(classRecord)" class="text-red-600 hover:text-red-900">Hapus</button>
              </td>
            </tr>
            <tr v-if="props.classes.data.length === 0">
              <td colspan="5" class="px-6 py-12 text-center text-gray-500">Belum ada data kelas</td>
            </tr>
          </tbody>
        </table>
      </div>

      <div v-if="props.classes.last_page > 1" class="flex items-center justify-between border-t border-gray-200 px-4 py-3 sm:px-6">
        <p class="text-sm text-gray-700">
          Menampilkan {{ (props.classes.current_page - 1) * props.classes.per_page + 1 }} sampai
          {{ Math.min(props.classes.current_page * props.classes.per_page, props.classes.total) }} dari {{ props.classes.total }} hasil
        </p>
        <div class="flex gap-2">
          <button
            v-if="props.classes.current_page > 1"
            type="button"
            @click="router.get('/classes', { page: props.classes.current_page - 1 }, { preserveScroll: true })"
            class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 hover:bg-gray-50"
          >Sebelumnya</button>
          <button
            v-if="props.classes.current_page < props.classes.last_page"
            type="button"
            @click="router.get('/classes', { page: props.classes.current_page + 1 }, { preserveScroll: true })"
            class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 hover:bg-gray-50"
          >Berikutnya</button>
        </div>
      </div>
    </div>

    <div v-if="isCreating || isEditing" class="fixed inset-0 z-50 overflow-y-auto" @click.self="closeForm">
      <div class="flex min-h-full items-center justify-center p-4">
        <div class="fixed inset-0 bg-gray-900/50" aria-hidden="true"></div>
        <section
          role="dialog"
          aria-modal="true"
          aria-labelledby="class-form-title"
          class="relative z-10 w-full max-w-lg rounded-xl bg-white p-6 text-left shadow-xl sm:p-8"
        >
          <h2 id="class-form-title" class="text-xl font-semibold text-gray-900">
            {{ isCreating ? 'Tambah Kelas' : 'Edit Kelas' }}
          </h2>
          <p class="mt-1 text-sm text-gray-600">Isi nama kelas, jurusan, dan wali kelas.</p>

          <form class="mt-6 space-y-5" @submit.prevent="submit">
            <div>
              <label for="class-name" class="block text-sm font-medium text-gray-700">Nama Kelas</label>
              <input
                id="class-name"
                v-model="form.name"
                type="text"
                required
                maxlength="255"
                placeholder="Contoh: X RPL 1"
                class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                :class="{ 'border-red-500': form.errors.name }"
              />
              <p v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</p>
            </div>

            <div>
              <label for="class-major" class="block text-sm font-medium text-gray-700">Jurusan</label>
              <select
                id="class-major"
                v-model="form.major_id"
                required
                class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                :class="{ 'border-red-500': form.errors.major_id }"
              >
                <option value="">Pilih Jurusan</option>
                <option v-for="major in props.majors" :key="major.id" :value="major.id">{{ major.code }} - {{ major.name }}</option>
              </select>
              <p v-if="form.errors.major_id" class="mt-1 text-sm text-red-600">{{ form.errors.major_id }}</p>
            </div>

            <div>
              <label for="class-homeroom" class="block text-sm font-medium text-gray-700">Wali Kelas</label>
              <select
                id="class-homeroom"
                v-model="form.homeroom_teacher_id"
                class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                :class="{ 'border-red-500': form.errors.homeroom_teacher_id }"
              >
                <option value="">Pilih Wali Kelas (opsional)</option>
                <option v-for="teacher in props.teachers" :key="teacher.id" :value="teacher.id">{{ teacher.name }}</option>
              </select>
              <p v-if="form.errors.homeroom_teacher_id" class="mt-1 text-sm text-red-600">{{ form.errors.homeroom_teacher_id }}</p>
            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-gray-100 pt-5 sm:flex-row sm:justify-end">
              <button
                type="button"
                @click="closeForm"
                class="inline-flex justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
              >Batal</button>
              <button
                type="submit"
                :disabled="form.processing"
                class="inline-flex justify-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
              >
                {{ form.processing ? 'Menyimpan...' : isCreating ? 'Simpan Kelas' : 'Simpan Perubahan' }}
              </button>
            </div>
          </form>
        </section>
      </div>
    </div>
  </AppLayout>
</template>
