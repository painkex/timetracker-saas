<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, router, Link } from '@inertiajs/vue3';
import { ref, onMounted, onUnmounted, computed } from 'vue';
import Button from '@/components/ui/Button.vue';
import Input from '@/components/ui/Input.vue';
import Card from '@/components/ui/Card.vue';
import Table from '@/components/ui/Table.vue';
import Dialog from '@/components/ui/Dialog.vue';
import Label from '@/components/ui/Label.vue';
import Select from '@/components/ui/Select.vue';

const props = defineProps({
    timeEntries: Object,
    runningTimer: Object,
    projects: Array,
});

const showManualModal = ref(false);
const showStartModal = ref(false);
const elapsedTime = ref('00:00:00');
let timerInterval = null;

const startForm = useForm({
    project_id: '',
    notes: '',
});

const manualForm = useForm({
    project_id: '',
    start_time: '',
    end_time: '',
    notes: '',
});

const updateElapsedTime = () => {
    if (!props.runningTimer) return;
    
    const start = new Date(props.runningTimer.start_time);
    const now = new Date();
    const diff = now - start;
    
    const hours = Math.floor(diff / 3600000).toString().padStart(2, '0');
    const minutes = Math.floor((diff % 3600000) / 60000).toString().padStart(2, '0');
    const seconds = Math.floor((diff % 60000) / 1000).toString().padStart(2, '0');
    
    elapsedTime.value = `${hours}:${minutes}:${seconds}`;
};

onMounted(() => {
    if (props.runningTimer) {
        updateElapsedTime();
        timerInterval = setInterval(updateElapsedTime, 1000);
    }
});

onUnmounted(() => {
    if (timerInterval) clearInterval(timerInterval);
});

const startTimer = () => {
    startForm.post(route('time-entries.start-timer'), {
        onSuccess: () => {
            showStartModal.value = false;
            startForm.reset();
            timerInterval = setInterval(updateElapsedTime, 1000);
        },
    });
};

const stopTimer = () => {
    if (!props.runningTimer) return;
    router.post(route('time-entries.stop-timer', props.runningTimer.id), {}, {
        onSuccess: () => {
            if (timerInterval) clearInterval(timerInterval);
            elapsedTime.value = '00:00:00';
        },
    });
};

const submitManual = () => {
    manualForm.post(route('time-entries.store'), {
        onSuccess: () => {
            showManualModal.value = false;
            manualForm.reset();
        },
    });
};

const deleteEntry = (id) => {
    if (confirm('Are you sure you want to delete this time entry?')) {
        router.delete(route('time-entries.destroy', id));
    }
};

const formatDuration = (duration) => {
    if (!duration) return '-';
    return duration.toFixed(2) + 'h';
};
</script>

