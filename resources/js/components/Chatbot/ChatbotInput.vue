<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { useChatbot } from '@/composables/useChatbot';

interface Props {
    currentStep: string | null;
    answers: Record<string, string>;
}

const props = defineProps<Props>();

const emit = defineEmits<{
    submit: [data: { name: string; email: string; whatsapp: string }];
}>();

const { nextStep } = useChatbot();

const inputValue = ref('');
const error = ref('');

const stepConfig = computed(() => {
    if (!props.currentStep) {
        return null;
    }

    const steps: Record<string, { label: string; placeholder: string; field: string; validator: (value: string) => boolean }> = {
        name: {
            label: 'Qual é o seu nome?',
            placeholder: 'Digite seu nome',
            field: 'name',
            validator: (value) => value.trim().length >= 2,
        },
        email: {
            label: 'Qual é o seu e-mail?',
            placeholder: 'Digite seu e-mail',
            field: 'email',
            validator: (value) => {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return emailRegex.test(value);
            },
        },
        whatsapp: {
            label: 'Qual é o seu WhatsApp?',
            placeholder: '(00) 00000-0000',
            field: 'whatsapp',
            validator: (value) => {
                const phoneRegex = /^[\d\s()+-]+$/;
                const digits = value.replace(/\D/g, '');
                return digits.length >= 10 && phoneRegex.test(value);
            },
        },
    };

    return steps[props.currentStep] || null;
});

const handleSubmit = () => {
    if (!stepConfig.value || !props.currentStep) {
        return;
    }

    const value = inputValue.value.trim();

    if (!value) {
        error.value = 'Por favor, preencha este campo';
        return;
    }

    if (!stepConfig.value.validator(value)) {
        error.value = 'Por favor, insira um valor válido';
        return;
    }

    error.value = '';

    if (props.currentStep === 'whatsapp') {
        // Último passo - enviar todos os dados
        emit('submit', {
            name: props.answers.name || '',
            email: props.answers.email || '',
            whatsapp: value,
        });
    } else {
        // Avançar para próximo passo
        nextStep(stepConfig.value.field, value);
    }

    inputValue.value = '';
};

watch(() => props.currentStep, () => {
    inputValue.value = '';
    error.value = '';
});
</script>

<template>
    <div v-if="stepConfig && currentStep !== 'completed'" class="space-y-2">
        <Label :for="stepConfig.field">
            {{ stepConfig.label }}
        </Label>
        <div class="flex gap-2">
            <Input
                :id="stepConfig.field"
                v-model="inputValue"
                :placeholder="stepConfig.placeholder"
                :class="{ 'border-red-500': error }"
                @keyup.enter="handleSubmit"
            />
            <Button @click="handleSubmit">
                Enviar
            </Button>
        </div>
        <p v-if="error" class="text-sm text-red-500">
            {{ error }}
        </p>
    </div>
</template>

