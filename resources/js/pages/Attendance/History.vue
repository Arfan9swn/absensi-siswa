<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

interface Summary {
  masuk: number;
  izin: number;
  sakit: number;
  dispen: number;
  tanpa_keterangan: number;
}

const props = defineProps<{
  attendances: Record<string, any[]>;
  summary: Summary;
  percentage: number;
  start_date: string;
  end_date: string;
}>();

const statusColors: Record<string, string> = {
  tanpa_keterangan: 'bg-gray-100 text-gray-600',
  masuk: 'bg-green-100 text-green-700',
  izin: 'bg-blue-100 text-blue-700',
  sakit: 'bg-red-100 text-red-700',
  dispen: 'bg-purple-100 text-purple-700',
};

const statusLabels: Record<string, string> = {
  tanpa_keterangan: 'Tanpa Keterangan',
  masuk: 'Masuk',
  izin: 'Izin',
  sakit: 'Sakit',
  dispen: 'Dispen',
};
</script>

<template>
  <AppLayout title="Riwayat Absensi">
    <template #default>
      <Head title="Riwayat Absensi" />

      <div class="mb-6 flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Riwayat Absensi</h1>
          <p class="text-gray-600 mt-1">Lihat riwayat kehadiran Anda</p>
        </div>
      </div>

      <!-- Summary Stats -->
      <div class="grid grid-cols-1 gap-5 sm:grid-cols-3 mb-6">
        <div class="bg-white overflow-hidden shadow rounded-lg p-5">
          <div class="flex items-center">
            <div class="flex-shrink-0 w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
              <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <div class="ml-5">
              <dt class="text-sm font-medium text-gray-500 truncate">Hadir</dt>
              <dd class="text-2xl font-bold text-gray-900">{{ summary.masuk }}</dd>
            </div>
          </div>
        </div>
        <div class="bg-white overflow-hidden shadow rounded-lg p-5">
          <div class="flex items-center">
            <div class="flex-shrink-0 w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
              <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <div class="ml-5">
              <dt class="text-sm font-medium text-gray-500 truncate">Sakit</dt>
              <dd class="text-2xl font-bold text-gray-900">{{ summary.sakit }}</dd>
            </div>
          </div>
        </div>
        <div class="bg-white overflow-hidden shadow rounded-lg p-5">
          <div class="flex items-center">
            <div class="flex-shrink-0 w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
              <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <div class="ml-5">
              <dt class="text-sm font-medium text-gray-500 truncate">Persentase</dt>
              <dd class="text-2xl font-bold text-gray-900">{{ percentage }}%</dd>
            </div>
          </div>
        </div>
      </div>

      <!-- Attendance History -->
      <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
          <h2 class="text-lg font-semibold text-gray-900">Riwayat per Tanggal</h2>
        </div>

        <div v-if="Object.keys(attendances).length === 0" class="px-6 py-12 text-center text-gray-500">
          Tidak ada data absensi dalam rentang tanggal ini.
        </div>

        <div v-else class="divide-y divide-gray-200">
          <div v-for="(dayAttendances, date) in attendances" :key="date" class="px-6 py-4">
            <h3 class="text-sm font-semibold text-gray-900 uppercase tracking-wider">{{ date }}</h3>
            <table class="min-w-full mt-2">
              <thead class="bg-gray-50">
                <tr>
                  <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Mata Pelajaran</th>
                  <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Kelas</th>
                  <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                </tr>
              </thead>
              <tbody class="bg-white divide-y divide-gray-200">
                <tr v-for="a in dayAttendances" :key="a.id" class="text-sm">
                  <td class="px-4 py-3 text-gray-900">{{ a.schedule?.subject?.name ?? '-' }}</td>
                  <td class="px-4 py-3 text-gray-900">{{ a.schedule?.class?.name ?? '-' }}</td>
                  <td class="px-4 py-3">
                    <span :class="statusColors[a.status] ?? 'bg-gray-100 text-gray-600'" class="px-2 py-1 rounded-full text-xs font-medium">
                      {{ statusLabels[a.status] ?? a.status }}
                    </span>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </template>
  </AppLayout>
</template>