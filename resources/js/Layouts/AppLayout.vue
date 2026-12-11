<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { onBeforeUnmount, ref } from 'vue';

const page = usePage();
const user = page.props.auth?.user;
const sidebarOpen = ref(false);

const navigation = [
  { name: 'Dashboard', href: route('dashboard'), icon: HomeIcon, roles: ['admin', 'guru', 'siswa'] },
  { name: 'Jurusan', href: route('majors.index'), icon: BuildingOfficeIcon, roles: ['admin'] },
  { name: 'Kelas', href: route('classes.index'), icon: AcademicCapIcon, roles: ['admin'] },
  { name: 'Guru', href: route('teachers.index'), icon: UserGroupIcon, roles: ['admin'] },
  { name: 'Siswa', href: route('students.index'), icon: UsersIcon, roles: ['admin', 'guru'] },
  { name: 'Mata Pelajaran', href: route('subjects.index'), icon: BookOpenIcon, roles: ['admin'] },
  { name: 'Jadwal', href: route('schedules.index'), icon: CalendarDaysIcon, roles: ['admin', 'guru', 'siswa'] },
  { name: 'Absensi', href: route('attendance.index'), icon: ClipboardDocumentCheckIcon, roles: ['admin', 'guru'] },
  { name: 'Rekap', href: route('attendance.recap'), icon: ChartBarIcon, roles: ['admin', 'guru'] },
  { name: 'Riwayat', href: route('attendance.history'), icon: ClockIcon, roles: ['siswa'] },
  { name: 'Profil', href: route('profile.edit'), icon: UserCircleIcon, roles: ['admin', 'guru', 'siswa'] },
];

const filteredNavigation = navigation.filter((item) => item.roles.includes(user?.role || ''));

const logout = () => {
  document.getElementById('logout-form')?.submit();
};
</script>

<template>
  <Head :title="$page.props.title || 'Absensi Siswa'" />
  <div class="min-h-screen bg-gray-100">
    <!-- Sidebar for mobile -->
    <div
      v-show="sidebarOpen"
      class="fixed inset-0 z-40 bg-black/50 lg:hidden"
      @click="sidebarOpen = false"
      aria-hidden="true"
    />

    <!-- Sidebar -->
    <aside
      :class="[
        'fixed inset-y-0 left-0 z-50 w-64 bg-white shadow-lg transform transition-transform duration-300 ease-in-out lg:translate-x-0',
        sidebarOpen ? 'translate-x-0' : '-translate-x-full',
      ]"
      aria-label="Sidebar"
    >
      <div class="flex h-16 items-center justify-between px-6 border-b border-gray-200">
        <Link :href="route('dashboard')" class="flex items-center gap-2">
          <HomeIcon class="w-8 h-8 text-indigo-600" />
          <span class="text-xl font-bold text-indigo-600">Absensi Siswa</span>
        </Link>
        <button
          v-show="sidebarOpen"
          @click="sidebarOpen = false"
          class="lg:hidden p-2 rounded-md text-gray-500 hover:bg-gray-100"
          aria-label="Tutup sidebar"
        >
          <XMarkIcon class="w-6 h-6" />
        </button>
      </div>

      <nav class="mt-6 px-4 space-y-1" aria-label="Navigasi utama">
        <template v-for="item in filteredNavigation" :key="item.name">
          <Link
            :href="item.href"
            class="flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-lg transition-colors
              text-gray-700 hover:bg-gray-100 hover:text-indigo-600
              focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
            :class="{ 'bg-indigo-50 text-indigo-600': $page.url.startsWith(item.href) }"
          >
            <component :is="item.icon" class="w-5 h-5" />
            {{ item.name }}
          </Link>
        </template>
      </nav>

      <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-gray-200">
        <div class="flex items-center gap-3 px-3">
          <UserCircleIcon class="w-10 h-10 text-gray-400" />
          <div class="flex-1 min-w-0">
            <p class="text-sm font-medium text-gray-900 truncate">{{ user?.name }}</p>
            <p class="text-xs text-gray-500 capitalize">{{ user?.role }}</p>
          </div>
        </div>
        <form id="logout-form" @submit.prevent="logout" method="POST" :action="route('logout')" class="mt-4">
          <button
            type="submit"
            class="w-full flex items-center justify-center gap-2 px-3 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
          >
            <ArrowRightOnRectangleIcon class="w-5 h-5" />
            Keluar
          </button>
        </form>
      </div>
    </aside>

    <!-- Mobile sidebar toggle -->
    <button
      v-show="sidebarOpen"
      @click="sidebarOpen = true"
      class="fixed top-4 left-4 z-50 lg:hidden p-2 rounded-md bg-white shadow-lg"
      aria-label="Buka sidebar"
    >
      <Bars3Icon class="w-6 h-6 text-gray-600" />
    </button>

    <!-- Main content -->
    <div class="lg:pl-64">
      <!-- Top navigation -->
      <header class="sticky top-0 z-30 bg-white shadow-sm">
        <div class="flex h-16 items-center justify-between px-4 sm:px-6 lg:px-8">
          <div class="flex items-center gap-4">
            <button
              @click="sidebarOpen = true"
              class="lg:hidden p-2 rounded-md text-gray-500 hover:bg-gray-100"
              aria-label="Buka menu"
            >
              <Bars3Icon class="w-6 h-6" />
            </button>
            <h1 class="text-xl font-semibold text-gray-900">{{ $page.props.title || 'Dashboard' }}</h1>
          </div>

          <div class="flex items-center gap-4">
            <div class="hidden sm:flex items-center gap-3 px-3 py-1.5 bg-gray-50 rounded-lg">
              <UserCircleIcon class="w-6 h-6 text-gray-400" />
              <span class="text-sm font-medium text-gray-700">{{ user?.name }}</span>
            </div>
          </div>
        </div>
      </header>

      <!-- Page content -->
      <main class="py-6 px-4 sm:px-6 lg:px-8">
        <slot />
      </main>
    </div>
  </div>
</template>