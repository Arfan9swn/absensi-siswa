<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';
import HomeIcon from '@/Components/Icons/HomeIcon.vue';
import BuildingOfficeIcon from '@/Components/Icons/BuildingOfficeIcon.vue';
import AcademicCapIcon from '@/Components/Icons/AcademicCapIcon.vue';
import UserGroupIcon from '@/Components/Icons/UserGroupIcon.vue';
import UsersIcon from '@/Components/Icons/UsersIcon.vue';
import BookOpenIcon from '@/Components/Icons/BookOpenIcon.vue';
import CalendarDaysIcon from '@/Components/Icons/CalendarDaysIcon.vue';
import ClipboardDocumentCheckIcon from '@/Components/Icons/ClipboardDocumentCheckIcon.vue';
import ClockIcon from '@/Components/Icons/ClockIcon.vue';

const props = defineProps<{
  stats: {
    total_students: number;
    total_teachers: number;
    total_classes: number;
    total_majors: number;
    total_schedules: number;
    today_attendance: { filled: number; pending: number };
    my_classes: number;
    my_schedules_today: number;
    my_attendance_this_month: { total: number; hadir: number; percentage: number };
  };
  user: { name: string; role: string };
  recent_schedules: Array<{
    id: number;
    class: { name: string; major: { name: string } };
    subject: { name: string };
    day: string;
    start_time: string;
    end_time: string;
    teacher: { user: { name: string } };
  }>;
}>();

const dayLabels: Record<string, string> = {
  senin: 'Senin', selasa: 'Selasa', rabu: 'Rabu',
  kamis: 'Kamis', jumat: 'Jumat', sabtu: 'Sabtu',
};
</script>

