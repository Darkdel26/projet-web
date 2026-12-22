<script setup>
import { ref } from 'vue'
import { RouterLink, useRoute } from 'vue-router'
import { ChefHat, Menu, X, Plus, House, BookOpen } from 'lucide-vue-next'

const route = useRoute()
const isOpen = ref(false)

const links = [
    { name: 'Accueil', path: '/', icon: House },
    { name: 'Recettes', path: '/recettes', icon: BookOpen },
]
</script>

<template>
    <header class="sticky top-0 z-50 bg-white/90 backdrop-blur-lg border-b border-orange-100">
        <nav class="max-w-7xl mx-auto px-5 py-4 flex items-center justify-between">

            <RouterLink to="/" class="flex items-center gap-2">
                <div class="bg-orange-500 text-white p-2 rounded-xl">
                    <ChefHat :size="25" />
                </div>
                <span class="text-2xl font-black text-gray-900">
                    Recette<span class="text-orange-500">+</span>
                </span>
            </RouterLink>

            <div class="hidden md:flex items-center gap-8">
                <RouterLink v-for="link in links" :key="link.path" :to="link.path" class="font-medium transition"
                    :class="route.path === link.path
                        ? 'text-orange-500'
                        : 'text-gray-600 hover:text-orange-500'">
                    {{ link.name }}
                </RouterLink>
            </div>

            <RouterLink to="/ajouter"
                class="hidden md:flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white px-5 py-3 rounded-xl font-semibold transition">
                <Plus :size="19" />
                Ajouter une recette
            </RouterLink>

            <button @click="isOpen = !isOpen" class="md:hidden text-gray-700" aria-label="Ouvrir le menu">
                <Menu v-if="!isOpen" />
                <X v-else />
            </button>
        </nav>

        <div v-if="isOpen" class="md:hidden px-5 pb-5 flex flex-col gap-4">
            <RouterLink v-for="link in links" :key="link.path" :to="link.path" @click="isOpen = false"
                class="text-gray-700 font-medium">
                {{ link.name }}
            </RouterLink>

            <RouterLink to="/ajouter" @click="isOpen = false"
                class="bg-orange-500 text-white p-3 rounded-xl text-center">
                Ajouter une recette
            </RouterLink>
        </div>
    </header>
</template>
