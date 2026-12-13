<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import UserCircleIcon from '@/Components/Icons/UserCircleIcon.vue';

const props = defineProps<{ classes: Array<{ id: number; name: string }> }>();

const form = useForm<{ name: string; nis: string; phone: string; class_id: number | null; password: string; confirm_password: string }>({
  name: '',
  nis: '',
  phone: '',
  class_id: null,
  password: '',
  confirm_password: '',
});

const errors = form.errors;
const isSubmitting = form.processing;

const submit = () => {
  form.post('/register/siswa');
};
</script>

<template>
<div class="min-h-screen bg-gray-100 py-8 px-4 sm:px-6 lg:px-8">
<div class="max-w-md mx-auto">
<div class="bg-white rounded-lg shadow-xl p-8 sm:p-10">
<Head title="Daftar Akun Siswa - Absensi Siswa" />

<div class="text-center mb-8">
<div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-indigo-100 mb-4">
<UserCircleIcon class="w-8 h-8 text-indigo-600" />
</div>
<h2 class="text-3xl font-bold text-gray-900">Daftar Akun Siswa</h2>
<p class="mt-2 text-gray-600">Buat akun siswa baru</p>
</div>

<form @submit.prevent="submit" class="space-y-6">
<div>
<label for="name" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
<input id="name" v-model="form.name" type="text" autocomplete="name" required class="w-full appearance-none rounded border border-gray-300 px-3 py-2.5 text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed transition-colors" placeholder="Masukkan nama lengkap..." />
<div v-if="errors.name" class="mt-1 text-sm text-red-600">{{ errors.name }}</div>
</div>

<div>
<label for="nis" class="block text-sm font-medium text-gray-700">NIS</label>
<input id="nis" v-model="form.nis" type="text" autocomplete="nis" required class="w-full appearance-none rounded border border-gray-300 px-3 py-2.5 text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed transition-colors" placeholder="Masukkan NIS (contoh: 2425001)" :class="{ 'border-red-500': errors.nis }" />
<div v-if="errors.nis" class="mt-1 text-sm text-red-600">{{ errors.nis }}</div>
</div>

<div>
<label for="phone" class="block text-sm font-medium text-gray-700">Nomor Telepon</label>
<div class="relative">
<input
id="phone"
v-model="form.phone"
type="text"
autocomplete="tel"
required
class="w-full appearance-none rounded border border-gray-300 px-3 py-2.5 text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
placeholder="08123456789"
:class="{ 'border-red-500': errors.phone }"
/>
<div v-if="errors.phone" class="mt-1 text-sm text-red-600">{{ errors.phone }}</div>
</div>
</div>

<div>
<label for="class_id" class="block text-sm font-medium text-gray-700">Kelas</label>
<select id="class_id" v-model="form.class_id" class="w-full appearance-none rounded border border-gray-300 px-3 py-2.5 text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
<option value="">-- Pilih Kelas --</option>
<option v-for="cls in props.classes" :key="cls.id" :value="cls.id">{{ cls.name }}</option>
</select>
<div v-if="errors.class_id" class="mt-1 text-sm text-red-600">{{ errors.class_id }}</div>
</div>

<div>
<label for="password" class="block text-sm font-medium text-gray-700">Password</label>
<input id="password" v-model="form.password" type="password" autocomplete="new-password" required class="w-full appearance-none rounded border border-gray-300 px-3 py-2.5 text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed transition-colors" placeholder="Minimal 8 karakter (huruf besar, kecil, angka, simbol)" :class="{ 'border-red-500': errors.password }" />
<div v-if="errors.password" class="mt-1 text-sm text-red-600">{{ errors.password }}</div>
</div>

<div>
<label for="confirm_password" class="block text-sm font-medium text-gray-700">Konfirmasi Password</label>
<input id="confirm_password" v-model="form.confirm_password" type="password" autocomplete="new-password" required class="w-full appearance-none rounded border border-gray-300 px-3 py-2.5 text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed transition-colors" placeholder="Ulangi password" :class="{ 'border-red-500': errors.confirm_password }" />
<div v-if="errors.confirm_password" class="mt-1 text-sm text-red-600">{{ errors.confirm_password }}</div>
</div>

<div>
<button type="submit" :disabled="isSubmitting" class="w-full flex justify-center items-center gap-2 py-2.5 px-4 border border-transparent text-sm font-medium rounded-lg text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed transition-all">
<span v-if="isSubmitting">Membuat akun...</span><span v-else>Daftar Akun</span>
</button>
</div>
</form>

<div class="mt-6 text-center">
<Link :href="'/login'" class="text-sm text-gray-500 hover:text-gray-700">Sudah punya akun? Masuk</Link>
</div>

</div>
</div>
</div>
</template>