<script setup lang="ts">
import { computed, onMounted, onUnmounted } from 'vue';
import type { Toast } from '@/types/toast';
import { cn } from '@/lib/utils';
import { X, CheckCircle2, XCircle, Info, AlertTriangle } from 'lucide-vue-next';
import { Button } from '@/components/ui/button';

interface Props {
    toast: Toast;
}

const props = defineProps<Props>();

const emit = defineEmits<{
    remove: [id: string];
}>();

const variantStyles = computed(() => {
    const styles = {
        success: 'bg-green-50 dark:bg-green-950 border-green-200 dark:border-green-800 text-green-900 dark:text-green-100',
        error: 'bg-red-50 dark:bg-red-950 border-red-200 dark:border-red-800 text-red-900 dark:text-red-100',
        info: 'bg-blue-50 dark:bg-blue-950 border-blue-200 dark:border-blue-800 text-blue-900 dark:text-blue-100',
        warning: 'bg-yellow-50 dark:bg-yellow-950 border-yellow-200 dark:border-yellow-800 text-yellow-900 dark:text-yellow-100',
    };
    return styles[props.toast.variant];
});

const icon = computed(() => {
    const icons = {
        success: CheckCircle2,
        error: XCircle,
        info: Info,
        warning: AlertTriangle,
    };
    return icons[props.toast.variant];
});

const IconComponent = icon.value;

const handleRemove = () => {
    emit('remove', props.toast.id);
};

let timeoutId: ReturnType<typeof setTimeout> | null = null;

onMounted(() => {
    if (props.toast.duration && props.toast.duration > 0) {
        timeoutId = setTimeout(() => {
            handleRemove();
        }, props.toast.duration);
    }
});

onUnmounted(() => {
    if (timeoutId) {
        clearTimeout(timeoutId);
    }
});
</script>

<template>
    <div
        :class="
            cn(
                'relative flex w-full items-start gap-3 rounded-lg border p-4 shadow-lg transition-all',
                variantStyles,
            )
        "
        role="alert"
    >
        <IconComponent class="mt-0.5 size-5 shrink-0" />
        <div class="flex-1 space-y-1">
            <p v-if="toast.title" class="text-sm font-semibold">
                {{ toast.title }}
            </p>
            <p v-if="toast.description" class="text-sm opacity-90">
                {{ toast.description }}
            </p>
            <Button
                v-if="toast.action"
                variant="ghost"
                size="sm"
                class="mt-2 h-auto p-0 text-sm font-normal underline"
                @click="toast.action.onClick"
            >
                {{ toast.action.label }}
            </Button>
        </div>
        <Button
            variant="ghost"
            size="icon"
            class="h-6 w-6 shrink-0 opacity-70 hover:opacity-100"
            @click="handleRemove"
        >
            <X class="size-4" />
        </Button>
    </div>
</template>

