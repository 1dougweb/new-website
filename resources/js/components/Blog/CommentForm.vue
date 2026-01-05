<script setup lang="ts">
import { ref, computed } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { router } from '@inertiajs/vue3';
import { usePage } from '@inertiajs/vue3';
import Textarea from '@/components/ui/textarea/Textarea.vue';
import InputError from '@/components/InputError.vue';

interface Props {
    postId: number;
    parentId?: number | null;
    onSuccess?: () => void;
}

const props = withDefaults(defineProps<Props>(), {
    parentId: null,
});

const page = usePage();
const user = computed(() => (page.props as any).auth?.user);
const isAuthenticated = computed(() => !!user.value);

const form = useForm({
    content: '',
    name: user.value?.name || '',
    email: user.value?.email || '',
    parent_id: props.parentId,
});

const isSubmitting = ref(false);

const submit = () => {
    isSubmitting.value = true;

    form.post(`/blog/${props.postId}/comments`, {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
            if (props.onSuccess) {
                props.onSuccess();
            } else {
                router.reload({ only: ['comments'] });
            }
            isSubmitting.value = false;
        },
        onError: () => {
            isSubmitting.value = false;
        },
    });
};
</script>

<template>
    <form @submit.prevent="submit" class="space-y-4">
        <div v-if="!isAuthenticated" class="grid gap-4 md:grid-cols-2">
            <div>
                <Label for="name">Nome *</Label>
                <Input
                    id="name"
                    v-model="form.name"
                    type="text"
                    required
                    placeholder="Seu nome"
                    class="mt-1"
                />
                <InputError :message="form.errors.name" />
            </div>
            <div>
                <Label for="email">Email *</Label>
                <Input
                    id="email"
                    v-model="form.email"
                    type="email"
                    required
                    placeholder="seu@email.com"
                    class="mt-1"
                />
                <InputError :message="form.errors.email" />
            </div>
        </div>

        <div>
            <Label for="content">Comentário *</Label>
            <Textarea
                id="content"
                v-model="form.content"
                required
                placeholder="Escreva seu comentário..."
                class="mt-1 min-h-[100px]"
            />
            <InputError :message="form.errors.content" />
        </div>

        <Button type="submit" :disabled="isSubmitting || form.processing" class="cursor-pointer">
            <span v-if="isSubmitting || form.processing">Enviando...</span>
            <span v-else>Enviar Comentário</span>
        </Button>
    </form>
</template>

