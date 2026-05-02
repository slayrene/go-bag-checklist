<script setup>
    import { useModalStore } from '@/stores/modal';
    import { useShowToast } from '@/composables/toast';
    import { onMounted, ref, computed } from 'vue';
    import Dialog from 'primevue/dialog';
    import InputText from 'primevue/inputtext';
    import Button from 'primevue/button';
    import api from '@/axios/api';
    import Label from '../shareable/Label.vue';

    const modal = useModalStore();
    const showToast = useShowToast();
    const isSubmitting = ref(false);

    onMounted(() => {
        initializeForm();
    });

    const props = defineProps({
        category: {
            type: Object,
            default: () => ({})
        }
    });

    const form = ref({
        name: '',
    });

    const isDialogVisible = computed({
        get: () => modal.type === 'category',
        set: (value) => {
            if (!value) modal.onClose();
        }
    });

    const dialogMode = computed(() => {
        return props.category?.id ? 'Edit' : 'Create';
    });

    const initializeForm = () => {
        if (props.category?.id) {
            form.value = {
                name: props.category.name || '',
            };
        } else {
            resetForm();
        }
    };

    const saveCategory = async () => {

        isSubmitting.value = true;
        try {
            const payload = {
                name: form.value.name,
            };

            if (dialogMode.value === 'Create') {
                await api.post('/v1/categories', payload);
                showToast('success', 'Category created successfully.');
            } else {
                await api.put(`/v1/categories/${props.category.id}`, payload);
                showToast('success', 'Category updated successfully.');
            }
            modal.refetch++;
            modal.onClose();
        } catch (error) {
            showToast('error', error.response?.data?.message || `Failed to ${dialogMode.value.toLowerCase()} category.`);
        } finally {
            isSubmitting.value = false;
        }
    };

    const resetForm = () => {
        form.value = {
            name: '',
        };
    };
</script>

<template>
   <Dialog v-model:visible="isDialogVisible" modal :style="{ width: '32rem' }"
            contentClass="bg-white rounded-2xl" @hide="modal.onClose" @show="initializeForm">
        <template #header>
            <div class="flex flex-col gap-1">
                <h2 class="text-lg font-semibold text-slate-900">
                    {{ dialogMode === 'Create' ? 'Create New Category' : 'Edit Category' }}
                </h2>
                <p class="text-sm text-slate-500">
                    Fill in the details below to {{ dialogMode === 'Create' ? 'create' : 'update' }} a category.
                </p>
            </div>
        </template>
        <div class="flex flex-col gap-6 pt-2">
            <div class="flex flex-col gap-2">
                <Label for="category_name" text="Category Name" :required="true"/>
                <InputText v-model="form.name" id="category_name" type="text"
                    class="w-full" placeholder="e.g. Electronics" autofocus required/>
            </div>
        </div>
        <template #footer>
            <div class="w-full">
                <Button
                    :label="dialogMode === 'Create' ? 'Create Category' : 'Update Category'"
                    :loading="isSubmitting"
                    severity="primary"
                    class="w-full p-button-sm px-6 py-2"
                    @click="saveCategory"
                />
            </div>
        </template>
    </Dialog>
</template>
