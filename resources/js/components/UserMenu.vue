<template>
  <div class="relative">
    <button
      @click="isOpen = !isOpen"
      class="flex items-center text-sm rounded-full focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
      id="user-menu"
      aria-haspopup="true"
      :aria-expanded="isOpen"
    >
      <span class="sr-only">Open user menu</span>
      <div class="h-8 w-8 rounded-full bg-gray-200 flex items-center justify-center">
        <svg
          class="h-5 w-5 text-gray-500"
          xmlns="http://www.w3.org/2000/svg"
          viewBox="0 0 20 20"
          fill="currentColor"
          aria-hidden="true"
        >
          <path
            fill-rule="evenodd"
            d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"
            clip-rule="evenodd"
          />
        </svg>
      </div>
    </button>

    <transition
      enter-active-class="transition ease-out duration-100"
      enter-from-class="transform opacity-0 scale-95"
      enter-to-class="transform opacity-100 scale-100"
      leave-active-class="transition ease-in duration-75"
      leave-from-class="transform opacity-100 scale-100"
      leave-to-class="transform opacity-0 scale-95"
    >
      <div
        v-if="isOpen"
        v-click-outside="closeMenu"
        class="origin-top-right absolute right-0 mt-2 w-56 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 z-50"
      >
        <div class="py-1" role="menu" aria-orientation="vertical">
          <div class="px-4 py-3">
            <p class="text-sm font-medium text-gray-900">
              {{ $page.props.auth.user?.name || 'User' }}
            </p>
            <p class="text-xs text-gray-500 truncate">
              {{ $page.props.auth.user?.email || 'user@example.com' }}
            </p>
          </div>
          <div class="border-t border-gray-100"></div>
          <Link
            href="/admin/profile"
            class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
            @click="closeMenu"
          >
            Your Profile
          </Link>
          <Link
            href="/admin/settings"
            class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
            @click="closeMenu"
          >
            Settings
          </Link>
          <div class="border-t border-gray-100"></div>
          <form method="POST" action="/logout" @submit="handleLogout">
            <input type="hidden" name="_token" :value="$page.props.csrf_token" />
            <button
              type="submit"
              class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
            >
              Sign out
            </button>
          </form>
        </div>
      </div>
    </transition>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import { vClickOutside } from '@vueuse/components';

const isOpen = ref(false);

const closeMenu = () => {
  isOpen.value = false;
};

const handleLogout = () => {
  closeMenu();
  // The form submission will be handled by the browser
};
</script>
