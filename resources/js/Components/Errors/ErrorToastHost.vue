<script setup lang="ts">
import { reactive } from 'vue';
import { useErrorStore, type ErrorToast } from '@/stores/errorStore';
import SourceBadge from './SourceBadge.vue';

const store = useErrorStore();
const visibleToasts = store.visible;
const copyResults = reactive(new Map<string, 'success' | 'error'>());

const sourceIcon = (source: string): string => {
  switch (source) {
    case 'frontend':
      return '<svg class="w-5 h-5 text-amber-600" aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>';
    case 'api':
      return '<svg class="w-5 h-5 text-rose-600" aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"/></svg>';
    case 'backend':
      return '<svg class="w-5 h-5 text-red-600" aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg>';
    case 'database':
      return '<svg class="w-5 h-5 text-purple-600" aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m0 0H3a9 9 0 00-9 9m0 0c0 .65.213 1.263.564 1.81l1.661 1.665c.89.555 1.48 1.406 1.81 1.81l1.665 1.661c.547.351 1.157.564 1.81.564h11c.653 0 1.263-.213 1.81-.564l1.665-1.661c1.156-.722 1.81-1.773 1.81-3.14V9a4.93 4.93 0 00-.355-1.437l-.308-.308c.47-.295.834-.694 1.06-1.177l.623-1.342a2 2 0 000-.294l-.001-.394c0-.734-.31-1.412-.849-1.93l-.796-.796c-.478-.478-.876-.849-1.219-1.219l-.394-.001a2 2 0 00-.294 0l-.394.001c-.343.105-.666.45-.933.849l-.308.308a2 2 0 00-.294.294l-.001.394c0 .734.31 1.412.849 1.93l.796.796c.478.478.876.849 1.219 1.219l.394.001c.156 0 .305.031.454.059l1.342.623c.483.226.882.59 1.177 1.06l1.661 1.665c.555.89 1.406 1.48 1.81 1.81l1.665 1.661c.351.547.564 1.157.564 1.81v11c0 .653-.213 1.263-.564 1.81l-1.665 1.661c-.722 1.156-1.773 1.81-3.14 1.81H9c-.653 0-1.263-.213-1.81-.564l-1.661-1.665c-1.156-.722-1.81-1.773-1.81-3.14V9a4.93 4.93 0 00.355-1.437l.308-.308a2 2 0 00.294-.294l.001-.394c0-.734-.31-1.412-.849-1.93l-.796-.796c-.478-.478-.876-.849-1.219-1.219l-.394-.001a2 2 0 00-.294 0l-.394.001c-.343.105-.666.45-.933.849l-.308.308a2 2 0 00-.294.294l-.001.394c0 .734.31 1.412.849 1.93l.796.796c.478.478.876.849 1.219 1.219l.394.001c.156 0 .305.031.454.059l1.342.623c.483.226.882.59 1.177 1.06l1.661 1.665c.555.89 1.406 1.48 1.81 1.81l1.665 1.661c.351.547.564 1.157.564 1.81v11c0 .653-.213 1.263-.564 1.81l-1.665 1.661c-.722 1.156-1.773 1.81-3.14 1.81H9c-.653 0-1.263-.213-1.81-.564l-1.661-1.665c-1.156-.722-1.81-1.773-1.81-3.14V9a4.93 4.93 0 00.355-1.437l.308-.308a2 2 0 00.294-.294l.001-.394c0-.734-.31-1.412-.849-1.93l-.796-.796c-.478-.478-.876-.849-1.219-1.219l-.394-.001a2 2 0 00-.294 0l-.394.001c-.343.105-.666.45-.933.849l-.308.308a2 2 0 00-.294.294l-.001.394c0 .734.31 1.412.849 1.93l.796.796c.478.478.876.849 1.219 1.219l.394.001c.156 0 .305.031.454.059l1.342.623c.483.226.882.59 1.177 1.06l1.661 1.665c.555.89 1.406 1.48 1.81 1.81l1.665 1.661c.351.547.564 1.157.564 1.81z"/></svg>';
    default:
      return '<svg class="w-5 h-5 text-gray-600" aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>';
  }
};

