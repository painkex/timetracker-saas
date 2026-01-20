<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, router, Link } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import Button from '@/components/ui/Button.vue';
import Input from '@/components/ui/Input.vue';
import Card from '@/components/ui/Card.vue';
import Table from '@/components/ui/Table.vue';
import Dialog from '@/components/ui/Dialog.vue';
import Label from '@/components/ui/Label.vue';
import Select from '@/components/ui/Select.vue';
import { cn } from '@/lib/utils';

const props = defineProps({
    invoices: Object,
    projects: Array,
});

const statusFilter = ref('');
const showModal = ref(false);
const editingInvoice = ref(null);

const form = useForm({
    project_id: '',
    status: 'draft',
    issued_date: new Date().toISOString().split('T')[0],
    due_date: new Date(Date.now() + 30 * 24 * 60 * 60 * 1000).toISOString().split('T')[0],
});

watch(statusFilter, (value) => {
    router.get(route('invoices.index'), { status: value }, {
        preserveState: true,
        replace: true,
    });
});

const openCreateModal = () => {
    editingInvoice.value = null;
    form.reset();
    showModal.value = true;
};

const openEditModal = (invoice) => {
    editingInvoice.value = invoice;
    form.project_id = invoice.project_id;
    form.status = invoice.status;
    form.issued_date = invoice.issued_date;
    form.due_date = invoice.due_date;
    showModal.value = true;
};

const submit = () => {
    if (editingInvoice.value) {
        form.put(route('invoices.update', editingInvoice.value.id), {
            onSuccess: () => closeModal(),
        });
    } else {
        form.post(route('invoices.store'), {
            onSuccess: () => closeModal(),
        });
    }
};

const deleteInvoice = (id) => {
    if (confirm('Are you sure you want to delete this invoice?')) {
        router.delete(route('invoices.destroy', id));
    }
};

const closeModal = () => {
    showModal.value = false;
    form.reset();
    editingInvoice.value = null;
};

const getStatusColor = (status) => {
    switch (status) {
        case 'paid': return 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300';
        case 'sent': return 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300';
        case 'overdue': return 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300';
        case 'draft': return 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-300';
        default: return 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-300';
    }
};

</script>

<template>
    <Head title="Invoices" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                    Invoices
                </h2>
                <Button @click="openCreateModal">
                    Create Invoice
                </Button>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <Card class="p-6">
                    <div class="mb-6">
                        <div class="w-full max-w-xs">
                            <Label>Filter by Status</Label>
                            <Select v-model="statusFilter" class="mt-1">
                                <option value="">All Statuses</option>
                                <option value="draft">Draft</option>
                                <option value="sent">Sent</option>
                                <option value="paid">Paid</option>
                                <option value="overdue">Overdue</option>
                            </Select>
                        </div>
                    </div>

                    <Table>
                        <thead>
                            <tr class="border-b transition-colors hover:bg-muted/50">
                                <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Number</th>
                                <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Project</th>
                                <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Amount</th>
                                <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Status</th>
                                <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Due Date</th>
                                <th class="h-12 px-4 text-right align-middle font-medium text-muted-foreground">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="invoice in invoices.data" :key="invoice.id" class="border-b transition-colors hover:bg-muted/50">
                                <td class="p-4 align-middle font-medium">{{ invoice.invoice_number }}</td>
                                <td class="p-4 align-middle">{{ invoice.project?.title || 'N/A' }}</td>
                                <td class="p-4 align-middle">${{ (parseFloat(invoice.amount) + parseFloat(invoice.vat_amount)).toFixed(2) }}</td>
                                <td class="p-4 align-middle">
                                    <span :class="cn('px-2.5 py-0.5 rounded-full text-xs font-semibold', getStatusColor(invoice.status))">
                                        {{ invoice.status }}
                                    </span>
                                </td>
                                <td class="p-4 align-middle">{{ new Date(invoice.due_date).toLocaleDateString() }}</td>
                                <td class="p-4 align-middle text-right">
                                    <div class="flex justify-end gap-2">
                                        <a :href="route('invoices.pdf', invoice.id)" target="_blank">
                                            <Button variant="outline" size="sm">
                                                PDF
                                            </Button>
                                        </a>
                                        <Button variant="outline" size="sm" @click="openEditModal(invoice)">
                                            Edit
                                        </Button>
                                        <Button variant="destructive" size="sm" @click="deleteInvoice(invoice.id)">
                                            Delete
                                        </Button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="invoices.data.length === 0">
                                <td colspan="6" class="p-4 text-center text-muted-foreground">
                                    No invoices found.
                                </td>
                            </tr>
                        </tbody>
                    </Table>

                    <!-- Pagination -->
                    <div v-if="invoices.links.length > 3" class="mt-6 flex justify-center gap-2">
                        <Link
                            v-for="(link, k) in invoices.links"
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
                {{ editingInvoice ? 'Edit Invoice' : 'Create New Invoice' }}
            </h3>
            
            <form @submit.prevent="submit" class="space-y-4">
                <div v-if="!editingInvoice">
                    <Label for="project_id">Project</Label>
                    <Select id="project_id" v-model="form.project_id" class="mt-1" required>
                        <option value="" disabled>Select a project</option>
                        <option v-for="project in projects" :key="project.id" :value="project.id">
                            {{ project.title }}
                        </option>
                    </Select>
                    <p class="text-xs text-muted-foreground mt-1">
                        Invoice will be generated based on all logged time for this project.
                    </p>
                </div>

                <div>
                    <Label for="status">Status</Label>
                    <Select id="status" v-model="form.status" class="mt-1" required>
                        <option value="draft">Draft</option>
                        <option value="sent">Sent</option>
                        <option value="paid">Paid</option>
                        <option value="overdue">Overdue</option>
                    </Select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <Label for="issued_date">Issued Date</Label>
                        <Input id="issued_date" type="date" v-model="form.issued_date" class="mt-1" required />
                    </div>
                    <div>
                        <Label for="due_date">Due Date</Label>
                        <Input id="due_date" type="date" v-model="form.due_date" class="mt-1" required />
                    </div>
                </div>

                <div class="flex justify-end gap-3 mt-6">
                    <Button type="button" variant="outline" @click="closeModal">
                        Cancel
                    </Button>
                    <Button type="submit" :disabled="form.processing">
                        {{ editingInvoice ? 'Update' : 'Create' }}
                    </Button>
                </div>
            </form>
        </Dialog>
    </AuthenticatedLayout>
</template>
