<script setup lang="ts">
import { ref } from 'vue';
import CommentForm from './CommentForm.vue';
import CommentList from './CommentList.vue';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { MessageCircle } from 'lucide-vue-next';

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

const props = defineProps<Props>();
</script>

<template>
    <div class="space-y-8">
        <Card>
            <CardHeader>
                <CardTitle class="flex items-center gap-2">
                    <MessageCircle class="h-5 w-5" />
                    Comentários
                    <span v-if="comments.length > 0" class="ml-2 text-sm font-normal text-neutral-500">
                        ({{ comments.length }})
                    </span>
                </CardTitle>
            </CardHeader>
            <CardContent class="space-y-8">
                <CommentForm :post-id="postId" />
                
                <div class="border-t border-neutral-200 pt-8 dark:border-neutral-800">
                    <CommentList :comments="comments" :post-id="postId" />
                </div>
            </CardContent>
        </Card>
    </div>
</template>

