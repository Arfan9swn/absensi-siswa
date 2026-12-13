<script setup lang="ts">
import { Head, useForm, Link } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import UserCircleIcon from '@/Components/Icons/UserCircleIcon.vue';
import { useFormError } from '@/composables/useFormError';

const form = useForm<{ identifier: string; password: string }>({
  identifier: '',
  password: '',
});

const { submit: formSubmit, errors, processing } = useFormError(form);

const isSubmitting = form.processing;

const submit = () => {
  formSubmit('/login');
};
</script>

<template>
  <GuestLayout title="Masuk - Absensi Siswa">
    <template #default>
      <form @submit.prevent="submit" class="space-y-6 max-w-md mx-auto p-8">
        <Head title="Masuk" />

        <!-- Header -->
        <div class="text-center mb-10">
          <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-yellow-100 mb-4">
            <UserCircleIcon class="w-8 h-8 text-yellow-600" />
          </div>
          <h2 class="text-3xl font-bold text-gray-900">Masuk</h2>
          <p class="mt-2 text-gray-600">Selamat datang kembali !</p>
        </div>

        <!-- Identifier field (NIS/NIP) -->
        <div class="space-y-2">
          <label for="identifier" class="block text-sm font-medium text-gray-700">NIS / NIP</label>
          <div class="relative">
            <UserCircleIcon class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" aria-hidden="true" />
            <input
              id="identifier"
              v-model="form.identifier"
              type="text"
              autocomplete="identifier"
              required
              class="appearance-none relative block w-full pl-10 pr-3 py-2.5 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
              :class="{ 'border-red-500 focus:ring-red-500 focus:border-red-500': errors.identifier }"
              placeholder="Masukkan NIS atau NIP..."
            />
            <div v-if="errors.identifier" class="mt-1 text-sm text-red-600">{{ errors.identifier }}</div>
          </div>
        </div>

        <!-- Password field -->
        <div class="space-y-2">
          <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
          <div class="relative">
            <UserCircleIcon class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" aria-hidden="true" />
            <input
              id="password"
              v-model="form.password"
              type="password"
              autocomplete="current-password"
              required
              class="appearance-none relative block w-full pl-10 pr-3 py-2.5 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
              :class="{ 'border-red-500 focus:ring-red-500 focus:border-red-500': errors.password }"
              placeholder="Masukkan password..."
            />
            <div v-if="errors.password" class="mt-1 text-sm text-red-600">{{ errors.password }}</div>
          </div>
        </div>

        <!-- Remember me checkbox -->
        <div class="space-y-1">
          <input
            type="checkbox"
            id="remember"
            v-model="form.remember"
            class="peer cursor-pointer rounded border border-gray-300 w-4 h-4 bg-gray-50 peer-checked:bg-indigo-600 peer:focus-visible:outline-none peer:focus-visible:ring-2 peer:focus-visible:ring-indigo-500"
          />
          <label for="remember" class="text-sm font-medium text-gray-600 uppercase tracking-wider">
            Ingat saya
          </label>
        </div>

        <!-- Submit button -->
        <div>
          <button
            type="submit"
            :disabled="isSubmitting"
            class="w-full flex justify-center items-center gap-2 py-2.5 px-4 border border-transparent text-sm font-medium rounded-lg text-white bg-yellow-500 hover:bg-yellow-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500 disabled:opacity-50 disabled:cursor-not-allowed transition-all"
          >
            <span v-if="isSubmitting">Memproses...</span>
            <span v-else>Masuk</span>
          </button>
        </div>

        <!-- Footer -->
        <div class="pt-6 text-center text-sm text-gray-600">
          <p v-if="form.errors.identifier">
            NIS/NIP atau password salah.
          </p>
          <p v-if="!form.errors.identifier">
            Tidak memiliki akun? <a href="/register/siswa" class="font-medium text-yellow-500 hover:text-yellow-400">Daftar Akun Siswa</a>
          </p>
        </div>
      </form>
    </template>
  </GuestLayout>
</template>
