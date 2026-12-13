<script setup lang="ts">
import { Head, useForm, Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

interface TeacherForm {
  name: string; email: string; password: string; password_confirmation: string;
  major_id: string | number; is_homeroom: boolean; is_head_of_major: boolean; phone: string;
}

const props = defineProps<{ majors: Array<{ id: number; code: string; name: string }> }>();

const form = useForm<TeacherForm>({
  name: '', email: '', password: '', password_confirmation: '',
  major_id: '', is_homeroom: false, is_head_of_major: false, phone: '',
});

const submit = () => {
  form.post('/teachers', { onSuccess: () => router.get('/teachers') });
};
</script>

<template>
  <AppLayout title="Tambah Guru">
    <template #default>
      <Head title="Tambah Guru - Absensi Siswa" />

      <div class="mb-6 flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Tambah Guru</h1>
          <p class="text-gray-600 mt-1">Tambah data guru baru</p>
        </div>
        <Link :href="'/teachers'" class="inline-flex items-center gap-2 px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">Kembali ke Daftar Guru</Link>
      </div>

      <div class="max-w-lg">
        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
          <div class="px-4 py-5 sm:p-6">
            <form @submit.prevent="submit" class="space-y-6">
              <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                <input id="name" v-model="form.name" type="text" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:ring-indigo-500 focus:border-indigo-500" :class="{ 'border-red-500': form.errors.name }" />
                <p v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</p>
              </div>
              <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input id="email" v-model="form.email" type="email" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:ring-indigo-500 focus:border-indigo-500" :class="{ 'border-red-500': form.errors.email }" />
                <p v-if="form.errors.email" class="mt-1 text-sm text-red-600">{{ form.errors.email }}</p>
              </div>
              <div>
                <label for="phone" class="block text-sm font-medium text-gray-700">Nomor Telepon</label>
                <input id="phone" v-model="form.phone" type="text" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:ring-indigo-500 focus:border-indigo-500" :class="{ 'border-red-500': form.errors.phone }" />
                <p v-if="form.errors.phone" class="mt-1 text-sm text-red-600">{{ form.errors.phone }}</p>
              </div>
              <div>
                <label for="major_id" class="block text-sm font-medium text-gray-700">Jurusan</label>
                <select id="major_id" v-model="form.major_id" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:ring-indigo-500 focus:border-indigo-500" :class="{ 'border-red-500': form.errors.major_id }">
                  <option value="">-- Pilih Jurusan --</option>
                  <option v-for="major in props.majors" :key="major.id" :value="major.id">{{ major.code }} - {{ major.name }}</option>
                </select>
                <p v-if="form.errors.major_id" class="mt-1 text-sm text-red-600">{{ form.errors.major_id }}</p>
              </div>
              <div class="mb-4">
                <label class="flex items-center gap-2">
                  <input type="checkbox" v-model="form.is_homeroom" class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500" />
                  <span class="text-sm font-medium text-gray-700">Wali Kelas</span>
                </label>
              </div>
              <div class="mb-4">
                <label class="flex items-center gap-2">
                  <input type="checkbox" v-model="form.is_head_of_major" class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500" />
                  <span class="text-sm font-medium text-gray-700">Ketua Jurusan</span>
                </label>
              </div>
              <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Kata Sandi</label>
                <input id="password" v-model="form.password" type="password" required minlength="8" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:ring-indigo-500 focus:border-indigo-500" :class="{ 'border-red-500': form.errors.password }" />
                <p v-if="form.errors.password" class="mt-1 text-sm text-red-600">{{ form.errors.password }}</p>
              </div>
              <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Konfirmasi Kata Sandi</label>
                <input id="password_confirmation" v-model="form.password_confirmation" type="password" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:ring-indigo-500 focus:border-indigo-500" :class="{ 'border-red-500': form.errors.password_confirmation }" />
                <p v-if="form.errors.password_confirmation" class="mt-1 text-sm text-red-600">{{ form.errors.password_confirmation }}</p>
              </div>
            </form>
          </div>
          <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse sm:items-center">
            <button type="button" @click="submit" :disabled="form.processing" class="ml-3 inline-flex w-full justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-sm font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm">Simpan</button>
            <Link :href="'/teachers'" class="mt-3 inline-flex w-full justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:w-auto sm:text-sm">Batal</Link>
          </div>
        </div>
      </div>
    </template>
  </AppLayout>
</template>