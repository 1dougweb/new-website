import { ref } from 'vue';
import { router } from '@inertiajs/vue3';

type MessageType = 'bot' | 'user';

interface Message {
    type: MessageType;
    text: string;
    timestamp?: Date;
}

type ChatStep = 'name' | 'email' | 'whatsapp' | 'completed';

export function useChatbot() {
    const isOpen = ref(false);
    const messages = ref<Message[]>([]);
    const currentStep = ref<ChatStep | null>(null);
    const answers = ref<Record<string, string>>({});

    const startChat = () => {
        isOpen.value = true;
        currentStep.value = 'name';
        messages.value = [
            {
                type: 'bot',
                text: 'Olá! 👋 Bem-vindo! Vou te ajudar a entrar em contato conosco.',
            },
            {
                type: 'bot',
                text: 'Para começarmos, preciso de algumas informações.',
            },
            {
                type: 'bot',
                text: 'Qual é o seu nome?',
            },
        ];
    };

    const sendMessage = (text: string, type: MessageType = 'user') => {
        messages.value.push({
            type,
            text,
            timestamp: new Date(),
        });
    };

    const closeChat = () => {
        isOpen.value = false;
        currentStep.value = null;
        messages.value = [];
        answers.value = {};
    };

    const nextStep = (field: string, value: string) => {
        answers.value[field] = value;
        sendMessage(value, 'user');

        if (currentStep.value === 'name') {
            currentStep.value = 'email';
            messages.value.push({
                type: 'bot',
                text: `Prazer em conhecê-lo, ${value}! 😊`,
            });
            messages.value.push({
                type: 'bot',
                text: 'Qual é o seu e-mail?',
            });
        } else if (currentStep.value === 'email') {
            currentStep.value = 'whatsapp';
            messages.value.push({
                type: 'bot',
                text: 'Ótimo! Agora preciso do seu WhatsApp.',
            });
            messages.value.push({
                type: 'bot',
                text: 'Qual é o seu WhatsApp?',
            });
        }
    };

    const submitLead = async (data: { name: string; email: string; whatsapp: string }) => {
        try {
            sendMessage(data.whatsapp, 'user');

            messages.value.push({
                type: 'bot',
                text: 'Obrigado pelas informações! 🎉',
            });

            messages.value.push({
                type: 'bot',
                text: 'Nossa equipe entrará em contato em breve via WhatsApp.',
            });

            currentStep.value = 'completed';

            // Enviar para o backend
            router.post('/api/chatbot/lead', data, {
                preserveScroll: true,
                onSuccess: () => {
                    messages.value.push({
                        type: 'bot',
                        text: 'Seus dados foram enviados com sucesso! ✅',
                    });
                },
                onError: () => {
                    messages.value.push({
                        type: 'bot',
                        text: 'Ops! Ocorreu um erro. Por favor, tente novamente.',
                    });
                },
            });
        } catch (error) {
            console.error('Error submitting lead:', error);
            messages.value.push({
                type: 'bot',
                text: 'Ops! Ocorreu um erro. Por favor, tente novamente.',
            });
        }
    };

    return {
        isOpen,
        messages,
        currentStep,
        answers,
        startChat,
        sendMessage,
        closeChat,
        nextStep,
        submitLead,
    };
}

