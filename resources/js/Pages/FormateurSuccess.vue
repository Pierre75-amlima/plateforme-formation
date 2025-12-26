<template>
    <div class="success-page">
      <h1>Votre demande a été envoyée avec succès</h1>
      <p>Veuillez attendre une réponse par mail. Merci pour votre patience.</p>
      <a href="/home" class="btn btn-primary">Retour à l'accueil</a>
    </div>
  </template>
  
  <script>
  export default {
    name: "FormateurSuccess",
  };
  </script>
  
  <style scoped>
  .success-page {
    text-align: center;
    margin-top: 50px;
    font-family: Arial, sans-serif;
  }
  
  .success-page h1 {
    color: #4caf50;
    font-size: 24px;
    margin-bottom: 20px;
  }
  
  .success-page p {
    font-size: 18px;
    margin-bottom: 30px;
  }
  
  .success-page .btn {
    padding: 10px 20px;
    background-color: #007bff;
    color: white;
    text-decoration: none;
    border-radius: 5px;
  }
  
  .success-page .btn:hover {
    background-color: #0056b3;
  }
  </style>