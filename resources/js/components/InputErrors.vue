<script setup lang="ts">
defineProps<{
    errors?: string
}>()
</script>

<template>
    <Message
        v-if="errors"
        severity="error"
        variant="simple"
        size="small"
    >
        {{ errors }}
    </Message>
</template>
