<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import SourceBadge from '@/Components/Errors/SourceBadge.vue';

interface Props {
  status: number;
  code: string;
  message: string;
  source: string;
  correlationId?: string;
  details?: unknown;
  route?: string;
}

const props = defineProps<Props>();

const headline = computed(() => {
  switch (props.status) {
    case 401: return 'Sesi tidak valid.';
    case 403: return 'Anda tidak memiliki akses ke halaman ini.';
    case 404: return 'Halaman tidak ditemukan.';
    case 419: return 'Sesi kedaluwarsa.';
    case 429: return 'Terlalu banyak permintaan.';
    case 500: return 'Terjadi kesalahan pada server.';
    case 503: return 'Layanan tidak tersedia.';
    default: return 'Terjadi kesalahan.';
  }
});

const explanation = computed(() => {
  switch (props.status) {
    case 401: return 'Silakan periksa kembali NIS/NIP dan password Anda.';
    case 403: return 'Anda tidak berhak mengakses halaman ini.';
    case 404: return 'Halaman yang Anda cari tidak ada atau telah dihapus.';
    case 419: return 'Muat ulang halaman lalu coba lagi.';
    case 429: return 'Tunggu sebentar sebelum mencoba lagi.';
    case 500: return 'Kami mengalami gangguan. Silakan coba lagi nanti.';
    case 503: return 'Layanan sedang dalam pemeliharaan.';
    default: return 'Silakan coba lagi.';
  }
});

const statusVariant = (status: number): string => {
  if (status >= 500) return 'border-red-500 text-red-700';
  if (status === 429) return 'border-amber-500 text-amber-700';
  if (status === 422 || status === 400) return 'border-yellow-500 text-yellow-700';
  if (status === 403) return 'border-orange-500 text-orange-700';
  if (status === 404) return 'border-blue-500 text-blue-700';
  if (status === 401) return 'border-indigo-500 text-indigo-700';
  return 'border-gray-200 text-gray-600';
};

const formatDetail = (value: unknown): string => {
  if (value === null || value === undefined) return '-';
  if (typeof value === 'object') return JSON.stringify(value, null, 2);
  return String(value);
};
</script>

<template>
  <AppLayout :title="`${headline} - Absensi Siswa`">
    <template #default>
      <Head :title="`${headline} - Absensi Siswa`" />

      <div class="min-h-screen bg-gray-100 flex flex-col justify-center items-center py-12 sm:px-6 lg:px-8">
        <div class="sm:mx-auto sm:w-full sm:max-w-md">
          <div class="bg-white py-8 px-4 shadow-2xl sm:rounded-2xl sm:px-10 sm:py-12">
            <div class="flex-shrink-0 inline-flex items-center justify-center w-16 h-16 rounded-full bg-red-50 mb-4">
              <svg class="w-8 h-8 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
              </svg>
            </div>

            <h1 class="text-3xl font-bold text-gray-900 text-center">{{ headline }}</h1>
            <p class="mt-2 text-gray-600 text-center">{{ explanation }}</p>

            <div class="mt-8">
              <div class="flex items-center gap-2 mb-1">
                <SourceBadge :source="props.source" />
                <span :class="statusVariant(props.status)">{{ props.status }}</span>
              </div>

              <div class="mt-4 pt-4 border-t border-gray-100 text-sm text-gray-600 space-y-2 bg-gray-50 rounded-lg p-3">
                <div class="flex justify-between">
                  <span class="font-semibold text-gray-800">Kode</span>
                  <span class="break-all">{{ props.code }}</span>
                </div>
                <div v-if="props.correlationId" class="flex justify-between">
                  <span class="font-semibold text-gray-800">Kode Korelasi</span>
                  <span class="break-all text-xs">{{ props.correlationId }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="font-semibold text-gray-800">Rute</span>
                  <span class="break-all text-xs">{{ props.route ?? '-' }}</span>
                </div>
                <div v-if="props.details" class="flex justify-between">
                  <span class="font-semibold text-gray-800">Detail</span>
                  <pre class="break-all text-[10px]">{{ formatDetail(props.details) }}</pre>
                </div>
              </div>

              <div class="mt-6 flex items-center gap-3">
                <button
                  @click="navigator.clipboard.writeText(JSON.stringify({ message: props.message, source: props.source, code: props.code, status: props.status, correlation_id: props.correlationId, route: props.route, detail: props.details }, null, 2)).then(() => { copied = true; setTimeout(() => copied = false, 1500); })"
                  :class="copied ? 'bg-green-100 text-green-700' : 'bg-indigo-50 text-indigo-600'"
                  class="text-xs flex items-center gap-1 px-3 py-1.5 rounded border border-transparent hover:bg-indigo-100 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                  :aria-label="copied ? 'Detail disalin' : 'Salin detail ke clipboard'"
                >
                  <span>{{ copied ? 'Detail disalin' : 'Salin Detail' }}</span>
                </button>
                <Link :href="'/dashboard'" class="text-xs px-3 py-1.5 rounded border border-transparent bg-indigo-50 text-indigo-600 hover:bg-indigo-100 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                  Kembali ke Dashboard
                </Link>
              </div>
            </div>
          </div>
        </div>
      </div>
    </template>
  </AppLayout>
</template>