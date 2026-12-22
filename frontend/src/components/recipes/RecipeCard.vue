<script setup>
import { RouterLink } from 'vue-router'
import { Eye, Pencil, Trash2, ChefHat } from 'lucide-vue-next'

defineProps({
    recette: {
        type: Object,
        required: true
    }
})

defineEmits(['delete'])
</script>

<template>
    <article
        class="group bg-white rounded-3xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-300">

        <div class="relative h-56 overflow-hidden bg-orange-50">
            <img v-if="recette.image" :src="recette.image" :alt="recette.nom"
                class="w-full h-full object-cover group-hover:scale-110 transition duration-500" />

            <div v-else class="w-full h-full flex items-center justify-center text-orange-400">
                <ChefHat :size="55" />
            </div>

            <span class="absolute top-4 left-4 bg-white/90 text-orange-600 px-3 py-1 rounded-full text-xs font-bold">
                Recette
            </span>
        </div>

        <div class="p-5">
            <h3 class="text-xl font-bold text-gray-900 truncate">
                {{ recette.nom }}
            </h3>

            <p class="text-gray-500 text-sm mt-2 line-clamp-2">
                {{ recette.ingredients }}
            </p>

            <div class="flex items-center justify-between mt-6 pt-4 border-t border-gray-100">
                <RouterLink :to="`/recettes/${recette.id}`"
                    class="flex items-center gap-2 text-orange-600 font-semibold text-sm hover:text-orange-700">
                    <Eye :size="17" />
                    Voir détails
                </RouterLink>

                <div class="flex gap-2">
                    <RouterLink :to="`/recettes/${recette.id}/modifier`"
                        class="p-2 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100" title="Modifier">
                        <Pencil :size="17" />
                    </RouterLink>

                    <button @click="$emit('delete', recette)"
                        class="p-2 rounded-lg bg-red-50 text-red-600 hover:bg-red-100" title="Supprimer">
                        <Trash2 :size="17" />
                    </button>
                </div>
            </div>
        </div>
    </article>
</template>
