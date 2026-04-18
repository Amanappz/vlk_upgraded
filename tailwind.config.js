/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    './resources/views/**/*.blade.php',
    './resources/views/**/*.php',
    './app/View/Components/**/*.php',
    './app/Livewire/**/*.php',
  ],
  theme: {
    extend: {
      fontFamily: {
        sans: ['"Nanum Gothic"', 'sans-serif'],
        'nanum': ['"Nanum Gothic"', 'sans-serif'],
      },
      colors: {
        vlk: {
          green: '#22C284',
          'green-border': '#41AC6E',
          dark: '#262626',
          gray: '#BBBBBB',
          'form-bg': '#F2F2F1',
          'input-bg': '#F1F9FF',
          'join-green': '#22C284',
        },
      },
      borderRadius: {
        'vlk': '0.85rem',
      },
    },
  },
  plugins: [],
}
