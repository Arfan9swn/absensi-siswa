<script setup lang="ts">
const props = defineProps<{ class?: string }>();
</script>

<template>
  <svg :class="props.class" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 0 0 6 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m-1.5 0h1.5m-16.5 0a2.25 2.25 0 0 1 0-4.5 2.25 2.25 0 0 1 0 4.5m0 0H18M3.75 16.5h2.25M3.75 16.5h16.5M3.75 16.5v-11.25A2.25 2.25 0 0 1 6 3h12a2.25 2.25 0 0 1 2.25 2.25v11.25m-18 0A2.25 2.25 0 0 0 6 18.75h2.25m14.25-2.25H18a2.25 2.25 0 0 0 0 4.5h2.25a2.25 2.25 0 0 0 0-4.5m2.25 0a2.25 2.25 0 0 1 0-4.5 2.25 2.25 0 0 1 0 4.5" />
  </svg>
</template>