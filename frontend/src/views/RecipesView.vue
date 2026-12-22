<script setup>
import { ref, computed, onMounted } from 'vue'
import { recetteService } from '../services/recetteService'

import Navbar from '../components/layout/Navbar.vue'
import Footer from '../components/layout/Footer.vue'
import RecipeGrid from '../components/recipes/RecipeGrid.vue'
import RecipeSearch from '../components/recipes/RecipeSearch.vue'
import LoadingSpinner from '../components/ui/LoadingSpinner.vue'
import EmptyState from '../components/ui/EmptyState.vue'

const recettes = ref([])
const search = ref('')
const loading = ref(true)

const filteredRecettes = computed(() => {
    return recettes.value.filter(recette =>
        recette.nom.toLowerCase().includes(search.value.toLowerCase())
    )
})

async function loadRecettes() {
    try {
        const response = await recetteService.getAll()
        recettes.value = response.data
    } catch (error) {
        console.error(error)
    } finally {
        loading.value = false
    }
}

async function deleteRecette(recette) {
    if (!confirm(`Supprimer la recette "${recette.nom}" ?`)) return

    try {
        await recetteService.delete(recette.id)

        recettes.value = recettes.value.filter(
            item => item.id !== recette.id
        )
    } catch (error) {
        alert('Impossible de supprimer cette recette.')
    }
}

onMounted(loadRecettes)
</script>

<template>
    <Navbar />

    <main class="max-w-7xl mx-auto px-5 py-16">

        <div class="mb-12">
            <span class="text-orange-500 font-bold uppercase text-sm">
                Notre collection
            </span>

            <h1 class="text-4xl md:text-5xl font-black mt-3">
                Toutes nos recettes
            </h1>

            <p class="text-gray-500 mt-4">
                Retrouvez toutes vos inspirations culinaires.
            </p>
        </div>

        <div class="flex flex-col md:flex-row justify-between gap-5 mb-10">
            <RecipeSearch v-model="search" />

            <span class="text-gray-500 font-medium self-center">
                {{ filteredRecettes.length }} recette(s)
            </span>
        </div>

        <LoadingSpinner v-if="loading" />

        <RecipeGrid v-else-if="filteredRecettes.length" :recettes="filteredRecettes" @delete="deleteRecette" />

        <EmptyState v-else message="Aucune recette ne correspond à votre recherche." />

    </main>

    <Footer />
</template>
