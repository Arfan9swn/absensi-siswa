<script setup lang="ts">
import { Head, useForm, Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

interface ScheduleForm {
  class_id: string | number; subject_id: string | number; teacher_id: string | number;
  day: string; start_time: string; end_time: string;
}

const props = defineProps<{
  classes: Array<{ id: number; name: string; major: { code: string } }>;
  subjects: Array<{ id: number; code: string; name: string }>;
  teachers: Array<{ id: number; name: string }>;
  days: Array<{ value: string; label: string }>;
}>();

const form = useForm<ScheduleForm>({
  class_id: '', subject_id: '', teacher_id: '', day: 'senin', start_time: '', end_time: '',
});

const submit = () => {
  form.post('/schedules', { onSuccess: () => router.get('/schedules') });
};
</script>

<template>
  <AppLayout title="Tambah Jadwal">
    <template #default>
      <Head title="Tambah Jadwal - Absensi Siswa" />

      <div class="mb-6 flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Tambah Jadwal</h1>
          <p class="text-gray-600 mt-1">Tambah jadwal pelajaran baru</p>
        </div>
        <Link :href="'/schedules'" class="inline-flex items-center gap-2 px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">Kembali ke Daftar Jadwal</Link>
      </div>

      <div class="max-w-lg">
        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
          <div class="px-4 py-5 sm:p-6">
            <form @submit.prevent="submit" class="space-y-6">
              <div>
                <label for="class_id" class="block text-sm font-medium text-gray-700">Kelas</label>
                <select id="class_id" v-model="form.class_id" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:ring-indigo-500 focus:border-indigo-500" :class="{ 'border-red-500': form.errors.class_id }">
                  <option value="">-- Pilih Kelas --</option>
                  <option v-for="cls in props.classes" :key="cls.id" :value="cls.id">{{ cls.name }} ({{ cls.major.code }})</option>
                </select>
                <p v-if="form.errors.class_id" class="mt-1 text-sm text-red-600">{{ form.errors.class_id }}</p>
              </div>
              <div>
                <label for="subject_id" class="block text-sm font-medium text-gray-700">Mata Pelajaran</label>
                <select id="subject_id" v-model="form.subject_id" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:ring-indigo-500 focus:border-indigo-500" :class="{ 'border-red-500': form.errors.subject_id }">
                  <option value="">-- Pilih Mata Pelajaran --</option>
                  <option v-for="subject in props.subjects" :key="subject.id" :value="subject.id">{{ subject.code }} - {{ subject.name }}</option>
                </select>
                <p v-if="form.errors.subject_id" class="mt-1 text-sm text-red-600">{{ form.errors.subject_id }}</p>
              </div>
              <div>
                <label for="teacher_id" class="block text-sm font-medium text-gray-700">Guru</label>
                <select id="teacher_id" v-model="form.teacher_id" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:ring-indigo-500 focus:border-indigo-500" :class="{ 'border-red-500': form.errors.teacher_id }">
                  <option value="">-- Pilih Guru --</option>
                  <option v-for="teacher in props.teachers" :key="teacher.id" :value="teacher.id">{{ teacher.name }}</option>
                </select>
                <p v-if="form.errors.teacher_id" class="mt-1 text-sm text-red-600">{{ form.errors.teacher_id }}</p>
              </div>
              <div>
                <label for="day" class="block text-sm font-medium text-gray-700">Hari</label>
                <select id="day" v-model="form.day" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:ring-indigo-500 focus:border-indigo-500" :class="{ 'border-red-500': form.errors.day }">
                  <option v-for="d in props.days" :key="d.value" :value="d.value">{{ d.label }}</option>
                </select>
                <p v-if="form.errors.day" class="mt-1 text-sm text-red-600">{{ form.errors.day }}</p>
              </div>
              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label for="start_time" class="block text-sm font-medium text-gray-700">Jam Mulai</label>
                  <input id="start_time" v-model="form.start_time" type="time" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:ring-indigo-500 focus:border-indigo-500" :class="{ 'border-red-500': form.errors.start_time }" />
                  <p v-if="form.errors.start_time" class="mt-1 text-sm text-red-600">{{ form.errors.start_time }}</p>
                </div>
                <div>
                  <label for="end_time" class="block text-sm font-medium text-gray-700">Jam Selesai</label>
                  <input id="end_time" v-model="form.end_time" type="time" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:ring-indigo-500 focus:border-indigo-500" :class="{ 'border-red-500': form.errors.end_time }" />
                  <p v-if="form.errors.end_time" class="mt-1 text-sm text-red-600">{{ form.errors.end_time }}</p>
                </div>
              </div>
            </form>
          </div>
          <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse sm:items-center">
            <button type="button" @click="submit" :disabled="form.processing" class="ml-3 inline-flex w-full justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-sm font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm">Simpan</button>
            <Link :href="'/schedules'" class="mt-3 inline-flex w-full justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:w-auto sm:text-sm">Batal</Link>
          </div>
        </div>
      </div>
    </template>
  </AppLayout>
</template>