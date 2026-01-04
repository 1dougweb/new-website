<script setup lang="ts">
import { ref, onMounted, nextTick } from 'vue';
import { Copy, Check } from 'lucide-vue-next';
import { Button } from '@/components/ui/button';

interface Props {
    content: string;
}

const props = defineProps<Props>();
const contentRef = ref<HTMLElement | null>(null);

onMounted(async () => {
    await nextTick();
    if (contentRef.value) {
        processCodeBlocks(contentRef.value);
    }
});

const processCodeBlocks = (container: HTMLElement) => {
    const codeBlocks = container.querySelectorAll('pre code');
    
    codeBlocks.forEach((codeElement) => {
        const preElement = codeElement.parentElement as HTMLElement;
        if (!preElement || preElement.dataset.processed) return;
        
        preElement.dataset.processed = 'true';
        const code = codeElement.textContent || '';
        const language = codeElement.className.replace('language-', '') || '';
        const isTerminal = preElement.hasAttribute('data-type') && preElement.getAttribute('data-type') === 'terminal';
        
        // Create wrapper
        const wrapper = document.createElement('div');
        wrapper.className = 'relative group my-4';
        
        // Create header
        const header = document.createElement('div');
        header.className = isTerminal
            ? 'flex items-center justify-between bg-neutral-950 px-4 py-2 border-b border-neutral-800 rounded-t-lg'
            : 'flex items-center justify-between bg-neutral-100 dark:bg-neutral-800 px-4 py-2 border-b border-neutral-200 dark:border-neutral-700 rounded-t-lg';
        
        const label = document.createElement('span');
        label.className = 'text-xs font-medium uppercase';
        if (isTerminal) {
            label.className += ' text-neutral-500';
            label.textContent = 'Terminal';
        } else {
            label.className += ' text-neutral-600 dark:text-neutral-400';
            label.textContent = language || 'Code';
        }
        header.appendChild(label);
        
        // Create copy button
        const copyButton = document.createElement('button');
        copyButton.className = 'flex items-center gap-1 px-2 py-1 text-xs rounded hover:bg-neutral-200 dark:hover:bg-neutral-700 transition-colors';
        if (isTerminal) {
            copyButton.className += ' text-green-400 hover:text-green-300 hover:bg-neutral-800';
        }
        
        const copyIcon = document.createElement('span');
        copyIcon.innerHTML = `<svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>`;
        const copyText = document.createElement('span');
        copyText.textContent = 'Copiar';
        copyText.className = 'copy-text';
        copyButton.appendChild(copyIcon);
        copyButton.appendChild(copyText);
        
        let copied = false;
        copyButton.addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(code);
                copied = true;
                copyIcon.innerHTML = `<svg class="h-3 w-3 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>`;
                copyText.textContent = 'Copiado!';
                copyText.className = 'copy-text text-green-500';
                setTimeout(() => {
                    copied = false;
                    copyIcon.innerHTML = `<svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>`;
                    copyText.textContent = 'Copiar';
                    copyText.className = 'copy-text';
                }, 2000);
            } catch (err) {
                console.error('Failed to copy:', err);
            }
        });
        
        header.appendChild(copyButton);
        
        // Create a copy of pre element
        const preClone = preElement.cloneNode(true) as HTMLElement;
        
        // Style the cloned pre element
        preClone.className = 'p-4 overflow-x-auto text-sm font-mono rounded-b-lg';
        if (isTerminal) {
            preClone.className += ' bg-neutral-900 text-green-400';
        } else {
            preClone.className += ' bg-neutral-50 dark:bg-neutral-900 text-neutral-900 dark:text-neutral-100';
        }
        
        // Wrap the pre element
        wrapper.appendChild(header);
        wrapper.appendChild(preClone);
        
        // Replace pre element with wrapper
        preElement.parentNode?.replaceChild(wrapper, preElement);
    });
};
</script>

<template>
    <div ref="contentRef" class="prose prose-lg dark:prose-invert max-w-none" v-html="content"></div>
</template>

