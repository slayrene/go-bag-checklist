import { useToast } from "primevue/usetoast";

export function useShowToast(){
    const toast = useToast();

    const showToast = (type, message = '') => {
        const config = {
            success: { severity: 'success', summary: 'Success', detail: message || 'Action completed.', life: 3000 },
            error:   { severity: 'error',   summary: 'Error',   detail: message || 'Something went wrong.', life: 3000 },
            info:    { severity: 'info',    summary: 'Info',    detail: message || 'Information.', life: 3000 },
        }

        // GET TOAST DEPENDING OF WHICH TYPE AS INDEX (might add more type later)
        toast.add(config[type]);
    }

    return showToast;
}
