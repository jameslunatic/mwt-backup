<template>
  <div class="relative">
    <button
      @click="toggleNotifications"
      class="relative inline-flex items-center gap-2 rounded-lg px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600"
    >
      <Bell class="h-4 w-4" />
      <span>Notifications</span>
      <span
        v-if="unreadCount > 0"
        class="absolute -top-1 -right-1 flex h-5 w-5 items-center justify-center rounded-full bg-red-500 text-xs font-bold text-white"
      >
        {{ unreadCount }}
      </span>
    </button>

    <!-- Notifications Dropdown -->
    <div
      v-if="showNotifications"
      class="absolute right-0 z-50 mt-2 w-80 rounded-lg border border-gray-200 bg-white shadow-lg dark:border-gray-700 dark:bg-gray-800"
    >
      <div class="p-4">
        <div class="flex items-center justify-between">
          <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Notifications</h3>
          <button
            @click="markAllAsRead"
            v-if="notifications.length > 0"
            class="text-xs text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300"
          >
            Mark all as read
          </button>
        </div>
      </div>
      
      <div class="max-h-96 overflow-y-auto">
        <div v-if="notifications.length === 0" class="p-4 text-center text-sm text-gray-500 dark:text-gray-400">
          No new notifications
        </div>
        
        <div
          v-for="notification in notifications"
          :key="notification.id"
          class="border-t border-gray-100 p-4 hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-700"
        >
          <div class="flex items-start gap-3">
            <div
              :class="[
                'flex h-8 w-8 items-center justify-center rounded-full',
                notification.type === 'success' ? 'bg-green-100 text-green-600 dark:bg-green-900/30 dark:text-green-400' :
                notification.type === 'warning' ? 'bg-yellow-100 text-yellow-600 dark:bg-yellow-900/30 dark:text-yellow-400' :
                'bg-blue-100 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400'
              ]"
            >
              <component :is="getNotificationIcon(notification.type)" class="h-4 w-4" />
            </div>
            <div class="flex-1">
              <p class="text-sm font-medium text-gray-900 dark:text-white">{{ notification.title }}</p>
              <p class="text-xs text-gray-600 dark:text-gray-400">{{ notification.message }}</p>
              <p class="mt-1 text-xs text-gray-500 dark:text-gray-500">{{ notification.time }}</p>
            </div>
          </div>
        </div>
      </div>
      
      <div class="border-t border-gray-100 p-2 dark:border-gray-700">
        <Link
          href="/admin/notifications"
          class="block w-full rounded-md px-4 py-2 text-center text-sm text-blue-600 hover:bg-gray-50 dark:text-blue-400 dark:hover:bg-gray-700"
        >
          View all notifications
        </Link>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { Link } from '@inertiajs/vue3';
import { Bell, CheckCircle, AlertCircle, Info } from 'lucide-vue-next';

interface Notification {
  id: string;
  title: string;
  message: string;
  type: 'success' | 'warning' | 'info';
  time: string;
  read: boolean;
}

const showNotifications = ref(false);
const notifications = ref<Notification[]>([]);

// Mock notifications - replace with actual API call
const fetchNotifications = async () => {
  // This would be replaced with an actual API call
  notifications.value = [
    {
      id: '1',
      title: 'New Event Created',
      message: 'Summer Festival has been scheduled for next month',
      type: 'success',
      time: '2 hours ago',
      read: false,
    },
    {
      id: '2',
      title: 'System Update',
      message: 'A new system update is available',
      type: 'info',
      time: '5 hours ago',
      read: false,
    },
    {
      id: '3',
      title: 'Storage Warning',
      message: 'Storage space is running low',
      type: 'warning',
      time: '1 day ago',
      read: true,
    },
  ];
};

const unreadCount = computed(() => notifications.value.filter(n => !n.read).length);

const toggleNotifications = () => {
  showNotifications.value = !showNotifications.value;
};

const markAllAsRead = () => {
  notifications.value.forEach(notification => {
    notification.read = true;
  });
};

const getNotificationIcon = (type: string) => {
  switch (type) {
    case 'success':
      return CheckCircle;
    case 'warning':
      return AlertCircle;
    default:
      return Info;
  }
};

// Close dropdown when clicking outside
const handleClickOutside = (event: MouseEvent) => {
  const target = event.target as HTMLElement;
  if (!target.closest('.relative')) {
    showNotifications.value = false;
  }
};

onMounted(() => {
  fetchNotifications();
  document.addEventListener('click', handleClickOutside);
});

onUnmounted(() => {
  document.removeEventListener('click', handleClickOutside);
});
</script>
