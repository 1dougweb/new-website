import { watch } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { useToast } from './useToast';

export function useInertiaToast() {
    const page = usePage();
    const { success, error, info, warning } = useToast();

    // Watch for flash messages from Laravel
    watch(
        () => page.props.flash,
        (flash) => {
            if (!flash) return;

            if (flash.success) {
                success('Sucesso', flash.success);
            }

            if (flash.error) {
                error('Erro', flash.error);
            }

            if (flash.info) {
                info('Informação', flash.info);
            }

            if (flash.warning) {
                warning('Aviso', flash.warning);
            }
        },
        { deep: true, immediate: true },
    );

    return {
        success,
        error,
        info,
        warning,
    };
}