<template>
    <Head title="Time Tracking" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                    Time Tracking
                </h2>
                <div class="flex gap-2">
                    <Button variant="outline" @click="showManualModal = true">
                        Manual Entry
                    </Button>
                    <Button v-if="!runningTimer" @click="showStartModal = true">
                        Start Timer
                    </Button>
                    <Button v-else variant="destructive" @click="stopTimer">
                        Stop Timer ({{ elapsedTime }})
                    </Button>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <!-- Active Timer Card -->
                <Card v-if="runningTimer" class="mb-8 p-6 bg-primary/5 border-primary/20">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-primary">Active Timer</h3>
                            <p class="text-sm text-muted-foreground">
                                Working on: <span class="font-medium text-foreground">{{ runningTimer.project.title }}</span>
                            </p>
                            <p v-if="runningTimer.notes" class="text-sm text-muted-foreground mt-1 italic">
                                "{{ runningTimer.notes }}"
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="text-4xl font-mono font-bold text-primary">{{ elapsedTime }}</p>
                            <Button variant="destructive" class="mt-2" @click="stopTimer">
                                Stop Timer
                            </Button>
                        </div>
                    </div>
                </Card>

                <!-- Time Entries Table -->
                <Card class="p-6">
                    <h3 class="text-lg font-semibold mb-4">Recent Entries</h3>
                    <Table>
                        <thead>
                            <tr class="border-b transition-colors hover:bg-muted/50">
                                <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Project</th>
                                <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Date</th>
                                <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Start</th>
                                <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">End</th>
                                <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Duration</th>
                                <th class="h-12 px-4 text-right align-middle font-medium text-muted-foreground">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="entry in timeEntries.data" :key="entry.id" class="border-b transition-colors hover:bg-muted/50">
                                <td class="p-4 align-middle font-medium">{{ entry.project?.title || 'N/A' }}</td>
                                <td class="p-4 align-middle">{{ new Date(entry.start_time).toLocaleDateString() }}</td>
                                <td class="p-4 align-middle">{{ new Date(entry.start_time).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }) }}</td>
                                <td class="p-4 align-middle">{{ entry.end_time ? new Date(entry.end_time).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }) : 'Running...' }}</td>
                                <td class="p-4 align-middle">{{ formatDuration(entry.duration) }}</td>
                                <td class="p-4 align-middle text-right">
                                    <Button variant="destructive" size="sm" @click="deleteEntry(entry.id)">
                                        Delete
                                    </Button>
                                </td>
                            </tr>
                            <tr v-if="timeEntries.data.length === 0">
                                <td colspan="6" class="p-4 text-center text-muted-foreground">
                                    No time entries found.
                                </td>
                            </tr>
                        </tbody>
                    </Table>

                    <!-- Pagination -->
                    <div v-if="timeEntries.links.length > 3" class="mt-6 flex justify-center gap-2">
                        <Link
                            v-for="(link, k) in timeEntries.links"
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

        <!-- Start Timer Modal -->
        <Dialog :show="showStartModal" @close="showStartModal = false">
            <h3 class="text-lg font-semibold mb-4">Start Timer</h3>
            <form @submit.prevent="startTimer" class="space-y-4">
                <div>
                    <Label for="project_id">Project</Label>
                    <Select id="project_id" v-model="startForm.project_id" class="mt-1" required>
                        <option value="" disabled>Select a project</option>
                        <option v-for="project in projects" :key="project.id" :value="project.id">
                            {{ project.title }}
                        </option>
                    </Select>
                </div>
                <div>
                    <Label for="notes">Notes (Optional)</Label>
                    <Input id="notes" v-model="startForm.notes" class="mt-1" placeholder="What are you working on?" />
                </div>
                <div class="flex justify-end gap-3 mt-6">
                    <Button type="button" variant="outline" @click="showStartModal = false">Cancel</Button>
                    <Button type="submit" :disabled="startForm.processing">Start Now</Button>
                </div>
            </form>
        </Dialog>

        <!-- Manual Entry Modal -->
        <Dialog :show="showManualModal" @close="showManualModal = false">
            <h3 class="text-lg font-semibold mb-4">Manual Time Entry</h3>
            <form @submit.prevent="submitManual" class="space-y-4">
                <div>
                    <Label for="m_project_id">Project</Label>
                    <Select id="m_project_id" v-model="manualForm.project_id" class="mt-1" required>
                        <option value="" disabled>Select a project</option>
                        <option v-for="project in projects" :key="project.id" :value="project.id">
                            {{ project.title }}
                        </option>
                    </Select>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <Label for="start_time">Start Time</Label>
                        <Input id="start_time" type="datetime-local" v-model="manualForm.start_time" class="mt-1" required />
                    </div>
                    <div>
                        <Label for="end_time">End Time</Label>
                        <Input id="end_time" type="datetime-local" v-model="manualForm.end_time" class="mt-1" required />
                    </div>
                </div>
                <div>
                    <Label for="m_notes">Notes</Label>
                    <textarea
                        id="m_notes"
                        v-model="manualForm.notes"
                        class="flex min-h-[80px] w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 mt-1"
                    ></textarea>
                </div>
                <div class="flex justify-end gap-3 mt-6">
                    <Button type="button" variant="outline" @click="showManualModal = false">Cancel</Button>
                    <Button type="submit" :disabled="manualForm.processing">Save Entry</Button>
                </div>
            </form>
        </Dialog>
    </AuthenticatedLayout>
</template>
