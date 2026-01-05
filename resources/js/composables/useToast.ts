import { ref } from 'vue';
import type { Toast, ToastVariant } from '@/types/toast';

const toasts = ref<Toast[]>([]);

let toastIdCounter = 0;

function generateId(): string {
    return `toast-${Date.now()}-${toastIdCounter++}`;
}

export function useToast() {
    const toast = (options: {
        title?: string;
        description?: string;
        variant?: ToastVariant;
        duration?: number;
        action?: {
            label: string;
            onClick: () => void;
        };
    }) => {
        const id = generateId();
        const toast: Toast = {
            id,
            title: options.title,
            description: options.description,
            variant: options.variant || 'info',
            duration: options.duration ?? 5000,
            action: options.action,
        };

        toasts.value.push(toast);

        // Auto remove after duration
        if (toast.duration && toast.duration > 0) {
            setTimeout(() => {
                removeToast(id);
            }, toast.duration);
        }

        return id;
    };

    const success = (title: string, description?: string) => {
        return toast({ title, description, variant: 'success' });
    };

    const error = (title: string, description?: string) => {
        return toast({ title, description, variant: 'error' });
    };

    const info = (title: string, description?: string) => {
        return toast({ title, description, variant: 'info' });
    };

    const warning = (title: string, description?: string) => {
        return toast({ title, description, variant: 'warning' });
    };

    const removeToast = (id: string) => {
        const index = toasts.value.findIndex((t) => t.id === id);
        if (index > -1) {
            toasts.value.splice(index, 1);
        }
    };

    const clear = () => {
        toasts.value = [];
    };

    return {
        toasts,
        toast,
        success,
        error,
        info,
        warning,
        removeToast,
        clear,
    };
}

