import { mix } from 'laravel-mix';

mix.setPublicPath('../../public');
mix.copy(__dirname + 'Assets/css/main.css', 'css/main.css');
mix.copy(__dirname + 'Assets/js/main.css', 'js/main.js');
