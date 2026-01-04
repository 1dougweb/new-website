<script setup lang="ts">
import { onMounted, onUnmounted, watch } from 'vue';

const props = defineProps<{
    schema: Record<string, unknown>;
}>();

let scriptElement: HTMLScriptElement | null = null;

const injectScript = () => {
    // Remove existing script if it exists
    if (scriptElement) {
        scriptElement.remove();
    }

    // Create and inject the script tag
    scriptElement = document.createElement('script');
    scriptElement.type = 'application/ld+json';
    scriptElement.textContent = JSON.stringify(props.schema);
    document.head.appendChild(scriptElement);
};

onMounted(() => {
    injectScript();
});

onUnmounted(() => {
    if (scriptElement) {
        scriptElement.remove();
        scriptElement = null;
    }
});

// Watch for schema changes and update the script
watch(
    () => props.schema,
    () => {
        injectScript();
    },
    { deep: true },
);
</script>

<template>
    <!-- JSON-LD schema is injected into document head via script -->
</template>

