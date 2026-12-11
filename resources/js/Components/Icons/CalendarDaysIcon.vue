<script setup lang="ts">
const props = defineProps<{ class?: string }>();
</script>

<template>
  <svg :class="props.class" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 18.75zM9 15h.008v.008H9V15zm0 3.75h.008v.008H9V18.75zm4.5 0h.008v.008h-.008v-.008zm0-3.75h.008v.008h-.008v-.008zm4.5 0h.008v.008h-.008v-.008zm0-3.75h.008v.008h-.008v-.008z" />
  </svg>
</template>