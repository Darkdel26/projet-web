<template>
    <footer class="bg-gray-950 text-white mt-20">
        <div class="max-w-7xl mx-auto px-5 py-12">
            <div class="flex flex-col md:flex-row justify-between gap-8">

                <div>
                    <h2 class="text-2xl font-black">
                        Recette<span class="text-orange-500">+</span>
                    </h2>
                    <p class="text-gray-400 mt-3 max-w-sm">
                        Découvrez, partagez et préparez vos recettes préférées.
                    </p>
                </div>

                <div>
                    <h3 class="font-bold mb-3">Navigation</h3>
                    <div class="flex flex-col gap-2 text-gray-400">
                        <RouterLink to="/">Accueil</RouterLink>
                        <RouterLink to="/recettes">Nos recettes</RouterLink>
                        <RouterLink to="/ajouter">Ajouter une recette</RouterLink>
                    </div>
                </div>

            </div>

            <div class="border-t border-gray-800 mt-10 pt-6 text-center text-gray-500 text-sm">
                © {{ new Date().getFullYear() }} Recette+. Tous droits réservés.
            </div>
        </div>
    </footer>
</template>

<script setup>
import { RouterLink } from 'vue-router'
</script>
