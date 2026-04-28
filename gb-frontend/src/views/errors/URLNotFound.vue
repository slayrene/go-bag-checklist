<script setup>
    import { useRouter } from 'vue-router';

    const router = useRouter();

    const goBack = () => {
        if (window.history.length > 1) {
            window.history.back();
        } else {
            router.push('/');
        }
    };
</script>
<template>
    <section class="min-h-screen flex items-center justify-center px-4 py-12 bg-linear-to-br from-slate-900 via-blue-900 to-slate-900">
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-10 left-10 w-72 h-72 bg-blue-500/10 rounded-full blur-3xl"></div>
            <div class="absolute bottom-10 right-10 w-96 h-96 bg-cyan-500/10 rounded-full blur-3xl"></div>
        </div>


        <div class="relative w-full max-w-2xl">
            <div class="bg-white/95 backdrop-blur-md border border-white/20 rounded-2xl shadow-2xl p-8 md:p-16 space-y-8">
                <div class="text-center space-y-4">
                    <div class="inline-flex items-center justify-center">
                        <div class="relative">
                            <div class="text-8xl md:text-9xl font-black bg-linear-to-r from-blue-600 via-cyan-500 to-blue-600 bg-clip-text text-transparent drop-shadow-lg select-none">
                                404
                            </div>
                        </div>
                    </div>


                    <div class="space-y-2">
                        <h1 class="text-2xl md:text-4xl font-bold text-slate-900">Page not found</h1>
                        <p class="text-slate-600 text-lg">
                            The page you're looking for doesn't exist or has been moved.
                        </p>
                    </div>
                </div>


                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <RouterLink to="/"
                                class="group flex items-center justify-center gap-3 px-6 py-4 rounded-xl bg-linear-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-101">
                        <span class="pi pi-home text-xl group-hover:scale-101 transition-transform"></span>
                        <span>Back to Home</span>
                    </RouterLink>


                    <button  @click="goBack"
                        class="group flex items-center cursor-pointer  justify-center gap-3 px-6 py-4 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-900 font-semibold shadow-lg">
                        <span class="pi pi-arrow-left text-xl group-hover:scale-110 transition-transform"></span>
                        <span>Go Back</span>
                    </button>
                </div>


                <div class="pt-6 border-t border-slate-200">
                    <p class="text-sm text-slate-600 text-center mb-4">Or try this helpful link:</p>
                    <div class="flex flex-wrap justify-center gap-2">
                        <RouterLink to="/checklist" class="inline-flex items-center gap-1 px-4 py-2 rounded-lg bg-cyan-100 hover:bg-cyan-200 text-cyan-700 text-sm font-medium transition-colors">
                            <span class="pi pi-briefcase text-sm"></span>
                            Checklist
                        </RouterLink>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>