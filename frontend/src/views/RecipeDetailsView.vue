<script setup>
import { ref, onMounted } from 'vue'
import { useRoute, RouterLink } from 'vue-router'
import { ArrowLeft, ChefHat, Pencil } from 'lucide-vue-next'

import { recetteService } from '../services/recetteService'
import Navbar from '../components/layout/Navbar.vue'
import Footer from '../components/layout/Footer.vue'
import LoadingSpinner from '../components/ui/LoadingSpinner.vue'

const route = useRoute()

const recette = ref(null)
const loading = ref(true)
const error = ref('')

async function loadRecette() {
    try {
        const response = await recetteService.getById(route.params.id)
        recette.value = response.data
    } catch (err) {
        error.value = 'Recette introuvable.'
    } finally {
        loading.value = false
    }
}

onMounted(loadRecette)
</script>

<template>
    <Navbar />

    <main class="max-w-5xl mx-auto px-5 py-12">

        <RouterLink to="/recettes" class="inline-flex items-center gap-2 text-orange-600 font-semibold mb-8">
            <ArrowLeft :size="18" />
            Retour aux recettes
        </RouterLink>

        <LoadingSpinner v-if="loading" />

        <div v-else-if="error" class="text-center py-20 text-red-500">
            {{ error }}
        </div>

        <article v-else-if="recette">

            <div class="flex flex-wrap justify-between items-center gap-4 mb-7">
                <div>
                    <span class="text-orange-500 font-bold uppercase text-sm">
                        Notre recette
                    </span>

                    <h1 class="text-4xl md:text-5xl font-black mt-2">
                        {{ recette.nom }}
                    </h1>
                </div>

                <RouterLink :to="`/recettes/${recette.id}/modifier`"
                    class="flex items-center gap-2 bg-orange-500 text-white px-5 py-3 rounded-xl font-bold">
                    <Pencil :size="18" />
                    Modifier
                </RouterLink>
            </div>

            <img v-if="recette.image" :src="recette.image" :alt="recette.nom"
                class="w-full h-72 md:h-[450px] object-cover rounded-3xl" />

            <div v-else class="bg-orange-50 h-72 rounded-3xl flex items-center justify-center text-orange-400">
                <ChefHat :size="70" />
            </div>

            <div class="grid md:grid-cols-2 gap-10 mt-12">

                <section>
                    <h2 class="text-2xl font-black mb-5">
                        Ingrédients
                    </h2>

                    <div class="bg-orange-50 p-6 rounded-2xl">
                        <p class="text-gray-700 whitespace-pre-line leading-8">
                            {{ recette.ingredients }}
                        </p>
                    </div>
                </section>

                <section>
                    <h2 class="text-2xl font-black mb-5">
                        Préparation
                    </h2>

                    <div class="bg-gray-50 p-6 rounded-2xl">
                        <p class="text-gray-700 whitespace-pre-line leading-8">
                            {{ recette.etapes }}
                        </p>
                    </div>
                </section>

            </div>
        </article>

    </main>

    <Footer />
</template>