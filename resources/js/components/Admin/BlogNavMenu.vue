<script setup lang="ts">
import {
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
    SidebarMenuSub,
    SidebarMenuSubButton,
    SidebarMenuSubItem,
} from '@/components/ui/sidebar';
import { Collapsible, CollapsibleContent, CollapsibleTrigger } from '@/components/ui/collapsible';
import { urlIsActive } from '@/lib/utils';
import { Link, usePage } from '@inertiajs/vue3';
import { 
    BookOpen, 
    ChevronRight, 
    FileText, 
    FolderTree, 
    Tag,
    MessageCircle
} from 'lucide-vue-next';
import { ref, computed } from 'vue';

const page = usePage();

const blogItems = [
    {
        title: 'Posts',
        href: '/admin/blog',
        icon: FileText,
    },
    {
        title: 'Categorias',
        href: '/admin/categories',
        icon: FolderTree,
    },
    {
        title: 'Tags',
        href: '/admin/tags',
        icon: Tag,
    },
    {
        title: 'Comentários',
        href: '/admin/comments',
        icon: MessageCircle,
    },
];

const isBlogActive = computed(() => {
    const currentUrl = page.url;
    // O item pai só fica ativo se a URL exata for /admin/blog (sem subitens)
    return urlIsActive('/admin/blog', currentUrl) && 
           !urlIsActive('/admin/blog/create', currentUrl) && 
           !currentUrl.includes('/admin/blog/') ||
           currentUrl === '/admin/blog';
});

const hasActiveSubItem = computed(() => {
    const currentUrl = page.url;
    return blogItems.some(item => urlIsActive(item.href, currentUrl));
});

const isOpen = ref(hasActiveSubItem.value);
</script>

<template>
    <SidebarMenuItem>
        <Collapsible v-model:open="isOpen">
            <CollapsibleTrigger as-child>
                <SidebarMenuButton
                    :is-active="false"
                    :tooltip="'Blog'"
                >
                    <BookOpen />
                    <span>Blog</span>
                    <ChevronRight class="ml-auto transition-transform duration-200" :class="{ 'rotate-90': isOpen }" />
                </SidebarMenuButton>
            </CollapsibleTrigger>
            <CollapsibleContent>
                <SidebarMenuSub>
                    <SidebarMenuSubItem
                        v-for="item in blogItems"
                        :key="item.title"
                    >
                        <SidebarMenuSubButton
                            as-child
                            :is-active="urlIsActive(item.href, page.url)"
                        >
                            <Link :href="item.href">
                                <component :is="item.icon" />
                                <span>{{ item.title }}</span>
                            </Link>
                        </SidebarMenuSubButton>
                    </SidebarMenuSubItem>
                </SidebarMenuSub>
            </CollapsibleContent>
        </Collapsible>
    </SidebarMenuItem>
</template>

