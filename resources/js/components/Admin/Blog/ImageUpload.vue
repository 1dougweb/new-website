<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import { Button } from '@/components/ui/button';
import { X, Upload, Image as ImageIcon } from 'lucide-vue-next';

interface Props {
    modelValue: File | null;
    preview?: string | null;
    label?: string;
    accept?: string;
    maxSize?: number; // in MB
}

const props = withDefaults(defineProps<Props>(), {
    label: 'Selecionar Imagem',
    accept: 'image/*',
    maxSize: 5,
    preview: null,
});

const emit = defineEmits<{
    'update:modelValue': [value: File | null];
    'update:preview': [value: string | null];
}>();

const fileInput = ref<HTMLInputElement | null>(null);
const previewUrl = ref<string | null>(null);
const isUploading = ref(false);
const error = ref<string | null>(null);

const hasImage = computed(() => {
    const hasPreview = props.preview !== null && props.preview !== undefined && String(props.preview).trim() !== '';
    const hasModelValue = props.modelValue !== null;
    const hasPreviewUrl = previewUrl.value !== null;
    return hasModelValue || hasPreview || hasPreviewUrl;
});

const imageSrc = computed(() => {
    // Prioridade 1: Se há um novo arquivo selecionado (previewUrl)
    if (previewUrl.value) {
        return previewUrl.value;
    }
    // Prioridade 2: Se há um preview (imagem existente do banco)
    if (props.preview && props.preview !== null && props.preview !== undefined) {
        const preview = String(props.preview).trim();
        if (preview !== '') {
            // Se o preview já começa com http ou /, usar diretamente
            if (preview.startsWith('http') || preview.startsWith('/')) {
                return preview;
            }
            // Caso contrário, adicionar /storage/
            return `/storage/${preview}`;
        }
    }
    return null;
});

const handleFileSelect = (event: Event) => {
    const target = event.target as HTMLInputElement;
    if (target.files && target.files[0]) {
        const file = target.files[0];

        // Validate file size
        const fileSizeMB = file.size / (1024 * 1024);
        if (fileSizeMB > props.maxSize) {
            error.value = `O arquivo é muito grande. Tamanho máximo: ${props.maxSize}MB`;
            return;
        }

        // Validate file type
        if (!file.type.startsWith('image/')) {
            error.value = 'Por favor, selecione um arquivo de imagem válido';
            return;
        }

        error.value = null;
        emit('update:modelValue', file);

        // Create preview
        const reader = new FileReader();
        reader.onload = (e) => {
            previewUrl.value = e.target?.result as string;
            emit('update:preview', previewUrl.value);
        };
        reader.readAsDataURL(file);
    }
};

const removeImage = () => {
    emit('update:modelValue', null);
    emit('update:preview', null);
    previewUrl.value = null;
    error.value = null;
    if (fileInput.value) {
        fileInput.value.value = '';
    }
};

// Watch for preview prop changes - reset previewUrl quando preview muda
watch(() => props.preview, () => {
    // Se não há novo arquivo selecionado, resetar previewUrl para usar o preview prop
    if (!props.modelValue) {
        previewUrl.value = null;
    }
});

const triggerFileInput = () => {
    const input = fileInput.value;
    if (input && input instanceof HTMLInputElement) {
        input.click();
    }
};
</script>

<template>
    <div class="space-y-3">
        <div v-if="!hasImage" class="flex flex-col items-center justify-center rounded-lg border-2 border-dashed border-neutral-300 p-6 dark:border-neutral-700">
            <ImageIcon class="mb-4 h-12 w-12 text-neutral-400" />
            <p class="mb-2 text-sm font-medium text-neutral-700 dark:text-neutral-300">
                {{ label }}
            </p>
            <p class="mb-4 text-xs text-neutral-500">
                PNG, JPG, GIF até {{ maxSize }}MB
            </p>
            <Button
                type="button"
                variant="outline"
                size="sm"
                @click.stop.prevent="triggerFileInput"
            >
                <Upload class="mr-2 h-4 w-4 cursor-pointer" />
                Selecionar Arquivo
            </Button>
            <input
                ref="fileInput"
                type="file"
                :accept="accept"
                class="hidden"
                @change="handleFileSelect"
            />
        </div>

        <div v-else class="relative">
            <div class="group relative overflow-hidden rounded-lg border">
                <img
                    v-if="imageSrc"
                    :src="imageSrc"
                    :alt="label"
                    class="h-48 w-full object-cover"
                    @error="error = 'Erro ao carregar imagem'"
                />
                <div class="absolute inset-0 bg-black/50 opacity-0 transition-opacity group-hover:opacity-100">
                    <div class="flex h-full items-center justify-center gap-2">
                        <Button
                            type="button"
                            variant="outline"
                            size="sm"
                            class="bg-white/90 hover:bg-white"
                            @click.stop.prevent="triggerFileInput"
                        >
                            <Upload class="mr-2 h-4 w-4" />
                            Trocar
                        </Button>
                        <Button
                            type="button"
                            variant="destructive"
                            size="sm"
                            @click.stop.prevent="removeImage"
                        >
                            <X class="mr-2 h-4 w-4" />
                            Remover
                        </Button>
                    </div>
                </div>
            </div>
            <input
                ref="fileInput"
                type="file"
                :accept="accept"
                class="hidden"
                @change="handleFileSelect"
            />
        </div>

        <p v-if="error" class="text-sm text-destructive">
            {{ error }}
        </p>
    </div>
</template>
