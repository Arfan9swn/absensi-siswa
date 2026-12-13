<script setup lang="ts">
import Error from './Error.vue';
defineProps<{ message?: string; correlationId?: string; details?: unknown; route?: string }>();
</script>
<template>
  <Error
    status="404"
    code="NOT_FOUND"
    source="backend"
    message="Halaman tidak ditemukan."
    :correlationId="correlationId"
    :details="details"
    :route="route"
  />
</template>