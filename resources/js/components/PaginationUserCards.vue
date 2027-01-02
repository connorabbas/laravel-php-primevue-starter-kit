<script setup lang="ts">
defineProps<{
    users: App.Data.UserData[]
    processing: boolean
}>()
</script>

<template>
    <div :aria-busy="processing">
        <ul
            v-if="users.length"
            class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3"
        >
            <li
                v-for="user in users"
                :key="user.id"
                class="min-w-0"
            >
                <Card>
                    <template #title>{{ user.name }}</template>
                    <template #subtitle><span class="break-all">{{ user.email }}</span></template>
                    <template #content>
                        <p class="text-sm">
                            Created <time :datetime="user.createdAt">{{ user.createdAt.slice(0, 10) }}</time>
                        </p>
                        <Tag
                            :value="user.emailVerifiedAt ? 'Verified' : 'Unverified'"
                            :severity="user.emailVerifiedAt ? 'success' : 'secondary'"
                        />
                    </template>
                </Card>
            </li>
        </ul>
        <Card v-else>
            <template #content>No users match this query.</template>
        </Card>
    </div>
</template>
