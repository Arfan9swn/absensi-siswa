<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import ErrorToastHost from '@/Components/Errors/ErrorToastHost.vue';

const props = defineProps<{
  title: string;
  description?: string;
}>();
</script>

<template>
  <Head :title="props.title" :description="props.description" />
  <div class="min-h-screen bg-gray-900 flex flex-col justify-center py-12 sm:px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-md">
      <Link :href="'/login'" class="block text-center">
        <h1 class="text-3xl font-bold text-white">Absensi Siswa</h1>
        <p class="mt-2 text-gray-400">Sistem Absensi Sekolah</p>
      </Link>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
      <div class="bg-white py-8 px-4 shadow-2xl sm:rounded-2xl sm:px-10 sm:py-12">
        <slot />
      </div>

      <p class="mt-6 text-center text-sm text-gray-400">
        &copy; {{ new Date().getFullYear() }} Absensi Siswa. Hak Cipta Dilindungi.
      </p>
    </div>

    <ErrorToastHost />
  </div>
</template>