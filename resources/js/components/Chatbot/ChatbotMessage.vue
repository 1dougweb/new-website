<script setup lang="ts">
import { computed } from 'vue';

type MessageType = 'bot' | 'user';

interface Message {
    type: MessageType;
    text: string;
    timestamp?: Date;
}

const props = defineProps<{
    message: Message;
}>();

const isBot = computed(() => props.message.type === 'bot');
</script>

<template>
    <div
        :class="[
            'flex',
            isBot ? 'justify-start' : 'justify-end',
        ]"
    >
        <div
            :class="[
                'max-w-[80%] rounded-lg px-4 py-2',
                isBot
                    ? 'bg-neutral-100 text-neutral-900 dark:bg-neutral-800 dark:text-neutral-100'
                    : 'bg-primary text-primary-foreground',
            ]"
        >
            <p class="text-sm">
                {{ message.text }}
            </p>
        </div>
    </div>
</template>

