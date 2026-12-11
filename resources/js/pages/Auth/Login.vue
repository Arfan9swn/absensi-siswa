<script setup lang="ts">
import { Head, useForm, Link } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { ref } from 'vue';

const form = useForm({
  phone: '',
  remember: false,
});

const errors = form.errors;
const isSubmitting = ref(false);

const submit = () => {
  isSubmitting.value = true;
  form.post(route('login'), {
    onFinish: () => {
      isSubmitting.value = false;
    },
  });
};
</script>

<template>
  <GuestLayout title="Masuk - Absensi Siswa">
    <template #default>
      <form @submit.prevent="submit" class="space-y-6">
        <Head title="Masuk" />

        <div>
          <label for="phone" class="block text-sm font-medium text-gray-700">Nomor Telepon</label>
          <div class="mt-1">
            <input
              id="phone"
              v-model="form.phone"
              type="tel"
              autocomplete="tel"
              inputmode="tel"
              required
              class="appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
              :class="{ 'border-red-500 focus:ring-red-500 focus:border-red-500': errors.phone }"
              placeholder="Contoh: 08123456789"
            />
            <div v-if="errors.phone" class="mt-1 text-sm text-red-600">{{ errors.phone }}</div>
          </div>
        </div>

        <div class="flex items-center justify-between">
          <label class="flex items-center gap-2">
            <input
              v-model="form.remember"
              type="checkbox"
              class="h-4 w-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500"
            />
            <span class="text-sm text-gray-600">Ingat saya</span>
          </label>
        </div>

        <div v-if="errors.form" class="text-sm text-red-600 text-center">
          {{ errors.form }}
        </div>

        <div>
          <button
            type="submit"
            :disabled="isSubmitting"
            class="w-full flex justify-center py-2.5 px-4 border border-transparent text-sm font-medium rounded-lg text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed"
          >
            <span v-if="isSubmitting">Memproses...</span>
            <span v-else>Masuk</span>
          </button>
        </div>
      </form>
    </template>
  </GuestLayout>
</template>