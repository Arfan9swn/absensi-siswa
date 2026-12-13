<script setup lang="ts">
import Error from './Error.vue';
defineProps<{ message?: string; correlationId?: string; details?: unknown; route?: string }>();
</script>
<template>
  <Error
    status="429"
    code="RATE_LIMITED"
    source="backend"
    message="Terlalu banyak permintaan."
    :correlationId="correlationId"
    :details="details"
    :route="route"
  />
</template>