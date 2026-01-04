<script setup lang="ts">
import { ref } from 'vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import ChatbotMessage from './ChatbotMessage.vue';
import ChatbotInput from './ChatbotInput.vue';
import { useChatbot } from '@/composables/useChatbot';
import { MessageCircle, X } from 'lucide-vue-next';

const { isOpen, messages, currentStep, answers, startChat, closeChat, submitLead } = useChatbot();

const isMinimized = ref(false);

const toggleChat = () => {
    if (!isOpen.value) {
        startChat();
    } else {
        closeChat();
    }
};

const handleSubmit = async (data: { name: string; email: string; whatsapp: string }) => {
    await submitLead(data);
};
</script>

<template>
    <div class="fixed bottom-4 right-4 z-50">
        <!-- Chatbot Button -->
        <Button
            v-if="!isOpen"
            size="lg"
            class="h-14 w-14 rounded-full shadow-lg"
            @click="toggleChat"
        >
            <MessageCircle class="h-6 w-6" />
        </Button>

        <!-- Chatbot Window -->
        <Card
            v-else
            class="h-[600px] w-[400px] flex flex-col shadow-2xl transition-all duration-300 p-0 border-radius-lg overflow-hidden"
        >
            <div class="flex items-center justify-between border-b bg-primary p-4 text-primary-foreground">
                <div class="flex items-center gap-2">
                    <MessageCircle class="h-5 w-5" />
                    <h3 class="font-semibold text-lg">
                        Fale Conosco
                    </h3>
                </div>
                <Button
                    variant="ghost"
                    size="icon"
                    class="text-primary-foreground hover:bg-primary-foreground/20"
                    @click="toggleChat"
                >
                    <X class="h-4 w-4" />
                </Button>
            </div>

            <CardContent class="flex-1 overflow-y-auto p-4">
                <div class="space-y-4">
                    <ChatbotMessage
                        v-for="(message, index) in messages"
                        :key="index"
                        :message="message"
                    />
                </div>
            </CardContent>

            <div class="border-t p-4">
                <ChatbotInput
                    :current-step="currentStep"
                    :answers="answers"
                    @submit="handleSubmit"
                />
            </div>
        </Card>
    </div>
</template>
