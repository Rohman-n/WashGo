/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
  ],
  theme: {
    extend: {
      colors: {
        primary: {
          50:  '#eff6ff',
          100: '#dbeafe',
          500: '#1A56A0',
          600: '#1e40af',
          700: '#1d3a8a',
        },
      },
    },
  },
  plugins: [],
}