<script setup lang="ts">
import Error from './Error.vue';
defineProps<{ message?: string; correlationId?: string; details?: unknown; route?: string }>();
</script>
<template>
  <Error
    status="503"
    code="SERVICE_UNAVAILABLE"
    source="backend"
    message="Layanan tidak tersedia."
    :correlationId="correlationId"
    :details="details"
    :route="route"
  />
</template>