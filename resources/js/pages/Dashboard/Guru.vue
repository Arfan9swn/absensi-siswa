<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { route } from '@tightenco/ziggy';
import AppLayout from '@/Layouts/AppLayout.vue';

interface Schedule {
  id: number;
  class: { name: string; major: { code: string; name: string } };
  subject: { name: string };
  day: string;
  start_time: string;
  end_time: string;
  is_weekend: boolean;
  is_filled: boolean;
  attendance_count: number;
  student_count: number;
}

const props = defineProps<{
  schedules: Schedule[];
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

const isToday = (day: string): boolean => {
  const todayIndex = new Date().getDay();
  const dayIndexMap: Record<string, number> = {
    senin: 1, selasa: 2, rabu: 3, kamis: 4, jumat: 5, sabtu: 6, minggu: 0,
  };
  return dayIndexMap[day] === todayIndex;
};
</script>

<template>
  <AppLayout title="Dashboard Guru">
    <template #default>
      <Head title="Dashboard Guru" />

      <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Dashboard Guru</h1>
        <p class="text-gray-600 mt-1">Kelola jadwal dan absensi harian</p>
      </div>

      <div class="mb-6">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-700">
          <span class="w-2 h-2 rounded-full bg-indigo-500"></span>
          {{ today }} ({{ dayLabels[todayDay.toLowerCase()] }})
        </div>
      </div>

      <!-- Today's Schedules -->
      <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
          <h2 class="text-lg font-semibold text-gray-900">Jadwal Hari Ini</h2>
        </div>

        <div v-if="schedules.length === 0" class="px-6 py-12 text-center text-gray-500">
          Tidak ada jadwal mengajar hari ini.
        </div>

        <div v-else class="divide-y divide-gray-200">
          <div v-for="schedule in schedules" :key="schedule.id" class="px-6 py-4 flex items-center justify-between hover:bg-gray-50">
            <div class="flex items-center gap-4">
              <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
              </div>
              <div>
                <p class="text-sm font-medium text-gray-900">{{ schedule.class.name }} - {{ schedule.subject.name }}</p>
                <p class="text-sm text-gray-500">
                  {{ dayLabels[schedule.day] }}, {{ schedule.start_time }} - {{ schedule.end_time }}
                  <span v-if="schedule.is_weekend" class="text-red-500 ml-2">(Libur)</span>
                </p>
              </div>
            </div>
            <div class="flex items-center gap-3">
              <span
                v-if="schedule.is_weekend"
                class="px-2 py-1 rounded text-xs font-medium bg-gray-100 text-gray-500"
              >
                Libur / Tidak Aktif
              </span>
              <span
                v-else-if="schedule.is_filled"
                class="px-2 py-1 rounded text-xs font-medium bg-green-100 text-green-700"
              >
                Sudah Diisi
              </span>
              <span v-else class="px-2 py-1 rounded text-xs font-medium bg-yellow-100 text-yellow-700">
                Belum Diisi
              </span>
              <button
                v-if="!schedule.is_weekend && !schedule.is_filled"
                @click="router.get(route('attendance.create', schedule.id))"
                class="btn-primary px-4 py-2 text-sm font-medium"
              >
                Isi Absensi
              </button>
              <button
                v-else-if="!schedule.is_weekend && schedule.is_filled"
                @click="router.get(route('attendance.edit', schedule.id))"
                class="text-indigo-600 hover:text-indigo-900 text-sm font-medium"
              >
                Edit Absensi
              </button>
            </div>
          </div>
        </div>
      </div>
    </template>
  </AppLayout>
</template>