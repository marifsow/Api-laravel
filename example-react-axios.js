import axios from 'axios';

// Remplacez VOTRE_TOKEN par le token reçu après login

axios.get('http://localhost:8000/api/articles', {
  headers: {
    'Authorization': 'Bearer VOTRE_TOKEN',
    'Accept': 'application/json'
  }
})
.then(response => {
  console.log('Articles:', response.data);
  // Traitez les données ici (ex: setState dans un composant React)
})
.catch(error => {
  console.error('Erreur:', error);
});