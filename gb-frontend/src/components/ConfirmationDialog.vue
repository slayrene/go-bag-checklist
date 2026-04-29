<script setup>
    import ConfirmDialog from 'primevue/confirmdialog';
    import { useConfirm } from 'primevue/useconfirm';

    const confirm = useConfirm();

    const props = defineProps({
        message: {
            type: String,
            default: 'Are you sure?'
        },
        header: {
            type: String,
            default: 'Confirm'
        },
        icon: {
            type: String,
            default: 'pi pi-info-circle'
        },
        acceptLabel: {
            type: String,
            default: 'Delete'
        },
        rejectLabel: {
            type: String,
            default: 'Cancel'
        },
        acceptSeverity: {
            type: String,
            default: 'danger'
        },
        rejectSeverity: {
            type: String,
            default: 'secondary'
        }
    });

    const emit = defineEmits(['accept', 'reject']);

    const showConfirm = (message = props.message) => {
        confirm.require({
            message,
            header: props.header,
            icon: props.icon,
            rejectProps: {
                label:  props.rejectLabel,
                severity: props.rejectSeverity,
                outlined: true
            },
            acceptProps: {
                label: props.acceptLabel,
                severity: props.acceptSeverity
            },
            accept: () => emit('accept'),
            reject: () => emit('reject')
        });
    };

    defineExpose({
        showConfirm
    });
</script>

<template>
    <ConfirmDialog></ConfirmDialog>
</template>
