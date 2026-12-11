<script setup lang="ts">
import { Head, useForm, Link } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { ref } from 'vue';

const form = useForm({
  email: '',
  password: '',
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
          <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
          <div class="mt-1">
            <input
              id="email"
              v-model="form.email"
              type="email"
              autocomplete="email"
              required
              class="appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
              :class="{ 'border-red-500 focus:ring-red-500 focus:border-red-500': errors.email }"
              placeholder="Masukkan email"
            />
            <div v-if="errors.email" class="mt-1 text-sm text-red-600">{{ errors.email }}</div>
          </div>
        </div>

        <div>
          <label for="password" class="block text-sm font-medium text-gray-700">Kata Sandi</label>
          <div class="mt-1">
            <input
              id="password"
              v-model="form.password"
              type="password"
              autocomplete="current-password"
              required
              class="appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
              :class="{ 'border-red-500 focus:ring-red-500 focus:border-red-500': errors.password }"
              placeholder="Masukkan kata sandi"
            />
            <div v-if="errors.password" class="mt-1 text-sm text-red-600">{{ errors.password }}</div>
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