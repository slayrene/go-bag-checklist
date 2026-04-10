<script setup>
    import { reactive  } from 'vue'
    import { useModalStore } from '@/stores/modal';

    const close = useModalStore();
    const data = reactive({
        items: [
            { id: 1, name: 'Emergency First Aid Guide', initial: 1, current: 1, status: null, remarks: '' },
            { id: 2, name: 'Flashlight', initial: 4, current: 2, status: null, remarks: '' },
            { id: 3, name: 'Hot Water Bag', initial: 6, current: 2, status: null, remarks: '' },
        ]
    })

</script>

<template>
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4">
        <div class="rounded-xl w-full max-w-md bg-white shadow-lg flex flex-col max-h-[90vh]">
            <div class="flex items-center justify-between px-5 py-4 border-b">
                <div>
                    <p class="font-semibold text-sm">Validate checklist</p>
                    <p class="text-xs text-stone-400">Erish Faith - First Semester</p>
                </div>
                <button @click="close.onClose" class="text-stone-400 hover:text-stone-600">✕</button>
            </div>

            <div class="px-5 py-4 flex flex-col gap-3">
                <div
                    v-for="item in data.items"
                    :key="item.id"
                    class="bg-stone-50 rounded-lg p-3"
                >
                    <div class="flex items-center justify-between mb-2">
                        <div>
                            <p class="text-sm font-medium">{{ item.name }}</p>
                            <p class="text-xs text-stone-400">Initial: {{ item.initial }} · Current: {{ item.current }}</p>
                        </div>
                        <div class="flex gap-2">
                            <button
                                @click="item.status = 'valid'"
                                :class="item.status === 'valid' ? 'border-green-500 bg-green-50 text-green-600' : 'border-stone-200 text-stone-400'"
                                class="w-8 h-8 rounded-lg border text-sm"
                            >✓</button>
                            <button
                                @click="item.status = 'invalid'"
                                :class="item.status === 'invalid' ? 'border-red-400 bg-red-50 text-red-500' : 'border-stone-200 text-stone-400'"
                                class="w-8 h-8 rounded-lg border text-sm"
                            >✕</button>
                        </div>
                    </div>
                    <input
                        v-model="item.remarks"
                        type="text"
                        placeholder="Remarks..."
                        class="w-full text-xs border border-stone-200 rounded-lg px-3 py-1.5 focus:outline-none focus:ring-1 focus:ring-stone-300"
                    />
                </div>
            </div>

            <div class="flex justify-end gap-2 px-5 py-4 border-t">
                <button @click="close" class="px-4 py-2 text-sm rounded-lg border border-stone-200 text-stone-500">
                    Cancel
                </button>
                <button class="px-4 py-2 text-sm rounded-lg bg-stone-900 text-white">
                    Submit validation
                </button>
            </div>
        </div>
    </div>
</template>