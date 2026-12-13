<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref } from 'vue';

interface RecapItem {
  student: { id: number; name: string; nis: string; class: string; major: string };
  total_sessions: number;
  hadir: number;
  izin: number;
  sakit: number;
  dispen: number;
  tanpa_keterangan: number;
  total_hadir: number;
  percentage: number;
}

const props = defineProps<{
  recap: RecapItem[];
  start_date: string;
  end_date: string;
}>();

const formStartDate = ref(props.start_date);
const formEndDate = ref(props.end_date);

const exportCsv = () => {
  const headers = ['NIS', 'Nama Siswa', 'Kelas', 'Jurusan', 'Total Sesi', 'Hadir', 'Izin', 'Sakit', 'Dispen', 'Tanpa Keterangan', 'Persentase'];
  const rows = props.recap.map((r) => [
    r.student.nis,
    r.student.name,
    r.student.class,
    r.student.major,
    r.total_sessions,
    r.hadir,
    r.izin,
    r.sakit,
    r.dispen,
    r.tanpa_keterangan,
    `${r.percentage}%`,
  ]);
  const csvContent = [headers.join(','), ...rows.map((r) => r.join(','))].join('\n');
  const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
  const link = document.createElement('a');
  const url = URL.createObjectURL(blob);
  link.setAttribute('href', url);
  link.setAttribute('download', `rekap_absensi_${props.start_date}_sampai_${props.end_date}.csv`);
  link.style.visibility = 'hidden';
  document.body.appendChild(link);
  link.click();
  document.body.removeChild(link);
};
</script>

<template>
  <AppLayout title="Rekap Absensi">
    <template #default>
      <Head title="Rekap Absensi" />

      <div class="mb-6 flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Rekap Absensi</h1>
          <p class="text-gray-600 mt-1">Laporan kehadiran siswa</p>
        </div>
        <button
          @click="exportCsv"
          :disabled="recap.length === 0"
          class="text-indigo-600 hover:text-indigo-900 text-sm font-medium flex items-center gap-1"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
          </svg>
          Export CSV
        </button>
      </div>

      <!-- Date Filter -->
      <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-6">
        <div class="px-6 py-4">
          <form @submit.prevent="router.get('/attendance/recap', { start_date: formStartDate, end_date: formEndDate }, { preserveScroll: true })">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-4">
              <div>
                <label class="block text-sm font-medium text-gray-700">Dari Tanggal</label>
                <input
                  v-model="formStartDate"
                  type="date"
                  class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700">Sampai Tanggal</label>
                <input
                  v-model="formEndDate"
                  type="date"
                  class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                />
              </div>
              <div class="flex items-end">
                <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:ml-3 sm:w-auto">
                  Tampilkan
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>

      <!-- Recap Table -->
      <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
          <h2 class="text-lg font-semibold text-gray-900">Rekap per Siswa</h2>
        </div>

        <div v-if="recap.length === 0" class="px-6 py-12 text-center text-gray-500">
          Tidak ada data absensi dalam rentang tanggal tersebut.
        </div>

        <table v-else class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NIS</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Siswa</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kelas</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jurusan</th>
              <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Total Sesi</th>
              <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Hadir</th>
              <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Izin</th>
              <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Sakit</th>
              <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Dispen</th>
              <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Tanpa Keterangan</th>
              <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Persentase</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="r in recap" :key="r.student.id" class="hover:bg-gray-50">
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ r.student.nis }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ r.student.name }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ r.student.class }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ r.student.major }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-500">{{ r.total_sessions }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-center text-green-600">{{ r.hadir }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-center text-blue-600">{{ r.izin }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-center text-red-600">{{ r.sakit }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-center text-purple-600">{{ r.dispen }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-500">{{ r.tanpa_keterangan }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-medium text-gray-900">{{ r.percentage }}%</td>
            </tr>
          </tbody>
          <tfoot class="bg-gray-50">
            <tr>
              <td colspan="11" class="px-6 py-3 text-right text-sm font-medium text-gray-900">
                Rentang tanggal: {{ start_date }} sampai {{ end_date }}
              </td>
            </tr>
          </tfoot>
        </table>
      </div>
    </template>
  </AppLayout>
</template>