<template>
  <div>
    <label v-if="label" :for="id" class="block text-sm font-medium text-gray-700">
      {{ label }}
    </label>
    <input
      :id="id"
      :type="type"
      :value="modelValue"
      @input="$emit('update:modelValue', $event.target.value)"
      :class="[
        'mt-1 block w-full rounded-md shadow-sm',
        error
          ? 'border-red-300 focus:border-red-500 focus:ring-red-500'
          : 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500'
      ]"
      v-bind="$attrs"
    />
    <p v-if="error" class="mt-2 text-sm text-red-600">
      {{ error }}
    </p>
  </div>
</template>

<script>
let counter = 0

export default {
  props: {
    modelValue: String,
    label: String,
    error: String,
    type: {
      type: String,
      default: 'text'
    }
  },
  emits: ['update:modelValue'],
  data() {
    return {
      id: `text-input-${++counter}`
    }
  }
}
</script>
