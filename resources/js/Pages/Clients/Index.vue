<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import Button from '@/components/ui/Button.vue';
import Input from '@/components/ui/Input.vue';
import Card from '@/components/ui/Card.vue';
import Table from '@/components/ui/Table.vue';
import Dialog from '@/components/ui/Dialog.vue';
import Label from '@/components/ui/Label.vue';

const props = defineProps({
    clients: Object,
});

const search = ref('');
const showModal = ref(false);
const editingClient = ref(null);

const form = useForm({
    name: '',
    email: '',
    phone: '',
    address: '',
});

watch(search, (value) => {
    router.get(route('clients.index'), { search: value }, {
        preserveState: true,
        replace: true,
    });
});

const openCreateModal = () => {
    editingClient.value = null;
    form.reset();
    showModal.value = true;
};

const openEditModal = (client) => {
    editingClient.value = client;
    form.name = client.name;
    form.email = client.email;
    form.phone = client.phone;
    form.address = client.address;
    showModal.value = true;
};

const submit = () => {
    if (editingClient.value) {
        form.put(route('clients.update', editingClient.value.id), {
            onSuccess: () => closeModal(),
        });
    } else {
        form.post(route('clients.store'), {
            onSuccess: () => closeModal(),
        });
    }
};

const deleteClient = (id) => {
    if (confirm('Are you sure you want to delete this client?')) {
        router.delete(route('clients.destroy', id));
    }
};

const closeModal = () => {
    showModal.value = false;
    form.reset();
    editingClient.value = null;
};
</script>

<template>
    <Head title="Clients" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                    Clients
                </h2>
                <Button @click="openCreateModal">
                    Add Client
                </Button>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <Card class="p-6">
                    <div class="mb-6">
                        <Input
                            v-model="search"
                            placeholder="Search clients..."
                            class="max-w-sm"
                        />
                    </div>

                    <Table>
                        <thead>
                            <tr class="border-b transition-colors hover:bg-muted/50 data-[state=selected]:bg-muted">
                                <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Name</th>
                                <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Email</th>
                                <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Phone</th>
                                <th class="h-12 px-4 text-right align-middle font-medium text-muted-foreground">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="client in clients.data" :key="client.id" class="border-b transition-colors hover:bg-muted/50">
                                <td class="p-4 align-middle">{{ client.name }}</td>
                                <td class="p-4 align-middle">{{ client.email || '-' }}</td>
                                <td class="p-4 align-middle">{{ client.phone || '-' }}</td>
                                <td class="p-4 align-middle text-right">
                                    <div class="flex justify-end gap-2">
                                        <Button variant="outline" size="sm" @click="openEditModal(client)">
                                            Edit
                                        </Button>
                                        <Button variant="destructive" size="sm" @click="deleteClient(client.id)">
                                            Delete
                                        </Button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="clients.data.length === 0">
                                <td colspan="4" class="p-4 text-center text-muted-foreground">
                                    No clients found.
                                </td>
                            </tr>
                        </tbody>
                    </Table>

                    <!-- Pagination (Simple) -->
                    <div v-if="clients.links.length > 3" class="mt-6 flex justify-center gap-2">
                        <Link
                            v-for="(link, k) in clients.links"
                            :key="k"
                            :href="link.url"
                            v-html="link.label"
                            class="px-3 py-1 text-sm rounded-md border"
                            :class="{ 'bg-primary text-primary-foreground': link.active, 'text-muted-foreground': !link.url }"
                        />
                    </div>
                </Card>
            </div>
        </div>

        <!-- Create/Edit Modal -->
        <Dialog :show="showModal" @close="closeModal">
            <h3 class="text-lg font-semibold mb-4">
                {{ editingClient ? 'Edit Client' : 'Add New Client' }}
            </h3>
            
            <form @submit.prevent="submit" class="space-y-4">
                <div>
                    <Label for="name">Name</Label>
                    <Input id="name" v-model="form.name" class="mt-1" required />
                    <div v-if="form.errors.name" class="text-sm text-destructive mt-1">{{ form.errors.name }}</div>
                </div>

                <div>
                    <Label for="email">Email</Label>
                    <Input id="email" type="email" v-model="form.email" class="mt-1" />
                    <div v-if="form.errors.email" class="text-sm text-destructive mt-1">{{ form.errors.email }}</div>
                </div>

                <div>
                    <Label for="phone">Phone</Label>
                    <Input id="phone" v-model="form.phone" class="mt-1" />
                    <div v-if="form.errors.phone" class="text-sm text-destructive mt-1">{{ form.errors.phone }}</div>
                </div>

                <div>
                    <Label for="address">Address</Label>
                    <textarea
                        id="address"
                        v-model="form.address"
                        class="flex min-h-[80px] w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 mt-1"
                    ></textarea>
                    <div v-if="form.errors.address" class="text-sm text-destructive mt-1">{{ form.errors.address }}</div>
                </div>

                <div class="flex justify-end gap-3 mt-6">
                    <Button type="button" variant="outline" @click="closeModal">
                        Cancel
                    </Button>
                    <Button type="submit" :disabled="form.processing">
                        {{ editingClient ? 'Update' : 'Create' }}
                    </Button>
                </div>
            </form>
        </Dialog>
    </AuthenticatedLayout>
</template>
