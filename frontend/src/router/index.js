import { createRouter, createWebHistory } from 'vue-router'

import HomeView from '../views/HomeView.vue'
import RecipesView from '../views/RecipesView.vue'
import RecipeDetailsView from '../views/RecipeDetailsView.vue'
import AddRecipeView from '../views/AddRecipeView.vue'
import EditRecipeView from '../views/EditRecipeView.vue'

const routes = [
    {
        path: '/',
        name: 'home',
        component: HomeView
    },
    {
        path: '/recettes',
        name: 'recipes',
        component: RecipesView
    },
    {
        path: '/recettes/:id',
        name: 'recipe-details',
        component: RecipeDetailsView
    },
    {
        path: '/ajouter',
        name: 'add-recipe',
        component: AddRecipeView
    },
    {
        path: '/recettes/:id/modifier',
        name: 'edit-recipe',
        component: EditRecipeView
    }
]

const router = createRouter({
    history: createWebHistory(),
    routes,
    scrollBehavior() {
        return { top: 0 }
    }
})

export default router
