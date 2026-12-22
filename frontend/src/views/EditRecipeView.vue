<script setup>
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { recetteService } from '../services/recetteService'

import Navbar from '../components/layout/Navbar.vue'
import Footer from '../components/layout/Footer.vue'
import RecipeForm from '../components/recipes/RecipeForm.vue'
import LoadingSpinner from '../components/ui/LoadingSpinner.vue'

const route = useRoute()
const router = useRouter()

const recette = ref(null)
const loading = ref(false)
const fetching = ref(true)

async function loadRecette() {
    try {
        const response = await recetteService.getById(route.params.id)
        recette.value = response.data
    } catch (error) {
        alert('Recette introuvable.')
        router.push('/recettes')
    } finally {
        fetching.value = false
    }
}

async function updateRecette(data) {
    loading.value = true

    try {
        await recetteService.update(route.params.id, data)

        alert('Recette modifiée avec succès !')
        router.push(`/recettes/${route.params.id}`)

    } catch (error) {
        alert(
            error.response?.data?.message ||
            'Erreur lors de la modification.'
        )
    } finally {
        loading.value = false
    }
}

onMounted(loadRecette)
</script>

<template>
    <Navbar />

    <main class="max-w-3xl mx-auto px-5 py-16">

        <LoadingSpinner v-if="fetching" />

        <template v-else-if="recette">
            <h1 class="text-4xl font-black mb-3">
                Modifier la recette
            </h1>

            <p class="text-gray-500 mb-10">
                Modifiez les informations de votre recette.
            </p>

            <RecipeForm :initial-recipe="recette" :loading="loading" submit-label="Enregistrer les modifications"
                @submit="updateRecette" />
        </template>

    </main>

    <Footer />
</template>
