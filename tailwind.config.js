import defaultTheme from "tailwindcss/defaultTheme";
import preset from './vendor/filament/support/tailwind.config.preset'

import forms from "@tailwindcss/forms";

/** @type {import('tailwindcss').Config} */
export default {
  presets: [preset],
  content: [
    "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
    "./storage/framework/views/*.php",
    "./resources/views/**/*.blade.php",
    './resources/views/filament/**/*.blade.php',
    './app/Filament/**/*.php',
  ],

  theme: {
    extend: {
      fontFamily: {
        sans: ["Figtree", ...defaultTheme.fontFamily.sans],
      },
      colors: {
        navy: {
          50: '#f8fafc',
          100: '#f1f5f9',
          200: '#e2e8f0',
          300: '#cbd5e1',
          400: '#94a3b8',
          500: '#64748b',
          600: '#475569',
          700: '#334155',
          800: '#1e293b',
          900: '#0f172a',
          950: '#020617',
        },
        lakasir: {
          primary: "#FF6600",
        }
      },
    },
  },

  plugins: [forms],
};
