<script setup lang="ts">
import { computed } from 'vue';
import Toast from './Toast.vue';
import { useToast } from '@/composables/useToast';
import type { ToastPosition } from '@/types/toast';
import { cn } from '@/lib/utils';

interface Props {
    position?: ToastPosition;
}

const props = withDefaults(defineProps<Props>(), {
    position: 'top-right',
});

const { toasts, removeToast } = useToast();

const positionClasses = computed(() => {
    const positions: Record<ToastPosition, string> = {
        'top-right': 'top-4 right-4',
        'top-left': 'top-4 left-4',
        'bottom-right': 'bottom-4 right-4',
        'bottom-left': 'bottom-4 left-4',
        'top-center': 'top-4 left-1/2 -translate-x-1/2',
        'bottom-center': 'bottom-4 left-1/2 -translate-x-1/2',
    };
    return positions[props.position];
});
</script>

<template>
    <div
        v-if="toasts.length > 0"
        :class="cn('fixed z-[100] flex flex-col gap-2', positionClasses)"
        role="region"
        aria-live="polite"
        aria-label="Notifications"
    >
        <TransitionGroup
            name="toast"
            tag="div"
            class="flex flex-col gap-2"
        >
            <Toast
                v-for="toast in toasts"
                :key="toast.id"
                :toast="toast"
                @remove="removeToast"
            />
        </TransitionGroup>
    </div>
</template>

<style scoped>
.toast-enter-active,
.toast-leave-active {
    transition: all 0.3s ease;
}

.toast-enter-from {
    opacity: 0;
    transform: translateX(100%);
}

.toast-leave-to {
    opacity: 0;
    transform: translateX(100%);
}

.toast-move {
    transition: transform 0.3s ease;
}
</style>

