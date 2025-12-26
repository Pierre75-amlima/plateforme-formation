const mix = require('laravel-mix');

mix.js('resources/js/app.js', 'public/js')
   .vue()  // Indique à Mix d'utiliser Vue
   .postCss('resources/css/app.css', 'public/css', [
        require('tailwindcss'),
    ]);
