/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        brand: {
          gold: '#FFD700',
          black: '#0D0D0D',
        },
      },
    },
  },
  plugins: [],
}
