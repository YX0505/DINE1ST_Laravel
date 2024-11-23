/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        customBlue: '#DDE0F8',
        darkBlue: '#200852',
      },
    },
  },
  plugins: [],
}

