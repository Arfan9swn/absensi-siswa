<script setup lang="ts">
import Error from './Error.vue';
defineProps<{ message?: string; correlationId?: string; details?: unknown; route?: string }>();
</script>
<template>
  <Error
    status="500"
    code="INTERNAL_ERROR"
    source="backend"
    message="Terjadi kesalahan pada server."
    :correlationId="correlationId"
    :details="details"
    :route="route"
  />
</template>