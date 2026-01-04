<script setup lang="ts">
import { useEditor, EditorContent, Extension } from '@tiptap/vue-3';
import StarterKit from '@tiptap/starter-kit';
import CodeBlockLowlight from '@tiptap/extension-code-block-lowlight';
import Image from '@tiptap/extension-image';
import { createLowlight, all } from 'lowlight';

const lowlight = createLowlight(all);
import { Button } from '@/components/ui/button';
import {
    Bold,
    Italic,
    List,
    ListOrdered,
    Code,
    Terminal,
    Heading1,
    Heading2,
    Heading3,
    Quote,
    Undo,
    Redo,
    Image as ImageIcon,
} from 'lucide-vue-next';
import { onBeforeUnmount, watch, ref } from 'vue';

interface Props {
    modelValue: string;
    placeholder?: string;
}

const props = withDefaults(defineProps<Props>(), {
    placeholder: 'Comece a escrever...',
});

const emit = defineEmits<{
    'update:modelValue': [value: string];
}>();

// Custom Terminal extension
const TerminalExtension = Extension.create({
    name: 'terminal',
    addGlobalAttributes() {
        return [
            {
                types: ['codeBlock'],
                attributes: {
                    'data-type': {
                        default: null,
                        parseHTML: (element) => element.getAttribute('data-type'),
                        renderHTML: (attributes) => {
                            if (!attributes['data-type']) {
                                return {};
                            }
                            return {
                                'data-type': attributes['data-type'],
                            };
                        },
                    },
                },
            },
        ];
    },
    addCommands() {
        return {
            setTerminal: () => ({ commands }: { commands: any }) => {
                return commands.setCodeBlock({ 'data-type': 'terminal' });
            },
        } as Record<string, any>;
    },
});

const fileInput = ref<HTMLInputElement | null>(null);
const isUploading = ref(false);

const editor = useEditor({
    content: props.modelValue,
    extensions: [
        StarterKit.configure({
            codeBlock: false,
        }),
        CodeBlockLowlight.configure({
            lowlight,
            defaultLanguage: null,
        }),
        TerminalExtension,
        Image.configure({
            inline: true,
            allowBase64: false,
        }),
    ],
    editorProps: {
        attributes: {
            class: 'prose prose-sm sm:prose lg:prose-lg xl:prose-2xl mx-auto focus:outline-none min-h-[400px] p-4',
        },
    },
    onUpdate: ({ editor }) => {
        emit('update:modelValue', editor.getHTML());
    },
});

watch(
    () => props.modelValue,
    (value) => {
        const isSame = editor.value?.getHTML() === value;
        if (!isSame) {
            editor.value?.commands.setContent(value || '');
        }
    },
);

onBeforeUnmount(() => {
    editor.value?.destroy();
});

const insertCodeBlock = () => {
    editor.value?.chain().focus().toggleCodeBlock().run();
};

const insertTerminalBlock = () => {
    (editor.value?.chain().focus() as any).setTerminal().run();
};

const handleImageUpload = async (event: Event) => {
    const target = event.target as HTMLInputElement;
    if (!target.files || !target.files[0]) return;

    const file = target.files[0];
    isUploading.value = true;

    try {
        const formData = new FormData();
        formData.append('image', file);

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

        const response = await fetch('/admin/blog/upload-image', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
            },
            credentials: 'same-origin',
            body: formData,
        });

        if (!response.ok) {
            if (response.status === 401) {
                alert('Você precisa estar autenticado para fazer upload de imagens. Por favor, faça login novamente.');
                return;
            }
            const errorData = await response.json().catch(() => ({}));
            throw new Error(errorData.message || `Erro ${response.status}: ${response.statusText}`);
        }

        const data = await response.json();

        if (data.success && data.url) {
            editor.value?.chain().focus().setImage({ src: data.url }).run();
        } else {
            throw new Error(data.message || 'Erro desconhecido ao fazer upload');
        }
    } catch (error) {
        console.error('Error uploading image:', error);
        alert('Erro ao fazer upload da imagem: ' + (error instanceof Error ? error.message : 'Erro desconhecido'));
    } finally {
        isUploading.value = false;
        if (target) {
            target.value = '';
        }
    }
};

const triggerImageUpload = () => {
    const input = fileInput.value;
    if (input && input instanceof HTMLInputElement) {
        input.click();
    }
};
</script>

