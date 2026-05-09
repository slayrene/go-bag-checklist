import { useConfirm } from 'primevue/useconfirm';

export function useConfirmDialog(defaults = {}) {
    const confirm = useConfirm();

    const showConfirm = async (options = {}) => {
        const {
            message,
            header,
            icon,
            acceptLabel,
            rejectLabel,
            acceptSeverity,
            rejectSeverity,
            onAccept,
            onReject
        } = options;

        return new Promise((resolve) => {
            confirm.require({
                message: message ?? defaults.message ?? 'Are you sure?',
                header: header ?? defaults.header ?? 'Confirmation',
                icon: icon ?? defaults.icon ?? 'pi pi-info-circle',
                rejectProps: {
                    label: rejectLabel ?? defaults.rejectLabel ?? 'Cancel',
                    severity: rejectSeverity ?? defaults.rejectSeverity ?? 'secondary',
                    outlined: true
                },
                acceptProps: {
                    label: acceptLabel ?? defaults.acceptLabel ?? 'Delete',
                    severity: acceptSeverity ?? defaults.acceptSeverity ?? 'danger'
                },
                accept: async () => {
                    try {
                        if (onAccept) await onAccept();
                        resolve(true);
                    } catch (error) {
                        console.error('Confirm action error:', error);
                        resolve(false);
                    }
                },
                reject: async () => {
                    try {
                        if (onReject) await onReject();
                    } catch (error) {
                        console.error('Confirm reject error:', error);
                    }
                    resolve(false);
                }
            });
        });
    };

    return {
        showConfirm
    };
}