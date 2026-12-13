<script setup lang="ts">
import { Head, useForm, Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

interface MajorForm {
  code: string;
  name: string;
}

const form = useForm<MajorForm>({
  code: '',
  name: '',
});

const submit = () => {
  form.post('/majors', {
    onSuccess: () => {
      router.get('/majors');
    },
  });
};
</script>

<template>
  <AppLayout title="Tambah Jurusan">
    <template #default>
      <Head title="Tambah Jurusan - Absensi Siswa" />

      <div class="mb-6 flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Tambah Jurusan</h1>
          <p class="text-gray-600 mt-1">Tambah data jurusan baru</p>
        </div>
        <Link
          :href="'/majors'"
          class="inline-flex items-center gap-2 px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
        >
          Kembali ke Daftar Jurusan
        </Link>
      </div>

      <div class="max-w-lg">
        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
          <div class="px-4 py-5 sm:p-6">
            <form @submit.prevent="submit" class="space-y-6">
              <div>
                <label for="code" class="block text-sm font-medium text-gray-700">Kode Jurusan</label>
                <input
                  id="code"
                  v-model="form.code"
                  type="text"
                  autocomplete="code"
                  required
                  class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                  :class="{ 'border-red-500': form.errors.code }"
                />
                <p v-if="form.errors.code" class="mt-1 text-sm text-red-600">{{ form.errors.code }}</p>
              </div>

              <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Nama Jurusan</label>
                <input
                  id="name"
                  v-model="form.name"
                  type="text"
                  autocomplete="name"
                  required
                  class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                  :class="{ 'border-red-500': form.errors.name }"
                />
                <p v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</p>
              </div>
            </form>
          </div>

          <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse sm:items-center">
            <button
              type="button"
              @click="submit"
              :disabled="form.processing"
              class="ml-3 inline-flex w-full justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-sm font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm"
            >
              Simpan
            </button>
            <Link
              :href="'/majors'"
              class="mt-3 inline-flex w-full justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:w-auto sm:text-sm"
            >
              Batal
            </Link>
          </div>
        </div>
      </div>
    </template>
  </AppLayout>
</template>
