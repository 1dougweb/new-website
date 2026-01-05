<script setup lang="ts">
import { ref, computed } from 'vue';
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
import { Button } from '@/components/ui/button';
import CommentForm from './CommentForm.vue';
import { Reply, MoreVertical } from 'lucide-vue-next';
import { usePage } from '@inertiajs/vue3';

interface User {
    id: number;
    name: string;
    avatar?: string;
    avatar_url?: string;
}

interface Comment {
    id: number;
    content: string;
    created_at: string;
    user: User | null;
    author_name: string;
    author_email?: string;
    replies?: Comment[];
    user_id?: number | null;
}

interface Props {
    comment: Comment;
    postId: number;
}

const props = defineProps<Props>();
const page = usePage();
const currentUser = (page.props as any).auth?.user;
const showReplyForm = ref(false);

const formatDate = (dateString: string) => {
    const date = new Date(dateString);
    return new Intl.DateTimeFormat('pt-BR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    }).format(date);
};

const avatarUrl = computed(() => {
    if (props.comment.user?.avatar_url) {
        return props.comment.user.avatar_url;
    }
    if (props.comment.user?.avatar) {
        return `/storage/${props.comment.user.avatar}`;
    }
    const name = props.comment.user?.name || props.comment.author_name || 'U';
    const initials = name.substring(0, 2).toUpperCase();
    return `https://ui-avatars.com/api/?name=${encodeURIComponent(initials)}&background=random&color=fff&size=128`;
});

const canEdit = computed(() => {
    return currentUser && (currentUser.id === props.comment.user_id || currentUser.is_admin);
});
</script>

<template>
    <div class="flex gap-4">
        <Avatar class="h-10 w-10">
            <AvatarImage :src="avatarUrl" :alt="comment.user?.name || comment.author_name" />
            <AvatarFallback>{{ (comment.user?.name || comment.author_name).substring(0, 2).toUpperCase() }}</AvatarFallback>
        </Avatar>

        <div class="flex-1 space-y-2">
            <div class="rounded-lg bg-neutral-50 p-4 dark:bg-neutral-900">
                <div class="mb-2 flex items-start justify-between">
                    <div>
                        <div class="font-semibold text-neutral-900 dark:text-neutral-100">
                            {{ comment.user?.name || comment.author_name }}
                        </div>
                        <div class="text-xs text-neutral-500">
                            {{ formatDate(comment.created_at) }}
                        </div>
                    </div>
                    <Button v-if="canEdit" variant="ghost" size="icon-sm">
                        <MoreVertical class="h-4 w-4" />
                    </Button>
                </div>

                <div class="prose prose-sm max-w-none text-neutral-700 dark:text-neutral-300 whitespace-pre-wrap">{{ comment.content }}</div>
            </div>

            <div class="flex items-center gap-2">
                <Button
                    variant="ghost"
                    size="sm"
                    @click="showReplyForm = !showReplyForm"
                    class="cursor-pointer"
                >
                    <Reply class="h-4 w-4" />
                    Responder
                </Button>
            </div>

            <div v-if="showReplyForm" class="ml-4 border-l-2 border-neutral-200 pl-4 dark:border-neutral-800">
                <CommentForm
                    :post-id="postId"
                    :parent-id="comment.id"
                    :on-success="() => { showReplyForm = false; }"
                />
            </div>

            <div v-if="comment.replies && comment.replies.length > 0" class="ml-4 space-y-4 border-l-2 border-neutral-200 pl-4 dark:border-neutral-800">
                <CommentItem
                    v-for="reply in comment.replies"
                    :key="reply.id"
                    :comment="reply"
                    :post-id="postId"
                />
            </div>
        </div>
    </div>
</template>

