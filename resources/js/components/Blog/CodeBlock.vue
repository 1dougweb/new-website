<script setup lang="ts">
import { ref } from 'vue';
import { Button } from '@/components/ui/button';
import { Copy, Check } from 'lucide-vue-next';

interface Props {
    code: string;
    language?: string;
    isTerminal?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    language: '',
    isTerminal: false,
});

const copied = ref(false);

const copyToClipboard = async () => {
    try {
        await navigator.clipboard.writeText(props.code);
        copied.value = true;
        setTimeout(() => {
            copied.value = false;
        }, 2000);
    } catch (err) {
        console.error('Failed to copy:', err);
    }
};
</script>

<template>
    <div class="relative group">
        <div
            :class="[
                'rounded-lg overflow-hidden border',
                isTerminal
                    ? 'bg-neutral-900 text-green-400 border-neutral-800 font-mono'
                    : 'bg-neutral-50 dark:bg-neutral-900 border-neutral-200 dark:border-neutral-800',
            ]"
        >
            <div
                v-if="!isTerminal"
                class="flex items-center justify-between bg-neutral-100 dark:bg-neutral-800 px-4 py-2 border-b border-neutral-200 dark:border-neutral-700"
            >
                <span v-if="language" class="text-xs font-medium text-neutral-600 dark:text-neutral-400 uppercase">
                    {{ language }}
                </span>
                <span v-else class="text-xs text-neutral-400">Code</span>
                <Button
                    variant="ghost"
                    size="sm"
                    class="h-7 px-2"
                    @click="copyToClipboard"
                >
                    <Check v-if="copied" class="h-3 w-3 text-green-600" />
                    <Copy v-else class="h-3 w-3" />
                    <span class="ml-1 text-xs">{{ copied ? 'Copiado!' : 'Copiar' }}</span>
                </Button>
            </div>
            <div
                v-else
                class="flex items-center justify-between bg-neutral-950 px-4 py-2 border-b border-neutral-800"
            >
                <span class="text-xs font-medium text-neutral-500">Terminal</span>
                <Button
                    variant="ghost"
                    size="sm"
                    class="h-7 px-2 text-green-400 hover:text-green-300 hover:bg-neutral-800"
                    @click="copyToClipboard"
                >
                    <Check v-if="copied" class="h-3 w-3 text-green-500" />
                    <Copy v-else class="h-3 w-3" />
                    <span class="ml-1 text-xs">{{ copied ? 'Copiado!' : 'Copiar' }}</span>
                </Button>
            </div>
            <pre
                :class="[
                    'p-4 overflow-x-auto text-sm',
                    isTerminal ? 'font-mono text-green-400' : 'font-mono text-neutral-900 dark:text-neutral-100',
                ]"
            ><code v-html="code"></code></pre>
        </div>
    </div>
</template>

