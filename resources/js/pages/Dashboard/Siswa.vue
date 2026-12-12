<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

interface Summary {
  masuk: number;
  izin: number;
  sakit: number;
  dispen: number;
  tanpa_keterangan: number;
}

interface Student {
  name: string;
  nis: string;
  class: string;
  major: string;
}

const props = defineProps<{
  summary: Summary;
  percentage: number;
  student: Student;
}>();
</script>

<template>
  <AppLayout title="Dashboard Siswa">
    <template #default>
      <Head title="Dashboard Siswa" />

      <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Dashboard Siswa</h1>
        <p class="text-gray-600 mt-1">Riwayat kehadiran Anda</p>
      </div>

      <!-- Student Info -->
      <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-6">
        <div class="px-6 py-4 border-b border-gray-200">
          <h2 class="text-lg font-semibold text-gray-900">Profil Siswa</h2>
        </div>
        <div class="px-6 py-4">
          <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div class="sm:col-span-2">
              <dt class="text-sm font-medium text-gray-500">Nama</dt>
              <dd class="text-sm font-medium text-gray-900">{{ props.student.name }}</dd>
            </div>
            <div>
              <dt class="text-sm font-medium text-gray-500">NIS</dt>
              <dd class="text-sm font-medium text-gray-900">{{ props.student.nis }}</dd>
            </div>
            <div>
              <dt class="text-sm font-medium text-gray-500">Kelas</dt>
              <dd class="text-sm font-medium text-gray-900">{{ props.student.class }}</dd>
            </div>
            <div>
              <dt class="text-sm font-medium text-gray-500">Jurusan</dt>
              <dd class="text-sm font-medium text-gray-900">{{ props.student.major }}</dd>
            </div>
          </dl>
        </div>
      </div>

      <!-- Stats Cards -->
      <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4 mb-6">
        <div class="bg-white overflow-hidden shadow rounded-lg p-5">
          <div class="flex items-center">
            <div class="flex-shrink-0 w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
              <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <div class="ml-5">
              <dt class="text-sm font-medium text-gray-500 truncate">Total Sesi</dt>
              <dd class="text-3xl font-bold text-gray-900">{{ summary.masuk + summary.izin + summary.sakit + summary.dispen + summary.tanpa_keterangan }}</dd>
            </div>
          </div>
        </div>
        <div class="bg-white overflow-hidden shadow rounded-lg p-5">
          <div class="flex items-center">
            <div class="flex-shrink-0 w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
              <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <div class="ml-5">
              <dt class="text-sm font-medium text-gray-500 truncate">Hadir</dt>
              <dd class="text-3xl font-bold text-gray-900">{{ summary.masuk }}</dd>
            </div>
          </div>
        </div>
        <div class="bg-white overflow-hidden shadow rounded-lg p-5">
          <div class="flex items-center">
            <div class="flex-shrink-0 w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
              <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <div class="ml-5">
              <dt class="text-sm font-medium text-gray-500 truncate">Sakit</dt>
              <dd class="text-3xl font-bold text-gray-900">{{ summary.sakit }}</dd>
            </div>
          </div>
        </div>
        <div class="bg-white overflow-hidden shadow rounded-lg p-5">
          <div class="flex items-center">
            <div class="flex-shrink-0 w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
              <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <div class="ml-5">
              <dt class="text-sm font-medium text-gray-500 truncate">Persentase Kehadiran</dt>
              <dd class="text-3xl font-bold text-gray-900">{{ percentage }}%</dd>
            </div>
          </div>
        </div>
      </div>
    </template>
  </AppLayout>
</template>