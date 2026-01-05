export type ToastVariant = 'success' | 'error' | 'info' | 'warning';

export type ToastPosition = 'top-right' | 'top-left' | 'bottom-right' | 'bottom-left' | 'top-center' | 'bottom-center';

export interface Toast {
    id: string;
    title?: string;
    description?: string;
    variant: ToastVariant;
    duration?: number;
    action?: {
        label: string;
        onClick: () => void;
    };
}

