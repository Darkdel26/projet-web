<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { ArrowLeft } from 'lucide-vue-next'

import { recetteService } from '../services/recetteService'
import Navbar from '../components/layout/Navbar.vue'
import Footer from '../components/layout/Footer.vue'
import RecipeForm from '../components/recipes/RecipeForm.vue'

const router = useRouter()
const loading = ref(false)

async function createRecette(data) {
    loading.value = true

    try {
        await recetteService.create(data)

        alert('Recette ajoutée avec succès !')
        router.push('/recettes')

    } catch (error) {
        alert(
            error.response?.data?.message ||
            'Erreur lors de la création.'
        )
    } finally {
        loading.value = false
    }
}
</script>

<template>
    <Navbar />

    <main class="max-w-3xl mx-auto px-5 py-16">

        <button @click="router.back()" class="flex items-center gap-2 text-orange-600 font-semibold mb-8">
            <ArrowLeft :size="18" />
            Retour
        </button>

        <div class="mb-10">
            <span class="text-orange-500 font-bold uppercase text-sm">
                Nouvelle création
            </span>

            <h1 class="text-4xl font-black mt-2">
                Ajouter une recette
            </h1>

            <p class="text-gray-500 mt-3">
                Partagez votre recette avec notre communauté.
            </p>
        </div>

        <RecipeForm :loading="loading" submit-label="Créer ma recette" @submit="createRecette" />

    </main>

    <Footer />
</template>
