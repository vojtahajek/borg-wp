/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    './**/*.php',
  ],
  theme: {
    extend: {
      colors: {
        bo: {
          black:   '#0A0A0A',
          dark:    '#1A1A1A',
          gray:    '#6B6B6B',
          light:   '#9A9A9A',
          lighter: '#D0D0D0',
          white:   '#FFFFFF',
          off:     '#F5F5F3',
        },
      },
      fontFamily: {
        primary: ['Jost', 'sans-serif'],
      },
    },
  },
  plugins: [],
}
