<?php

use Illuminate\Support\Facades\Route;

// ...aucune route API ici, gardez ce fichier pour les routes web si besoin...

// Remplacez VOTRE_TOKEN par le token reçu après login

fetch('http://localhost:8000/api/articles', {
  method: 'GET',
  headers: {
    'Authorization': 'Bearer VOTRE_TOKEN',
    'Accept': 'application/json'
  }
})
  .then(response => response.json())
  .then(data => {
    console.log('Articles:', data);
    // Traitez les données ici (ex: setState dans un composant React)
  })
  .catch(error => {
    console.error('Erreur:', error);
  });