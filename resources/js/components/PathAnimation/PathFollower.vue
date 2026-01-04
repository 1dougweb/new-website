<script setup lang="ts">
    interface Props {
        path: string;
        duration?: number;
        delay?: number;
        objectSize?: number;
    }

    const props = withDefaults(defineProps<Props>(), {
        duration: 3,
        delay: 0,
        objectSize: 6,
    });

    const pathId = `path-${Math.random().toString(36).substring(2, 9)}`;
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

            <!-- Path visível (opcional) -->
            <path
                :d="path"
                fill="none"
                stroke="currentColor"
                :stroke-width="1"
                opacity="0.2"
                class="stroke-neutral-300 dark:stroke-neutral-700"
            />

            <!-- Objeto que percorre o path -->
            <circle :r="objectSize" fill="currentColor" class="fill-black dark:fill-white">
                <animateMotion
                    :dur="`${duration}s`"
                    :begin="`${delay}s`"
                    repeatCount="indefinite"
                >
                    <mpath :href="`#${pathId}`" />
                </animateMotion>
            </circle>
        </svg>
    </template>