const copyDetail = async (toast: ErrorToast): Promise<void> => {
  const payload = {
    message: toast.message,
    source: toast.source,
    route: toast.route,
    status: toast.status,
    code: toast.code,
    correlation_id: toast.correlationId,
    timestamp: toast.timestamp,
    details: toast.details,
  };

  try {
    await navigator.clipboard.writeText(JSON.stringify(payload, null, 2));
    copyResults.set(toast.id, 'success');
  } catch {
    copyResults.set(toast.id, 'error');
  }

  setTimeout(() => copyResults.delete(toast.id), 2000);
};

const statusVariant = (status?: number): string => {
  if (!status) return 'border-gray-200 text-gray-600';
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
  if (typeof value === 'object') return JSON.stringify(value);
  return String(value);
};
</script>

<template>
  <div
    class="fixed top-5 right-5 z-50 flex flex-col gap-2 pointer-events-none"
    aria-live="polite"
    role="alert"
  >
    <transition-group name="toast" class="flex flex-col gap-2">
      <div
        v-for="toast in visibleToasts"
        :key="toast.id"
        class="pointer-events-auto w-full max-w-sm rounded-lg shadow-lg border p-4 bg-white"
        :class="{
          'border-amber-500': toast.source === 'frontend',
          'border-rose-500': toast.source === 'api',
          'border-red-500': toast.source === 'backend',
          'border-purple-500': toast.source === 'database',
        }"
        role="alert"
      >
        <div class="flex items-start gap-3">
          <div class="flex-shrink-0 mt-0.5" v-html="sourceIcon(toast.source)" />
          <div class="flex-1 min-w-0">
            <div class="flex items-center gap-2 mb-1">
              <SourceBadge :source="toast.source" />
              <span
                v-if="toast.status"
                :class="statusVariant(toast.status)"
                >{{ toast.status }}</span
              >
            </div>
            <p class="text-sm font-semibold text-gray-900 break-words">
              {{ toast.message }}
            </p>
            <div class="mt-2 flex items-center gap-2">
              <button
                @click="toast.expanded = !toast.expanded"
                class="text-xs text-indigo-600 hover:text-indigo-800 underline decoration-indigo-200 decoration-2px"
                :aria-expanded="toast.expanded"
                aria-label="Toggle detail"
              >
                {{ toast.expanded ? 'Sembunyikan Detail' : 'Tampilkan Detail' }}
              </button>
            </div>
            <div
              v-if="toast.expanded"
              class="mt-3 pt-3 border-t border-gray-100 text-xs text-gray-600 space-y-1 bg-gray-50 rounded-sm p-2"
            >
              <div class="flex justify-between">
                <span class="font-semibold text-gray-800">Rute</span>
                <span class="break-all">{{ toast.route ?? '-' }}</span>
              </div>
              <div v-if="toast.component" class="flex justify-between">
                <span class="font-semibold text-gray-800">Komponen</span>
                <span class="break-all">{{ toast.component }}</span>
              </div>
              <div class="flex justify-between">
                <span class="font-semibold text-gray-800">Kode</span>
                <span class="break-all">{{ toast.code }}</span>
              </div>
              <div v-if="toast.correlationId" class="flex justify-between">
                <span class="font-semibold text-gray-800">Kode Korelasi</span>
                <span class="break-all">{{ toast.correlationId }}</span>
              </div>
              <div class="flex justify-between">
                <span class="font-semibold text-gray-800">Waktu</span>
                <span class="break-all">{{ toast.timestamp }}</span>
              </div>
              <div v-if="toast.details" class="flex justify-between">
                <span class="font-semibold text-gray-800">Detail</span>
                <pre class="break-all text-[10px]">{{ formatDetail(toast.details) }}</pre>
              </div>
            </div>
          </div>
          <div class="flex-shrink-0 flex flex-col gap-1">
            <button
              @click="copyDetail(toast)"
              class="text-xs flex items-center gap-1 text-indigo-600 hover:text-indigo-800"
              aria-label="Salin detail ke clipboard"
            >
              <span>{{ copyResults.get(toast.id) === 'success' ? 'Detail disalin' : copyResults.get(toast.id) === 'error' ? 'Gagal menyalin' : 'Salin Detail' }}</span>
            </button>
            <button
              @click="store.dismiss(toast.id)"
              class="text-xs text-gray-500 hover:text-gray-800"
              aria-label="Tutup notifikasi"
            >
              Tutup
            </button>
          </div>
        </div>
      </div>
    </transition-group>
  </div>
</template>
