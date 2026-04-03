<script setup>
import { ref } from 'vue';

    defineProps({
        goBags: {
            type: Object,
            default: () => ({})
        }
    })
    
    const initial = ref('');

    const getInitial = (firstName, lastName) => {
        initial.value = firstName[0] + lastName[0];
    }

</script>

<template>
    <div v-for="goBag in goBags" class="bg-white rounded-xl border border-slate-300  p-5 cursor-pointer hover:border-blue-500 duration-500">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-11 h-11 rounded-full bg-blue-100 flex items-center justify-center text-sm font-medium text-blue-700 shrink-0">
                {{ getInitial(goBag?.user?.first_name, goBag?.user?.last_name) }}
                {{ initial }}
            </div>
            <div class="flex-1">
                <p class="font-medium text-sm text-slate-800">
                    {{ goBag?.user?.first_name }}
                    {{ goBag?.user?.last_name }}
                </p>
                <p class="text-xs text-slate-400 mt-0.5">{{ goBag?.submitted_at }}</p>
            </div>
            <span
                class="text-xs font-medium px-2.5 py-1 rounded-lg"
                :class="goBag?.semester === 'first'
                    ? 'bg-green-100 text-green-700'
                    : 'bg-amber-100 text-amber-700'"
            >
                {{ goBag.semester === 'first' ? '1st Semester' : '2nd Semester' }}
            </span>
        </div>

        <div class="border-t border-slate-100 pt-3">
            <p class="text-xs font-medium text-slate-400 uppercase tracking-wider mb-2.5">Pendings</p>
            <div v-for="item in goBag?.items">
                <div class="flex items-center justify-between space-y-2">
                    <div class="flex items-center gap-2"> 
                        <div class="w-1.5 h-1.5 rounded-full bg-green-600 shrink-0"></div>
                        <span class="text-sm text-slate-700">{{ item?.name }}</span>
                    </div>
                    <span class="text-xs font-medium px-2.5 py-0.5 rounded-md bg-slate-100 text-slate-600">
                        x{{ item?.quantity }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</template>