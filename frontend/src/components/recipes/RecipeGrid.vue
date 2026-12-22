<script setup>
import RecipeCard from './RecipeCard.vue'

defineProps({
    recettes: {
        type: Array,
        default: () => []
    }
})

defineEmits(['delete'])
</script>

<template>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-7">
        <RecipeCard v-for="recette in recettes" :key="recette.id" :recette="recette"
            @delete="$emit('delete', $event)" />
    </div>
</template>
