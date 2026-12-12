<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { route } from '@tightenco/ziggy';
import AppLayout from '@/Layouts/AppLayout.vue';

interface Schedule {
  id: number;
  class: { name: string; major: { code: string; name: string } };
  subject: { name: string };
  teacher: { user: { name: string } };
  day: string;
  start_time: string;
  end_time: string;
}

const props = defineProps<{
  schedules: Schedule[];
  filledSchedules: Schedule[];
  today: string;
  todayDay: string;
}>();

const dayLabels: Record<string, string> = {
  senin: 'Senin',
  selasa: 'Selasa',
  rabu: 'Rabu',
  kamis: 'Kamis',
  jumat: 'Jumat',
  sabtu: 'Sabtu',
};
</script>

<template>
  <AppLayout title="Absensi">
    <template #default>
      <Head title="Absensi" />

      <div class="mb-6 flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Absensi</h1>
          <p class="text-gray-600 mt-1">Input kehadiran siswa per jadwal</p>
        </div>
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-700">
          <span class="w-2 h-2 rounded-full bg-indigo-500"></span>
          {{ today }} ({{ dayLabels[todayDay.toLowerCase()] }})
        </div>
      </div>

      <!-- Not Filled Schedules -->
      <div class="mb-6">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
          <h2 class="text-lg font-semibold text-gray-900">Belum Diisi</h2>
          <span class="text-sm font-medium text-yellow-700">
            {{ schedules.length }} jadwal
          </span>
        </div>

        <div v-if="schedules.length === 0" class="px-6 py-12 text-center text-gray-500">
          Semua jadwal hari ini telah diisi.
        </div>

        <table v-else class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kelas</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mata Pelajaran</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Guru</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jam</th>
              <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="schedule in schedules" :key="schedule.id" class="hover:bg-gray-50">
              <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                {{ schedule.class.name }} ({{ schedule.class.major.code }})
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                {{ schedule.subject.name }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                {{ schedule.teacher.user.name }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                {{ schedule.start_time }} - {{ schedule.end_time }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                <button
                  @click="router.get(route('attendance.create', schedule.id))"
                  class="btn-primary px-4 py-2 text-sm font-medium"
                >
                  Isi Absensi
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Filled Schedules -->
      <div>
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
          <h2 class="text-lg font-semibold text-gray-900">Sudah Diisi</h2>
          <span class="text-sm font-medium text-green-700">
            {{ filledSchedules.length }} jadwal
          </span>
        </div>

        <div v-if="filledSchedules.length === 0" class="px-6 py-12 text-center text-gray-500">
          Belum ada jadwal yang diisi hari ini.
        </div>

        <table v-else class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kelas</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mata Pelajaran</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Guru</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jam</th>
              <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="schedule in filledSchedules" :key="schedule.id" class="hover:bg-gray-50">
              <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                {{ schedule.class.name }} ({{ schedule.class.major.code }})
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                {{ schedule.subject.name }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                {{ schedule.teacher.user.name }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                {{ schedule.start_time }} - {{ schedule.end_time }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                <button
                  @click="router.get(route('attendance.edit', schedule.id))"
                  class="text-indigo-600 hover:text-indigo-900 text-sm font-medium"
                >
                  Edit Absensi
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </template>
  </AppLayout>
</template>