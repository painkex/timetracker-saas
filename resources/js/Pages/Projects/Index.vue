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
    projects: Object,
    clients: Array,
});

const statusFilter = ref('');
const clientFilter = ref('');
const showModal = ref(false);
const editingProject = ref(null);

const form = useForm({
    client_id: '',
    title: '',
    description: '',
    hourly_rate: '',
    status: 'active',
});

watch([statusFilter, clientFilter], () => {
    router.get(route('projects.index'), { 
        status: statusFilter.value,
        client_id: clientFilter.value 
    }, {
        preserveState: true,
        replace: true,
    });
});

const openCreateModal = () => {
    editingProject.value = null;
    form.reset();
    showModal.value = true;
};

const openEditModal = (project) => {
    editingProject.value = project;
    form.client_id = project.client_id;
    form.title = project.title;
    form.description = project.description;
    form.hourly_rate = project.hourly_rate;
    form.status = project.status;
    showModal.value = true;
};

const submit = () => {
    if (editingProject.value) {
        form.put(route('projects.update', editingProject.value.id), {
            onSuccess: () => closeModal(),
        });
    } else {
        form.post(route('projects.store'), {
            onSuccess: () => closeModal(),
        });
    }
};

const deleteProject = (id) => {
    if (confirm('Are you sure you want to delete this project?')) {
        router.delete(route('projects.destroy', id));
    }
};

const closeModal = () => {
    showModal.value = false;
    form.reset();
    editingProject.value = null;
};

const getStatusColor = (status) => {
    switch (status) {
        case 'active': return 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300';
        case 'completed': return 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300';
        case 'on_hold': return 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300';
        default: return 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-300';
    }
};
</script>

<template>
    <Head title="Projects" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                    Projects
                </h2>
                <Button @click="openCreateModal">
                    Add Project
                </Button>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <Card class="p-6">
                    <div class="mb-6 flex flex-wrap gap-4">
                        <div class="w-full max-w-xs">
                            <Label>Filter by Status</Label>
                            <Select v-model="statusFilter" class="mt-1">
                                <option value="">All Statuses</option>
                                <option value="active">Active</option>
                                <option value="completed">Completed</option>
                                <option value="on_hold">On Hold</option>
                            </Select>
                        </div>
                        <div class="w-full max-w-xs">
                            <Label>Filter by Client</Label>
                            <Select v-model="clientFilter" class="mt-1">
                                <option value="">All Clients</option>
                                <option v-for="client in clients" :key="client.id" :value="client.id">
                                    {{ client.name }}
                                </option>
                            </Select>
                        </div>
                    </div>

                    <Table>
                        <thead>
                            <tr class="border-b transition-colors hover:bg-muted/50">
                                <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Title</th>
                                <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Client</th>
                                <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Rate</th>
                                <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Status</th>
                                <th class="h-12 px-4 text-right align-middle font-medium text-muted-foreground">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="project in projects.data" :key="project.id" class="border-b transition-colors hover:bg-muted/50">
                                <td class="p-4 align-middle font-medium">{{ project.title }}</td>
                                <td class="p-4 align-middle">{{ project.client?.name || 'N/A' }}</td>
                                <td class="p-4 align-middle">${{ project.hourly_rate || '0.00' }}</td>
                                <td class="p-4 align-middle">
                                    <span :class="cn('px-2.5 py-0.5 rounded-full text-xs font-semibold', getStatusColor(project.status))">
                                        {{ project.status }}
                                    </span>
                                </td>
                                <td class="p-4 align-middle text-right">
                                    <div class="flex justify-end gap-2">
                                        <Button variant="outline" size="sm" @click="openEditModal(project)">
                                            Edit
                                        </Button>
                                        <Button variant="destructive" size="sm" @click="deleteProject(project.id)">
                                            Delete
                                        </Button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="projects.data.length === 0">
                                <td colspan="4" class="p-4 text-center text-muted-foreground">
                                    No projects found.
                                </td>
                            </tr>
                        </tbody>
                    </Table>

                    <!-- Pagination -->
                    <div v-if="projects.links.length > 3" class="mt-6 flex justify-center gap-2">
                        <Link
                            v-for="(link, k) in projects.links"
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
                {{ editingProject ? 'Edit Project' : 'Add New Project' }}
            </h3>
            
            <form @submit.prevent="submit" class="space-y-4">
                <div>
                    <Label for="client_id">Client</Label>
                    <Select id="client_id" v-model="form.client_id" class="mt-1" required>
                        <option value="" disabled>Select a client</option>
                        <option v-for="client in clients" :key="client.id" :value="client.id">
                            {{ client.name }}
                        </option>
                    </Select>
                    <div v-if="form.errors.client_id" class="text-sm text-destructive mt-1">{{ form.errors.client_id }}</div>
                </div>

                <div>
                    <Label for="title">Title</Label>
                    <Input id="title" v-model="form.title" class="mt-1" required />
                    <div v-if="form.errors.title" class="text-sm text-destructive mt-1">{{ form.errors.title }}</div>
                </div>

                <div>
                    <Label for="description">Description</Label>
                    <textarea
                        id="description"
                        v-model="form.description"
                        class="flex min-h-[80px] w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 mt-1"
                    ></textarea>
                    <div v-if="form.errors.description" class="text-sm text-destructive mt-1">{{ form.errors.description }}</div>
                </div>

                <div>
                    <Label for="hourly_rate">Hourly Rate</Label>
                    <Input id="hourly_rate" type="number" step="0.01" v-model="form.hourly_rate" class="mt-1" placeholder="0.00" />
                    <div v-if="form.errors.hourly_rate" class="text-sm text-destructive mt-1">{{ form.errors.hourly_rate }}</div>
                </div>

                <div>
                    <Label for="status">Status</Label>
                    <Select id="status" v-model="form.status" class="mt-1" required>
                        <option value="active">Active</option>
                        <option value="completed">Completed</option>
                        <option value="on_hold">On Hold</option>
                    </Select>
                    <div v-if="form.errors.status" class="text-sm text-destructive mt-1">{{ form.errors.status }}</div>
                </div>

                <div class="flex justify-end gap-3 mt-6">
                    <Button type="button" variant="outline" @click="closeModal">
                        Cancel
                    </Button>
                    <Button type="submit" :disabled="form.processing">
                        {{ editingProject ? 'Update' : 'Create' }}
                    </Button>
                </div>
            </form>
        </Dialog>
    </AuthenticatedLayout>
</template>
