<script setup>
    import ChecklistCard from '@/components/ui/ChecklistCard.vue';
    // SAMPLE DATA
    const goBags = [
        { 
            user: {
                first_name: "Erish",
                last_name: "Escobia"
            },
            items: [
                { name: 'Food Rations', quantity: 3 },
                { name: 'Water Bottle', quantity: 4 },
                { name: 'Flashlight',   quantity: 6 },
                { name: 'Can Goods',    quantity: 1 },
                { name: 'Bandages',     quantity: 7 },
            ],
            semester: "second",
            submitted_at: "Mar 28, 2025 · 9:42 AM"
        },
    ]
</script>

<template>
    <section class="mx-auto w-full max-w-7xl">
        <h1 class="mb-4 text-2xl font-bold text-slate-800">Pending Checklist</h1>
        <div class="grid gap-4 md:grid-cols-3">
            <ChecklistCard :goBags="goBags"/>
            <ChecklistCard :goBags="goBags"/>
            <ChecklistCard :goBags="goBags"/>
        </div>
    </section>
</template>