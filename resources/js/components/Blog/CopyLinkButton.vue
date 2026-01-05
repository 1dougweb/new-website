<script setup lang="ts">
import { ref } from 'vue';
import { Button } from '@/components/ui/button';
import { Copy, Check } from 'lucide-vue-next';

interface Props {
    postId: number;
    url?: string;
}

const props = withDefaults(defineProps<Props>(), {
    url: '',
});

const copied = ref(false);

const linkUrl = computed(() => {
    if (typeof window !== 'undefined') {
        return window.location.href;
    }
    return props.url;
});

const copyLink = async () => {
    try {
        await navigator.clipboard.writeText(linkUrl.value);
        
        // Track the copy
        try {
            await fetch('/api/link-copy/track', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    post_id: props.postId,
                }),
            });
        } catch (error) {
            console.error('Error tracking link copy:', error);
        }

        copied.value = true;
        setTimeout(() => {
            copied.value = false;
        }, 2000);
    } catch (error) {
        console.error('Error copying link:', error);
    }
};
</script>

<template>
    <Button
        variant="outline"
        size="sm"
        @click="copyLink"
        :title="copied ? 'Link copiado!' : 'Copiar link'"
    >
        <Check v-if="copied" class="h-4 w-4 text-green-600" />
        <Copy v-else class="h-4 w-4" />
        <span class="ml-2">{{ copied ? 'Copiado!' : 'Copiar Link' }}</span>
    </Button>
</template>

