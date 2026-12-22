import api from './api'

export const recetteService = {
    // Récupérer toutes les recettes
    getAll() {
        return api.get('/recettes')
    },

    // Récupérer une recette
    getById(id) {
        return api.get(`/recettes/${id}`)
    },

    // Ajouter une recette
    create(data) {
        return api.post('/recettes', data)
    },

    // Modifier une recette
    update(id, data) {
        return api.put(`/recettes/${id}`, data)
    },

    // Supprimer une recette
    delete(id) {
        return api.delete(`/recettes/${id}`)
    }
}