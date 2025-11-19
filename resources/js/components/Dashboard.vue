<script setup>
import { ref, onMounted, onUnmounted, computed } from 'vue';
import axios from 'axios';
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Button } from '@/components/ui/button';
import { Alert, AlertDescription } from '@/components/ui/alert';
import { Badge } from '@/components/ui/badge';
import { Separator } from '@/components/ui/separator';
import { ScrollArea } from '@/components/ui/scroll-area';

const balance = ref('0.00');
const transactions = ref([]);
const receiverId = ref('');
const amount = ref('');
const loading = ref(false);
const error = ref('');
const success = ref('');
const searchQuery = ref('');
const searchResults = ref([]);
const showSearchResults = ref(false);
const userName = ref('');
const userId = ref(null);

const fetchTransactions = async () => {
    try {
        const response = await axios.get('/api/transactions');
        balance.value = response.data.balance;
        transactions.value = response.data.transactions;
        if (response.data.user) {
            userName.value = response.data.user.name;
            userId.value = response.data.user.id;
        }
    } catch (err) {
        console.error('Error fetching transactions:', err);
    }
};

const searchUsers = async () => {
    if (searchQuery.value.length < 1) {
        searchResults.value = [];
        showSearchResults.value = false;
        return;
    }

    try {
        const response = await axios.get('/api/users/search', {
            params: { query: searchQuery.value }
        });
        searchResults.value = response.data;
        showSearchResults.value = true;
    } catch (err) {
        console.error('Error searching users:', err);
    }
};

const selectUser = (user) => {
    receiverId.value = user.id.toString();
    searchQuery.value = `${user.name} (ID: ${user.id})`;
    showSearchResults.value = false;
};

const clearSelection = () => {
    receiverId.value = '';
    searchQuery.value = '';
    searchResults.value = [];
    showSearchResults.value = false;
};

const submitTransfer = async () => {
    error.value = '';
    success.value = '';
    loading.value = true;

    try {
        await axios.post('/api/transactions', {
            receiver_id: parseInt(receiverId.value),
            amount: parseFloat(amount.value),
        });

        success.value = 'Transfer successful!';
        clearSelection();
        amount.value = '';
        await fetchTransactions();

        setTimeout(() => {
            success.value = '';
        }, 3000);
    } catch (err) {
        error.value = err.response?.data?.error || err.response?.data?.message || 'Transfer failed. Please try again.';
        setTimeout(() => {
            error.value = '';
        }, 5000);
    } finally {
        loading.value = false;
    }
};

const calculateCommission = computed(() => {
    const amt = parseFloat(amount.value);
    if (isNaN(amt) || amt <= 0) return '0.00';
    return (amt * 0.015).toFixed(2);
});

const calculateTotal = computed(() => {
    const amt = parseFloat(amount.value);
    if (isNaN(amt) || amt <= 0) return '0.00';
    const commission = amt * 0.015;
    const total = amt + commission;
    return total.toFixed(2);
});

let echo = null;

const setupPusher = () => {
    const pusherKey = import.meta.env.VITE_PUSHER_APP_KEY;
    const pusherCluster = import.meta.env.VITE_PUSHER_APP_CLUSTER;

    if (!pusherKey || !pusherCluster || pusherKey === 'your-pusher-key') {
        console.warn('⚠️ Pusher not configured. Set VITE_PUSHER_APP_KEY and VITE_PUSHER_APP_CLUSTER in .env');
        return;
    }

    if (typeof window !== 'undefined' && userId.value) {
        try {
            window.Pusher = Pusher;

            echo = new Echo({
                broadcaster: 'pusher',
                key: pusherKey,
                cluster: pusherCluster,
                forceTLS: true,
                authorizer: (channel) => {
                    return {
                        authorize: (socketId, callback) => {
                            axios.post('/broadcasting/auth', {
                                socket_id: socketId,
                                channel_name: channel.name
                            })
                            .then(response => {
                                callback(null, response.data);
                            })
                            .catch(error => {
                                callback(error);
                            });
                        }
                    };
                },
            });

            echo.private(`user.${userId.value}`)
                .listen('TransactionCreated', (e) => {
                    console.log('✅ Real-time transaction received:', e);
                    fetchTransactions();
                });

            console.log('✅ Pusher connected for user:', userId.value);
        } catch (error) {
            console.error('❌ Failed to setup Pusher:', error);
        }
    }
};

onMounted(async () => {
    await fetchTransactions();
    setupPusher();
});

onUnmounted(() => {
    if (echo) {
        echo.disconnect();
    }
});

const logout = async () => {
    try {
        await axios.post('/logout');
        window.location.href = '/';
    } catch (err) {
        console.error('Logout failed:', err);
        window.location.href = '/';
    }
};
</script>

