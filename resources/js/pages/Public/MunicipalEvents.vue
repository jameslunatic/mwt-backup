<script setup lang="ts">
import { ref, computed } from 'vue';
import TopBar from './sections/TopBar.vue';
import MastHead from './sections/MastHead.vue';
import AgencyFooter from './sections/AgencyFooter.vue';
import StandardFooter from './sections/StandardFooter.vue';
import RightSideBar from './sections/RightSideBar.vue';

const currentDate = new Date();
const selectedDate = ref<Date | null>(null);
const showModal = ref(false);

const events = ref<Record<string, string[]>>({
  '2025-08-05': ['Barangay Health Day', 'Clean-Up Drive'],
  '2025-08-06': ["Olayon's Birthday", 'Clean-Up Drive'],
  '2025-08-07': ["Miguel's Birthday", 'Clean-Up Drive'],
  '2025-08-08': ["Olayon's Monthly Bath", 'Clean-Up Drive'],
  '2025-08-09': ["Olayon's Fiesta", 'Clean-Up Drive'],
  '2025-08-10': ['Municipal Council Meeting'],
  '2025-08-15': ['Youth Leadership Training'],
  '2025-08-20': ['Boxing Camp'],
  '2025-08-30': ["Miguel Olayon's Birthday"],
});

const daysInMonth = (month: number, year: number) => new Date(year, month + 1, 0).getDate();
const firstDayOfMonth = (month: number, year: number) => new Date(year, month, 1).getDay();

const month = currentDate.getMonth();
const year = currentDate.getFullYear();
const days = computed(() => {
  const totalDays = daysInMonth(month, year);
  const offset = firstDayOfMonth(month, year);
  return Array.from({ length: offset + totalDays }, (_, i) => (i < offset ? null : i - offset + 1));
});

const isToday = (day: number) => {
  return day === currentDate.getDate() && month === currentDate.getMonth() && year === currentDate.getFullYear();
};

const getEventKey = (day: number) => `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
const hasEvent = (day: number) => !!events.value[getEventKey(day)];
const openModal = (day: number) => {
  selectedDate.value = new Date(year, month, day);
  showModal.value = true;
};
</script>

<template>
  <TopBar />
  <MastHead />

  <div class="py-16 bg-gray-100">
    <div class="container mx-auto px-4">
      <div class="grid lg:grid-cols-4 gap-8">
        <div class="lg:col-span-3">
          <div class="bg-white shadow-xl rounded-lg p-6">
            <h2 class="text-2xl font-bold mb-2 text-center">Municipal Events Calendar</h2>
            <div class="text-center text-lg font-medium text-gray-700 mb-4">
                {{ new Date(year, month).toLocaleString('default', { month: 'long', year: 'numeric' }) }}
            </div>
            <div class="grid grid-cols-7 gap-4">
              <div class="text-center font-semibold text-gray-600" v-for="d in ['Sun','Mon','Tue','Wed','Thu','Fri','Sat']" :key="d">
                {{ d }}
              </div>
              <div
                v-for="(day, index) in days"
                :key="index"
                class="h-24 rounded-lg flex items-start justify-start relative bg-gray-50 rounded-xl shadow-sm hover:bg-gray-200 hover:text-black hover:scale-105 cursor-pointer p-2 transition-all duration-300 ease-in-out"
                :class="{ 'bg-blue-300 border border-blue-500': isToday(day!), 'opacity-0 pointer-events-none': day === null }"
                @click="day && hasEvent(day) && openModal(day)"
              >
                <span class="font-semibold text-gray-700">{{ day }}</span>
                <span
                  v-if="day && hasEvent(day)"
                  class="absolute bottom-2 right-2 w-2.5 h-2.5 bg-red-500 rounded-full animate-pulse"
                ></span>
              </div>
            </div>
          </div>
        </div>
        <RightSideBar />
      </div>
    </div>
  </div>

  <AgencyFooter />
  <StandardFooter />

  <!-- Modal -->
  <div v-if="showModal && selectedDate" class="fixed inset-0 bg-gray bg-opacity-30 z-50 flex items-center justify-center">
    <div class="bg-white p-6 rounded-lg shadow-lg max-w-md w-full">
      <div class="flex justify-between items-center mb-4">
        <h3 class="text-xl font-bold">
          Events on {{ selectedDate.toLocaleDateString() }}
        </h3>
        <button @click="showModal = false" class="text-gray-500 hover:text-gray-800">✖</button>
      </div>
      <ul class="space-y-2">
        <li v-for="(event, idx) in events[getEventKey(selectedDate.getDate())]" :key="idx" class="text-gray-700">
          • {{ event }}
        </li>
      </ul>
    </div>
  </div>
</template>

<style scoped>
</style>