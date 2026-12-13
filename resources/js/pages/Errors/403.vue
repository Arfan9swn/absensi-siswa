<script setup lang="ts">
import Error from './Error.vue';
defineProps<{ message?: string; correlationId?: string; details?: unknown; route?: string }>();
</script>
<template>
  <Error
    status="403"
    code="FORBIDDEN"
    source="backend"
    message="Anda tidak memiliki akses ke halaman ini."
    :correlationId="correlationId"
    :details="details"
    :route="route"
  />
</template>