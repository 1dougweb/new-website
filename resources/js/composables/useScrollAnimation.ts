import { ref, onMounted, onUnmounted, type Ref } from 'vue';

export function useScrollAnimation(
    elementRef: Ref<HTMLElement | null>,
    options: {
        threshold?: number;
        rootMargin?: string;
        animationClass?: string;
    } = {}
) {
    const { threshold = 0.1, rootMargin = '0px', animationClass = 'animate-fade-in' } = options;
    const isVisible = ref(false);

    let observer: IntersectionObserver | null = null;

    onMounted(() => {
        if (!elementRef.value) return;

        observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        isVisible.value = true;
                        // Opcional: desconectar após primeira animação
                        // observer?.disconnect();
                    }
                });
            },
            {
                threshold,
                rootMargin,
            }
        );

        observer.observe(elementRef.value);
    });

    onUnmounted(() => {
        if (observer && elementRef.value) {
            observer.unobserve(elementRef.value);
            observer.disconnect();
        }
    });

    return {
        isVisible,
        animationClass,
    };
}

