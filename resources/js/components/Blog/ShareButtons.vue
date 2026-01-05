<script setup lang="ts">
import { ref, computed } from 'vue';
import { Button } from '@/components/ui/button';
import { 
    Facebook, 
    Twitter, 
    Linkedin, 
    MessageCircle, 
    Mail, 
    Copy,
    Check
} from 'lucide-vue-next';

interface Props {
    postId: number;
    title: string;
    url: string;
}

const props = defineProps<Props>();
const copied = ref(false);

const shareUrl = computed(() => {
    if (typeof window !== 'undefined') {
        return window.location.href;
    }
    return props.url;
});

const trackShare = async (platform: string) => {
    try {
        await fetch('/api/share/track', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                post_id: props.postId,
                platform,
            }),
        });
    } catch (error) {
        console.error('Error tracking share:', error);
    }
};

const shareOnFacebook = () => {
    trackShare('facebook');
    const url = `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(shareUrl.value)}`;
    window.open(url, '_blank', 'width=600,height=400');
};

const shareOnTwitter = () => {
    trackShare('twitter');
    const url = `https://twitter.com/intent/tweet?url=${encodeURIComponent(shareUrl.value)}&text=${encodeURIComponent(props.title)}`;
    window.open(url, '_blank', 'width=600,height=400');
};

const shareOnLinkedIn = () => {
    trackShare('linkedin');
    const url = `https://www.linkedin.com/sharing/share-offsite/?url=${encodeURIComponent(shareUrl.value)}`;
    window.open(url, '_blank', 'width=600,height=400');
};

const shareOnWhatsApp = () => {
    trackShare('whatsapp');
    const url = `https://wa.me/?text=${encodeURIComponent(props.title + ' ' + shareUrl.value)}`;
    window.open(url, '_blank');
};

const shareViaEmail = () => {
    trackShare('email');
    const subject = encodeURIComponent(props.title);
    const body = encodeURIComponent(`Confira este artigo: ${props.title}\n\n${shareUrl.value}`);
    window.location.href = `mailto:?subject=${subject}&body=${body}`;
};

const copyLink = async () => {
    try {
        await navigator.clipboard.writeText(shareUrl.value);
        trackShare('copy_link');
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
    <div class="flex flex-wrap items-center gap-2">
        <Button
            variant="outline"
            size="sm"
            @click="shareOnFacebook"
            title="Compartilhar no Facebook"
        >
            <Facebook class="h-4 w-4" />
            <span class="sr-only">Facebook</span>
        </Button>

        <Button
            variant="outline"
            size="sm"
            @click="shareOnTwitter"
            title="Compartilhar no Twitter"
        >
            <Twitter class="h-4 w-4" />
            <span class="sr-only">Twitter</span>
        </Button>

        <Button
            variant="outline"
            size="sm"
            @click="shareOnLinkedIn"
            title="Compartilhar no LinkedIn"
        >
            <Linkedin class="h-4 w-4" />
            <span class="sr-only">LinkedIn</span>
        </Button>

        <Button
            variant="outline"
            size="sm"
            @click="shareOnWhatsApp"
            title="Compartilhar no WhatsApp"
        >
            <MessageCircle class="h-4 w-4" />
            <span class="sr-only">WhatsApp</span>
        </Button>

        <Button
            variant="outline"
            size="sm"
            @click="shareViaEmail"
            title="Compartilhar por Email"
        >
            <Mail class="h-4 w-4" />
            <span class="sr-only">Email</span>
        </Button>

        <Button
            variant="outline"
            size="sm"
            @click="copyLink"
            title="Copiar link"
        >
            <Check v-if="copied" class="h-4 w-4 text-green-600" />
            <Copy v-else class="h-4 w-4" />
            <span class="sr-only">{{ copied ? 'Copiado!' : 'Copiar link' }}</span>
        </Button>
    </div>
</template>

