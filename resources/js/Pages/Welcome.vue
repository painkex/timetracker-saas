<script setup>
import { Head, Link } from '@inertiajs/vue3';
import Button from '@/components/ui/Button.vue';

defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
    laravelVersion: String,
    phpVersion: String,
});
</script>

<template>
    <Head title="TimeTracker - Professional Time Tracking for Freelancers" />
    
    <div class="min-h-screen bg-background text-foreground selection:bg-primary/20">
        <!-- Navigation -->
        <nav class="fixed top-0 w-full z-50 border-b bg-background/80 backdrop-blur-md">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16 items-center">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center text-primary-foreground font-bold">T</div>
                        <span class="text-xl font-bold tracking-tight">TimeTracker</span>
                    </div>
                    <div v-if="canLogin" class="flex items-center gap-4">
                        <Link v-if="$page.props.auth.user" :href="route('dashboard')">
                            <Button variant="ghost">Dashboard</Button>
                        </Link>
                        <template v-else>
                            <Link :href="route('login')">
                                <Button variant="ghost">Log in</Button>
                            </Link>
                            <Link v-if="canRegister" :href="route('register')">
                                <Button>Get Started</Button>
                            </Link>
                        </template>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <header class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden">
            <div class="absolute inset-0 -z-10">
                <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[1000px] h-[600px] bg-primary/10 blur-[120px] rounded-full"></div>
            </div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h1 class="text-5xl lg:text-7xl font-extrabold tracking-tight mb-6 bg-gradient-to-b from-foreground to-foreground/70 bg-clip-text text-transparent">
                    Master Your Time.<br />Scale Your Business.
                </h1>
                <p class="text-xl text-muted-foreground max-w-2xl mx-auto mb-10">
                    The simple, professional way for freelancers and agencies to track time, manage projects, and get paid faster.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <Link :href="route('register')">
                        <Button size="lg" class="w-full sm:w-auto text-lg px-8 py-6">Start Tracking Free</Button>
                    </Link>
                    <Button size="lg" variant="outline" class="w-full sm:w-auto text-lg px-8 py-6">View Demo</Button>
                </div>
            </div>
        </header>

        <!-- 3-Step Section -->
        <section class="py-24 bg-muted/30">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-3xl font-bold mb-4">How it works in 3 simple steps</h2>
                    <p class="text-muted-foreground">Everything you need to manage your professional workflow.</p>
                </div>
                <div class="grid md:grid-cols-3 gap-12">
                    <!-- Step 1 -->
                    <div class="relative group">
                        <div class="mb-6 w-16 h-16 bg-primary/10 rounded-2xl flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-primary-foreground transition-all duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold mb-3">1. Track Time</h3>
                        <p class="text-muted-foreground">Start the one-click timer or log hours manually. Assign time to specific projects and clients with ease.</p>
                    </div>
                    <!-- Step 2 -->
                    <div class="relative group">
                        <div class="mb-6 w-16 h-16 bg-primary/10 rounded-2xl flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-primary-foreground transition-all duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold mb-3">2. Manage Projects</h3>
                        <p class="text-muted-foreground">Organize your work by client and project. Monitor progress and stay on top of your billable hours.</p>
                    </div>
                    <!-- Step 3 -->
                    <div class="relative group">
                        <div class="mb-6 w-16 h-16 bg-primary/10 rounded-2xl flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-primary-foreground transition-all duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold mb-3">3. Get Paid</h3>
                        <p class="text-muted-foreground">Generate professional PDF invoices with a single click. Send them to clients and get paid for your hard work.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section class="py-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid lg:grid-cols-2 gap-16 items-center">
                    <div>
                        <h2 class="text-3xl font-bold mb-6">Powerful features for modern professionals</h2>
                        <ul class="space-y-4">
                            <li class="flex items-start gap-3">
                                <div class="mt-1 w-5 h-5 bg-primary/10 rounded-full flex items-center justify-center text-primary">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-semibold">Real-time Dashboard</p>
                                    <p class="text-muted-foreground">Get a birds-eye view of your productivity and earnings.</p>
                                </div>
                            </li>
                            <li class="flex items-start gap-3">
                                <div class="mt-1 w-5 h-5 bg-primary/10 rounded-full flex items-center justify-center text-primary">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-semibold">PDF Invoice Generation</p>
                                    <p class="text-muted-foreground">Beautiful, professional invoices ready for your clients.</p>
                                </div>
                            </li>
                            <li class="flex items-start gap-3">
                                <div class="mt-1 w-5 h-5 bg-primary/10 rounded-full flex items-center justify-center text-primary">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-semibold">Client Management</p>
                                    <p class="text-muted-foreground">Keep all your client details and project history in one place.</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                    <div class="bg-muted rounded-3xl p-8 aspect-video flex items-center justify-center border shadow-2xl overflow-hidden relative">
                        <div class="absolute inset-0 bg-gradient-to-br from-primary/20 to-transparent"></div>
                        <div class="relative bg-background border rounded-xl shadow-lg w-full h-full p-6">
                            <div class="flex items-center justify-between mb-8">
                                <div class="h-4 w-32 bg-muted rounded"></div>
                                <div class="h-8 w-8 bg-primary/20 rounded-full"></div>
                            </div>
                            <div class="space-y-4">
                                <div class="h-12 w-full bg-muted rounded"></div>
                                <div class="h-12 w-full bg-muted rounded"></div>
                                <div class="h-12 w-full bg-muted rounded"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="border-t py-12 bg-muted/20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row justify-between items-center gap-8">
                    <div class="flex items-center gap-2">
                        <div class="w-6 h-6 bg-primary rounded flex items-center justify-center text-primary-foreground text-xs font-bold">T</div>
                        <span class="font-bold tracking-tight">TimeTracker</span>
                    </div>
                    <div class="text-sm text-muted-foreground">
                        &copy; {{ new Date().getFullYear() }} TimeTracker SaaS. All rights reserved.
                    </div>
                    <div class="flex gap-6 text-sm text-muted-foreground">
                        <a href="#" class="hover:text-foreground transition-colors">Terms</a>
                        <a href="#" class="hover:text-foreground transition-colors">Privacy</a>
                        <a href="#" class="hover:text-foreground transition-colors">Contact</a>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</template>
