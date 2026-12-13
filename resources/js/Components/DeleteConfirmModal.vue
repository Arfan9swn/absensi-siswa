<script setup lang="ts">
import { XMarkIcon } from '@/Components/Icons/XMarkIcon.vue';

const props = defineProps<{
  show: boolean;
  onConfirm: () => void;
  onCancel: () => void;
  itemName: string;
  itemType?: string;
}>();

const emit = defineEmits(['confirm', 'cancel']);

const itemType = props.itemType ?? 'data';

const handleConfirm = () => {
  emit('confirm');
};

const handleCancel = () => {
  emit('cancel');
};

const handleKeyDown = (event: KeyboardEvent) => {
  if (event.key === 'Escape') {
    handleCancel();
  }
};
</script>

<template>
  <div
    v-if="show"
    class="fixed inset-0 z-50 overflow-y-auto"
    @keydown.escape="handleKeyDown"
  >
    <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
      <div
        class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"
        aria-hidden="true"
        @click="handleCancel"
      ></div>
      <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
      <div
        class="relative inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full"
        role="dialog"
        aria-modal="true"
        aria-labelledby="delete-modal-title"
        aria-describedby="delete-modal-description"
      >
        <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
          <div class="sm:flex sm:items-start">
            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
              <h3 id="delete-modal-title" class="text-lg leading-6 font-medium text-gray-900">
                Hapus {{ itemType }}
              </h3>
              <div class="mt-2">
                <p id="delete-modal-description" class="text-sm text-gray-600">
                  Yakin ingin menghapus {{ itemType }}
                  <strong class="font-medium">{{ itemName }}</strong>
                  ? Tindakan tidak dapat dibatalkan.
                </p>
              </div>
            </div>
          </div>
        </div>
        <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse sm:items-center">
          <button
            type="button"
            @click="handleCancel"
            class="ml-3 inline-flex w-full justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm"
          >
            Batal
          </button>
          <button
            type="button"
            @click="handleConfirm"
            class="mt-3 inline-flex w-full justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-sm font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:mt-0 sm:w-auto sm:text-sm"
          >
            Hapus
          </button>
        </div>
      </div>
    </div>
  </div>
</template>
