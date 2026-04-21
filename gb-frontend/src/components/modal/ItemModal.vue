<script setup>
    import { useModalStore } from '@/stores/modal';
    import { useShowToast } from '@/composables/toast';
    import { useCategories } from '@/composables/categories';
    import { onMounted, ref, computed } from 'vue';
    import Dialog from 'primevue/dialog';
    import InputText from 'primevue/inputtext';
    import InputNumber from 'primevue/inputnumber';
    import Button from 'primevue/button';
    import api from '@/axios/api';
    import { Select } from 'primevue';
    import Label from '../shareable/Label.vue';

    const modal = useModalStore();
    const showToast = useShowToast();
    const isSubmitting = ref(false);
    const { categories, fetchCategories } = useCategories();

    onMounted(() => {
        initializeForm();
        fetchCategories();
    });

    const props = defineProps({
        item: {
            type: Object,
            default: () => ({})
        }
    });

    const form = ref({
        name: '',
        prescribe_quantity: 0,
        category_id: null,
    });

    const isDialogVisible = computed({
        get: () => modal.type === 'item',
        set: (value) => {
            if (!value) modal.onClose();
        }
    });

    const dialogMode = computed(() => {
        return props.item?.id ? 'Edit' : 'Create';
    });

    const categoryOptions = computed(() => {
        return categories.value.map(cat => ({
            label: cat.name,
            value: cat.id
        }));
    });

    const initializeForm = () => {
        if (props.item?.id) {
            form.value = {
                name: props.item.name || '',
                prescribe_quantity: props.item.prescribe_quantity || 0,
                category_id: props.item.category_id || null,
            };
        } else {
            resetForm();
        }
    };

    const validateForm = () => {
        const validations = [
            { condition: !form.value.name.trim(), message: 'Item name is required.' },
            { condition: form.value.prescribe_quantity === null, message: 'Prescribe quantity is required.' },
            { condition: !form.value.category_id, message: 'Category is required.' },
        ];

        for (const validation of validations) {
            if (validation.condition) {
                showToast('error', validation.message);
                return false;
            }
        }
        return true;
    };

    const saveItem = async () => {
        if (!validateForm()) return;

        isSubmitting.value = true;

        try {
            const payload = {
                name: form.value.name,
                prescribe_quantity: form.value.prescribe_quantity,
                category_id: form.value.category_id,
            };

            if (dialogMode.value === 'Create') {
                await api.post('/v1/items', payload);
                showToast('success', 'Item created successfully.');
            } else {
                await api.put(`/v1/items/${props.item.id}`, payload);
                showToast('success', 'Item updated successfully.');
            }
            modal.refetch++;
            modal.onClose();
        } catch (error) {
            showToast('error', error.response?.data?.message || `Failed to ${dialogMode.value.toLowerCase()} item.`);
        } finally {
            isSubmitting.value = false;
        }
    };

    const resetForm = () => {
        form.value = {
            name: '',
            prescribe_quantity: 0,
            category_id: null,
        };
    };
</script>

<template>
   <Dialog v-model:visible="isDialogVisible" modal :style="{ width: '32rem' }"
            contentClass="bg-white rounded-2xl" @hide="modal.onClose" @show="initializeForm">
        <template #header>
            <div class="text-lg font-bold text-slate-900">
                {{ dialogMode === 'Create' ? 'Create New Item' : 'Edit Item' }}
            </div>
        </template>
        <div class="flex flex-col gap-6 pt-2">
            <div class="flex flex-col gap-2">
                <Label for="item_name" text="Item Name" :required="true"/>
                <InputText v-model="form.name" id="item_name" type="text"
                    class="w-full" placeholder="e.g. First Aid Kit" autofocus required/>
            </div>
            <div class="flex flex-col gap-2">
                <Label for="item_quantity" text="Prescribe Quantity" :required="true"/>
                <InputNumber v-model="form.prescribe_quantity" id="item_quantity" 
                            :min="0" :use-grouping="false" class="w-full" required/>
            </div>
            <div class="flex flex-col gap-2">
                <Label for="item_category" text="Category" :required="true"/>
                <Select v-model="form.category_id" id="item_category" :options="categoryOptions" 
                         optionLabel="label" optionValue="value" placeholder="Select Category" class="w-full" required/>
            </div>
        </div>
        <template #footer>
            <div class="flex justify-end gap-3">
                <Button label="Cancel" severity="secondary" outlined @click="modal.onClose"
                    class="p-button-sm px-6 py-2"/>
                <Button :label="dialogMode === 'Create' ? 'Create Item' : 'Update Item'"
                        :loading="isSubmitting" severity="primary" class="p-button-sm px-6 py-2"
                        @click="saveItem"
                />
            </div>
        </template>
    </Dialog>
</template>
