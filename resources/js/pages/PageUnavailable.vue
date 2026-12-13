<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';

const page = usePage();
const componentName = page.component;
</script>

<template>
  <Head title="Halaman belum tersedia" />
  <main class="flex min-h-screen items-center justify-center bg-gray-100 px-6 py-12">
    <section class="w-full max-w-lg rounded-xl bg-white p-8 text-center shadow">
      <p class="text-sm font-semibold uppercase tracking-wide text-indigo-600">Halaman tidak tersedia</p>
      <h1 class="mt-3 text-2xl font-bold text-gray-900">Tampilan ini belum dibuat</h1>
      <p class="mt-3 text-gray-600">
        Halaman <code class="rounded bg-gray-100 px-1 py-0.5">{{ componentName }}</code>
        belum memiliki komponen antarmuka.
      </p>
      <Link
        href="/dashboard"
        class="mt-6 inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 font-medium text-white hover:bg-indigo-700"
      >
        Kembali ke dashboard
      </Link>
    </section>
  </main>
</template>
