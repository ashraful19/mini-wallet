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
    oldName: {
        type: String,
        default: ''
    },
    oldEmail: {
        type: String,
        default: ''
    }
});

const name = ref(props.oldName);
const email = ref(props.oldEmail);
const password = ref('');
const passwordConfirmation = ref('');

const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

const handleSubmit = () => {
    document.getElementById('register-form').submit();
};
</script>

<template>
    <div class="space-y-8">
        <div class="space-y-2">
            <h1 class="text-2xl font-bold tracking-tight">Create an account</h1>
            <p class="text-sm text-muted-foreground">Enter your information to get started with Mini Wallet</p>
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
                    <Label for="name">Full Name</Label>
                    <Input
                        id="name"
                        v-model="name"
                        type="text"
                        name="name"
                        placeholder="John Doe"
                        required
                        autofocus
                    />
                </div>

                <div class="grid gap-2">
                    <Label for="email">Email</Label>
                    <Input
                        id="email"
                        v-model="email"
                        type="email"
                        name="email"
                        placeholder="name@example.com"
                        required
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

                <div class="grid gap-2">
                    <Label for="password_confirmation">Confirm Password</Label>
                    <Input
                        id="password_confirmation"
                        v-model="passwordConfirmation"
                        type="password"
                        name="password_confirmation"
                        placeholder="••••••••"
                        required
                    />
                </div>
            </div>

            <Button type="submit" class="w-full">Create account</Button>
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
            <span class="text-muted-foreground">Already have an account? </span>
            <a href="/login" class="font-medium text-primary hover:underline underline-offset-4">
                Sign in
            </a>
        </div>
    </div>

    <form id="register-form" method="POST" action="/register" style="display: none;">
        <input type="hidden" name="_token" :value="csrfToken">
        <input type="hidden" name="name" :value="name">
        <input type="hidden" name="email" :value="email">
        <input type="hidden" name="password" :value="password">
        <input type="hidden" name="password_confirmation" :value="passwordConfirmation">
    </form>
</template>

