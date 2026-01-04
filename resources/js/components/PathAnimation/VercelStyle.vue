<script setup lang="ts">
    import { ref, onMounted } from 'vue';

    interface Props {
        path: string;
        duration?: number;
        delay?: number;
        strokeWidth?: number;
        showObject?: boolean;
    }

    const props = withDefaults(defineProps<Props>(), {
        duration: 2,
        delay: 0,
        strokeWidth: 2,
        showObject: true,
    });

    const pathRef = ref<SVGPathElement | null>(null);
    const pathLength = ref(0);
    const pathId = `path-${Math.random().toString(36).substring(2, 9)}`;

    onMounted(() => {
        if (pathRef.value) {
            pathLength.value = pathRef.value.getTotalLength();
            pathRef.value.style.strokeDasharray = `${pathLength.value}`;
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
            <defs>
                <path :id="pathId" :d="path" fill="none" stroke="transparent" />
            </defs>

            <!-- Path animado (efeito de desenho) -->
            <path
                ref="pathRef"
                :d="path"
                fill="none"
                stroke="currentColor"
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

            <!-- Objeto que percorre o path -->
            <circle
                v-if="showObject"
                r="4"
                fill="currentColor"
                class="fill-black dark:fill-white"
            >
                <animateMotion
                    :dur="`${duration}s`"
                    :begin="`${delay}s`"
                    fill="freeze"
                >
                    <mpath :href="`#${pathId}`" />
                </animateMotion>
            </circle>
        </svg>
    </template>
