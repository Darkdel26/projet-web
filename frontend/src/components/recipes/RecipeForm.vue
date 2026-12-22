<script setup>
import { reactive, watch } from 'vue'
import { Save, ImagePlus } from 'lucide-vue-next'

const props = defineProps({
    initialRecipe: {
        type: Object,
        default: () => ({})
    },
    loading: Boolean,
    submitLabel: {
        type: String,
        default: 'Enregistrer la recette'
    }
})

const emit = defineEmits(['submit'])

const form = reactive({
    nom: '',
    ingredients: '',
    image: '',
    etapes: ''
})

watch(
    () => props.initialRecipe,
    (recipe) => {
        form.nom = recipe.nom || ''
        form.ingredients = recipe.ingredients || ''
        form.image = recipe.image || ''
        form.etapes = recipe.etapes || ''
    },
    { immediate: true }
)

function handleSubmit() {
    emit('submit', { ...form })
}
</script>

<template>
    <form @submit.prevent="handleSubmit"
        class="bg-white rounded-3xl p-6 md:p-9 shadow-sm border border-gray-100 space-y-6">

        <div>
            <label class="block font-semibold mb-2">Nom de la recette</label>
            <input v-model="form.nom" required maxlength="255" placeholder="Ex : Riz au gras"
                class="w-full p-4 rounded-xl border border-gray-200 outline-none focus:border-orange-500" />
        </div>

        <div>
            <label class="block font-semibold mb-2">Ingrédients</label>
            <textarea v-model="form.ingredients" required rows="4" placeholder="Riz, tomate, oignon, huile..."
                class="w-full p-4 rounded-xl border border-gray-200 outline-none focus:border-orange-500"></textarea>
        </div>

        <div>
            <label class="block font-semibold mb-2">
                <ImagePlus :size="17" class="inline mr-2" />
                URL de l'image
            </label>
            <input v-model="form.image" type="url" placeholder="https://exemple.com/image.jpg"
                class="w-full p-4 rounded-xl border border-gray-200 outline-none focus:border-orange-500" />

            <img v-if="form.image" :src="form.image" alt="Aperçu" class="mt-4 w-40 h-28 rounded-xl object-cover" />
        </div>

        <div>
            <label class="block font-semibold mb-2">Étapes de préparation</label>
            <textarea v-model="form.etapes" required rows="7" placeholder="1. Préparer les ingrédients..."
                class="w-full p-4 rounded-xl border border-gray-200 outline-none focus:border-orange-500"></textarea>
        </div>

        <button type="submit" :disabled="loading"
            class="w-full flex justify-center items-center gap-2 bg-orange-500 hover:bg-orange-600 disabled:opacity-50 text-white font-bold p-4 rounded-xl transition">
            <Save :size="19" />
            {{ loading ? 'Enregistrement...' : submitLabel }}
        </button>

    </form>
</template>