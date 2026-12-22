<script setup>
import { ChefHat } from 'lucide-vue-next'

defineProps({
    message: {
        type: String,
        default: 'Aucune recette disponible.'
    }
})
</script>

<template>
    <div class="text-center py-16">
        <div class="inline-flex p-5 rounded-full bg-orange-50 text-orange-500 mb-4">
            <ChefHat :size="40" />
        </div>

        <h3 class="text-xl font-bold text-gray-800">
            Oups !
        </h3>

        <p class="text-gray-500 mt-2">
            {{ message }}
        </p>
    </div>
</template>
