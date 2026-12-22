<script setup>
import { ref, onMounted } from 'vue'
import { RouterLink } from 'vue-router'
import { ArrowRight, ChefHat, BookOpen } from 'lucide-vue-next'

import { recetteService } from '../services/recetteService'
import Navbar from '../components/layout/Navbar.vue'
import Footer from '../components/layout/Footer.vue'
import RecipeGrid from '../components/recipes/RecipeGrid.vue'
import LoadingSpinner from '../components/ui/LoadingSpinner.vue'
import EmptyState from '../components/ui/EmptyState.vue'

const recettes = ref([])
const loading = ref(true)

async function loadRecettes() {
    try {
        const response = await recetteService.getAll()
        recettes.value = response.data.slice(0, 3)
    } catch (error) {
        console.error('Erreur de chargement', error)
    } finally {
        loading.value = false
    }
}

onMounted(loadRecettes)
</script>

<template>
    <Navbar />

    <main>
        <section class="bg-orange-50 overflow-hidden">
            <div class="max-w-7xl mx-auto px-5 py-20 md:py-28 grid md:grid-cols-2 gap-12 items-center">

                <div>
                    <span
                        class="inline-flex items-center gap-2 bg-white text-orange-600 px-4 py-2 rounded-full text-sm font-bold">
                        <ChefHat :size="18" />
                        Bienvenue dans notre cuisine
                    </span>

                    <h1 class="text-4xl md:text-6xl font-black text-gray-900 leading-tight mt-7">
                        Découvrez le plaisir de
                        <span class="text-orange-500"> cuisiner.</span>
                    </h1>

                    <p class="text-gray-600 text-lg mt-6 leading-relaxed">
                        Explorez de délicieuses recettes, découvrez de nouvelles saveurs et partagez votre passion pour
                        la cuisine.
                    </p>

                    <div class="flex flex-wrap gap-4 mt-8">
                        <RouterLink to="/recettes"
                            class="bg-orange-500 text-white px-6 py-4 rounded-xl font-bold flex items-center gap-2 hover:bg-orange-600">
                            Découvrir les recettes
                            <ArrowRight :size="19" />
                        </RouterLink>

                        <RouterLink to="/ajouter"
                            class="bg-white text-gray-800 px-6 py-4 rounded-xl font-bold border border-gray-200">
                            Ajouter une recette
                        </RouterLink>
                    </div>
                </div>

                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1547592180-85f173990554?w=900" alt="Plat cuisiné"
                        class="w-full h-80 md:h-[450px] object-cover rounded-[2rem] shadow-xl" />
                </div>

            </div>
        </section>

        <section class="max-w-7xl mx-auto px-5 py-20">

            <div class="flex flex-wrap justify-between items-center gap-5 mb-10">
                <div>
                    <span class="text-orange-500 font-bold text-sm uppercase">
                        Notre sélection
                    </span>
                    <h2 class="text-3xl md:text-4xl font-black mt-2">
                        Recettes récentes
                    </h2>
                </div>

                <RouterLink to="/recettes" class="text-orange-600 font-bold flex items-center gap-2">
                    Voir toutes les recettes
                    <ArrowRight :size="18" />
                </RouterLink>
            </div>

            <LoadingSpinner v-if="loading" />

            <RecipeGrid v-else-if="recettes.length" :recettes="recettes" />

            <EmptyState v-else message="Aucune recette pour le moment." />

        </section>
    </main>

    <Footer />
</template>
