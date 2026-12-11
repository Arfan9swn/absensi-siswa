<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import Link from '@inertiajs/vue3';

const props = defineProps<{
  title: string;
  description?: string;
}>();
</script>

<template>
  <Head :title="props.title" :description="props.description" />
  <div class="min-h-screen bg-gray-50 flex flex-col justify-center py-12 sm:px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-md">
      <Link :href="route('login')" class="block text-center">
        <h1 class="text-3xl font-bold text-indigo-600">Absensi Siswa</h1>
        <p class="mt-2 text-gray-600">Sistem Absensi Sekolah</p>
      </Link>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
      <div class="bg-white py-8 px-4 shadow sm:rounded-lg sm:px-10">
        <slot />
      </div>

      <p class="mt-6 text-center text-sm text-gray-600">
        &copy; {{ new Date().getFullYear() }} Absensi Siswa. Hak Cipta Dilindungi.
      </p>
    </div>
  </div>
</template>