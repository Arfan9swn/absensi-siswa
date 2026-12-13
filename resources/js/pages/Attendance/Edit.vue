<script setup lang="ts">
import { Head, useForm, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import { useFormError } from '@/composables/useFormError';

interface Schedule {
  id: number;
  class: { name: string; major: { code: string; name: string } };
  subject: { name: string };
  teacher: { user: { name: string } };
}

interface Student {
  id: number;
  name: string;
  nis: string;
  status: string;
  note: string | null;
  attendance_id: number;
  is_new: boolean;
}

const props = defineProps<{
  schedule: Schedule;
  students: Student[];
  date: string;
  statuses: { [key: string]: string };
}>();

const form = useForm({
  date: props.date,
  attendances: props.students.map((s) => ({
    student_id: s.id,
    nis: s.nis,
    name: s.name,
    attendance_id: s.attendance_id,
    is_new: s.is_new,
    status: s.status,
    note: s.note ?? '',
  })),
});

const { submit: formSubmit, errors, processing } = useFormError(form);

const submit = () => {
  formSubmit('/attendance/' + props.schedule.id, {
    onSuccess: () => {
      router.get('/attendance');
    },
  });
};
</script>

<template>
  <AppLayout title="Edit Absensi">
    <template #default>
      <Head title="Edit Absensi" />

      <div class="mb-6">
        <div class="flex items-center justify-between">
          <div>
            <h1 class="text-2xl font-bold text-gray-900">Edit Absensi</h1>
            <p class="text-gray-600 mt-1">
              {{ schedule.class.name }} - {{ schedule.subject.name }}
            </p>
          </div>
          <div class="text-right">
            <p class="text-sm font-medium text-gray-900">{{ schedule.class.name }} ({{ schedule.class.major.code }})</p>
            <p class="text-sm text-gray-500">{{ schedule.subject.code }} - {{ schedule.subject.name }}</p>
            <p class="text-sm text-gray-500">{{ schedule.teacher.user.name }}</p>
            <p class="text-sm text-gray-500">{{ props.date }}</p>
          </div>
        </div>
      </div>

      <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
          <h2 class="text-lg font-semibold text-gray-900">Daftar Siswa</h2>
        </div>

        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NIS</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Siswa</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Catatan</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr
                v-for="(student, index) in form.attendances"
                :key="student.student_id"
                class="hover:bg-gray-50"
              >
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ index + 1 }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ student.nis }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ student.name }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm">
                  <select
                    v-model="form.attendances[index].status"
                    class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                  >
                    <option v-for="(label, key) in props.statuses" :key="key" :value="key">
                      {{ label }}
                    </option>
                  </select>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm">
                  <input
                    v-model="form.attendances[index].note"
                    type="text"
                    placeholder="Catatan..."
                    class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                  />
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <div class="bg-white px-6 py-4 border-t border-gray-200">
        <button
          @click="submit"
          :disabled="form.processing"
          class="w-full inline-flex justify-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 sm:ml-3 sm:w-auto"
        >
          Simpan
        </button>
        <button
          @click="router.get('/attendance')"
          class="mt-3 inline-flex w-full justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:ml-3 sm:mt-0 sm:w-auto"
        >
          Batal
        </button>
      </div>
    </template>
  </AppLayout>
</template>