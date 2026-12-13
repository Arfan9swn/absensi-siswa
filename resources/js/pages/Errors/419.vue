<script setup lang="ts">
import Error from './Error.vue';
defineProps<{ message?: string; correlationId?: string; details?: unknown; route?: string }>();
</script>
<template>
  <Error
    status="419"
    code="SESSION_EXPIRED"
    source="frontend"
    message="Sesi kedaluwarsa."
    :correlationId="correlationId"
    :details="details"
    :route="route"
  />
</template>