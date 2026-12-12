<script setup lang="ts">
import { Head, useForm, Link } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import UserCircleIcon from '@/Components/Icons/UserCircleIcon.vue';
import LockIcon from '@/Components/Icons/LockIcon.vue';

const form = useForm<{ name: string; phone: string }>({
  name: '',
  phone: '',
});

const errors = form.errors;
const isSubmitting = form.processing;

const submit = () => {
  form.post('/login');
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

        <!-- Nama field -->
        <div class="space-y-2">
          <label for="name" class="block text-sm font-medium text-gray-700">Nama</label>
          <div class="relative">
            <UserCircleIcon class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" aria-hidden="true" />
            <input
              id="name"
              v-model="form.name"
              type="text"
              autocomplete="name"
              required
              class="appearance-none relative block w-full pl-10 pr-3 py-2.5 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
              :class="{ 'border-red-500 focus:ring-red-500 focus:border-red-500': errors.name }"
              placeholder="Masukkan nama anda..."
            />
            <div v-if="errors.name" class="mt-1 text-sm text-red-600">{{ errors.name }}</div>
          </div>
        </div>

        <!-- Nomor Telepon field -->
        <div class="space-y-2">
          <label for="phone" class="block text-sm font-medium text-gray-700">Nomor Telepon</label>
          <div class="relative">
            <input
              id="phone"
              v-model="form.phone"
              type="tel"
              autocomplete="tel"
              inputmode="tel"
              required
              class="appearance-none relative block w-full pl-10 pr-3 py-2.5 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
              :class="{ 'border-red-500 focus:ring-red-500 focus:border-red-500': errors.phone }"
              placeholder="Contoh: 08123456789"
            />
            <div v-if="errors.phone" class="mt-1 text-sm text-red-600">{{ errors.phone }}</div>
          </div>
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
          Tidak memiliki akun? <Link :href="'/login'" class="font-medium text-yellow-500 hover:text-yellow-400">Masuk saja</Link>
        </div>
      </form>
    </template>
  </GuestLayout>
</template>