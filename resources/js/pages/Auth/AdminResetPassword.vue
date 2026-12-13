<script setup lang="ts">
import { Head, useForm, usePage, Link } from '@inertiajs/vue3';
import { ref } from 'vue';
import XMarkIcon from '@/Components/Icons/XMarkIcon.vue';
import UserCircleIcon from '@/Components/Icons/UserCircleIcon.vue';

const props = defineProps<{
  user?: {
    id: number;
    name: string;
    identifier: string;
    role: string;
    must_change_password: boolean;
  };
}>();

const router = usePage().props.router;
const user = usePage().props.auth?.user;

const form = useForm<{
  temporary_password: string;
  confirm_password: string;
}>({
  temporary_password: '',
  confirm_password: '',
});

const errors = form.errors;
const isSubmitting = form.processing;
const isLoading = ref(false);

const submit = () => {
  if (form.temporary_password !== form.confirm_password) {
    form.confirm_password = '';
    form.errors.confirm_password = 'Konfirmasi password tidak cocok.';
    return;
  }
  isLoading.value = true;
  form.put(`/admin/users/${props.user?.id}/reset-password`, {
    temporary_password: form.temporary_password,
  });
};
</script>

<template>
  <div class="min-h-screen bg-gray-100 py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md mx-auto">
      <div class="bg-white rounded-lg shadow-xl p-8 sm:p-10">
        <Head title="Reset Password - Absensi Siswa" />

        <!-- Header -->
        <div class="text-center mb-8">
          <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-indigo-100 mb-4">
            <UserCircleIcon class="w-8 h-8 text-indigo-600" />
          </div>
          <h2 class="text-3xl font-bold text-gray-900">Reset Password</h2>
          <p class="mt-2 text-gray-600">Masukkan password sementara untuk pengguna</p>
        </div>

        <!-- User info -->
        <div class="bg-gray-50 rounded-lg p-4 mb-8">
          <div class="flex items-center gap-3">
            <UserCircleIcon class="w-8 h-8 text-gray-400" />
            <div>
              <p class="font-medium text-gray-900">{{ user?.name }}</p>
              <p class="text-sm text-gray-500">
                NIS/NIP: {{ user?.identifier }} | Peran: {{ user?.role_label || user?.role }}
              </p>
            </div>
          </div>
        </div>

        <!-- Form -->
        <form @submit.prevent="submit" class="space-y-4">
          <!-- Temporary password -->
          <div>
            <label for="temporary_password" class="block text-sm font-medium text-gray-700">Password Sementara</label>
            <input
              id="temporary_password"
              v-model="form.temporary_password"
              type="password"
              autocomplete="new-password"
              required
              class="w-full appearance-none rounded border border-gray-300 px-3 py-2.5 text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
              placeholder="Minimal 8 karakter (huruf besar, kecil, angka, simbol)"
              :class="{ 'border-red-500': errors.temporary_password }"
            />
            <div v-if="errors.temporary_password" class="mt-1 text-sm text-red-600">{{ errors.temporary_password }}</div>
          </div>

          <!-- Confirm password -->
          <div>
            <label for="confirm_password" class="block text-sm font-medium text-gray-700">Konfirmasi Password</label>
            <input
              id="confirm_password"
              v-model="form.confirm_password"
              type="password"
              autocomplete="new-password"
              required
              class="w-full appearance-none rounded border border-gray-300 px-3 py-2.5 text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
              placeholder="Ulangi password sementara"
              :class="{ 'border-red-500': errors.confirm_password }"
            />
            <div v-if="errors.confirm_password" class="mt-1 text-sm text-red-600">{{ errors.confirm_password }}</div>
          </div>

          <!-- Submit button -->
          <div>
            <button
              type="submit"
              :disabled="isSubmitting || isLoading"
              class="w-full flex justify-center items-center gap-2 py-2.5 px-4 border border-transparent text-sm font-medium rounded-lg text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed transition-all"
            >
              <span v-if="isLoading">Memproses...</span>
              <span v-else>Simpan Password</span>
            </button>
          </div>
        </form>

        <!-- Cancel -->
        <div class="mt-6 text-center">
          <Link :href="'/admin/dashboard'" class="text-sm text-gray-500 hover:text-gray-700">Batal</Link>
        </div>
      </div>
    </div>
  </div>
</template>