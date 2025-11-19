<script setup>
import { ref } from 'vue';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Button } from '@/components/ui/button';
import { Alert, AlertDescription } from '@/components/ui/alert';

const props = defineProps({
    errors: {
        type: Array,
        default: () => []
    },
    oldEmail: {
        type: String,
        default: ''
    }
});

const email = ref(props.oldEmail);
const password = ref('');
const remember = ref(false);

const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

const handleSubmit = () => {
    document.getElementById('login-form').submit();
};
</script>

<template>
    <div class="space-y-8">
        <div class="space-y-2">
            <h1 class="text-2xl font-bold tracking-tight">Welcome back</h1>
            <p class="text-sm text-muted-foreground">Enter your credentials to sign in to your account</p>
        </div>

        <Alert v-if="errors.length > 0" variant="destructive">
            <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <AlertDescription>
                <p class="font-medium mb-1">There were some errors with your submission:</p>
                <ul class="list-disc list-inside space-y-1">
                    <li v-for="(error, index) in errors" :key="index">{{ error }}</li>
                </ul>
            </AlertDescription>
        </Alert>

        <form @submit.prevent="handleSubmit" class="space-y-6">
            <div class="grid gap-4">
                <div class="grid gap-2">
                    <Label for="email">Email</Label>
                    <Input
                        id="email"
                        v-model="email"
                        type="email"
                        name="email"
                        placeholder="name@example.com"
                        required
                        autofocus
                    />
                </div>

                <div class="grid gap-2">
                    <Label for="password">Password</Label>
                    <Input
                        id="password"
                        v-model="password"
                        type="password"
                        name="password"
                        placeholder="••••••••"
                        required
                    />
                </div>
            </div>

            <div class="flex items-center space-x-2">
                <input
                    id="remember"
                    v-model="remember"
                    type="checkbox"
                    name="remember"
                    class="peer h-4 w-4 shrink-0 rounded-sm border border-primary ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 data-[state=checked]:bg-primary data-[state=checked]:text-primary-foreground"
                >
                <Label for="remember" class="cursor-pointer">Remember me</Label>
            </div>

            <Button type="submit" class="w-full">Sign in</Button>
        </form>

        <div class="relative">
            <div class="absolute inset-0 flex items-center">
                <span class="w-full border-t"></span>
            </div>
            <div class="relative flex justify-center text-xs uppercase">
                <span class="bg-background px-2 text-muted-foreground">Or</span>
            </div>
        </div>

        <div class="text-center text-sm">
            <span class="text-muted-foreground">Don't have an account? </span>
            <a href="/register" class="font-medium text-primary hover:underline underline-offset-4">
                Sign up
            </a>
        </div>
    </div>

    <form id="login-form" method="POST" action="/login" style="display: none;">
        <input type="hidden" name="_token" :value="csrfToken">
        <input type="hidden" name="email" :value="email">
        <input type="hidden" name="password" :value="password">
        <input type="hidden" name="remember" :value="remember ? '1' : '0'">
    </form>
</template>