<template>
  <AppLayout title="Dashboard">
    <template #default>
      <Head title="Dashboard" />

      <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Selamat datang, {{ user.name }}</h1>
        <p class="text-gray-600 mt-1">Ringkasan data absensi sekolah</p>
      </div>

      <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4 mb-8">        <template v-if="user.role === 'admin'">
          <div class="bg-white overflow-hidden shadow rounded-lg p-5">
            <div class="flex items-center">
              <div class="flex-shrink-0 w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center">
                <HomeIcon class="w-6 h-6 text-indigo-600" />
              </div>
              <div class="ml-5">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">Total Siswa</dt>
                  <dd class="text-3xl font-bold text-gray-900">{{ stats.total_students }}</dd>
                </dl>
              </div>
            </div>
          </div>
          <div class="bg-white overflow-hidden shadow rounded-lg p-5">
            <div class="flex items-center">
              <div class="flex-shrink-0 w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                <UserGroupIcon class="w-6 h-6 text-green-600" />
              </div>
              <div class="ml-5">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">Total Guru</dt>
                  <dd class="text-3xl font-bold text-gray-900">{{ stats.total_teachers }}</dd>
                </dl>
              </div>
            </div>
          </div>
          <div class="bg-white overflow-hidden shadow rounded-lg p-5">
            <div class="flex items-center">
              <div class="flex-shrink-0 w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                <AcademicCapIcon class="w-6 h-6 text-yellow-600" />
              </div>
              <div class="ml-5">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">Total Kelas</dt>
                  <dd class="text-3xl font-bold text-gray-900">{{ stats.total_classes }}</dd>
                </dl>
              </div>
            </div>
          </div>
          <div class="bg-white overflow-hidden shadow rounded-lg p-5">
            <div class="flex items-center">
              <div class="flex-shrink-0 w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                <BookOpenIcon class="w-6 h-6 text-purple-600" />
              </div>
              <div class="ml-5">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">Total Jurusan</dt>
                  <dd class="text-3xl font-bold text-gray-900">{{ stats.total_majors }}</dd>
                </dl>
              </div>
            </div>
          </div>
        </template>
        <template v-else-if="user.role === 'guru'">
          <div class="bg-white overflow-hidden shadow rounded-lg p-5">
            <div class="flex items-center">
              <div class="flex-shrink-0 w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center">
                <UserGroupIcon class="w-6 h-6 text-indigo-600" />
              </div>
              <div class="ml-5">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">Kelas Saya</dt>
                  <dd class="text-3xl font-bold text-gray-900">{{ stats.my_classes }}</dd>
                </dl>
              </div>
            </div>
          </div>
          <div class="bg-white overflow-hidden shadow rounded-lg p-5">
            <div class="flex items-center">
              <div class="flex-shrink-0 w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                <CalendarDaysIcon class="w-6 h-6 text-green-600" />
              </div>
              <div class="ml-5">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">Jadwal Hari Ini</dt>
                  <dd class="text-3xl font-bold text-gray-900">{{ stats.my_schedules_today }}</dd>
                </dl>
              </div>
            </div>
          </div>
          <div class="bg-white overflow-hidden shadow rounded-lg p-5">
            <div class="flex items-center">
              <div class="flex-shrink-0 w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                <BookOpenIcon class="w-6 h-6 text-yellow-600" />
              </div>
              <div class="ml-5">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">Absensi Bulan Ini</dt>
                  <dd class="text-3xl font-bold text-gray-900">{{ stats.my_attendance_this_month.hadir }} / {{ stats.my_attendance_this_month.total }}</dd>
                </dl>
              </div>
            </div>
          </div>
          <div class="bg-white overflow-hidden shadow rounded-lg p-5">
            <div class="flex items-center">
              <div class="flex-shrink-0 w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                <ClipboardDocumentCheckIcon class="w-6 h-6 text-blue-600" />
              </div>
              <div class="ml-5">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">Persentase Kehadiran</dt>
                  <dd class="text-3xl font-bold text-gray-900">{{ stats.my_attendance_this_month.percentage }}%</dd>
                </dl>
              </div>
            </div>
          </div>
        </template>
        <template v-else-if="user.role === 'siswa'">
          <div class="bg-white overflow-hidden shadow rounded-lg p-5">
            <div class="flex items-center">
              <div class="flex-shrink-0 w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center">
                <BookOpenIcon class="w-6 h-6 text-indigo-600" />
              </div>
              <div class="ml-5">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">Total Sesi</dt>
                  <dd class="text-3xl font-bold text-gray-900">{{ stats.my_attendance_this_month.total }}</dd>
                </dl>
              </div>
            </div>
          </div>
          <div class="bg-white overflow-hidden shadow rounded-lg p-5">
            <div class="flex items-center">
              <div class="flex-shrink-0 w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                <HomeIcon class="w-6 h-6 text-green-600" />
              </div>
              <div class="ml-5">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">Hadir</dt>
                  <dd class="text-3xl font-bold text-gray-900">{{ stats.my_attendance_this_month.hadir }}</dd>
                </dl>
              </div>
            </div>
          </div>
          <div class="bg-white overflow-hidden shadow rounded-lg p-5">
            <div class="flex items-center">
              <div class="flex-shrink-0 w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                <ClipboardDocumentCheckIcon class="w-6 h-6 text-blue-600" />
              </div>
              <div class="ml-5">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">Persentase</dt>
                  <dd class="text-3xl font-bold text-gray-900">{{ stats.my_attendance_this_month.percentage }}%</dd>
                </dl>
              </div>
            </div>
          </div>
        </template>
      </div>
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div v-if="user.role === 'admin'" class="lg:col-span-2">
          <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
              <h2 class="text-lg font-semibold text-gray-900">Jadwal Terbaru</h2>
            </div>
            <div class="divide-y divide-gray-200">
              <template v-for="s in recent_schedules" :key="s.id">
                <div class="px-6 py-4 flex items-center justify-between hover:bg-gray-50">
                  <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center">
                      <CalendarDaysIcon class="w-6 h-6 text-indigo-600" />
                    </div>
                    <div>
                      <p class="text-sm font-medium text-gray-900">{{ s.class.name }} - {{ s.subject.name }}</p>
                      <p class="text-sm text-gray-500">{{ dayLabels[s.day] }}, {{ s.start_time }} - {{ s.end_time }}</p>
                    </div>
                  </div>
                  <span class="text-gray-500 text-sm">{{ s.teacher.user.name }}</span>
                </div>
              </template>
            </div>
          </div>
        </div>
        <div v-else-if="user.role === 'guru'" class="lg:col-span-2">
          <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
              <h2 class="text-lg font-semibold text-gray-900">Jadwal Mengajar</h2>
            </div>
            <div class="divide-y divide-gray-200">
              <template v-for="s in recent_schedules" :key="s.id">
                <div class="px-6 py-4 flex items-center justify-between hover:bg-gray-50">
                  <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                      <CalendarDaysIcon class="w-6 h-6 text-green-600" />
                    </div>
                    <div>
                      <p class="text-sm font-medium text-gray-900">{{ s.class.name }} - {{ s.subject.name }}</p>
                      <p class="text-sm text-gray-500">{{ dayLabels[s.day] }}, {{ s.start_time }} - {{ s.end_time }}</p>
                    </div>
                  </div>
                  <span class="text-gray-500 text-sm">{{ s.class.major.name }}</span>
                </div>
              </template>
            </div>
          </div>
        </div>
        <div v-else-if="user.role === 'siswa'" class="lg:col-span-2">
          <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
              <h2 class="text-lg font-semibold text-gray-900">Jadwal Kelas</h2>
            </div>
            <div class="divide-y divide-gray-200">
              <template v-for="s in recent_schedules" :key="s.id">
                <div class="px-6 py-4 flex items-center justify-between hover:bg-gray-50">
                  <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                      <CalendarDaysIcon class="w-6 h-6 text-blue-600" />
                    </div>
                    <div>
                      <p class="text-sm font-medium text-gray-900">{{ s.subject.name }}</p>
                      <p class="text-sm text-gray-500">{{ dayLabels[s.day] }}, {{ s.start_time }} - {{ s.end_time }}</p>
                    </div>
                  </div>
                  <span class="text-gray-500 text-sm">{{ s.teacher.user.name }}</span>
                </div>
              </template>
            </div>
          </div>
        </div>
      </div>
    </template>
  </AppLayout>
</template>
