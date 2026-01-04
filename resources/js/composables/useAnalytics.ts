import { onMounted } from 'vue';
import { usePage } from '@inertiajs/vue3';

export function useAnalytics() {
    const page = usePage();

    const logPageView = async (pagePath: string, pageTitle?: string) => {
        try {
            const referrer = document.referrer || null;
            
            const response = await fetch('/api/analytics/page-view', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                },
                body: JSON.stringify({
                    page_path: pagePath,
                    page_title: pageTitle || document.title,
                    referrer: referrer,
                }),
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
        } catch (error) {
            console.error('Error logging page view:', error);
        }
    };

    const logClick = async (
        pagePath: string,
        elementType?: string,
        elementId?: string,
        elementText?: string,
        clickPosition?: { x: number; y: number }
    ) => {
        try {
            const response = await fetch('/api/analytics/click', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                },
                body: JSON.stringify({
                    page_path: pagePath,
                    element_type: elementType,
                    element_id: elementId,
                    element_text: elementText,
                    click_position_x: clickPosition?.x,
                    click_position_y: clickPosition?.y,
                }),
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
        } catch (error) {
            console.error('Error logging click:', error);
        }
    };

    const trackPageView = () => {
        const path = window.location.pathname;
        const title = document.title;
        logPageView(path, title);
    };

    return {
        logPageView,
        logClick,
        trackPageView,
    };
}

