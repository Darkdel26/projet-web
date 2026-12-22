<script setup>
import { Search } from 'lucide-vue-next'

defineProps({
    modelValue: String
})

defineEmits(['update:modelValue'])
</script>

<template>
    <div class="relative w-full max-w-xl">
        <Search class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400" :size="21" />

        <input :value="modelValue" @input="$emit('update:modelValue', $event.target.value)" type="search"
            placeholder="Rechercher une recette..."
            class="w-full pl-12 pr-5 py-4 rounded-2xl border border-gray-200 bg-white outline-none focus:ring-2 focus:ring-orange-400 transition" />
    </div>
</template>