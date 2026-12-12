<script setup lang="ts">
import { defineProps, defineEmits, ref, computed } from 'vue';

const props = defineProps<{
  modelValue: string;
  showLabel?: boolean;
  disabled?: boolean;
}>;

const emit = defineEmits<{
  'update:modelValue': [value: string];
  'change': [value: string];
}>();

const password = ref(props.modelValue || '');
const showLabel = props.showLabel !== undefined ? props.showLabel : true;

// Strength evaluation
const strength = computed(() => {
  const lower = /[a-z]/.test(password.value);
  const upper = /[A-Z]/.test(password.value);
  const digit = /[0-9]/.test(password.value);
  const symbol = /[!@#$%^&*(),.?":{}|<>]/.test(password.value);
  const len = password.value.length;

  if (len === 0) return 'none';
  if (len < 8 || !lower || !upper || !digit || !symbol) return 'weak';
  if (len >= 8 && lower && upper && digit && symbol) return 'strong';
  return 'medium';
});

const strengthLabels = ['', 'Lemah', 'Sedang', 'Kuat', 'Sangat Kuat'];
const strengthColors = ['', 'red', 'orange', 'yellow', 'green'];

// Checklist items in Indonesian
const checklist = [
  'Minimal 8 karakter',
  'Huruf besar',
  'Huruf kecil',
  'Angka',
  'Simbol'
];

const metChecklist = computed(() => {
  const lower = /[a-z]/.test(password.value);
  const upper = /[A-Z]/.test(password.value);
  const digit = /[0-9]/.test(password.value);
  const symbol = /[!@#$%^&*(),.?":{}|<>]/.test(password.value);
  const len = password.value.length;
  return [
    len >= 8,
    lower,
    upper,
    digit,
    symbol
  ];
});

function handleInput(e: Event) {
  const value = (e.target as HTMLInputElement).value;
  password.value = value;
  emit('update:modelValue', value);
  emit('change', value);
}

function handleKeyup(e: Event) {
  const key = (e as KeyboardEvent).key;
  if (key === 'Escape') {
    password.value = '';
    emit('update:modelValue', '');
    emit('change', '');
  }
}
</script>

<template>
  <div class="space-y-3" :class="{ 'has-error': !metChecklist[0] }">
    <!-- Password input -->
    <div>
      <label class="block text-sm font-medium text-gray-700">Kata Sandi</label>
      <input
        type="password"
        :value="password"
        @input="handleInput"
        @keyup="handleKeyup"
        class="w-full appearance-none rounded border border-gray-300 px-3 py-2.5 text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
        :placeholder="Minimal 8 karakter"
        :class="{ 'border-red-500': strength !== 'strong' }"
        @keydown.enter.prevent
      />
    </div>

    <!-- Strength bar -->
    <div class="h-2 rounded bg-gray-200 overflow-hidden">
      <div
        class="h-full transition-colors duration-200 ease-in-out"
        :class="strengthColors[strength as keyof typeof strengthColors]"
        :style="widthPx"
      ></div>
    </div>

    <!-- Strength label -->
    <p class="text-xs font-medium text-gray-500" v-if="showLabel">
      {{ strength.value }}
    </p>

    <!-- Checklist -->
    <div class="grid grid-cols-2 gap-1 text-xs text-gray-500" v-if="showLabel">
      <template v-for="(check, i) in checklist" :key="i">
        <div
          class="flex items-center gap-1.5"
          :class="metChecklist[i] ? '-success' : ''
        >
          <svg
            v-if="metChecklist[i]"
            class="w-3.5 h-3.5 text-green-500"
            viewBox="0 0 24 24"
          >
            <path d="M9 12l2 2 4-4m6.2-2.2l2.2-2.2m-2.2 2.2l-2.2 2.2m7.1 5.7l-1.6 1.6m0 0a3 3 0 001.4 4.5m-4.5-1.4a3 3 0 014.5-1.4M7.5 4.5a3 3 0 001.9 5.63M7.5 4.5a3 3 0 00-1.9 5.63M7.5 4.5A6.75 6.75 0 015.583 11.268m0-8.25A5.25 5.25 0 002.25 4.5m5.25 0a5.25 5.25 0 017.5 0m1.5 4.5a3.375 3.375 0 01-.5 8.25m0-8.25V5.625m0-1.2375L3.15 1.238m1.8 1.845l-.33 2.05m0 0l-.33 2.05m2.67 1.365-.33-2.05m0 0l-.33-2.05m2.67 1.365"/>
          </svg>
          <span>{{ checklist[i] }}</span>
        </div>
      </template>
    </div>
  </div>
</template>

<style scoped>
.has-error .grid {
  opacity: 0.7;
}
</style>