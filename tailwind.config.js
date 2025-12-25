/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./**/*.php",
    "./resources/**/*.{js,css}"
  ],
  theme: {
    extend: {
      fontFamily: {
        sans: ["Urbanist", "system-ui", "-apple-system", "BlinkMacSystemFont", "Segoe UI", "sans-serif"],
      },
      colors: {
        "primary": "#703BF7",
        "secondary": "#141414",
        "light-gray": "#1A1A1A",
        "lighter-gray": "#262626",
        "gray-60": '#999999'
      }
    }
  },
  plugins: [],
}