<template>
    <div class="border rounded-lg overflow-hidden">
        <!-- Toolbar -->
        <div class="border-b bg-neutral-50 dark:bg-neutral-900 p-2 flex flex-wrap gap-1">
            <Button
                variant="ghost"
                size="sm"
                :class="{ 'bg-neutral-200 dark:bg-neutral-800': editor?.isActive('bold') }"
                @click="editor?.chain().focus().toggleBold().run()"
            >
                <Bold class="h-4 w-4" />
            </Button>
            <Button
                variant="ghost"
                size="sm"
                :class="{ 'bg-neutral-200 dark:bg-neutral-800': editor?.isActive('italic') }"
                @click="editor?.chain().focus().toggleItalic().run()"
            >
                <Italic class="h-4 w-4" />
            </Button>
            <div class="w-px h-6 bg-neutral-300 dark:bg-neutral-700 mx-1" />
            <Button
                variant="ghost"
                size="sm"
                :class="{ 'bg-neutral-200 dark:bg-neutral-800': editor?.isActive('heading', { level: 1 }) }"
                @click="editor?.chain().focus().toggleHeading({ level: 1 }).run()"
            >
                <Heading1 class="h-4 w-4" />
            </Button>
            <Button
                variant="ghost"
                size="sm"
                :class="{ 'bg-neutral-200 dark:bg-neutral-800': editor?.isActive('heading', { level: 2 }) }"
                @click="editor?.chain().focus().toggleHeading({ level: 2 }).run()"
            >
                <Heading2 class="h-4 w-4" />
            </Button>
            <Button
                variant="ghost"
                size="sm"
                :class="{ 'bg-neutral-200 dark:bg-neutral-800': editor?.isActive('heading', { level: 3 }) }"
                @click="editor?.chain().focus().toggleHeading({ level: 3 }).run()"
            >
                <Heading3 class="h-4 w-4" />
            </Button>
            <div class="w-px h-6 bg-neutral-300 dark:bg-neutral-700 mx-1" />
            <Button
                variant="ghost"
                size="sm"
                :class="{ 'bg-neutral-200 dark:bg-neutral-800': editor?.isActive('bulletList') }"
                @click="editor?.chain().focus().toggleBulletList().run()"
            >
                <List class="h-4 w-4" />
            </Button>
            <Button
                variant="ghost"
                size="sm"
                :class="{ 'bg-neutral-200 dark:bg-neutral-800': editor?.isActive('orderedList') }"
                @click="editor?.chain().focus().toggleOrderedList().run()"
            >
                <ListOrdered class="h-4 w-4" />
            </Button>
            <Button
                variant="ghost"
                size="sm"
                :class="{ 'bg-neutral-200 dark:bg-neutral-800': editor?.isActive('blockquote') }"
                @click="editor?.chain().focus().toggleBlockquote().run()"
            >
                <Quote class="h-4 w-4" />
            </Button>
            <div class="w-px h-6 bg-neutral-300 dark:bg-neutral-700 mx-1" />
            <Button
                variant="ghost"
                size="sm"
                :class="{ 'bg-neutral-200 dark:bg-neutral-800': editor?.isActive('codeBlock') }"
                @click="insertCodeBlock"
            >
                <Code class="h-4 w-4" />
            </Button>
            <Button
                variant="ghost"
                size="sm"
                @click="insertTerminalBlock"
            >
                <Terminal class="h-4 w-4" />
            </Button>
            <Button
                variant="ghost"
                size="sm"
                :disabled="isUploading"
                @click="triggerImageUpload"
            >
                <ImageIcon class="h-4 w-4" />
            </Button>
            <input
                ref="fileInput"
                type="file"
                accept="image/*"
                class="hidden"
                @change="handleImageUpload"
            />
            <div class="w-px h-6 bg-neutral-300 dark:bg-neutral-700 mx-1" />
            <Button
                variant="ghost"
                size="sm"
                @click="editor?.chain().focus().undo().run()"
                :disabled="!editor?.can().undo()"
            >
                <Undo class="h-4 w-4" />
            </Button>
            <Button
                variant="ghost"
                size="sm"
                @click="editor?.chain().focus().redo().run()"
                :disabled="!editor?.can().redo()"
            >
                <Redo class="h-4 w-4" />
            </Button>
        </div>

        <!-- Editor Content -->
        <div class="bg-white dark:bg-neutral-950">
            <EditorContent :editor="editor" />
        </div>
    </div>
</template>

<style>
.ProseMirror {
    outline: none;
}

.ProseMirror pre {
    background: #1e1e1e;
    color: #d4d4d4;
    font-family: 'Courier New', monospace;
    padding: 1rem;
    border-radius: 0.5rem;
    overflow-x: auto;
    margin: 1rem 0;
}

.ProseMirror pre[data-type="terminal"] {
    background: #0d1117;
    color: #c9d1d9;
    border-left: 3px solid #58a6ff;
    position: relative;
}

.ProseMirror pre code {
    background: transparent;
    color: inherit;
    font-size: 0.9em;
    padding: 0;
}

.ProseMirror pre.terminal-block {
    background: #0d1117;
    color: #c9d1d9;
    border-left: 3px solid #58a6ff;
}

.ProseMirror h1 {
    font-size: 2em;
    font-weight: bold;
    margin-top: 1em;
    margin-bottom: 0.5em;
}

.ProseMirror h2 {
    font-size: 1.5em;
    font-weight: bold;
    margin-top: 0.8em;
    margin-bottom: 0.4em;
}

.ProseMirror h3 {
    font-size: 1.25em;
    font-weight: bold;
    margin-top: 0.6em;
    margin-bottom: 0.3em;
}

.ProseMirror p {
    margin: 0.5em 0;
}

.ProseMirror ul,
.ProseMirror ol {
    margin: 0.5em 0;
    padding-left: 1.5em;
}

.ProseMirror blockquote {
    border-left: 3px solid #e5e7eb;
    padding-left: 1em;
    margin: 1em 0;
    font-style: italic;
    color: #6b7280;
}

.dark .ProseMirror blockquote {
    border-left-color: #4b5563;
    color: #9ca3af;
}

.ProseMirror img {
    max-width: 100%;
    height: auto;
    border-radius: 0.5rem;
    margin: 1rem 0;
}

.ProseMirror img.ProseMirror-selectednode {
    outline: 2px solid #3b82f6;
    outline-offset: 2px;
}
</style>

