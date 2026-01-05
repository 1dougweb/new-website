<script setup lang="ts">
import { ref, computed } from 'vue';
import { Button } from '@/components/ui/button';
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
import { Camera, X } from 'lucide-vue-next';
import { router } from '@inertiajs/vue3';
import { usePage } from '@inertiajs/vue3';

interface Props {
    currentAvatar?: string | null;
    currentAvatarUrl?: string;
}

const props = withDefaults(defineProps<Props>(), {
    currentAvatar: null,
    currentAvatarUrl: '',
});

const page = usePage();
const user = computed(() => (page.props as any).auth?.user);
const fileInput = ref<HTMLInputElement>();
const preview = ref<string | null>(null);
const isUploading = ref(false);
const error = ref<string | null>(null);

const avatarDisplayUrl = computed(() => {
    if (preview.value) {
        return preview.value;
    }
    if (props.currentAvatarUrl) {
        return props.currentAvatarUrl;
    }
    if (props.currentAvatar) {
        return `/storage/${props.currentAvatar}`;
    }
    if (user.value?.avatar_url) {
        return user.value.avatar_url;
    }
    if (user.value?.avatar) {
        return `/storage/${user.value.avatar}`;
    }
    const name = user.value?.name || 'U';
    const initials = name.substring(0, 2).toUpperCase();
    return `https://ui-avatars.com/api/?name=${encodeURIComponent(initials)}&background=random&color=fff&size=128`;
});

const handleFileSelect = (event: Event) => {
    const target = event.target as HTMLInputElement;
    const file = target.files?.[0];
    
    if (!file) return;

    // Validate file type
    if (!file.type.startsWith('image/')) {
        error.value = 'Por favor, selecione um arquivo de imagem.';
        return;
    }

    // Validate file size (2MB)
    if (file.size > 2 * 1024 * 1024) {
        error.value = 'A imagem não pode exceder 2MB.';
        return;
    }

    error.value = null;

    // Create preview
    const reader = new FileReader();
    reader.onload = (e) => {
        preview.value = e.target?.result as string;
    };
    reader.readAsDataURL(file);

    // Upload file
    uploadAvatar(file);
};

const uploadAvatar = async (file: File) => {
    isUploading.value = true;
    error.value = null;

    const formData = new FormData();
    formData.append('avatar', file);

    try {
        const response = await fetch('/settings/profile/avatar', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
            },
            body: formData,
        });

        const data = await response.json();

        if (data.success) {
            router.reload({ only: ['auth'] });
            preview.value = null;
        } else {
            error.value = data.message || 'Erro ao fazer upload da imagem.';
        }
    } catch (err) {
        error.value = 'Erro ao fazer upload da imagem.';
        console.error(err);
    } finally {
        isUploading.value = false;
    }
};

const deleteAvatar = async () => {
    if (!confirm('Tem certeza que deseja remover sua foto de perfil?')) {
        return;
    }

    try {
        const response = await fetch('/settings/profile/avatar', {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
            },
        });

        const data = await response.json();

        if (data.success) {
            router.reload({ only: ['auth'] });
            preview.value = null;
        }
    } catch (err) {
        console.error(err);
    }
};

const triggerFileSelect = () => {
    fileInput.value?.click();
};
</script>

<template>
    <div class="space-y-4">
        <div class="flex items-center gap-4">
            <div class="relative">
                <Avatar class="h-24 w-24">
                    <AvatarImage :src="avatarDisplayUrl" :alt="user?.name || 'Avatar'" />
                    <AvatarFallback>{{ (user?.name || 'U').substring(0, 2).toUpperCase() }}</AvatarFallback>
                </Avatar>
                <button
                    type="button"
                    @click="triggerFileSelect"
                    class="absolute bottom-0 right-0 flex h-8 w-8 items-center justify-center rounded-full bg-primary text-primary-foreground shadow-md hover:bg-primary/90"
                >
                    <Camera class="h-4 w-4" />
                </button>
            </div>

            <div class="flex flex-col gap-2">
                <Button
                    type="button"
                    variant="outline"
                    size="sm"
                    @click="triggerFileSelect"
                    :disabled="isUploading"
                >
                    {{ isUploading ? 'Enviando...' : 'Alterar foto' }}
                </Button>
                <Button
                    v-if="(props.currentAvatar || user?.avatar)"
                    type="button"
                    variant="ghost"
                    size="sm"
                    @click="deleteAvatar"
                >
                    <X class="h-4 w-4 mr-2" />
                    Remover foto
                </Button>
            </div>
        </div>

        <input
            ref="fileInput"
            type="file"
            accept="image/jpeg,image/png,image/jpg,image/gif,image/webp"
            class="hidden"
            @change="handleFileSelect"
        />

        <div v-if="error" class="text-sm text-destructive">
            {{ error }}
        </div>

        <p class="text-sm text-neutral-500">
            Formatos aceitos: JPEG, PNG, GIF, WEBP. Tamanho máximo: 2MB.
        </p>
    </div>
</template>

