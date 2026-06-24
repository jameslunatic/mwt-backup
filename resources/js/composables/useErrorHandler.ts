import { router } from '@inertiajs/vue3';
import { ref } from 'vue';

export interface ErrorState {
    statusCode: number;
    statusText: string;
    message: string;
    incident_id: string;
}

const error = ref<ErrorState | null>(null);

export function useErrorHandler() {
    const handleError = (response: any) => {
        if (response?.status >= 500) {
            // Generate incident ID on client side as fallback
            const incidentId = `INC-${Math.random().toString(36).substr(2, 8).toUpperCase()}`;

            error.value = {
                statusCode: response.status || 500,
                statusText: response.statusText || 'Server Error',
                message: response.data?.message || 'Something went wrong on our end.',
                incident_id: response.data?.incident_id || incidentId,
            };

            // Navigate to error page
            router.visit('/error', {
                method: 'get',
                data: error.value,
                preserveScroll: true,
                preserveState: false,
            });
        }
    };

    const clearError = () => {
        error.value = null;
    };

    return {
        error,
        handleError,
        clearError,
    };
}
