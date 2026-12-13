<script setup lang="ts">
import { computed } from 'vue';

interface Props {
  source: string;
}

const props = defineProps<Props>();

const sourceLabels: Record<string, string> = {
  frontend: 'Frontend',
  api: 'API',
  backend: 'Backend',
  database: 'Database',
};

const badgeClasses = computed(() => {
  const base =
    'inline-flex items-center gap-1.5 px-2 py-0.5 rounded text-xs font-semibold border';
  switch (props.source) {
    case 'frontend':
      return base + ' bg-amber-50 text-amber-800 border-amber-200 text-amber-700';
    case 'api':
      return base + ' bg-rose-50 text-rose-800 border-rose-200 text-rose-700';
    case 'backend':
      return base + ' bg-red-50 text-red-800 border-red-200 text-red-700';
    case 'database':
      return base + ' bg-purple-50 text-purple-800 border-purple-200 text-purple-700';
    default:
      return base + ' bg-gray-50 text-gray-800 border-gray-200 text-gray-700';
  }
});
</script>

<template>
  <span :class="badgeClasses" :aria-label="`Sumber: ${sourceLabels[props.source] ?? props.source}`">
    {{ sourceLabels[props.source] ?? props.source }}
  </span>
</template>
