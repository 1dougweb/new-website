import { onMounted, onUnmounted, ref, type Ref } from 'vue';

export interface Dot {
    x: number;
    y: number;
    size: number;
    opacity: number;
    vx: number;
    vy: number;
}

export function useMouseDots(
    containerRef: Ref<HTMLElement | null>,
    dotCount = 50,
    maxDistance = 120,
) {
    const dots = ref<Dot[]>([]);
    const mouseX = ref(0);
    const mouseY = ref(0);
    const containerWidth = ref(0);
    const containerHeight = ref(0);
    let animationFrame: number | null = null;
    let resizeHandler: (() => void) | null = null;

    const initDots = () => {
        if (!containerRef.value) return;

        const rect = containerRef.value.getBoundingClientRect();
        containerWidth.value = rect.width;
        containerHeight.value = rect.height;

        dots.value = Array.from({ length: dotCount }, () => ({
            x: Math.random() * containerWidth.value,
            y: Math.random() * containerHeight.value,
            size: Math.random() * 4 + 1.5,
            opacity: Math.random() * 0.4 + 0.3,
            vx: (Math.random() - 0.5) * 0.5,
            vy: (Math.random() - 0.5) * 0.5,
        }));
    };

    const handleMouseMove = (event: MouseEvent) => {
        if (!containerRef.value) return;

        const rect = containerRef.value.getBoundingClientRect();
        mouseX.value = event.clientX - rect.left;
        mouseY.value = event.clientY - rect.top;
    };

    const animate = () => {
        if (!containerRef.value) return;

        dots.value.forEach((dot) => {
            // Move dots
            dot.x += dot.vx;
            dot.y += dot.vy;

            // Bounce off edges
            if (dot.x < 0 || dot.x > containerWidth.value) dot.vx *= -1;
            if (dot.y < 0 || dot.y > containerHeight.value) dot.vy *= -1;

            // Keep dots within bounds
            dot.x = Math.max(0, Math.min(containerWidth.value, dot.x));
            dot.y = Math.max(0, Math.min(containerHeight.value, dot.y));

            // Calculate distance from mouse
            const dx = mouseX.value - dot.x;
            const dy = mouseY.value - dot.y;
            const distance = Math.sqrt(dx * dx + dy * dy);

            // Increase opacity and size when near mouse
            if (distance < maxDistance) {
                const factor = 1 - distance / maxDistance;
                dot.opacity = Math.min(1, 0.3 + factor * 0.7);
                dot.size = Math.min(5.5, 1.5 + factor * 4);
            } else {
                dot.opacity = Math.max(0.3, dot.opacity * 0.95);
                dot.size = Math.max(1.5, dot.size * 0.95);
            }
        });

        animationFrame = requestAnimationFrame(animate);
    };

    onMounted(() => {
        if (!containerRef.value) return;

        initDots();
        containerRef.value.addEventListener('mousemove', handleMouseMove);
        animate();

        // Reinitialize on resize
        resizeHandler = () => {
            initDots();
        };
        window.addEventListener('resize', resizeHandler);
    });

    onUnmounted(() => {
        if (animationFrame !== null) {
            cancelAnimationFrame(animationFrame);
        }
        if (containerRef.value) {
            containerRef.value.removeEventListener('mousemove', handleMouseMove);
        }
        if (resizeHandler) {
            window.removeEventListener('resize', resizeHandler);
        }
    });

    return {
        dots,
    };
}
