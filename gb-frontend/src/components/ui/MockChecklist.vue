<template>
    <div class="bg-white dark:bg-slate-900 border border-[#dde1e9] dark:border-slate-800 rounded-2xl shadow-2xl overflow-hidden relative">
        <div class="bg-[#1E3E62] px-4 py-3 flex items-center gap-2">
        <span class="w-2 h-2 rounded-full bg-[#e91d1d]"></span>
        <span class="w-2 h-2 rounded-full bg-amber-600"></span>
        <span class="w-2 h-2 bg-green-500 rounded-full"></span>
        <div class="flex-1 h-4 mx-3 rounded bg-white/10"></div>
        <span class="text-[10px] font-mono text-white/60 tracking-widest">gobag · checklist</span>
        </div>
        <div class="p-5 space-y-4">
        <div class="text-[11px] font-mono uppercase tracking-[0.14em] text-[#8a94a6] dark:text-slate-400">Bag Checklist Form · MOCK SAMPLE</div>
        <div class="space-y-4">
            <div class="border border-[#dde1e9] dark:border-slate-800 rounded-lg p-3 bg-slate-50 dark:bg-slate-950">
            <p class="text-[11px] font-mono uppercase tracking-[0.12em] text-[#8a94a6] dark:text-slate-400 mb-3">Gobag Items</p>
            <div class="space-y-2">
                <div class="flex items-center justify-between p-3 rounded border border-[#eaecf0] dark:border-slate-700 bg-white dark:bg-slate-900 hover:bg-slate-50 dark:hover:bg-slate-800/50">
                <div>
                    <p class="text-[12px] font-semibold text-[#1E3E62] dark:text-slate-100">Sterile Gauze Packs</p>
                    <p class="text-[10px] text-[#8a94a6] dark:text-slate-500">Prescribed: 9 pieces</p>
                </div>
                <input type="number" value="9" class="w-12 px-2 py-1 text-sm font-mono border border-green-500 dark:border-green-600 rounded text-center bg-white dark:bg-slate-900 text-green-600 dark:text-green-400 font-semibold">
                </div>
                <div class="flex items-center justify-between p-3 rounded border border-[#eaecf0] dark:border-slate-700 bg-white dark:bg-slate-900 hover:bg-slate-50 dark:hover:bg-slate-800/50">
                <div>
                    <p class="text-[12px] font-semibold text-[#1E3E62] dark:text-slate-100">Elastic Bandages</p>
                    <p class="text-[10px] text-[#8a94a6] dark:text-slate-500">Prescribed: 5 pieces</p>
                </div>
                <input type="number" value="3" class="w-12 px-2 py-1 text-sm font-mono border border-amber-400 dark:border-amber-600 rounded text-center bg-white dark:bg-slate-900 text-amber-600 dark:text-amber-400 font-semibold">
                </div>
                <div class="flex items-center justify-between p-3 rounded border border-[#eaecf0] dark:border-slate-700 bg-white dark:bg-slate-900 hover:bg-slate-50 dark:hover:bg-slate-800/50">
                <div>
                    <p class="text-[12px] font-semibold text-[#1E3E62] dark:text-slate-100">Emergency Medicine</p>
                    <p class="text-[10px] text-[#8a94a6] dark:text-slate-500">Prescribed: 1 piece</p>
                </div>
                <input type="number" value="0" class="w-12 px-2 py-1 text-sm font-mono border border-red-400 dark:border-red-600 rounded text-center bg-white dark:bg-slate-900 text-red-600 dark:text-red-400 font-semibold">
                </div>
            </div>
            </div>
            <div class="border border-[#dde1e9] dark:border-slate-800 rounded-lg p-3 bg-slate-50 dark:bg-slate-950">
            <p class="text-[11px] font-mono uppercase tracking-[0.12em] text-[#8a94a6] dark:text-slate-400 mb-2">Remarks</p>
            <textarea placeholder="Add remaskrs about condition or issues..." class="w-full h-16 text-xs p-2 border border-[#dde1e9] dark:border-slate-700 rounded bg-white dark:bg-slate-900 text-[#1E3E62] dark:text-slate-100 placeholder-[#8a94a6] dark:placeholder-slate-500"></textarea>
            </div>
            <button class="w-full py-2 px-3 rounded-lg bg-green-600 hover:bg-green-700 text-white text-sm font-semibold transition-colors">
            Submit Checklist
            </button>
        </div>
        </div>
    </div>
</template>