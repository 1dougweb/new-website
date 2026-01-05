<script setup lang="ts">
import CommentItem from './CommentItem.vue';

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
    comments: Comment[];
    postId: number;
}

defineProps<Props>();
</script>

<template>
    <div class="space-y-6">
        <div v-if="comments.length === 0" class="text-center py-8 text-neutral-500">
            <p>Nenhum comentário ainda. Seja o primeiro a comentar!</p>
        </div>

        <CommentItem
            v-for="comment in comments"
            :key="comment.id"
            :comment="comment"
            :post-id="postId"
        />
    </div>
</template>

