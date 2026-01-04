<script setup lang="ts">
    import { ref, onMounted } from 'vue';

    interface Props {
        path: string;
        duration?: number;
        delay?: number;
        strokeWidth?: number;
        color?: string;
    }

    const props = withDefaults(defineProps<Props>(), {
        duration: 2,
        delay: 0,
        strokeWidth: 2,
        color: 'currentColor',
    });

    const pathRef = ref<SVGPathElement | null>(null);
    const pathLength = ref(0);

    onMounted(() => {
        if (pathRef.value) {
            pathLength.value = pathRef.value.getTotalLength();
            // Configura stroke-dasharray igual ao comprimento do path
            pathRef.value.style.strokeDasharray = `${pathLength.value}`;
            // Inicia com stroke-dashoffset igual ao comprimento (path invisível)
            pathRef.value.style.strokeDashoffset = `${pathLength.value}`;
        }
    });
    </script>

    <template>
        <svg
            width="100%"
            height="100%"
            viewBox="0 0 200 200"
            xmlns="http://www.w3.org/2000/svg"
            class="text-black dark:text-white"
        >
            <path
                ref="pathRef"
                :d="path"
                fill="none"
                :stroke="color"
                :stroke-width="strokeWidth"
                stroke-linecap="round"
                stroke-linejoin="round"
                class="stroke-black dark:stroke-white"
            >
                <animate
                    attributeName="stroke-dashoffset"
                    :from="pathLength"
                    to="0"
                    :dur="`${duration}s`"
                    :begin="`${delay}s`"
                    fill="freeze"
                />
            </path>
        </svg>
    </template>