<template>
    <div class="min-h-screen bg-background">
        <header class="sticky top-0 z-50 w-full border-b bg-background/95 backdrop-blur supports-[backdrop-filter]:bg-background/60">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex h-14 items-center max-w-7xl mx-auto">
                    <div class="mr-4 flex">
                        <span class="font-bold">Mini Wallet</span>
                    </div>
                    <div class="flex flex-1 items-center justify-end space-x-4">
                        <span class="text-sm text-muted-foreground">{{ userName }}</span>
                        <Button @click="logout" variant="ghost" size="sm">
                            Logout
                        </Button>
                    </div>
                </div>
            </div>
        </header>

        <main class="container mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto">
                <div class="grid gap-6 md:grid-cols-2 mb-6">
                <Card>
                    <CardHeader>
                        <CardTitle>Current Balance</CardTitle>
                        <CardDescription>Your available wallet balance</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div class="text-3xl font-bold">${{ balance }}</div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>Send Money</CardTitle>
                        <CardDescription>Transfer funds to another user</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <form @submit.prevent="submitTransfer" class="space-y-4">
                            <Alert v-if="error" variant="destructive">
                                <AlertDescription>{{ error }}</AlertDescription>
                            </Alert>

                            <Alert v-if="success" class="border-green-500 bg-green-50 text-green-900">
                                <AlertDescription>{{ success }}</AlertDescription>
                            </Alert>

                            <div class="space-y-2">
                                <Label for="search_user">Search Receiver</Label>
                                <div class="relative">
                                    <Input
                                        id="search_user"
                                        v-model="searchQuery"
                                        @input="searchUsers"
                                        @focus="searchQuery && searchUsers()"
                                        type="text"
                                        placeholder="Search by name, email, or ID"
                                        required
                                    />
                                    <div
                                        v-if="showSearchResults && searchResults.length > 0"
                                        class="absolute z-10 w-full mt-1 bg-popover border rounded-md shadow-lg max-h-60 overflow-auto"
                                    >
                                        <div
                                            v-for="user in searchResults"
                                            :key="user.id"
                                            @click="selectUser(user)"
                                            class="px-4 py-2 hover:bg-accent cursor-pointer"
                                        >
                                            <div class="font-medium">{{ user.name }}</div>
                                            <div class="text-sm text-muted-foreground">{{ user.email }} (ID: {{ user.id }})</div>
                                        </div>
                                    </div>
                                    <input type="hidden" v-model="receiverId" required />
                                </div>
                            </div>

                            <div class="space-y-2">
                                <Label for="amount">Amount</Label>
                                <Input
                                    id="amount"
                                    v-model="amount"
                                    type="number"
                                    step="0.01"
                                    placeholder="0.00"
                                    required
                                />
                                <p class="text-sm text-muted-foreground">
                                    Commission (1.5%): ${{ calculateCommission }}
                                </p>
                                <p class="text-sm font-medium">
                                    Total to be debited: ${{ calculateTotal }}
                                </p>
                            </div>

                            <Button type="submit" :disabled="loading" class="w-full">
                                {{ loading ? 'Processing...' : 'Send Money' }}
                            </Button>
                        </form>
                    </CardContent>
                </Card>
                </div>

                <Card>
                    <CardHeader>
                        <CardTitle>Transaction History</CardTitle>
                        <CardDescription>All your recent transactions</CardDescription>
                    </CardHeader>
                <CardContent>
                    <div v-if="transactions.length === 0" class="text-center py-8 text-muted-foreground">
                        No transactions yet
                    </div>
                    <ScrollArea v-else class="h-[400px]">
                        <div class="space-y-4">
                            <div
                                v-for="transaction in transactions"
                                :key="transaction.id"
                                class="flex items-center justify-between pb-4 border-b last:border-0"
                            >
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2">
                                        <Badge :variant="transaction.type === 'sent' ? 'destructive' : 'default'">
                                            {{ transaction.type === 'sent' ? 'Sent' : 'Received' }}
                                        </Badge>
                                        <span class="text-sm text-muted-foreground">
                                            {{ transaction.type === 'sent' ? 'To' : 'From' }}
                                            {{ transaction.type === 'sent' ? transaction.receiver : transaction.sender }}
                                        </span>
                                    </div>
                                    <div class="text-xs text-muted-foreground">
                                        {{ new Date(transaction.created_at).toLocaleString() }}
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div
                                        class="font-semibold"
                                        :class="transaction.type === 'sent' ? 'text-red-600' : 'text-green-600'"
                                    >
                                        {{ transaction.type === 'sent' ? '-' : '+' }}${{ transaction.amount }}
                                    </div>
                                    <div v-if="transaction.type === 'sent'" class="text-xs text-muted-foreground">
                                        Fee: ${{ transaction.commission_fee }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </ScrollArea>
                </CardContent>
            </Card>
            </div>
        </main>
    </div>
</template>
